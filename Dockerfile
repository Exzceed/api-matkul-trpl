FROM php:8.2-cli

# Install ekstensi wajib CodeIgniter 4 (intl dan mysqli)
RUN apt-get update && apt-get install -y \
    libicu-dev \
    unzip \
    git \
    && docker-php-ext-install intl mysqli pdo_mysql \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

# Install dependensi vendor CI4
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Buat semua folder writable (termasuk debugbar) dan beri izin tulis penuh
RUN mkdir -p writable/cache writable/debugbar writable/logs writable/session writable/uploads \
    && chmod -R 777 writable

# Jalankan server PHP dengan router script public/index.php agar routing API terbaca
CMD ["sh", "-c", "php -S 0.0.0.0:${PORT:-8000} -t public public/index.php"]