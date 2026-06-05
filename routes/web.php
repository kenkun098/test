<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/detail/{id}', [ProductController::class, 'show']);
Route::get('/products/register', [ProductController::class, 'create']);
Route::post('/products', [ProductController::class, 'store']);