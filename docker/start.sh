#!/bin/sh
# SecureMind container start-up. Render runs this on every deploy and every wake-up.
set -e
cd /var/www/html

# Render tells the app which port to listen on.
export PORT="${PORT:-10000}"

# Cache config, routes and views (config reads the Environment Variables set in Render).
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Create or update the database tables.
php artisan migrate --force

# Demo data: only when SEED_DEMO_DATA=true AND the database has no users yet,
# so later deploys never try to insert the demo accounts twice.
if [ "${SEED_DEMO_DATA:-false}" = "true" ]; then
    USERS=$(php artisan tinker --execute='echo \App\Models\User::count();' | tail -n 1)
    if [ "$USERS" = "0" ]; then
        echo "Seeding demo data..."
        php artisan db:seed --force
    else
        echo "Seeding skipped: the database already has $USERS users."
    fi
fi

# Files created by the commands above must stay writable by Apache.
chown -R www-data:www-data storage bootstrap/cache

exec apache2-foreground
