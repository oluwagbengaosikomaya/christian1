<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class AdminAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255',
            'password' => 'required|string',
        ]);

        // Rate limiting - 5 attempts per minute
        $key = 'admin-login:' . $request->ip();
        
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            
            throw ValidationException::withMessages([
                'username' => ["Too many login attempts. Please try again in {$seconds} seconds."],
            ]);
        }

        // Attempt authentication
        if (Auth::guard('admin')->attempt($request->only('username', 'password'))) {
            // Clear rate limiter on successful login
            RateLimiter::clear($key);
            
            $admin = Auth::guard('admin')->user();
            $admin->update(['last_logged_in' => now()]);
            
            // Regenerate session to prevent session fixation
            $request->session()->regenerate();
            
            return redirect()->route('admin.dashboard')->with('success', 'Login successful!');
        }

        // Increment rate limiter on failed attempt
        RateLimiter::hit($key, 60);

        return back()->withErrors(['username' => 'Invalid credentials'])->withInput($request->only('username'));
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        
        // Invalidate session
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('admin.login')->with('success', 'Logged out successfully');
    }
}
