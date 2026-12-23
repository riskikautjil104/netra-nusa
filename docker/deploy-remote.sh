#!/bin/bash
set -e

SERVER_PATH="/home/ucup/netra_nusa"
cd "$SERVER_PATH"

# Minta password sudo sekali di awal
sudo -v

# Pastikan folder storage lokal ada
mkdir -p \
    storage/app/public \
    storage/app/private \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

# Sinkronkan .env.production ke .env
cp .env.production .env

# Build & jalankan container
sudo docker compose up -d --build --remove-orphans

# Tunggu MySQL benar-benar siap menerima koneksi TCP dari container app
echo "Menunggu database MySQL siap menerima koneksi dari app..."
until sudo docker compose exec -T app php -r "new PDO('mysql:host=db;port=3306;dbname=netra_nusa', 'netra_user', 'NetraPassword2026!');" >/dev/null 2>&1; do
    echo "MySQL belum siap, tunggu 3 detik..."
    sleep 3
done
echo "Database MySQL siap!"

# Copy aset storage lokal (jika ada) & pastikan permission www-data aman
sudo docker cp storage/app/public/. netra_nusa_app:/var/www/html/storage/app/public/ 2>/dev/null || true
sudo docker compose exec -u 0 -T app bash -c "
mkdir -p /var/www/html/storage/app/public \
         /var/www/html/storage/app/private \
         /var/www/html/storage/framework/cache/data \
         /var/www/html/storage/framework/sessions \
         /var/www/html/storage/framework/views \
         /var/www/html/storage/logs
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache
"

# Clear config cache sebelum migrate
sudo docker compose exec -T app php artisan config:clear

# Jalankan migrasi
echo "Menjalankan database migration..."
sudo docker compose exec -T app php artisan migrate --force

# Storage link & cache production
sudo docker compose exec -T app php artisan storage:link --force 2>/dev/null || true
sudo docker compose exec -T app php artisan optimize:clear
sudo docker compose exec -T app php artisan config:cache
sudo docker compose exec -T app php artisan route:cache
sudo docker compose exec -T app php artisan view:cache

echo ""
echo "======================================================"
echo "✓ Deployment selesai! App berjalan di port 8107"
echo "  Lokal Server: http://10.10.53.237:8107"
echo "  Domain: https://netra-nusa.almulkmedika.my.id (setelah tambah Cloudflare Tunnel)"
echo "======================================================"
