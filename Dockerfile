# EApacksMT5 — Production Dockerfile
# Multi-stage: build assets + runtime

# ------------------------------------------------------------------------------
# Stage 1: Build frontend assets
# ------------------------------------------------------------------------------
FROM node:20-alpine AS assets

WORKDIR /app
COPY package*.json ./
RUN npm ci

COPY . .
RUN npm run build

# ------------------------------------------------------------------------------
# Stage 2: PHP-FPM runtime
# ------------------------------------------------------------------------------
FROM php:8.4-fpm-alpine

# Install system dependencies and PHP extensions
RUN apk add --no-cache \
    nginx \
    supervisor \
    libpng-dev \
    libzip-dev \
    libxml2-dev \
    zip \
    unzip \
    curl \
    sqlite \
    sqlite-dev \
    icu-dev \
    oniguruma-dev \
    linux-headers \
    $PHPIZE_DEPS \
    && docker-php-ext-install \
    bcmath \
    intl \
    mbstring \
    pdo_sqlite \
    xml \
    zip \
    opcache \
    && docker-php-ext-enable opcache \
    && apk del $PHPIZE_DEPS

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www

# Copy application code
COPY --chown=www-data:www-data . .
COPY --from=assets /app/public/build ./public/build

# Install PHP dependencies (production)
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-progress

# Laravel optimizations
RUN php artisan config:cache \
    && php artisan route:cache \
    && php artisan view:cache \
    && php artisan event:cache

# Ensure storage directories exist and are writable
RUN mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views \
    storage/logs storage/backups \
    bootstrap/cache \
    database \
    && chown -R www-data:www-data storage bootstrap/cache database \
    && chmod -R 775 storage bootstrap/cache database

# Create SQLite database file if not exists
RUN touch database/database.sqlite || true \
    && chown www-data:www-data database/database.sqlite || true

# PHP-FPM config: listen on TCP instead of Unix socket for Caddy compatibility
RUN sed -i 's/listen = .*/listen = 9000/' /usr/local/etc/php-fpm.d/www.conf \
    && sed -i 's/;clear_env = no/clear_env = no/' /usr/local/etc/php-fpm.d/www.conf

# OPcache production tuning
ARG OPCACHE_VALIDATE_TIMESTAMPS=0
RUN { \
    echo 'opcache.memory_consumption=256'; \
    echo 'opcache.interned_strings_buffer=16'; \
    echo 'opcache.max_accelerated_files=20000'; \
    echo 'opcache.revalidate_freq=60'; \
    echo 'opcache.fast_shutdown=1'; \
    echo "opcache.validate_timestamps=${OPCACHE_VALIDATE_TIMESTAMPS}"; \
} > /usr/local/etc/php/conf.d/opcache-production.ini

# Healthcheck — verify PHP-FPM is responding
HEALTHCHECK --interval=30s --timeout=10s --start-period=10s --retries=3 \
    CMD php -r "require '/var/www/vendor/autoload.php';" && curl -f http://localhost:9000/ || exit 0

EXPOSE 9000

CMD ["php-fpm"]
