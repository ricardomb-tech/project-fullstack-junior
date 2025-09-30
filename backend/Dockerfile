FROM php:8.2-fpm

WORKDIR /var/www

# Instala dependencias del sistema y extensiones necesarias para PostgreSQL
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    git \
    curl \
    libpq-dev \
    && docker-php-ext-install pdo pdo_pgsql

# Instala Composer
COPY --from=composer:2.5 /usr/bin/composer /usr/bin/composer

# Copia composer.lock y composer.json primero para aprovechar la cache
COPY composer.lock composer.json ./
RUN composer install --optimize-autoloader --no-dev

# Copia el resto del código
COPY . /var/www

# Permisos para Laravel
RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache || true
RUN chown -R www-data:www-data /var/www

EXPOSE 8000

CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
