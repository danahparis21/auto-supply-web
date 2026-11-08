#!/bin/sh

# Create storage directory structure if not exists
mkdir -p /var/www/html/storage/framework/cache \
         /var/www/html/storage/framework/sessions \
         /var/www/html/storage/framework/views \
         /var/www/html/storage/logs \
         /var/www/html/bootstrap/cache \
         /var/www/html/database

# Create SQLite database file if DB_CONNECTION is sqlite and file doesn't exist
if [ "${DB_CONNECTION}" = "sqlite" ] || [ -z "${DB_CONNECTION}" ]; then
    touch /var/www/html/database/database.sqlite
fi

# Link storage
php artisan storage:link --force 2>/dev/null || true

# Run database migrations
php artisan migrate --force 2>/dev/null || true

# Only seed if users table is empty (prevents duplicate invoice constraint crashes on wake-up)
HAS_USERS=$(php artisan tinker --execute="echo \App\Models\User::count();" 2>/dev/null || echo "0")
if [ "$HAS_USERS" = "0" ] || [ -z "$HAS_USERS" ]; then
    php artisan db:seed --force 2>/dev/null || true
fi

# Cache configs and routes for performance
php artisan config:cache 2>/dev/null || true
php artisan route:cache 2>/dev/null || true
php artisan view:cache 2>/dev/null || true

# Ensure permissions on storage, cache, and database
touch /var/www/html/storage/logs/laravel.log 2>/dev/null || true
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache /var/www/html/database 2>/dev/null || true
chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache /var/www/html/database 2>/dev/null || true
chmod -R 777 /var/www/html/storage/logs 2>/dev/null || true

# Apache port configuration (Render dynamically sets $PORT, default 80 or 10000)
PORT_NUM=${PORT:-80}
sed -i "s/Listen 80/Listen ${PORT_NUM}/g" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost \*:${PORT_NUM}>/g" /etc/apache2/sites-available/000-default.conf

# Start Apache in foreground - this is guaranteed to run!
exec apache2-foreground
