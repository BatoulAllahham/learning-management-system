<?php

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\EnsureTeacherOwnsCourse;
use App\Http\Middleware\VerifiedEmailMiddleware;
use App\Models\User;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Validation\ValidationException;
use App\Http\Middleware\TeacherMiddleware;


return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->append(VerifiedEmailMiddleware::class);
    })
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'auth.admin' => AdminMiddleware::class,
            'auth.teacher' => TeacherMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (ValidationException $e, $request) {
            return response()->json([
                'data' => null,
                'message' => $e->errors(),
                'status' => 422
            ], 422);
        });
    })


    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
