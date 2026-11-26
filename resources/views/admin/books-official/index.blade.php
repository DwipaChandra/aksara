<x-layouts.admin>
    <x-slot:title>Buku Admin</x-slot:title>
    <x-slot:breadcrumb>Buku Admin (Resmi)</x-slot:breadcrumb>

    <x-slot:actionButton>
        <a href="{{ route('admin.books-official.create') }}" 
           class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold bg-[#18181B] text-white rounded-md hover:bg-black transition">
            <x-icon name="plus" size="14" />
            <span>+ Tambah Buku Admin</span>
        </a>
    </x-slot:actionButton>

    <div class="space-y-6">
        <x-page-hero eyebrow="Admin / Buku Resmi" title="Katalog Buku Resmi"
                     description="Kelola metadata, status terbit, dan bab untuk koleksi resmi Aksara."
                     variant="official" compact />

        <!-- Toolbar Atas (PRD A-02) -->
        <div class="border border-[#E4E4E7] rounded-lg p-4 bg-white flex flex-col md:flex-row items-center justify-between gap-3">
            <form action="{{ route('admin.books-official.index') }}" method="GET" class="w-full flex flex-col sm:flex-row items-center gap-3">
                <!-- Search Input -->
                <div class="relative w-full sm:w-72">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#71717A]">
                        <x-icon name="search" size="15" />
                    </span>
                    <input type="text" 
                           name="q" 
                           value="{{ $search }}" 
                           placeholder="Cari judul atau kode ADM-xxx..."
                           class="w-full pl-9 pr-3 py-2 text-xs bg-[#FAFAFA] border border-[#E4E4E7] rounded-md focus:bg-white focus:outline-none focus:border-[#18181B] transition">
                </div>

                <!-- Category Filter -->
                <select name="category" class="w-full sm:w-auto px-3 py-2 text-xs bg-[#FAFAFA] border border-[#E4E4E7] rounded-md focus:bg-white focus:outline-none focus:border-[#18181B] transition">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ (string)$categoryId === (string)$cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>

                <!-- Status Filter -->
                <select name="status" class="w-full sm:w-auto px-3 py-2 text-xs bg-[#FAFAFA] border border-[#E4E4E7] rounded-md focus:bg-white focus:outline-none focus:border-[#18181B] transition">
                    <option value="all">Semua Status</option>
                    <option value="published" {{ $status === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ $status === 'draft' ? 'selected' : '' }}>Draft</option>
                </select>

                <button type="submit" class="w-full sm:w-auto px-4 py-2 bg-[#18181B] text-white text-xs font-semibold rounded-md hover:bg-black transition">
                    Filter
                </button>

                @if($search || $categoryId || ($status && $status !== 'all'))
                    <a href="{{ route('admin.books-official.index') }}" class="text-xs text-[#B45309] hover:underline font-medium">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <!-- Tabel Data (PRD A-02: Struktur Kolom Spesifik) -->
        <div class="border border-[#E4E4E7] rounded-lg overflow-x-auto bg-white">
            <table class="w-full text-left border-collapse text-[13px]">
                <thead>
                    <tr class="border-b border-[#E4E4E7] bg-[#FAFAFA] text-[11px] font-semibold text-[#71717A] uppercase tracking-wider">
                        <th class="py-3 px-4 w-28">Kode</th>
                        <th class="py-3 px-4">Info Buku</th>
                        <th class="py-3 px-4">Kategori</th>
                        <th class="py-3 px-4 text-center">Bab</th>
                        <th class="py-3 px-4 text-right">Dibaca</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E4E4E7]">
                    @forelse($books as $book)
                        <tr class="hover:bg-[#FAFAFA] transition">
                            <!-- Kode (Font Monospace) -->
                            <td class="py-3 px-4 font-mono font-semibold text-xs text-[#18181B]">
                                {{ $book->book_code }}
                            </td>

                            <!-- Info Buku (Thumbnail 36x50 + Judul + Penulis) -->
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-[36px] h-[50px] shrink-0 rounded overflow-hidden border border-[#E4E4E7] bg-zinc-100">
                                        @if($book->cover_url)
                                            <img src="{{ $book->cover_url }}" alt="{{ $book->title }}" width="120" height="180" loading="lazy" decoding="async" fetchpriority="low" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-[9px] font-serif text-[#71717A]">
                                                ADM
                                            </div>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <a href="{{ route('books.show', $book->slug) }}" target="_blank" class="font-bold text-[#18181B] hover:underline truncate block max-w-sm">
                                            {{ $book->title }}
                                        </a>
                                        <div class="text-[11px] text-[#71717A]">
                                            {{ $book->user->name }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- Kategori -->
                            <td class="py-3 px-4 text-[#71717A]">
                                {{ $book->category->name }}
                            </td>

                            <!-- Bab -->
                            <td class="py-3 px-4 text-center font-medium text-[#18181B]">
                                {{ $book->published_chapters_count }} Bab
                            </td>

                            <!-- Dibaca (Rata kanan, format ribuan) -->
                            <td class="py-3 px-4 text-right font-mono font-bold text-[#18181B]">
                                {{ number_format($book->views_count, 0, ',', '.') }}
                            </td>

                            <!-- Status Pill Badge -->
                            <td class="py-3 px-4 text-center">
                                @if($book->isPublished())
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#F0FDF4] text-[#15803D] border border-green-200">
                                        Published
                                    </span>
                                @else
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#F4F4F5] text-[#52525B] border border-zinc-200">
                                        Draft
                                    </span>
                                @endif
                            </td>

                            <!-- Aksi (3 Tombol Ikon SVG: Kelola Bab, Edit, Hapus) -->
                            <td class="py-3 px-4 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('admin.books-official.chapters.index', $book->slug) }}" 
                                       class="p-1.5 rounded hover:bg-zinc-100 text-[#71717A] hover:text-[#18181B] transition" 
                                       title="Kelola Bab">
                                        <x-icon name="list" size="16" />
                                    </a>

                                    <a href="{{ route('admin.books-official.edit', $book->slug) }}" 
                                       class="p-1.5 rounded hover:bg-zinc-100 text-[#71717A] hover:text-[#18181B] transition" 
                                       title="Edit Buku">
                                        <x-icon name="edit" size="16" />
                                    </a>

                                    <form method="POST" action="{{ route('admin.books-official.destroy', $book->slug) }}" onsubmit="return confirm('Hapus buku resmi ini secara permanen?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="p-1.5 rounded hover:bg-red-50 text-[#71717A] hover:text-[#B91C1C] transition" 
                                                title="Hapus Buku">
                                            <x-icon name="trash" size="16" />
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-xs text-[#71717A]">
                                Tidak ada data buku resmi yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pt-2">
            {{ $books->links() }}
        </div>
    </div>
</x-layouts.admin>
