#!/usr/bin/env bash
# SIBEKEN - Skrip Build Render

# Berhenti jika ada error
set -o errexit

# 1. Instalasi dependensi PHP (tanpa dev)
echo "📦 Menginstal dependensi PHP..."
composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader

# 2. Instalasi dan build aset frontend
echo "🎨 Membangun aset frontend dengan Vite..."
npm install
npm run build

# 3. Persiapan Database SQLite
echo "🗄️ Menyiapkan database SQLite..."
# Buat file database jika belum ada
mkdir -p database
touch database/database.sqlite

# 4. Melakukan migrasi dan seeding (Bersih setiap deploy untuk demo)
echo "🚀 Menjalankan migrasi dan seeding..."
php artisan migrate:fresh --seed --force

# 5. Optimasi Cache Laravel
echo "⚡ Mengoptimalkan cache aplikasi..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "✅ Build selesai!"
