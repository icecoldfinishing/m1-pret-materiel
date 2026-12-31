FROM composer:2 AS dependencies

WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist
COPY . .
RUN composer dump-autoload --optimize --no-dev --no-interaction

FROM php:8.3-apache AS runtime

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's/^Listen 80$/Listen 8080/' /etc/apache2/ports.conf \
    && sed -ri -e 's/:80>/:8080>/' /etc/apache2/sites-available/*.conf
COPY docker/apache.conf /etc/apache2/conf-available/application.conf
RUN a2enconf application

WORKDIR /var/www/html

COPY --from=dependencies /app /var/www/html
COPY docker/healthcheck.php /usr/local/bin/healthcheck.php
RUN mkdir -p data /var/run/apache2 /var/lock/apache2 \
    && chown -R www-data:www-data data /var/run/apache2 /var/lock/apache2 /var/log/apache2

COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

USER www-data
EXPOSE 8080
ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["apache2-foreground"]
