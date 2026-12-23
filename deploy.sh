#!/bin/bash
set -e

SERVER_USER="ucup"
SERVER_HOST="10.10.53.237"
SERVER_PATH="/home/ucup/netra_nusa"

SSH_OPTS="-o ServerAliveInterval=15 -o ServerAliveCountMax=20 -o StrictHostKeyChecking=no"

echo "======================================================"
echo "   NETRA NUSA - MEMULAI DEPLOYMENT KE SERVER          "
echo "======================================================"

# [1] Build assets lokal
echo ""
echo "[1/3] Menyiapkan asset & membersihkan hot file..."
rm -f public/hot
if [ -f "package.json" ]; then
    npm run build
fi
echo "✓ Penyiapan asset selesai."

# [2] Sync ke server
echo ""
echo "[2/3] Sinkronisasi file ke server $SERVER_HOST..."
rsync -avz --progress \
    --exclude='.git' \
    --exclude='node_modules' \
    --exclude='.env' \
    --exclude='.env.local' \
    --exclude='storage/logs/*' \
    --exclude='storage/framework/cache/*' \
    --exclude='storage/framework/sessions/*' \
    --exclude='storage/framework/views/*' \
    --exclude='public/hot' \
    --exclude='public/storage' \
    -e "ssh $SSH_OPTS" \
    ./ "$SERVER_USER@$SERVER_HOST:$SERVER_PATH/"
echo "✓ Sinkronisasi file selesai."

# [3] Deploy di server (pakai file remote agar password sudo tidak bentrok heredoc)
echo ""
echo "[3/3] Menjalankan Docker compose, migrasi & cache optimize..."
ssh -tt $SSH_OPTS "$SERVER_USER@$SERVER_HOST" "bash $SERVER_PATH/docker/deploy-remote.sh"
