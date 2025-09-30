# Stage 1: Build dependencies
FROM composer:2.5 AS vendor

WORKDIR /app

# Copia composer.json, composer.lock y artisan
COPY composer.json composer.lock artisan ./
# Si tienes composer.json en una subcarpeta, ajusta la ruta

# Opcional: Si composer necesita otros archivos, agrégalos aquí
# COPY app/ app/
# COPY bootstrap/ bootstrap/
# COPY config/ config/

COPY . .
RUN composer install --optimize-autoloader --no-dev

# Stage 2: App image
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

# Copia dependencias de Composer desde el stage anterior
COPY --from=vendor /app/vendor ./vendor
COPY . .

# Permisos para Laravel
RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache || true
RUN chown -R www-data:www-data /var/www

EXPOSE 8000

CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
