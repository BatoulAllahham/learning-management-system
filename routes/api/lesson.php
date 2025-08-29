<?php

use App\Http\Controllers\LessonController;
use App\Http\Controllers\ViewController;
use App\Http\Middleware\BannedMiddleware;
use App\Http\Middleware\StudentMiddleware;
use App\Http\Middleware\TeacherMiddleware;
use App\Http\Middleware\VerifiedEmailMiddleware;
use Illuminate\Support\Facades\Route;


Route::middleware(['auth:sanctum',VerifiedEmailMiddleware::class,BannedMiddleware::class])->group(function () {

    Route::get('courses/{courseId}/lessons', [LessonController::class, 'getCourseLesson']);
    Route::get('lesson/details/{lessonId}', [LessonController::class, 'getLessonDetails']);
    Route::post('lesson/create', [LessonController::class, 'createLesson'])->middleware(TeacherMiddleware::class);
    Route::post('lesson/update/{lessonId}', [LessonController::class, 'updateLesson'])->middleware(TeacherMiddleware::class);
    Route::post('lesson/view/{lessonId}', [ViewController::class, 'viewLesson'])->middleware(StudentMiddleware::class);

    Route::delete('lesson/{lessonId}', [LessonController::class, 'destroy']);;
});
