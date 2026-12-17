FROM php:8.4-apache

# Dépendances système et extensions PHP requises par CakePHP 5.4.5, PostgreSQL et GD/WebP
RUN apt-get update && apt-get install -y --no-install-recommends \
        libicu-dev \
        libpq-dev \
        libpng-dev \
        libjpeg62-turbo-dev \
        libwebp-dev \
        libfreetype6-dev \
        git \
        unzip \
    && docker-php-ext-configure gd --with-jpeg --with-webp --with-freetype \
    && docker-php-ext-install -j"$(nproc)" intl pdo_pgsql gd opcache \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Installation des dépendances PHP de production
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --prefer-dist --optimize-autoloader --no-interaction

# Code source de l'application
COPY . .

# Configuration locale de production (lit DATABASE_URL, SECURITY_SALT, RENDER_EXTERNAL_URL)
COPY docker/app_local.prod.php /var/www/html/config/app_local.php

# Configuration Apache pointant sur webroot/
COPY docker/apache-vhost.conf /etc/apache2/sites-available/000-default.conf

# Script d'entrée (migrations, seeds idempotents et port dynamique Render)
COPY docker/entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN sed -i 's/\r$//' /usr/local/bin/docker-entrypoint.sh \
    && chmod +x /usr/local/bin/docker-entrypoint.sh \
    && mkdir -p /var/www/html/tmp /var/www/html/logs /var/www/html/webroot/img/plats \
    && chown -R www-data:www-data /var/www/html/tmp /var/www/html/logs /var/www/html/webroot/img/plats

EXPOSE 8080

ENTRYPOINT ["/usr/local/bin/docker-entrypoint.sh"]
