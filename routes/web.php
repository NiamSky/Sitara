<?php

use App\Http\Controllers\User\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;

Route::get('/', function () {
    return view('home');
});

// Authentication 
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Middleware (semua role)
Route::middleware(['auth', 'role:admin,editor,user'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard.page.user.index');
    })->name('dashboard');
});

// Middleware (Hanya admin)
Route::middleware(['auth', 'role:admin,editor,user'])->prefix('admin')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard.page.user.index');
    })->name('dashboard');

    // User Management
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::resource('users', UserController::class);
});
