<x-layouts.app>
    <x-slot:pageTitle>{{ $author->name }} (@<span>{{ $author->username }}</span>)</x-slot:pageTitle>

    <div class="max-w-4xl mx-auto space-y-8">
        <!-- Author Profile Card (Flat, 1px hairline border) -->
        <div class="border border-[#E4E4E7] rounded-lg p-6 sm:p-8 bg-white flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
            <div class="flex items-start gap-4 sm:gap-5">
                <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-[#18181B] text-white text-xl sm:text-2xl font-bold flex items-center justify-center shrink-0">
                    {{ strtoupper(substr($author->name, 0, 1)) }}
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-bold text-[#18181B]">{{ $author->name }}</h1>
                    <div class="text-xs sm:text-[13px] text-[#71717A] mt-0.5">@<span>{{ $author->username }}</span></div>

                    @if($author->bio)
                        <p class="text-[13px] text-[#18181B] mt-3 max-w-xl leading-relaxed">
                            {{ $author->bio }}
                        </p>
                    @endif

                    <!-- Stats -->
                    <div class="flex items-center gap-6 mt-4 text-xs">
                        <div>
                            <strong class="font-bold text-[#18181B]">{{ $publishedBooksCount }}</strong>
                            <span class="text-[#71717A]">Buku Terbit</span>
                        </div>
                        <div>
                            <strong class="font-bold text-[#18181B]">{{ $followersCount }}</strong>
                            <span class="text-[#71717A]">Pengikut</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Follow / Action Button (Self-Follow Protection PRD 6.3) -->
            <div class="shrink-0 w-full sm:w-auto">
                @if($isSelf)
                    <a href="{{ route('account') }}" class="block w-full sm:w-auto text-center px-4 py-2 text-xs font-semibold rounded border border-[#E4E4E7] text-[#18181B] hover:bg-[#FAFAFA] transition">
                        Edit Profil Saya
                    </a>
                @elseif(Auth::check())
                    <form method="POST" action="{{ route('author.follow', $author->username) }}">
                        @csrf
                        <button type="submit" class="w-full sm:w-auto px-5 py-2 text-xs font-semibold rounded transition {{ $isFollowing ? 'border border-[#E4E4E7] text-[#71717A] hover:border-red-300 hover:text-[#B91C1C]' : 'bg-[#18181B] text-white hover:bg-black' }}">
                            {{ $isFollowing ? 'Mengikuti' : '+ Ikuti Penulis' }}
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block w-full sm:w-auto text-center px-5 py-2 text-xs font-semibold bg-[#18181B] text-white rounded hover:bg-black transition">
                        + Ikuti Penulis
                    </a>
                @endif
            </div>
        </div>

        <!-- Published Books Section -->
        <div class="space-y-4">
            <div class="border-b border-[#E4E4E7] pb-3 flex items-center justify-between">
                <h2 class="text-base font-bold text-[#18181B]">Buku Karya {{ $author->name }}</h2>
                <span class="text-xs text-[#71717A]">{{ $publishedBooks->total() }} karya terbit</span>
            </div>

            @if($publishedBooks->count() > 0)
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-6">
                    @foreach($publishedBooks as $book)
                        <x-book-card :book="$book" />
                    @endforeach
                </div>

                <div class="pt-4">
                    {{ $publishedBooks->links() }}
                </div>
            @else
                <div class="text-center py-12 border border-[#E4E4E7] rounded-lg bg-[#FAFAFA] p-6 text-xs text-[#71717A]">
                    Penulis belum mempublikasikan buku.
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>
