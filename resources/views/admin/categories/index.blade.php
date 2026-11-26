<x-layouts.admin>
    <x-slot:title>Master Kategori</x-slot:title>
    <x-slot:breadcrumb>Kategori & Genre</x-slot:breadcrumb>

    <x-slot:actionButton>
        <button type="button" 
                onclick="openCreateCategoryModal()"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold bg-[#18181B] text-white rounded-md hover:bg-black transition">
            <x-icon name="plus" size="14" />
            <span>+ Tambah Kategori</span>
        </button>
    </x-slot:actionButton>

    <div class="space-y-6">
        <x-page-hero eyebrow="Admin / Kategori" title="Kategori & Genre Buku"
                     description="Kelola genre yang digunakan untuk mengelompokkan koleksi buku Aksara."
                     variant="categories" compact />

        <div class="border border-[#E4E4E7] rounded-lg overflow-x-auto bg-white">
            <table class="w-full text-left border-collapse text-[13px]">
                <thead>
                    <tr class="border-b border-[#E4E4E7] bg-[#FAFAFA] text-[11px] font-semibold text-[#71717A] uppercase tracking-wider">
                        <th class="py-3 px-4 w-16 text-center">ID</th>
                        <th class="py-3 px-4">Nama Kategori</th>
                        <th class="py-3 px-4">Slug</th>
                        <th class="py-3 px-4 text-center">Jumlah Buku</th>
                        <th class="py-3 px-4">Tanggal Dibuat</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E4E4E7]">
                    @forelse($categories as $category)
                        <tr class="hover:bg-[#FAFAFA] transition">
                            <td class="py-3 px-4 text-center font-mono text-xs text-[#71717A]">
                                {{ $category->id }}
                            </td>
                            <td class="py-3 px-4 font-semibold text-[#18181B]">
                                {{ $category->name }}
                            </td>
                            <td class="py-3 px-4 font-mono text-xs text-[#71717A]">
                                {{ $category->slug }}
                            </td>
                            <td class="py-3 px-4 text-center font-medium text-[#18181B]">
                                {{ $category->books_count }} Buku
                            </td>
                            <td class="py-3 px-4 text-xs text-[#71717A]">
                                {{ $category->created_at->translatedFormat('d M Y') }}
                            </td>
                            <td class="py-3 px-4 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <button type="button" 
                                            onclick="openEditCategoryModal({{ $category->id }}, '{{ addslashes($category->name) }}')"
                                            class="p-1.5 rounded hover:bg-zinc-100 text-[#71717A] hover:text-[#18181B]" 
                                            title="Edit Kategori">
                                        <x-icon name="edit" size="15" />
                                    </button>

                                    <form method="POST" action="{{ route('admin.categories.destroy', $category->id) }}" onsubmit="return confirm('Hapus kategori ini?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded hover:bg-red-50 text-[#71717A] hover:text-[#B91C1C]" title="Hapus Kategori">
                                            <x-icon name="trash" size="15" />
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-xs text-[#71717A]">
                                Belum ada kategori yang dibuat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pt-2">
            {{ $categories->links() }}
        </div>
    </div>

    <!-- Modal Create Kategori -->
    <div id="createCategoryModal" class="fixed inset-0 bg-black/40 z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-lg border border-[#E4E4E7] w-full max-w-sm p-6 space-y-4 shadow-lg">
            <div class="flex items-center justify-between border-b border-[#E4E4E7] pb-3">
                <h3 class="text-sm font-bold text-[#18181B]">Tambah Kategori Baru</h3>
                <button type="button" onclick="closeCreateCategoryModal()" class="text-[#71717A] hover:text-[#18181B]">
                    <x-icon name="x" size="18" />
                </button>
            </div>

            <form method="POST" action="{{ route('admin.categories.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="new_category_name" class="block text-xs font-semibold text-[#18181B] mb-1.5">
                        Nama Kategori <span class="text-[#B91C1C]">*</span>
                    </label>
                    <input type="text" 
                           id="new_category_name" 
                           name="name" 
                           required 
                           maxlength="60"
                           placeholder="Contoh: Sejarah & Biografi"
                           class="w-full px-3 py-2 text-xs bg-[#FAFAFA] border border-[#E4E4E7] rounded-md focus:bg-white focus:outline-none focus:border-[#18181B] transition">
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" onclick="closeCreateCategoryModal()" class="px-3.5 py-1.5 border border-[#E4E4E7] text-xs font-medium rounded hover:bg-[#FAFAFA]">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-1.5 bg-[#18181B] text-white text-xs font-semibold rounded hover:bg-black transition">
                        Simpan Kategori
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Kategori -->
    <div id="editCategoryModal" class="fixed inset-0 bg-black/40 z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-lg border border-[#E4E4E7] w-full max-w-sm p-6 space-y-4 shadow-lg">
            <div class="flex items-center justify-between border-b border-[#E4E4E7] pb-3">
                <h3 class="text-sm font-bold text-[#18181B]">Edit Kategori</h3>
                <button type="button" onclick="closeEditCategoryModal()" class="text-[#71717A] hover:text-[#18181B]">
                    <x-icon name="x" size="18" />
                </button>
            </div>

            <form id="editCategoryForm" method="POST" action="" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label for="edit_category_name" class="block text-xs font-semibold text-[#18181B] mb-1.5">
                        Nama Kategori <span class="text-[#B91C1C]">*</span>
                    </label>
                    <input type="text" 
                           id="edit_category_name" 
                           name="name" 
                           required 
                           maxlength="60"
                           class="w-full px-3 py-2 text-xs bg-[#FAFAFA] border border-[#E4E4E7] rounded-md focus:bg-white focus:outline-none focus:border-[#18181B] transition">
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" onclick="closeEditCategoryModal()" class="px-3.5 py-1.5 border border-[#E4E4E7] text-xs font-medium rounded hover:bg-[#FAFAFA]">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-1.5 bg-[#18181B] text-white text-xs font-semibold rounded hover:bg-black transition">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openCreateCategoryModal() {
            document.getElementById('createCategoryModal').classList.remove('hidden');
            document.getElementById('new_category_name').focus();
        }
        function closeCreateCategoryModal() {
            document.getElementById('createCategoryModal').classList.add('hidden');
        }

        function openEditCategoryModal(id, name) {
            document.getElementById('edit_category_name').value = name;
            document.getElementById('editCategoryForm').action = '/admin/categories/' + id;
            document.getElementById('editCategoryModal').classList.remove('hidden');
            document.getElementById('edit_category_name').focus();
        }
        function closeEditCategoryModal() {
            document.getElementById('editCategoryModal').classList.add('hidden');
        }
    </script>
</x-layouts.admin>
