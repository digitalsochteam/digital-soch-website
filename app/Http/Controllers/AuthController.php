<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Models\User;

class AuthController extends Controller
{
    public function login()
    {
        return view('backend.auth.login');
    }

    public function logout()
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Logged out successfully.');
    }



    public function postlogin(Request $request)
    {
        $request->validate([
            'email' => 'required|string|max:255',
            'password' => 'required|string',
        ]);

        // The form field is called "email", but users sign in with their loginId
        $user = User::where('loginId', $request->input('email'))->first();

        // Same message whether the account is missing or the password is wrong,
        // so the page doesn't reveal which accounts exist. Never log passwords.
        if (!$user || !Hash::check($request->input('password'), $user->password)) {
            Log::info('Failed admin login', ['login' => $request->input('email'), 'ip_address' => $request->ip()]);

            return back()->with('error', 'Invalid login ID or password.')->withInput($request->only('email', 'remember'));
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('backend.dashboard'))->with('success', 'Login successful!');
    }
}