<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Chapter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudioController extends Controller
{
    /**
     * List user's own books (F-04)
     */
    public function index(): View
    {
        $user = Auth::user();

        $books = Book::query()
            ->select(['id', 'user_id', 'category_id', 'book_code', 'title', 'slug', 'cover_path', 'status', 'suspend_reason', 'views_count', 'updated_at'])
            ->with('category:id,name')
            ->withCount('chapters')
            ->where('user_id', $user->id)
            ->latest('updated_at')
            ->paginate(15);

        return view('studio.index', compact('books'));
    }

    /**
     * Show create book form
     */
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('studio.create', compact('categories'));
    }

    /**
     * Store new book
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'exists:categories,id'],
            'synopsis' => ['required', 'string'],
            'cover' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:2048'],
            'cover_url' => ['nullable', 'url', 'max:2048', 'regex:/^https?:\/\//i'],
            'status' => ['required', Rule::in(['draft', 'published'])],
        ], [
            'title.required' => 'Judul buku wajib diisi.',
            'title.max' => 'Judul buku maksimal 150 karakter.',
            'category_id.required' => 'Pilih kategori buku.',
            'synopsis.required' => 'Sinopsis wajib diisi.',
            'cover.image' => 'File cover harus berupa gambar.',
            'cover.mimes' => 'Format gambar harus JPEG, PNG, atau WEBP.',
            'cover.max' => 'Ukuran cover maksimal 2048 KB (2MB).',
            'cover_url.url' => 'URL cover harus berupa alamat yang valid.',
            'cover_url.regex' => 'URL cover harus menggunakan HTTP atau HTTPS.',
        ]);

        $coverPath = null;
        if ($request->hasFile('cover')) {
            $coverPath = $request->file('cover')->store('covers', 'public');
        } elseif (! empty($validated['cover_url'])) {
            $downloadedCover = $this->downloadCover($validated['cover_url']);
            if ($downloadedCover === null) {
                return back()->withInput()->withErrors([
                    'cover_url' => 'Gambar dari URL tidak dapat digunakan. Gunakan URL gambar JPG, PNG, atau WEBP yang dapat diakses.',
                ]);
            }
            $coverPath = $downloadedCover;
        }

        $baseSlug = Str::slug($validated['title']);
        $slug = $baseSlug;
        $counter = 1;
        while (Book::where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$counter++;
        }

        $book = Book::create([
            'user_id' => Auth::id(),
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => $slug,
            'synopsis' => $validated['synopsis'],
            'cover_path' => $coverPath,
            'status' => $validated['status'],
            'views_count' => 0,
        ]);

        return redirect()->route('studio.chapters.index', $book->slug)
            ->with('success', 'Buku "'.$book->title.'" berhasil dibuat! Silakan tambahkan bab pertama.');
    }

    /**
     * Show edit book form
     */
    public function edit(string $slug): View
    {
        $book = Book::where('slug', $slug)->firstOrFail();
        $this->authorizeOwnership($book);

        $categories = Category::orderBy('name')->get();

        return view('studio.edit', compact('book', 'categories'));
    }

    /**
     * Update book
     */
    public function update(Request $request, string $slug): RedirectResponse
    {
        $book = Book::where('slug', $slug)->firstOrFail();
        $this->authorizeOwnership($book);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'exists:categories,id'],
            'synopsis' => ['required', 'string'],
            'cover' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:2048'],
            'cover_url' => ['nullable', 'url', 'max:2048', 'regex:/^https?:\/\//i'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'delete_cover' => ['nullable', 'boolean'],
        ]);

        // Suspended book check: cannot un-suspend by author
        if ($book->isSuspended() && $validated['status'] === 'published') {
            return back()->with('error', 'Buku sedang dibekukan oleh Admin dan tidak dapat dipublikasikan kembali.');
        }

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
        } elseif (! empty($validated['cover_url'])) {
            $downloadedCover = $this->downloadCover($validated['cover_url']);
            if ($downloadedCover === null) {
                return back()->withInput()->withErrors([
                    'cover_url' => 'Gambar dari URL tidak dapat digunakan. Gunakan URL gambar JPG, PNG, atau WEBP yang dapat diakses.',
                ]);
            }
            if ($coverPath) {
                Storage::disk('public')->delete($coverPath);
            }
            $coverPath = $downloadedCover;
        }

        // Update slug if title changed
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

        return redirect()->route('studio.index')->with('success', 'Informasi buku berhasil diperbarui.');
    }

    private function downloadCover(string $url): ?string
    {
        $host = parse_url($url, PHP_URL_HOST);
        if (! is_string($host) || $host === '' || strtolower($host) === 'localhost') {
            return null;
        }

        $addresses = filter_var($host, FILTER_VALIDATE_IP) ? [$host] : gethostbynamel($host);
        if (! is_array($addresses) || $addresses === []) {
            return null;
        }

        foreach ($addresses as $address) {
            if (filter_var($address, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
                return null;
            }
        }

        $response = Http::timeout(10)
            ->withOptions(['allow_redirects' => false])
            ->get($url);

        if (! $response->successful() || strlen($response->body()) > 2 * 1024 * 1024) {
            return null;
        }

        $mime = (new \finfo(FILEINFO_MIME_TYPE))->buffer($response->body());
        $extensions = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];

        if (! isset($extensions[$mime])) {
            return null;
        }

        $path = 'covers/'.Str::uuid().'.'.$extensions[$mime];
        if (! Storage::disk('public')->put($path, $response->body())) {
            return null;
        }

        return $path;
    }

    /**
     * Delete book
     */
    public function destroy(string $slug): RedirectResponse
    {
        $book = Book::where('slug', $slug)->firstOrFail();
        $this->authorizeOwnership($book);

        if ($book->cover_path) {
            Storage::disk('public')->delete($book->cover_path);
        }

        $book->delete();

        return redirect()->route('studio.index')->with('success', 'Buku beserta seluruh babnya berhasil dihapus.');
    }

    /**
     * Chapter Management List
     */
    public function chapters(string $bookSlug): View
    {
        $book = Book::with(['chapters' => static function ($query): void {
            $query->withCount('comments');
        }])->where('slug', $bookSlug)->firstOrFail();
        $this->authorizeOwnership($book);

        return view('studio.chapters.index', compact('book'));
    }

    /**
     * Create chapter form
     */
    public function createChapter(string $bookSlug): View
    {
        $book = Book::where('slug', $bookSlug)->firstOrFail();
        $this->authorizeOwnership($book);

        $nextNumber = ($book->chapters()->max('chapter_number') ?? 0) + 1;

        return view('studio.chapters.create', compact('book', 'nextNumber'));
    }

    /**
     * Store new chapter
     */
    public function storeChapter(Request $request, string $bookSlug): RedirectResponse
    {
        $book = Book::where('slug', $bookSlug)->firstOrFail();
        $this->authorizeOwnership($book);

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
        ], [
            'chapter_number.unique' => 'Nomor bab ini sudah ada pada buku ini.',
            'title.required' => 'Judul bab wajib diisi.',
            'content.required' => 'Isi bab tidak boleh kosong.',
        ]);

        $chapter = Chapter::create([
            'book_id' => $book->id,
            'chapter_number' => $validated['chapter_number'],
            'title' => $validated['title'],
            'content' => $validated['content'],
            'status' => $validated['status'],
        ]);

        // Touch book updated_at
        $book->touch();

        return redirect()->route('studio.chapters.index', $book->slug)
            ->with('success', 'Bab '.$chapter->chapter_number.' berhasil disimpan.');
    }

    /**
     * Edit chapter form
     */
    public function editChapter(string $bookSlug, Chapter $chapter): View
    {
        $book = Book::where('slug', $bookSlug)->firstOrFail();
        $this->authorizeOwnership($book);

        if ($chapter->book_id !== $book->id) {
            abort(404);
        }

        return view('studio.chapters.edit', compact('book', 'chapter'));
    }

    /**
     * Update chapter
     */
    public function updateChapter(Request $request, string $bookSlug, Chapter $chapter): RedirectResponse
    {
        $book = Book::where('slug', $bookSlug)->firstOrFail();
        $this->authorizeOwnership($book);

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

        return redirect()->route('studio.chapters.index', $book->slug)
            ->with('success', 'Bab '.$chapter->chapter_number.' berhasil diperbarui.');
    }

    /**
     * Delete chapter
     */
    public function destroyChapter(string $bookSlug, Chapter $chapter): RedirectResponse
    {
        $book = Book::where('slug', $bookSlug)->firstOrFail();
        $this->authorizeOwnership($book);

        if ($chapter->book_id !== $book->id) {
            abort(404);
        }

        $num = $chapter->chapter_number;
        $chapter->delete();
        $book->touch();

        return redirect()->route('studio.chapters.index', $book->slug)
            ->with('success', 'Bab '.$num.' berhasil dihapus.');
    }

    /**
     * Ownership check rule (PRD 6.1)
     */
    private function authorizeOwnership(Book $book): void
    {
        $user = Auth::user();
        if ($book->user_id !== $user->id && ! $user->isAdmin()) {
            abort(403, 'Akses ditolak. Anda tidak memiliki izin untuk mengelola buku ini.');
        }
    }
}
