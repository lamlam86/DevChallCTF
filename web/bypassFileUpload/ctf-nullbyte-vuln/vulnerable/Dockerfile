FROM php:8.1-apache
COPY src/ /var/www/html/
RUN chown -R www-data:www-data /var/www/html && chmod -R 755 /var/www/html
EXPOSE 80
COPY flag.txt /flag.txt
RUN chown root:root /flag.txt && chmod 0444 /flag.txt