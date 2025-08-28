#!/bin/bash
set -e

# Wait for MySQL to be ready
until mysql -h"$DB_HOST" -u"$DB_USER" -p"$DB_PASS" -e "SELECT 1"; do
    >&2 echo "MySQL is unavailable - sleeping"
    sleep 5
done

# Run the database initialization script
php /var/www/html/backend/init_database.php
