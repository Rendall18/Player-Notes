FROM php:8.3-cli

# System deps + PHP extensions for Laravel + Postgres
RUN apt-get update && apt-get install -y \
    git unzip libpq-dev libzip-dev libexif-dev libjpeg-dev libpng-dev \
  && docker-php-ext-install pdo_pgsql \
  && docker-php-ext-install zip \
  && docker-php-ext-install exif \
  && docker-php-ext-configure gd --with-jpeg \
  && docker-php-ext-install gd \
  && rm -rf /var/lib/apt/lists/*

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Install PHP deps (will reuse cache if composer.lock unchanged)
COPY composer.json composer.lock* ./
RUN composer install --no-interaction --prefer-dist --no-progress

# Copy the rest (for initial build)
COPY . .
