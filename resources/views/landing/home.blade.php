
    <header class="w-full border-b border-stone-200/80 bg-[#FAF9F6]/95 backdrop-blur-sm sticky top-0 z-20">
        <div class="max-w-7xl mx-auto px-6 sm:px-10 lg:px-16 py-3.5 sm:py-4 flex items-center justify-between">
            <!-- Sisi Kiri: Logo Aksara -->
            <a href="{{ route('landing') }}" class="flex items-center gap-2 group" title="Aksara">
                <span class="text-stone-900 text-xs sm:text-sm select-none leading-none" aria-hidden="true">&#9660;</span>
                <span class="font-serif-editorial font-bold text-xl sm:text-2xl tracking-tight text-stone-900">AKSARA</span>
            </a>

            <!-- Sisi Tengah (Desktop): Tautan Editorial Ringan -->
            <nav class="hidden md:flex items-center gap-8 text-[13px] font-medium text-stone-600">
                <a href="{{ route('login') }}" class="hover:text-stone-900 transition-colors">Katalog Pilihan</a>
                <a href="{{ route('login') }}" class="hover:text-stone-900 transition-colors">Komunitas Pembaca</a>
                <a href="{{ route('login') }}" class="hover:text-stone-900 transition-colors">Tulis Buku</a>
            </nav>

            <!-- Sisi Kanan: Masuk & Tombol Daftar Pil Kecil -->
            <div class="flex items-center gap-3 sm:gap-4">
                <a href="{{ route('login') }}" class="text-[13px] font-medium text-stone-700 hover:text-stone-900 transition-colors">
                    Masuk
                </a>
                <a href="{{ route('register') }}" class="text-[13px] font-medium px-4 py-1.5 rounded-full bg-stone-900 text-[#FAF9F6] hover:bg-stone-800 transition shadow-xs">
                    Daftar
                </a>
            </div>
        </div>
    </header>

    <!-- Hero Section (Layout Split 2 Kolom - Min 1 Layar Penuh Desktop) -->
    <section id="home" class="flex-1 flex items-center w-full max-w-7xl mx-auto px-6 sm:px-10 lg:px-16 pt-[18px] sm:pt-[30px] lg:pt-[38px] pb-6 sm:pb-8 lg:pb-8">
        <div class="w-full grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center">
            <!-- Kolom Kiri: Copywriting, CTA & Statistik (Pola Baca F/Z) -->
            <div class="lg:col-span-6 flex flex-col justify-center text-left pt-[3px]">
                <!-- Eyebrow Label dengan Typewriter Effect & Live Pulsing Dot -->
                <div class="inline-flex items-center gap-2.5 mb-3.5 text-xs font-semibold uppercase tracking-[0.14em] text-stone-600 select-none min-h-[1.5rem]">
                    <span class="relative flex items-center justify-center w-2 h-2 shrink-0" aria-hidden="true">
                        <span class="dot-indicator-ripple absolute inset-0 rounded-full bg-stone-900 pointer-events-none"></span>
                        <span class="dot-indicator-core relative w-2 h-2 rounded-full bg-stone-900"></span>
                    </span>
                    <span class="inline-flex items-center">
                        <span id="typewriter-text">Pengalaman Membaca Buku #1</span>
                        <span id="typewriter-cursor" class="text-stone-900 font-light ml-0.5 select-none typewriter-blink">|</span>
                    </span>
                </div>

                <!-- Headline Serif Utama -->
                <h1 class="font-serif-editorial text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight text-stone-900 leading-[1.12]">
                    Temukan Buku<br>yang Bermanfaat
                </h1>

                <!-- Subheadline Elegan -->
                <p class="font-subheadline mt-5 text-base sm:text-lg text-stone-600 max-w-md leading-relaxed">
                    Aksara memungkinkanmu membaca dan menyusun buku secara daring. Temukan orang dan komunitas dalam perjalanan membaca yang menakjubkan.
                </p>

                <!-- Grup Tombol CTA -->
                <div class="mt-8 flex flex-wrap items-center gap-4">
                    <a href="{{ route('register') }}" 
                       class="inline-flex items-center justify-center rounded-full px-8 py-3.5 text-base font-medium bg-stone-900 text-[#FAF9F6] hover:bg-stone-800 shadow-sm transition-all duration-200">
                        Masuk Gratis!
                    </a>
                    <a href="{{ route('login') }}" 
                       class="inline-flex items-center gap-1.5 text-base font-medium text-stone-700 hover:text-stone-900 px-4 py-3.5 transition-colors group">
                        <span>Jelajahi Katalog</span>
                        <span class="transition-transform group-hover:translate-x-1">&rarr;</span>
                    </a>
                </div>

                <!-- Kalkulator Kebiasaan Membaca: 4 Tombol Grid 2x2 & Hasil dalam Setahun -->
                <div class="mt-9 pt-5 border-t border-stone-200/80 max-w-md">
                    <div class="flex items-center justify-between gap-8 sm:gap-10">
                        <!-- Kiri: 4 Tombol Grid 2x2 Kecil -->
                        <div class="grid grid-cols-2 gap-2 w-[210px] sm:w-[220px] shrink-0">
                            <button type="button" 
                                    class="reading-calc-btn px-2.5 py-1.5 text-[11px] rounded-lg text-center cursor-pointer shadow-xs select-none bg-white border border-neutral-200 text-neutral-400 hover:text-neutral-700 transition-colors duration-200"
                                    data-minutes="5">
                                5 menit / hari
                            </button>
                            <button type="button" 
                                    class="reading-calc-btn active px-2.5 py-1.5 text-[11px] rounded-lg text-center cursor-pointer shadow-xs select-none bg-white border border-neutral-200 text-neutral-900 font-semibold transition-colors duration-200"
                                    data-minutes="10">
                                10 menit / hari
                            </button>
                            <button type="button" 
                                    class="reading-calc-btn px-2.5 py-1.5 text-[11px] rounded-lg text-center cursor-pointer shadow-xs select-none bg-white border border-neutral-200 text-neutral-400 hover:text-neutral-700 transition-colors duration-200"
                                    data-minutes="15">
                                15 menit / hari
                            </button>
                            <button type="button" 
                                    class="reading-calc-btn px-2.5 py-1.5 text-[11px] rounded-lg text-center cursor-pointer shadow-xs select-none bg-white border border-neutral-200 text-neutral-400 hover:text-neutral-700 transistion-colors duration-200"
                                    data-minutes="20">
                                20 menit / hari 
                            </button>
                        </div>

                        <!-- Kanan: Teks Besar Hasil dalam Setahun -->
                        <div class="flex-1 min-w-0">
                            <div class="text-[10px] sm:text-[11px] font-semibold uppercase tracking-wider text-stone-500 select-none">
                                Hasil dalam setahun:
                            </div>
                            <div id="calc-books-display" class="font-serif-editorial font-bold text-2xl sm:text-3xl text-stone-900 tracking-tight leading-tight transition-all duration-200 mt-0.5">
                                ~61 Jam
                            </div>
                            <div id="calc-detail-display" class="flex items-center gap-1.5 text-xs text-stone-600 font-medium transition-all duration-200 mt-1">
                                <svg class="w-3.5 h-3.5 text-[#D97706] shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.306a11.95 11.95 0 015.814-5.518l2.74-1.22m0 0l-5.94-2.281m5.94 2.281l-2.28 5.941" />
                                </svg>
                                <span id="calc-memory-text" class="text-[#D97706] font-semibold">+34%</span>
                                <span class="text-stone-500">memori kerja</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: FOKUS 3 PANEL BUKU FISIK REALISTIS 3D -->
            <div id="carousel-container" class="lg:col-span-6 flex flex-col items-center justify-center relative select-none">
                <!-- Pendar Cahaya Hangat & Sentuhan Biru Teredup Lembut -->
                <div class="book-aura-amber absolute -top-14 -right-10 w-88 sm:w-[27rem] h-88 sm:h-[27rem] rounded-full blur-[64px] -z-10"></div>
                <div class="book-aura-blue absolute -bottom-10 -left-8 w-72 sm:w-[22rem] h-72 sm:h-[22rem] rounded-full blur-[90px] -z-10"></div>
                <div class="book-aura-core absolute top-1/2 left-1/2 w-72 sm:w-[21rem] h-72 sm:h-[21rem] rounded-full blur-[58px] -z-10"></div>

                <!-- Panggung 3D: Buku sebagai Elemen Fisik yang Berpindah Nyata -->
                <div id="book-stage" class="book-3d-stage w-full relative">
                    <!-- Monoline Concentric Pattern (Tepat Terikat pada Lebar & Posisi Buku) -->
                   <!-- 1. Pola Konsentris Atas-Kanan (Hanya di Atas Buku Kanan, 4 Garis Abu Redup Proporsional) -->
                    <div class="book-monoline-right" aria-hidden="true">
                        <div class="absolute bottom-[98%] left-0 right-0 h-14 sm:h-16 flex items-end justify-center pointer-events-none select-none">
                            <svg class="w-full h-full" viewBox="0 0 100 26" fill="none" preserveAspectRatio="xMidYMax meet">
                                <g stroke="#a8a29e" stroke-width=".5" opacity="0.7">
                                    <path d="M 34.5 25 A 28.8 28.8 0 0 1 65.5 25" />
                                    <path d="M 25.1 25 A 34.8 34.8 0 0 1 74.9 25" />
                                    <path d="M 17.2 25 A 40.8 40.8 0 0 1 82.8 25" />
                                    <path d="M 10 25 A 46.8 46.8 0 0 1 90 25" />
                                </g>
                            </svg>
                        </div>
                    </div>

                    <!-- 2. Pola Konsentris Bawah-Kiri (Hanya di Bawah Buku Kiri, 4 Garis Abu Redup Proporsional) -->
                    <div class="book-monoline-left" aria-hidden="true">
                        <div class="absolute top-[98%] left-0 right-0 h-14 sm:h-16 flex items-start justify-center pointer-events-none select-none">
                            <svg class="w-full h-full" viewBox="0 0 100 29" fill="none" preserveAspectRatio="xMidYMin meet">
                                <g stroke="#a8a29e" stroke-width=".5" opacity="0.7">
                                    <path d="M 28.8 1 A 37.8 37.8 0 0 0 71.2 1" />
                                    <path d="M 18.6 1 A 44.3 44.3 0 0 0 81.4 1" />
                                    <path d="M 10 1 A 50.8 50.8 0 0 0 90 1" />
                                    <path d="M 2 1 A 57.3 57.3 0 0 0 98 1" />
                                </g>
                            </svg>
                        </div>
                    </div>
                    @php
                        $landingBooks = [
                            [
                                'title' => 'The Psychology of Money',
                                'author' => 'Morgan Housel',
                                'rating' => '4.9',
                                'genre' => 'Psikologi & Finansial',
                                'description' => 'Seni mengelola kekayaan dan perilaku manusia terhadap uang.',
                                'cover' => asset('assets/img/optimized/book-psychology-of-money.jpg'),
                            ],
                            [
                                'title' => 'Atomic Habits',
                                'author' => 'James Clear',
                                'rating' => '4.9',
                                'genre' => 'Pengembangan Diri',
                                'description' => 'Kekuatan perubahan kecil untuk hasil yang luar biasa.',
                                'cover' => asset('assets/img/optimized/book-atomic-habits.jpg'),
                            ],
                            [
                                'title' => 'Sapiens',
                                'author' => 'Yuval Noah Harari',
                                'rating' => '4.8',
                                'genre' => 'Sejarah & Peradaban',
                                'description' => 'Perjalanan evolusi dan peradaban umat manusia dari masa purba.',
                                'cover' => asset('assets/img/optimized/book-sapiens.jpg'),
                            ],
                            [
                                'title' => 'The Midnight Library',
                                'author' => 'Matt Haig',
                                'rating' => '4.8',
                                'genre' => 'Fiksi & Filosofi',
                                'description' => 'Menjelajahi ragam pilihan hidup untuk berdamai dengan penyesalan.',
                                'cover' => asset('assets/img/optimized/book-midnight-library.jpg'),
                            ],
                            [
                                'title' => 'Deep Work',
                                'author' => 'Cal Newport',
                                'rating' => '4.7',
                                'genre' => 'Fokus & Produktivitas',
                                'description' => 'Fokus mendalam tanpa distraksi untuk meraih karya bernilai tinggi.',
                                'cover' => asset('assets/img/optimized/book-deep-work.jpg'),
                            ],
                            [
                                'title' => 'Thinking, Fast and Slow',
                                'author' => 'Daniel Kahneman',
                                'rating' => '4.8',
                                'genre' => 'Sains Kognitif',
                                'description' => 'Mengenal dua cara berpikir: intuisi cepat dan logika rasional.',
                                'cover' => asset('assets/img/optimized/book-thinking-fast-and-slow.jpg'),
                            ],
                            [
                                'title' => 'The Alchemist',
                                'author' => 'Paulo Coelho',
                                'rating' => '4.9',
                                'genre' => 'Sastra & Inspirasi',
                                'description' => 'Perjalanan mengejar impian dan mendengarkan suara hati sejati.',
                                'cover' => asset('assets/img/optimized/book-alchemist.jpg'),
                            ],
                            [
                                'title' => 'Steve Jobs',
                                'author' => 'Walter Isaacson',
                                'rating' => '4.8',
                                'genre' => 'Biografi & Visi',
                                'description' => 'Dedikasi dan visi radikal yang merevolusi teknologi modern.',
                                'cover' => asset('assets/img/optimized/book-steve-jobs.jpg'),
                            ],
                            [
                                'title' => "Man's Search for Meaning",
                                'author' => 'Viktor E. Frankl',
                                'rating' => '4.9',
                                'genre' => 'Psikologi Eksistensial',
                                'description' => 'Menemukan makna dan tujuan hidup di tengah derita terdalam.',
                                'cover' => asset('assets/img/optimized/book-man-search-for-meaning.jpg'),
                            ],
                            [
                                'title' => 'Ikigai',
                                'author' => 'Héctor García & Francesc Miralles',
                                'rating' => '4.7',
                                'genre' => 'Filosofi Hidup',
                                'description' => 'Filosofi Jepang menemukan kebahagiaan dan alasan bangun setiap pagi.',
                                'cover' => asset('assets/img/optimized/book-ikigai.jpg'),
                            ],
                        ];
                    @endphp
                    <script type="application/json" id="landing-books-data">@json($landingBooks)</script>

                    @foreach($landingBooks as $index => $b)
                        <div class="book-card-item rounded-r-md rounded-l-[1px] overflow-hidden bg-stone-100"
                             data-index="{{ $index }}"
                             tabindex="0"
                             role="button"
                             aria-label="{{ $b['title'] }}">
                            <div class="book-spine-crease"></div>
                            <div class="book-pages-edge"></div>
                            <div class="book-depth-layer"></div>
                            <div class="book-gloss"></div>
                            <img src="{{ $b['cover'] }}"
                                 alt="{{ $b['title'] }}" 
                                 width="600" height="900"
                                 loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
                                 decoding="async"
                                 fetchpriority="{{ $index === 0 ? 'high' : 'low' }}"
                                 class="w-full h-full object-cover select-none pointer-events-none">

                            <!-- Penjelasan Singkat dengan Blending Bawah Sinematik (Khusus Buku Depan Saat Hover) -->
                            <div class="book-hover-overlay">
                                <div class="book-hover-content text-center px-1">
                                    <span class="block text-[9px] sm:text-[10px] font-medium tracking-[0.22em] uppercase text-stone-400 select-none mb-1">
                                        Ringkasan
                                    </span>
                                    <p class="text-[11px] sm:text-xs text-stone-100 leading-relaxed font-sans font-normal">
                                        {{ $b['description'] }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Kontrol Navigasi & Metadata Buku Terpadu (Tombol Panah Mengapit Judul, Penulis, Rating di Tengah) -->
                <div class="mt-0.5 sm:mt-1 flex items-center justify-center gap-3 sm:gap-4 w-full max-w-sm sm:max-w-md mx-auto px-2 select-none">
                    <!-- Tombol Panah Kiri -->
                    <button type="button" 
                            id="prev-book"
                            class="w-8 h-8 sm:w-9 sm:h-9 rounded-full border border-stone-300 bg-white text-stone-700 hover:bg-stone-900 hover:text-white hover:border-stone-900 active:scale-95 transition-all duration-200 flex items-center justify-center shrink-0 shadow-xs outline-none focus:outline-none focus:ring-0 focus-visible:ring-2 focus-visible:ring-stone-400 active:outline-none active:ring-0 cursor-pointer select-none"
                            aria-label="Geser ke buku sebelumnya">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                        </svg>
                    </button>

                    <!-- Area Konten Metadata di Tengah (Judul → Penulis → Rating Bintang) -->
                    <div id="book-meta-container" class="text-center flex-1 min-w-0 px-1">
                        <!-- Judul Buku -->
                        <div id="book-title" class="font-serif-editorial font-bold text-lg sm:text-xl text-stone-900 leading-tight truncate">
                            The Psychology of Money
                        </div>

                        <!-- Penulis -->
                        <div id="book-author" class="text-xs sm:text-sm text-stone-600 mt-1 truncate">
                            Morgan Housel
                        </div>

                        <!-- Rating (Angka + Bintang Amber) -->
                        <div class="mt-1 flex items-center justify-center gap-1.5">
                            <span id="book-rating" class="font-semibold text-stone-900 text-xs sm:text-sm">4.9</span>
                            <span class="text-[#D97706] tracking-wider text-xs sm:text-sm select-none">★★★★★</span>
                        </div>
                    </div>

                    <!-- Tombol Panah Kanan -->
                    <button type="button" 
                            id="next-book"
                            class="w-8 h-8 sm:w-9 sm:h-9 rounded-full border border-stone-300 bg-white text-stone-700 hover:bg-stone-900 hover:text-white hover:border-stone-900 active:scale-95 transition-all duration-200 flex items-center justify-center shrink-0 shadow-xs outline-none focus:outline-none focus:ring-0 focus-visible:ring-2 focus-visible:ring-stone-400 active:outline-none active:ring-0 cursor-pointer select-none"
                            aria-label="Geser ke buku berikutnya">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </section>

