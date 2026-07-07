<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SemesterPlan extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'semester_plan';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'nama_rencana',
        'semester',
        'tahun_ajaran',
    ];

    /**
     * Get the user who owns the semester plan.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the details of the semester plan.
     */
    public function details()
    {
        return $this->hasMany(SemesterPlanDetail::class, 'semester_plan_id');
    }
}
