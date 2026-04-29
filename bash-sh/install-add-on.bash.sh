#!/bin/bash

composer require "$@"
php artisan addon:detect
npm run build

