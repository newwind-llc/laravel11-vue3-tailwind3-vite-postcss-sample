FROM php:8.3-fpm

# システムパッケージのインストール
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    zip \
    unzip \
    && docker-php-ext-configure zip \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip \
    && pecl install redis \
    && docker-php-ext-enable redis

# Composerのインストール
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 作業ディレクトリの設定
WORKDIR /var/www/html

# プロジェクトファイルのコピー
COPY . .

# Composerの依存関係をインストール
RUN composer install --no-dev --optimize-autoloader

# Laravel初期設定
RUN cp .env.example .env \
    && php artisan key:generate \
    && php artisan storage:link

# 権限設定
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html/storage \
    && chmod -R 755 /var/www/html/bootstrap/cache

# PHPの設定
RUN echo "upload_max_filesize = 40M" >> /usr/local/etc/php/conf.d/uploads.ini \
    && echo "post_max_size = 40M" >> /usr/local/etc/php/conf.d/uploads.ini

USER www-data

EXPOSE 9000

CMD ["php-fpm"]