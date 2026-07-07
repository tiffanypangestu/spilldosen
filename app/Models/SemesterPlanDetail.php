<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SemesterPlanDetail extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'semester_plan_detail';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'semester_plan_id',
        'mata_kuliah_id',
        'dosen_id',
        'target_nilai',
        'status',
    ];

    /**
     * Get the semester plan that owns the detail.
     */
    public function semesterPlan()
    {
        return $this->belongsTo(SemesterPlan::class, 'semester_plan_id');
    }

    /**
     * Get the mata kuliah.
     */
    public function mataKuliah()
    {
        return $this->belongsTo(MataKuliah::class, 'mata_kuliah_id');
    }

    /**
     * Get the dosen.
     */
    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'dosen_id');
    }
}
