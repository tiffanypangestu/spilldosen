@extends('layouts.guest')

@section('guest_content')
<div x-data="{ 
    password: '',
    password_confirmation: '',
    passwordError: '',
    confirmError: '',
    submitted: false,
    
    validatePassword() {
        if (!this.password) {
            this.passwordError = 'Password wajib diisi.';
        } else if (this.password.length < 8) {
            this.passwordError = 'Password minimal terdiri dari 8 karakter.';
        } else {
            this.passwordError = '';
        }
        if (this.password_confirmation) {
            this.validateConfirm();
        }
    },

    validateConfirm() {
        if (this.password !== this.password_confirmation) {
            this.confirmError = 'Konfirmasi password tidak cocok.';
        } else {
            this.confirmError = '';
        }
    },
    
    submitForm(e) {
        this.validatePassword();
        this.validateConfirm();
        if (this.passwordError || this.confirmError) {
            e.preventDefault();
            return false;
        }
        this.submitted = true;
    }
}">
    <!-- Header Area -->
    <div class="text-center mb-6">
        <h1 class="text-xl font-bold text-slate-900 tracking-tight">Atur Ulang Password</h1>
        <p class="text-xs text-slate-500 mt-2 leading-relaxed">
            Silakan masukkan password baru untuk mengamankan kembali akun Anda.
        </p>
    </div>

    <!-- Error Banner -->
    @if($errors->any())
        <div class="mb-4 p-3 bg-rose-50 border border-rose-100 text-rose-600 rounded-xl text-xs font-semibold">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="/reset-password" @submit="submitForm($event)" class="space-y-4">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $token }}">

        <!-- Email -->
        <div>
            <label for="email" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Alamat Email</label>
            <input 
                type="email" 
                name="email" 
                id="email" 
                value="{{ old('email', $email) }}" 
                required 
                readonly
                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-100 text-slate-500 focus:outline-none text-sm transition-all cursor-not-allowed"
            >
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Password Baru</label>
            <input 
                type="password" 
                name="password" 
                id="password" 
                x-model="password"
                @blur="validatePassword()"
                @input="passwordError = ''"
                required 
                autofocus
                placeholder="••••••••"
                :class="passwordError ? 'border-rose-350 bg-rose-50/10 focus:ring-rose-500' : 'border-slate-200 bg-slate-50 focus:ring-primary-500'"
                class="w-full px-4 py-2.5 rounded-xl border focus:outline-none focus:ring-2 focus:border-transparent text-sm transition-all duration-200"
            >
            <p x-show="passwordError" class="text-[10px] text-rose-500 font-semibold mt-1" x-text="passwordError" style="display: none;"></p>
        </div>

        <!-- Konfirmasi Password -->
        <div>
            <label for="password_confirmation" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Konfirmasi Password Baru</label>
            <input 
                type="password" 
                name="password_confirmation" 
                id="password_confirmation" 
                x-model="password_confirmation"
                @blur="validateConfirm()"
                @input="confirmError = ''"
                required 
                placeholder="••••••••"
                :class="confirmError ? 'border-rose-350 bg-rose-50/10 focus:ring-rose-500' : 'border-slate-200 bg-slate-50 focus:ring-primary-500'"
                class="w-full px-4 py-2.5 rounded-xl border focus:outline-none focus:ring-2 focus:border-transparent text-sm transition-all duration-200"
            >
            <p x-show="confirmError" class="text-[10px] text-rose-500 font-semibold mt-1" x-text="confirmError" style="display: none;"></p>
        </div>

        <!-- Submit Button -->
        <button 
            type="submit" 
            :disabled="submitted"
            class="w-full py-2.5 px-4 border border-transparent rounded-xl text-sm font-semibold text-white bg-primary-600 hover:bg-primary-700 disabled:opacity-50 disabled:cursor-not-allowed focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition-colors flex items-center justify-center space-x-2 mt-2"
        >
            <svg x-show="submitted" class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" style="display: none;">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span x-text="submitted ? 'Memproses...' : 'Perbarui Password'">Perbarui Password</span>
        </button>
    </form>
</div>
@endsection
