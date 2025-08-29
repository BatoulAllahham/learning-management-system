<?php

use App\Http\Controllers\AnswerController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\ResultController;
use App\Http\Middleware\BannedMiddleware;
use App\Http\Middleware\StudentMiddleware;
use App\Http\Middleware\TeacherMiddleware;
use App\Http\Middleware\VerifiedEmailMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum',VerifiedEmailMiddleware::class,BannedMiddleware::class])->group(function () {

    Route::middleware(TeacherMiddleware::class)->group(function () {

        Route::post('question/add',[QuestionController::class,'addQuestion']);
        Route::post('question/update/{questionId}',[QuestionController::class,'updateQuestion']);
        Route::delete('question/delete/{questionId}',[QuestionController::class,'deleteQuestion']);

        Route::post('option/update/{optionId}',[QuestionController::class,'updateOption']);



        Route::post('quiz/create',[QuizController::class,'createQuiz']);
    });

    Route::get('quiz/{quizId}', [QuizController::class, 'quiz']);
    Route::get('quiz/result/{quizId}',[ResultController::class,'result'])->middleware(StudentMiddleware::class);
    Route::post('answer/create',[AnswerController::class,'addAnswers'])->middleware(StudentMiddleware::class);



});

