ARG BUILDFROM
FROM ${BUILDFROM}

ENV APACHE_ENV=production

COPY . /var/www/html/
COPY ./.gitlab-ci/entrypoint.sh /
COPY ./.gitlab-ci/logfiles_exporter.sh /usr/local/bin/

COPY ./.gitlab-ci/apache2.conf /etc/apache2/
COPY ./.gitlab-ci/security.conf /etc/apache2/conf-enabled/
COPY ./.gitlab-ci/php.ini-development /usr/local/etc/php/
COPY ./.gitlab-ci/php.ini-production /usr/local/etc/php/

RUN npm install
RUN composer install --no-interaction --optimize-autoloader --no-progress --no-dev
RUN php artisan optimize
RUN php artisan view:cache
RUN php artisan env
RUN rm -f /var/www/html/.env
RUN rm -rf /var/www/html/.git
RUN for direntry in `ls -a1 | grep -vE '^(.|..|vendor)$'`; do chown -R www-data:www-data ${direntry}; done

ENTRYPOINT ["/entrypoint.sh"]
CMD ["apache2-foreground"]
