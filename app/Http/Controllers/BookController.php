<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\ReadingHistory;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class BookController extends Controller
{
    public function show(string $slug): View
    {
        $book = Book::with(['user', 'category'])
            ->with([
                'publishedChapters:id,book_id,chapter_number,title,status,created_at',
                'chapters:id,book_id,chapter_number,title,status,created_at',
            ])
            ->where('slug', $slug)
            ->firstOrFail();

        $currentUser = Auth::user();
        $isOwnerOrAdmin = $currentUser && ($currentUser->id === $book->user_id || $currentUser->isAdmin());

        if (! $book->isPublished() && ! $isOwnerOrAdmin) {
            abort(404, 'Buku belum diterbitkan atau sedang tidak tersedia.');
        }

        // Chapters to show: all if owner/admin, else published only
        $chapters = $isOwnerOrAdmin ? $book->chapters : $book->publishedChapters;

        // Reading history
        $lastReadChapter = null;
        if ($currentUser) {
            $history = ReadingHistory::where('user_id', $currentUser->id)
                ->where('book_id', $book->id)
                ->with('chapter:id,book_id,chapter_number,title,status')
                ->first();
            $lastReadChapter = $history?->chapter;
        }

        // Bookmark status
        $isBookmarked = $book->isBookmarkedBy($currentUser);

        // Follow status for author
        $isFollowingAuthor = $currentUser && $currentUser->isFollowing($book->user);

        return view('books.show', compact('book', 'chapters', 'lastReadChapter', 'isBookmarked', 'isFollowingAuthor'));
    }
}
