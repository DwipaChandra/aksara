<x-layouts.admin>
    <x-slot:title>Dashboard Statistik</x-slot:title>
    <x-slot:breadcrumb>Statistik Pengunjung</x-slot:breadcrumb>

    <div class="space-y-8">
        <x-page-hero eyebrow="Admin / Dashboard" title="Ringkasan Aksara"
                     description="Pantau aktivitas pembaca, pertumbuhan komunitas, dan buku yang sedang populer."
                     variant="admin" compact />

        <!-- 4 Kartu Metrik Utama (PRD A-01: Grid 4 kolom, border 1px solid #E4E4E7, tanpa nested box) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- 1. Pengunjung Hari Ini -->
            <div class="p-5 border border-[#E4E4E7] rounded-lg bg-white">
                <div class="flex items-center justify-between text-xs text-[#71717A] mb-2">
                    <span class="font-medium">Pengunjung Hari Ini</span>
                    <x-icon name="users" size="16" />
                </div>
                <div class="flex items-baseline gap-2">
                    <span class="text-2xl font-bold font-mono text-[#18181B]">{{ number_format($visitsToday, 0, ',', '.') }}</span>
                    @if($percentageChange >= 0)
                        <span class="text-xs font-semibold text-[#15803D]">
                            +{{ $percentageChange }}%
                        </span>
                    @else
                        <span class="text-xs font-semibold text-[#B91C1C]">
                            {{ $percentageChange }}%
                        </span>
                    @endif
                </div>
                <p class="text-[11px] text-[#71717A] mt-1.5">
                    Kemarin: {{ number_format($visitsYesterday, 0, ',', '.') }} kunjungan unik
                </p>
            </div>

            <!-- 2. Total Kunjungan (30 Hari) -->
            <div class="p-5 border border-[#E4E4E7] rounded-lg bg-white">
                <div class="flex items-center justify-between text-xs text-[#71717A] mb-2">
                    <span class="font-medium">Total Kunjungan (30 Hari)</span>
                    <x-icon name="bar-chart" size="16" />
                </div>
                <div class="text-2xl font-bold font-mono text-[#18181B]">
                    {{ number_format($total30DaysVisits, 0, ',', '.') }}
                </div>
                <p class="text-[11px] text-[#71717A] mt-1.5">
                    Akumulasi trafik 30 hari terakhir
                </p>
            </div>

            <!-- 3. Total Buku Terbit -->
            <div class="p-5 border border-[#E4E4E7] rounded-lg bg-white">
                <div class="flex items-center justify-between text-xs text-[#71717A] mb-2">
                    <span class="font-medium">Total Buku Terbit</span>
                    <x-icon name="book" size="16" />
                </div>
                <div class="text-2xl font-bold font-mono text-[#18181B]">
                    {{ number_format($totalPublishedBooks, 0, ',', '.') }}
                </div>
                <p class="text-[11px] text-[#71717A] mt-1.5">
                    <span class="font-medium text-[#18181B]">{{ $officialBooksCount }}</span> Buku Admin &bull; <span class="font-medium text-[#18181B]">{{ $communityBooksCount }}</span> Pengguna
                </p>
            </div>

            <!-- 4. Total Pengguna Terdaftar -->
            <div class="p-5 border border-[#E4E4E7] rounded-lg bg-white">
                <div class="flex items-center justify-between text-xs text-[#71717A] mb-2">
                    <span class="font-medium">Pengguna Aktif</span>
                    <x-icon name="user-check" size="16" />
                </div>
                <div class="text-2xl font-bold font-mono text-[#18181B]">
                    {{ number_format($totalUsers, 0, ',', '.') }}
                </div>
                <p class="text-[11px] text-[#71717A] mt-1.5">
                    Akun terverifikasi & aktif di sistem
                </p>
            </div>
        </div>

        <!-- Grafik Trafik 14 Hari Terakhir (SVG Murni Minimalis) -->
        <div class="border border-[#E4E4E7] rounded-lg p-6 bg-white space-y-4">
            <div class="flex items-center justify-between border-b border-[#E4E4E7] pb-3">
                <div>
                    <h2 class="text-sm font-bold text-[#18181B] tracking-tight">Tren Pengunjung Website (14 Hari Terakhir)</h2>
                    <p class="text-xs text-[#71717A] mt-0.5">Jumlah pengunjung harian berdasarkan riwayat kunjungan</p>
                </div>
                <span class="text-xs font-semibold px-2.5 py-1 rounded bg-[#F4F4F5] text-[#18181B] border border-zinc-200">
                    Maks: {{ $maxVisits }} Kunjungan
                </span>
            </div>

            <!-- Minimalist Pure SVG Bar Chart -->
            <div class="pt-4">
                <div class="h-48 w-full flex items-end justify-between gap-2 px-2">
                    @foreach($chartDays as $index => $item)
                        @php
                            $heightPct = $maxVisits > 0 ? max(8, round(($item['count'] / $maxVisits) * 100)) : 8;
                            $isToday = $index === count($chartDays) - 1;
                        @endphp
                        <div class="flex-1 flex flex-col items-center gap-1.5 h-full justify-end group">
                            <!-- Tooltip/Badge on hover -->
                            <span class="text-[10px] font-mono font-semibold {{ $isToday ? 'text-[#B45309]' : 'text-[#71717A]' }} opacity-80 group-hover:opacity-100">
                                {{ $item['count'] }}
                            </span>
                            <!-- SVG Bar -->
                            <div class="w-full rounded-t transition-all duration-300 {{ $isToday ? 'bg-[#18181B]' : 'bg-[#E4E4E7] hover:bg-[#71717A]' }}" 
                                 style="height: {{ $heightPct }}%;"></div>
                            <!-- Date label -->
                            <span class="text-[10px] text-[#71717A] truncate w-full text-center mt-1">
                                {{ $item['date'] }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Tabel Ringkas: 5 Buku Terpopuler Minggu Ini -->
        <div class="border border-[#E4E4E7] rounded-lg bg-white overflow-hidden">
            <div class="p-4 sm:p-5 border-b border-[#E4E4E7] flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-bold text-[#18181B]">5 Buku Terpopuler</h2>
                    <p class="text-xs text-[#71717A] mt-0.5">Berdasarkan total akumulasi pembacaan bab</p>
                </div>
                <a href="{{ route('admin.books-community.index') }}" class="text-xs font-semibold text-[#B45309] hover:underline">
                    Lihat Semua Buku &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-[13px]">
                    <thead>
                        <tr class="border-b border-[#E4E4E7] bg-[#FAFAFA] text-[11px] font-semibold text-[#71717A] uppercase tracking-wider">
                            <th class="py-3 px-4 w-12 text-center">No</th>
                            <th class="py-3 px-4">Judul Buku</th>
                            <th class="py-3 px-4">Penulis</th>
                            <th class="py-3 px-4">Kategori</th>
                            <th class="py-3 px-4 text-right">Total Dibaca</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E4E4E7]">
                        @foreach($popularBooks as $index => $book)
                            <tr class="hover:bg-[#FAFAFA] transition">
                                <td class="py-3 px-4 text-center font-mono font-bold text-[#71717A]">
                                    {{ $index + 1 }}
                                </td>
                                <td class="py-3 px-4">
                                    <a href="{{ route('books.show', $book->slug) }}" class="font-semibold text-[#18181B] hover:underline" target="_blank">
                                        {{ $book->title }}
                                    </a>
                                    <div class="font-mono text-[11px] text-[#71717A]">{{ $book->book_code }}</div>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="text-xs font-medium text-[#18181B]">{{ $book->user->name }}</span>
                                    @if($book->isOfficial())
                                        <span class="ml-1 text-[10px] font-semibold uppercase px-1.5 py-0.5 rounded bg-zinc-100 text-zinc-700">
                                            Admin
                                        </span>
                                    @else
                                        <span class="ml-1 text-[10px] font-semibold uppercase px-1.5 py-0.5 rounded bg-amber-50 text-[#B45309]">
                                            User
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-[#71717A]">
                                    {{ $book->category->name }}
                                </td>
                                <td class="py-3 px-4 text-right font-mono font-bold text-[#18181B]">
                                    {{ number_format($book->views_count, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.admin>
