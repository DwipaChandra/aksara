    <section id="cta" class="w-full bg-[#FAF9F6] pb-20 sm:pb-28" aria-labelledby="cta-heading">
            <!-- Card CTA Modern di Bawah Ulasan Komunitas (Sesuai Referensi Gambar) -->
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-16 sm:mt-24">
                <div class="bg-white border border-stone-200/90 rounded-[2.25rem] sm:rounded-[2.75rem] p-8 sm:p-12 lg:py-14 lg:px-16 shadow-[0_10px_35px_-8px_rgba(0,0,0,0.04)]">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
                        <!-- Sisi Kiri: Headline 2 Baris & Avatar Social Proof -->
                        <div class="lg:col-span-5 text-left">
                            <h3 id="cta-heading" class="text-2xl sm:text-3xl lg:text-[2.35rem] font-bold tracking-tight text-stone-900 leading-[1.2] max-w-md">
                                Siap Untuk Membaca Buku Favorit Anda?
                            </h3>

                            <div class="mt-7 sm:mt-8 flex items-center gap-3.5">
                                <div class="flex -space-x-2.5 overflow-hidden">
                                    <img class="inline-block h-10 w-10 sm:h-11 sm:w-11 rounded-full ring-2 ring-white object-cover"
                                         src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=120&h=120&q=80"
                                         alt="Pembaca Aksara" width="44" height="44" loading="lazy" decoding="async">
                                    <img class="inline-block h-10 w-10 sm:h-11 sm:w-11 rounded-full ring-2 ring-white object-cover"
                                         src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=120&h=120&q=80"
                                         alt="Penulis Aksara" width="44" height="44" loading="lazy" decoding="async">
                                    <img class="inline-block h-10 w-10 sm:h-11 sm:w-11 rounded-full ring-2 ring-white object-cover"
                                         src="https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=120&h=120&q=80"
                                         alt="Kurator Aksara" width="44" height="44" loading="lazy" decoding="async">
                                    <div class="inline-flex h-10 w-10 sm:h-11 sm:w-11 items-center justify-center rounded-full bg-[#B84725] text-white ring-2 ring-white text-xs sm:text-sm font-bold shadow-xs select-none">
                                        +
                                    </div>
                                </div>
                                <div class="leading-tight">
                                    <p class="text-xs sm:text-[13.5px] font-bold text-stone-900">+2,400 Pembaca</p>
                                    <p class="text-[11px] sm:text-xs text-stone-500 mt-0.5">Telah Bergabung Aktif</p>
                                </div>
                            </div>
                        </div>

                        <!-- Sisi Tengah: Ikon Buku Simbolis (Gaya Garis Tebal Bulat & Minimalis) -->
                        <div class="hidden lg:flex lg:col-span-2 items-center justify-center select-none pointer-events-none">
                            <svg class="w-14 h-14 text-stone-300/80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>

                        <!-- Sisi Kanan: Deskripsi & Tombol Aksi (Stone/Dark Signature Aksara) -->
                        <div class="lg:col-span-5 text-left">
                            <p class="text-[15px] text-stone-600 leading-relaxed max-w-lg">
                                Temukan karya kurasi terbaik dan nikmati fitur dengar buku tanpa distraksi. Aksara hadir agar momen membaca Anda jadi lebih tenang, mendalam, dan menyenangkan.
                            </p>
                            <div class="mt-6 sm:mt-7">
                                <a href="{{ route('register') }}"
                                   class="inline-flex items-center gap-2.5 rounded-full px-7 sm:px-8 py-3.5 text-xs sm:text-sm font-semibold bg-stone-900 hover:bg-stone-800 text-white transition-all shadow-xs group">
                                    <span>Baca Sekarang</span>
                                    <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </section>
