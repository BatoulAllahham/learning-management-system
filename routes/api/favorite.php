<?php

use App\Http\Controllers\FavoriteController;
use App\Http\Middleware\BannedMiddleware;
use App\Http\Middleware\VerifiedEmailMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum',VerifiedEmailMiddleware::class,BannedMiddleware::class])->group(function () {

    Route::post('courses/favorite/manage/{course_id}', [FavoriteController::class, 'manageFavorite']);
    Route::get('courses/favorite', [FavoriteController::class, 'getFavoriteCourses']);
});
