<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SectionController;
use Illuminate\Support\Facades\Route;

Route::name('admin.')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    });

    Route::middleware('auth:admin')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/films', [SectionController::class, 'films'])->name('films.index');
        Route::get('/genders', [SectionController::class, 'genders'])->name('genders.index');
        Route::get('/users', [SectionController::class, 'users'])->name('users.index');
        Route::get('/reviews', [SectionController::class, 'reviews'])->name('reviews.index');
        Route::get('/ratings', [SectionController::class, 'ratings'])->name('ratings.index');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    });
});

Route::middleware('auth:admin')->group(function () {
    Route::resource('countries', CountryController::class)->except(['show'])->names('admin.countries');
    Route::resource('categories', CategoryController::class)->except(['show'])->names('admin.categories');
});
