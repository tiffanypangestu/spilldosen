<?php

namespace App\Models;

use Database\Factories\CourseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MataKuliah extends Model
{
    use HasFactory;

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory()
    {
        return CourseFactory::new();
    }

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'mata_kuliah';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'jurusan_id',
        'kode',
        'nama',
        'slug',
        'deskripsi',
        'sks',
        'semester',
        'tingkat_kesulitan',
        'status',
    ];

    /**
     * Get the jurusan that owns the mata kuliah.
     */
    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class, 'jurusan_id');
    }

    /**
     * The dosens that teach this mata kuliah.
     */
    public function dosens()
    {
        return $this->belongsToMany(Dosen::class, 'dosen_mata_kuliah', 'mata_kuliah_id', 'dosen_id')
                    ->withPivot('semester', 'tahun_ajaran')
                    ->withTimestamps();
    }

    /**
     * Get the reviews for the mata kuliah.
     */
    public function reviews()
    {
        return $this->hasMany(Review::class, 'mata_kuliah_id');
    }
}
