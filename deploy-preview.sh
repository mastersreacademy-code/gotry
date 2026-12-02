#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")"
branch='design/gotry-v2-preview'
[[ "$(git branch --show-current)" == "$branch" ]] || { echo "Switch to $branch first." >&2; exit 1; }
[[ -z "$(git status --porcelain)" ]] || { echo 'Review working tree changes before updating.' >&2; exit 1; }
[[ -f .env ]] || { echo 'Copy .env.preview.example to .env and configure the separate preview database.' >&2; exit 1; }
command -v php >/dev/null
command -v composer >/dev/null
php -r 'exit(PHP_VERSION_ID >= 80300 ? 0 : 1);' || { echo 'PHP 8.3+ required.' >&2; exit 1; }
git pull --ff-only origin "$branch"
composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction
# Check isolation before running any Artisan command or database migration.
php scripts/check-preview-environment.php
php artisan config:clear
if ! php -r 'require "vendor/autoload.php"; $e=Dotenv\Dotenv::parse(file_get_contents(".env")); exit(empty($e["APP_KEY"]) ? 1 : 0);'; then
    php artisan key:generate --force
fi
php artisan migrate --force
php artisan optimize:clear
php artisan gotry:check-database
php artisan config:cache
php scripts/check-blade-views.php
php artisan view:cache
echo 'Preview update complete. Verify /health, signup, children and registration on gotry-preview.missho.com.au.'
