<?php

use App\Http\Controllers\CourseController;
use App\Http\Middleware\VerifiedEmailMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum',VerifiedEmailMiddleware::class])->group(function () {

    Route::get('courses', [CourseController::class, 'getCourses']);
    Route::post('course/create', [CourseController::class, 'createCourse']);
    Route::post('course/update/{courseID}', [CourseController::class, 'updateCourse']);
    Route::post('course/search', [CourseController::class, 'searchCourse']);
    Route::get('course/details/{courseID}', [CourseController::class, 'getCourseDetails']);
});

