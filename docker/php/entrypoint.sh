#!/bin/sh
set -e

# bind mount menutupi chown saat build, jadi siapkan ulang tiap start
install -d -o www-data -g www-data \
    /var/www/html/writable/cache \
    /var/www/html/writable/logs \
    /var/www/html/writable/session \
    /var/www/html/writable/debugbar \
    /var/www/html/public/uploads/soal

chown -R www-data:www-data /var/www/html/writable /var/www/html/public/uploads

exec "$@"
