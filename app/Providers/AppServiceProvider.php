<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Detect ngrok URL and set APP_URL dynamically
        $this->detectNgrokUrl();
    }

    /**
     * Detect ngrok URL from request headers and set APP_URL
     */
    private function detectNgrokUrl(): void
    {
        if (!app()->runningInConsole()) {
            $request = request();
            
            // Check for ngrok URL in headers
            $ngrokUrl = $request->header('X-Original-URL');
            
            if (!$ngrokUrl) {
                // Fallback: check if current host is ngrok
                $host = $request->getHost();
                if (strpos($host, '.ngrok.io') !== false || strpos($host, '.ngrok-free.app') !== false) {
                    $scheme = $request->getScheme();
                    $ngrokUrl = $scheme . '://' . $host;
                }
            }
            
            // If we detected ngrok, force HTTPS in asset URLs
            if ($ngrokUrl) {
                URL::forceScheme('https');
            }
        }
    }
}
