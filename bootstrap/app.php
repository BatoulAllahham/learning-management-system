<?php

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\EnsureTeacherOwnsCourse;
use App\Http\Middleware\StudentMiddleware;
use App\Http\Middleware\TeacherMiddleware;
use App\Http\Middleware\VerifiedEmailMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Validation\ValidationException;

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
        $middleware->append(AdminMiddleware::class);
    })
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->append(TeacherMiddleware::class);
    })
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->append(StudentMiddleware::class);
    })

    ->withMiddleware(function (Middleware $middleware) {
        //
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
