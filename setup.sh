#!/bin/bash
# Setup cepat (macOS/Linux). Pastikan MySQL menyala & database affiliate_hub sudah dibuat.
set -e
composer show barryvdh/laravel-dompdf >/dev/null 2>&1 || composer require barryvdh/laravel-dompdf
php artisan migrate:fresh --seed
php artisan optimize:clear
php artisan serve
