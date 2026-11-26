<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Chapter;
use App\Models\Comment;
use App\Models\ReadingHistory;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SocialController extends Controller
{
    /**
     * Feed Following (F-02)
     */
    public function following(Request $request): View
    {
        $user = Auth::user();
        $followingIds = $user->following()->pluck('users.id');

        // Fetch recent chapters from followed authors
        $timeline = Chapter::with(['book.user', 'book.category'])
            ->where('status', 'published')
            ->whereHas('book', function ($q) use ($followingIds) {
                $q->whereIn('user_id', $followingIds)
                    ->where('status', 'published');
            })
            ->latest('created_at')
            ->paginate(15);

        $followingCount = $followingIds->count();

        return view('social.following', compact('timeline', 'followingCount'));
    }

    /**
     * Library / Perpustakaan (F-03)
     */
    public function library(Request $request): View
    {
        $user = Auth::user();
        $activeTab = $request->query('tab', 'bookmarks');

        // Bookmarks
        $bookmarks = $user->bookmarks()
            ->with(['category', 'user'])
            ->withCount('publishedChapters')
            ->latest('bookmarks.created_at')
            ->paginate(12, ['*'], 'bookmarks_page');

        // Reading Histories
        $readingHistories = ReadingHistory::with([
            'book:id,user_id,category_id,title,slug,cover_path,author_name',
            'book.user:id,name,username',
            'book.category:id,name,slug',
            'chapter:id,book_id,title,chapter_number',
        ])
            ->where('user_id', $user->id)
            ->latest('updated_at')
            ->paginate(12, ['*'], 'history_page');

        return view('social.library', compact('bookmarks', 'readingHistories', 'activeTab'));
    }

    /**
     * Author Public Profile
     */
    public function authorProfile(string $username): View
    {
        $author = User::where('username', $username)->firstOrFail();

        $publishedBooks = $author->books()
            ->select(['id', 'user_id', 'category_id', 'title', 'author_name', 'slug', 'cover_path', 'status', 'views_count', 'created_at'])
            ->where('status', 'published')
            ->with(['category:id,name', 'user:id,name,username,role'])
            ->withCount('publishedChapters')
            ->latest('created_at')
            ->paginate(9);

        $followersCount = $author->followers()->count();
        $publishedBooksCount = $author->books()->where('status', 'published')->count();

        $isSelf = Auth::check() && Auth::id() === $author->id;
        $isFollowing = Auth::check() && ! $isSelf && Auth::user()->isFollowing($author);

        return view('social.author-profile', compact('author', 'publishedBooks', 'followersCount', 'publishedBooksCount', 'isSelf', 'isFollowing'));
    }

    /**
     * Toggle Follow Author
     */
    public function toggleFollow(string $username): RedirectResponse
    {
        $currentUser = Auth::user();
        $author = User::where('username', $username)->firstOrFail();

        // Edge case: self-follow protection
        if ($currentUser->id === $author->id) {
            return back()->with('error', 'Anda tidak dapat mengikuti akun Anda sendiri.');
        }

        if ($currentUser->isFollowing($author)) {
            $currentUser->following()->detach($author->id);
            $message = 'Berhenti mengikuti @'.$author->username.'.';
        } else {
            $currentUser->following()->attach($author->id, ['created_at' => now()]);
            $message = 'Berhasil mengikuti @'.$author->username.'.';
        }

        return back()->with('success', $message);
    }

    /**
     * Toggle Bookmark Book
     */
    public function toggleBookmark(string $slug): RedirectResponse
    {
        $user = Auth::user();
        $book = Book::where('slug', $slug)->firstOrFail();

        if ($book->isBookmarkedBy($user)) {
            $user->bookmarks()->detach($book->id);
            $message = 'Buku dihapus dari perpustakaan.';
        } else {
            $user->bookmarks()->attach($book->id, ['created_at' => now()]);
            $message = 'Buku disimpan ke perpustakaan.';
        }

        return back()->with('success', $message);
    }

    /**
     * Post a comment on a chapter
     */
    public function storeComment(Request $request, Chapter $chapter): RedirectResponse
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'max:1000'],
        ], [
            'body.required' => 'Komentar tidak boleh kosong.',
            'body.max' => 'Komentar maksimal 1000 karakter.',
        ]);

        Comment::create([
            'chapter_id' => $chapter->id,
            'user_id' => Auth::id(),
            'body' => $validated['body'],
            'created_at' => now(),
        ]);

        return back()->with('success', 'Komentar berhasil dipublikasikan.');
    }

    /**
     * Delete a comment
     */
    public function destroyComment(Comment $comment): RedirectResponse
    {
        $user = Auth::user();

        // Check ownership or admin
        if ($comment->user_id !== $user->id && ! $user->isAdmin()) {
            abort(403, 'Anda tidak berhak menghapus komentar ini.');
        }

        $comment->delete();

        return back()->with('success', 'Komentar berhasil dihapus.');
    }
}
