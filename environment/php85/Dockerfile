FROM php:8.5-fpm-alpine

ADD --chmod=0755 https://github.com/mlocati/docker-php-extension-installer/releases/latest/download/install-php-extensions /usr/local/bin/

RUN apk add --no-cache \
    git \
    curl \
    libpng-dev \
    oniguruma-dev \
    libxml2-dev \
    postgresql-dev \
    libzip-dev \
    zip \
    unzip \
    supervisor \
    postgresql-client \
    bash \
    shadow \
    autoconf \
    g++ \
    make \
    freetype-dev \
    unzip \
    libwebp-dev \
    libjpeg-turbo-dev \
    libpng-dev

RUN apk add --no-cache nodejs npm

RUN docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp  &&\
    install-php-extensions \
       pdo \
       pdo_pgsql \
       pdo_mysql \
       mbstring \
       xml \
       bcmath \
       zip \
       redis \
       gd \
       pcntl \
       soap

RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

WORKDIR /var/www/projects

# Add shell alias for 'php artisan' command
# Create both an executable wrapper and shell aliases for maximum compatibility
RUN echo '#!/bin/sh' > /usr/local/bin/a && \
    echo 'exec php artisan "$@"' >> /usr/local/bin/a && \
    chmod +x /usr/local/bin/a && \
    echo 'alias a="php artisan"' > /etc/profile.d/artisan-alias.sh && \
    chmod +x /etc/profile.d/artisan-alias.sh && \
    echo 'alias a="php artisan"' >> /root/.bashrc && \
    echo 'alias a="php artisan"' >> /root/.profile && \
    mkdir -p /home/www-data && \
    echo 'alias a="php artisan"' >> /home/www-data/.bashrc && \
    echo 'alias a="php artisan"' >> /home/www-data/.profile

EXPOSE 9000

CMD ["php-fpm"]
