<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_code',
        'user_id',
        'category_id',
        'title',
        'author_name',
        'slug',
        'synopsis',
        'cover_path',
        'status',
        'suspend_reason',
        'views_count',
    ];

    protected function casts(): array
    {
        return [
            'views_count' => 'integer',
        ];
    }

    public static function booted(): void
    {
        static::creating(function ($book) {
            if (empty($book->slug)) {
                $baseSlug = Str::slug($book->title);
                $slug = $baseSlug;
                $counter = 1;
                while (static::where('slug', $slug)->exists()) {
                    $slug = $baseSlug.'-'.$counter++;
                }
                $book->slug = $slug;
            }

            if (empty($book->book_code)) {
                $prefix = ($book->user && $book->user->isAdmin()) ? 'ADM' : 'BK';
                $latest = static::where('book_code', 'LIKE', $prefix.'-%')
                    ->orderByDesc('id')
                    ->first();
                $seq = 1;
                if ($latest && preg_match('/'.$prefix.'-(\d+)/', $latest->book_code, $matches)) {
                    $seq = ((int) $matches[1]) + 1;
                }
                $book->book_code = sprintf('%s-%03d', $prefix, $seq);
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function chapters(): HasMany
    {
        return $this->hasMany(Chapter::class, 'book_id')->orderBy('chapter_number', 'asc');
    }

    public function publishedChapters(): HasMany
    {
        return $this->hasMany(Chapter::class, 'book_id')
            ->where('status', 'published')
            ->orderBy('chapter_number', 'asc');
    }

    public function bookmarkedByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'bookmarks', 'book_id', 'user_id');
    }

    public function readingHistories(): HasMany
    {
        return $this->hasMany(ReadingHistory::class, 'book_id');
    }

    public function isBookmarkedBy(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        return $this->bookmarkedByUsers()->where('bookmarks.user_id', $user->id)->exists();
    }

    public function getCoverUrlAttribute(): ?string
    {
        if (! $this->cover_path) {
            return null;
        }

        if (str_starts_with($this->cover_path, 'https://covers.openlibrary.org/')) {
            return $this->cover_path;
        }

        if (str_starts_with($this->cover_path, 'assets/img/book-')) {
            return asset('assets/img/optimized/'.basename($this->cover_path));
        }

        if (str_starts_with($this->cover_path, 'assets/')) {
            return asset($this->cover_path);
        }

        return Storage::url($this->cover_path);
    }

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    public function isSuspended(): bool
    {
        return $this->status === 'suspended';
    }

    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    public function isOfficial(): bool
    {
        return $this->user && $this->user->isAdmin();
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function scopeOfficial(Builder $query): Builder
    {
        return $query->whereHas('user', function ($q) {
            $q->where('role', 'admin');
        });
    }

    public function scopeCommunity(Builder $query): Builder
    {
        return $query->whereHas('user', function ($q) {
            $q->where('role', 'user');
        });
    }
}
