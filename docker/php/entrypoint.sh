#!/bin/sh
set -e

mkdir -p /var/www/html/writable/cache \
         /var/www/html/writable/logs \
         /var/www/html/writable/session \
         /var/www/html/writable/uploads \
         /var/www/html/writable/exports

chmod -R 0777 /var/www/html/writable || true

exec apache2-foreground
