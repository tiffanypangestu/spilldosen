<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle authentication attempt.
     */
    public function login(LoginRequest $request)
    {
        $request->ensureIsNotRateLimited();

        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            // Clear rate limiting on success
            RateLimiter::clear($request->throttleKey());

            // Regenerate session
            $request->session()->regenerate();

            // Redirect based on role or fallback
            $user = Auth::user();
            if ($user->role === 'Admin') {
                return redirect()->intended('/admin/dashboard')->with('success', 'Selamat datang kembali, Admin!');
            } elseif ($user->role === 'Moderator') {
                return redirect()->intended('/moderator/dashboard')->with('success', 'Selamat datang kembali, Moderator!');
            }
            
            return redirect()->intended('/mahasiswa/dashboard')->with('success', 'Selamat datang kembali!');
        }

        // Increment rate limiter on failure
        RateLimiter::hit($request->throttleKey(), 60); // lock for 60 seconds after limit reached

        throw ValidationException::withMessages([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ]);
    }

    /**
     * Handle logging out.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Anda telah berhasil keluar.');
    }
}
