# Dockerfile
FROM php:8.1-apache

# Copy challenge2 folder vào web root
COPY ./ /var/www/html/

# Thiết lập quyền
RUN chown -R www-data:www-data /var/www/html \
    && find /var/www/html -type d -exec chmod 755 {} \; \
    && find /var/www/html -type f -exec chmod 644 {} \;

# Giữ flag chỉ đọc, root sở hữu
RUN if [ -f /var/www/html/flag.php ]; then \
      chown root:root /var/www/html/flag.php && chmod 0444 /var/www/html/flag.php; \
    fi

EXPOSE 80
