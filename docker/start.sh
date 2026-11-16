#!/bin/sh
set -eu
cd /app

# Keep the environment and key across restarts of this container.
if [ ! -f .env ]; then
    cp .env.example .env
fi
if [ -z "${APP_KEY:-}" ] && ! grep -Eq '^APP_KEY=.+$' .env; then
    php artisan key:generate --force
fi

# Build a fresh database from migrations, rather than shipping local data.
if [ ! -f database/database.sqlite ]; then
    touch database/database.sqlite
fi
php artisan migrate --force
exec "$@"
