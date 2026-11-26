<x-layouts.admin>
    <x-slot:title>Tambah Buku Admin</x-slot:title>
    <x-slot:breadcrumb>Buku Admin / Tambah Baru</x-slot:breadcrumb>

    <div class="space-y-6">
        <x-page-hero eyebrow="Admin / Buku Resmi / Baru" title="Tambah Buku Resmi Admin"
                     description="Kode buku unik format ADM-xxx akan dihasilkan secara otomatis."
                     variant="official" compact>
            <a href="{{ route('admin.books-official.index') }}" class="text-xs font-semibold text-[#71717A] hover:text-[#18181B]">
                &larr; Kembali
            </a>
        </x-page-hero>

        <form method="POST" action="{{ route('admin.books-official.store') }}" enctype="multipart/form-data" class="max-w-2xl w-full mx-auto space-y-6">
            @csrf

            <div class="border border-[#E4E4E7] rounded-lg p-6 bg-white space-y-5">
                <!-- Judul Buku -->
                <div>
                    <label for="title" class="block text-xs font-semibold text-[#18181B] mb-1.5">
                        Judul Buku <span class="text-[#B91C1C]">*</span>
                    </label>
                    <input type="text" 
                           id="title" 
                           name="title" 
                           value="{{ old('title') }}" 
                           required 
                           maxlength="150"
                           placeholder="Contoh: Manifesto Desain Editorial Modern"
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
                        <option value="">Pilih kategori buku...</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Sinopsis -->
                <div>
                    <label for="synopsis" class="block text-xs font-semibold text-[#18181B] mb-1.5">
                        Sinopsis / Deskripsi Kuratorial <span class="text-[#B91C1C]">*</span>
                    </label>
                    <textarea id="synopsis" 
                              name="synopsis" 
                              rows="5" 
                              required
                              placeholder="Deskripsi kuratorial buku resmi..."
                              class="w-full px-3 py-2 text-[13px] bg-[#FAFAFA] border border-[#E4E4E7] rounded-md focus:bg-white focus:outline-none focus:border-[#18181B] transition">{{ old('synopsis') }}</textarea>
                </div>

                <!-- Cover Gambar -->
                <div>
                    <label for="cover" class="block text-xs font-semibold text-[#18181B] mb-1.5">
                        Gambar Cover (Opsional, Rasio 2:3, Maksimal 2MB)
                    </label>
                    <input type="file" 
                           id="cover" 
                           name="cover" 
                           accept="image/jpeg,image/png,image/webp"
                           class="w-full text-xs text-[#71717A] file:mr-4 file:py-2 file:px-3 file:rounded file:border file:border-[#E4E4E7] file:text-xs file:font-medium file:bg-[#FAFAFA] file:text-[#18181B] hover:file:bg-[#F4F4F5] transition cursor-pointer">
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-xs font-semibold text-[#18181B] mb-1.5">
                        Status Publikasi <span class="text-[#B91C1C]">*</span>
                    </label>
                    <div class="flex items-center gap-6 text-xs">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="status" value="published" {{ old('status', 'published') === 'published' ? 'checked' : '' }} class="text-[#18181B]">
                            <span><strong>Published</strong> (Buku resmi dapat diakses publik)</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="status" value="draft" {{ old('status') === 'draft' ? 'checked' : '' }} class="text-[#18181B]">
                            <span><strong>Draft</strong> (Hanya terlihat di Admin Panel)</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('admin.books-official.index') }}" class="px-4 py-2 border border-[#E4E4E7] text-xs font-medium rounded-md hover:bg-[#FAFAFA]">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2 bg-[#18181B] text-white text-xs font-semibold rounded-md hover:bg-black transition">
                    Simpan & Kelola Bab &rarr;
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>
