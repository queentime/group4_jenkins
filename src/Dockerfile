FROM php:8.1-apache
COPY src/ /var/www/html/
RUN apt-get update && apt-get install -y default-mysql-client && docker-php-ext-install mysqli && a2enmod rewrite
EXPOSE 80