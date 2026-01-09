<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Cache\RateLimiter;

class AuthController extends Controller
{
    protected $maxAttempts = 5;
    protected $decayMinutes = 1;

    /**
     * Show login form
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirect();
        }
        return view('auth.login');
    }

    /**
     * Show register form
     */
    public function showRegister()
    {
        if (Auth::check()) {
            return $this->redirect();
        }
        return view('auth.register');
    }

    /**
     * Handle login with rate limiting (max 5 attempts per minute)
     */
    public function login(Request $request)
    {
        $rateLimiterKey = 'login_attempts:' . $request->ip();
        $limiter = app(RateLimiter::class);

        // Check if too many login attempts
        if ($limiter->tooManyAttempts($rateLimiterKey, $this->maxAttempts)) {
            $seconds = $limiter->availableIn($rateLimiterKey);
            return back()->withErrors([
                'email' => "Terlalu banyak percobaan login. Coba lagi dalam {$seconds} detik.",
            ])->onlyInput('email');
        }

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $limiter->clear($rateLimiterKey);
            $request->session()->regenerate();
            return $this->redirect();
        }

        // Increment failed login attempt
        $limiter->hit($rateLimiterKey, $this->decayMinutes * 60);

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    /**
     * Handle register
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'customer', // Default role untuk user baru
        ]);

        Auth::login($user);

        return redirect('/')->with('success', 'Pendaftaran berhasil! Selamat datang.');
    }

    /**
     * Handle logout
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Anda telah logout.');
    }

    /**
     * Redirect user based on role
     */
    private function redirect()
    {
        if (Auth::user()->role === 'admin') {
            return redirect('/admin')->with('success', 'Selamat datang, Admin!');
        }

        return redirect('/')->with('success', 'Selamat datang!');
    }
}
