
FROM php:8.4-apache

RUN a2enmod rewrite headers

RUN docker-php-ext-install \
    pdo \
    pdo_mysql \
    mysqli

COPY apache/000-default.conf /etc/apache2/sites-available/000-default.conf
COPY php/php.ini /usr/local/etc/php/php.ini

WORKDIR /var/www/html
