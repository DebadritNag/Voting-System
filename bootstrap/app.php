<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Trust proxies for ngrok and load balancers
        $middleware->trustProxies(
            at: env('TRUST_PROXIES') === '*' ? '*' : explode(',', env('TRUST_PROXIES', ''))
        );
        
        // Add SetLocale middleware to web group (runs after session middleware)
        $middleware->web(append: [
            \App\Http\Middleware\SetLocale::class,
        ]);
        
        $middleware->alias([
            'role.admin' => \App\Http\Middleware\EnsureAdminRole::class,
            'role.voter' => \App\Http\Middleware\EnsureVoterRole::class,
            'verify.email.if.required' => \App\Http\Middleware\VerifyEmailIfRequired::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
