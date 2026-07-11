<?php

use App\Http\Controllers\v1\Admin\AuthorController;
use App\Http\Controllers\v1\Admin\BookController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1/admin')->group(function () {
    Route::middleware('auth.basic:authors')->group(function () {
        Route::apiResource('authors', AuthorController::class)->only(['index', 'store', 'show', 'update', 'destroy']);
        Route::apiResource('books', BookController::class)->only(['index', 'store', 'show', 'update', 'destroy']);
    });
});

Route::prefix('v1/public')->group(function () {
    Route::apiResource('authors', AuthorController::class)->only(['index', 'show']);
    Route::apiResource('books', BookController::class)->only(['index', 'show']);
});