# 1. Install the autoloader (without PHPUnit, which is only for development)
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
COPY src/ src/
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader

# 2. Apache serves only public/, so src/ and vendor/ cannot be opened from the web
FROM php:8.3-apache
WORKDIR /var/www/html
COPY src/ src/
COPY public/ public/
COPY --from=vendor /app/vendor/ vendor/
RUN sed -ri 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf \
    && echo 'expose_php = Off' > /usr/local/etc/php/conf.d/app.ini

# Render and Railway tell the container its port in $PORT
ENV PORT=8080
EXPOSE 8080
CMD ["sh", "-c", "sed -ri \"s/^Listen .*/Listen ${PORT}/\" /etc/apache2/ports.conf && sed -ri \"s/<VirtualHost \\*:[0-9]+>/<VirtualHost *:${PORT}>/\" /etc/apache2/sites-available/000-default.conf && exec apache2-foreground"]
