FROM php:8.2-fpm-alpine

# Обновляем пакеты и устанавливаем PDO
RUN apk update && apk upgrade
RUN apk add --no-cache \
    pcre-dev \
    ${PHPIZE_DEPS}

# Устанавливаем PDO MySQL
RUN docker-php-ext-install pdo_mysql pdo

# Чистим кэш
RUN apk del ${PHPIZE_DEPS}
RUN rm -rf /var/cache/apk/*

WORKDIR /var/www/html