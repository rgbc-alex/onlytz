FROM php:8.4-fpm

# Устанавливаем зависимости для Laravel и SQLite
RUN apt-get update && apt-get install -y \
    libsqlite3-dev \
    unzip \
    git \
    curl \
    && docker-php-ext-install pdo_sqlite

# Устанавливаем Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Рабочая директория в контейнере
WORKDIR /var/www

# Копируем весь проект (относительно docker-compose)
COPY ../ ./

# Создаем SQLite файл, если его нет
RUN mkdir -p database && touch database/database.sqlite

# Устанавливаем права на storage и bootstrap/cache
RUN chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

EXPOSE 9000

CMD ["php-fpm"]
