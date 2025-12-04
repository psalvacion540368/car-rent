<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\MyBookingController;
use App\Http\Controllers\VehicleController;


Route::get('/', function () {
    return view('welcome');
});
Route::get('/', function () {
    return view('index');
});

// Include authentication routes if using Laravel's built-in auth
Auth::routes();
// Example dashboard route
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/', [IndexController::class, 'index']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/my-booking', [MyBookingController::class, 'index'])->name('my.booking')->middleware('auth');
Route::get('/vehicle/{vhid}', [VehicleController::class, 'show'])->name('vehicle.details');
Route::post('/vehicle/{vhid}/book', [VehicleController::class, 'book'])->name('vehicle.book')->middleware('auth');
