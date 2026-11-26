<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::query()
            ->select(['id', 'name', 'slug'])
            ->withCount(['publishedBooks' => function ($q) {
                $q->where('status', 'published');
            }])
            ->get();

        $selectedCategorySlug = $request->query('category');
        $selectedCategory = $selectedCategorySlug ? Category::where('slug', $selectedCategorySlug)->first() : null;

        // Query base
        $baseQuery = Book::query()
            ->select(['id', 'user_id', 'category_id', 'title', 'author_name', 'slug', 'cover_path', 'status', 'views_count', 'updated_at'])
            ->with(['user:id,name,username,role', 'category:id,name'])
            ->withCount('publishedChapters')
            ->where('status', 'published');

        if ($selectedCategory) {
            $baseQuery->where('category_id', $selectedCategory->id);
        }

        // Bagian 1: Pilihan Resmi (Buku Admin)
        $officialBooks = (clone $baseQuery)
            ->whereHas('user', fn ($q) => $q->where('role', 'admin'))
            ->orderBy('id', 'desc')
            ->limit(25)
            ->get();

        // Bagian 2: Rilisan Terbaru Komunitas (Buku Pengguna)
        $communityBooks = (clone $baseQuery)
            ->whereHas('user', fn ($q) => $q->where('role', 'user'))
            ->latest('updated_at')
            ->paginate(12)
            ->withQueryString();

        return view('home', compact('categories', 'selectedCategory', 'officialBooks', 'communityBooks'));
    }

    public function search(Request $request): View
    {
        $query = trim($request->query('q', ''));
        $categoryId = $request->query('category');

        $books = Book::query()
            ->select(['id', 'user_id', 'category_id', 'title', 'author_name', 'slug', 'cover_path', 'status', 'views_count', 'updated_at'])
            ->with(['user:id,name,username,role', 'category:id,name'])
            ->withCount('publishedChapters')
            ->where('status', 'published')
            ->when($query, function ($q) use ($query) {
                $q->where(function ($sub) use ($query) {
                    $sub->where('title', 'like', "%{$query}%")
                        ->orWhere('synopsis', 'like', "%{$query}%")
                        ->orWhere('book_code', 'like', "%{$query}%")
                        ->orWhere('author_name', 'like', "%{$query}%")
                        ->orWhereHas('user', function ($uq) use ($query) {
                            $uq->where('name', 'like', "%{$query}%")
                                ->orWhere('username', 'like', "%{$query}%");
                        });
                });
            })
            ->when($categoryId, function ($q) use ($categoryId) {
                $q->where('category_id', $categoryId);
            })
            ->latest('updated_at')
            ->paginate(15)
            ->withQueryString();

        $categories = Category::query()
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('search', compact('books', 'query', 'categories', 'categoryId'));
    }
}
