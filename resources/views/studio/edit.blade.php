<x-layouts.app>
    <x-slot:pageTitle>Edit Buku: {{ $book->title }}</x-slot:pageTitle>

    <div class="space-y-6">
        <x-page-hero
            eyebrow="Studio Penulis / Edit Buku"
            title="Edit Informasi Buku"
            description="Perbarui detail buku. Kode: {{ $book->book_code }}."
            variant="studio"
        >
            <a href="{{ route('studio.index') }}" class="text-xs font-semibold text-[#71717A] hover:text-[#18181B]">
                &larr; Kembali ke Studio
            </a>
        </x-page-hero>

        <div class="max-w-2xl mx-auto w-full space-y-6">
        @if($book->isSuspended())
            <div class="p-4 rounded-md border border-red-200 bg-[#FEF2F2] text-xs text-[#B91C1C]">
                <strong>Perhatian:</strong> Buku ini sedang dibekukan (*Suspended*) oleh Administrator.
                <div class="mt-1">Alasan pembekuan: <em>{{ $book->suspend_reason }}</em></div>
                <div class="mt-1">Anda dapat memperbaiki konten buku/bab, namun status Published hanya dapat dipulihkan oleh Administrator.</div>
            </div>
        @endif

        <form method="POST" action="{{ route('studio.update', $book->slug) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="border border-[#E4E4E7] rounded-lg p-6 bg-white space-y-5">
                <!-- Judul Buku -->
                <div>
                    <label for="title" class="block text-xs font-semibold text-[#18181B] mb-1.5">
                        Judul Buku <span class="text-[#B91C1C]">*</span>
                    </label>
                    <input type="text" 
                           id="title" 
                           name="title" 
                           value="{{ old('title', $book->title) }}" 
                           required 
                           maxlength="150"
                           class="w-full px-3 py-2 text-[13px] bg-[#FAFAFA] border border-[#E4E4E7] rounded-md focus:bg-white focus:outline-none focus:border-[#18181B] transition">
                </div>

                <!-- Kategori -->
                <div>
                    <label for="category_id" class="block text-xs font-semibold text-[#18181B] mb-1.5">
                        Kategori / Genre <span class="text-[#B91C1C]">*</span>
                    </label>
                    <select id="category_id" 
                            name="category_id" 
                            required
                            class="w-full px-3 py-2 text-[13px] bg-[#FAFAFA] border border-[#E4E4E7] rounded-md focus:bg-white focus:outline-none focus:border-[#18181B] transition">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Sinopsis -->
                <div>
                    <label for="synopsis" class="block text-xs font-semibold text-[#18181B] mb-1.5">
                        Sinopsis / Deskripsi Buku <span class="text-[#B91C1C]">*</span>
                    </label>
                    <textarea id="synopsis" 
                              name="synopsis" 
                              rows="5" 
                              required
                              class="w-full px-3 py-2 text-[13px] bg-[#FAFAFA] border border-[#E4E4E7] rounded-md focus:bg-white focus:outline-none focus:border-[#18181B] transition">{{ old('synopsis', $book->synopsis) }}</textarea>
                </div>

                <!-- Cover Gambar -->
                <div>
                    <label for="cover" class="block text-xs font-semibold text-[#18181B] mb-1.5">
                        Cover Buku
                    </label>

                    @if($book->cover_url)
                        <div class="flex items-center gap-4 mb-3 p-3 border border-[#E4E4E7] rounded bg-[#FAFAFA]">
                            <img src="{{ $book->cover_url }}" alt="Cover" width="48" height="72" loading="lazy" decoding="async" class="w-12 aspect-[2/3] object-cover rounded border border-[#E4E4E7]">
                            <div class="text-xs">
                                <p class="text-[#18181B] font-medium">Cover saat ini aktif</p>
                                <label class="inline-flex items-center gap-1.5 mt-1 text-xs text-[#B91C1C] cursor-pointer">
                                    <input type="checkbox" name="delete_cover" value="1" class="text-red-600">
                                    <span>Hapus gambar cover (gunakan cover tipografi)</span>
                                </label>
                            </div>
                        </div>
                    @endif

                    <input type="file" 
                           id="cover" 
                           name="cover" 
                           accept="image/jpeg,image/png,image/webp"
                           class="w-full text-xs text-[#71717A] file:mr-4 file:py-2 file:px-3 file:rounded file:border file:border-[#E4E4E7] file:text-xs file:font-medium file:bg-[#FAFAFA] file:text-[#18181B] hover:file:bg-[#F4F4F5] transition cursor-pointer">
                    <p class="text-[11px] text-[#71717A] mt-1">
                        Pilih file gambar baru jika ingin mengganti cover yang lama. Maksimal 2MB.
                    </p>
                    <div class="mt-3">
                        <label for="cover_url" class="block text-xs font-semibold text-[#18181B] mb-1.5">
                            Atau gunakan URL gambar dari internet
                        </label>
                        <input type="url"
                               id="cover_url"
                               name="cover_url"
                               value="{{ old('cover_url') }}"
                               placeholder="https://contoh.com/cover.jpg"
                               class="w-full px-3 py-2 text-[13px] bg-[#FAFAFA] border border-[#E4E4E7] rounded-md focus:bg-white focus:outline-none focus:border-[#18181B] transition">
                        @error('cover_url')
                            <p class="text-[11px] text-[#B91C1C] mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Status Buku -->
                <div>
                    <label class="block text-xs font-semibold text-[#18181B] mb-1.5">
                        Status Publikasi
                    </label>

                    @if($book->isSuspended())
                        <div class="text-xs text-[#B91C1C] font-semibold bg-red-50 p-2.5 rounded border border-red-200">
                            Status saat ini: Suspended (Dibekukan oleh Admin). Status ini tidak dapat diubah sendiri.
                        </div>
                        <input type="hidden" name="status" value="draft">
                    @else
                        <div class="flex items-center gap-6 text-xs">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="status" value="published" {{ old('status', $book->status) === 'published' ? 'checked' : '' }} class="text-[#18181B]">
                                <span><strong>Published</strong> (Dapat dibaca publik)</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="status" value="draft" {{ old('status', $book->status) === 'draft' ? 'checked' : '' }} class="text-[#18181B]">
                                <span><strong>Draft</strong> (Hanya terlihat di Studio Anda)</span>
                            </label>
                        </div>
                    @endif
                </div>
            </div>

            <div class="flex items-center justify-between">
                <a href="{{ route('studio.chapters.index', $book->slug) }}" class="inline-flex items-center gap-1 text-xs font-semibold text-[#B45309] hover:underline">
                    <x-icon name="list" size="14" />
                    <span>Kelola Bab Buku Ini &rarr;</span>
                </a>

                <div class="flex items-center gap-3">
                    <a href="{{ route('studio.index') }}" class="px-4 py-2 border border-[#E4E4E7] text-xs font-medium rounded-md hover:bg-[#FAFAFA]">
                        Batal
                    </a>
                    <button type="submit" class="px-5 py-2 bg-[#18181B] text-white text-xs font-semibold rounded-md hover:bg-black transition">
                        Simpan Perubahan
                    </button>
                </div>
            </div>
        </form>
        </div>
    </div>
</x-layouts.app>
