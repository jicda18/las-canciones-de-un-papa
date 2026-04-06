# --- Etapa 1: Compilación de Assets (Node.js) ---
FROM node:24-alpine AS assets-builder

WORKDIR /app

COPY package.json yarn.lock ./
RUN yarn install --frozen-lockfile

COPY . .
RUN yarn build

# --- Etapa 2: Dependencias de PHP (Composer) ---
FROM composer:2.9 AS vendor-builder

WORKDIR /app

RUN apk add --no-cache \
    $PHPIZE_DEPS \
    linux-headers \
    && docker-php-ext-install sockets

COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-interaction --no-progress

COPY . .
RUN composer dump-autoload --optimize
RUN php artisan package:discover --ansi

# --- Etapa 3: Imagen Final de Producción ---
FROM php:8.5-cli-alpine AS production

WORKDIR /var/www/html

# Instalación de extensiones necesarias para Postgres, Redis y Octane/RoadRunner
RUN apk add --no-cache $PHPIZE_DEPS \
    linux-headers \
    libpq-dev \
    libzip-dev \
    icu-dev \
    zip \
    unzip \
    bash \
    dcron \
    freetype-dev \
    libjpeg-turbo-dev \
    libpng-dev \
    && docker-php-ext-configure gd \
      --with-freetype \
      --with-jpeg \
    && docker-php-ext-install pgsql pdo_pgsql pcntl zip bcmath exif sockets intl gd \
    && printf "yes\n" | pecl install igbinary zstd redis \
    && docker-php-ext-enable igbinary redis zstd \
    && apk del $PHPIZE_DEPS

# Copiar el vendor generado para tener acceso a los binarios iniciales de octane
COPY . .
COPY --from=assets-builder /app/public/build ./public/build
COPY --from=vendor-builder /app/vendor ./vendor

# Instalar el servidor RoadRunner (Esto descargará el binario de RoadRunner en la carpeta raíz)
# RUN php artisan octane:install --server=roadrunner

# Configuración de producción de PHP
COPY docker/php/opcache.ini /usr/local/etc/php/conf.d/opcache.ini
COPY docker/php/php.ini /usr/local/etc/php/conf.d/php.ini

# Permisos correctos para Laravel
RUN chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# Copy cron scheduler and ensure crond is available
COPY docker/cron/scheduler /etc/crontabs/www-data
RUN chmod 0644 /etc/crontabs/www-data

# Puerto de RoadRunner / Octane
EXPOSE 8000

# Script de arranque
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

ENTRYPOINT ["entrypoint.sh"]

# Comando para arrancar Octane usando RoadRunner
CMD ["php", "artisan", "octane:start", "--server=roadrunner", "--host=0.0.0.0", "--port=8000"]
