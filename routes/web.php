<?php

use App\Http\Controllers\AdminCardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminTemplateController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CardController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SharedCardController;
use App\Http\Controllers\TemplateController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/templates', [TemplateController::class, 'index'])->name('templates.index');
Route::get('/templates/{template}', [TemplateController::class, 'show'])->name('templates.show');
Route::get('/share/{shareToken}', [SharedCardController::class, 'show'])->name('shared-cards.show');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/cards', [CardController::class, 'index'])->name('cards.index');
    Route::get('/cards/create/{template}', [CardController::class, 'create'])->name('cards.create');
    Route::post('/cards', [CardController::class, 'store'])->name('cards.store');
    Route::get('/cards/{card}/edit', [CardController::class, 'edit'])->name('cards.edit');
    Route::put('/cards/{card}', [CardController::class, 'update'])->name('cards.update');
    Route::delete('/cards/{card}', [CardController::class, 'destroy'])->name('cards.destroy');
    Route::get('/cards/{card}', [CardController::class, 'show'])->name('cards.show');

    Route::middleware('can:access-admin')->group(function () {
        Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');

        Route::get('/admin/templates', [AdminTemplateController::class, 'index'])->name('admin.templates.index');
        Route::get('/admin/templates/create', [AdminTemplateController::class, 'create'])->name('admin.templates.create');
        Route::post('/admin/templates', [AdminTemplateController::class, 'store'])->name('admin.templates.store');
        Route::get('/admin/templates/{template}/edit', [AdminTemplateController::class, 'edit'])->name('admin.templates.edit');
        Route::put('/admin/templates/{template}', [AdminTemplateController::class, 'update'])->name('admin.templates.update');
        Route::post('/admin/templates/{template}/toggle', [AdminTemplateController::class, 'toggle'])->name('admin.templates.toggle');
        Route::delete('/admin/templates/{template}', [AdminTemplateController::class, 'destroy'])->name('admin.templates.destroy');

        Route::get('/admin/cards', [AdminCardController::class, 'index'])->name('admin.cards.index');
        Route::get('/admin/cards/{card}', [AdminCardController::class, 'show'])->name('admin.cards.show');
        Route::delete('/admin/cards/{card}', [AdminCardController::class, 'destroy'])->name('admin.cards.destroy');
    });
});
