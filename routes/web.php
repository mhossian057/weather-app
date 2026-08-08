<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\WeatherController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/', [WeatherController::class, 'index'])->name('weather.index');
Route::get('/forecast', [WeatherController::class, 'forecast'])->name('weather.forecast');

Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');
