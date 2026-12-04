#!/usr/bin/env bash
set -euo pipefail

cd /home/u714926127/domains/klikweb.blog/public_html
git fetch origin
git merge --ff-only origin/main
composer dump-autoload --optimize --no-interaction
php artisan optimize:clear
git log -1 --oneline
printf '\nBuka: https://klikweb.blog/buat-website?studio=chat-v4\n'
