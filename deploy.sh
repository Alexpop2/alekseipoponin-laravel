#!/usr/bin/env bash
# Deploy the latest `dev` from GitHub on the server.
# Usage (on the server): ~/alekseipoponin-laravel/deploy.sh
set -euo pipefail
cd "$(dirname "$0")"

git fetch --quiet origin
git reset --hard origin/dev

composer install --no-dev --optimize-autoloader --no-interaction --quiet
npm ci --no-audit --no-fund --loglevel=error
npm run build

find storage bootstrap/cache -user "$(id -u)" -exec chmod ug+rwX {} +
php artisan optimize:clear >/dev/null
php artisan optimize

echo "Deployed $(git log -1 --format='%h %s')"
