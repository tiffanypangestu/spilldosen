<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Badge extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'badge';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama',
        'slug',
        'deskripsi',
        'icon',
        'syarat',
    ];

    /**
     * Get the users who have earned this badge.
     */
    public function users()
    {
        return $this->belongsToMany(User::class, 'user_badge', 'badge_id', 'user_id')
                    ->withTimestamps();
    }
}
