<?php

use App\Http\Controllers\LessonController;
use App\Http\Middleware\VerifiedEmailMiddleware;
use Illuminate\Support\Facades\Route;


Route::middleware(['auth:sanctum',VerifiedEmailMiddleware::class])->group(function () {

    Route::get('courses/{course}/lessons', [LessonController::class, 'getCourseLesson']);
    Route::get('lesson/details/{lessonId}', [LessonController::class, 'getLessonDetails']);
    Route::post('lesson/create', [LessonController::class, 'createLesson']);
    Route::post('lesson/update/{lessonId}', [LessonController::class, 'updateLesson']);
});
