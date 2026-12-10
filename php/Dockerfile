FROM php:8.2-fpm

RUN docker-php-ext-install pdo_mysql

WORKDIR /var/www/html
COPY src/ /var/www/html/

ENV DB_HOST=db \
    DB_NAME=appdb \
    DB_USER=appuser \
    DB_PASS=apppassword

EXPOSE 9000
