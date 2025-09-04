FROM php:8.3-apache

RUN docker-php-ext-install pdo_mysql
RUN a2enmod rewrite

WORKDIR /var/www/html
COPY public/ /var/www/html/
COPY templates/ /var/www/html/templates/
COPY src/ /var/www/html/src/
COPY config/ /var/www/html/config/
