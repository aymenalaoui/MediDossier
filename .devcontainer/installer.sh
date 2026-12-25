#!/usr/bin/env bash
set -e
composer install --no-interaction
[ -f .env ] || cp .env.example .env
sed -i 's/^DB_HOST=.*/DB_HOST=db/; s/^DB_PASSWORD=.*/DB_PASSWORD=demo_local/' .env
php artisan key:generate --force
php artisan migrate:fresh --seed --force
