<?php

namespace App\Models;

use Database\Factories\LecturerFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    use HasFactory;

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory()
    {
        return LecturerFactory::new();
    }

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'dosen';

    /**
     * Get the route key for the model binding.
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'fakultas_id',
        'jurusan_id',
        'nama',
        'slug',
        'foto',
        'gelar',
        'jabatan',
        'biografi',
        'bidang_keahlian',
        'ruang_kerja',
        'jam_konsultasi',
        'email',
        'nomor_hp',
        'website',
        'pengalaman_mengajar',
        'status',
    ];

    /**
     * Get the fakultas that owns the dosen.
     */
    public function fakultas()
    {
        return $this->belongsTo(Fakultas::class, 'fakultas_id');
    }

    /**
     * Get the jurusan that owns the dosen.
     */
    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class, 'jurusan_id');
    }

    /**
     * The mata kuliahs that are taught by the dosen.
     */
    public function mataKuliahs()
    {
        return $this->belongsToMany(MataKuliah::class, 'dosen_mata_kuliah', 'dosen_id', 'mata_kuliah_id')
                    ->withPivot('semester', 'tahun_ajaran')
                    ->withTimestamps();
    }

    /**
     * Get the reviews for the dosen.
     */
    public function reviews()
    {
        return $this->hasMany(Review::class, 'dosen_id');
    }
}
