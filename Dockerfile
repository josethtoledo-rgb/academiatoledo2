FROM php:8.4-cli
RUN docker-php-ext-install mysqli pdo_mysql
WORKDIR /app
COPY . /app
CMD php -S 0.0.0.0:$PORT -t /app