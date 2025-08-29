<?php


use App\Http\Controllers\CommentController;
use App\Http\Controllers\ContactingController;
use App\Http\Controllers\ConversationController;
use App\Http\Controllers\FcmTokenController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserBlocksController;
use App\Http\Controllers\UserCategoryController;
use App\Http\Controllers\UserFollowsController;
use App\Http\Controllers\LessonPdfController;
use App\Models\User;
use App\Notifications\NewMessageNotification;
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
       //Route::post('/profile', 'createProfile');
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
        Route::post('/posts', 'store')->middleware('auth.teacher');
        Route::patch('/posts', 'update')->middleware('auth.teacher');
        Route::delete('/posts', 'destroy')->middleware('auth.teacher');
    });
});


//Lesson PDFs
Route::middleware('auth:sanctum')->group(function () {
    Route::controller(LessonPdfController::class)->group(function () {
        Route::get('/lesson/pdfs', 'index');
        Route::post('/add-pdf', 'store')->middleware('auth.teacher');
        Route::patch('/update-pdf', 'update')->middleware('auth.teacher');
        Route::delete('/delete-pdf', 'destroy')->middleware('auth.teacher');
    });
});


//Reports

Route::middleware('auth:sanctum')->group(function () {
    Route::controller(ReportController::class)->group(function () {
        Route::post('/send-report', 'sendReport');
        Route::get('/reports', 'index')->middleware('auth.admin');
        Route::get('/reports/details', 'getReportDetails')->middleware('auth.admin');
        Route::post('/reports/mark-all-as-read', 'markAllAsRead')->middleware('auth.admin');
    });
});




//Contact us
Route::middleware('auth:sanctum')->group(function () {
    Route::controller(ContactingController::class)->group(function () {
        Route::post('/contact-us', 'sendContactMessage');
        Route::get('/contact-us/messages', 'index')->middleware('auth.admin');
        Route::get('/contact-us/messages/details', 'getContactingMessage')->middleware('auth.admin');

    });
});


//Comments

Route::middleware('auth:sanctum')->group(function () {
    Route::controller(CommentController::class)->group(function () {
        Route::post('/comments', 'storeComment'); //to create a comment or a reply
        Route::get('/all-comments', 'index');//get all comments for a lesson or a post
        Route::patch('/comments/update', 'updateComment');
        Route::delete('/comments/delete', 'destroy');
    });
});


//Like
Route::middleware('auth:sanctum')->group(function () {
    Route::controller(LikeController::class)->group(function () {
        Route::post('/like', 'like');
        Route::delete('/unlike', 'unlike');
    });
});


//Conversation
Route::middleware('auth:sanctum')->group(function () {
    Route::controller(ConversationController::class)->group(function () {
        Route::get('/chats', 'index');
        Route::get('/chats/chat', 'getChatById');
        Route::delete('chats/chat/delete', 'destroy');

    });
});


//Message
Route::middleware('auth:sanctum')->group(function () {
    Route::controller(MessageController::class)->group(function () {
        Route::post('/send-message', 'sendMessage');
        Route::patch('/message/update', 'update');
        Route::delete('/message/delete', 'destroy');
    });
});



