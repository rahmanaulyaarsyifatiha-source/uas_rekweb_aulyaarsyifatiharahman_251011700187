#!/usr/bin/env sh
set -e

mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache/data storage/logs bootstrap/cache public/uploads/tanaman
chown -R www-data:www-data storage bootstrap/cache public/uploads
chmod -R 775 storage bootstrap/cache public/uploads

PORT_TO_USE="${PORT:-8080}"
echo "Listen ${PORT_TO_USE}" > /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT_TO_USE}>/g" /etc/apache2/sites-available/*.conf

if [ -n "${DB_HOST:-}" ] || [ -n "${DB_URL:-}" ]; then
    php artisan migrate --force
    USER_COUNT=$(php artisan tinker --execute="echo App\Models\User::count();" 2>/dev/null | tr -dc '0-9' || echo "0")
    if [ "${USER_COUNT}" = "0" ] || [ -z "${USER_COUNT}" ]; then
        php artisan db:seed --force
    fi
fi

exec apache2-foreground
