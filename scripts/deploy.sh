#!/usr/bin/env bash
set -euo pipefail

# EApacksMT5 — AWS EC2 Deploy Script
# Usage: ./scripts/deploy.sh [branch]

BRANCH="${1:-main}"
REPO_URL="https://github.com/lusocesar/ea-packs-mt5.git"
DEPLOY_DIR="/opt/eapacksmt5"
BACKUP_DIR="/opt/backups"

 echo "🚀 EApacksMT5 Deploy — $(date)"
 echo "================================"

# Create backup directory
mkdir -p "$BACKUP_DIR"

# Backup existing database if exists
if [ -f "$DEPLOY_DIR/database/database.sqlite" ]; then
    BACKUP_FILE="$BACKUP_DIR/database-$(date +%Y%m%d-%H%M%S).sqlite"
    echo "💾 Creating database backup: $BACKUP_FILE"
    cp "$DEPLOY_DIR/database/database.sqlite" "$BACKUP_FILE"
    # Keep only last 7 backups
    ls -t "$BACKUP_DIR"/database-*.sqlite | tail -n +8 | xargs -r rm
fi

# Clone or update repository
if [ -d "$DEPLOY_DIR/.git" ]; then
    echo "📥 Pulling latest changes..."
    cd "$DEPLOY_DIR"
    git fetch origin
    git reset --hard "origin/$BRANCH"
else
    echo "📥 Cloning repository..."
    git clone --depth 1 --branch "$BRANCH" "$REPO_URL" "$DEPLOY_DIR"
    cd "$DEPLOY_DIR"
fi

# Ensure .env exists
if [ ! -f ".env" ]; then
    echo "⚠️  .env not found! Please create it from .env.example"
    exit 1
fi

# Run database migrations
echo "🗄️  Running migrations..."
docker compose exec -T app php artisan migrate --force || true

# Build and restart containers
echo "🐳 Building and restarting containers..."
docker compose pull
docker compose build --no-cache
docker compose up -d --remove-orphans

# Cleanup old images
echo "🧹 Cleaning up old Docker images..."
docker image prune -af --filter "until=168h" || true

# Health check
echo "🏥 Running health check..."
sleep 5
HEALTH_STATUS=$(docker compose ps app --format json | grep -o '"Health":"[^"]*"' | cut -d'"' -f4 || echo "unknown")

if [ "$HEALTH_STATUS" = "healthy" ]; then
    echo "✅ Deploy successful! App is healthy."
else
    echo "⚠️  Health status: $HEALTH_STATUS — check logs with: docker compose logs app"
fi

 echo "================================"
 echo "🎉 Deploy completed at $(date)"
