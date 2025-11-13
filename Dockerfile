# 1. Gunakan PHP 8.2 dengan Apache
FROM php:8.2-apache

# 2. Install Library Pendukung (Untuk QR Code, PDF, Database)
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libzip-dev \
    zip \
    unzip \
    git \
    libicu-dev

# 3. Aktifkan Ekstensi PHP yang wajib buat CI4
RUN docker-php-ext-install gd intl mysqli pdo pdo_mysql zip

# 4. Aktifkan Mod Rewrite Apache (Supaya URL rapi tanpa index.php)
RUN a2enmod rewrite

# 5. Install Composer (Manajer Paket PHP)
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 6. Set Folder Kerja
WORKDIR /var/www/html

# 7. Copy Semua File Project ke Server
COPY . .

# 8. Install Library via Composer
RUN composer install --no-dev --optimize-autoloader

# 9. Atur Document Root ke folder /public (Standar Keamanan CI4)
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf

# 10. Beri Hak Akses ke Folder Writable (Agar bisa upload gambar/cache)
RUN chown -R www-data:www-data /var/www/html/writable
RUN chown -R www-data:www-data /var/www/html/public/uploads
RUN chmod -R 777 /var/www/html/writable
RUN chmod -R 777 /var/www/html/public/uploads

# 11. Buka Port 80 (Standar Web)
EXPOSE 80