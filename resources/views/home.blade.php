<x-layouts.app>
    <x-slot:pageTitle>Eksplorasi Buku</x-slot:pageTitle>

    <div class="space-y-10">
        <x-page-hero
            eyebrow="Home"
            title="Membaca Lebih Jernih, Menulis Lebih Berani."
            description="Platform editorial terkurasi yang memadukan buku resmi pilihan kurator dengan esai dan prosa independen dari komunitas penulis."
            variant="home"
        />

        <!-- Filter Kategori Horizontal -->
        <div class="space-y-3">
            <div class="flex items-center justify-between">
                <span class="text-xs uppercase tracking-wider font-semibold text-[#71717A]">Pilih Genre & Kategori</span>
                @if($selectedCategory)
                    <a href="{{ route('home') }}" class="text-xs text-[#B45309] hover:underline font-medium">
                        Reset Filter
                    </a>
                @endif
            </div>

            <div class="flex items-center gap-2 overflow-x-auto pb-2 scrollbar-none">
                <a href="{{ route('home') }}" 
                   class="px-3.5 py-1.5 rounded-full text-xs font-medium shrink-0 transition {{ ! $selectedCategory ? 'bg-[#18181B] text-white' : 'bg-[#F4F4F5] text-[#18181B] hover:bg-[#E4E4E7]' }}">
                    Semua Kategori
                </a>

                @foreach($categories as $category)
                    <a href="{{ route('home', ['category' => $category->slug]) }}" 
                       class="px-3.5 py-1.5 rounded-full text-xs font-medium shrink-0 transition {{ $selectedCategory?->id === $category->id ? 'bg-[#18181B] text-white' : 'bg-[#F4F4F5] text-[#18181B] hover:bg-[#E4E4E7]' }}">
                        {{ $category->name }}
                        @if($category->published_books_count > 0)
                            <span class="ml-1 opacity-60">({{ $category->published_books_count }})</span>
                        @endif
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Rilisan Terbaru Komunitas (Buku Pengguna) -->
        <section class="space-y-4 pt-4">
            <div class="flex items-end justify-between border-b border-[#E4E4E7] pb-3">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-[#B45309]"><x-icon name="book-user" size="18" /></span>
                        <h2 class="text-lg font-bold text-[#18181B] tracking-tight">Rilisan Terbaru Komunitas</h2>
                    </div>
                    <p class="text-xs text-[#71717A] mt-0.5">Karya-karya mandiri segar yang diterbitkan oleh para penulis Aksara</p>
                </div>
            </div>

            @if($communityBooks->count() > 0)
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-4 gap-x-5 gap-y-8">
                    @foreach($communityBooks as $book)
                        <x-book-card :book="$book" />
                    @endforeach
                </div>

                <div class="pt-6">
                    {{ $communityBooks->links() }}
                </div>
            @else
                <div class="text-center py-12 border border-[#E4E4E7] rounded-lg bg-[#FAFAFA] p-6">
                    <div class="text-[#71717A] mb-2 flex justify-center">
                        <x-icon name="book-open" size="32" />
                    </div>
                    <h3 class="text-sm font-semibold text-[#18181B]">Belum ada buku pada kategori ini</h3>
                    <p class="text-xs text-[#71717A] mt-1">Jadilah yang pertama menulis dan menerbitkan karya di kategori ini!</p>
                    <a href="{{ route('studio.create') }}" class="inline-flex items-center gap-2 mt-4 px-3.5 py-2 text-xs font-semibold bg-[#18181B] text-white rounded hover:bg-black transition">
                        <x-icon name="plus" size="14" />
                        <span>Mulai Tulis Buku</span>
                    </a>
                </div>
            @endif
        </section>
    </div>
</x-layouts.app>
