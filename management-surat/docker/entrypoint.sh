#!/bin/sh
set -e

cd /var/www/html

# Remove stale package discovery cache from development.
rm -f bootstrap/cache/packages.php bootstrap/cache/services.php
php artisan package:discover --ansi

# Generate an application key if one was not provided.
if [ -z "${APP_KEY}" ]; then
    echo "APP_KEY is not set; generating an ephemeral key. Set APP_KEY in .env for production."
    export APP_KEY="$(php artisan key:generate --show)"
fi

# Wait for MySQL when it is configured.
if [ "${DB_CONNECTION}" = "mysql" ] && [ -n "${DB_HOST}" ]; then
    echo "Waiting for database at ${DB_HOST}:${DB_PORT:-3306}..."
    until php -r "try { new PDO('mysql:host=${DB_HOST};port=${DB_PORT:-3306};dbname=${DB_DATABASE}', '${DB_USERNAME}', '${DB_PASSWORD}'); exit(0); } catch (Throwable \$e) { exit(1); }"; do
        sleep 2
    done
fi

php artisan migrate --force

# Create the first administrator when the users table is empty.
php -r '
require __DIR__."/vendor/autoload.php";
$app = require_once __DIR__."/bootstrap/app.php";
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
if (App\Models\User::count() === 0) {
    App\Models\User::create([
        "name" => getenv("ADMIN_NAME") ?: "Administrator",
        "email" => getenv("ADMIN_EMAIL") ?: "admin@surat.test",
        "password" => getenv("ADMIN_PASSWORD") ?: "password",
        "role" => "admin",
    ]);
    echo "Created initial administrator account.\n";
}
'

php artisan storage:link >/dev/null 2>&1 || true

php artisan config:cache
php artisan route:cache
php artisan view:cache

exec "$@"
