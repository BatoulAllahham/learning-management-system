<?php

use App\Http\Controllers\RatingController;
use App\Http\Middleware\VerifiedEmailMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum',VerifiedEmailMiddleware::class])->group(function () {

    Route::post('course/add/rating/{courseId}',[RatingController::class,'addRatingCourse']);
    Route::get('course/rating/{courseId}',[RatingController::class,'getCourseRating']);
});
