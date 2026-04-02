FROM php:8.2-cli

WORKDIR /app

COPY . .

# instala dependências necessárias
RUN apt-get update && apt-get install -y \
    unzip \
    git \
    sqlite3 \
    libsqlite3-dev

# instala extensões do PHP
RUN docker-php-ext-install pdo pdo_sqlite

# instala composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

RUN composer install

CMD php artisan serve --host=0.0.0.0 --port=8000