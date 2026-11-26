<x-layouts.admin>
    <x-slot:title>Tambah Bab Resmi — {{ $book->title }}</x-slot:title>
    <x-slot:breadcrumb>Buku Admin / {{ $book->book_code }} / Tambah Bab</x-slot:breadcrumb>

    <div class="space-y-6">
        <x-page-hero eyebrow="Admin / Bab Buku Resmi / Baru" title="Tambah Bab Buku Resmi"
                     description="Buku: {{ $book->title }}."
                     variant="chapters" compact>
            <a href="{{ route('admin.books-official.chapters.index', $book->slug) }}" class="text-xs font-semibold text-[#71717A] hover:text-[#18181B]">
                &larr; Batal
            </a>
        </x-page-hero>

        <form method="POST" action="{{ route('admin.books-official.chapters.store', $book->slug) }}" class="max-w-3xl w-full mx-auto space-y-6">
            @csrf

            <div class="border border-[#E4E4E7] rounded-lg p-6 bg-white space-y-5">
                <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                    <div>
                        <label for="chapter_number" class="block text-xs font-semibold text-[#18181B] mb-1.5">
                            Nomor Bab <span class="text-[#B91C1C]">*</span>
                        </label>
                        <input type="number" 
                               id="chapter_number" 
                               name="chapter_number" 
                               value="{{ old('chapter_number', $nextNumber) }}" 
                               min="1" 
                               required
                               class="w-full px-3 py-2 text-[13px] font-mono bg-[#FAFAFA] border border-[#E4E4E7] rounded-md focus:bg-white focus:outline-none focus:border-[#18181B] transition">
                    </div>

                    <div class="sm:col-span-3">
                        <label for="title" class="block text-xs font-semibold text-[#18181B] mb-1.5">
                            Judul Bab <span class="text-[#B91C1C]">*</span>
                        </label>
                        <input type="text" 
                               id="title" 
                               name="title" 
                               value="{{ old('title') }}" 
                               required 
                               maxlength="150"
                               placeholder="Contoh: Filosofi Ruang dan Keheningan"
                               class="w-full px-3 py-2 text-[13px] bg-[#FAFAFA] border border-[#E4E4E7] rounded-md focus:bg-white focus:outline-none focus:border-[#18181B] transition">
                    </div>
                </div>

                <div>
                    <label for="content" class="block text-xs font-semibold text-[#18181B] mb-1.5">
                        Isi Konten Bab <span class="text-[#B91C1C]">*</span>
                    </label>
                    <textarea id="content" 
                              name="content" 
                              rows="18" 
                              required
                              placeholder="Tuliskan naskah editorial bab di sini..."
                              class="w-full px-4 py-3 text-[15px] font-editorial leading-relaxed bg-[#FAFAFA] border border-[#E4E4E7] rounded-md focus:bg-white focus:outline-none focus:border-[#18181B] transition">{{ old('content') }}</textarea>
                </div>

                <div class="pt-3 border-t border-[#E4E4E7]">
                    <label class="block text-xs font-semibold text-[#18181B] mb-2">
                        Status Bab <span class="text-[#B91C1C]">*</span>
                    </label>
                    <div class="flex items-center gap-6 text-xs">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="status" value="published" {{ old('status', 'published') === 'published' ? 'checked' : '' }} class="text-[#18181B]">
                            <span><strong>Published</strong> (Dapat dibaca publik)</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="status" value="draft" {{ old('status') === 'draft' ? 'checked' : '' }} class="text-[#18181B]">
                            <span><strong>Draft</strong> (Draf internal)</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('admin.books-official.chapters.index', $book->slug) }}" class="px-4 py-2 border border-[#E4E4E7] text-xs font-medium rounded-md hover:bg-[#FAFAFA]">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2 bg-[#18181B] text-white text-xs font-semibold rounded-md hover:bg-black transition">
                    Simpan Bab Resmi
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>
