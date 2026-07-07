<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    /**
     * Show the register form.
     */
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    /**
     * Handle registration request.
     */
    public function register(RegisterRequest $request)
    {
        $user = User::create([
            'nama' => $request->nama,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'Mahasiswa',
            'status' => 'active',
        ]);

        // Auto create profile
        $user->profile()->create();

        // Auto login
        Auth::login($user);

        // Regenerate session
        $request->session()->regenerate();

        // Redirect to dashboard based on role
        $role = $user->role;
        if ($role === 'Admin') {
            return redirect('/admin/dashboard')->with('success', 'Registrasi berhasil! Selamat datang.');
        } elseif ($role === 'Moderator') {
            return redirect('/moderator/dashboard')->with('success', 'Registrasi berhasil! Selamat datang.');
        }
        return redirect('/mahasiswa/dashboard')->with('success', 'Registrasi berhasil! Selamat datang di SpillDosen AI.');
    }
}
