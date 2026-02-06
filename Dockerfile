FROM php:8.2-apache

# Install extension yang dibutuhkan PHP untuk MySQL
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Aktifkan mod rewrite (berguna kalau nanti pakai routing)
RUN a2enmod rewrite

# Set document root ke /var/www/html (default)
WORKDIR /var/www/html

# Copy custom php settings (opsional)
COPY php.ini /usr/local/etc/php/conf.d/custom.ini

# Permission folder uploads (penting untuk upload file)
RUN mkdir -p /var/www/html/uploads && chmod -R 777 /var/www/html/uploads
