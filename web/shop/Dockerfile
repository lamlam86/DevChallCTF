FROM php:8.2-apache

RUN apt-get update \
  && apt-get install -y libsqlite3-dev libzip-dev \
  && docker-php-ext-install mysqli pdo_mysql pdo_sqlite \
  && docker-php-ext-enable mysqli \
  && a2enmod rewrite

RUN sed -i 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

WORKDIR /var/www/html
COPY . /var/www/html
RUN chown -R www-data:www-data /var/www/html
