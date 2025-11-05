<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * List of allowed locales
     */
    private const ALLOWED_LOCALES = ['en', 'hi', 'bn'];
    private const DEFAULT_LOCALE = 'en';

    /**
     * Handle an incoming request by setting the application locale.
     *
     * Priority:
     * 1. Check session for stored locale preference
     * 2. Check config for configured default
     * 3. Use hardcoded fallback
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = self::DEFAULT_LOCALE;
        $localeSource = 'default';
        
        // Priority 1: Check if locale is stored in session
        // This is set by LanguageController::switchLang()
        if (session()->has('locale')) {
            $sessionLocale = session('locale');
            
            // Validate the session locale
            if (in_array($sessionLocale, self::ALLOWED_LOCALES)) {
                $locale = $sessionLocale;
                $localeSource = 'session';
            } else {
                // Invalid session locale, reset it
                session(['locale' => self::DEFAULT_LOCALE]);
                Log::warning('Invalid locale in session: ' . $sessionLocale);
            }
        } else {
            // Initialize session with default locale
            session(['locale' => self::DEFAULT_LOCALE]);
            $localeSource = 'initialized';
        }
        
        // Set the application locale for Laravel's translation system
        app()->setLocale($locale);
        
        // Log for debugging
        Log::debug('Locale set to: ' . $locale . ' (source: ' . $localeSource . ')');
        
        // Get the response
        $response = $next($request);
        
        // Add locale to response headers for client-side detection if needed
        // Use headers->set() to support all response types including StreamedResponse
        if (method_exists($response, 'headers')) {
            $response->headers->set('X-Locale', $locale);
        }
        
        return $response;
    }
}
