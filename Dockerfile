FROM php:8.2-apache

RUN docker-php-ext-install mysqli pdo pdo_mysql
RUN a2enmod rewrite headers
RUN sed -i 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf
RUN printf '%s\n' \
    'Header always set X-Content-Type-Options "nosniff"' \
    'Header always set X-Frame-Options "SAMEORIGIN"' \
    'Header always set Referrer-Policy "strict-origin-when-cross-origin"' \
    > /etc/apache2/conf-available/security-headers.conf \
    && a2enconf security-headers
RUN echo "expose_php = Off" > /usr/local/etc/php/conf.d/security.ini

COPY . /var/www/html/
RUN chown -R www-data:www-data /var/www/html/

EXPOSE 80