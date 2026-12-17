<?php

use App\Http\Controllers\CategoryApiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductApiController;
use Illuminate\Support\Facades\Route;

Route::get('/category', [CategoryApiController::class, 'getAll'])
    ->name('api.categories.index');
Route::get('/category/{id}', [CategoryApiController::class, 'getById'])
    ->whereNumber('id')
    ->name('api.categories.show');
Route::post('/category', [CategoryApiController::class, 'store'])
    ->name('api.categories.store');
Route::put('/category/{id}', [CategoryApiController::class, 'update'])
    ->whereNumber('id')
    ->name('api.categories.update');
Route::delete('/category/{id}', [CategoryApiController::class, 'destroy'])
    ->whereNumber('id')
    ->name('api.categories.destroy');

Route::get('/product', [ProductApiController::class, 'get'])
    ->name('api.products.legacy-index');
Route::get('/product/{id}', [ProductApiController::class, 'getById'])
    ->whereNumber('id')
    ->name('api.products.show');
Route::post('/product', [ProductApiController::class, 'store'])
    ->name('api.products.store');
Route::put('/product/{id}', [ProductApiController::class, 'update'])
    ->whereNumber('id')
    ->name('api.products.update');
Route::delete('/product/{id}', [ProductApiController::class, 'destroy'])
    ->whereNumber('id')
    ->name('api.products.destroy');

Route::get('/users', [UserController::class, 'get'])
    ->name('api.users.index');

Route::get('/categories/by-user', [UserController::class, 'getCategoryByUser'])
    ->name('api.categories.by-user');

Route::get('/products', [ProductApiController::class, 'get'])
    ->name('api.products.index');
