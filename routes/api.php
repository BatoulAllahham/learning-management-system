<?php


use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserBlocksController;
use App\Http\Controllers\UserCategoryController;
use App\Http\Controllers\UserFollowsController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\TeacherMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


//User Categories Controller
Route::middleware('auth:sanctum')->group(function () {
    Route::controller(UserCategoryController::class)->group(function () {
        Route::get('/my-categories', 'getMyCategories');
        Route::post('/store', 'storeUserCategories');
        Route::delete('/delete', 'deleteCategory');

    });
});


//Blocking Process
Route::middleware('auth:sanctum')->group(function () {
    Route::controller(UserBlocksController::class)->group(function () {
        Route::post('/users/block', 'blockUser');
        Route::delete('/users/unblock', 'unblockUser');
        Route::get('/users/blocked', 'getBlockedUsers');
    });
});


//Following Process
Route::middleware('auth:sanctum')->group(function () {
    Route::controller(UserFollowsController::class)->group(function () {
        Route::post('users/follow', 'followUser');
        Route::delete('/users/unfollow', 'unfollowUser');
        Route::get('/users/my-following', 'getMyFollowings'); // يعيد الاشخاص الذي يتابعهم المستخدم الحالي
        Route::get('/users/my-followers', 'getMyFollowers');//يعيد الاشحاص الذين يتابعونني
        Route::get('/users/following', 'getUserFollowings');
        Route::get('/users/followers', 'getUserFollowers');
    });
});


//Profile Actions
Route::middleware('auth:sanctum')->group(function () {
    Route::controller(ProfileController::class)->group(function () {
        Route::post('/profile', 'createProfile');
        Route::get('/my-profile', 'getMyProfile');
        Route::get('/users/profile', 'getUserProfile');
        Route::patch('/profile/update_profile', 'updateProfile');
        Route::get('/profiles/search', 'searchProfile');

    });
});


//Post Actions
Route::middleware('auth:sanctum')->group(function () {
    Route::controller(PostController::class)->group(function () {
        Route::get('/posts', 'index');
        Route::get('/teacher/posts', 'getTeacherPosts');
    });
});

Route::middleware(['auth:sanctum',TeacherMiddleware::class])->group(function () {
    Route::controller(PostController::class)->group(function () {
        Route::post('/posts', 'store');
        Route::patch('/posts', 'update');
        Route::delete('/posts', 'destroy');

    });
});



//Reports

Route::middleware(['auth:sanctum', AdminMiddleware::class])->group(function () {
    Route::controller(ReportController::class)->group(function () {
        Route::get('/reports', 'index');
        Route::get('/reports/details', 'getReportDetails');
    });
});

Route::middleware('auth:sanctum')->group(function () {
    Route::controller(ReportController::class)->group(function () {
        Route::post('/send-report', 'sendReport');

    });
});





