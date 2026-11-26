<x-layouts.app>
    <x-slot:pageTitle>Pencarian: {{ $query ?: 'Semua Buku' }}</x-slot:pageTitle>

    <div class="space-y-6">
        <x-page-hero
            eyebrow="Pencarian"
            title="Pencarian Buku & Penulis"
            description="Temukan buku dan penulis berdasarkan judul, sinopsis, nama, atau kategori."
            variant="search"
        >
            <form action="{{ route('search') }}" method="GET" class="flex flex-col sm:flex-row gap-3 text-left">
                <div class="relative flex-1">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#71717A]">
                        <x-icon name="search" size="16" />
                    </span>
                    <input type="text" 
                           name="q" 
                           value="{{ $query }}"
                           placeholder="Cari berdasarkan judul buku, sinopsis, atau nama penulis..."
                           class="w-full pl-9 pr-4 py-2.5 text-[13px] bg-[#FAFAFA] border border-[#E4E4E7] rounded-md focus:bg-white focus:outline-none focus:border-[#18181B] transition">
                </div>

                <select name="category" class="px-3 py-2.5 text-[13px] bg-[#FAFAFA] border border-[#E4E4E7] rounded-md focus:bg-white focus:outline-none focus:border-[#18181B] transition">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ (string)$categoryId === (string)$cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="px-5 py-2.5 bg-[#18181B] text-white text-[13px] font-semibold rounded-md hover:bg-black transition">
                    Cari
                </button>
            </form>
        </x-page-hero>

        <!-- Results Info -->
        <div class="flex items-center justify-between text-xs text-[#71717A]">
            <span>
                Ditemukan <strong class="text-[#18181B]">{{ $books->total() }}</strong> buku
                @if($query) untuk kata kunci "<strong class="text-[#18181B]">{{ $query }}</strong>"@endif
            </span>
        </div>

        @if($books->count() > 0)
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-4 gap-x-5 gap-y-8">
                @foreach($books as $book)
                    <x-book-card :book="$book" />
                @endforeach
            </div>

            <div class="pt-6">
                {{ $books->links() }}
            </div>
        @else
            <div class="text-center py-16 border border-[#E4E4E7] rounded-lg bg-[#FAFAFA] p-6">
                <div class="text-[#71717A] mb-3 flex justify-center">
                    <x-icon name="search" size="32" />
                </div>
                <h3 class="text-sm font-semibold text-[#18181B]">Tidak ada buku yang cocok</h3>
                <p class="text-xs text-[#71717A] mt-1 max-w-sm mx-auto">
                    Coba gunakan kata kunci yang lebih umum, periksa ejaan, atau jelajahi koleksi kami di halaman beranda.
                </p>
                <a href="{{ route('home') }}" class="inline-block mt-4 text-xs font-semibold text-[#B45309] hover:underline">
                    Kembali ke Beranda &rarr;
                </a>
            </div>
        @endif
    </div>
</x-layouts.app>
