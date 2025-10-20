FROM php:8.3-fpm

WORKDIR /var/www

RUN apt-get update && apt-get install -y  \
    curl \
    build-essential \
    libmemcached-dev \
    libmcrypt-dev \
    libxml2-dev \
    autoconf \
    openssl \
    libpq-dev \
    libzip-dev \
    libonig-dev \
    zip \
    unzip

RUN apt-get clean && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-install pgsql pdo pdo_pgsql pcntl mbstring bcmath zip

RUN pecl install xdebug \
    && docker-php-ext-enable xdebug

RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

RUN groupadd -g 1000 www
RUN useradd -u 1000 -ms /bin/bash -g www www

COPY --chown=www:www . /var/www

COPY docker/php/conf.d/xdebug.ini /usr/local/etc/php/conf.d/99-xdebug.ini

USER www
