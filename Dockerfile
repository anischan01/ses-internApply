FROM php:8.2-apache

RUN docker-php-ext-install mysqli pdo pdo_mysql
RUN a2enmod rewrite headers
RUN echo "expose_php = off" >> /usr/local/etc/php/conf.d/security.ini

COPY . /var/www/html/
RUN chown -R www-data:www-data /var/www/html/

EXPOSE 80