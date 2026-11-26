<x-layouts.app>
    <x-slot:pageTitle>Pengaturan Akun</x-slot:pageTitle>

    <div class="space-y-8">
        <x-page-hero
            eyebrow="Akun"
            title="Pengaturan Akun"
            description="Kelola identitas publik dan keamanan akun Anda."
            variant="account"
        >
            <a href="{{ route('author.profile', $user->username) }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#B45309] hover:underline">
                <span>Lihat Profil Publik</span>
                <x-icon name="external-link" size="14" />
            </a>
        </x-page-hero>

        <form method="POST" action="{{ route('account.update') }}" class="max-w-2xl w-full mx-auto space-y-6">
            @csrf
            @method('PUT')

            <!-- Identitas Profil -->
            <div class="border border-[#E4E4E7] rounded-lg p-6 bg-white space-y-4">
                <h2 class="text-sm font-bold text-[#18181B] border-b border-[#E4E4E7] pb-2">
                    Informasi Profil Publik
                </h2>

                <div>
                    <label for="name" class="block text-xs font-semibold text-[#18181B] mb-1.5">
                        Nama Lengkap
                    </label>
                    <input type="text" 
                           id="name" 
                           name="name" 
                           value="{{ old('name', $user->name) }}" 
                           required
                           class="w-full px-3 py-2 text-[13px] bg-[#FAFAFA] border border-[#E4E4E7] rounded-md focus:bg-white focus:outline-none focus:border-[#18181B] transition">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-[#71717A] mb-1.5">
                            Username (Permanen)
                        </label>
                        <input type="text" 
                               value="@<span>{{ $user->username }}</span>" 
                               disabled 
                               class="w-full px-3 py-2 text-[13px] bg-zinc-100 border border-[#E4E4E7] rounded-md text-[#71717A] cursor-not-allowed">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#71717A] mb-1.5">
                            Email Terdaftar
                        </label>
                        <input type="text" 
                               value="{{ $user->email }}" 
                               disabled 
                               class="w-full px-3 py-2 text-[13px] bg-zinc-100 border border-[#E4E4E7] rounded-md text-[#71717A] cursor-not-allowed">
                    </div>
                </div>

                <div>
                    <label for="bio" class="block text-xs font-semibold text-[#18181B] mb-1.5">
                        Bio Singkat Penulis
                    </label>
                    <textarea id="bio" 
                              name="bio" 
                              rows="3" 
                              placeholder="Tuliskan latar belakang singkat atau fokus kepenulisan Anda..."
                              class="w-full px-3 py-2 text-[13px] bg-[#FAFAFA] border border-[#E4E4E7] rounded-md focus:bg-white focus:outline-none focus:border-[#18181B] transition">{{ old('bio', $user->bio) }}</textarea>
                </div>
            </div>

            <div class="border border-[#E4E4E7] rounded-lg p-6 bg-white space-y-4">
                <div>
                    <h2 class="text-sm font-bold text-[#18181B] border-b border-[#E4E4E7] pb-2">Tampilan</h2>
                    <p class="text-xs text-[#71717A] mt-2">Pilih tema untuk seluruh halaman Aksara.</p>
                </div>
                <div>
                    <label for="theme" class="block text-xs font-semibold text-[#18181B] mb-1.5">Tema aplikasi</label>
                    <select id="theme" name="theme" data-theme-select
                            class="w-full sm:max-w-xs px-3 py-2 text-[13px] bg-[#FAFAFA] border border-[#E4E4E7] rounded-md focus:outline-none focus:border-[#18181B] transition">
                        <option value="light" @selected(old('theme', $user->theme ?? 'light') === 'light')>Terang</option>
                        <option value="dark" @selected(old('theme', $user->theme ?? 'light') === 'dark')>Gelap</option>
                    </select>
                </div>
            </div>

            <!-- Keamanan Kata Sandi -->
            <div class="border border-[#E4E4E7] rounded-lg p-6 bg-white space-y-4">
                <h2 class="text-sm font-bold text-[#18181B] border-b border-[#E4E4E7] pb-2">
                    Ubah Kata Sandi (Opsional)
                </h2>
                <p class="text-xs text-[#71717A]">Kosongkan bagian ini jika Anda tidak ingin mengubah kata sandi.</p>

                <div>
                    <label for="current_password" class="block text-xs font-semibold text-[#18181B] mb-1.5">
                        Kata Sandi Saat Ini
                    </label>
                    <input type="password" 
                           id="current_password" 
                           name="current_password" 
                           placeholder="&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;"
                           class="w-full px-3 py-2 text-[13px] bg-[#FAFAFA] border border-[#E4E4E7] rounded-md focus:bg-white focus:outline-none focus:border-[#18181B] transition">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="new_password" class="block text-xs font-semibold text-[#18181B] mb-1.5">
                            Kata Sandi Baru
                        </label>
                        <input type="password" 
                               id="new_password" 
                               name="new_password" 
                               placeholder="Minimal 6 karakter"
                               class="w-full px-3 py-2 text-[13px] bg-[#FAFAFA] border border-[#E4E4E7] rounded-md focus:bg-white focus:outline-none focus:border-[#18181B] transition">
                    </div>
                    <div>
                        <label for="new_password_confirmation" class="block text-xs font-semibold text-[#18181B] mb-1.5">
                            Konfirmasi Kata Sandi Baru
                        </label>
                        <input type="password" 
                               id="new_password_confirmation" 
                               name="new_password_confirmation" 
                               placeholder="Ulangi kata sandi baru"
                               class="w-full px-3 py-2 text-[13px] bg-[#FAFAFA] border border-[#E4E4E7] rounded-md focus:bg-white focus:outline-none focus:border-[#18181B] transition">
                    </div>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-5 py-2.5 bg-[#18181B] text-white text-xs font-semibold rounded-md hover:bg-black transition">
                    Simpan Perubahan Akun
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>
