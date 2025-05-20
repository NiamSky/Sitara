<?php

use App\Http\Controllers\User\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Dashboard\LandCertificateController;
use App\Http\Controllers\Dashboard\OverviewController;
use App\Http\Controllers\PersonController;

Route::get('/', function () {
    return view('index');
})->name('home');

// Authentication 
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Middleware (semua role)
Route::middleware(['auth', 'role:admin,editor,user'])->group(function () {
    Route::get('/dashboard', [OverviewController::class, 'index'])->name('dashboard');
});

// Middleware (Hanya admin)
Route::middleware(['auth', 'role:admin,editor'])->prefix('admin')->group(function () {
    // User Management
    Route::resource('users', UserController::class);

    // Land Certificates Management
    Route::resource('landcertificates', LandCertificateController::class, [
        'parameters' => ['landcertificates' => 'landCertificate']
    ]);
    Route::get('landcertificates/{landCertificate}/download', [LandCertificateController::class, 'downloadPdf'])
    ->name('landcertificates.download');
    Route::resource('persons', PersonController::class);
});

// Search Route
Route::get('/autocomplete/persons', [LandCertificateController::class, 'autocomplete'])
    ->name('landcertificates.autocomplete');
Route::get('/search', [LandCertificateController::class, 'search'])->name('landcertificates.search');
