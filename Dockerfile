# Servidor de aplicacion: PHP 8.2 con Apache
FROM php:8.2-apache

# Habilitar la extension mysqli para conectarse a MySQL
RUN docker-php-ext-install mysqli

# Copiar el codigo fuente de la aplicacion
COPY src/ /var/www/html/
