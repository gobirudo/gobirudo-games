# Imagem do site: PHP 8.3 + Apache (mesma versao do servidor da AWS)
FROM php:8.3-apache

# pdo_mysql = conversar com o MariaDB
RUN docker-php-ext-install pdo_mysql

# Site em /var/www/html; capas em pasta separada (volume)
COPY app/ /var/www/html/
COPY docker/apache-dashboard.conf /etc/apache2/conf-enabled/dashboard.conf
COPY docker/exemplo.sql /opt/dashboard/exemplo.sql
RUN mkdir -p /var/www/uploads_loja \
 && chown -R www-data:www-data /var/www/uploads_loja
