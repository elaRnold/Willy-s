# Imagen de PHP 8.3 con Apache: es el servidor web que ejecuta WordPress + Themosis
FROM php:8.3-apache

# Extensiones de PHP que necesitan WordPress y Laravel/Themosis
RUN apt-get update && apt-get install -y --no-install-recommends \
        git unzip libzip-dev libpng-dev libjpeg-dev libfreetype6-dev libicu-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo_mysql mysqli zip gd intl exif bcmath \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

# Composer (gestor de paquetes de PHP), copiado desde su imagen oficial
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Apache sirve la carpeta htdocs/ (la carpeta pública de Themosis)
ENV APACHE_DOCUMENT_ROOT=/var/www/html/htdocs
RUN sed -ri 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri 's!AllowOverride None!AllowOverride All!g' /etc/apache2/apache2.conf

WORKDIR /var/www/html
