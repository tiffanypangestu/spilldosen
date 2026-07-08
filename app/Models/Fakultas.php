<?php

namespace App\Models;

use Database\Factories\FacultyFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fakultas extends Model
{
    use HasFactory;

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory()
    {
        return FacultyFactory::new();
    }

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'fakultas';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama',
        'universitas',
        'kota',
        'pulau',
        'slug',
        'deskripsi',
        'logo',
        'status',
    ];

    /**
     * Get the jurusans for the fakultas.
     */
    public function jurusans()
    {
        return $this->hasMany(Jurusan::class, 'fakultas_id');
    }

    /**
     * Get the dosens for the fakultas.
     */
    public function dosens()
    {
        return $this->hasMany(Dosen::class, 'fakultas_id');
    }

    /**
     * Get the mata kuliahs for the fakultas through jurusan.
     */
    public function mataKuliahs()
    {
        return $this->hasManyThrough(MataKuliah::class, Jurusan::class, 'fakultas_id', 'jurusan_id');
    }

    /**
     * Get the profiles for the fakultas.
     */
    public function profiles()
    {
        return $this->hasMany(Profile::class, 'fakultas_id');
    }

    /**
     * Scope a query to only include active fakultas.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope a query to only include fakultas from Java island universities.
     */
    public function scopeJawa($query)
    {
        return $query->where('pulau', 'Jawa');
    }
}
