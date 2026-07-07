<?php

namespace App\Models;

use Database\Factories\DiscussionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Diskusi extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory()
    {
        return DiscussionFactory::new();
    }

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'diskusi';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'kategori',
        'judul',
        'slug',
        'isi',
        'anonim',
        'jumlah_dilihat',
        'status',
    ];

    /**
     * Get the user who created the discussion thread.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the replies for the discussion thread.
     */
    public function balasans()
    {
        return $this->hasMany(BalasanDiskusi::class, 'diskusi_id');
    }

    /**
     * Get the bookmarks for this discussion.
     */
    public function bookmarks()
    {
        return $this->hasMany(Bookmark::class, 'diskusi_id');
    }
}
