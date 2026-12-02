# syntax=docker/dockerfile:1
FROM dunglas/frankenphp:1-php8.5-trixie

WORKDIR /app

RUN install-php-extensions \
    @composer \
    pdo_sqlite \
    intl \
    zip \
    gd \
    bcmath \
    exif \
    opcache

EXPOSE 8000
