#!/bin/bash
set -e

echo "🚀 Setup Oracle Cloud VM for EApacksMT5"

# Update system
sudo apt update && sudo apt upgrade -y

# Install Docker
if ! command -v docker &> /dev/null; then
    echo "🐳 Installing Docker..."
    curl -fsSL https://get.docker.com | sh
    sudo usermod -aG docker $USER
    echo "✅ Docker installed. Please logout and login again."
fi

# Install Docker Compose plugin
if ! docker compose version &> /dev/null; then
    echo "📦 Installing Docker Compose..."
    sudo apt install -y docker-compose-plugin
fi

# Create app directory
mkdir -p ~/eapacksmt5
cd ~/eapacksmt5

# Clone repo (replace with your repo URL)
if [ ! -d ".git" ]; then
    echo "📥 Cloning repository..."
    git clone https://github.com/lusocesar/ea-packs-mt5-deploy.git .
fi

# Create SQLite database if not exists
mkdir -p database
touch database/database.sqlite

# Create .env.production from template if not exists
if [ ! -f ".env.production" ]; then
    echo "📝 Creating .env.production from template..."
    cp .env.production .env.production.tmp 2>/dev/null || true
fi

echo ""
echo "⚠️  IMPORTANT: Please edit .env.production with your production secrets"
echo "   nano ~/eapacksmt5/.env.production"
echo ""
echo "🎉 Setup complete! Next steps:"
echo "   1. Edit .env.production with real values"
echo "   2. Run: docker compose -f docker/docker-compose.yml up -d"
