@extends('layouts.guest')

@section('guest_content')
<div x-data="{ 
    email: '{{ old('email') }}', 
    password: '',
    emailError: '',
    passwordError: '',
    submitted: false,
    
    validateEmail() {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!this.email) {
            this.emailError = 'Alamat email wajib diisi.';
        } else if (!re.test(this.email)) {
            this.emailError = 'Format alamat email tidak valid.';
        } else {
            this.emailError = '';
        }
    },
    
    validatePassword() {
        if (!this.password) {
            this.passwordError = 'Password wajib diisi.';
        } else if (this.password.length < 8) {
            this.passwordError = 'Password minimal terdiri dari 8 karakter.';
        } else {
            this.passwordError = '';
        }
    },
    
    submitForm(e) {
        this.validateEmail();
        this.validatePassword();
        if (this.emailError || this.passwordError) {
            e.preventDefault();
            return false;
        }
        this.submitted = true;
    }
}">
    <!-- Header Area -->
    <div class="text-center mb-6">
        <h1 class="text-xl font-bold text-slate-900 tracking-tight">Masuk ke SpillDosen AI</h1>
        <p class="text-xs text-slate-500 mt-2 leading-relaxed">
            Masuk untuk melihat review dosen, berdiskusi dengan mahasiswa, dan merencanakan perkuliahan Anda.
        </p>
    </div>

    <!-- Social Login: Google -->
    <button 
        type="button" 
        class="w-full inline-flex items-center justify-center py-2.5 px-4 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-700 shadow-xs transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500"
    >
        <!-- Google Icon -->
        <svg class="h-4 w-4 mr-2" viewBox="0 0 24 24" width="24" height="24" xmlns="http://www.w3.org/2000/svg">
            <g transform="matrix(1, 0, 0, 1, 0, 0)">
                <path d="M21.35,11.1H12v2.7h5.38C16.88,16.6,14.77,18,12,18a6,6,0,1,1,6-6,5.77,5.77,0,0,1-.57,2.5l2,1.56A8.7,8.7,0,0,0,21.35,11.1Z" fill="#4285F4" />
                <path d="M12,18A6,6,0,0,1,6.54,8.1L4.54,6.54A8.93,8.93,0,0,0,12,20.7a8.76,8.76,0,0,0,6.07-2.16l-2-1.56A5.94,5.94,0,0,1,12,18Z" fill="#34A853" />
                <path d="M6.54,8.1A6,6,0,0,1,12,6a5.94,5.94,0,0,1,4.11,1.58l2-1.56A8.76,8.76,0,0,0,12,3.3,8.93,8.93,0,0,0,4.54,17.46Z" fill="#EA4335" />
                <path d="M21.35,11.1A8.7,8.7,0,0,0,12,3.3,8.93,8.93,0,0,0,4.54,17.46L6.54,15.9A6,6,0,0,1,12,18a6,6,0,0,1-5.46-9.9l-2-1.56A8.93,8.93,0,0,0,12,20.7a8.76,8.76,0,0,0,6.07-2.16l-2-1.56A5.94,5.94,0,0,1,21.35,11.1Z" fill="#FBBC05" />
            </g>
        </svg>
        Masuk dengan Google
    </button>

    <!-- Separator -->
    <div class="relative flex py-4 items-center">
        <div class="flex-grow border-t border-slate-150"></div>
        <span class="flex-shrink mx-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Atau</span>
        <div class="flex-grow border-t border-slate-150"></div>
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

    <form method="POST" action="/login" @submit="submitForm($event)" class="space-y-4">
        @csrf

        <!-- Email -->
        <div>
            <label for="email" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Alamat Email</label>
            <input 
                type="email" 
                name="email" 
                id="email" 
                x-model="email"
                @blur="validateEmail()"
                @input="emailError = ''"
                required 
                autofocus
                placeholder="nama@mahasiswa.univ.ac.id"
                :class="emailError ? 'border-rose-350 bg-rose-50/10 focus:ring-rose-500' : 'border-slate-200 bg-slate-50 focus:ring-primary-500'"
                class="w-full px-4 py-2.5 rounded-xl border focus:outline-none focus:ring-2 focus:border-transparent text-sm transition-all duration-200"
            >
            <p x-show="emailError" class="text-[10px] text-rose-500 font-semibold mt-1" x-text="emailError" style="display: none;"></p>
        </div>

        <!-- Password -->
        <div>
            <div class="flex justify-between items-center mb-1.5">
                <label for="password" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider">Password</label>
                <a href="/forgot-password" class="text-xs font-medium text-primary-600 hover:text-primary-750 transition-colors">Lupa Password?</a>
            </div>
            <input 
                type="password" 
                name="password" 
                id="password" 
                x-model="password"
                @blur="validatePassword()"
                @input="passwordError = ''"
                required 
                placeholder="••••••••"
                :class="passwordError ? 'border-rose-355 bg-rose-50/10 focus:ring-rose-500' : 'border-slate-200 bg-slate-50 focus:ring-primary-500'"
                class="w-full px-4 py-2.5 rounded-xl border focus:outline-none focus:ring-2 focus:border-transparent text-sm transition-all duration-200"
            >
            <p x-show="passwordError" class="text-[10px] text-rose-500 font-semibold mt-1" x-text="passwordError" style="display: none;"></p>
        </div>

        <!-- Remember Me -->
        <div class="flex items-center">
            <input 
                type="checkbox" 
                name="remember" 
                id="remember" 
                class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-slate-300 rounded"
            >
            <label for="remember" class="ml-2 block text-xs font-semibold text-slate-600 select-none">Ingat saya di perangkat ini</label>
        </div>

        <!-- Submit Button -->
        <button 
            type="submit" 
            :disabled="submitted"
            class="w-full py-2.5 px-4 border border-transparent rounded-xl text-sm font-semibold text-white bg-primary-600 hover:bg-primary-700 disabled:opacity-50 disabled:cursor-not-allowed focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition-colors flex items-center justify-center space-x-2"
        >
            <svg x-show="submitted" class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" style="display: none;">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span x-text="submitted ? 'Memproses...' : 'Masuk'">Masuk</span>
        </button>
    </form>

    <div class="mt-6 pt-5 border-t border-slate-100 text-center">
        <p class="text-xs text-slate-500">
            Belum punya akun? 
            <a href="/register" class="font-semibold text-primary-600 hover:text-primary-700 transition-colors ml-1">Daftar Sekarang</a>
        </p>
    </div>
</div>
@endsection
