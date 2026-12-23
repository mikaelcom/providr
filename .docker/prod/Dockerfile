# Image de production, déployée sur Kubernetes (dépôt mikaelcom/k8s, apps/providr/).
# L'image de développement reste .docker/Dockerfile.
#
# Une seule image pour les trois usages, choisis par la commande :
#   - web     : apache2-foreground (par défaut), port 8080, sans root ;
#   - worker  : supercronic /etc/providr/crontab (tâches planifiées) ;
#   - migrate : providr-migrate (schéma de la base), avant chaque déploiement.
#
# PHP 7.2, la version de l'ancien serveur (.rocketeer/events/before-symlink.php). Les fichiers de
# public/build sont versionnés : pas d'étape Node ici, comme sur l'ancien serveur.
FROM php:7.2-apache AS base

# Debian 10 (buster) n'est plus servie que par les archives.
RUN sed -i -e 's|http://deb.debian.org|http://archive.debian.org|g' \
        -e 's|http://security.debian.org|http://archive.debian.org|g' \
        -e '/buster-updates/d' /etc/apt/sources.list \
    && apt-get -o Acquire::Check-Valid-Until=false update \
    && apt-get upgrade -yq \
    && apt-get install -yq --no-install-recommends ca-certificates libicu-dev libxml2-dev unzip zlib1g-dev \
    && docker-php-ext-install -j"$(nproc)" intl opcache pdo_mysql soap zip \
    && rm -rf /var/lib/apt/lists/*

FROM base AS app

# Planificateur du worker : une ligne de crontab par commande, journaux sur la sortie standard.
ADD --chmod=0755 --checksum=sha256:ff32af9488866d5a3df7d65328ee94175c260d9e851d2cfb81d8764828543bee \
    https://github.com/aptible/supercronic/releases/download/v0.2.39/supercronic-linux-amd64 /usr/local/bin/supercronic

# Composer 1 : le verrou contient des greffons qui refusent Composer 2 (ocramius/package-versions).
COPY --from=composer:1.10 /usr/bin/composer /usr/bin/composer
COPY .docker/prod/php.ini /usr/local/etc/php/php.ini
COPY .docker/prod/apache.conf /etc/apache2/sites-available/000-default.conf
COPY --chmod=0755 .docker/prod/migrate.sh /usr/local/bin/providr-migrate
RUN a2enmod rewrite && echo 'Listen 8080' > /etc/apache2/ports.conf

WORKDIR /var/www/html
ENV APP_ENV=prod APP_DEBUG=0 COMPOSER_ALLOW_SUPERUSER=1 PHP_PATH=/usr/local/bin/php

COPY composer.json composer.lock symfony.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --no-interaction --prefer-dist \
    && composer clear-cache

COPY . .
# .env.local.php : l'application exige un fichier .env ; celui-ci, sans valeur, la fait lire les
# variables d'environnement du conteneur. Celles de build.env, factices, ne servent qu'à
# construire le cache et ne restent pas dans l'image : Symfony relit les vraies au démarrage.
RUN echo "<?php return [];" > .env.local.php \
    && composer dump-autoload --no-dev --classmap-authoritative \
    && mkdir -p var/cache var/log public/uploads public/wsdls /var/lib/providr/sessions \
    && (set -a && . ./.docker/prod/build.env && bin/console cache:clear && bin/console assets:install public) \
    && mkdir -p /var/lib/providr/composer \
    && php .docker/prod/composer-home.php > /var/lib/providr/composer/config.json \
    && chown -R www-data:www-data var public/uploads public/wsdls /var/lib/providr

# Composer embarqué du générateur de packages (voir composer-home.php).
ENV COMPOSER_HOME=/var/lib/providr/composer

USER 33:33
EXPOSE 8080
