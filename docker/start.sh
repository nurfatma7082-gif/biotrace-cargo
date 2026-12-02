#!/usr/bin/env sh
set -e

mkdir -p /app/database /app/storage/framework/cache/data /app/storage/framework/sessions /app/storage/framework/views /app/storage/logs /app/bootstrap/cache
chmod -R 775 /app/storage /app/bootstrap/cache /app/database

DB_FILE="${DB_DATABASE:-/app/database/database.sqlite}"
if [ ! -f "$DB_FILE" ]; then
    touch "$DB_FILE"
fi

php artisan optimize:clear --no-interaction
php artisan migrate --force --no-interaction

USER_COUNT=$(php -r "require 'vendor/autoload.php'; \$app = require 'bootstrap/app.php'; \$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); try { echo App\Models\User::count(); } catch (Throwable \$e) { echo '0'; }")
if [ "$USER_COUNT" = "0" ]; then
    echo "Seeding initial BioTrace database..."
    php artisan db:seed --force --no-interaction
fi

export PHP_CLI_SERVER_WORKERS=4
exec php -S "0.0.0.0:${PORT:-8000}" -t public
