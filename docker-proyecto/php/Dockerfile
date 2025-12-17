FROM php:8.2-fpm

RUN apt-get update && apt-get install -y \
    default-mysql-client \
    libzip-dev \
    unzip \
 && docker-php-ext-install pdo_mysql zip

WORKDIR /var/www/html

CMD ["php-fpm"]
