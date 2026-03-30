# SIBEKEN - Dockerfile PHP 8.2 Apache
FROM php:8.2-apache

# 1. Update & instal dependensi sistem dan ekstensi PHP
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libzip-dev \
    zip \
    unzip \
    git \
    curl \
    libicu-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo_mysql gd zip intl bcmath opcache

# 2. Aktifkan mod_rewrite Apache untuk routing Laravel
RUN a2enmod rewrite

# 3. Instal Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 4. Instal Node.js & NPM (untuk build Vite)
RUN curl -fsSL https://deb.nodesource.com/setup_18.x | bash - \
    && apt-get install -y nodejs

# 5. Salin kode aplikasi
WORKDIR /var/www/html
COPY . .

# 6. Jalankan instalasi dependensi
ENV COMPOSER_ALLOW_SUPERUSER=1
RUN composer install --no-dev --optimize-autoloader
RUN npm install && npm run build

# 7. Atur izin folder storage & cache
RUN chown -R www-data:www-data storage bootstrap/cache

# 8. Gunakan konfigurasi Apache kustom
COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf

# 9. Ekspos port
EXPOSE 80

# 10. Start Apache dan inisialisasi database (Opsional: jalankan migrasi di start script)
# CMD ["apache2-foreground"]
COPY --chmod=755 build.sh /usr/local/bin/start.sh
CMD ["/usr/local/bin/start.sh"]
