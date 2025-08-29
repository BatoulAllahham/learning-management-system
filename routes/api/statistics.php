<?php

use App\Http\Controllers\StatisticsController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\BannedMiddleware;
use App\Http\Middleware\TeacherMiddleware;
use App\Http\Middleware\VerifiedEmailMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum',VerifiedEmailMiddleware::class,BannedMiddleware::class])->group(function () {

    Route::get('course/statistics', [StatisticsController::class, 'teacherCourseStatistics']);
    Route::get('earning/statistics', [StatisticsController::class, 'teacherEarningsStatistics']);
    Route::get('lesson/statistics', [StatisticsController::class, 'teacherLessonStatistics']);
    Route::get('teacher/follow/statistics', [StatisticsController::class, 'teacherFollowersStatistics']);
    Route::get('admin/user/statistics', [StatisticsController::class, 'usersStatistics']);
    Route::get('admin/category/statistics', [StatisticsController::class, 'categoriesStatistics']);
    Route::get('admin/subscription/statistics', [StatisticsController::class, 'subscriptionStatistics']);
});
