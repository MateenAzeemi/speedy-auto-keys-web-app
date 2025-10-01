<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if user is logged in and has admin role
        if (!Auth::check() || optional(Auth::user())->role !== 'admin') {
            return redirect()->route('unauthorized');
        }

        return $next($request);
        // Redirect unauthorized users to a custom error page
        // return redirect()->route('unauthorized')->with('error', 'You are not authorized to access this page.');
    }
}
