
    <footer id="footer" class="w-full bg-[#ECE8DE] border-t border-stone-300/80 text-stone-700">
        <div class="max-w-7xl mx-auto px-6 sm:px-10 lg:px-16 pt-14 sm:pt-16 pb-8 sm:pb-10">
            <!-- Grid 4 Kolom -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-[5fr_2fr_2fr_3fr] gap-x-8 sm:gap-x-10 lg:gap-x-12 gap-y-10 items-start">
                <!-- Kolom 1: Brand, Deskripsi, dan Ikon Sosial Media -->
                <div class="text-left">
                    <a href="{{ route('landing') }}" class="h-8 inline-flex items-center gap-2 group" title="Aksara">
                        <span class="text-stone-900 text-xs sm:text-sm select-none leading-none" aria-hidden="true">&#9660;</span>
                        <span class="font-serif-editorial font-bold text-2xl sm:text-[1.75rem] tracking-tight text-stone-900">AKSARA</span>
                    </a>

                    <p class="mt-3 text-stone-600 text-[14px] sm:text-[14.5px] leading-relaxed max-w-sm">
                        Platform ruang baca digital dan kurasi karya dari Aksara untuk membantu pembaca dan penulis mewujudkan pengalaman literasi yang tenang dan mendalam.
                    </p>

                    <!-- Ikon Sosial Media Bulat -->
                    <div class="mt-5 sm:mt-6 flex items-center gap-3">
                        <!-- Instagram -->
                        <a href="#" class="group relative w-10 h-10 rounded-full text-stone-700 hover:text-white flex items-center justify-center" aria-label="Instagram">
                            <span class="absolute inset-0 rounded-full bg-[#F7F3EB] transition-all duration-150 ease-out group-hover:bg-stone-900 group-hover:-translate-y-1"></span>
                            <svg class="relative w-4.5 h-4.5 fill-none stroke-current stroke-2 transition-transform duration-150 ease-out group-hover:-translate-y-1" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="3" width="18" height="18" rx="5"/>
                                <circle cx="12" cy="12" r="4"/>
                                <circle cx="17.25" cy="6.75" r=".75" fill="currentColor" stroke="none"/>
                            </svg>
                        </a>
                        <!-- TikTok -->
                        <a href="#" class="group relative w-10 h-10 rounded-full text-stone-700 hover:text-white flex items-center justify-center" aria-label="TikTok">
                            <span class="absolute inset-0 rounded-full bg-[#F7F3EB] transition-all duration-150 ease-out group-hover:bg-stone-900 group-hover:-translate-y-1"></span>
                            <svg class="relative w-4.5 h-4.5 fill-none stroke-current stroke-2 transition-transform duration-150 ease-out group-hover:-translate-y-1" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 3v10.5a4.5 4.5 0 1 1-4.5-4.5c.35 0 .69.04 1 .12M14 3c.55 2.5 2.25 4.2 5 4.75" />
                            </svg>
                        </a>
                        <!-- YouTube -->
                        <a href="#" class="group relative w-10 h-10 rounded-full text-stone-700 hover:text-white flex items-center justify-center" aria-label="YouTube">
                            <span class="absolute inset-0 rounded-full bg-[#F7F3EB] transition-all duration-150 ease-out group-hover:bg-stone-900 group-hover:-translate-y-1"></span>
                            <svg class="relative w-4.5 h-4.5 fill-none stroke-current stroke-2 transition-transform duration-150 ease-out group-hover:-translate-y-1" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="5" width="20" height="14" rx="4"/>
                                <path d="M10 9l5 3-5 3V9z"/>
                            </svg>
                        </a>
                        <!-- Facebook -->
                        <a href="#" class="group relative w-10 h-10 rounded-full text-stone-700 hover:text-white flex items-center justify-center" aria-label="Facebook">
                            <span class="absolute inset-0 rounded-full bg-[#F7F3EB] transition-all duration-150 ease-out group-hover:bg-stone-900 group-hover:-translate-y-1"></span>
                            <svg class="relative w-4.5 h-4.5 fill-none stroke-current stroke-2 transition-transform duration-150 ease-out group-hover:-translate-y-1" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3V2z"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Kolom 2: Layanan -->
                <div class="text-left">
                    <h4 class="h-8 flex items-start pt-1 text-stone-900 font-bold text-[15px] sm:text-base tracking-tight mb-3.5">Layanan</h4>
                    <ul class="space-y-3 text-[14px] sm:text-[14.5px] text-stone-600">
                        <li><a href="#" class="inline-block hover:text-stone-900 transition-all duration-150 ease-out hover:translate-x-1">Konsol Baca &amp; Audio</a></li>
                        <li><a href="#" class="inline-block hover:text-stone-900 transition-all duration-150 ease-out hover:translate-x-1">Peringkat &amp; Hadiah</a></li>
                        <li><a href="#" class="inline-block hover:text-stone-900 transition-all duration-150 ease-out hover:translate-x-1">Studio Penulis</a></li>
                        <li><a href="#" class="inline-block hover:text-stone-900 transition-all duration-150 ease-out hover:translate-x-1">Katalog Buku Digital</a></li>
                    </ul>
                </div>

                <!-- Kolom 3: Dukungan -->
                <div class="text-left">
                    <h4 class="h-8 flex items-start pt-1 text-stone-900 font-bold text-[15px] sm:text-base tracking-tight mb-3.5">Dukungan</h4>
                    <ul class="space-y-3 text-[14px] sm:text-[14.5px] text-stone-600">
                        <li><a href="#" class="inline-block hover:text-stone-900 transition-all duration-150 ease-out hover:translate-x-1">Pusat Bantuan</a></li>
                        <li><a href="#" class="inline-block hover:text-stone-900 transition-all duration-150 ease-out hover:translate-x-1">Komunitas Pembaca</a></li>
                        <li><a href="#" class="inline-block hover:text-stone-900 transition-all duration-150 ease-out hover:translate-x-1">Klaim Akses Gratis</a></li>
                        <li><a href="#" class="inline-block hover:text-stone-900 transition-all duration-150 ease-out hover:translate-x-1">Ketentuan Layanan</a></li>
                    </ul>
                </div>

                <!-- Kolom 4: Hubungi Kami -->
                <div class="text-left">
                    <h4 class="h-8 flex items-start pt-1 text-stone-900 font-bold text-[15px] sm:text-base tracking-tight mb-3.5">Hubungi Kami</h4>
                    <ul class="space-y-3 text-[14px] sm:text-[14.5px] text-stone-700">
                        <li>
                            <a href="#" class="inline-flex items-center gap-2.5 text-stone-600 hover:text-stone-900 transition-all duration-150 ease-out hover:translate-x-1">
                                <svg class="w-4.5 h-4.5 text-stone-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <rect width="20" height="16" x="2" y="4" rx="2"/>
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                                </svg>
                                <span>halo@aksara.id</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="inline-flex items-center gap-2.5 text-stone-600 hover:text-stone-900 transition-all duration-150 ease-out hover:translate-x-1">
                                <svg class="w-4.5 h-4.5 text-stone-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25z"/>
                                </svg>
                                <span>+62 361 234-5678</span>
                            </a>
                        </li>
                        <li>
                            <div class="inline-flex items-center gap-2.5 text-stone-600 transition-all duration-150 ease-out hover:translate-x-1 hover:text-stone-900">
                                <svg class="w-4.5 h-4.5 text-stone-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0z"/>
                                </svg>
                                <span>Renon, Denpasar Selatan</span>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Garis Pemisah & Bagian Hak Cipta Bawah -->
            <div class="mt-8 sm:mt-10 pt-5 sm:pt-6 border-t border-stone-300/80 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs sm:text-[13.5px] text-stone-600">
                <p>&copy; 2026 Aksara. Hak Cipta Dilindungi.</p>
                <div class="flex items-center gap-3.5">
                    <a href="#" class="hover:text-stone-900 transition-colors">Terms &amp; Conditions</a>
                    <span class="text-stone-400 select-none">&bull;</span>
                    <a href="#" class="hover:text-stone-900 transition-colors">Privacy Policy</a>
                </div>
            </div>
        </div>
    </footer>

