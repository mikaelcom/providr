FROM php:7.2-apache as php

RUN apt-get update \
    && apt-get upgrade -yq \
    && apt-get install -y libxml2-dev git zip zlib1g gnupg2 \
    && docker-php-ext-install soap intl pdo_mysql

RUN curl -sL https://deb.nodesource.com/setup_10.x | bash \
    && apt-get install -y nodejs \
    && npm install -g bower

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
COPY .docker/000-default.conf /etc/apache2/sites-available/000-default.conf
COPY .docker/php.ini /usr/local/etc/php/

WORKDIR /var/www/html

ENV COMPOSER_ALLOW_SUPERUSER=1
ARG APP_ENV=dev

# prevent the reinstallation of vendors at every changes in the source code
COPY composer.json composer.lock bower.json .bowerrc ./
RUN composer install --prefer-dist --no-autoloader --no-scripts --no-progress --no-suggest; \
	composer clear-cache; \
	bower install --allow-root

COPY . ./

RUN composer dump-autoload --classmap-authoritative; \
	composer run-script post-install-cmd; \
	chmod +x bin/console; \
	bin/console assets: --symlink; \
    bin/console assetic:dump

RUN a2enmod rewrite \
    && usermod -u 1000 www-data \
    && chown -R www-data:www-data /var/www/html
