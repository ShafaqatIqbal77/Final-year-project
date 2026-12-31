FROM php:8.3-apache
RUN docker-php-ext-install pdo_mysql
COPY apache.conf /etc/apache2/conf-enabled/cms.conf
RUN printf "upload_max_filesize=10M\npost_max_size=12M\n" > /usr/local/etc/php/conf.d/uploads.ini
COPY . /var/www/html/
RUN mkdir -p /var/www/html/uploads /var/www/html/sessions \
 && chown -R www-data:www-data /var/www/html/uploads /var/www/html/sessions
EXPOSE 80
