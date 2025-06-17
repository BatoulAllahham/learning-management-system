<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class TeacherMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(!Auth::check())
            return response()->json(['message'=>'Unauthenticated'],401);
        if($request->user()->role !== 'teacher')
            return response()->json(['message'=>'Forbidden: This action is reserved to teachers only'],403);
        return $next($request);
    }
}
