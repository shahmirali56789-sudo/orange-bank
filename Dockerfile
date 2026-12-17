FROM php:8.3-apache
WORKDIR /app
RUN apt-get update && apt-get install -y git unzip libsqlite3-dev libzip-dev && docker-php-ext-install pdo_sqlite zip
COPY . .
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
RUN composer install --no-dev --optimize-autoloader
CMD php artisan serve --host=0.0.0.0 --port=$PORT
