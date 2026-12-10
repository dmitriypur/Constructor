<?php

use App\Http\Controllers\ConstructorImageController;
use App\Http\Controllers\ConstructorQuoteController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('types', [\App\Http\Controllers\TypeController::class, 'index']);
Route::get('coatings', [\App\Http\Controllers\CoatingController::class, 'index']);
Route::get('coating_childs', [\App\Http\Controllers\CoatingController::class, 'getCoating']);
Route::get('color_categories', [\App\Http\Controllers\ColorCategoryController::class, 'index']);
Route::get('decor_categories', [\App\Http\Controllers\DecorCategoryController::class, 'index']);
Route::get('colors', [\App\Http\Controllers\ColorController::class, 'index']);
Route::get('decors', [\App\Http\Controllers\DecorController::class, 'index']);
Route::get('threshold', [\App\Http\Controllers\ThresholdController::class, 'index']);
Route::get('fitting_categories', [\App\Http\Controllers\FittingCategoryController::class, 'index']);
Route::get('closeds', [\App\Http\Controllers\ClosedController::class, 'index']);
Route::get('decor_options', [\App\Http\Controllers\DecorOptionController::class, 'index']);
Route::post('constructor/quote', ConstructorQuoteController::class);
Route::post('constructor/images', [ConstructorImageController::class, 'store']);
Route::get('constructor/images/{pair}/{side}', [ConstructorImageController::class, 'show'])
    ->whereUuid('pair')->whereIn('side', ['out', 'in'])->name('constructor.image');
Route::get('stage', function () {
    return [
        "data" => [
            [
                "name" => "Первый этап",
                "active" => false,
                "type" => "all"
            ],
            [
                "name" => "Второй этап",
                "active" => true,
                "type" => "all"
            ],
            [
                "name" => "Этап 3",
                "active" => false,
                "type" => "leader"
            ],
            [
                "name" => "Этап 4",
                "active" => false,
                "type" => "jury_choice"
            ],
            [
                "name" => "Этап 5",
                "active" => false,
                "type" => "all"
            ]
        ]
    ];
});
