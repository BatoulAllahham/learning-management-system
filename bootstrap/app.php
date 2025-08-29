<?php

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\BannedMiddleware;
use App\Http\Middleware\EnsureTeacherOwnsCourse;
use App\Http\Middleware\StudentMiddleware;
use App\Http\Middleware\TeacherMiddleware;
use App\Http\Middleware\VerifiedEmailMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->append(BannedMiddleware::class);
    })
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
        $middleware->alias([
            'auth.admin' => AdminMiddleware::class,
            'auth.teacher' => TeacherMiddleware::class,
            'auth.student' => StudentMiddleware::class,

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
        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->is('api/*'))
                return response()->json(['message' => $e->getMessage()], 401);
        });

    })->create();
