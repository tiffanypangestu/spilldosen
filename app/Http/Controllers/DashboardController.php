<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Fakultas;
use App\Models\Jurusan;
use App\Models\MataKuliah;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the main dashboard with Java island university data.
     */
    public function index()
    {
        // ── Global Stats ──────────────────────────────────────────────
        $totalUniversitas = Fakultas::active()
            ->jawa()
            ->whereNotNull('universitas')
            ->distinct('universitas')
            ->count('universitas');

        $totalFakultas = Fakultas::active()->jawa()->count();
        $totalJurusan  = Jurusan::active()->whereHas('fakultas', fn($q) => $q->active()->jawa())->count();
        $totalDosen    = Dosen::where('status', 'active')->count();
        $totalMataKuliah = MataKuliah::where('status', 'active')->count();
        $totalReview   = Review::count();
        $totalMahasiswa = User::where('role', 'Mahasiswa')->count();

        // ── Universitas di Pulau Jawa ─────────────────────────────────
        $universitasJawa = Fakultas::active()
            ->jawa()
            ->whereNotNull('universitas')
            ->select('universitas', 'kota', 'pulau')
            ->selectRaw('COUNT(*) as fakultas_count')
            ->groupBy('universitas', 'kota', 'pulau')
            ->orderBy('universitas')
            ->get();

        // ── Sebaran per Kota ──────────────────────────────────────────
        $sebaranKota = Fakultas::active()
            ->jawa()
            ->whereNotNull('kota')
            ->select('kota')
            ->selectRaw('COUNT(DISTINCT universitas) as univ_count')
            ->selectRaw('COUNT(*) as fak_count')
            ->groupBy('kota')
            ->orderByDesc('univ_count')
            ->get();

        // ── Dosen Terpopuler (by reviews) ─────────────────────────────
        $dosenTerpopuler = Dosen::withCount('reviews')
            ->withAvg('reviews', 'kualitas_mengajar')
            ->orderByDesc('reviews_count')
            ->take(6)
            ->get();

        // ── Mata Kuliah Terpopuler (by reviews) ───────────────────────
        $mataKuliahTerpopuler = MataKuliah::with('jurusan.fakultas')
            ->withCount('reviews')
            ->withAvg('reviews', 'kualitas_mengajar')
            ->orderByDesc('reviews_count')
            ->take(8)
            ->get();

        // ── Review Terbaru ────────────────────────────────────────────
        $reviewTerbaru = Review::with(['user', 'dosen', 'mataKuliah'])
            ->latest()
            ->take(5)
            ->get();

        // ── Rata-rata Rating per Universitas ──────────────────────────
        $ratingPerUniversitas = DB::table('review')
            ->join('dosen', 'review.dosen_id', '=', 'dosen.id')
            ->join('fakultas', 'dosen.fakultas_id', '=', 'fakultas.id')
            ->whereNotNull('fakultas.universitas')
            ->where('fakultas.pulau', 'Jawa')
            ->select('fakultas.universitas', 'fakultas.kota')
            ->selectRaw('ROUND(AVG(review.kualitas_mengajar), 2) as avg_kualitas')
            ->selectRaw('ROUND(AVG(review.keramahan), 2) as avg_keramahan')
            ->selectRaw('COUNT(review.id) as total_review')
            ->groupBy('fakultas.universitas', 'fakultas.kota')
            ->orderByDesc('total_review')
            ->take(10)
            ->get();

        // ── Statistik Review Per Bulan (6 bulan terakhir) ────────────
        $reviewPerBulan = Review::select(
                DB::raw("TO_CHAR(created_at, 'Mon') as bulan"),
                DB::raw('COUNT(*) as total')
            )
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy(DB::raw("TO_CHAR(created_at, 'Mon')"), DB::raw("DATE_TRUNC('month', created_at)"))
            ->orderBy(DB::raw("DATE_TRUNC('month', created_at)"))
            ->get();

        // ── Jurusan Terbanyak Dosen ───────────────────────────────────
        $jurusanTerbanyakDosen = Jurusan::withCount('dosens')
            ->with('fakultas')
            ->orderByDesc('dosens_count')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalUniversitas',
            'totalFakultas',
            'totalJurusan',
            'totalDosen',
            'totalMataKuliah',
            'totalReview',
            'totalMahasiswa',
            'universitasJawa',
            'sebaranKota',
            'dosenTerpopuler',
            'mataKuliahTerpopuler',
            'reviewTerbaru',
            'ratingPerUniversitas',
            'reviewPerBulan',
            'jurusanTerbanyakDosen'
        ));
    }
}
