<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {

    }

    private function routes(): void
    {
        $apiRouteFiles = [
            'user.php',
            'profile.php',
            'course.php',
            'lesson.php',
            'subscription.php',
            'favorite.php',
            'watchLater.php',
            'category.php',
            'rating.php',
            'notification.php',
            'quiz.php',
            'statistics.php'
        ];
//        foreach ($apiRouteFiles as $routeFile) {
//            Route::prefix('api')->middleware('api')->group(base_path("routes/Api/{$routeFile}"));
//        }

        Route::prefix('api')
            ->middleware('api')
            ->group(function () use ($apiRouteFiles) {
                foreach ($apiRouteFiles as $routeFile) {
                    require base_path("routes/Api/{$routeFile}");
                }
            });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->routes();
    }
}
