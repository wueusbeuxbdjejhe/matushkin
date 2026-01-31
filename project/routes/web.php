<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ZayavkaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProfileController::class, 'index'])->name('home');
Route::post('/profile' , [ProfileController::class, 'store'])->name('store');


Route::post('/register', [AuthController::class, 'register'])->name('register');

Route::get('/signup', [AuthController::class, 'signup'])->name('signup');


Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::get('/logins', [AuthController::class, 'logins'])->name('logins');


Route::get('/zayavka', [ZayavkaController::class, 'index'])->name('zayavka');
Route::post('/zayavka', [ZayavkaController::class, 'store'])->name('zayavka.store');



Route::post('/history', [ZayavkaController::class, 'history'])->name('history.post');
Route::get('/history', [ZayavkaController::class, 'store'])->name('history.store');
