<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Chapter extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_id',
        'chapter_number',
        'title',
        'content',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'chapter_number' => 'integer',
        ];
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class, 'book_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class, 'chapter_id')->orderBy('created_at', 'desc');
    }

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    public function getPreviousChapter(): ?Chapter
    {
        return static::where('book_id', $this->book_id)
            ->where('chapter_number', '<', $this->chapter_number)
            ->where('status', 'published')
            ->orderBy('chapter_number', 'desc')
            ->first();
    }

    public function getNextChapter(): ?Chapter
    {
        return static::where('book_id', $this->book_id)
            ->where('chapter_number', '>', $this->chapter_number)
            ->where('status', 'published')
            ->orderBy('chapter_number', 'asc')
            ->first();
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }
}
