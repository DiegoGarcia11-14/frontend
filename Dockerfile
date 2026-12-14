FROM php:8.3-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends default-mysql-client libsqlite3-dev \
    && docker-php-ext-install pdo_mysql pdo_sqlite \
    && a2enmod rewrite \
    && printf 'display_errors=Off\nlog_errors=On\n' > /usr/local/etc/php/conf.d/production.ini \
    && rm -rf /var/lib/apt/lists/*

COPY . /var/www/html/
COPY apache.conf /etc/apache2/conf-enabled/textilia.conf
COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

EXPOSE 80

ENTRYPOINT ["docker-entrypoint.sh"]
CMD ["apache2-foreground"]
