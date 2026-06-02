# Multi-stage build: Node.js para assets + PHP para aplicação
FROM node:20-alpine AS node-builder

WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci

COPY . .
RUN npm run build

# Stage 2: PHP runtime
FROM php:8.4-fpm-alpine

# Instalar dependências do sistema
RUN apk add --no-cache \
    bash \
    curl \
    git \
    unzip \
    zip \
    libzip-dev \
    oniguruma-dev \
    libxml2-dev \
    curl-dev \
    openssl-dev \
    icu-dev \
    sqlite-dev \
    fcgi

# Instalar extensões PHP
RUN docker-php-ext-install \
    bcmath \
    intl \
    pdo_sqlite \
    zip

# Instalar Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Copiar ficheiros do projeto
COPY . .

# Copiar assets compilados do stage Node.js
COPY --from=node-builder /app/public/build ./public/build

# Instalar dependências PHP (sem dev)
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Permissões
RUN chmod -R 775 storage bootstrap/cache database

# Expor porta do PHP-FPM
EXPOSE 9000

CMD ["php-fpm"]
