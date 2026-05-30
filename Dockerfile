FROM php:8.2-apache

# Install PDO MySQL extension
RUN docker-php-ext-install pdo pdo_mysql

# Enable Apache modules (like rewrite if needed)
RUN a2enmod rewrite

# Copy project files into the container
COPY . /var/www/html/

# Set correct permissions for Apache
RUN chown -R www-data:www-data /var/www/html

# Expose port 80 (Render automatically forwards traffic to this port)
EXPOSE 80
