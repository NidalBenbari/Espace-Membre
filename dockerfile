FROM php:8.3-apache 
# Install and enable the mysqli PHP extension so PHP can talk to MySQL
RUN docker-php-ext-install mysqli