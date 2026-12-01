<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = [
            'email' => (string) $request->input('email'),
            'password' => (string) $request->input('password'),
        ];

        // Only the `organizers` guard is used => attendee data never works here.
        if ($credentials['email'] !== '' && $credentials['password'] !== ''
            && Auth::guard('organizers')->attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->route('events.index');
        }

        return redirect()->route('login')
            ->withInput($request->only('email'))
            ->withErrors(['login' => 'Email or password not correct']);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('organizers')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
