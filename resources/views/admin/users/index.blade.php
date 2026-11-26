<x-layouts.admin>
    <x-slot:title>Manajemen Pengguna</x-slot:title>
    <x-slot:breadcrumb>Pengguna Terdaftar</x-slot:breadcrumb>

    <div class="space-y-6">
        <x-page-hero eyebrow="Admin / Pengguna" title="Manajemen Pengguna"
                     description="Cari akun, tinjau status, dan kelola peran pengguna Aksara."
                     variant="users" compact />

        <!-- Toolbar Pencarian & Filter -->
        <div class="border border-[#E4E4E7] rounded-lg p-4 bg-white flex flex-col md:flex-row items-center justify-between gap-3">
            <form action="{{ route('admin.users.index') }}" method="GET" class="w-full flex flex-col sm:flex-row items-center gap-3">
                <div class="relative w-full sm:w-80">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#71717A]">
                        <x-icon name="search" size="15" />
                    </span>
                    <input type="text" 
                           name="q" 
                           value="{{ $search }}" 
                           placeholder="Cari nama, username, atau email pengguna..."
                           class="w-full pl-9 pr-3 py-2 text-xs bg-[#FAFAFA] border border-[#E4E4E7] rounded-md focus:bg-white focus:outline-none focus:border-[#18181B] transition">
                </div>

                <select name="role" class="w-full sm:w-auto px-3 py-2 text-xs bg-[#FAFAFA] border border-[#E4E4E7] rounded-md focus:bg-white focus:outline-none focus:border-[#18181B] transition">
                    <option value="all">Semua Peran</option>
                    <option value="user" {{ $role === 'user' ? 'selected' : '' }}>User (Penulis/Pembaca)</option>
                    <option value="admin" {{ $role === 'admin' ? 'selected' : '' }}>Admin (Pengelola)</option>
                </select>

                <select name="status" class="w-full sm:w-auto px-3 py-2 text-xs bg-[#FAFAFA] border border-[#E4E4E7] rounded-md focus:bg-white focus:outline-none focus:border-[#18181B] transition">
                    <option value="all">Semua Status</option>
                    <option value="1" {{ (string)$status === '1' ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ (string)$status === '0' ? 'selected' : '' }}>Nonaktif</option>
                </select>

                <button type="submit" class="w-full sm:w-auto px-4 py-2 bg-[#18181B] text-white text-xs font-semibold rounded-md hover:bg-black transition">
                    Filter
                </button>

                @if($search || ($role && $role !== 'all') || ($status !== null && $status !== '' && $status !== 'all'))
                    <a href="{{ route('admin.users.index') }}" class="text-xs text-[#B45309] hover:underline font-medium">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <!-- Tabel Pengguna -->
        <div class="border border-[#E4E4E7] rounded-lg overflow-x-auto bg-white">
            <table class="w-full text-left border-collapse text-[13px]">
                <thead>
                    <tr class="border-b border-[#E4E4E7] bg-[#FAFAFA] text-[11px] font-semibold text-[#71717A] uppercase tracking-wider">
                        <th class="py-3 px-4 w-16 text-center">ID</th>
                        <th class="py-3 px-4">Pengguna</th>
                        <th class="py-3 px-4 text-center">Peran</th>
                        <th class="py-3 px-4 text-center">Karya</th>
                        <th class="py-3 px-4 text-center">Pengikut</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4">Bergabung</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E4E4E7]">
                    @forelse($users as $user)
                        <tr class="hover:bg-[#FAFAFA] transition">
                            <td class="py-3 px-4 text-center font-mono text-xs text-[#71717A]">
                                {{ $user->id }}
                            </td>

                            <td class="py-3 px-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-[#18181B] text-white text-xs font-semibold flex items-center justify-center shrink-0">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <a href="{{ route('author.profile', $user->username) }}" target="_blank" class="font-bold text-[#18181B] hover:underline truncate block">
                                            {{ $user->name }}
                                        </a>
                                        <div class="text-[11px] text-[#71717A]">
                                            @<span>{{ $user->username }}</span> &bull; {{ $user->email }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td class="py-3 px-4 text-center">
                                @if($user->isAdmin())
                                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-semibold bg-amber-50 text-[#B45309] border border-amber-200">
                                        Admin
                                    </span>
                                @else
                                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-semibold bg-zinc-100 text-zinc-700">
                                        User
                                    </span>
                                @endif
                            </td>

                            <td class="py-3 px-4 text-center font-medium text-[#18181B]">
                                {{ $user->books_count }}
                            </td>

                            <td class="py-3 px-4 text-center font-medium text-[#18181B]">
                                {{ $user->followers_count }}
                            </td>

                            <td class="py-3 px-4 text-center">
                                @if($user->is_active)
                                    <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-semibold bg-[#F0FDF4] text-[#15803D] border border-green-200">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-semibold bg-[#FEF2F2] text-[#B91C1C] border border-red-200">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td class="py-3 px-4 text-xs text-[#71717A]">
                                {{ $user->created_at->translatedFormat('d M Y') }}
                            </td>

                            <td class="py-3 px-4 text-right">
                                <div class="flex items-center justify-end gap-1.5 text-xs">
                                    @if($user->id !== auth()->id())
                                        <!-- Toggle Status Aktif / Nonaktif -->
                                        <form method="POST" action="{{ route('admin.users.toggle-status', $user->id) }}" onsubmit="return confirm('Ubah status aktif akun @' + '{{ $user->username }}' + '?');" class="inline">
                                            @csrf
                                            <button type="submit" 
                                                    class="px-2 py-1 rounded border text-[11px] font-medium transition {{ $user->is_active ? 'border-red-200 text-[#B91C1C] hover:bg-red-50' : 'border-green-200 text-[#15803D] hover:bg-green-50' }}">
                                                {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>

                                        <!-- Toggle Role Admin / User -->
                                        <form method="POST" action="{{ route('admin.users.toggle-role', $user->id) }}" onsubmit="return confirm('Ubah peran akun @' + '{{ $user->username }}' + '?');" class="inline">
                                            @csrf
                                            <button type="submit" 
                                                    class="px-2 py-1 rounded border border-[#E4E4E7] text-[11px] font-medium text-[#71717A] hover:text-[#18181B] hover:bg-zinc-100 transition">
                                                Jadikan {{ $user->isAdmin() ? 'User' : 'Admin' }}
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-[11px] text-[#71717A] italic px-2 py-1">Akun Anda</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-xs text-[#71717A]">
                                Tidak ada data pengguna yang sesuai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pt-2">
            {{ $users->links() }}
        </div>
    </div>
</x-layouts.admin>
