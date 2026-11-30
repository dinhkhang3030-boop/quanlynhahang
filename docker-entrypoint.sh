#!/bin/bash
set -e

# Support dynamic PORT environment variable (required by Railway)
if [ -n "$PORT" ]; then
    sed -i "s/Listen 80/Listen $PORT/g" /etc/apache2/ports.conf
    sed -i "s/<VirtualHost \*:80>/<VirtualHost \*:$PORT>/g" /etc/apache2/sites-available/*.conf
fi

# Ensure database directory and sqlite file permissions
if [ ! -f /var/www/html/database/database.sqlite ]; then
    touch /var/www/html/database/database.sqlite
fi
chown -R www-data:www-data /var/www/html/database
chmod -R 775 /var/www/html/database
chmod 664 /var/www/html/database/database.sqlite

# Ensure storage link and permissions
rm -rf /var/www/html/public/storage || true
php artisan storage:link --force || true

# Copy fallback to ensure public/storage always has images
mkdir -p /var/www/html/public/storage
cp -rn /var/www/html/storage/app/public/* /var/www/html/public/storage/ 2>/dev/null || true

chown -R www-data:www-data /var/www/html/storage /var/www/html/public/storage
chmod -R 775 /var/www/html/storage /var/www/html/public/storage

# Clear cached configs
php artisan config:clear || true
php artisan view:clear || true

exec apache2-foreground
