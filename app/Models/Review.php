<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Review extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'review';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'dosen_id',
        'mata_kuliah_id',
        'semester',
        'tahun_ajaran',
        'kualitas_mengajar',
        'tingkat_kesulitan',
        'beban_tugas',
        'absensi',
        'komunikasi',
        'penilaian_nilai',
        'tingkat_kesulitan_ujian',
        'keramahan',
        'rekomendasi',
        'judul',
        'isi_review',
        'kelebihan',
        'kekurangan',
        'tips',
        'anonim',
        'status',
    ];

    /**
     * Get the user who wrote the review.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the dosen being reviewed.
     */
    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'dosen_id');
    }

    /**
     * Get the mata kuliah being reviewed.
     */
    public function mataKuliah()
    {
        return $this->belongsTo(MataKuliah::class, 'mata_kuliah_id');
    }

    /**
     * Get the votes for this review.
     */
    public function votes()
    {
        return $this->hasMany(VoteReview::class, 'review_id');
    }

    /**
     * Get the reports for this review.
     */
    public function laporanReviews()
    {
        return $this->hasMany(LaporanReview::class, 'review_id');
    }
}
