#!/bin/bash
set -e

mkdir -p /tmp/apache
mkdir -p /home/runner/workspace/logs

echo "Iniciando PHP-FPM..."
php-fpm --fpm-config /home/runner/workspace/config/php-fpm/php-fpm.conf &
PHP_FPM_PID=$!

sleep 1

echo "Iniciando Apache na porta 5000..."
httpd -f /home/runner/workspace/config/apache/httpd.conf -DFOREGROUND &
APACHE_PID=$!

echo "Servidor rodando!"
echo "  PHP-FPM PID: $PHP_FPM_PID"
echo "  Apache PID:  $APACHE_PID"

wait $APACHE_PID
