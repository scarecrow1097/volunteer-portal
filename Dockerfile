FROM php:8.3-cli-bookworm

# Laravel needs mbstring; the project uses SQLite and database migrations.
RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip libonig-dev libsqlite3-dev libxml2-dev \
    && docker-php-ext-install mbstring pdo_sqlite dom \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
WORKDIR /app
COPY . .

# Restore the supplied dependency versions; do not run composer update.
RUN COMPOSER_ALLOW_SUPERUSER=1 composer install --no-dev --prefer-dist --no-interaction --optimize-autoloader \
    && mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chown -R www-data:www-data /app

USER www-data
EXPOSE 8000
ENTRYPOINT ["sh", "/app/docker/start.sh"]
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
