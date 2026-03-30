#!/usr/bin/env bash
# SIBEKEN - Docker Start Script

# 1. Pastikan folder database ada dan file sqlite terbaca
mkdir -p /var/www/html/database
touch /var/www/html/database/database.sqlite

# 2. Jalankan migrasi dan seeding (Demo Fresh)
echo "🚀 Menjalankan migrasi dan seeding..."
php /var/www/html/artisan migrate:fresh --seed --force

# 3. Optimasi Cache Laravel
echo "⚡ Mengoptimalkan cache aplikasi..."
php /var/www/html/artisan config:cache
php /var/www/html/artisan route:cache
php /var/www/html/artisan view:cache

# 4. Jalankan Apache di foreground
echo "✅ Siap meluncur! Memulai Apache..."
apache2-foreground
