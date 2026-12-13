#!/bin/sh
set -eu
cd "$(dirname "$0")/.."
export COPYFILE_DISABLE=1
npm run production
stage=$(mktemp -d)
mkdir -p "$stage"/bootstrap/cache "$stage"/database "$stage"/public "$stage"/resources/views \
    "$stage"/storage/app/public "$stage"/storage/framework/cache/data "$stage"/storage/framework/sessions \
    "$stage"/storage/framework/views "$stage"/storage/logs
cp composer.demo.json "$stage/composer.json"
cp composer.demo.lock "$stage/composer.lock"
sed -e 's/^APP_ENV=.*/APP_ENV=production/' -e 's/^DB_CONNECTION=.*/DB_CONNECTION=pgsql/' \
    -e 's/^DB_PORT=.*/DB_PORT=5432/' -e 's/^DB_USERNAME=.*/DB_USERNAME=constructor/' .env.example > "$stage/.env.example"
cp artisan "$stage/"
cp -R app config routes lang "$stage/"
cp bootstrap/app.php "$stage/bootstrap/"
mkdir -p "$stage/database/demo"
cp database/demo/catalog.json database/demo/schema.sql "$stage/database/demo/"
cp -R database/migrations "$stage/database/"
cp database/demo/*.php "$stage/database/migrations/"
cp -R public/index.php public/.htaccess public/robots.txt public/favicon.ico public/build "$stage/public/"
cp -R resources/views/index.blade.php resources/views/partials "$stage/resources/views/"
cp -R storage/app/public/img storage/app/public/pixel.png "$stage/storage/app/public/"
mkdir -p output
tar -C "$stage" --exclude='.DS_Store' --exclude='._*' --exclude='app/MoonShine' \
    --exclude='app/Providers/MoonShineServiceProvider.php' --exclude='config/moonshine.php' \
    -czf output/constructor-demo.tar.gz .
printf 'Demo archive: output/constructor-demo.tar.gz\n'
