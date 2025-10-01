<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureProfileIsCompleted
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if ($user && $user->role === 'locksmith' && !$user->profile_completed) {
            return redirect()->route('locksmith.profile.create')
                ->with('error', 'Please complete your profile before accessing the dashboard.');
        }

        return $next($request);
    }
}
