FROM php:8.3-fpm-alpine

# Install system dependencies & libraries for WebP and Poppler
RUN apk add --no-cache \
    bash \
    curl \
    git \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    libwebp-dev \
    libzip-dev \
    poppler-utils \
    mysql-client \
    shadow \
    su-exec

# Configure and install PHP extensions
RUN docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j$(nproc) \
        pdo_mysql \
        gd \
        zip \
        bcmath \
        pcntl \
        exif

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Adjust permissions
RUN adduser -D -u 1000 -s /bin/bash www \
    && chown -R www:www /var/www/html

USER www

EXPOSE 9000
CMD ["php-fpm"]

