#!/bin/bash
# Laravel Forge Deployment Script
# Paste this into Forge > Site > Deployments > Deploy Script

cd /home/forge/your-domain.com

git pull origin main

composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader

php artisan migrate --force

php artisan config:cache
php artisan route:cache
php artisan view:cache

php artisan queue:restart

if php artisan | grep -q "octane:reload"; then
    php artisan octane:reload
fi

echo "Deployment complete."
