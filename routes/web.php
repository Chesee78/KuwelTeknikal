<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\UpdateController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return Auth::check() ? redirect('/game') : redirect('/login');
});

Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    
    Route::get('/game', [GameController::class, 'game'])->name('game');
    Route::get('/game/{id}', [GameController::class, 'detail'])->name('game-detail');
    
    Route::get('/genre', [GenreController::class, 'genre'])->name('genre');
    Route::get('/genre/{id}', [GenreController::class, 'detail'])->name('genre-detail');
    
    Route::get('/update', [UpdateController::class, 'index'])->name('update.index');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout']);