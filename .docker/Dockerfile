FROM php:7.2-apache as php

RUN apt-get update \
    && apt-get upgrade -yq \
    && apt-get install -y libxml2-dev git zip zlib1g zlib1g-dev libzip-dev gnupg2 \
    && docker-php-ext-install soap intl pdo_mysql zip

RUN curl -sL https://deb.nodesource.com/setup_10.x | bash \
    && apt-get install -y nodejs \
    && npm install -g bower

RUN curl -sS https://dl.yarnpkg.com/debian/pubkey.gpg | apt-key add - \
    && echo "deb https://dl.yarnpkg.com/debian/ stable main" | tee /etc/apt/sources.list.d/yarn.list \
    && apt-get update \
    && apt-get install -y yarn

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
COPY .docker/000-default.conf /etc/apache2/sites-available/000-default.conf
COPY .docker/php.ini /usr/local/etc/php/

WORKDIR /var/www/html

ENV COMPOSER_ALLOW_SUPERUSER=1
ARG APP_ENV=dev

RUN a2enmod rewrite \
    && usermod -u 1000 www-data \
    && chown -R www-data:www-data /var/www/html
