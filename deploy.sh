#!/bin/bash
set -e

echo "🚀 Deploying EApacksMT5 to Oracle Cloud..."

# SSH into Oracle VM and deploy
ssh ubuntu@$ORACLE_IP << 'REMOTE'
  set -e

  echo "📥 Pulling latest code..."
  cd ~/eapacksmt5
  git pull origin main

  echo "🛑 Stopping containers..."
  docker compose -f docker/docker-compose.yml down

  echo "🏗️  Building and starting containers..."
  docker compose -f docker/docker-compose.yml up --build -d

  echo "🗄️  Running migrations..."
  docker compose -f docker/docker-compose.yml exec -T app php artisan migrate --force

  echo "⚡ Optimizing..."
  docker compose -f docker/docker-compose.yml exec -T app php artisan optimize

  echo "🔄 Restarting queue worker..."
  docker compose -f docker/docker-compose.yml exec -T app php artisan queue:restart

  echo "🧹 Cleaning up..."
  docker system prune -f

  echo "✅ Deploy complete!"
REMOTE

echo "🎉 Deploy finished successfully!"
