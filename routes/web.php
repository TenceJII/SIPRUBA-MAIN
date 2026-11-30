<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\HomeController;


Route::get('/', function () {
    return Inertia::render('Home', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('home', [HomeController::class, 'index'])
    ->middleware(['auth', 'verified', 'role:admin,mahasiswa,user'])
    ->name('dashboard');

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->group(function () {

        Route::get('/dashboard', fn () => redirect()->route('dashboard'))
            ->name('admin.dashboard');

    });

// Role "user" tetap diterima untuk kompatibilitas selama data lama dimigrasikan.
Route::middleware(['auth', 'role:mahasiswa,user'])
    ->group(function () {

        Route::get('/dashboard-user', fn () => redirect()->route('dashboard'))
            ->name('user.dashboard');

    });

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/news', [NewsController::class, 'index']);
});

require __DIR__ . '/auth.php';
