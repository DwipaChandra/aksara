<x-layouts.app>
    <x-slot:pageTitle>Kelola Bab: {{ $book->title }}</x-slot:pageTitle>

    <div class="space-y-6">
        <x-page-hero
            eyebrow="Studio Penulis / {{ $book->title }}"
            title="Kelola Bab Buku"
            description="Atur urutan, status, dan isi bab untuk buku ini."
            variant="chapters"
        >
            <div class="flex flex-wrap items-center justify-center gap-2">
                <a href="{{ route('books.show', $book->slug) }}" class="inline-flex items-center gap-1.5 px-3 py-2 border border-[#E4E4E7] text-xs font-semibold rounded-md hover:bg-[#FAFAFA]">
                    <x-icon name="eye" size="14" />
                    <span>Pratinjau Buku</span>
                </a>
                <a href="{{ route('studio.chapters.create', $book->slug) }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#18181B] text-white text-xs font-semibold rounded-md hover:bg-black transition">
                    <x-icon name="plus" size="14" />
                    <span>+ Tambah Bab Baru</span>
                </a>
            </div>
        </x-page-hero>

        @if($book->chapters->count() > 0)
            <div class="border border-[#E4E4E7] rounded-lg overflow-x-auto bg-white">
                <table class="w-full text-left border-collapse text-[13px]">
                    <thead>
                        <tr class="border-b border-[#E4E4E7] bg-[#FAFAFA] text-[11px] font-semibold text-[#71717A] uppercase tracking-wider">
                            <th class="py-3 px-4 w-20 text-center">Nomor</th>
                            <th class="py-3 px-4">Judul Bab</th>
                            <th class="py-3 px-4 text-center">Komentar</th>
                            <th class="py-3 px-4 text-center">Status</th>
                            <th class="py-3 px-4">Tanggal Buat</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E4E4E7]">
                        @foreach($book->chapters as $chapter)
                            <tr class="hover:bg-[#FAFAFA] transition">
                                <td class="py-3 px-4 text-center font-mono font-bold text-[#18181B]">
                                    {{ $chapter->chapter_number }}
                                </td>
                                <td class="py-3 px-4">
                                    <div class="font-semibold text-[#18181B]">
                                        {{ $chapter->title }}
                                    </div>
                                    <div class="text-[11px] text-[#71717A] line-clamp-1 max-w-md">
                                        {{ Str::limit(strip_tags($chapter->content), 80) }}
                                    </div>
                                </td>
                                <td class="py-3 px-4 text-center text-xs text-[#71717A]">
                                    {{ $chapter->comments_count }}
                                </td>
                                <td class="py-3 px-4 text-center">
                                    @if($chapter->isPublished())
                                        <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-semibold bg-[#F0FDF4] text-[#15803D] border border-green-200">
                                            Published
                                        </span>
                                    @else
                                        <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-semibold bg-[#F4F4F5] text-[#52525B] border border-zinc-200">
                                            Draft
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-xs text-[#71717A]">
                                    {{ $chapter->created_at->translatedFormat('d M Y') }}
                                </td>
                                <td class="py-3 px-4 text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('reader.show', ['book' => $book->slug, 'chapter_number' => $chapter->chapter_number]) }}" 
                                           class="p-1.5 rounded hover:bg-zinc-100 text-[#71717A] hover:text-[#18181B]" 
                                           title="Baca Bab">
                                            <x-icon name="eye" size="15" />
                                        </a>

                                        <a href="{{ route('studio.chapters.edit', ['slug' => $book->slug, 'chapter' => $chapter->id]) }}" 
                                           class="p-1.5 rounded hover:bg-zinc-100 text-[#71717A] hover:text-[#18181B]" 
                                           title="Edit Bab">
                                            <x-icon name="edit" size="15" />
                                        </a>

                                        <form method="POST" action="{{ route('studio.chapters.destroy', ['slug' => $book->slug, 'chapter' => $chapter->id]) }}" onsubmit="return confirm('Hapus bab ini secara permanen?');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 rounded hover:bg-red-50 text-[#71717A] hover:text-[#B91C1C]" title="Hapus Bab">
                                                <x-icon name="trash" size="15" />
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-16 border border-[#E4E4E7] rounded-lg bg-[#FAFAFA] p-8">
                <div class="text-[#71717A] mb-3 flex justify-center">
                    <x-icon name="list" size="36" />
                </div>
                <h2 class="text-base font-semibold text-[#18181B]">Belum ada bab yang dibuat</h2>
                <p class="text-xs text-[#71717A] mt-1 max-w-sm mx-auto">
                    Buku Anda belum memiliki bab. Tambahkan bab pertama untuk mulai membagikan cerita atau gagasan Anda kepada pembaca.
                </p>
                <a href="{{ route('studio.chapters.create', $book->slug) }}" class="inline-flex items-center gap-2 mt-5 px-4 py-2 text-xs font-semibold bg-[#18181B] text-white rounded hover:bg-black transition">
                    <x-icon name="plus" size="14" />
                    <span>+ Tulis Bab 1 Sekarang</span>
                </a>
            </div>
        @endif
    </div>
</x-layouts.app>
