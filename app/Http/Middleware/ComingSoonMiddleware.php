<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
class ComingSoonMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
         // Allow access to the coming soon page and admin login
         if ($request->routeIs('comingsoon') || $request->routeIs('admin.login') || Auth::check() && Auth::user()->isAdmin()) {
            return $next($request);
        }

        // Redirect all other pages to the coming soon page
        return redirect()->route('comingsoon');
    }
}
