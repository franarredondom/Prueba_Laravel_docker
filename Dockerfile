# Imagen PHP con herramientas de línea de comando
FROM php:8.2-cli

# Instala dependencias del sistema (puedes agregar más según necesites)
RUN apt-get update && apt-get install -y \
    git zip unzip libpng-dev libjpeg-dev libfreetype6-dev \
    && rm -rf /var/lib/apt/lists/*

# Instala Composer desde la imagen oficial
COPY --from=composer:2.7 /usr/bin/composer /usr/bin/composer

# Directorio de trabajo dentro del contenedor
WORKDIR /var/www/html

# Copiamos composer para aprovechar cache en instalaciones
COPY composer.json composer.lock ./
RUN composer install --no-interaction --prefer-dist --no-scripts --no-progress

# Copiamos el resto del proyecto
COPY . .

# Si tu proyecto usa .env.example, asegúrate de que exista el .env
# (no falla si ya existe)
RUN [ -f .env ] || cp .env.example .env

# Genera key si no existe (no falla si ya la tienes)
RUN php artisan key:generate || true

# Exponemos el puerto donde corre artisan serve
EXPOSE 8000

# Comando por defecto: servidor embebido de Laravel
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
