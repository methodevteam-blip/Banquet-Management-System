<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ThrottleLoginAttempts
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        $email = $request->input('email');

        $key = 'login:' . $email;

        // Check if the rate limit has been exceeded
        if (RateLimiter::tooManyAttempts($key, 3)) {
            return back()->with('error', 'Too many login attempts. Please try again in 5 minutes.');
        }

        // Increment the login attempts count
        RateLimiter::hit($key, 300); // 5 minutes

        // Proceed with the request
        return $next($request);
    }
}
