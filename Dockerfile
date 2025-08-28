# Use the official PHP image with Apache
FROM php:8.0-apache

# Install PDO MySQL extension and MySQL client
RUN docker-php-ext-install pdo pdo_mysql && \
    apt-get update && \
    apt-get install -y default-mysql-client

# Copy application files to the container
COPY ./backend /var/www/html/backend
COPY ./index.html /var/www/html/index.html
COPY ./styles.css /var/www/html/styles.css
COPY ./script.js /var/www/html/script.js
COPY ./logo.png /var/www/html/logo.png
COPY ./backend/init_db.sh /usr/local/bin/init_db.sh

# Make the entrypoint script executable
RUN chmod +x /usr/local/bin/init_db.sh

# Set working directory
WORKDIR /var/www/html

# Expose port 80
EXPOSE 80

# Set the entrypoint script
ENTRYPOINT ["/usr/local/bin/init_db.sh"]
