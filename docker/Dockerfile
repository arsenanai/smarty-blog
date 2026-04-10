FROM node:alpine AS asset-builder
WORKDIR /app
COPY package.json ./
RUN npm install
COPY . .
RUN npm run build

FROM php:8.4-fpm-alpine

RUN apk add --no-cache nginx git unzip zip libpq-dev $PHPIZE_DEPS \
    && docker-php-ext-install pdo_mysql opcache

RUN echo "memory_limit = 32M" > /usr/local/etc/php/conf.d/memory.ini \
    && echo 'opcache.enable=1' > /usr/local/etc/php/conf.d/opcache.ini \
    && echo 'opcache.memory_consumption=32' >> /usr/local/etc/php/conf.d/opcache.ini

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY composer.json composer.lock ./
RUN composer install --no-dev --optimize-autoloader

COPY . .

COPY --from=asset-builder /app/public/build/ ./public/build/

RUN mkdir -p /run/nginx
COPY docker/nginx.conf /etc/nginx/http.d/default.conf

RUN mkdir -p templates_c cache && chown -R www-data:www-data templates_c cache

CMD ["sh", "-c", "php-fpm -D && nginx -g 'daemon off;'"]
