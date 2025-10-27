# Gunakan image PHP resmi dengan Apache
FROM php:8.2-apache

# Install ekstensi yang dibutuhkan Laravel
RUN docker-php-ext-install pdo pdo_mysql

# Aktifkan mod_rewrite untuk Laravel routing
RUN a2enmod rewrite

# Salin semua file project ke dalam container
COPY . /var/www/html

# Set working directory
WORKDIR /var/www/html

# Ubah permission supaya Laravel bisa nulis ke storage & cache
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
RUN chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Install dependensi Laravel
RUN composer install --no-dev --optimize-autoloader

# Ekspos port 80 untuk Apache
EXPOSE 80

# Jalankan Apache di foreground
CMD ["apache2-foreground"]
