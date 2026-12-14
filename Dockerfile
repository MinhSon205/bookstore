# Dung cho hosting Render (Cau 1)
FROM php:8.2-apache
COPY index.php /var/www/html/
EXPOSE 80
