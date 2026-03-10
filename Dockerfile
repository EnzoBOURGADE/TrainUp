FROM php:8.2-apache

# Dépendances système pour intl
RUN apt-get update && apt-get install -y --no-install-recommends \
    pkg-config \
    libicu-dev \
    unzip \
    git \
    && rm -rf /var/lib/apt/lists/*

# Extensions PHP
RUN docker-php-ext-configure intl \
    && docker-php-ext-install \
        intl \
        mysqli \
        pdo \
        pdo_mysql \
        opcache

# Apache
RUN a2enmod rewrite

# DocumentRoot CodeIgniter 4
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri \
    -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' \
    /etc/apache2/sites-available/*.conf \
    /etc/apache2/apache2.conf \
    /etc/apache2/conf-available/*.conf

WORKDIR /var/www/html

# ---- COMPOSER ----
COPY composer.json composer.lock ./

RUN php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');" \
 && php composer-setup.php --install-dir=/usr/local/bin --filename=composer \
 && rm composer-setup.php

# Installer les dépendances (vendor DANS l’image)
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Copier le reste du projet
COPY . .
