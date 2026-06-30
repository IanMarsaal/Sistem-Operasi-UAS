FROM php:8.3-apache

# Install extension MySQL untuk PHP Native (mysqli dan pdo)
RUN apt-get update && apt-get install -y \
    && docker-php-ext-install mysqli pdo pdo_mysql

# Aktifkan rewrite module Apache (jika nanti butuh URL rapi)
RUN a2enmod rewrite

WORKDIR /var/www/html
EXPOSE 80