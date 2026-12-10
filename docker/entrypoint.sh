#!/bin/sh
set -e

# Hosting seperti Railway/Render menentukan port lewat $PORT.
if [ -n "$PORT" ]; then
    sed -ri "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
    sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf
fi

echo "Menunggu database..."
i=0
until php -r '
    $c = @new mysqli(getenv("database_default_hostname"), getenv("database_default_username"),
        getenv("database_default_password"), getenv("database_default_database"),
        (int) (getenv("database_default_port") ?: 3306));
    exit($c->connect_errno ? 1 : 0);'; do
    i=$((i + 1))
    if [ "$i" -ge 30 ]; then
        echo "Database tidak bisa dihubungi. Periksa variabel database_default_*." >&2
        exit 1
    fi
    sleep 2
done

php spark migrate --all
php spark db:seed UserSeeder
if [ "$SEED_DEMO" = "1" ]; then
    php spark db:seed UserDemoSeeder
fi

chown -R www-data:www-data writable
exec "$@"
