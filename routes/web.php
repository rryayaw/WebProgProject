<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BacklogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\TopGamesController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/games', [GameController::class, 'index'])->name('games.index');
Route::get('/games/{game}', [GameController::class, 'show'])->name('games.show'); // {game} is the slug

// Read-only browsing pages, open to guests.
Route::get('/top', [TopGamesController::class, 'index'])->name('top');
Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    // At most 5 login attempts per minute, to slow down password guessing.
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/backlog', [BacklogController::class, 'index'])->name('backlog.index');
    Route::post('/backlog', [BacklogController::class, 'store'])->name('backlog.store');
    Route::patch('/backlog/{entry}', [BacklogController::class, 'update'])->name('backlog.update');
    Route::delete('/backlog/{entry}', [BacklogController::class, 'destroy'])->name('backlog.destroy');

    Route::post('/games/{game}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::patch('/reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
});

// Admin area: every route in here requires a logged-in admin.
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::view('/', 'admin.index')->name('index');

    Route::resource('games', Admin\GameController::class)->except(['show']);
    Route::resource('genres', Admin\GenreController::class)->except(['show', 'create']);
    Route::resource('platforms', Admin\PlatformController::class)->except(['show', 'create']);
    Route::resource('reviews', Admin\ReviewController::class)->only(['index', 'destroy']);
});
