#!/bin/bash

# Kill existing Laravel server processes
pkill -f "php artisan serve"

# Clear Laravel caches
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

# Start Laravel server with optimized settings
php artisan serve --host=127.0.0.1 --port=8000 --timeout=0