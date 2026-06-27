FROM php:8.2-apache

# Habilitar el módulo mod_rewrite para que las redirecciones de .htaccess funcionen
RUN a2enmod rewrite

# Instalar y habilitar las extensiones de PDO MySQL requeridas para conectar a la base de datos
RUN docker-php-ext-install pdo pdo_mysql

# Copiar los archivos del proyecto al directorio raíz de Apache en el contenedor
COPY . /var/www/html/

# Asegurar permisos de escritura para la carpeta local de sesiones
RUN mkdir -p /var/www/html/sessions && chown -R www-data:www-data /var/www/html/sessions
