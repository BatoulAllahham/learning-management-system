<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function (){
    Route::controller(ProfileController::class)->group(function (){
        Route::post('/profile','createProfile');
        Route::get('/my-profile','getMyProfile');
        Route::patch('/profile/avatar', 'updateAvatar');
        Route::get('/profiles/search', 'searchProfile');
    });
});
