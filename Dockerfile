FROM php:8.2-cli

RUN apt-get update && apt-get install -y --no-install-recommends \
    git \
    unzip \
    curl \
    libsqlite3-dev \
    libzip-dev \
    libxml2-dev \
    && docker-php-ext-install pdo pdo_sqlite zip xml \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

COPY . .

RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && mkdir -p /app/storage/framework/cache/data \
                /app/storage/framework/sessions \
                /app/storage/framework/views \
                /app/storage/logs \
                /app/bootstrap/cache \
                /app/database \
    && sed -i 's/\r$//' /app/docker/start.sh \
    && chmod +x /app/docker/start.sh

EXPOSE 8000

CMD ["/app/docker/start.sh"]
