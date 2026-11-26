
    <section id="wall-of-love" class="w-full border-t border-stone-200/80 bg-[#FAF9F6] py-20 sm:py-28 relative overflow-hidden">
        
        <!-- Gradient Aura di Bagian Tengah Grid (Ambient Mesh Glow) -->
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[720px] sm:w-[980px] lg:w-[1240px] h-[380px] sm:h-[480px] pointer-events-none select-none z-0">
            <!-- Primary Radial Ambient Aura (Lavender to Indigo) -->
            <div class="absolute inset-0 rounded-full blur-[90px] sm:blur-[135px] opacity-75 animate-aura-float"
                 style="background: radial-gradient(ellipse at center, rgba(167, 139, 250, 0.36) 0%, rgba(129, 140, 248, 0.25) 35%, rgba(192, 132, 252, 0.15) 58%, transparent 75%);">
            </div>
            <!-- Core Bright Violet Glow Spot -->
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-3/5 h-3/5 rounded-full blur-[60px] sm:blur-[85px] opacity-85"
                 style="background: radial-gradient(circle, rgba(196, 181, 253, 0.52) 0%, rgba(165, 180, 252, 0.28) 45%, transparent 70%);">
            </div>
            <!-- Subtle Cyan/Sky Edge Shimmer -->
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-4/5 h-1/3 rounded-full blur-[75px] opacity-35"
                 style="background: radial-gradient(ellipse, rgba(186, 230, 253, 0.3) 0%, transparent 70%);">
            </div>
        </div>

        <div class="relative z-10 w-full">
            <!-- Header Section -->
            <div class="max-w-2xl mx-auto text-center px-4 sm:px-6">
                <h2 class="text-3xl sm:text-4xl lg:text-[2.75rem] font-bold tracking-tight text-stone-900 leading-tight">
                    Ulasan <span class="text-[#8B5CF6]">Komunitas</span> <span class="inline-block text-2xl sm:text-3xl align-middle -mt-1 select-none">💜</span>
                </h2>

                <p class="mt-3.5 text-base sm:text-lg text-stone-600 font-normal leading-relaxed">
                    Aksara memberdayakan ribuan pembaca dan penulis di seluruh dunia.
                </p>

                <!-- Social Proof Rating Badge (Outline Style with Subtle Shadow) -->
                <div class="mt-5 inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full border border-stone-300 bg-transparent shadow-xs text-xs sm:text-[13px] text-stone-700 select-none">
                    <span class="w-4 h-4 rounded-full bg-[#EA580C] text-white flex items-center justify-center text-[10px] font-black leading-none shrink-0">
                        G
                    </span>
                    <span class="text-[#EA580C] tracking-[0.16em] text-[11px] font-bold shrink-0">
                        ★★★★★
                    </span>
                    <span class="font-semibold text-stone-900">4.9</span>
                    <span class="text-stone-500 font-normal">on Aksara Community</span>
                </div>
            </div>

            <!-- Testimonial Marquee Data -->
            @php
                $testimonialsRow1 = [
                    [
                        'name' => 'Tina Chen',
                        'role' => 'Senior Software Engineer at NerdWallet',
                        'initials' => 'TC',
                        'avatar' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=120&h=120&q=80',
                        'badge_bg' => '#00875A',
                        'badge_text' => 'N',
                        'quote' => 'Dokumentasi dan antarmuka Aksara sangat fleksibel dan menyenangkan. Pengalaman membaca tenang tanpa distraksi.',
                    ],
                    [
                        'name' => 'Bruna Bazan',
                        'role' => 'Creative Leader at Sem parar',
                        'initials' => 'BB',
                        'avatar' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=120&h=120&q=80',
                        'badge_bg' => '#E50914',
                        'badge_icon' => 'arrow',
                        'quote' => 'Mode Dengar Buku saat berkendara pulang kerja bekerja luar biasa mulus. Bab tersinkron otomatis tanpa jeda.',
                    ],
                    [
                        'name' => 'Kezia Natalia',
                        'role' => 'Marketing Coordinator at Iszi',
                        'initials' => 'KN',
                        'avatar' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=120&h=120&q=80',
                        'badge_bg' => '#7C3AED',
                        'badge_text' => 'I',
                        'quote' => 'Memiliki ruang literasi yang adaptif membuat komunitas kami berkembang pesat. Kurasi rak bukunya selalu pas.',
                    ],
                    [
                        'name' => 'Denner Gomes',
                        'role' => 'Tech Lead at Hering',
                        'initials' => 'DG',
                        'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=120&h=120&q=80',
                        'badge_bg' => '#1E40AF',
                        'badge_text' => 'H',
                        'quote' => 'Aksara memudahkan menyusun naskah buku bab demi bab dengan navigasi rapi. Feedback pembaca begitu hidup.',
                    ],
                    [
                        'name' => 'Augusto Santos',
                        'role' => 'Digital Channels Lead',
                        'initials' => 'AS',
                        'avatar' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=120&h=120&q=80',
                        'badge_bg' => '#EA580C',
                        'badge_icon' => 'cross',
                        'quote' => 'Platform terbaik untuk menikmati dan mengelola koleksi buku. Tipografinya nyaman sekali untuk sesi baca berjam-jam.',
                    ],
                    [
                        'name' => 'Maya Safira',
                        'role' => 'Novelis & Penulis Digital',
                        'initials' => 'MS',
                        'avatar' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=120&h=120&q=80',
                        'badge_bg' => '#0284C7',
                        'badge_text' => 'S',
                        'quote' => 'Studio Aksara sangat intuitif untuk penulis independen. Statistik pembaca membantu saya memahami respons audiens.',
                    ],
                ];

                $testimonialsRow2 = [
                    [
                        'name' => 'Reza Pratama',
                        'role' => 'Product Designer at Paperlane',
                        'initials' => 'RP',
                        'avatar' => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=120&h=120&q=80',
                        'badge_bg' => '#059669',
                        'badge_text' => 'P',
                        'quote' => 'Desain minimalis dan tipografi editorialnya jempolan. Serasa membaca buku cetak premium dalam bentuk digital.',
                    ],
                    [
                        'name' => 'Sarah Jenkins',
                        'role' => 'Book Club Curator',
                        'initials' => 'SJ',
                        'avatar' => 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=120&h=120&q=80',
                        'badge_bg' => '#E11D48',
                        'badge_text' => 'B',
                        'quote' => 'Fitur kutipan dan catatan margin membuat diskusi buku bulanan kami jadi jauh lebih hidup dan mendalam.',
                    ],
                    [
                        'name' => 'Dimas Wicaksono',
                        'role' => 'Peneliti & Akademisi',
                        'initials' => 'DW',
                        'avatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=120&h=120&q=80',
                        'badge_bg' => '#0D9488',
                        'badge_text' => 'R',
                        'quote' => 'Sangat membantu menelaah literatur ilmiah. Navigasi bab cepat dan pencarian teksnya menghemat waktu riset.',
                    ],
                    [
                        'name' => 'Elena Rostova',
                        'role' => 'Content Strategist at Monograph',
                        'initials' => 'ER',
                        'avatar' => 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=120&h=120&q=80',
                        'badge_bg' => '#8B5CF6',
                        'badge_text' => 'M',
                        'quote' => 'Sinkronisasi antar-perangkat seketika tanpa cela. Memulai membaca di laptop, lanjut di ponsel saat perjalanan.',
                    ],
                    [
                        'name' => 'Fajar Nugraha',
                        'role' => 'Editorial Lead at BacaPena',
                        'initials' => 'FN',
                        'avatar' => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=120&h=120&q=80',
                        'badge_bg' => '#D97706',
                        'badge_text' => 'BP',
                        'quote' => 'Aksara membuktikan ekosistem baca lokal bisa memiliki sentuhan visual modern dan pengalaman membaca berkelas.',
                    ],
                    [
                        'name' => 'Alya Putri',
                        'role' => 'Reviewer Buku & Mahasiswi',
                        'initials' => 'AP',
                        'avatar' => 'https://images.unsplash.com/photo-1531746020798-e6953c6e8e04?auto=format&fit=crop&w=120&h=120&q=80',
                        'badge_bg' => '#4F46E5',
                        'badge_icon' => 'star',
                        'quote' => 'Kalkulator dan target membaca hariannya sangat memotivasi. Saya sudah menuntaskan 24 buku berkat Aksara!',
                    ],
                ];
            @endphp

            <!-- Testimonial Infinite Marquee (Bergerak Halus dari Kanan ke Kiri dengan Ukuran Seragam & Ringkas) -->
            <div class="mt-12 sm:mt-16 space-y-4 sm:space-y-5 relative overflow-hidden w-full">
                <!-- Gradient Mask Kiri & Kanan (Seamless Edge Blend) -->
                <div class="pointer-events-none absolute inset-y-0 left-0 w-16 sm:w-36 bg-gradient-to-r from-[#FAF9F6] via-[#FAF9F6]/90 to-transparent z-20"></div>
                <div class="pointer-events-none absolute inset-y-0 right-0 w-16 sm:w-36 bg-gradient-to-l from-[#FAF9F6] via-[#FAF9F6]/90 to-transparent z-20"></div>

                <!-- Row 1: Bergerak Halus Kanan ke Kiri -->
                <div class="flex overflow-hidden py-1">
                    <div class="animate-marquee-left flex items-stretch">
                        <div class="flex items-stretch gap-4 sm:gap-5 pr-4 sm:pr-5 shrink-0">
                            @foreach($testimonialsRow1 as $item)
                                <article class="testimonial-card w-[310px] sm:w-[350px] h-[195px] sm:h-[205px] shrink-0 bg-white/95 backdrop-blur-sm border border-stone-200/80 rounded-2xl p-5 sm:p-5.5 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.04)] hover:shadow-[0_14px_30px_-6px_rgba(139,92,246,0.14)] hover:border-purple-200/90 flex flex-col justify-between text-left select-none">
                                    <div>
                                        <!-- Star Rating (5 Stars) -->
                                        <div class="flex items-center gap-1">
                                            @for($s = 0; $s < 5; $s++)
                                                <svg class="w-4 h-4 fill-[#F59E0B]" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                </svg>
                                            @endfor
                                        </div>

                                        <!-- Review Text -->
                                        <p class="mt-3 text-[13px] sm:text-[13.5px] text-stone-600 leading-relaxed font-normal line-clamp-3">
                                            {{ $item['quote'] }}
                                        </p>
                                    </div>

                                    <!-- Profile: Avatar + Stacked Name & Role -->
                                    <div class="flex items-center gap-3 min-w-0 pt-2">
                                        <div class="w-9 h-9 sm:w-9.5 sm:h-9.5 rounded-full bg-stone-800 text-stone-100 flex items-center justify-center text-[11px] font-bold shrink-0 relative overflow-hidden ring-1 ring-stone-200">
                                            <span class="select-none">{{ $item['initials'] }}</span>
                                            <img class="absolute inset-0 w-full h-full object-cover"
                                                 src="{{ $item['avatar'] }}"
                                                 alt="{{ $item['name'] }}"
                                                 loading="lazy"
                                                 onerror="this.style.display='none'">
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <h4 class="font-bold text-stone-900 text-[13px] sm:text-[13.5px] leading-tight truncate">
                                                {{ $item['name'] }}
                                            </h4>
                                            <p class="text-[11px] sm:text-xs text-stone-500 leading-tight truncate mt-0.5">
                                                {{ $item['role'] }}
                                            </p>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                        <div class="flex items-stretch gap-4 sm:gap-5 pr-4 sm:pr-5 shrink-0" aria-hidden="true">
                            @foreach($testimonialsRow1 as $item)
                                <article class="testimonial-card w-[310px] sm:w-[350px] h-[195px] sm:h-[205px] shrink-0 bg-white/95 backdrop-blur-sm border border-stone-200/80 rounded-2xl p-5 sm:p-5.5 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.04)] hover:shadow-[0_14px_30px_-6px_rgba(139,92,246,0.14)] hover:border-purple-200/90 flex flex-col justify-between text-left select-none">
                                    <div>
                                        <!-- Star Rating (5 Stars) -->
                                        <div class="flex items-center gap-1">
                                            @for($s = 0; $s < 5; $s++)
                                                <svg class="w-4 h-4 fill-[#F59E0B]" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                </svg>
                                            @endfor
                                        </div>

                                        <!-- Review Text -->
                                        <p class="mt-3 text-[13px] sm:text-[13.5px] text-stone-600 leading-relaxed font-normal line-clamp-3">
                                            {{ $item['quote'] }}
                                        </p>
                                    </div>

                                    <!-- Profile: Avatar + Stacked Name & Role -->
                                    <div class="flex items-center gap-3 min-w-0 pt-2">
                                        <div class="w-9 h-9 sm:w-9.5 sm:h-9.5 rounded-full bg-stone-800 text-stone-100 flex items-center justify-center text-[11px] font-bold shrink-0 relative overflow-hidden ring-1 ring-stone-200">
                                            <span class="select-none">{{ $item['initials'] }}</span>
                                            <img class="absolute inset-0 w-full h-full object-cover"
                                                 src="{{ $item['avatar'] }}"
                                                 alt="{{ $item['name'] }}"
                                                 loading="lazy"
                                                 onerror="this.style.display='none'">
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <h4 class="font-bold text-stone-900 text-[13px] sm:text-[13.5px] leading-tight truncate">
                                                {{ $item['name'] }}
                                            </h4>
                                            <p class="text-[11px] sm:text-xs text-stone-500 leading-tight truncate mt-0.5">
                                                {{ $item['role'] }}
                                            </p>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Row 2: Bergerak Silang (Kiri ke Kanan) Berlawanan Arah dengan Baris 1 -->
                <div class="flex overflow-hidden py-1">
                    <div class="animate-marquee-right flex items-stretch">
                        <div class="flex items-stretch gap-4 sm:gap-5 pr-4 sm:pr-5 shrink-0">
                            @foreach($testimonialsRow2 as $item)
                                <article class="testimonial-card w-[310px] sm:w-[350px] h-[195px] sm:h-[205px] shrink-0 bg-white/95 backdrop-blur-sm border border-stone-200/80 rounded-2xl p-5 sm:p-5.5 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.04)] hover:shadow-[0_14px_30px_-6px_rgba(139,92,246,0.14)] hover:border-purple-200/90 flex flex-col justify-between text-left select-none">
                                    <div>
                                        <!-- Star Rating (5 Stars) -->
                                        <div class="flex items-center gap-1">
                                            @for($s = 0; $s < 5; $s++)
                                                <svg class="w-4 h-4 fill-[#F59E0B]" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                </svg>
                                            @endfor
                                        </div>

                                        <!-- Review Text -->
                                        <p class="mt-3 text-[13px] sm:text-[13.5px] text-stone-600 leading-relaxed font-normal line-clamp-3">
                                            {{ $item['quote'] }}
                                        </p>
                                    </div>

                                    <!-- Profile: Avatar + Stacked Name & Role -->
                                    <div class="flex items-center gap-3 min-w-0 pt-2">
                                        <div class="w-9 h-9 sm:w-9.5 sm:h-9.5 rounded-full bg-stone-800 text-stone-100 flex items-center justify-center text-[11px] font-bold shrink-0 relative overflow-hidden ring-1 ring-stone-200">
                                            <span class="select-none">{{ $item['initials'] }}</span>
                                            <img class="absolute inset-0 w-full h-full object-cover"
                                                 src="{{ $item['avatar'] }}"
                                                 alt="{{ $item['name'] }}"
                                                 loading="lazy"
                                                 onerror="this.style.display='none'">
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <h4 class="font-bold text-stone-900 text-[13px] sm:text-[13.5px] leading-tight truncate">
                                                {{ $item['name'] }}
                                            </h4>
                                            <p class="text-[11px] sm:text-xs text-stone-500 leading-tight truncate mt-0.5">
                                                {{ $item['role'] }}
                                            </p>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                        <div class="flex items-stretch gap-4 sm:gap-5 pr-4 sm:pr-5 shrink-0" aria-hidden="true">
                            @foreach($testimonialsRow2 as $item)
                                <article class="testimonial-card w-[310px] sm:w-[350px] h-[195px] sm:h-[205px] shrink-0 bg-white/95 backdrop-blur-sm border border-stone-200/80 rounded-2xl p-5 sm:p-5.5 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.04)] hover:shadow-[0_14px_30px_-6px_rgba(139,92,246,0.14)] hover:border-purple-200/90 flex flex-col justify-between text-left select-none">
                                    <div>
                                        <!-- Star Rating (5 Stars) -->
                                        <div class="flex items-center gap-1">
                                            @for($s = 0; $s < 5; $s++)
                                                <svg class="w-4 h-4 fill-[#F59E0B]" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                </svg>
                                            @endfor
                                        </div>

                                        <!-- Review Text -->
                                        <p class="mt-3 text-[13px] sm:text-[13.5px] text-stone-600 leading-relaxed font-normal line-clamp-3">
                                            {{ $item['quote'] }}
                                        </p>
                                    </div>

                                    <!-- Profile: Avatar + Stacked Name & Role -->
                                    <div class="flex items-center gap-3 min-w-0 pt-2">
                                        <div class="w-9 h-9 sm:w-9.5 sm:h-9.5 rounded-full bg-stone-800 text-stone-100 flex items-center justify-center text-[11px] font-bold shrink-0 relative overflow-hidden ring-1 ring-stone-200">
                                            <span class="select-none">{{ $item['initials'] }}</span>
                                            <img class="absolute inset-0 w-full h-full object-cover"
                                                 src="{{ $item['avatar'] }}"
                                                 alt="{{ $item['name'] }}"
                                                 loading="lazy"
                                                 onerror="this.style.display='none'">
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <h4 class="font-bold text-stone-900 text-[13px] sm:text-[13.5px] leading-tight truncate">
                                                {{ $item['name'] }}
                                            </h4>
                                            <p class="text-[11px] sm:text-xs text-stone-500 leading-tight truncate mt-0.5">
                                                {{ $item['role'] }}
                                            </p>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
    </section>
