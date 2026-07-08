<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Diskusi;
use App\Models\Fakultas;
use App\Models\Jurusan;
use App\Models\MataKuliah;
use App\Models\Review;
use App\Models\SemesterPlan;
use App\Models\SemesterPlanDetail;
use App\Models\User;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    /**
     * Display the landing page.
     */
    public function index()
    {
        $mahasiswaCount = User::where('role', 'Mahasiswa')->count();
        $dosenCount = Dosen::count();
        $reviewCount = Review::count();
        $courseCount = MataKuliah::count();

        // Popular lecturers (ordered by reviews count)
        $popularLecturers = Dosen::withCount('reviews')
            ->withAvg('reviews', 'kualitas_mengajar')
            ->orderByDesc('reviews_count')
            ->take(6)
            ->get();

        // Popular courses (ordered by reviews count)
        $popularCourses = MataKuliah::withCount('reviews')
            ->orderByDesc('reviews_count')
            ->take(4)
            ->get();

        // Latest reviews
        $latestReviews = Review::with(['user', 'dosen', 'mataKuliah'])
            ->latest()
            ->take(3)
            ->get();

        // Universities on Java island (grouped by university name)
        $universitasJawa = Fakultas::active()
            ->jawa()
            ->whereNotNull('universitas')
            ->select('universitas', 'kota', 'pulau')
            ->selectRaw('COUNT(*) as fakultas_count')
            ->groupBy('universitas', 'kota', 'pulau')
            ->orderBy('universitas')
            ->get();

        return view('landing', compact(
            'mahasiswaCount',
            'dosenCount',
            'reviewCount',
            'courseCount',
            'popularLecturers',
            'popularCourses',
            'latestReviews',
            'universitasJawa'
        ));
    }

    public function fitur()
    {
        return view('fitur');
    }

    public function dosenTerpopuler()
    {
        $popularLecturers = Dosen::withCount('reviews')
            ->withAvg('reviews', 'kualitas_mengajar')
            ->orderByDesc('reviews_count')
            ->take(12)
            ->get();

        return view('dosen-terpopuler', compact('popularLecturers'));
    }

    public function mataKuliah()
    {
        $popularCourses = MataKuliah::withCount('reviews')
            ->orderByDesc('reviews_count')
            ->take(16)
            ->get();

        return view('mata-kuliah', compact('popularCourses'));
    }

    public function mahasiswaMataKuliah(Request $request)
    {
        $query = MataKuliah::with('jurusan.fakultas')
            ->withCount('reviews');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('nama', 'ilike', "%{$q}%")
                    ->orWhere('kode', 'ilike', "%{$q}%")
                    ->orWhere('deskripsi', 'ilike', "%{$q}%")
                    ->orWhereHas('jurusan', function ($j) use ($q) {
                        $j->where('nama', 'ilike', "%{$q}%");
                    });
            });
        }

        if ($request->filled('universitas')) {
            $query->whereHas('jurusan.fakultas', function ($f) use ($request) {
                $f->where('universitas', $request->universitas);
            });
        }

        if ($request->filled('jurusan_id')) {
            $query->where('jurusan_id', $request->jurusan_id);
        }

        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }

        $sort = $request->get('sort', 'reviews_desc');
        switch ($sort) {
            case 'name_asc':
                $query->orderBy('nama', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('nama', 'desc');
                break;
            case 'semester_asc':
                $query->orderBy('semester', 'asc');
                break;
            case 'semester_desc':
                $query->orderBy('semester', 'desc');
                break;
            case 'reviews_desc':
            default:
                $query->orderByDesc('reviews_count');
                break;
        }

        $courses = $query->paginate(12)->withQueryString();
        
        $jurusanQuery = Jurusan::where('status', 'active')->orderBy('nama');
        if ($request->filled('universitas')) {
            $jurusanQuery->whereHas('fakultas', function ($f) use ($request) {
                $f->where('universitas', $request->universitas);
            });
        }
        $jurusanOptions = $jurusanQuery->get();

        $universities = Fakultas::active()->jawa()
            ->whereNotNull('universitas')
            ->select('universitas')
            ->distinct()
            ->orderBy('universitas')
            ->pluck('universitas');

        return view('mahasiswa.mata-kuliah.index', compact('courses', 'jurusanOptions', 'universities'));
    }

    public function mahasiswaReview(Request $request)
    {
        $reviews = auth()->user()->reviews()
            ->with(['dosen', 'mataKuliah'])
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('mahasiswa.review.index', compact('reviews'));
    }

    public function mahasiswaDiskusi(Request $request)
    {
        $query = Diskusi::with('user')->withCount('balasans');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('judul', 'like', "%{$q}%")
                    ->orWhere('isi', 'like', "%{$q}%")
                    ->orWhere('kategori', 'like', "%{$q}%")
                    ->orWhereHas('user', function ($userQuery) use ($q) {
                        $userQuery->where('nama', 'like', "%{$q}%");
                    });
            });
        }

        $diskusis = $query->orderByDesc('created_at')->paginate(10)->withQueryString();

        return view('mahasiswa.diskusi.index', compact('diskusis'));
    }

    public function mahasiswaBookmark(Request $request)
    {
        $bookmarks = auth()->user()->bookmarks()
            ->with(['dosen', 'mataKuliah', 'diskusi'])
            ->orderByDesc('created_at')
            ->paginate(12)
            ->withQueryString();

        return view('mahasiswa.bookmark.index', compact('bookmarks'));
    }

    public function mahasiswaSemesterPlan(Request $request)
    {
        $courseOptions = MataKuliah::orderBy('nama')->get();
        $dosenOptions = Dosen::orderBy('nama')->get();

        $semesterPlans = auth()->user()->semesterPlans()
            ->with(['details.mataKuliah', 'details.dosen'])
            ->orderByDesc('created_at')
            ->paginate(8)
            ->withQueryString();

        return view('mahasiswa.semester-plan.index', compact('semesterPlans', 'courseOptions', 'dosenOptions'));
    }

    public function mahasiswaSemesterPlanStore(Request $request)
    {
        $validated = $request->validate([
            'nama_rencana' => ['required', 'string', 'max:255'],
            'semester' => ['required', 'integer', 'between:1,8'],
            'tahun_ajaran' => ['required', 'string', 'max:20'],
            'mata_kuliah_id' => ['required', 'exists:mata_kuliah,id'],
            'dosen_id' => ['required', 'exists:dosen,id'],
            'target_nilai' => ['nullable', 'string', 'max:10'],
            'status' => ['required', 'in:planned,taken'],
        ]);

        $plan = auth()->user()->semesterPlans()->firstOrCreate([
            'nama_rencana' => $validated['nama_rencana'],
            'semester' => $validated['semester'],
            'tahun_ajaran' => $validated['tahun_ajaran'],
        ]);

        SemesterPlanDetail::create([
            'semester_plan_id' => $plan->id,
            'mata_kuliah_id' => $validated['mata_kuliah_id'],
            'dosen_id' => $validated['dosen_id'],
            'target_nilai' => $validated['target_nilai'] ?? null,
            'status' => $validated['status'],
        ]);

        return redirect()->route('mahasiswa.semester-plan.index')
            ->with('success', 'Mata kuliah berhasil ditambahkan ke rencana semester.');
    }

    public function mahasiswaReviewCreate()
    {
        $dosenOptions = Dosen::orderBy('nama')->get();
        $courseOptions = MataKuliah::orderBy('nama')->get();

        return view('mahasiswa.review.create', compact('dosenOptions', 'courseOptions'));
    }

    public function mahasiswaReviewStore(Request $request)
    {
        $validated = $request->validate([
            'dosen_id' => ['required', 'exists:dosen,id'],
            'mata_kuliah_id' => ['required', 'exists:mata_kuliah,id'],
            'semester' => ['required', 'string', 'max:10'],
            'tahun_ajaran' => ['required', 'string', 'max:20'],
            'kualitas_mengajar' => ['required', 'integer', 'between:1,5'],
            'tingkat_kesulitan' => ['required', 'integer', 'between:1,5'],
            'beban_tugas' => ['required', 'integer', 'between:1,5'],
            'absensi' => ['required', 'integer', 'between:1,5'],
            'komunikasi' => ['required', 'integer', 'between:1,5'],
            'penilaian_nilai' => ['nullable', 'string', 'max:5'],
            'tingkat_kesulitan_ujian' => ['required', 'integer', 'between:1,5'],
            'keramahan' => ['required', 'integer', 'between:1,5'],
            'rekomendasi' => ['sometimes', 'boolean'],
            'judul' => ['required', 'string', 'max:150'],
            'isi_review' => ['required', 'string'],
            'kelebihan' => ['nullable', 'string'],
            'kekurangan' => ['nullable', 'string'],
            'tips' => ['nullable', 'string'],
            'anonim' => ['sometimes', 'boolean'],
        ]);

        Review::create([
            'user_id' => auth()->id(),
            'dosen_id' => $validated['dosen_id'],
            'mata_kuliah_id' => $validated['mata_kuliah_id'],
            'semester' => $validated['semester'],
            'tahun_ajaran' => $validated['tahun_ajaran'],
            'kualitas_mengajar' => $validated['kualitas_mengajar'],
            'tingkat_kesulitan' => $validated['tingkat_kesulitan'],
            'beban_tugas' => $validated['beban_tugas'],
            'absensi' => $validated['absensi'],
            'komunikasi' => $validated['komunikasi'],
            'penilaian_nilai' => $validated['penilaian_nilai'] ?? null,
            'tingkat_kesulitan_ujian' => $validated['tingkat_kesulitan_ujian'],
            'keramahan' => $validated['keramahan'],
            'rekomendasi' => $request->boolean('rekomendasi'),
            'judul' => $validated['judul'],
            'isi_review' => $validated['isi_review'],
            'kelebihan' => $validated['kelebihan'] ?? null,
            'kekurangan' => $validated['kekurangan'] ?? null,
            'tips' => $validated['tips'] ?? null,
            'anonim' => $request->boolean('anonim'),
            'status' => 'active',
        ]);

        return redirect()->route('mahasiswa.review.index')->with('success', 'Review berhasil ditambahkan.');
    }

    public function testimoni()
    {
        $latestReviews = Review::with(['user', 'dosen', 'mataKuliah'])
            ->latest()
            ->take(12)
            ->get();

        return view('testimoni', compact('latestReviews'));
    }

    public function faq()
    {
        return view('faq');
    }
}
