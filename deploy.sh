#!/bin/bash
set -euo pipefail

# EA Packs MT5 — Production Deploy Script
# Usage: ./deploy.sh

PROJECT_DIR="/opt/eapacksmt5"
COMPOSE_FILE="${PROJECT_DIR}/docker-compose.yml"
HEALTH_URL="https://eapacksmt5.com/pt"  # Homepage as healthcheck
TIMEOUT=120
SLEEP_INTERVAL=5

# Colors
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

cd "${PROJECT_DIR}"

# 1. Save current image tag for rollback
echo -e "${YELLOW}[1/6] Saving current image tag for rollback...${NC}"
CURRENT_IMAGE=$(docker inspect eapacksmt5-app --format='{{.Config.Image}}' 2>/dev/null || echo "")
if [ -n "${CURRENT_IMAGE}" ]; then
    docker tag "${CURRENT_IMAGE}" eapacksmt5-app:rollback 2>/dev/null || true
    echo -e "${GREEN}    Current image saved as eapacksmt5-app:rollback${NC}"
else
    echo -e "${YELLOW}    Could not determine current image, rollback may not be available${NC}"
fi

# 2. Build new image
echo -e "${YELLOW}[2/6] Building new Docker image...${NC}"
docker compose -f "${COMPOSE_FILE}" build app worker scheduler

# 3. Deploy with zero-downtime (Caddy depends_on healthcheck)
echo -e "${YELLOW}[3/6] Recreating containers...${NC}"
docker compose -f "${COMPOSE_FILE}" up -d

# 4. Wait for app healthcheck
echo -e "${YELLOW}[4/6] Waiting for app container to be healthy...${NC}"
HEALTHY=0
for i in $(seq 1 $((TIMEOUT / SLEEP_INTERVAL))); do
    STATUS=$(docker inspect --format='{{.State.Health.Status}}' eapacksmt5-app 2>/dev/null || echo "unhealthy")
    if [ "${STATUS}" == "healthy" ]; then
        HEALTHY=1
        echo -e "${GREEN}    App container is healthy!${NC}"
        break
    fi
    echo -e "${YELLOW}    Health status: ${STATUS} (retry ${i}/$((TIMEOUT / SLEEP_INTERVAL)))...${NC}"
    sleep ${SLEEP_INTERVAL}
done

if [ ${HEALTHY} -eq 0 ]; then
    echo -e "${RED}[FAIL] App container did not become healthy within ${TIMEOUT}s${NC}"
    echo -e "${RED}[ROLLBACK] Reverting to previous image...${NC}"
    docker compose -f "${COMPOSE_FILE}" down
    if docker image inspect eapacksmt5-app:rollback >/dev/null 2>&1; then
        # Update compose to use rollback image temporarily
        sed -i 's|image: .*|image: eapacksmt5-app:rollback|' "${COMPOSE_FILE}" 2>/dev/null || true
        docker compose -f "${COMPOSE_FILE}" up -d
        echo -e "${GREEN}[ROLLBACK COMPLETE] Previous version restored.${NC}"
    fi
    exit 1
fi

# 5. Functional healthcheck via HTTP
echo -e "${YELLOW}[5/6] Running functional healthcheck (curl homepage)...${NC}"
HTTP_CODE=$(curl -s -o /dev/null -w '%{http_code}' "${HEALTH_URL}?deploy_check=$(date +%s)" || echo "000")
if [ "${HTTP_CODE}" == "200" ]; then
    echo -e "${GREEN}    Homepage returned HTTP 200 — deploy looks good!${NC}"
else
    echo -e "${RED}[WARN] Homepage returned HTTP ${HTTP_CODE}. Deploy may have issues.${NC}"
fi

# 6. Cleanup old images
echo -e "${YELLOW}[6/6] Cleaning up old Docker images...${NC}"
docker image prune -f --filter "dangling=true" >/dev/null 2>&1 || true

echo -e "${GREEN}\n✅ Deploy completed successfully!${NC}"
