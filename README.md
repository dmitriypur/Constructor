<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

## Публикация на doors.web-func.ru

Каждый push в main запускает .github/workflows/production.yml. GitHub Actions собирает фронтенд командой npm run production, проверяет редактор на PHP 8.2 и серверную сборку Laravel 12 на PHP 8.3, PostgreSQL 16 и Redis. Для доставки нужен DEPLOY_ENABLED=true в переменных репозитория и окружение production с APP_URL, DEPLOY_HOST, DEPLOY_PORT, DEPLOY_USER, DEPLOY_KNOWN_HOSTS и DEPLOY_SSH_KEY. Ключ ограничен приёмом релизов. Секреты приложения хранятся на сервере.

Первичная миграция загружает database/demo/catalog.json один раз. Последующие изменения каталога требуют отдельной миграции данных. Фотографии находятся в shared/storage/app/public и не входят в сборку. Локальные учётные записи MoonShine остаются в MySQL.

После выпуска сравните https://doors.web-func.ru/release-sha с main и проверьте /up и /api/types. При сбое проверьте журнал Actions и shared/storage/logs. Сервер проверяет резервную копию перед миграциями и переключает current атомарно. Для ручного отката администратор проверяет совместимость схемы и переключает current на предыдущий исправный каталог releases. Откат кода сохраняет состояние PostgreSQL. Восстановление базы требует отдельного решения.


<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Публичное демо

Для сервера используйте отдельную сборку Laravel 12 без MoonShine. Обычный `composer.json` в корне сохраняет старую админку на Laravel 9 только для локального редактирования каталога. Не публикуйте рабочую папку. Для демо зависимости зафиксированы в `composer.demo.json` и `composer.demo.lock`.

1. На машине с исходниками установите пакеты командой `npm ci` и запустите `sh scripts/package-demo.sh`. Архив `output/constructor-demo.tar.gz` содержит готовую сборку Vite, каталог и фото. После изменений в локальной MySQL перед сборкой выполните `php scripts/export-demo-catalog.php`. Команда обновит снимок `database/demo/catalog.json` для новой установки.
2. Распакуйте в новый каталог на сервере. Нужны PHP 8.2+ с GD и PDO PostgreSQL (pdo_pgsql), Composer и отдельная пустая база PostgreSQL с правом создавать таблицы. Создайте `.env` из `.env.example`, задайте HTTPS-адрес, параметры БД и `APP_ENV=production`. Оставьте отладку отключённой. Корень сайта должен указывать на `public/`. Дайте PHP доступ на запись в `storage` и `bootstrap/cache`.
3. Для первой установки выполните команды ниже. В архиве заданы `DB_CONNECTION=pgsql` и `DB_PORT=5432`. Укажите `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` и при необходимости `DB_SSLMODE` согласно требованиям хостинга. Миграция создаст таблицы, загрузит каталог и настроит счётчики ID. При обновлении сохраните ключ приложения и существующие данные. Повторный запуск миграций не синхронизирует каталог с MySQL.

```sh
composer install --no-dev --optimize-autoloader
php artisan key:generate
php artisan migrate --force
php artisan storage:link
php artisan config:cache
```

4. Включите cron от пользователя сайта, заменив пути на серверные.

```cron
* * * * * cd /path/to/demo && /path/to/php artisan schedule:run
```

Команда `constructor:prune-images` запускается каждый час и удаляет пары PNG старше 48 часов. После удаления старые ссылки перестанут работать. Проверить расписание можно командой `php artisan schedule:list`.

## Локальный запуск конструктора

Снимок `database/catalog/catalog.sql` содержит схему и данные 12 таблиц каталога. Для локальной проверки создайте отдельную пустую базу MySQL с кодировкой `utf8mb4`. В `.env`, созданном из `.env.example`, укажите параметры подключения и URL приложения. Снимок каталога импортируется отдельно от миграций Laravel и MoonShine.

```sh
composer install
php artisan key:generate
mysql --default-character-set=utf8mb4 -h 127.0.0.1 -P 3306 -u DB_USER -p DB_NAME < database/catalog/catalog.sql
php artisan migrate
php artisan moonshine:user
```

В SQL сохранены пути к файлам. На исходной копии соберите архив изображений по пути вне веб-каталога. Распакуйте его в `storage/app/public` на новой копии, сохранив относительные пути. Отсутствующие исходные изображения будут показаны заглушками.

```sh
# На исходной копии
tar -C storage/app/public -czf /path/to/constructor-images.tar.gz img pixel.png

# На новой копии
tar -C storage/app/public -xzf /path/to/constructor-images.tar.gz
php artisan storage:link
npm ci
npm run development
```

Кэш обслуживается командой `php artisan optimize:clear`. При необходимости пересоберите кэш конфигурации командой `php artisan config:cache`. Для локальной проверки демо оставьте `APP_DEBUG=false` и `DEBUGBAR_ENABLED=false`. Рендер PNG требует расширение PHP GD.

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains over 2000 video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the Laravel [Patreon page](https://patreon.com/taylorotwell).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Cubet Techno Labs](https://cubettech.com)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[Many](https://www.many.co.uk)**
- **[Webdock, Fast VPS Hosting](https://www.webdock.io/en)**
- **[DevSquad](https://devsquad.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[OP.GG](https://op.gg)**
- **[WebReinvent](https://webreinvent.com/?utm_source=laravel&utm_medium=github&utm_campaign=patreon-sponsors)**
- **[Lendio](https://lendio.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
