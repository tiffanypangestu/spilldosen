<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Fakultas;
use App\Models\Jurusan;
use Illuminate\Http\Request;

class PublicLecturerController extends Controller
{
    /**
     * Display the public directory of lecturers.
     */
    public function index(Request $request)
    {
        $data = $this->buildIndexData($request);

        return view('dosen.index', $data);
    }

    /**
     * Display the mahasiswa directory of lecturers.
     */
    public function mahasiswaIndex(Request $request)
    {
        $data = $this->buildIndexData($request);

        return view('mahasiswa.dosen.index', $data);
    }

    /**
     * Display a single lecturer profile page.
     */
    public function show(Dosen $dosen)
    {
        $dosen->load(['fakultas', 'jurusan', 'mataKuliahs']);
        $dosen->loadCount('reviews');
        $dosen->loadAvg('reviews', 'kualitas_mengajar');

        $reviews = $dosen->reviews()
            ->with(['user', 'mataKuliah'])
            ->latest()
            ->get();

        return view('dosen.show', compact('dosen', 'reviews'));
    }

    /**
     * Build the lecturer query data shared by public and mahasiswa directories.
     */
    private function buildIndexData(Request $request)
    {
        $query = Dosen::with(['fakultas', 'jurusan', 'mataKuliahs'])
            ->withCount('reviews')
            ->withAvg('reviews', 'kualitas_mengajar');

        // Search Query
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($w) use ($q) {
                $w->where('nama', 'ilike', "%{$q}%")
                    ->orWhere('bidang_keahlian', 'ilike', "%{$q}%")
                    ->orWhere('gelar', 'ilike', "%{$q}%")
                    ->orWhereHas('fakultas', function ($f) use ($q) {
                        $f->where('nama', 'ilike', "%{$q}%");
                    })
                    ->orWhereHas('jurusan', function ($j) use ($q) {
                        $j->where('nama', 'ilike', "%{$q}%");
                    })
                    ->orWhereHas('mataKuliahs', function ($m) use ($q) {
                        $m->where('nama', 'ilike', "%{$q}%");
                    });
            });
        }

        // Filters
        if ($request->filled('universitas')) {
            $query->whereHas('fakultas', function ($f) use ($request) {
                $f->where('universitas', $request->universitas);
            });
        }

        if ($request->filled('fakultas_id')) {
            $query->where('fakultas_id', $request->fakultas_id);
        }

        if ($request->filled('jurusan_id')) {
            $query->where('jurusan_id', $request->jurusan_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            $query->where('status', 'active');
        }

        if ($request->filled('rating')) {
            $rating = floatval($request->rating);
            $query->whereRaw('(SELECT AVG(kualitas_mengajar) FROM review WHERE review.dosen_id = dosen.id) >= ?', [$rating]);
        }

        if ($request->filled('reviews_count')) {
            $reviewsCount = intval($request->reviews_count);
            $query->has('reviews', '>=', $reviewsCount);
        }

        // Sorting
        $sort = $request->get('sort', 'rating_desc');
        switch ($sort) {
            case 'reviews_desc':
                $query->orderByDesc('reviews_count');
                break;
            case 'name_asc':
                $query->orderBy('nama', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('nama', 'desc');
                break;
            case 'latest':
                $query->orderByDesc('created_at');
                break;
            case 'rating_desc':
            default:
                $query->orderByRaw('reviews_avg_kualitas_mengajar DESC NULLS LAST');
                break;
        }

        // Paginate results
        $lecturers = $query->paginate(12)->withQueryString();

        // Metadata for filters
        $facultiesQuery = Fakultas::active()->jawa()->orderBy('nama');
        if ($request->filled('universitas')) {
            $facultiesQuery->where('universitas', $request->universitas);
        }
        $faculties = $facultiesQuery->get();

        // Filter departments by selected faculty if applicable
        $departmentsQuery = Jurusan::active()->orderBy('nama');
        if ($request->filled('fakultas_id')) {
            $departmentsQuery->where('fakultas_id', $request->fakultas_id);
        } elseif ($request->filled('universitas')) {
            $departmentsQuery->whereHas('fakultas', function ($f) use ($request) {
                $f->where('universitas', $request->universitas);
            });
        }
        $departments = $departmentsQuery->get();

        // Get list of Java universities for the filter dropdown
        $universities = Fakultas::active()->jawa()
            ->whereNotNull('universitas')
            ->select('universitas')
            ->distinct()
            ->orderBy('universitas')
            ->pluck('universitas');

        return compact('lecturers', 'faculties', 'departments', 'universities');
    }
}
