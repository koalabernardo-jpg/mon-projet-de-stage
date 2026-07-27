FROM php:8.3-cli

# --- Dépendances système + extensions PHP (MySQL, PostgreSQL, SQLite inclus) ---
RUN apt-get update && apt-get install -y --no-install-recommends \
        git curl unzip zip ca-certificates gnupg \
        libpng-dev libonig-dev libxml2-dev libzip-dev libpq-dev libicu-dev \
    && curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs \
    && docker-php-ext-configure intl \
    && docker-php-ext-install pdo pdo_mysql pdo_pgsql mbstring exif pcntl bcmath gd zip intl \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# --- Composer ---
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Code applicatif
COPY . .

# Dépendances PHP + build des assets front (Vite/Tailwind)
RUN composer install --no-interaction --prefer-dist --no-progress \
    && npm install \
    && npm run build

# Entrypoint (setup .env, clé, migrations, serveur)
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN sed -i 's/\r$//' /usr/local/bin/entrypoint.sh \
    && chmod +x /usr/local/bin/entrypoint.sh \
    && chmod -R 777 storage bootstrap/cache

EXPOSE 8000
ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
