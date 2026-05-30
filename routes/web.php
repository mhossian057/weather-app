<?php

use App\Http\Controllers\WeatherController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/', [WeatherController::class, 'index'])->name('weather.index');
