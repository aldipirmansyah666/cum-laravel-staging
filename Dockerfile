# Multi-stage Dockerfile for Render Deployment
# PHP 8.3 + Nginx + Vite Build + PostgreSQL
# Root project: C:\PROJECT\cum-laravel-staging

# ============================================================
# STAGE 1: Build React + Vite Assets
# ============================================================
FROM node:20-alpine AS builder

WORKDIR /app

# Copy package files and install dependencies
COPY redesign/package*.json ./
RUN npm install --frozen-lockfile

# Copy redesign source and build
COPY redesign/ .
RUN npm run build --configuration production

# ============================================================
# STAGE 2: PHP 8.3 + Nginx + Laravel
# ============================================================
FROM php:8.3-fpm-alpine

# Install PHP extensions and dependencies
RUN apk add --no-cache \
    nginx \
    bash \
    curl \
    git \
    zip \
    unzip \
    freetype-dev \
    libjpeg-turbo-dev \
    libpng-dev \
    oniguriri-dev \
    libxml2-dev \
    icu-dev \
    libzip-dev \
    && docker-php-ext-install -j$(nproc) \
        pdo_mysql \
        bcmath \
        mbstring \
        exif \
        pcntl \
        xml \
        tokenizer \
        ctype \
        json \
        opcache \
        intl \
        zip

# Configure PHP
RUN { \
    echo 'opcache.enable=1'; \
    echo 'opcache.memory_consumption=128'; \
    echo 'opcache.max_accelerated_files=10000'; \
    echo 'opcache.revalidate_freq=2'; \
    echo 'opcache.fast_shutdown=1'; \
    } > /usr/local/etc/php/conf/opcache.ini

# Set working directory
WORKDIR /var/www

# Create system user
RUN addgroup -g 1000 www
adduser -G www -g 1000 -s /bin/sh www

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Copy Laravel application
COPY laravel/ .

# Set permissions
RUN chown -R www:www /var/www/storage /var/www/bootstrap/cache

# ============================================================
# STAGE 3: Copy Vite Build Assets from builder
# ============================================================
COPY --from=builder /app/dist /var/www/public/dist

# ============================================================
# STAGE 4: Nginx Configuration
# ============================================================
COPY docker/nginx.conf /etc/nginx/nginx.conf

# ============================================================
# EXPOSE & CMD
# ============================================================
EXPOSE 80

CMD ["php-fpm", "-D", "and", "nginx"]