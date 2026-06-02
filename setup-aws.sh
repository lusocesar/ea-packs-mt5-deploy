#!/bin/bash
set -e

echo "🚀 Setup AWS EC2 for EApacksMT5 (t3.micro - Free Tier)"

# Update system
sudo apt update && sudo apt upgrade -y

# Install Docker
if ! command -v docker &> /dev/null; then
    echo "🐳 Installing Docker..."
    curl -fsSL https://get.docker.com | sh
    sudo usermod -aG docker ubuntu
fi

# Install Docker Compose plugin
if ! docker compose version &> /dev/null; then
    echo "📦 Installing Docker Compose..."
    sudo apt install -y docker-compose-plugin
fi

# Add swap (2GB para compensar 1GB RAM)
echo "💾 Adding 2GB swap..."
if [ ! -f /swapfile ]; then
    sudo fallocate -l 2G /swapfile
    sudo chmod 600 /swapfile
    sudo mkswap /swapfile
    sudo swapon /swapfile
    echo '/swapfile none swap sw 0 0' | sudo tee -a /etc/fstab
fi

# Create app directory
mkdir -p ~/eapacksmt5
cd ~/eapacksmt5

# Clone repo
if [ ! -d ".git" ]; then
    echo "📥 Cloning repository..."
    git clone https://github.com/lusocesar/ea-packs-mt5-deploy.git .
fi

# Create SQLite database
mkdir -p database
touch database/database.sqlite

echo ""
echo "✅ Setup complete!"
echo "⚠️  Next: Edit .env.production with your secrets"
echo "   nano ~/eapacksmt5/.env.production"
echo ""
echo "🚀 Then run: cd ~/eapacksmt5 && docker compose -f docker/docker-compose.aws.yml up -d"
