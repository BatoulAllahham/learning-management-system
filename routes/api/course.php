<?php

use App\Http\Controllers\CertificateController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\SearchHistoryController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\BannedMiddleware;
use App\Http\Middleware\StudentMiddleware;
use App\Http\Middleware\TeacherMiddleware;
use App\Http\Middleware\VerifiedEmailMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum',VerifiedEmailMiddleware::class,BannedMiddleware::class])->group(function () {

    Route::get('courses', [CourseController::class, 'getCourses']);
    Route::post('course/create', [CourseController::class, 'createCourse'])->middleware(TeacherMiddleware::class);
    Route::post('course/update/{courseID}', [CourseController::class, 'updateCourse'])->middleware(TeacherMiddleware::class);
    Route::get('course/search', [CourseController::class, 'searchCourse']);
    Route::get('course/title/search', [CourseController::class, 'searchCourse']);
    Route::get('course/searchHistory', [SearchHistoryController::class, 'getSearchHistory']);
    Route::delete('course/searchHistory/{courseID}', [SearchHistoryController::class, 'destroy']);
    Route::get('course/details/{courseID}', [CourseController::class, 'getCourseDetails']);
    Route::post('course/review/{courseId}', [CourseController::class, 'reviewCourse'])->middleware(AdminMiddleware::class);

    Route::get('completedCourses',[\App\Http\Controllers\CompletedCourseController::class, 'CompletedCourses']);

    Route::get('certificates',[CertificateController::class, 'certificates'])->middleware(StudentMiddleware::class);

    Route::delete('course/{courseID}', [CourseController::class, 'destroy']);

});

Route::get('certificate/verify/{userID}/{courseId}',[CertificateController::class, 'verifyCertificate']);





