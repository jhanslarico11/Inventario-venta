# Dockerfile
FROM php:8.2-cli

WORKDIR /var/www/html

# Instala dependencias
RUN apt-get update && apt-get install -y \
    libzip-dev zip unzip git curl

# Extensiones PHP necesarias
RUN docker-php-ext-install pdo pdo_mysql

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Copia proyecto
COPY . .

# Instala dependencias de Laravel
RUN composer install

# Expone puerto
EXPOSE 8000

# Comando por defecto
CMD php artisan serve --host=0.0.0.0 --port=8000
