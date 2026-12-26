#!/bin/sh
set -e
composer create-project laravel/laravel web
cp -r overlay/. web/
cd web
sed -i.bak "s#'UTC'#'Asia/Jakarta'#" config/app.php
printf '\nPIN_PEMILIK=%s\nPIN_KASIR=%s\nPIN_CUCI=%s\nZILLA_ALAMAT="Isi alamat"\n' 482913 731640 259084 >> .env
php artisan migrate --force
