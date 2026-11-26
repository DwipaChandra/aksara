<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Chapter;
use App\Models\ReadingHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ReaderController extends Controller
{
    public function show(Request $request, string $bookSlug, int $chapterNumber): View
    {
        $book = Book::with(['user', 'publishedChapters'])
            ->where('slug', $bookSlug)
            ->firstOrFail();

        $currentUser = Auth::user();
        $isOwnerOrAdmin = $currentUser && ($currentUser->id === $book->user_id || $currentUser->isAdmin());

        if (! $book->isPublished() && ! $isOwnerOrAdmin) {
            abort(404, 'Buku belum diterbitkan.');
        }

        $chapterQuery = Chapter::where('book_id', $book->id)
            ->where('chapter_number', $chapterNumber);

        if (! $isOwnerOrAdmin) {
            $chapterQuery->where('status', 'published');
        }

        $chapter = $chapterQuery->with(['comments.user'])->firstOrFail();

        // Increment view count (+1 per session to prevent spam)
        $sessionKey = 'viewed_book_'.$book->id;
        if (! $request->session()->has($sessionKey)) {
            $book->increment('views_count');
            $request->session()->put($sessionKey, true);
        }

        // Record Reading History if logged in
        if ($currentUser) {
            ReadingHistory::updateOrCreate(
                [
                    'user_id' => $currentUser->id,
                    'book_id' => $book->id,
                ],
                [
                    'last_chapter_id' => $chapter->id,
                    'updated_at' => now(),
                ]
            );
        }

        // Navigation
        $previousChapter = $chapter->getPreviousChapter();
        $nextChapter = $chapter->getNextChapter();

        return view('reader.show', compact('book', 'chapter', 'previousChapter', 'nextChapter'));
    }
}
