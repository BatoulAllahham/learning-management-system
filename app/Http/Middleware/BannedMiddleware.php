<?php

namespace App\Http\Middleware;

use App\Responses\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BannedMiddleware
{
    use ApiResponse;
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(auth()->user()->isBanned){
            return $this->apiResponse(
                [
                    'email' => 'maherhalaky@gmail.com',
                    'link'  => 'mailto:maherhalaky@gmail.com'
                ],
                "Your account has been banned.",
                403
            );
        }
        return $next($request);
    }
}
