<?php

use App\Http\Controllers\SpaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [SpaController::class, 'index'])->name('constructor.index');
Route::get('/configuration', fn () => redirect()->route('constructor.index'))->name('constructor.configuration');
Route::get('/up', fn () => response('OK'));
