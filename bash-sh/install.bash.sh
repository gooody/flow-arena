#!/bin/bash

cp ./files/.env.demo /www
cd /www
composer install
npm install
php artisan migrate --force
php artisan addon:detect
php artisan db:seed --class=UserSeeder --force
npm run build

