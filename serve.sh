#!/bin/bash

# Function to find available port
find_available_port() {
    local port=8002
    while lsof -Pi :$port -sTCP:LISTEN -t >/dev/null ; do
        port=$((port + 1))
    done
    echo $port
}

# Kill existing Laravel server processes
pkill -f "php artisan serve" 2>/dev/null

# Clear caches
php artisan config:clear
php artisan cache:clear

# Find available port and start server
PORT=$(find_available_port)
echo "Starting Laravel server on port $PORT"

# Update .env file with the correct port
sed -i '' "s|APP_URL=http://localhost:[0-9]*|APP_URL=http://localhost:$PORT|g" .env

# Start server
php artisan serve --host=127.0.0.1 --port=$PORT --no-reload