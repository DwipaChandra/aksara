<x-layouts.reader :book="$book" :chapter="$chapter">
    <article class="space-y-8">
        <!-- Chapter Header -->
        <header class="border-b border-[#E4E4E7] pb-6 mb-8 not-italic">
            <div class="text-xs uppercase tracking-wider font-semibold font-sans text-[#B45309] mb-2">
                Bab {{ $chapter->chapter_number }} dari {{ $book->title }}
            </div>
            <h1 class="font-serif text-3xl sm:text-4xl font-bold tracking-tight text-inherit leading-tight">
                {{ $chapter->title }}
            </h1>
            <div class="flex items-center gap-2 mt-4 text-xs font-sans text-[#71717A]">
                <span>Ditulis oleh</span>
                <a href="{{ route('author.profile', $book->user->username) }}" class="font-medium text-inherit hover:underline">
                    {{ $book->user->name }}
                </a>
                <span>&bull;</span>
                <time datetime="{{ $chapter->created_at }}">{{ $chapter->created_at->translatedFormat('d F Y') }}</time>
            </div>
        </header>

        <!-- Chapter Content -->
        <div class="reader-content text-inherit leading-[1.8] space-y-6 whitespace-pre-line text-[18px]">
{{ $chapter->content }}
        </div>

        <!-- Chapter Navigation (Bawah) -->
        <nav class="pt-12 mt-12 border-t border-[#E4E4E7] not-italic font-sans">
            <div class="flex items-center justify-between gap-4">
                @if($previousChapter)
                    <a href="{{ route('reader.show', ['book' => $book->slug, 'chapter_number' => $previousChapter->chapter_number]) }}" 
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-md border border-[#E4E4E7] text-xs sm:text-[13px] font-medium text-inherit hover:bg-[#FAFAFA] transition">
                        <x-icon name="arrow-left" size="16" />
                        <span class="truncate">Bab {{ $previousChapter->chapter_number }}: {{ $previousChapter->title }}</span>
                    </a>
                @else
                    <div></div>
                @endif

                @if($nextChapter)
                    <a href="{{ route('reader.show', ['book' => $book->slug, 'chapter_number' => $nextChapter->chapter_number]) }}" 
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-md bg-[#18181B] text-white text-xs sm:text-[13px] font-semibold hover:bg-black transition ml-auto">
                        <span class="truncate">Bab {{ $nextChapter->chapter_number }}: {{ $nextChapter->title }}</span>
                        <x-icon name="arrow-right" size="16" />
                    </a>
                @else
                    <div class="text-right">
                        <span class="text-xs text-[#71717A] italic">Bab Terakhir</span>
                    </div>
                @endif
            </div>
        </nav>

        <!-- Komentar & Diskusi Bab -->
        <section class="pt-12 mt-10 border-t border-[#E4E4E7] not-italic font-sans space-y-6">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-bold text-inherit flex items-center gap-2">
                    <x-icon name="message-square" size="18" />
                    <span>Diskusi Bab ({{ $chapter->comments->count() }})</span>
                </h3>
            </div>

            <!-- Formulir Tambah Komentar -->
            @auth
                <form method="POST" action="{{ route('chapters.comment.store', $chapter->id) }}" class="space-y-3">
                    @csrf
                    <textarea name="body" 
                              rows="3" 
                              required
                              placeholder="Bagikan pandangan atau catatan refleksi Anda tentang bab ini..."
                              class="w-full px-3.5 py-2.5 text-[13px] bg-[#FAFAFA] border border-[#E4E4E7] rounded-md focus:bg-white focus:outline-none focus:border-[#18181B] text-[#18181B] transition"></textarea>
                    <div class="flex justify-end">
                        <button type="submit" class="px-4 py-2 bg-[#18181B] text-white text-xs font-semibold rounded hover:bg-black transition">
                            Kirim Komentar
                        </button>
                    </div>
                </form>
            @else
                <div class="p-4 rounded-md border border-[#E4E4E7] bg-[#FAFAFA] text-center text-xs text-[#71717A]">
                    Silakan <a href="{{ route('login') }}" class="font-semibold text-[#18181B] underline">Masuk</a> atau <a href="{{ route('register') }}" class="font-semibold text-[#18181B] underline">Daftar</a> untuk bergabung dalam diskusi.
                </div>
            @endauth

            <!-- Daftar Komentar -->
            @if($chapter->comments->count() > 0)
                <div class="space-y-4 pt-2">
                    @foreach($chapter->comments as $comment)
                        <div class="p-4 rounded-md border border-[#E4E4E7] bg-white flex flex-col justify-between">
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-full bg-[#18181B] text-white text-[10px] font-semibold flex items-center justify-center">
                                        {{ strtoupper(substr($comment->user->name, 0, 1)) }}
                                    </div>
                                    <a href="{{ route('author.profile', $comment->user->username) }}" class="text-xs font-semibold text-[#18181B] hover:underline">
                                        {{ $comment->user->name }}
                                    </a>
                                    <span class="text-[11px] text-[#71717A]">&bull;</span>
                                    <span class="text-[11px] text-[#71717A]">{{ $comment->created_at->diffForHumans() }}</span>
                                </div>

                                @auth
                                    @if(auth()->id() === $comment->user_id || auth()->user()->isAdmin())
                                        <form method="POST" action="{{ route('comments.destroy', $comment->id) }}" onsubmit="return confirm('Hapus komentar ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-[#71717A] hover:text-[#B91C1C] p-1 transition" title="Hapus">
                                                <x-icon name="trash" size="14" />
                                            </button>
                                        </form>
                                    @endif
                                @endauth
                            </div>
                            <p class="text-[13px] text-[#18181B] leading-relaxed whitespace-pre-line">
                                {{ $comment->body }}
                            </p>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </article>
</x-layouts.reader>
