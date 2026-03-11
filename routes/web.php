<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('navigation/nav');
// });
Route::get('/', function () {
    return view('layouts/home');
})->name('home');

Route::get('/explore', function () {
    return view('layouts/explore');
})->name('explore');
Route::get('/hotel', function () {
    return view('layouts/hotel');
})->name('hotel');
Route::get('/flight', function () {
    return view('layouts/flight');
})->name('flight');
Route::get('/restaurant', function () {
    return view('layouts/restaurant');
})->name('restaurant');
Route::get('/budget', function () {
    return view('layouts/budget');
})->name('budget');
Route::get('/rating', function () {
    return view('layouts/rating');
})->name('rating');