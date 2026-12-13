<?php

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

if (DB::getDriverName() !== 'mysql') {
    throw new RuntimeException('Run the export against the local MySQL catalog.');
}

$tables = [
    'sides', 'types', 'coatings', 'color_categories', 'colors', 'decor_categories',
    'decors', 'decor_options', 'thresholds', 'fitting_categories', 'closeds', 'closed_option',
];

DB::statement("SET SESSION time_zone = '+00:00'");
DB::statement('SET TRANSACTION READ ONLY');
$catalog = DB::transaction(function () use ($tables) {
    $data = [];
    foreach ($tables as $table) {
        $data[$table] = DB::table($table)->orderBy('id')->get();
    }

    return $data;
});

$json = json_encode($catalog, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
$path = database_path('demo/catalog.json');
file_put_contents($path.'.tmp', $json.PHP_EOL);
rename($path.'.tmp', $path);
