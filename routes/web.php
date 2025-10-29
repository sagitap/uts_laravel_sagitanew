<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PublisherController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::resource('books', BookController::class);
Route::resource('categories', CategoryController::class);
Route::resource('publishers', PublisherController::class);
