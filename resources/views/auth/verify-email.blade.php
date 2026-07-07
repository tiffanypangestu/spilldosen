@extends('layouts.guest')

@section('guest_content')
<div x-data="{ submitted: false }">
    <!-- Header Area -->
    <div class="text-center mb-6">
        <!-- SVG Glow Mail Illustration -->
        <div class="inline-flex p-4 bg-primary-50 rounded-full text-primary-500 mb-4 animate-bounce">
            <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
            </svg>
        </div>
        <h1 class="text-xl font-bold text-slate-900 tracking-tight">Verifikasi Email Anda</h1>
        <p class="text-xs text-slate-500 mt-2 leading-relaxed">
            Sebelum memulai, silakan klik tautan verifikasi yang baru saja kami kirimkan ke email Anda. Jika tidak menerima, silakan kirim ulang.
        </p>
    </div>

    <!-- Link Resent Status Alert -->
    @if (session('status'))
        <div class="mb-4 p-3 bg-emerald-50 border border-emerald-100 text-emerald-600 rounded-xl text-xs font-semibold text-center">
            Satu tautan verifikasi baru telah dikirimkan ke alamat email Anda.
        </div>
    @endif

    <div class="space-y-4">
        <!-- Resend Button -->
        <form method="POST" action="/email/verification-notification" @submit="submitted = true" class="w-full">
            @csrf
            <button 
                type="submit" 
                :disabled="submitted"
                class="w-full py-2.5 px-4 border border-transparent rounded-xl text-sm font-semibold text-white bg-primary-600 hover:bg-primary-700 disabled:opacity-50 disabled:cursor-not-allowed focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition-colors flex items-center justify-center space-x-2"
            >
                <svg x-show="submitted" class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" style="display: none;">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span x-text="submitted ? 'Mengirim Ulang...' : 'Kirim Ulang Email Verifikasi'">Kirim Ulang Email Verifikasi</span>
            </button>
        </form>

        <!-- Logout Option -->
        <form method="POST" action="/logout" class="w-full">
            @csrf
            <button 
                type="submit" 
                class="w-full py-2.5 px-4 border border-slate-200 bg-white hover:bg-slate-50 rounded-xl text-xs font-semibold text-slate-700 transition-colors"
            >
                Keluar
            </button>
        </form>
    </div>
</div>
@endsection
