<?php

use App\Http\Controllers\CategoryController;
use App\Http\Middleware\VerifiedEmailMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum',VerifiedEmailMiddleware::class])->group(function () {

    Route::get('categories',[CategoryController::class ,'getCategories']);
});
