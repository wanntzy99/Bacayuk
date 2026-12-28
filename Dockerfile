FROM composer:2 AS composer

FROM php:8.4-apache
RUN apt-get update && apt-get install -y --no-install-recommends unzip \
 && docker-php-ext-install pdo_mysql \
 && a2enmod rewrite

# Dikenali sebagai HTTPS saat diakses lewat Cloudflare Tunnel (mencegah CSS terblokir)
RUN echo 'SetEnvIf X-Forwarded-Proto "https" HTTPS=on' > /etc/apache2/conf-available/proxy-https.conf \
 && a2enconf proxy-https \
 && sed -ri 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf \
 && printf '<Directory /var/www/html/public>\n AllowOverride All\n Require all granted\n</Directory>\n' >> /etc/apache2/apache2.conf

COPY --from=composer /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html
COPY . .
RUN composer install --no-dev --no-interaction --optimize-autoloader \
 && rm -rf public/storage && php artisan storage:link \
 && chown -R www-data:www-data storage bootstrap/cache
