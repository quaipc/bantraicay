<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

route::get('/hello', function () {
    return view('hello');
});
route::get('/hello2', [App\Http\Controllers\UserController::class, 'showHello']);


Route::get('/ptbn1', [App\Http\Controllers\LinearController::class, 'index']);
Route::post('/ptbn1', [App\Http\Controllers\LinearController::class, 'solve']);

Route::resource('cars', App\Http\Controllers\CarController::class);


use App\Http\Controllers\FoodController;
Route::resource('foods', FoodController::class);
