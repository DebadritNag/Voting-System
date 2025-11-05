<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\AuthManager;
use Illuminate\Contracts\Auth\Guard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureVoterRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $guard = Auth::guard();
        if (!$guard->check()) {
            return redirect()->route('login')->with('error', 'Please log in first.');
        }

        $user = $guard->user();
        if ($user && $user->role === 'voter') {
            return $next($request);
        }

        return redirect()->route('dashboard')->with('error', 'Unauthorized. Voter role required.');
    }
}
