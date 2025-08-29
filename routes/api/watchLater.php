<?php

use App\Http\Controllers\WatchLaterController;
use App\Http\Middleware\BannedMiddleware;
use App\Http\Middleware\VerifiedEmailMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum',VerifiedEmailMiddleware::class,BannedMiddleware::class])->group(function () {

    Route::post('courses/watchLater/manage/{course_id}', [WatchLaterController::class, 'manageWatchLater']);
    Route::get('courses/watchLater', [WatchLaterController::class, 'getFavoriteCourses']);
});
