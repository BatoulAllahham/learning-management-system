<?php

use App\Http\Controllers\SubscriptionController;
use App\Http\Middleware\StudentMiddleware;
use App\Http\Middleware\VerifiedEmailMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum',VerifiedEmailMiddleware::class,StudentMiddleware::class])->group(function () {

    Route::post('courses/subscribe', [SubscriptionController::class, 'SubscribeCourse']);
    Route::get('user/payments', [SubscriptionController::class, 'myPayments']);
    Route::get('courses/ongoing', [SubscriptionController::class, 'getOngoingCourses']);
});

Route::post('/stripe/webhook', [SubscriptionController::class,'handleWebhook']);
