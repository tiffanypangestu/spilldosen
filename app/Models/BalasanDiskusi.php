<?php

namespace App\Models;

use Database\Factories\DiscussionReplyFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BalasanDiskusi extends Model
{
    use HasFactory;

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory()
    {
        return DiscussionReplyFactory::new();
    }

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'balasan_diskusi';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'diskusi_id',
        'user_id',
        'parent_id',
        'isi_balasan',
    ];

    /**
     * Get the discussion thread that owns the reply.
     */
    public function diskusi()
    {
        return $this->belongsTo(Diskusi::class, 'diskusi_id');
    }

    /**
     * Get the user who wrote the reply.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the parent reply, if any.
     */
    public function parent()
    {
        return $this->belongsTo(BalasanDiskusi::class, 'parent_id');
    }

    /**
     * Get the child replies of this reply.
     */
    public function replies()
    {
        return $this->hasMany(BalasanDiskusi::class, 'parent_id');
    }
}
