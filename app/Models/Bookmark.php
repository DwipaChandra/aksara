<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bookmark extends Model
{
    public $timestamps = false;

    protected $table = 'bookmarks';

    protected $fillable = [
        'user_id',
        'book_id',
        'created_at',
    ];

    public static function booted(): void
    {
        static::creating(function ($bookmark) {
            if (empty($bookmark->created_at)) {
                $bookmark->created_at = now();
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class, 'book_id');
    }
}
