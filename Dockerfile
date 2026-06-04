FROM php:8.0-fpm

# Set working directory
WORKDIR /app

# Install system dependencies with retries and minimal extra packages
RUN set -eux; \
    apt-get update || (sleep 5 && apt-get update); \
    apt-get install -y --no-install-recommends \
    ca-certificates \
    apt-transport-https \
    gnupg \
    dirmngr \
    git \
    curl \
    libpq-dev \
    libfreetype6-dev \
    libjpeg62-turbo-dev \
    libpng-dev \
    libzip-dev \
    zip \
    unzip \
    supervisor; \
    docker-php-ext-configure gd --with-freetype --with-jpeg; \
    docker-php-ext-install -j"$(nproc)" pdo_mysql zip gd; \
    pecl install redis && docker-php-ext-enable redis; \
    rm -rf /var/lib/apt/lists/* /tmp/pear;

# Install Composer and dependencies
COPY composer.json composer.lock .env.example /app/
RUN set -eux; \
    curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer; \
    composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction --no-scripts

# Copy application source after dependencies are installed so Composer scripts can find artisan
COPY . /app/

# Regenerate optimized autoload files and run Composer/Laravel post-autoload scripts
RUN set -eux; \
    composer dump-autoload --optimize --no-interaction

# Ensure runtime directories exist and set permissions
RUN mkdir -p /app/storage /app/bootstrap/cache && \
    chown -R www-data:www-data /app/storage /app/bootstrap/cache

# Expose port (for reference, Nginx will handle the actual listening)
EXPOSE 9000

CMD ["php-fpm"]
