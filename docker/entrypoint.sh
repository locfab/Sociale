#!/bin/sh
set -e
cd /var/www/html

[ -f .env ] || cp .env.example .env

if [ ! -f vendor/autoload.php ]; then
    composer install --no-interaction --prefer-dist
fi

if ! grep -Eq '^APP_KEY=.+' .env; then
    php artisan key:generate --force
fi

# Attente de la base de donnees
echo "Attente de la base de donnees..."
i=0
until php -r '
    require "vendor/autoload.php";
    $e = Dotenv\Dotenv::createArrayBacked(getcwd())->load();
    try { new PDO("mysql:host=".($e["DB_HOST"] ?? "db").";port=".($e["DB_PORT"] ?? 3306).";dbname=".$e["DB_DATABASE"], $e["DB_USERNAME"], $e["DB_PASSWORD"]); exit(0); }
    catch (Throwable $t) { exit(1); }
' ; do
    i=$((i+1))
    [ "$i" -gt 60 ] && { echo "Base de donnees injoignable"; exit 1; }
    sleep 2
done

php artisan storage:link --force >/dev/null 2>&1 || true
php artisan migrate --force

exec "$@"
