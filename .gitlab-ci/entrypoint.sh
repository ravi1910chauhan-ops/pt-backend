#!/bin/bash

set -e
set -a

PHP_MODULES_AVAILABLE="bcmath calendar ctype exif gd gmp gnupg imagick imap intl memcached mysqli opcache pcntl pdo_mysql pdo_pgsql pdo_sqlite pgsql soap sodium xdebug xsl zip"

echo
# Enable PHP modules
test -z "${PHP_MODULES}" || docker-php-ext-enable `echo "${PHP_MODULES}" | tr ',' ' '`
echo "Build-in PHP modules: curl json mbstring pdo simplexml"
echo "Available PHP modules: ${PHP_MODULES_AVAILABLE}"
echo -n "Enabled PHP modules: "
ls -1 /usr/local/etc/php/conf.d/*.ini | cut -f 4 -d "-" | cut -f 1 -d "." | tr "\n" " "
echo
if [ "${PHP_MEMORY_LIMIT}" ]
  then
    echo "Set memory limit to ${PHP_MEMORY_LIMIT}"
    echo "memory_limit = ${PHP_MEMORY_LIMIT}" > /usr/local/etc/php/conf.d/memory.ini
  else
    echo "memory_limit = 512M" > /usr/local/etc/php/conf.d/memory.ini
  fi

# Setup Apache configuration variables
if [ "${APACHE_ENV}" = "production" ] || [ "${APACHE_ENV}" = "Prod" ] || [ -z "${APACHE_ENV}" ]
  then
    test -s /usr/local/etc/php/php.ini-production && cat /usr/local/etc/php/php.ini-production > /usr/local/etc/php/php.ini
    test -z "${APACHE_MIN_SERVERS}" && APACHE_MIN_SERVERS=10
    test -z "${APACHE_MAX_SERVERS}" && APACHE_MAX_SERVERS=30
    test -z "${APACHE_MAX_CLIENTS}" && APACHE_MAX_CLIENTS=200
  else
    test -s /usr/local/etc/php/php.ini-development && cat /usr/local/etc/php/php.ini-development > /usr/local/etc/php/php.ini
    test -z "${APACHE_MIN_SERVERS}" && APACHE_MIN_SERVERS=1
    test -z "${APACHE_MAX_SERVERS}" && APACHE_MAX_SERVERS=5
    test -z "${APACHE_MAX_CLIENTS}" && APACHE_MAX_CLIENTS=20
  fi
test -z "${APACHE_SERVER_NAME}" && APACHE_SERVER_NAME="${HOSTNAME}"
env | grep "APACHE_"

# www-data user tune
if [ ! -z "${DCUID}" ] && [ ! -z "${DCGID}" ]
  then
    usermod -u ${DCUID} www-data
    groupmod -g ${DCGID} www-data
  else if [ -s .env ]
    then
      usermod -u `stat --printf="%u" ./.env` www-data
      groupmod -g `stat --printf="%g" ./.env` www-data
    fi
  fi
id www-data
echo

# Restore Oauth keys
if [ "${OAUTH_PRIVATE_KEY}" ] && [ "${OAUTH_PUBLIC_KEY}" ]
  then
    echo "Restore Oauth keys"
    echo -n "${OAUTH_PRIVATE_KEY}" | base64 --decode > /var/www/html/storage/oauth-private.key
    echo -n "${OAUTH_PUBLIC_KEY}" | base64 --decode > /var/www/html/storage/oauth-public.key
    ls -lah /var/www/html/storage/oauth-*.key
  fi

# Run SSH if a key exist
if [ "${SSH_KEY}" ]
  then
    echo "Starting SSH"
    mkdir -p /run/sshd
    mkdir -p /root/.ssh
    echo -n "${SSH_KEY}" | base64 --decode > /root/.ssh/authorized_keys
    test -s /root/.ssh/authorized_keys && /usr/sbin/sshd -D 1>>/proc/1/fd/1 2>>/proc/1/fd/1 &
  fi

# Put log files to container's STDOUT
test -z "${EXPORT_LOGS}" || /usr/local/bin/logfiles_exporter.sh &

# first arg is `-f` or `--some-option`
if [ "${1#-}" != "$1" ]
  then
    set -- apache2-foreground "$@"
  fi

exec "$@"
