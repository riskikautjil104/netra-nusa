#!/bin/bash
set -e

echo "Menunggu database MySQL siap menerima koneksi..."
until php -r "
\$pdo = new PDO(
    'mysql:host=' . getenv('DB_HOST') . ';port=' . getenv('DB_PORT') . ';dbname=' . getenv('DB_DATABASE'),
    getenv('DB_USERNAME'),
    getenv('DB_PASSWORD')
);
echo 'OK';
" 2>/dev/null | grep -q OK; do
    echo "MySQL belum siap, tunggu 2 detik..."
    sleep 2
done

echo "Database siap!"

# Generate app key if not set
if [ -z "$APP_KEY" ] || [ "$APP_KEY" = "base64:" ]; then
    php artisan key:generate --force
fi

# Pastikan folder storage ada
mkdir -p \
    /var/www/html/storage/app/public \
    /var/www/html/storage/app/private \
    /var/www/html/storage/framework/cache/data \
    /var/www/html/storage/framework/sessions \
    /var/www/html/storage/framework/views \
    /var/www/html/storage/logs

chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache 2>/dev/null || true

# Storage link
php artisan storage:link --force 2>/dev/null || true

exec "$@"
