<?php

use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::pattern('product', '[0-9]+');

Route::prefix('v1')
    ->middleware('auth:sanctum')
    ->name('api.')
    ->group(function () {
        Route::get('/user', [UserController::class, 'show'])
            ->name('user');

        Route::apiResource('products', ProductController::class);
    });