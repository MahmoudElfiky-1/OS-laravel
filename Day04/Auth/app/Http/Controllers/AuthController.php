<?php

namespace App\Http\Controllers;

use App\Http\Requests\Login;
use App\Http\Requests\Register;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showRegisterForm()
    {
        // Return the registration form view
        return view('components.user.register');
    }
    public function showLoginForm()
    {
        // Return the login form view
        return view('components.user.login');
    }

    public function register(Register $request)
    {
        $validated=$request->validated();
        // Create a new user with the validated data
        $user=User::create($validated);
        // Log the user in after successful registration
        Auth::login($user);

        // Redirect to the login page after successful registration
        return redirect()->route('login');
    }

    public function login(Login $request)
    {
        $validated=$request->validated();
        // Attempt to log the user in with the validated credentials
        if (Auth::attempt($validated)) {
            // If successful, redirect to the intended page or home
            return redirect()->route('home');
        }

        // If authentication fails, redirect back with an error message
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    public function logout(Request $request)
    {
        // Log the user out
        Auth::logout();

        // Invalidate the session and regenerate the CSRF token
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirect to the login page after logout
        return redirect()->route('showLogin');
    }
}
