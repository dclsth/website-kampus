FROM php:8.2-apache

RUN apt-get update && apt-get install -y libpq-dev \
    && docker-php-ext-install pdo pdo_pgsql

COPY . /var/www/html/

RUN chown -r www-data:www-data /var/www/html \
    && chmod -r 755 /var/www/html

EXPOSE 80