<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LandingController extends Controller
{
    /**
     * Display the Aksara landing page for guests.
     */
    public function index(): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('home');
        }

        $bookshelfCategories = Category::query()
            ->whereHas('publishedBooks')
            ->withCount('publishedBooks')
            ->with(['publishedBooks' => static function ($query): void {
                $query->with(['user:id,name'])
                    ->withCount('publishedChapters')
                    ->orderByDesc('views_count')
                    ->orderBy('title')
                    ->limit(10);
            }])
            ->orderByDesc('published_books_count')
            ->orderBy('name')
            ->limit(5)
            ->get()
            ->values()
            ->map(static function (Category $category, int $categoryIndex): array {
                $spineColors = ['#9F4935', '#315B50', '#C18A43', '#49647A', '#80654E', '#6C594E', '#586B49', '#7C4F56'];

                return [
                    'id' => (string) $category->id,
                    'name' => mb_strtoupper($category->name),
                    'books' => $category->publishedBooks->map(static function (Book $book, int $bookIndex) use ($category, $categoryIndex, $spineColors): array {
                        $actionUrl = $book->published_chapters_count > 0
                            ? route('reader.show', ['book' => $book->slug, 'chapter_number' => 1])
                            : route('books.show', $book->slug);

                        return [
                            'id' => (string) $book->id,
                            'title' => $book->title,
                            'author' => $book->user?->name ?? 'Penulis Aksara',
                            'category' => $category->name,
                            'rating' => null,
                            'synopsis' => $book->synopsis,
                            'coverUrl' => $book->cover_url,
                            'spineColor' => $spineColors[($categoryIndex + $bookIndex) % count($spineColors)],
                            'textColor' => '#FFF9EF',
                            'thickness' => 0.16 + (($book->id % 4) * 0.018),
                            'actionUrl' => $actionUrl,
                        ];
                    })->all(),
                ];
            })
            ->all();

        return view('landing', compact('bookshelfCategories'));
    }
}
