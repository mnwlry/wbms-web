FROM php:8.2-apache

# Copy all files into Apache root
COPY . /var/www/html/

# Enable Apache Rewrite
RUN a2enmod rewrite

# Optional: Set working directory
WORKDIR /var/www/html/

# Set correct file permissions (optional)
RUN chown -R www-data:www-data /var/www/html
