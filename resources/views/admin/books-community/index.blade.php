<x-layouts.admin>
    <x-slot:title>Buku Pengguna & Moderasi</x-slot:title>
    <x-slot:breadcrumb>Buku Pengguna (Komunitas)</x-slot:breadcrumb>

    <div class="space-y-6">
        <x-page-hero eyebrow="Admin / Komunitas" title="Buku Pengguna & Moderasi"
                     description="Tinjau karya komunitas dan kelola status publikasinya."
                     variant="community" compact />

        <!-- Toolbar Atas (PRD A-03) -->
        <div class="border border-[#E4E4E7] rounded-lg p-4 bg-white flex flex-col md:flex-row items-center justify-between gap-3">
            <form action="{{ route('admin.books-community.index') }}" method="GET" class="w-full flex flex-col sm:flex-row items-center gap-3">
                <!-- Search Input -->
                <div class="relative w-full sm:w-80">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#71717A]">
                        <x-icon name="search" size="15" />
                    </span>
                    <input type="text" 
                           name="q" 
                           value="{{ $search }}" 
                           placeholder="Cari judul, kode, atau nama/email penulis..."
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
                    <option value="suspended" {{ $status === 'suspended' ? 'selected' : '' }}>Suspended</option>
                </select>

                <button type="submit" class="w-full sm:w-auto px-4 py-2 bg-[#18181B] text-white text-xs font-semibold rounded-md hover:bg-black transition">
                    Filter
                </button>

                @if($search || $categoryId || ($status && $status !== 'all'))
                    <a href="{{ route('admin.books-community.index') }}" class="text-xs text-[#B45309] hover:underline font-medium">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <!-- Tabel Komunitas & Moderasi -->
        <div class="border border-[#E4E4E7] rounded-lg overflow-x-auto bg-white">
            <table class="w-full text-left border-collapse text-[13px]">
                <thead>
                    <tr class="border-b border-[#E4E4E7] bg-[#FAFAFA] text-[11px] font-semibold text-[#71717A] uppercase tracking-wider">
                        <th class="py-3 px-4 w-28">Kode</th>
                        <th class="py-3 px-4">Info Buku</th>
                        <th class="py-3 px-4">Penulis</th>
                        <th class="py-3 px-4">Kategori</th>
                        <th class="py-3 px-4 text-center">Bab</th>
                        <th class="py-3 px-4 text-right">Dibaca</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4 text-right">Moderasi / Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E4E4E7]">
                    @forelse($books as $book)
                        <tr class="hover:bg-[#FAFAFA] transition">
                            <!-- Kode -->
                            <td class="py-3 px-4 font-mono font-semibold text-xs text-[#18181B]">
                                {{ $book->book_code }}
                            </td>

                            <!-- Info Buku -->
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-[36px] h-[50px] shrink-0 rounded overflow-hidden border border-[#E4E4E7] bg-zinc-100">
                                        @if($book->cover_url)
                                            <img src="{{ $book->cover_url }}" alt="{{ $book->title }}" width="120" height="180" loading="lazy" decoding="async" fetchpriority="low" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-[9px] font-serif text-[#71717A]">
                                                {{ substr($book->title, 0, 1) }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <a href="{{ route('books.show', $book->slug) }}" target="_blank" class="font-bold text-[#18181B] hover:underline truncate block max-w-xs">
                                            {{ $book->title }}
                                        </a>
                                        <div class="text-[11px] text-[#71717A] line-clamp-1">
                                            {{ Str::limit($book->synopsis, 60) }}
                                        </div>
                                        @if($book->isSuspended())
                                            <div class="text-[11px] text-[#B91C1C] font-medium mt-0.5">
                                                Alasan: {{ $book->suspend_reason }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <!-- Penulis -->
                            <td class="py-3 px-4">
                                <a href="{{ route('author.profile', $book->user->username) }}" target="_blank" class="font-medium text-[#18181B] hover:underline block truncate max-w-[120px]">
                                    {{ $book->user->name }}
                                </a>
                                <span class="text-[11px] text-[#71717A]">@<span>{{ $book->user->username }}</span></span>
                            </td>

                            <!-- Kategori -->
                            <td class="py-3 px-4 text-[#71717A]">
                                {{ $book->category->name }}
                            </td>

                            <!-- Bab -->
                            <td class="py-3 px-4 text-center font-medium text-[#18181B]">
                                {{ $book->published_chapters_count }} Bab
                            </td>

                            <!-- Dibaca -->
                            <td class="py-3 px-4 text-right font-mono font-bold text-[#18181B]">
                                {{ number_format($book->views_count, 0, ',', '.') }}
                            </td>

                            <!-- Status -->
                            <td class="py-3 px-4 text-center">
                                @if($book->isPublished())
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#F0FDF4] text-[#15803D] border border-green-200">
                                        Published
                                    </span>
                                @elseif($book->isSuspended())
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#FEF2F2] text-[#B91C1C] border border-red-200">
                                        Suspended
                                    </span>
                                @else
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#F4F4F5] text-[#52525B] border border-zinc-200">
                                        Draft
                                    </span>
                                @endif
                            </td>

                            <!-- Aksi Moderasi -->
                            <td class="py-3 px-4 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <!-- Pratinjau (SVG Eye) -->
                                    <a href="{{ route('books.show', $book->slug) }}" 
                                       target="_blank" 
                                       class="p-1.5 rounded hover:bg-zinc-100 text-[#71717A] hover:text-[#18181B] transition" 
                                       title="Pratinjau Buku">
                                        <x-icon name="eye" size="16" />
                                    </a>

                                    @if($book->isSuspended())
                                        <!-- Restore / Buka Pembekuan -->
                                        <form method="POST" action="{{ route('admin.books-community.restore', $book->slug) }}" onsubmit="return confirm('Pulihkan status buku ini kembali ke Published?');" class="inline">
                                            @csrf
                                            <button type="submit" 
                                                    class="p-1.5 rounded hover:bg-green-50 text-green-700 transition" 
                                                    title="Pulihkan Publikasi (Restore)">
                                                <x-icon name="check" size="16" />
                                            </button>
                                        </form>
                                    @else
                                        <!-- Tombol Pemicu Modal Suspend (SVG Shield) -->
                                        <button type="button" 
                                                onclick="openSuspendModal('{{ $book->slug }}', '{{ addslashes($book->title) }}')"
                                                class="p-1.5 rounded hover:bg-red-50 text-[#71717A] hover:text-[#B91C1C] transition" 
                                                title="Bekukan Buku (Suspend)">
                                            <x-icon name="shield" size="16" />
                                        </button>
                                    @endif

                                    <!-- Hapus Buku (SVG Trash) -->
                                    <form method="POST" action="{{ route('admin.books-community.destroy', $book->slug) }}" onsubmit="return confirm('Hapus permanen buku pengguna ini dari platform?');" class="inline">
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
                            <td colspan="8" class="py-8 text-center text-xs text-[#71717A]">
                                Tidak ada data buku pengguna yang sesuai.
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

    <!-- Modal Moderasi Suspend -->
    <div id="suspendModal" class="fixed inset-0 bg-black/40 z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-lg border border-[#E4E4E7] w-full max-w-md p-6 space-y-4 shadow-lg">
            <div class="flex items-center justify-between border-b border-[#E4E4E7] pb-3">
                <div class="flex items-center gap-2 text-[#B91C1C]">
                    <x-icon name="shield" size="18" />
                    <h3 class="text-sm font-bold text-[#18181B]">Bekukan Buku (Suspend)</h3>
                </div>
                <button type="button" onclick="closeSuspendModal()" class="text-[#71717A] hover:text-[#18181B]">
                    <x-icon name="x" size="18" />
                </button>
            </div>

            <p class="text-xs text-[#71717A]">
                Buku "<strong id="suspendBookTitle" class="text-[#18181B]"></strong>" akan disembunyikan dari publik. Penulis akan melihat catatan alasan pembekuan pada Studio mereka.
            </p>

            <form id="suspendForm" method="POST" action="" class="space-y-4">
                @csrf
                <div>
                    <label for="suspend_reason" class="block text-xs font-semibold text-[#18181B] mb-1.5">
                        Alasan Pembekuan Konten <span class="text-[#B91C1C]">*</span>
                    </label>
                    <textarea id="suspend_reason" 
                              name="suspend_reason" 
                              rows="3" 
                              required 
                              placeholder="Contoh: Mengandung plagiarisme, pelanggaran hak cipta, atau ujaran kebencian..."
                              class="w-full px-3 py-2 text-xs bg-[#FAFAFA] border border-[#E4E4E7] rounded-md focus:bg-white focus:outline-none focus:border-[#B91C1C] transition"></textarea>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" onclick="closeSuspendModal()" class="px-3.5 py-1.5 border border-[#E4E4E7] text-xs font-medium rounded hover:bg-[#FAFAFA]">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-1.5 bg-[#B91C1C] text-white text-xs font-semibold rounded hover:bg-red-800 transition">
                        Bekukan Buku Ini
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openSuspendModal(slug, title) {
            document.getElementById('suspendBookTitle').textContent = title;
            document.getElementById('suspendForm').action = '/admin/books-community/' + slug + '/suspend';
            document.getElementById('suspendModal').classList.remove('hidden');
        }

        function closeSuspendModal() {
            document.getElementById('suspendModal').classList.add('hidden');
            document.getElementById('suspend_reason').value = '';
        }
    </script>
</x-layouts.admin>
