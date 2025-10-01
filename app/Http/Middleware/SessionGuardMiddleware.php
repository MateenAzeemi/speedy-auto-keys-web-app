<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
class SessionGuardMiddleware
{
  
    public function handle(Request $request, Closure $next, $guard = null)
    {
        if ($guard) {
            $sessionKey = $guard . '_session';
            config(['session.cookie' => $sessionKey]);
        }

        return $next($request);
    }
}
