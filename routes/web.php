<?php

use App\Http\Controllers\AchievementController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1')->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/', HomeController::class)->name('home');
    Route::get('/api/cats', [CatController::class, 'index'])->name('cats.index');
    Route::post('/api/cats', [CatController::class, 'store'])->name('cats.store');
    Route::get('/api/map-pins', [CatController::class, 'mapPins'])->name('cats.mapPins');
    Route::get('/api/achievements', [AchievementController::class, 'index'])->name('achievements.index');
    Route::post('/api/achievements', [AchievementController::class, 'store'])->name('achievements.store');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
