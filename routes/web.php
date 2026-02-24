<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SalesController;

// 1️⃣ Home
Route::get('/', [HomeController::class, 'index']);

// 2️⃣ Products (Route Prefix)
Route::prefix('category')->group(function () {
    Route::get('/{category}', [ProductController::class, 'show']);
});

// 3️⃣ User (Route Parameter)
Route::get('/user/{id}/name/{name}', [UserController::class, 'profile']);

// 4️⃣ Sales
Route::get('/sales', [SalesController::class, 'index']);