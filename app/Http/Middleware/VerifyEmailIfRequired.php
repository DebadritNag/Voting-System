<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyEmailIfRequired
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // If user is authenticated and has verified email, allow access
        if ($request->user() && $request->user()->hasVerifiedEmail()) {
            return $next($request);
        }

        // If user is authenticated but email not verified, check if they need verification
        if ($request->user() && !$request->user()->hasVerifiedEmail()) {
            // Redirect to verification notice only if email verification is required
            return redirect()->route('verification.notice');
        }

        return $next($request);
    }
}
