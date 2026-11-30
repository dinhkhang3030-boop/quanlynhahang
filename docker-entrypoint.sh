#!/bin/bash
set -e

# Support dynamic PORT environment variable (required by Render)
if [ -n "$PORT" ]; then
    sed -i "s/Listen 80/Listen $PORT/g" /etc/apache2/ports.conf
    sed -i "s/<VirtualHost \*:80>/<VirtualHost \*:$PORT>/g" /etc/apache2/sites-available/*.conf
fi

# Ensure storage link exists
php artisan storage:link --force || true

# Clear cached configs for production initialization
php artisan config:clear || true
php artisan view:clear || true

exec apache2-foreground
