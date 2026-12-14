#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")/.."
stage=${1:?Supply a new staging directory}
mkdir "$stage"
mkdir -p "$stage"/{bootstrap/cache,database/demo,public,resources/views,storage/{app/public,framework/{cache/data,sessions,views},logs}}
cp composer.demo.json "$stage/composer.json"
cp composer.demo.lock "$stage/composer.lock"
cp artisan "$stage/"
tar --exclude=app/MoonShine --exclude=app/Providers/MoonShineServiceProvider.php --exclude=config/moonshine.php --exclude=.DS_Store -cf - app config routes lang database/migrations | tar -xf - -C "$stage"
cp bootstrap/app.php "$stage/bootstrap/"
cp database/demo/{catalog.json,schema.sql} "$stage/database/demo/"
cp database/demo/*.php "$stage/database/migrations/"
cp -R public/{index.php,robots.txt,favicon.ico,build} "$stage/public/"
cp -R resources/views/{index.blade.php,partials} "$stage/resources/views/"
test -s "$stage/public/build/manifest.json"
test ! -e "$stage/app/MoonShine"
test ! -e "$stage/.env"
