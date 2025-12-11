<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // Validate input
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $credentials = $request->only('email', 'password');

        // Attempt to login
        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            // If attempt fails, send a generic invalid message (not revealing which is wrong)
            return back()->withErrors(['invalid' => 'Invalid email or password.'])->withInput($request->only('email'));
        }

        // Regenerate session to protect against fixation
        $request->session()->regenerate();

        return redirect()->intended('/dashboard');
    }
}
