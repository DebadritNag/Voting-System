<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // Validate base fields
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:voter,admin'],
            'enable_2fa' => ['required', 'in:0,1'],
        ];
        
        // Add security key validation for admin role
        if ($request->role === 'admin') {
            $rules['security_key'] = ['required', 'string'];
        }
        
        $validated = $request->validate($rules);
        
        // Verify admin security key
        if ($request->role === 'admin') {
            if ($request->security_key !== '0405') {
                return back()->withErrors([
                    'security_key' => 'Invalid admin security key. Please contact the system administrator.'
                ])->withInput();
            }
        }

        // Determine security option
        $securityOption = $request->enable_2fa === '1' ? '2fa' : 'normal';

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'security_option' => $securityOption,
            'email_verified_at' => $securityOption === 'normal' ? now() : null,
        ]);

        // Only send email verification for 2FA registrations
        if ($securityOption === '2fa') {
            event(new Registered($user));
            // User needs to verify email before accessing dashboard
            return redirect(route('verification.notice'))->with('status', 'verification-link-sent');
        }

        // Normal registration - auto login and redirect to dashboard
        Auth::login($user);
        return redirect(route('dashboard', absolute: false));
    }
}
