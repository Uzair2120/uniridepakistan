#!/bin/sh
set -eu

PORT="${PORT:-8080}"

if [ "${PORT}" != "8080" ]; then
    printf 'Listen %s\n' "${PORT}" > /etc/apache2/ports.conf
    CONF_CONTENT="$(sed "s/<VirtualHost \*:[0-9]*>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf)"
    printf '%s\n' "${CONF_CONTENT}" > /etc/apache2/sites-available/000-default.conf
fi

mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache

if [ "${RUN_MIGRATIONS:-false}" = "true" ]; then
    php artisan migrate --force --no-interaction
fi

if [ "${RUN_SEEDERS:-false}" = "true" ]; then
    php artisan db:seed --force --no-interaction
fi

php artisan config:cache --no-interaction
php artisan route:cache --no-interaction
php artisan view:cache --no-interaction
php artisan event:cache --no-interaction

exec apache2-foreground
