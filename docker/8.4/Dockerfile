FROM php:8.4-fpm-alpine3.21

WORKDIR /var/www/html

ARG APP_ENV=development

ARG XDEBUG_VERSION=3.4.3

COPY --from=mlocati/php-extension-installer /usr/bin/install-php-extensions /usr/local/bin/

RUN apk update --no-cache && apk upgrade --no-cache \
    && apk add --no-cache \
      bash \
      git \
      icu-dev \
      libzip-dev \
      mysql-client \
      nodejs \
      npm \
      pnpm \
      supervisor \
      unzip \
      zip \
    && install-php-extensions \
      bcmath \
      intl \
      mysqli \
      pcov \
      pdo_mysql \
      soap \
      xml \
      xdebug-$XDEBUG_VERSION \
      zip \
    && rm -rf /var/cache/apk/*

COPY --from=composer:latest /usr/bin/composer /usr/local/bin/composer

RUN  composer self-update --stable \
     && composer global require rector/rector laravel/pint phpstan/phpstan --dev

ENV PATH="/root/.composer/vendor/bin:$PATH"

COPY php.ini /usr/local/etc/php/php.ini

COPY conf.d/* /usr/local/etc/php/conf.d/*

COPY supervisord.conf /etc/supervisor/conf.d/supervisord.conf

COPY docker-entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 9000

EXPOSE 5173

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
