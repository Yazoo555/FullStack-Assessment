<?php

use App\Http\Controllers\AdminCardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminTemplateController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CardController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SharedCardController;
use App\Http\Controllers\TemplateController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/templates', [TemplateController::class, 'index'])->name('templates.index');
Route::get('/templates/{template}', [TemplateController::class, 'show'])->name('templates.show');
Route::get('/share/{shareToken}', [SharedCardController::class, 'show'])->name('shared-cards.show');

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate']);
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Static create route is registered before dynamic /cards/{card} routes.
    Route::get('/cards/create/{template}', [CardController::class, 'create'])->name('cards.create');
    Route::resource('cards', CardController::class)->only([
        'index', 'store', 'show', 'edit', 'update', 'destroy',
    ]);

    Route::middleware('can:access-admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');

        Route::post('/templates/{template}/toggle', [AdminTemplateController::class, 'toggle'])->name('templates.toggle');
        Route::resource('templates', AdminTemplateController::class)->except(['show']);

        Route::resource('cards', AdminCardController::class)->only(['index', 'show', 'destroy']);
    });
});
