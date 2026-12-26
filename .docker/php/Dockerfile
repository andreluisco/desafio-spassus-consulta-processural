FROM dunglas/frankenphp:1-php8.6

# Serve plain HTTP on port 80 for any host name
ENV SERVER_NAME=:80

# git and unzip are used by Composer
RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip \
    && rm -rf /var/lib/apt/lists/*

RUN install-php-extensions intl mbstring pdo_pgsql zip

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
ENV COMPOSER_ALLOW_SUPERUSER=1

COPY .docker/php/php.ini $PHP_INI_DIR/conf.d/app.ini
COPY .docker/php/Caddyfile /etc/frankenphp/Caddyfile

WORKDIR /app
