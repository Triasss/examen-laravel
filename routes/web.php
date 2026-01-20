<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\AdminController;

// Página principal
Route::get('/', function () {
    return Auth::check() ? redirect('/admin') : redirect('/guest');
});

Route::get('/guest', [GuestController::class, 'index'])->middleware('guest')->name('guest.index');
Route::get('/guest/create/{id}', [GuestController::class, 'create'])->middleware('guest')->name('guest.create');
Route::post('/guest', [GuestController::class, 'store'])->middleware('guest')->name('guest.store');
Route::get('/admin', [AdminController::class, 'index'])->middleware('auth')->name('admin.index');


Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});
// Logout   
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
