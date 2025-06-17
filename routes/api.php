<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserCategoryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::middleware('auth:sanctum')->group(function (){
    Route::controller(UserCategoryController::class)->group(function () {
        Route::get('/my-categories', 'getMyCategories');
        Route::post('/store','storeUserCategories');
        Route::delete('/delete', 'deleteCategory');

    });
});





