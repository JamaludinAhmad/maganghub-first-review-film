<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CastController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::get('/welcome', [AuthController::class, 'welcome'])->name('welcome');

Route::get('/table', [AdminController::class, 'table'])->name("table");
Route::get('/data-tables', [AdminController::class, 'dataTables'])->name("dataTables");


Route::get('/casts', [CastController::class, 'index'])->name('cast.index');
Route::get('/casts/create', [CastController::class, 'create'])->name('cast.create');
Route::post('/casts', [CastController::class, 'store'])->name('cast.store');
Route::get('/casts/{id}', [CastController::class, 'show'])->name('cast.show');
Route::get('/casts/{id}/edit', [CastController::class, 'edit'])->name('cast.edit');
Route::put('/casts/{id}', [CastController::class, 'update'])->name('cast.update');
Route::delete('/casts/{id}', [CastController::class, 'destroy'])->name('cast.destroy');
