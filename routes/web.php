<?php

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Root landing / dashboard redirect
Route::get('/', function () {
    if (Auth::check()) {
        $role = Auth::user()->role;
        if ($role === 'Admin') {
            return redirect('/admin/dashboard');
        } elseif ($role === 'Moderator') {
            return redirect('/moderator/dashboard');
        }

        return redirect('/mahasiswa/dashboard');
    }

    return app(LandingController::class)->index();
})->name('landing');

// Public Navbar Pages
Route::get('/fitur', [LandingController::class, 'fitur'])->name('public.fitur');
Route::get('/dosen-terpopuler', [LandingController::class, 'dosenTerpopuler'])->name('public.dosen-terpopuler');
Route::get('/mata-kuliah', [LandingController::class, 'mataKuliah'])->name('public.mata-kuliah');
Route::get('/testimoni', [LandingController::class, 'testimoni'])->name('public.testimoni');
Route::get('/faq', [LandingController::class, 'faq'])->name('public.faq');

use App\Http\Controllers\KebijakanController;
use App\Http\Controllers\PublicLecturerController;

Route::get('/dosen/{dosen:slug}', [PublicLecturerController::class, 'show'])->name('public.dosen.show');
Route::get('/dosen', [PublicLecturerController::class, 'index'])->name('public.dosen.index');

// ==========================================
// KEBIJAKAN / LEGAL PAGES
// ==========================================
Route::prefix('kebijakan')->name('kebijakan.')->group(function () {
    Route::get('/privasi', [KebijakanController::class, 'privasi'])->name('privasi');
    Route::get('/syarat-ketentuan', [KebijakanController::class, 'syarat'])->name('syarat');
    Route::get('/panduan-komunitas', [KebijakanController::class, 'komunitas'])->name('komunitas');
    Route::get('/lapor-penyalahgunaan', [KebijakanController::class, 'lapor'])->name('lapor');
});

// ==========================================
// GUEST / AUTHENTICATION ROUTES
// ==========================================
Route::middleware('guest')->group(function () {
    // Login
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    // Register
    Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);

    // Forgot Password
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

    // Reset Password
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');
});

// ==========================================
// AUTHENTICATED & ACTIVE USER ROUTES
// ==========================================
Route::middleware(['auth', 'active_user'])->group(function () {
    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Email Verification Notice & Actions
    Route::get('/email/verify', [VerificationController::class, 'showNotice'])->name('verification.notice');

    Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('/email/verification-notification', [VerificationController::class, 'resend'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    // Profile Settings (Can be updated without email verification)
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Notifications
    Route::get('/notifikasi', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifikasi/{notification}', [NotificationController::class, 'show'])->name('notifications.show');
    Route::post('/notifikasi/mark-all-read', [NotificationController::class, 'markAllRead'])->name('notifications.markAllRead');

    // ==========================================
    // ROLE SPECIFIC DASHBOARDS (Wildcard fallbacks for menus)
    // ==========================================

    // UI Kit Demo
    Route::get('/ui-kit', function () {
        return view('ui-kit');
    });

    // Admin Routes
    Route::middleware('role:Admin')->prefix('admin')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('admin.dashboard');
        // Wildcard for sidebar items demonstration
        Route::get('/{any}', [App\Http\Controllers\DashboardController::class, 'index'])->where('any', '.*');
    });

    // Mahasiswa Routes
    Route::middleware('role:Mahasiswa')->prefix('mahasiswa')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('mahasiswa.dashboard');

        // Cari Dosen untuk mahasiswa
        Route::get('/dosen', [PublicLecturerController::class, 'mahasiswaIndex'])->name('mahasiswa.dosen.index');

        // Mata Kuliah untuk mahasiswa
        Route::get('/mata-kuliah', [LandingController::class, 'mahasiswaMataKuliah'])->name('mahasiswa.mata-kuliah');

        // Review Saya untuk mahasiswa
        Route::get('/review', [LandingController::class, 'mahasiswaReview'])->name('mahasiswa.review.index');
        Route::get('/review/create', [LandingController::class, 'mahasiswaReviewCreate'])->name('mahasiswa.review.create');
        Route::post('/review', [LandingController::class, 'mahasiswaReviewStore'])->name('mahasiswa.review.store');

        // Forum Mahasiswa
        Route::get('/diskusi', [LandingController::class, 'mahasiswaDiskusi'])->name('mahasiswa.diskusi.index');

        // Bookmark Mahasiswa
        Route::get('/bookmark', [LandingController::class, 'mahasiswaBookmark'])->name('mahasiswa.bookmark.index');

        // Semester Planner Mahasiswa
        Route::get('/semester-plan', [LandingController::class, 'mahasiswaSemesterPlan'])->name('mahasiswa.semester-plan.index');
        Route::post('/semester-plan', [LandingController::class, 'mahasiswaSemesterPlanStore'])->name('mahasiswa.semester-plan.store');

        // Wildcard for sidebar items demonstration
        Route::get('/{any}', [App\Http\Controllers\DashboardController::class, 'index'])->where('any', '.*');
    });

    // Moderator Routes
    Route::middleware('role:Moderator')->prefix('moderator')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('moderator.dashboard');
        // Wildcard for sidebar items demonstration
        Route::get('/{any}', [App\Http\Controllers\DashboardController::class, 'index'])->where('any', '.*');
    });
});
