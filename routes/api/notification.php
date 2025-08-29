<?php

use App\Http\Controllers\NotificationController;
use App\Http\Middleware\BannedMiddleware;
use App\Http\Middleware\VerifiedEmailMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum',VerifiedEmailMiddleware::class,BannedMiddleware::class])->group(function () {

    Route::get('notifications', [NotificationController::class, 'getNotifications']);
    Route::post('notification/read/{notificationId}', [NotificationController::class, 'readNotification']);
    Route::post('notification/markAllAsRead', [NotificationController::class, 'markAllAsRead']);
    Route::delete('notification/destroy/{notificationId}', [NotificationController::class, 'destroy']);
});


