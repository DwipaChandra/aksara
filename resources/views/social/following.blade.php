<x-layouts.app>
    <x-slot:pageTitle>Linimasa Following</x-slot:pageTitle>

    <div class="max-w-3xl mx-auto space-y-6">
        <x-page-hero
            eyebrow="Komunitas"
            title="Pembaruan dari Penulis Diikuti"
            description="Anda sedang mengikuti {{ $followingCount }} penulis di Aksara. Lihat karya dan bab terbaru mereka di sini."
            variant="following"
        />

        @if($timeline->count() > 0)
            <div class="space-y-4">
                @foreach($timeline as $chapter)
                    <article class="p-5 border border-[#E4E4E7] rounded-lg bg-white hover:border-zinc-400 transition space-y-3">
                        <!-- Feed Meta -->
                        <div class="flex items-center justify-between text-xs">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('author.profile', $chapter->book->user->username) }}" class="font-semibold text-[#18181B] hover:underline">
                                    {{ $chapter->book->user->name }}
                                </a>
                                <span class="text-[#71717A]">menerbitkan bab baru pada</span>
                                <a href="{{ route('books.show', $chapter->book->slug) }}" class="font-medium text-[#B45309] hover:underline">
                                    {{ $chapter->book->title }}
                                </a>
                            </div>
                            <span class="text-[11px] text-[#71717A] shrink-0">
                                {{ $chapter->created_at->diffForHumans() }}
                            </span>
                        </div>

                        <!-- Chapter Title & Snippet -->
                        <div>
                            <h2 class="text-base font-bold text-[#18181B] mb-1">
                                Bab {{ $chapter->chapter_number }}: {{ $chapter->title }}
                            </h2>
                            <p class="text-[13px] text-[#71717A] line-clamp-2 leading-relaxed">
                                {{ Str::limit(strip_tags($chapter->content), 240) }}
                            </p>
                        </div>

                        <!-- Action -->
                        <div class="pt-2 flex items-center justify-between">
                            <span class="text-[11px] px-2 py-0.5 rounded bg-[#F4F4F5] text-[#71717A]">
                                {{ $chapter->book->category->name }}
                            </span>

                            <a href="{{ route('reader.show', ['book' => $chapter->book->slug, 'chapter_number' => $chapter->chapter_number]) }}" 
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded bg-[#18181B] text-white hover:bg-black transition">
                                <span>Lanjut Baca</span>
                                <x-icon name="arrow-right" size="14" />
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="pt-4">
                {{ $timeline->links() }}
            </div>
        @else
            <!-- Empty State (PRD F-02) -->
            <div class="text-center py-16 border border-[#E4E4E7] rounded-lg bg-[#FAFAFA] p-8">
                <div class="text-[#71717A] mb-3 flex justify-center">
                    <x-icon name="following" size="40" />
                </div>
                <h2 class="text-base font-semibold text-[#18181B]">Belum ada penulis yang diikuti</h2>
                <p class="text-xs text-[#71717A] mt-1 max-w-sm mx-auto">
                    Ikuti penulis-penulis berbakat di platform ini untuk mendapatkan pemberitahuan kronologis setiap kali mereka merilis bab baru.
                </p>
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 mt-5 px-4 py-2 text-xs font-semibold bg-[#18181B] text-white rounded hover:bg-black transition">
                    <x-icon name="home" size="14" />
                    <span>Jelajahi Penulis & Buku di Home</span>
                </a>
            </div>
        @endif
    </div>
</x-layouts.app>
