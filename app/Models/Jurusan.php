<?php

namespace App\Models;

use Database\Factories\DepartmentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jurusan extends Model
{
    use HasFactory;

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory()
    {
        return DepartmentFactory::new();
    }

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'jurusan';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'fakultas_id',
        'nama',
        'slug',
        'deskripsi',
        'status',
    ];

    /**
     * Get the fakultas that owns the jurusan.
     */
    public function fakultas()
    {
        return $this->belongsTo(Fakultas::class, 'fakultas_id');
    }

    /**
     * Get the dosens for the jurusan.
     */
    public function dosens()
    {
        return $this->hasMany(Dosen::class, 'jurusan_id');
    }

    /**
     * Get the mata kuliahs for the jurusan.
     */
    public function mataKuliahs()
    {
        return $this->hasMany(MataKuliah::class, 'jurusan_id');
    }

    /**
     * Get the profiles for the jurusan.
     */
    public function profiles()
    {
        return $this->hasMany(Profile::class, 'jurusan_id');
    }

    /**
     * Scope a query to only include active jurusan.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
