<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Models\Chapter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OfficialBookController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('q');
        $categoryId = $request->query('category');
        $status = $request->query('status');

        $books = Book::with(['category', 'user'])
            ->withCount('publishedChapters')
            ->whereHas('user', fn ($q) => $q->where('role', 'admin'))
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('book_code', 'like', "%{$search}%");
                });
            })
            ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
            ->when($status && $status !== 'all', fn ($q) => $q->where('status', $status))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('admin.books-official.index', compact('books', 'categories', 'search', 'categoryId', 'status'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.books-official.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'exists:categories,id'],
            'synopsis' => ['required', 'string'],
            'cover' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:2048'],
            'status' => ['required', Rule::in(['draft', 'published'])],
        ]);

        $coverPath = null;
        if ($request->hasFile('cover')) {
            $coverPath = $request->file('cover')->store('covers', 'public');
        }

        $baseSlug = Str::slug($validated['title']);
        $slug = $baseSlug;
        $counter = 1;
        while (Book::where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$counter++;
        }

        // Generate ADM-xxx code
        $latest = Book::where('book_code', 'LIKE', 'ADM-%')->orderByDesc('id')->first();
        $seq = 1;
        if ($latest && preg_match('/ADM-(\d+)/', $latest->book_code, $matches)) {
            $seq = ((int) $matches[1]) + 1;
        }
        $bookCode = sprintf('ADM-%03d', $seq);

        $book = Book::create([
            'book_code' => $bookCode,
            'user_id' => Auth::id(),
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => $slug,
            'synopsis' => $validated['synopsis'],
            'cover_path' => $coverPath,
            'status' => $validated['status'],
            'views_count' => 0,
        ]);

        return redirect()->route('admin.books-official.chapters.index', $book->slug)
            ->with('success', 'Buku resmi "'.$book->title.'" berhasil dibuat! Silakan kelola bab.');
    }

    public function edit(string $slug): View
    {
        $book = Book::where('slug', $slug)
            ->whereHas('user', fn ($q) => $q->where('role', 'admin'))
            ->firstOrFail();

        $categories = Category::orderBy('name')->get();

        return view('admin.books-official.edit', compact('book', 'categories'));
    }

    public function update(Request $request, string $slug): RedirectResponse
    {
        $book = Book::where('slug', $slug)
            ->whereHas('user', fn ($q) => $q->where('role', 'admin'))
            ->firstOrFail();

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'exists:categories,id'],
            'synopsis' => ['required', 'string'],
            'cover' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:2048'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'delete_cover' => ['nullable', 'boolean'],
        ]);

        $coverPath = $book->cover_path;

        if ($request->boolean('delete_cover') && $coverPath) {
            Storage::disk('public')->delete($coverPath);
            $coverPath = null;
        }

        if ($request->hasFile('cover')) {
            if ($coverPath) {
                Storage::disk('public')->delete($coverPath);
            }
            $coverPath = $request->file('cover')->store('covers', 'public');
        }

        if ($book->title !== $validated['title']) {
            $baseSlug = Str::slug($validated['title']);
            $newSlug = $baseSlug;
            $counter = 1;
            while (Book::where('slug', $newSlug)->where('id', '!=', $book->id)->exists()) {
                $newSlug = $baseSlug.'-'.$counter++;
            }
            $book->slug = $newSlug;
        }

        $book->update([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'synopsis' => $validated['synopsis'],
            'cover_path' => $coverPath,
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.books-official.index')
            ->with('success', 'Buku resmi "'.$book->title.'" berhasil diperbarui.');
    }

    public function destroy(string $slug): RedirectResponse
    {
        $book = Book::where('slug', $slug)
            ->whereHas('user', fn ($q) => $q->where('role', 'admin'))
            ->firstOrFail();

        if ($book->cover_path) {
            Storage::disk('public')->delete($book->cover_path);
        }

        $book->delete();

        return redirect()->route('admin.books-official.index')
            ->with('success', 'Buku resmi berhasil dihapus.');
    }

    /**
     * Admin Chapter Management
     */
    public function chapters(string $bookSlug): View
    {
        $book = Book::with('chapters.comments')->where('slug', $bookSlug)->firstOrFail();

        return view('admin.books-official.chapters.index', compact('book'));
    }

    public function createChapter(string $bookSlug): View
    {
        $book = Book::where('slug', $bookSlug)->firstOrFail();
        $nextNumber = ($book->chapters()->max('chapter_number') ?? 0) + 1;

        return view('admin.books-official.chapters.create', compact('book', 'nextNumber'));
    }

    public function storeChapter(Request $request, string $bookSlug): RedirectResponse
    {
        $book = Book::where('slug', $bookSlug)->firstOrFail();

        $validated = $request->validate([
            'chapter_number' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('chapters')->where(fn ($query) => $query->where('book_id', $book->id)),
            ],
            'title' => ['required', 'string', 'max:150'],
            'content' => ['required', 'string'],
            'status' => ['required', Rule::in(['draft', 'published'])],
        ]);

        $chapter = Chapter::create([
            'book_id' => $book->id,
            'chapter_number' => $validated['chapter_number'],
            'title' => $validated['title'],
            'content' => $validated['content'],
            'status' => $validated['status'],
        ]);

        $book->touch();

        return redirect()->route('admin.books-official.chapters.index', $book->slug)
            ->with('success', 'Bab '.$chapter->chapter_number.' berhasil ditambahkan ke buku resmi.');
    }

    public function editChapter(string $bookSlug, Chapter $chapter): View
    {
        $book = Book::where('slug', $bookSlug)->firstOrFail();
        if ($chapter->book_id !== $book->id) {
            abort(404);
        }

        return view('admin.books-official.chapters.edit', compact('book', 'chapter'));
    }

    public function updateChapter(Request $request, string $bookSlug, Chapter $chapter): RedirectResponse
    {
        $book = Book::where('slug', $bookSlug)->firstOrFail();
        if ($chapter->book_id !== $book->id) {
            abort(404);
        }

        $validated = $request->validate([
            'chapter_number' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('chapters')
                    ->where(fn ($query) => $query->where('book_id', $book->id))
                    ->ignore($chapter->id),
            ],
            'title' => ['required', 'string', 'max:150'],
            'content' => ['required', 'string'],
            'status' => ['required', Rule::in(['draft', 'published'])],
        ]);

        $chapter->update($validated);
        $book->touch();

        return redirect()->route('admin.books-official.chapters.index', $book->slug)
            ->with('success', 'Bab '.$chapter->chapter_number.' berhasil diperbarui.');
    }

    public function destroyChapter(string $bookSlug, Chapter $chapter): RedirectResponse
    {
        $book = Book::where('slug', $bookSlug)->firstOrFail();
        if ($chapter->book_id !== $book->id) {
            abort(404);
        }

        $num = $chapter->chapter_number;
        $chapter->delete();
        $book->touch();

        return redirect()->route('admin.books-official.chapters.index', $book->slug)
            ->with('success', 'Bab '.$num.' berhasil dihapus.');
    }
}
