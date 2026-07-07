@extends('layouts.guest')

@section('guest_content')
<div x-data="{ 
    email: '',
    emailError: '',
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
    
    submitForm(e) {
        this.validateEmail();
        if (this.emailError) {
            e.preventDefault();
            return false;
        }
        this.submitted = true;
    }
}">
    <!-- Header Area -->
    <div class="text-center mb-6">
        <h1 class="text-xl font-bold text-slate-900 tracking-tight">Lupa Password?</h1>
        <p class="text-xs text-slate-500 mt-2 leading-relaxed">
            Masukkan alamat email Anda. Kami akan mengirimkan link reset password untuk mengatur ulang password Anda.
        </p>
    </div>

    <!-- Success Status Alert -->
    @if (session('status'))
        <div class="mb-4 p-3 bg-emerald-50 border border-emerald-100 text-emerald-600 rounded-xl text-xs font-semibold">
            {{ session('status') }}
        </div>
    @endif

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

    <form method="POST" action="/forgot-password" @submit="submitForm($event)" class="space-y-5">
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
                class="w-full px-4 py-3 rounded-xl border focus:outline-none focus:ring-2 focus:border-transparent text-sm transition-all duration-200"
            >
            <p x-show="emailError" class="text-[10px] text-rose-500 font-semibold mt-1" x-text="emailError" style="display: none;"></p>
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
            <span x-text="submitted ? 'Mengirim...' : 'Kirim Link Reset Password'">Kirim Link Reset Password</span>
        </button>
    </form>

    <div class="mt-6 pt-5 border-t border-slate-100 text-center">
        <a href="/login" class="text-xs font-semibold text-primary-600 hover:text-primary-700 transition-colors">Kembali ke Halaman Login</a>
    </div>
</div>
@endsection
