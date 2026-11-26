@props(['book'])

<div class="group flex flex-col h-full bg-white transition hover:opacity-95">
    <!-- Cover Ratio 2:3 -->
    <a href="{{ route('books.show', $book->slug) }}" class="relative block w-full aspect-[2/3] overflow-hidden rounded border border-[#E4E4E7] bg-[#FAFAFA]">
        @if($book->cover_url)
            <img src="{{ $book->cover_url }}"
                 alt="{{ $book->title }}" 
                 width="600" height="900"
                 loading="lazy" decoding="async" fetchpriority="low"
                 class="w-full h-full object-cover group-hover:scale-[1.02] transition duration-300">
        @else
            <!-- Minimal Typography Cover Fallback -->
            <div class="w-full h-full p-4 flex flex-col justify-between border-t-2 border-t-[#B45309] bg-gradient-to-b from-[#FAFAFA] to-[#F4F4F5]">
                <div class="text-[10px] uppercase tracking-wider font-semibold text-[#71717A]">
                    {{ $book->category->name ?? 'Aksara' }}
                </div>
                <div class="my-auto text-center px-1">
                    <span class="font-serif font-bold text-[#18181B] text-sm sm:text-base line-clamp-3 leading-snug">
                        {{ $book->title }}
                    </span>
                </div>
                <div class="text-[11px] text-center text-[#71717A] truncate">
                    {{ $book->author_name ?? $book->user->name ?? 'Penulis' }}
                </div>
            </div>
        @endif

        @if($book->isOfficial())
            <span class="absolute top-2 right-2 text-[10px] font-semibold uppercase tracking-wider bg-[#18181B] text-white px-1.5 py-0.5 rounded shadow-sm">
                Resmi
            </span>
        @endif
    </a>

    <!-- Metadata & Info -->
    <div class="pt-3 flex flex-col flex-1">
        <div class="flex items-center justify-between text-[11px] text-[#71717A] mb-1">
            <span class="font-medium text-[#B45309] truncate max-w-[120px]">
                {{ $book->category->name ?? 'Umum' }}
            </span>
            <span class="shrink-0 text-[11px]">
                {{ ($book->published_chapters_count ?? $book->publishedChapters->count()) > 0 ? ($book->published_chapters_count ?? $book->publishedChapters->count()).' Bab' : 'Katalog' }}
            </span>
        </div>

        <a href="{{ route('books.show', $book->slug) }}" class="block">
            <h3 class="font-semibold text-[14px] sm:text-[15px] leading-snug text-[#18181B] line-clamp-2 group-hover:underline">
                {{ $book->title }}
            </h3>
        </a>

        <div class="mt-auto pt-2 flex items-center justify-between text-xs text-[#71717A]">
            @if($book->author_name)
                <span class="truncate max-w-[140px]" title="{{ $book->author_name }}">
                    {{ $book->author_name }}
                </span>
            @else
                <a href="{{ route('author.profile', $book->user->username) }}" class="hover:text-[#18181B] hover:underline truncate max-w-[140px]">
                    {{ $book->user->name }}
                </a>
            @endif
            <span class="text-[11px] text-[#71717A] shrink-0">
                {{ number_format($book->views_count, 0, ',', '.') }} baca
            </span>
        </div>
    </div>
</div>
