<x-layouts.app>
    <x-slot:pageTitle>Studio Penulis (Karya Saya)</x-slot:pageTitle>

    <div class="space-y-6">
        <!-- Header -->
        <x-page-hero
            eyebrow="Studio Penulis"
            title="Studio Karya Saya"
            description="Kelola buku, bab tulisan, dan pantau pembaca karya Anda."
            variant="studio"
        >
            <a href="{{ route('studio.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-[#18181B] text-white text-xs font-semibold rounded-md hover:bg-black transition">
                <x-icon name="plus" size="14" />
                <span>+ Tulis Buku Baru</span>
            </a>
        </x-page-hero>

        @if($books->count() > 0)
            <!-- Data Table (Flat, 1px border, high density, aligned) -->
            <div class="border border-[#E4E4E7] rounded-lg overflow-x-auto bg-white">
                <table class="w-full text-left border-collapse text-[13px]">
                    <thead>
                        <tr class="border-b border-[#E4E4E7] bg-[#FAFAFA] text-[11px] font-semibold text-[#71717A] uppercase tracking-wider">
                            <th class="py-3 px-4">Info Buku</th>
                            <th class="py-3 px-4">Kategori</th>
                            <th class="py-3 px-4 text-center">Jumlah Bab</th>
                            <th class="py-3 px-4 text-right">Total Dibaca</th>
                            <th class="py-3 px-4 text-center">Status</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E4E4E7]">
                        @foreach($books as $book)
                            <tr class="hover:bg-[#FAFAFA] transition">
                                <!-- Info Buku (Cover + Judul + Kode) -->
                                <td class="py-3 px-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-12 shrink-0 rounded overflow-hidden border border-[#E4E4E7] bg-zinc-100">
                                            @if($book->cover_url)
                                                <img src="{{ $book->cover_url }}" alt="{{ $book->title }}" width="600" height="900" loading="lazy" decoding="async" fetchpriority="low" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-[9px] font-serif text-[#71717A]">
                                                    {{ substr($book->title, 0, 1) }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <a href="{{ route('books.show', $book->slug) }}" class="font-semibold text-[#18181B] hover:underline truncate block max-w-xs">
                                                {{ $book->title }}
                                            </a>
                                            <span class="font-mono text-[11px] text-[#71717A]">{{ $book->book_code }}</span>
                                            
                                            @if($book->isSuspended())
                                                <div class="text-[11px] text-[#B91C1C] mt-0.5">
                                                    Alasan: {{ $book->suspend_reason }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <!-- Kategori -->
                                <td class="py-3 px-4 text-[#71717A]">
                                    {{ $book->category->name }}
                                </td>

                                <!-- Jumlah Bab -->
                                <td class="py-3 px-4 text-center font-medium text-[#18181B]">
                                    {{ $book->chapters_count }} Bab
                                </td>

                                <!-- Total Dibaca -->
                                <td class="py-3 px-4 text-right font-mono text-[#18181B]">
                                    {{ number_format($book->views_count, 0, ',', '.') }}
                                </td>

                                <!-- Status Badge -->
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

                                <!-- Aksi -->
                                <td class="py-3 px-4 text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('studio.chapters.index', $book->slug) }}" 
                                           class="p-1.5 rounded hover:bg-zinc-100 text-[#71717A] hover:text-[#18181B] transition" 
                                           title="Kelola Bab">
                                            <x-icon name="list" size="16" />
                                        </a>

                                        <a href="{{ route('studio.edit', $book->slug) }}" 
                                           class="p-1.5 rounded hover:bg-zinc-100 text-[#71717A] hover:text-[#18181B] transition" 
                                           title="Edit Info Buku">
                                            <x-icon name="edit" size="16" />
                                        </a>

                                        <form method="POST" action="{{ route('studio.destroy', $book->slug) }}" onsubmit="return confirm('Hapus buku ini secara permanen beserta seluruh babnya?');" class="inline">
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
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pt-2">
                {{ $books->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-16 border border-[#E4E4E7] rounded-lg bg-[#FAFAFA] p-8">
                <div class="text-[#71717A] mb-3 flex justify-center">
                    <x-icon name="pen" size="36" />
                </div>
                <h2 class="text-base font-semibold text-[#18181B]">Belum ada karya yang ditulis</h2>
                <p class="text-xs text-[#71717A] mt-1 max-w-sm mx-auto">
                    Mulai perjalanan kepenulisan Anda di Aksara. Terbitkan buku per bab dan bangun relasi dengan para pembaca setia Anda.
                </p>
                <a href="{{ route('studio.create') }}" class="inline-flex items-center gap-2 mt-5 px-4 py-2 text-xs font-semibold bg-[#18181B] text-white rounded hover:bg-black transition">
                    <x-icon name="plus" size="14" />
                    <span>Tulis Buku Pertama Anda</span>
                </a>
            </div>
        @endif
    </div>
</x-layouts.app>
