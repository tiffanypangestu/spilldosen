<?php

namespace App\Models;


use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nama',
        'username',
        'email',
        'password',
        'foto_profil',
        'role',
        'status',
    ];

    /**
     * Get the profile associated with the user.
     */
    public function profile()
    {
        return $this->hasOne(Profile::class, 'user_id');
    }

    /**
     * Get the reviews written by the user.
     */
    public function reviews()
    {
        return $this->hasMany(Review::class, 'user_id');
    }

    /**
     * Get the votes cast by the user.
     */
    public function voteReviews()
    {
        return $this->hasMany(VoteReview::class, 'user_id');
    }

    /**
     * Get the review reports submitted by the user.
     */
    public function laporanReviews()
    {
        return $this->hasMany(LaporanReview::class, 'user_id');
    }

    /**
     * Get the bookmarks saved by the user.
     */
    public function bookmarks()
    {
        return $this->hasMany(Bookmark::class, 'user_id');
    }

    /**
     * Get the discussions started by the user.
     */
    public function diskusi()
    {
        return $this->hasMany(Diskusi::class, 'user_id');
    }

    /**
     * Get the discussion replies written by the user.
     */
    public function balasanDiskusi()
    {
        return $this->hasMany(BalasanDiskusi::class, 'user_id');
    }

    /**
     * Get the notifications for the user.
     */
    public function notifikasi()
    {
        return $this->hasMany(Notifikasi::class, 'user_id');
    }

    /**
     * Get the badges earned by the user.
     */
    public function badges()
    {
        return $this->belongsToMany(Badge::class, 'user_badge', 'user_id', 'badge_id')
                    ->withTimestamps();
    }

    /**
     * Get the semester plans for the user.
     */
    public function semesterPlans()
    {
        return $this->hasMany(SemesterPlan::class, 'user_id');
    }

    /**
     * Get the grade predictions for the user.
     */
    public function gradePredictions()
    {
        return $this->hasMany(GradePrediction::class, 'user_id');
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
