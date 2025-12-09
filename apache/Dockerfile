FROM php:8.1-apache

RUN apt-get update && apt-get install -y \
    default-mysql-client \
    libaprutil1-dbd-mysql \
    libxml2-dev \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && docker-php-ext-install pdo_mysql mysqli soap

RUN a2enmod dbd authn_dbd

ENV APACHE_DOCUMENT_ROOT /var/www/restaurant/public