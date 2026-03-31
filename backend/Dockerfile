FROM php:8.4-fpm-alpine

RUN apk add --no-cache bash curl git unzip libpng-dev oniguruma-dev libxml2-dev \
    && docker-php-ext-install pdo pdo_mysql mbstring

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html