<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;


Route::get('/login', [
    AuthController::class,
    'login'
])->name('login');

Route::post('/login', [
    AuthController::class,
    'authenticate'
]);

Route::middleware('auth')->group(function(){

    Route::get('/dashboard', [
        DashboardController::class,
        'index'
    ])->name('dashboard');

    Route::post('/logout', [
        AuthController::class,
        'logout'
    ])->name('logout');

});

Route::redirect('/', '/login');
Route::get('/dashboard', function () {
    return view('dashboard.index');
})->name('dashboard');

Route::get('/user', function () {
    return "Halaman User";
})->name('user.index');

Route::get('/pelanggan', function () {
    return "Halaman Pelanggan";
})->name('pelanggan.index');

Route::get('/tagihan', function () {
    return "Halaman Tagihan";
})->name('tagihan.index');