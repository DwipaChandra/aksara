<x-layouts.app>
    <x-slot:pageTitle>{{ $book->title }}</x-slot:pageTitle>

    <div class="max-w-4xl mx-auto space-y-10">
        <!-- Breadcrumb -->
        <nav class="text-xs text-[#71717A] flex items-center gap-1.5 font-medium">
            <a href="{{ route('home') }}" class="hover:text-[#18181B]">Home</a>
            <span>/</span>
            <a href="{{ route('home', ['category' => $book->category->slug]) }}" class="hover:text-[#18181B]">{{ $book->category->name }}</a>
            <span>/</span>
            <span class="text-[#18181B] truncate">{{ $book->title }}</span>
        </nav>

        <!-- Book Header Card (Flat, 1px border) -->
        <div class="border border-[#E4E4E7] rounded-lg p-6 sm:p-8 bg-white flex flex-col md:flex-row gap-8">
            <!-- Cover 2:3 -->
            <div class="w-full md:w-[220px] shrink-0">
                <div class="w-full aspect-[2/3] overflow-hidden rounded border border-[#E4E4E7] bg-[#FAFAFA] relative">
                    @if($book->cover_url)
                        <img src="{{ $book->cover_url }}" alt="{{ $book->title }}" width="600" height="900" loading="eager" decoding="async" fetchpriority="high" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full p-6 flex flex-col justify-between border-t-4 border-t-[#B45309] bg-gradient-to-b from-[#FAFAFA] to-[#F4F4F5]">
                            <div class="text-xs uppercase tracking-wider font-semibold text-[#71717A]">
                                {{ $book->category->name }}
                            </div>
                            <div class="my-auto text-center">
                                <h2 class="font-serif font-bold text-[#18181B] text-lg leading-snug">
                                    {{ $book->title }}
                                </h2>
                            </div>
                            <div class="text-xs text-center text-[#71717A]">
                                {{ $book->author_name ?? $book->user->name }}
                            </div>
                        </div>
                    @endif

                    @if($book->isOfficial())
                        <span class="absolute top-2.5 right-2.5 text-[10px] font-semibold uppercase tracking-wider bg-[#18181B] text-white px-2 py-0.5 rounded">
                            Resmi
                        </span>
                    @endif
                </div>
            </div>

            <!-- Book Info & Actions -->
            <div class="flex-1 flex flex-col justify-between">
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-2">
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-[#F4F4F5] text-[#18181B]">
                            {{ $book->category->name }}
                        </span>
                        <span class="text-xs text-[#71717A]">&bull;</span>
                        <span class="text-xs font-mono text-[#71717A]">{{ $book->book_code }}</span>
                        <span class="text-xs text-[#71717A]">&bull;</span>
                        <span class="text-xs text-[#71717A]">{{ number_format($book->views_count, 0, ',', '.') }} kali dibaca</span>
                    </div>

                    <h1 class="font-serif text-2xl sm:text-3xl font-bold tracking-tight text-[#18181B] mb-3 leading-snug">
                        {{ $book->title }}
                    </h1>

                    <!-- Author section -->
                    <div class="flex items-center gap-3 py-3 border-y border-[#E4E4E7] mb-4">
                        @if($book->author_name)
                            <div class="flex items-center gap-2.5">
                                <div class="w-9 h-9 rounded-full bg-[#18181B] text-white text-xs font-semibold flex items-center justify-center shrink-0">
                                    {{ strtoupper(substr($book->author_name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="text-xs font-semibold text-[#18181B]">{{ $book->author_name }}</div>
                                    <div class="text-[11px] text-[#71717A]">Penulis Buku</div>
                                </div>
                            </div>
                        @else
                            <a href="{{ route('author.profile', $book->user->username) }}" class="flex items-center gap-2.5 group">
                                <div class="w-9 h-9 rounded-full bg-[#18181B] text-white text-xs font-semibold flex items-center justify-center shrink-0">
                                    {{ strtoupper(substr($book->user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="text-xs font-semibold text-[#18181B] group-hover:underline">{{ $book->user->name }}</div>
                                    <div class="text-[11px] text-[#71717A]">@<span>{{ $book->user->username }}</span></div>
                                </div>
                            </a>

                            @auth
                                @if(auth()->id() !== $book->user_id)
                                    <form method="POST" action="{{ route('author.follow', $book->user->username) }}" class="ml-auto">
                                        @csrf
                                        <button type="submit" class="px-3 py-1 text-xs font-medium rounded border transition {{ $isFollowingAuthor ? 'border-[#E4E4E7] text-[#71717A] hover:border-red-300 hover:text-[#B91C1C]' : 'bg-[#18181B] text-white hover:bg-black' }}">
                                            {{ $isFollowingAuthor ? 'Mengikuti' : '+ Ikuti Penulis' }}
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('account') }}" class="ml-auto px-3 py-1 text-xs font-medium rounded border border-[#E4E4E7] text-[#71717A] hover:bg-[#FAFAFA]">
                                        Edit Profil Anda
                                    </a>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="ml-auto px-3 py-1 text-xs font-medium rounded bg-[#18181B] text-white hover:bg-black">
                                    + Ikuti Penulis
                                </a>
                            @endauth
                        @endif
                    </div>

                    <!-- Synopsis -->
                    <div class="text-[14px] text-[#18181B] leading-relaxed whitespace-pre-line mb-6 font-sans">
                        {{ $book->synopsis }}
                    </div>
                </div>

                <!-- Action Buttons: Mulai / Lanjutkan Baca & Bookmark -->
                <div class="pt-4 border-t border-[#E4E4E7] flex flex-wrap items-center gap-3">
                    @if($chapters->count() > 0)
                        @php
                            $targetChapter = $lastReadChapter ?? $chapters->first();
                        @endphp
                        <a href="{{ route('reader.show', ['book' => $book->slug, 'chapter_number' => $targetChapter->chapter_number]) }}" 
                           class="inline-flex items-center gap-2 px-5 py-2.5 text-xs sm:text-[13px] font-semibold text-white bg-[#18181B] rounded-md hover:bg-black transition">
                            <x-icon name="book-open" size="16" />
                            <span>
                                @if($lastReadChapter)
                                    Lanjutkan Bab {{ $lastReadChapter->chapter_number }}
                                @else
                                    Mulai Baca (Bab 1)
                                @endif
                            </span>
                        </a>
                    @else
                        <button disabled class="px-5 py-2.5 text-xs sm:text-[13px] font-semibold text-[#71717A] bg-zinc-100 rounded-md cursor-not-allowed">
                            {{ $book->author_name ? 'Teks Lengkap Belum Tersedia di Aksara' : 'Belum Ada Bab Terbit' }}
                        </button>
                    @endif

                    @auth
                        <form method="POST" action="{{ route('books.bookmark', $book->slug) }}">
                            @csrf
                            <button type="submit" 
                                    class="inline-flex items-center gap-2 px-4 py-2.5 text-xs sm:text-[13px] font-medium rounded-md border transition {{ $isBookmarked ? 'bg-amber-50 text-[#B45309] border-amber-300' : 'border-[#E4E4E7] text-[#18181B] hover:bg-[#FAFAFA]' }}">
                                <x-icon name="{{ $isBookmarked ? 'bookmark-fill' : 'bookmark' }}" size="16" />
                                <span>{{ $isBookmarked ? 'Tersimpan di Perpustakaan' : 'Simpan ke Perpustakaan' }}</span>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" 
                           class="inline-flex items-center gap-2 px-4 py-2.5 text-xs sm:text-[13px] font-medium rounded-md border border-[#E4E4E7] text-[#18181B] hover:bg-[#FAFAFA]">
                            <x-icon name="bookmark" size="16" />
                            <span>Simpan ke Perpustakaan</span>
                        </a>
                    @endauth

                    @auth
                        @if(auth()->id() === $book->user_id)
                            <a href="{{ route('studio.chapters.index', $book->slug) }}" class="ml-auto inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold rounded border border-[#E4E4E7] hover:bg-[#FAFAFA]">
                                <x-icon name="edit" size="14" />
                                <span>Kelola Karya Ini</span>
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>

        <!-- Daftar Bab -->
        <div class="space-y-4">
            <div class="flex items-center justify-between border-b border-[#E4E4E7] pb-3">
                <h2 class="text-base font-bold text-[#18181B] flex items-center gap-2">
                    <x-icon name="list" size="18" />
                    <span>Daftar Bab ({{ $chapters->count() }} Bab)</span>
                </h2>
                <span class="text-xs text-[#71717A]">Urutan membaca dari awal</span>
            </div>

            @if($chapters->count() > 0)
                <div class="border border-[#E4E4E7] rounded-lg divide-y divide-[#E4E4E7] bg-white overflow-hidden">
                    @foreach($chapters as $ch)
                        <a href="{{ route('reader.show', ['book' => $book->slug, 'chapter_number' => $ch->chapter_number]) }}" 
                           class="flex items-center justify-between p-4 hover:bg-[#FAFAFA] transition group">
                            <div class="flex items-center gap-4 min-w-0">
                                <span class="font-mono text-xs font-semibold text-[#71717A] w-12 shrink-0">
                                    Bab {{ $ch->chapter_number }}
                                </span>
                                <div class="min-w-0">
                                    <h3 class="text-[14px] font-medium text-[#18181B] truncate group-hover:underline">
                                        {{ $ch->title }}
                                    </h3>
                                    <div class="text-[11px] text-[#71717A] mt-0.5">
                                        {{ $ch->created_at->diffForHumans() }}
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center gap-3 shrink-0">
                                @if(! $ch->isPublished())
                                    <span class="text-[10px] font-semibold uppercase px-2 py-0.5 rounded bg-zinc-100 text-zinc-600">
                                        Draft
                                    </span>
                                @endif
                                <span class="text-xs text-[#71717A] group-hover:text-[#18181B] flex items-center gap-1 font-medium">
                                    <span>Baca</span>
                                    <x-icon name="chevron-right" size="14" />
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="text-center py-10 border border-[#E4E4E5] rounded-lg bg-[#FAFAFA] text-xs text-[#71717A]">
                    {{ $book->author_name ? 'Buku ini tersedia sebagai katalog. Teks lengkap tidak disediakan oleh Aksara.' : 'Belum ada bab yang dipublikasikan pada buku ini.' }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>
