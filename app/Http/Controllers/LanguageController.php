<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class LanguageController extends Controller
{
    /**
     * List of allowed locales
     */
    private const ALLOWED_LOCALES = ['en', 'hi', 'bn'];
    private const DEFAULT_LOCALE = 'en';

    /**
     * Switch the application language/locale and persist in session
     * 
     * @param string $locale The language code to switch to (en, hi, bn)
     * @return \Illuminate\Http\RedirectResponse
     */
    public function switchLang($locale)
    {
        // Validate the requested locale
        if (!in_array($locale, self::ALLOWED_LOCALES)) {
            Log::warning('Invalid locale requested: ' . $locale, [
                'user_id' => auth()->id() ?? 'guest',
                'ip' => request()->ip(),
                'timestamp' => Carbon::now(),
            ]);
            
            // Redirect back without changing locale
            return redirect()->back();
        }

        // Store the selected language in the session
        session()->put('locale', $locale);
        session()->save(); // Force session save
        
        // Set the application locale for this request
        app()->setLocale($locale);
        
        // Log the language switch for debugging
        Log::info('Language switched successfully', [
            'locale' => $locale,
            'user_id' => auth()->id() ?? 'guest',
            'session_id' => session()->getId(),
            'ip' => request()->ip(),
            'timestamp' => Carbon::now(),
        ]);
        
        // Redirect back to the previous page
        // The SetLocale middleware will pick up the session locale on next request
        return redirect()->back();
    }
}

