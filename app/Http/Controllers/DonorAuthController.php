<?php

namespace App\Http\Controllers;

use App\Models\Donor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class DonorAuthController extends Controller
{
    public function showRegisterForm()
    {
        return view('donor.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:100|regex:/^[a-zA-Z\s]+$/',
            'last_name' => 'required|string|max:100|regex:/^[a-zA-Z\s]+$/',
            'email' => 'required|email|max:255|unique:donors,email',
            'password' => 'required|min:8|confirmed|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/',
            'phone_number' => 'required|string|max:20|regex:/^[0-9+\-\s()]+$/',
        ], [
            'password.regex' => 'Password must contain at least one uppercase letter, one lowercase letter, and one number.',
            'first_name.regex' => 'First name can only contain letters and spaces.',
            'last_name.regex' => 'Last name can only contain letters and spaces.',
            'phone_number.regex' => 'Phone number format is invalid.',
        ]);

        $donor = Donor::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => strtolower($request->email),
            'password' => Hash::make($request->password),
            'phone_number' => $request->phone_number,
        ]);

        Auth::guard('donor')->login($donor);
        
        // Regenerate session
        $request->session()->regenerate();

        return redirect()->route('donor.profile')->with('success', 'Registration successful!');
    }

    public function showLoginForm()
    {
        return view('donor.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255',
            'password' => 'required|string',
        ]);

        // Rate limiting - 5 attempts per minute
        $key = 'donor-login:' . $request->ip();
        
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            
            throw ValidationException::withMessages([
                'email' => ["Too many login attempts. Please try again in {$seconds} seconds."],
            ]);
        }

        $donor = Donor::where('email', strtolower($request->email))->first();

        if ($donor && $donor->status === 'Inactive') {
            return back()->withErrors(['email' => 'Account is flagged. Please contact admin.'])->withInput($request->only('email'));
        }

        if (Auth::guard('donor')->attempt(['email' => strtolower($request->email), 'password' => $request->password])) {
            // Clear rate limiter on successful login
            RateLimiter::clear($key);
            
            // Regenerate session to prevent session fixation
            $request->session()->regenerate();
            
            return redirect()->route('donor.profile')->with('success', 'Login successful!');
        }

        // Increment rate limiter on failed attempt
        RateLimiter::hit($key, 60);

        return back()->withErrors(['email' => 'Invalid credentials'])->withInput($request->only('email'));
    }

    public function logout(Request $request)
    {
        Auth::guard('donor')->logout();
        
        // Invalidate session
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('home')->with('success', 'Logged out successfully');
    }

    public function checkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255',
        ]);
        
        $exists = Donor::where('email', strtolower($request->email))->exists();
        return response()->json([
            'status' => $exists ? 'exists' : 'available'
        ]);
    }
}
