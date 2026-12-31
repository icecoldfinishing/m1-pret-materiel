#!/bin/sh
set -e

cd /var/www/html

if [ ! -f "${DB_FILE:-data/pret.sqlite}" ]; then
    echo "Première exécution : création de la base"
    php init.php
fi

exec "$@"
