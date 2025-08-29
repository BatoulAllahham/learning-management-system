<?php

use App\Http\Controllers\UserController;
use App\Http\Middleware\BannedMiddleware;
use App\Http\Middleware\VerifiedEmailMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum',VerifiedEmailMiddleware::class,BannedMiddleware::class])->group(function () {

    Route::post('/reset/password',[UserController::class,'resetPassword']);
    Route::post('logout', [UserController::class, 'logout']);
    Route::post('user/ban/{userId}', [UserController::class, 'manageBanUser']);
    Route::delete('user/delete', [UserController::class, 'destroy']);
});
Route::post('student/register',[UserController::class,'register']);
Route::post('teacher/register',[UserController::class,'register']);
Route::post('login',[UserController::class,'login']);
Route::post('admin/login',[UserController::class,'login']);
Route::post('teacher/login',[UserController::class,'login']);

Route::post('forgetPassword',[UserController::class,'forgetPassword']);
Route::post('email/verification',[UserController::class,'emailVerification'])->middleware(['throttle:3,1','auth:sanctum']);
Route::get('resend/verificationCode',[UserController::class,'resendVerificationCode'])->middleware(['throttle:1,1','auth:sanctum']);

