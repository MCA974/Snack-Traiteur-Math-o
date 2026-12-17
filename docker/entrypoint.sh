#!/usr/bin/env bash
set -e

PORT="${PORT:-8080}"
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:8080>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

mkdir -p /var/www/html/tmp/cache/models \
    /var/www/html/tmp/cache/persistent \
    /var/www/html/tmp/cache/views \
    /var/www/html/tmp/sessions \
    /var/www/html/tmp/tests \
    /var/www/html/logs \
    /var/www/html/webroot/img/plats

chown -R www-data:www-data /var/www/html/tmp /var/www/html/logs /var/www/html/webroot/img/plats

if [ -n "${DATABASE_URL:-}" ]; then
    attempt=1
    until php /var/www/html/bin/cake.php migrations migrate --no-lock; do
        if [ "$attempt" -ge 5 ]; then
            echo "Échec des migrations après $attempt tentatives." >&2
            exit 1
        fi
        attempt=$((attempt + 1))
        sleep 3
    done

    php /var/www/html/bin/cake.php seeds run --yes || true
fi

exec apache2-foreground
