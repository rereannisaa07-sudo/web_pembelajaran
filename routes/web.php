<?php

use App\Http\Controllers\AuthController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

Route::middleware('auth')->group(function () {
    // Arahkan ke dashboard sesuai peran
    Route::get('/dashboard', function () {
        return redirect()->route(match (auth()->user()->role) {
            'admin' => 'admin.dashboard',
            'guru' => 'guru.dashboard',
            default => 'siswa.dashboard',
        });
    })->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware(RoleMiddleware::class . ':admin')
        ->prefix('admin')->name('admin.')->group(function () {
            Route::get('/dashboard', fn () => view('admin.dashboard'))->name('dashboard');
        });

    Route::middleware(RoleMiddleware::class . ':guru')
        ->prefix('guru')->name('guru.')->group(function () {
            Route::get('/dashboard', fn () => view('guru.dashboard'))->name('dashboard');
        });

    Route::middleware(RoleMiddleware::class . ':siswa')
        ->prefix('siswa')->name('siswa.')->group(function () {
            Route::get('/dashboard', fn () => view('siswa.dashboard'))->name('dashboard');
        });
});