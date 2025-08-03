<?php

use App\Http\Controllers\StatisticsController;
use App\Http\Middleware\TeacherMiddleware;
use App\Http\Middleware\VerifiedEmailMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum',VerifiedEmailMiddleware::class,TeacherMiddleware::class])->group(function () {

    Route::get('teacher/course/statistics', [StatisticsController::class, 'teacherCourseStatistics']);
    Route::get('teacher/earning/statistics', [StatisticsController::class, 'teacherEarningsStatistics']);
    Route::get('teacher/lesson/statistics', [StatisticsController::class, 'teacherLessonStatistics']);
    Route::get('teacher/follow/statistics', [StatisticsController::class, 'teacherFollowersStatistics']);


});
