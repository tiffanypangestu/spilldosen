<?php

namespace App\Http\Controllers;

use App\Http\Requests\Profile\PasswordUpdateRequest;
use App\Http\Requests\Profile\ProfileUpdateRequest;
use App\Models\Fakultas;
use App\Models\Jurusan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ProfileController extends Controller
{
    /**
     * Show the profile edit form.
     */
    public function edit()
    {
        $user = Auth::user();
        $fakultas = Fakultas::active()->get();
        $jurusans = Jurusan::active()->get();

        return view('profile.edit', compact('user', 'fakultas', 'jurusans'));
    }

    /**
     * Update user and profile details.
     */
    public function update(ProfileUpdateRequest $request)
    {
        $user = Auth::user();
        
        // Update user fields
        $user->update([
            'nama' => $request->nama,
            'username' => $request->username,
            'email' => $request->email,
        ]);

        // Get user profile
        $profile = $user->profile ?: $user->profile()->create();

        // Handle photo upload
        if ($request->hasFile('foto')) {
            // Delete old photo if exists
            if ($profile->foto) {
                Storage::disk('public')->delete($profile->foto);
            }
            // Save new photo
            $path = $request->file('foto')->store('profiles', 'public');
            $profile->foto = $path;
            
            // Also sync user foto_profil
            $user->update(['foto_profil' => $path]);
        }

        // Update profile fields
        $profile->update([
            'bio' => $request->bio,
            'nomor_hp' => $request->nomor_hp,
            'npm' => $request->npm,
            'angkatan' => $request->angkatan,
            'fakultas_id' => $request->fakultas_id,
            'jurusan_id' => $request->jurusan_id,
        ]);

        return back()->with('success', 'Profil Anda telah berhasil diperbarui.');
    }

    /**
     * Update user password.
     */
    public function updatePassword(PasswordUpdateRequest $request)
    {
        $user = Auth::user();

        // Verify current password
        if (! Hash::check($request->current_password, $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'Password saat ini yang Anda masukkan salah.',
            ]);
        }

        // Update to new hashed password
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password Anda telah berhasil diubah.');
    }

    /**
     * Delete user account.
     */
    public function destroy(Request $request)
    {
        $request->validate([
            'delete_password' => ['required', 'string'],
        ]);

        $user = Auth::user();

        // Verify password
        if (! Hash::check($request->delete_password, $user->password)) {
            throw ValidationException::withMessages([
                'delete_password' => 'Password yang Anda masukkan salah.',
            ]);
        }

        // Delete photo from storage if exists
        if ($user->foto_profil) {
            Storage::disk('public')->delete($user->foto_profil);
        }

        // Log out user
        Auth::logout();

        // Delete user (cascade will delete profile, etc.)
        $user->delete();

        // Invalidate session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/register')->with('success', 'Akun Anda telah berhasil dihapus.');
    }
}
