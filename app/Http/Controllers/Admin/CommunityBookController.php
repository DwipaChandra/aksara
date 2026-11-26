<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CommunityBookController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('q');
        $categoryId = $request->query('category');
        $status = $request->query('status');

        $books = Book::with(['category', 'user'])
            ->withCount('publishedChapters')
            ->whereHas('user', fn ($q) => $q->where('role', 'user'))
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('book_code', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($uq) use ($search) {
                            $uq->where('name', 'like', "%{$search}%")
                                ->orWhere('username', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        });
                });
            })
            ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
            ->when($status && $status !== 'all', fn ($q) => $q->where('status', $status))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('admin.books-community.index', compact('books', 'categories', 'search', 'categoryId', 'status'));
    }

    /**
     * Suspend a community book
     */
    public function suspend(Request $request, string $slug): RedirectResponse
    {
        $book = Book::where('slug', $slug)
            ->whereHas('user', fn ($q) => $q->where('role', 'user'))
            ->firstOrFail();

        $validated = $request->validate([
            'suspend_reason' => ['required', 'string', 'max:255'],
        ], [
            'suspend_reason.required' => 'Alasan pembekuan wajib diisi.',
        ]);

        $book->update([
            'status' => 'suspended',
            'suspend_reason' => $validated['suspend_reason'],
        ]);

        return back()->with('success', 'Buku "'.$book->title.'" berhasil dibekukan (Suspended).');
    }

    /**
     * Restore / Un-suspend a community book
     */
    public function restore(string $slug): RedirectResponse
    {
        $book = Book::where('slug', $slug)
            ->whereHas('user', fn ($q) => $q->where('role', 'user'))
            ->firstOrFail();

        $book->update([
            'status' => 'published',
            'suspend_reason' => null,
        ]);

        return back()->with('success', 'Buku "'.$book->title.'" berhasil dipulihkan (Published).');
    }

    /**
     * Delete a community book (moderation)
     */
    public function destroy(string $slug): RedirectResponse
    {
        $book = Book::where('slug', $slug)
            ->whereHas('user', fn ($q) => $q->where('role', 'user'))
            ->firstOrFail();

        if ($book->cover_path) {
            Storage::disk('public')->delete($book->cover_path);
        }

        $book->delete();

        return back()->with('success', 'Buku komunitas berhasil dihapus dari sistem.');
    }
}
