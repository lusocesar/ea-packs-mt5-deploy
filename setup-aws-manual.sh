#!/bin/bash
set -e

echo "🚀 EApacksMT5 Deploy Script for AWS EC2"
echo "========================================"

# Update system
echo "📦 Updating system..."
sudo apt update && sudo apt upgrade -y

# Install Docker
echo "🐳 Installing Docker..."
if ! command -v docker &> /dev/null; then
    curl -fsSL https://get.docker.com | sh
    sudo usermod -aG docker ubuntu
    echo "✅ Docker installed"
else
    echo "✅ Docker already installed"
fi

# Install Docker Compose plugin
echo "📦 Installing Docker Compose..."
if ! docker compose version &> /dev/null; then
    sudo apt install -y docker-compose-plugin
    echo "✅ Docker Compose installed"
else
    echo "✅ Docker Compose already installed"
fi

# Add swap (2GB for 1GB RAM)
echo "💾 Setting up 2GB swap..."
if [ ! -f /swapfile ]; then
    sudo fallocate -l 2G /swapfile
    sudo chmod 600 /swapfile
    sudo mkswap /swapfile
    sudo swapon /swapfile
    echo '/swapfile none swap sw 0 0' | sudo tee -a /etc/fstab
    echo "✅ Swap configured"
else
    echo "✅ Swap already exists"
fi

# Create app directory
echo "📁 Creating app directory..."
mkdir -p ~/eapacksmt5
cd ~/eapacksmt5

# Clone repo
echo "📥 Cloning repository..."
if [ ! -d ".git" ]; then
    git clone https://github.com/lusocesar/ea-packs-mt5-deploy.git .
fi

# Create SQLite database
echo "🗄️ Setting up SQLite..."
mkdir -p database
touch database/database.sqlite

# Generate app key
echo "🔑 Generating APP_KEY..."
APP_KEY=$(openssl rand -base64 32)

# Create .env.production
echo "📝 Creating .env.production..."
cat > .env.production << 'ENVEOF'
APP_NAME="EApacksMT5"
APP_ENV=production
APP_KEY=base64:__APP_KEY__
APP_DEBUG=false
APP_URL=https://eapacksmt5.com
APP_LOCALE=pt
APP_FALLBACK_LOCALE=en

DB_CONNECTION=sqlite
DB_DATABASE=/app/database/database.sqlite

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null
SESSION_SECURE_COOKIE=true
SESSION_SAME_SITE=lax

CACHE_STORE=database
CACHE_PREFIX=

QUEUE_CONNECTION=database

MAIL_MAILER=resend
MAIL_HOST=localhost
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="suporte@eapacksmt5.com"
MAIL_FROM_NAME="${APP_NAME}"
RESEND_KEY=__RESEND_KEY__

STRIPE_KEY=__STRIPE_KEY__
STRIPE_SECRET=__STRIPE_SECRET__
STRIPE_WEBHOOK_SECRET=__STRIPE_WEBHOOK_SECRET__

AUTH0_CLIENT_ID=__AUTH0_CLIENT_ID__
AUTH0_CLIENT_SECRET=__AUTH0_CLIENT_SECRET__
AUTH0_BASE_URL=__AUTH0_BASE_URL__

GOOGLE_CLIENT_ID=__GOOGLE_CLIENT_ID__
GOOGLE_CLIENT_SECRET=__GOOGLE_CLIENT_SECRET__

FACEBOOK_CLIENT_ID=__FACEBOOK_CLIENT_ID__
FACEBOOK_CLIENT_SECRET=__FACEBOOK_CLIENT_SECRET__

APPLE_CLIENT_ID=__APPLE_CLIENT_ID__
APPLE_CLIENT_SECRET=__APPLE_CLIENT_SECRET__

BROADCAST_DRIVER=log
FILESYSTEM_DISK=local
ENVEOF

# Replace APP_KEY
sed -i "s|base64:__APP_KEY__|base64:$APP_KEY|" .env.production

echo ""
echo "⚠️  IMPORTANTE: Precisas de preencher as secrets no .env.production"
echo "   Edita o ficheiro: nano ~/eapacksmt5/.env.production"
echo ""
echo "   Variáveis que precisam de valores reais:"
echo "   - RESEND_KEY"
echo "   - STRIPE_KEY, STRIPE_SECRET, STRRIPE_WEBHOOK_SECRET"
echo "   - AUTH0_CLIENT_ID, AUTH0_CLIENT_SECRET, AUTH0_BASE_URL"
echo "   - GOOGLE_CLIENT_ID, GOOGLE_CLIENT_SECRET"
echo "   - FACEBOOK_CLIENT_ID, FACEBOOK_CLIENT_SECRET"
echo "   - APPLE_CLIENT_ID, APPLE_CLIENT_SECRET"
echo ""
echo "   Depois de preencher, corre:"
echo "   cd ~/eapacksmt5 && docker compose -f docker/docker-compose.aws.yml up --build -d"
echo ""
