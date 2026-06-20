#!/usr/bin/env bash
set -e

cd /var/www/html

# Ensure an environment file exists
if [ ! -f .env ]; then
    echo "Creating .env from .env.example"
    cp .env.example .env
fi

# Generate an application key if one is not provided
if ! grep -q "^APP_KEY=base64:" .env && [ -z "${APP_KEY:-}" ]; then
    php artisan key:generate --force --no-interaction
fi

# Wait for the database, then run migrations (with retries)
echo "Waiting for the database and running migrations..."
attempt=0
until php artisan migrate --force; do
    attempt=$((attempt + 1))
    if [ "$attempt" -ge 20 ]; then
        echo "Database is not reachable after multiple attempts — aborting."
        exit 1
    fi
    echo "Database not ready yet (attempt ${attempt}). Retrying in 3s..."
    sleep 3
done

# Seed reference data (idempotent)
php artisan db:seed --force || true

# Cache framework config/routes/views for faster responses
php artisan optimize

echo "Estately is ready at http://localhost:8000"
exec php artisan serve --host=0.0.0.0 --port=8000
