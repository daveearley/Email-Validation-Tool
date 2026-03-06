FROM php:8.5-fpm

RUN curl https://getcomposer.org/installer > composer-setup.php \
 && php composer-setup.php \
 && mv composer.phar /usr/local/bin/composer \
 && rm composer-setup.php

RUN apt-get update \
 && apt-get -y install git libicu-dev \
 && docker-php-ext-install intl \
 && apt-get clean; rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/* /usr/share/doc/*

WORKDIR /web

ADD . /web

RUN /usr/local/bin/composer install --prefer-dist --no-dev --no-interaction --optimize-autoloader
