#!/bin/bash

# Create log directories
mkdir -p /var/log/supervisor

# Set proper permissions
chown -R www-data:www-data /var/www/storage
chown -R www-data:www-data /var/www/bootstrap/cache
chmod -R 775 /var/www/storage
chmod -R 775 /var/www/bootstrap/cache

# Generate application key if not exists
if [ ! -f /var/www/.env ]; then
    cp /var/www/.env.example /var/www/.env
fi

# Set database configuration for SQLite
sed -i 's/DB_CONNECTION=.*/DB_CONNECTION=sqlite/' /var/www/.env
sed -i 's/DB_DATABASE=.*/DB_DATABASE=\/var\/www\/database\/database.sqlite/' /var/www/.env

# Enable request logging
sed -i 's/REQUEST_LOGGING_ENABLED=.*/REQUEST_LOGGING_ENABLED=true/' /var/www/.env

# Run migrations
cd /var/www
php artisan migrate --force

# Start supervisor
exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf 