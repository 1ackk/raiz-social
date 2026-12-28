ARG PHP_VERSION=8.4
FROM php:${PHP_VERSION}-fpm

ARG HOST_UID=1000
ARG HOST_GID=1000

# gd necesita WebP y JPEG para las fotos (App\Support\Photo), y exif para enderezarlas.
# pdo_sqlite, que usan los tests, ya viene en la imagen oficial
RUN apt-get update && apt-get install -y --no-install-recommends \
        git unzip \
        libzip-dev libpng-dev libjpeg-dev libwebp-dev libicu-dev \
    && docker-php-ext-configure gd --with-jpeg --with-webp \
    && docker-php-ext-install -j"$(nproc)" pdo_mysql exif gd intl pcntl zip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
ENV COMPOSER_HOME=/tmp/composer

# Tinker (php artisan tinker) es la consola de Laravel: permite probar modelos,
# relaciones y consultas sin crear una ruta. Guarda su configuración en la carpeta
# personal del usuario (HOME), pero la de www-data es /var/www, donde no tiene permiso
# para escribir, y se cerraba con un error. En /tmp sí puede
ENV HOME=/tmp

RUN cp "$PHP_INI_DIR/php.ini-development" "$PHP_INI_DIR/php.ini"
COPY local.ini "$PHP_INI_DIR/conf.d/zz-local.ini"

# www-data con tu mismo usuario, para que los ficheros creados no sean de root
RUN groupmod -o -g ${HOST_GID} www-data && usermod -o -u ${HOST_UID} -g ${HOST_GID} www-data

WORKDIR /var/www/html
EXPOSE 9000
CMD ["php-fpm"]
