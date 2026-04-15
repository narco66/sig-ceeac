<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class TrackLastLogin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = Auth::user();
            // Only update once per session to avoid DB writes on every request
            if (! $request->session()->has('last_login_tracked')) {
                $user->updateQuietly(['last_login_at' => now()]);
                $request->session()->put('last_login_tracked', true);
            }
        }

        return $next($request);
    }
}
