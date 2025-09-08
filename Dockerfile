FROM php:8.2-apache

# ------------------------------
# Install system dependencies
# ------------------------------
RUN apt-get update && apt-get install -y --no-install-recommends \
    libjpeg-dev libpng-dev libwebp-dev libzip-dev \
    libonig-dev libicu-dev unzip less git curl wget \
 && rm -rf /var/lib/apt/lists/*

# ------------------------------
# Install PHP extensions for WordPress
# ------------------------------
RUN docker-php-ext-configure gd --with-jpeg --with-webp \
 && docker-php-ext-install -j$(nproc) gd mysqli pdo pdo_mysql zip intl opcache

# ------------------------------
# Apache configuration
# ------------------------------
RUN a2enmod rewrite headers expires \
 && printf '<Directory /var/www/html>\n  AllowOverride All\n  Require all granted\n</Directory>\n' \
    > /etc/apache2/conf-available/wordpress.conf \
 && a2enconf wordpress

# ------------------------------
# PHP runtime configuration
# ------------------------------
RUN { \
  echo 'upload_max_filesize=64M'; \
  echo 'post_max_size=64M'; \
  echo 'max_execution_time=300'; \
  echo 'memory_limit=256M'; \
} > /usr/local/etc/php/conf.d/wp.ini

# ------------------------------
# WP-CLI setup
# ------------------------------
RUN mkdir -p /var/www/.wp-cli/cache \
 && chown -R www-data:www-data /var/www/.wp-cli \
 && curl -fsSL https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar -o /usr/local/bin/wp \
 && chmod +x /usr/local/bin/wp
ENV WP_CLI_CACHE_DIR=/var/www/.wp-cli/cache

# ------------------------------
# Prepare WordPress docroot
# ------------------------------
RUN mkdir -p /var/www/html \
 && chown -R www-data:www-data /var/www/html
WORKDIR /var/www/html

# ------------------------------
# Entrypoint
# ------------------------------
COPY entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh

ENTRYPOINT ["/entrypoint.sh"]
CMD ["apache2-foreground"]
