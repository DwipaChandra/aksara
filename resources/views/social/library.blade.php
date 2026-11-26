<x-layouts.app>
    <x-slot:pageTitle>Perpustakaan Saya</x-slot:pageTitle>

    <div class="space-y-6">
        <x-page-hero
            eyebrow="Perpustakaan"
            title="Perpustakaan Pribadi"
            description="Koleksi buku tersimpan dan riwayat bacaan Anda."
            variant="library"
        />

        <!-- 2 Tabs: Disimpan (Bookmark) & Riwayat Terakhir Dibaca -->
        <div class="flex items-center gap-2 border-b border-[#E4E4E7]">
            <a href="{{ route('library', ['tab' => 'bookmarks']) }}" 
               class="px-4 py-2 text-[13px] font-semibold border-b-2 -mb-[1px] transition {{ $activeTab !== 'history' ? 'border-[#18181B] text-[#18181B]' : 'border-transparent text-[#71717A] hover:text-[#18181B]' }}">
                Disimpan ({{ $bookmarks->total() }})
            </a>
            <a href="{{ route('library', ['tab' => 'history']) }}" 
               class="px-4 py-2 text-[13px] font-semibold border-b-2 -mb-[1px] transition {{ $activeTab === 'history' ? 'border-[#18181B] text-[#18181B]' : 'border-transparent text-[#71717A] hover:text-[#18181B]' }}">
                Riwayat Baca ({{ $readingHistories->total() }})
            </a>
        </div>

        <!-- Tab 1: Bookmarks -->
        @if($activeTab !== 'history')
            @if($bookmarks->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @foreach($bookmarks as $book)
                        <div class="border border-[#E4E4E7] rounded-lg p-4 bg-white flex flex-col justify-between hover:border-zinc-400 transition">
                            <div class="flex gap-4 mb-4">
                                <!-- Thumbnail 2:3 -->
                                <a href="{{ route('books.show', $book->slug) }}" class="w-16 aspect-[2/3] shrink-0 overflow-hidden rounded border border-[#E4E4E7] bg-[#FAFAFA]">
                                    @if($book->cover_url)
                                        <img src="{{ $book->cover_url }}" alt="{{ $book->title }}" width="160" height="240" loading="lazy" decoding="async" fetchpriority="low" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full p-1 flex items-center justify-center text-[10px] text-center font-serif text-[#71717A] bg-zinc-100">
                                            Aksara
                                        </div>
                                    @endif
                                </a>

                                <div class="min-w-0 flex-1">
                                    <span class="text-[10px] font-semibold text-[#B45309] uppercase">{{ $book->category->name }}</span>
                                    <a href="{{ route('books.show', $book->slug) }}" class="block">
                                        <h3 class="text-[13px] font-bold text-[#18181B] leading-tight line-clamp-2 hover:underline">
                                            {{ $book->title }}
                                        </h3>
                                    </a>
                                    <p class="text-xs text-[#71717A] mt-1 truncate">
                                        {{ $book->author_name ?? $book->user->name }}
                                    </p>
                                </div>
                            </div>

                            <div class="pt-3 border-t border-[#E4E4E7] flex items-center justify-between text-xs">
                                <a href="{{ route('books.show', $book->slug) }}" class="font-semibold text-[#18181B] hover:underline">
                                    Buka Buku &rarr;
                                </a>

                                <form method="POST" action="{{ route('books.bookmark', $book->slug) }}">
                                    @csrf
                                    <button type="submit" class="p-1 text-[#71717A] hover:text-[#B91C1C] transition" title="Hapus dari perpustakaan">
                                        <x-icon name="trash" size="14" />
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="pt-4">
                    {{ $bookmarks->links() }}
                </div>
            @else
                <div class="text-center py-16 border border-[#E4E4E7] rounded-lg bg-[#FAFAFA] p-6">
                    <div class="text-[#71717A] mb-3 flex justify-center">
                        <x-icon name="bookmark" size="36" />
                    </div>
                    <h2 class="text-base font-semibold text-[#18181B]">Belum ada buku yang disimpan</h2>
                    <p class="text-xs text-[#71717A] mt-1 max-w-sm mx-auto">
                        Tandai buku favorit Anda untuk dibaca nanti dengan menekan tombol "Simpan ke Perpustakaan" pada halaman detail buku.
                    </p>
                    <a href="{{ route('home') }}" class="inline-block mt-4 text-xs font-semibold text-[#B45309] hover:underline">
                        Jelajahi Buku Sekarang &rarr;
                    </a>
                </div>
            @endif

        <!-- Tab 2: Reading History -->
        @else
            @if($readingHistories->count() > 0)
                <div class="border border-[#E4E4E7] rounded-lg divide-y divide-[#E4E4E7] bg-white overflow-hidden">
                    @foreach($readingHistories as $history)
                        <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-[#FAFAFA] transition">
                            <div class="flex items-center gap-4 min-w-0">
                                <a href="{{ route('books.show', $history->book->slug) }}" class="w-12 aspect-[2/3] shrink-0 overflow-hidden rounded border border-[#E4E4E7] bg-[#FAFAFA]">
                                    @if($history->book->cover_url)
                                        <img src="{{ $history->book->cover_url }}" alt="{{ $history->book->title }}" width="160" height="240" loading="lazy" decoding="async" fetchpriority="low" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full p-1 flex items-center justify-center text-[9px] text-center font-serif text-[#71717A] bg-zinc-100">
                                            Aksara
                                        </div>
                                    @endif
                                </a>

                                <div class="min-w-0">
                                    <div class="text-[11px] text-[#71717A]">{{ $history->book->category->name }} &bull; {{ $history->book->author_name ?? $history->book->user->name }}</div>
                                    <h3 class="text-sm font-bold text-[#18181B] truncate">
                                        <a href="{{ route('books.show', $history->book->slug) }}" class="hover:underline">
                                            {{ $history->book->title }}
                                        </a>
                                    </h3>
                                    <div class="text-xs text-[#B45309] font-medium mt-0.5">
                                        Terakhir dibaca: Bab {{ $history->chapter->chapter_number }} — {{ $history->chapter->title }}
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center justify-between sm:justify-end gap-3 shrink-0">
                                <span class="text-xs text-[#71717A]">
                                    {{ $history->updated_at->diffForHumans() }}
                                </span>

                                <a href="{{ route('reader.show', ['book' => $history->book->slug, 'chapter_number' => $history->chapter->chapter_number]) }}" 
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold bg-[#18181B] text-white rounded hover:bg-black transition">
                                    <span>Lanjutkan Bab {{ $history->chapter->chapter_number }}</span>
                                    <x-icon name="arrow-right" size="14" />
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="pt-4">
                    {{ $readingHistories->links() }}
                </div>
            @else
                <div class="text-center py-16 border border-[#E4E4E7] rounded-lg bg-[#FAFAFA] p-6">
                    <div class="text-[#71717A] mb-3 flex justify-center">
                        <x-icon name="clock" size="36" />
                    </div>
                    <h2 class="text-base font-semibold text-[#18181B]">Belum ada riwayat membaca</h2>
                    <p class="text-xs text-[#71717A] mt-1 max-w-sm mx-auto">
                        Ketika Anda membaca bab dari buku mana pun di Aksara, riwayat bacaan Anda akan dicatat otomatis di sini.
                    </p>
                    <a href="{{ route('home') }}" class="inline-block mt-4 text-xs font-semibold text-[#B45309] hover:underline">
                        Mulai Membaca Sekarang &rarr;
                    </a>
                </div>
            @endif
        @endif
    </div>
</x-layouts.app>
