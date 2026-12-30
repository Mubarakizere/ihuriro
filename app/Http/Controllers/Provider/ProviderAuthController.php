<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProviderAuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check() && Auth::user()->isProvider()) {
            return redirect()->route('provider.dashboard');
        }

        return view('provider.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $user = Auth::user();
            if (!$user->isProvider()) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'You do not have a service provider account.',
                ])->onlyInput('email');
            }

            if ($user->is_active === false) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Your account access has been revoked by an administrator.',
                ])->onlyInput('email');
            }

            if (!$user->provider->is_active) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Your provider account is currently inactive. Contact admin.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();
            return redirect()->intended(route('provider.dashboard'));
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('provider.login');
    }
}
