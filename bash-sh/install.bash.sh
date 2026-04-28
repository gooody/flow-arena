#!/bin/bash

git config --global --add safe.directory /var/www/html
cp /var/www/bash-sh/files/.env.demo ./.env
composer install
rm -rf node_modules package-lock.json
npm cache clean --force
npm install

find . -type f -exec chmod 664 {} \;
find . -type d -exec chmod 755 {} \;
chown -R www-data:www-data ./vendor
chown -R www-data:www-data ./storage
#chmod 766 artisan

php artisan key:generate
php artisan migrate --force
php artisan addon:detect
php artisan db:seed --class=UserSeeder --force

find node_modules -type f -name "esbuild" -exec chmod +x {} \;
find node_modules -type f -name "dart" -exec chmod +x {} \;
find node_modules -type f -path "*/bin/*" -exec chmod +x {} \;
npm run build

