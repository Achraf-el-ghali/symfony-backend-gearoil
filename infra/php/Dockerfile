FROM php:8.3-fpm

ARG BUILD_ARGUMENT_ENV=dev
ENV APP_HOME=/var/www/html

# Install system dependencies
RUN apt-get update && apt-get upgrade -y && apt-get install -y \
      bash-completion \
      fish \
      procps \
      nano \
      git \
      unzip \
      libicu-dev \
      zlib1g-dev \
      libxml2-dev \
      libreadline-dev \
      supervisor \
      cron \
      sudo \
      libzip-dev \
      wget \
      libssl-dev \
      librdkafka-dev \
    && pecl install mongodb redis rdkafka \
    && docker-php-ext-configure intl \
    && docker-php-ext-install \
      sockets \
      intl \
      opcache \
      zip \
    && docker-php-ext-enable mongodb redis rdkafka \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
RUN chmod +x /usr/bin/composer
ENV COMPOSER_ALLOW_SUPERUSER=1

# Enable Composer autocompletion
RUN composer completion bash > /etc/bash_completion.d/composer

# Set working directory
WORKDIR $APP_HOME

# Install APCu cache
RUN mkdir -p /usr/src/php/ext/apcu && \
    curl -fsSL https://pecl.php.net/get/apcu | tar xvz -C "/usr/src/php/ext/apcu" --strip 1 && \
    docker-php-ext-install apcu

# Install Xdebug (dev only)
RUN pecl install xdebug-3.3.1 && \
    docker-php-ext-enable xdebug

USER root
