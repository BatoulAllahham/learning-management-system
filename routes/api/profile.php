<?php

use App\Http\Controllers\ProfileController;
use App\Http\Middleware\VerifiedEmailMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum',VerifiedEmailMiddleware::class])->group(function () {

    Route::get('profiles', [ProfileController::class, 'profiles']);

});
