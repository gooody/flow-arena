#!/bin/bash

git config --global --add safe.directory /var/www/html
cp /var/www/bash-sh/files/.env.demo ./.env
composer install
npm install

find . -type f -exec chmod 664 {} \;
find . -type d -exec chmod 775 {} \;

#chown -R www-data:www-data ./vendor
#chown -R www-data:www-data ./storage

php artisan key:generate
php artisan migrate --force
php artisan addon:detect
php artisan db:seed --class=UserSeeder --force
npm run build

