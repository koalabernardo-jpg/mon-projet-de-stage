#!/usr/bin/env bash
set -e
cd /var/www/html

# 1. Fichier .env
if [ ! -f .env ]; then
    cp .env.docker .env
fi

# 2. Clé d'application
if ! grep -q '^APP_KEY=base64:' .env; then
    php artisan key:generate --force
fi

# 3. Base SQLite (fichier) ou attente d'un serveur de BDD
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    mkdir -p database
    touch database/database.sqlite
else
    echo ">> Attente de la base ${DB_HOST}:${DB_PORT} ..."
    until php -r '$c=@fsockopen(getenv("DB_HOST"),(int)getenv("DB_PORT")); exit($c?0:1);' 2>/dev/null; do
        sleep 2
        echo "   ... base pas encore prête"
    done
    echo ">> Base disponible."
fi

# 4. Migrations (+ seed si SEED défini)
if [ -n "${SEED:-}" ]; then
    php artisan migrate --force --seed
else
    php artisan migrate --force
fi

php artisan config:clear || true

echo ">> Application prête sur le port 8000"
exec php artisan serve --host 0.0.0.0 --port 8000
