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
    nodejs \
    npm

# Instalar extensões PHP necessárias
RUN docker-php-ext-install \
    bcmath \
    ctype \
    curl \
    dom \
    fileinfo \
    filter \
    intl \
    mbstring \
    pdo \
    pdo_sqlite \
    session \
    tokenizer \
    xml \
    zip

# Instalar Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Definir diretório de trabalho
WORKDIR /app

# Copiar ficheiros do projeto
COPY . .

# Instalar dependências PHP (ignorar requisitos de plataforma para evitar conflitos)
RUN composer install --no-dev --optimize-autoloader --no-interaction --ignore-platform-req=ext-bcmath

# Instalar dependências Node.js e compilar assets
RUN npm ci && npm run build

# Cache de configurações Laravel
RUN php artisan config:cache && \
    php artisan route:cache && \
    php artisan view:cache

# Criar base de dados SQLite e correr migrations
RUN touch database/database.sqlite && \
    php artisan migrate --force

# Permissões
RUN chmod -R 775 storage bootstrap/cache

# Expor porta
EXPOSE 8000

# Comando de arranque
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
