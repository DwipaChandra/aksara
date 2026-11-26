<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Bookmark;
use App\Models\Category;
use App\Models\Chapter;
use App\Models\Comment;
use App\Models\ReadingHistory;
use App\Models\SiteVisit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Clean up tables first
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('site_visits')->truncate();
        DB::table('comments')->truncate();
        DB::table('reading_histories')->truncate();
        DB::table('bookmarks')->truncate();
        DB::table('follows')->truncate();
        DB::table('chapters')->truncate();
        DB::table('books')->truncate();
        DB::table('categories')->truncate();
        DB::table('users')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 1. Users
        $admin = User::create([
            'name' => 'Redaksi Aksara',
            'username' => 'admin',
            'email' => 'admin@aksara.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'bio' => 'Pengelola resmi kurasi editorial dan publikasi platform Aksara.',
            'is_active' => true,
        ]);

        $authorAhmad = User::create([
            'name' => 'Ahmad Dahlan',
            'username' => 'ahmaddahlan',
            'email' => 'ahmad@aksara.id',
            'password' => Hash::make('password'),
            'role' => 'user',
            'bio' => 'Peneliti teknologi dan etika digital. Tertarik pada interaksi manusia dan sistem cerdas.',
            'is_active' => true,
        ]);

        $authorLestari = User::create([
            'name' => 'Lestari Dewi',
            'username' => 'lestaridewi',
            'email' => 'lestari@aksara.id',
            'password' => Hash::make('password'),
            'role' => 'user',
            'bio' => 'Penulis fiksi spekulatif dan prosa pendek tentang kehidupan urban nusantara.',
            'is_active' => true,
        ]);

        $authorBudi = User::create([
            'name' => 'Budi Santoso',
            'username' => 'budisantoso',
            'email' => 'budi@aksara.id',
            'password' => Hash::make('password'),
            'role' => 'user',
            'bio' => 'Praktisi produktivitas minimalis. Membantu pekerja kreatif menjaga fokus di era distraksi.',
            'is_active' => true,
        ]);

        // 2. Categories
        $categoriesData = [
            ['name' => 'Teknologi & Desain', 'slug' => 'teknologi-desain'],
            ['name' => 'Fiksi & Sastra', 'slug' => 'fiksi-sastra'],
            ['name' => 'Pengembangan Diri', 'slug' => 'pengembangan-diri'],
            ['name' => 'Bisnis & Ekonomi', 'slug' => 'bisnis-ekonomi'],
            ['name' => 'Filsafat', 'slug' => 'filsafat'],
            ['name' => 'Sains & Alam', 'slug' => 'sains-alam'],
        ];

        $categories = [];
        foreach ($categoriesData as $cData) {
            $cat = Category::create($cData);
            $categories[$cat->slug] = $cat;
        }

        $this->call(CuratedBooksSeeder::class);

        // 3. Books & Chapters
        // Official Book 1
        $bookAdm1 = Book::create([
            'book_code' => 'ADM-001',
            'user_id' => $admin->id,
            'category_id' => $categories['teknologi-desain']->id,
            'title' => 'Manifesto Desain Editorial Modern',
            'slug' => 'manifesto-desain-editorial-modern',
            'synopsis' => 'Panduan komprehensif merancang antarmuka baca yang menenangkan, mengedepankan tipografi terstruktur, rasio ruang putih yang seimbang, dan penghormatan penuh terhadap perhatian pembaca.',
            'cover_path' => null,
            'status' => 'published',
            'views_count' => 1420,
        ]);

        $chAdm1_1 = Chapter::create([
            'book_id' => $bookAdm1->id,
            'chapter_number' => 1,
            'title' => 'Filosofi Whitespace dan Kesederhanaan',
            'content' => "Ruang putih bukanlah kekosongan yang terbuang, melainkan napas dari tata letak visual.\n\nDalam dunia yang terus membanjiri indera kita dengan notifikasi berwarna cerah dan animasi berulang, kesunyian visual menjadi kemewahan tertinggi. Saat kita membuka halaman bacaan, mata kita membutuhkan ruang untuk beristirahat sebelum beralih dari satu bait ke bait berikutnya.\n\nPrinsip minimalis bukan tentang mengurangi sesuatu hingga tidak tersisa apa-apa, melainkan menghilangkan segala sesuatu yang mengaburkan pesan utama. Setiap garis pembatas, jarak antar-paragraf, dan proporsi margin bekerja dalam harmoni tak bersuara untuk menuntun pembaca masuk ke dalam pemikiran sang penulis.",
            'status' => 'published',
        ]);

        $chAdm1_2 = Chapter::create([
            'book_id' => $bookAdm1->id,
            'chapter_number' => 2,
            'title' => 'Tipografi Sebagai Tulang Punggung Antarmuka',
            'content' => "Bentuk huruf adalah arsitektur pikiran. Karakter serif editorial seperti Newsreader atau Lora menghadirkan ritme membaca yang luwes, menyerupai ketukan langkah kaki di jalan berbatu yang tenang.\n\nUkuran dasar 18 piksel dengan line-height 1.75 memberi kenyamanan optik yang mencegah kelelahan mata saat membaca naskah panjang. Batasan lebar kolom baca maksimal 68 karakter (68ch) memastikan pandangan tidak perlu mengembara terlalu jauh ke kanan sebelum melompat kembali ke baris baru.\n\nKetika tipografi dirawat dengan cermat, antarmuka menghilang. Yang tersisa hanyalah dialog intim antara pembaca dan gagasan.",
            'status' => 'published',
        ]);

        $chAdm1_3 = Chapter::create([
            'book_id' => $bookAdm1->id,
            'chapter_number' => 3,
            'title' => 'Menjaga Fokus Pembaca Tanpa Gangguan',
            'content' => "Desain yang menghormati waktu pembaca adalah desain yang tidak menuntut perhatian untuk dirinya sendiri.\n\nMode bebas gangguan (*distraction-free reader*) menyembunyikan semua ornamen navigasi luar ketika pembaca masuk ke dalam bab. Tidak ada pop-up mendesak, tidak ada bilah sisi yang berkedip, tidak ada iklan terselubung.\n\nKeberanian untuk tidak menampilkan hal-hal yang tidak penting adalah inti dari etika editorial Aksara.",
            'status' => 'published',
        ]);

        // Official Book 2
        $bookAdm2 = Book::create([
            'book_code' => 'ADM-002',
            'user_id' => $admin->id,
            'category_id' => $categories['pengembangan-diri']->id,
            'title' => 'Menulis Esai yang Bernyawa',
            'slug' => 'menulis-esai-yang-bernyawa',
            'synopsis' => 'Kiat merangkai argumen, menyusun struktur berpikir yang kokoh, dan menemukan kejujuran rasa dalam setiap kata yang kita tuangkan ke dalam tulisan.',
            'cover_path' => null,
            'status' => 'published',
            'views_count' => 880,
        ]);

        $chAdm2_1 = Chapter::create([
            'book_id' => $bookAdm2->id,
            'chapter_number' => 1,
            'title' => 'Menemukan Suara Orisinal',
            'content' => "Banyak orang menunda menulis karena merasa gagasannya sudah pernah diutarakan orang lain. Namun yang mereka lupakan adalah: belum ada orang yang mengutarakannya melalui lensa pengalaman hidup mereka yang unik.\n\nSuara tulisan bukanlah topeng yang kita pakai agar terlihat cerdas. Suara tulisan adalah keberanian untuk menanggalkan kepura-puraan dan berbicara jujur dari apa yang benar-benar kita pahami dan rasakan.",
            'status' => 'published',
        ]);

        // Official Book 3 (Draft)
        $bookAdm3 = Book::create([
            'book_code' => 'ADM-003',
            'user_id' => $admin->id,
            'category_id' => $categories['fiksi-sastra']->id,
            'title' => 'Antologi Cerpen Aksara Volume I',
            'slug' => 'antologi-cerpen-aksara-volume-i',
            'synopsis' => 'Kompilasi cerita fiksi pendek pilihan kurator Aksara dari karya komunitas yang mengusung tema kehidupan dan harapan.',
            'cover_path' => null,
            'status' => 'draft',
            'views_count' => 0,
        ]);

        Chapter::create([
            'book_id' => $bookAdm3->id,
            'chapter_number' => 1,
            'title' => 'Prakata Kurator',
            'content' => 'Buku ini masih dalam proses peninjauan kurasi akhir.',
            'status' => 'draft',
        ]);

        // Community Book 1 (Ahmad Dahlan)
        $bookCom1 = Book::create([
            'book_code' => 'BK-001',
            'user_id' => $authorAhmad->id,
            'category_id' => $categories['teknologi-desain']->id,
            'title' => 'Kecerdasan Buatan dan Jiwa Manusia',
            'slug' => 'kecerdasan-buatan-dan-jiwa-manusia',
            'synopsis' => 'Sebuah refleksi filosofis tentang masa depan empati, kreativitas, dan martabat insani di tengah akselerasi algoritma cerdas yang kian tak terhentikan.',
            'cover_path' => null,
            'status' => 'published',
            'views_count' => 975,
        ]);

        $chCom1_1 = Chapter::create([
            'book_id' => $bookCom1->id,
            'chapter_number' => 1,
            'title' => 'Ketika Mesin Mulai Berpikir',
            'content' => "Apakah kalkulasi probabilitas kata adalah bentuk awal dari kesadaran? Atau sekadar cermin raksasa yang memantulkan kembali jutaan teks yang pernah diketik umat manusia?\n\nDalam bab pembuka ini, kita menelusuri batas tipis antara pemrosesan informasi mekanis dan makna sejati dari pemahaman. Kecerdasan buatan dapat merangkum ribuan buku dalam sekejap mata, tetapi belum pernah merasakan kesedihan saat menatap jendela basah di malam hari.",
            'status' => 'published',
        ]);

        $chCom1_2 = Chapter::create([
            'book_id' => $bookCom1->id,
            'chapter_number' => 2,
            'title' => 'Ruang yang Tersisa untuk Keintiman Manusia',
            'content' => "Jika algoritma mampu memproduksi puisi dalam hitungan detik, mengapa kita masih terharu membaca bait puisi yang ditulis tangan oleh orang terkasih?\n\nKarena nilai karya manusia tidak semata-mata terletak pada susunan katanya, melainkan pada kerentanan hati (*vulnerability*) yang melatarbelakanginya. Kita membaca karya manusia lain untuk merasa bahwa kita tidak sendirian di dunia ini.",
            'status' => 'published',
        ]);

        // Community Book 2 (Lestari Dewi)
        $bookCom2 = Book::create([
            'book_code' => 'BK-002',
            'user_id' => $authorLestari->id,
            'category_id' => $categories['fiksi-sastra']->id,
            'title' => 'Hujan di Pinggir Batavia',
            'slug' => 'hujan-di-pinggir-batavia',
            'synopsis' => 'Kisah tentang pertemuan tak sengaja di gerbong kereta senja, kenangan yang tersapu aroma tanah basah, dan janji yang tak sempat terucap di kota metropolitan.',
            'cover_path' => null,
            'status' => 'published',
            'views_count' => 1650,
        ]);

        $chCom2_1 = Chapter::create([
            'book_id' => $bookCom2->id,
            'chapter_number' => 1,
            'title' => 'Senja di Stasiun Manggarai',
            'content' => "Lampu peron menyala satu per satu saat langit berubah keabuan. Udara membawa bau minyak kereta bercampur aroma gorengan dari emperan jalan.\n\nNirmala berdiri di dekat tiang nomor tujuh, memeluk map tebal berisi draft naskah lamanya. Kereta dari arah Bogor datang dengan derit rem yang memekakkan telinga. Di antara kerumunan penumpang yang bergegas, sepasang mata menatapnya dari balik kaca gerbong ketiga. Pandangan itu seakan menghentikan waktu.",
            'status' => 'published',
        ]);

        $chCom2_2 = Chapter::create([
            'book_id' => $bookCom2->id,
            'chapter_number' => 2,
            'title' => 'Kisah Secangkir Kopi Dingin',
            'content' => "Kedai kopi kecil itu terletak di gang sempit berjarak seratus meter dari stasiun. Hujan deras akhirnya turun, membasahi jalanan aspal yang retak-retak.\n\n\"Kopi tubruk tanpa gula,\" kata pria itu pelan. Nirmala tersenyum kecut. Sudah tujuh tahun sejak terakhir kali mereka duduk berhadapan seperti ini.",
            'status' => 'published',
        ]);

        // Community Book 3 (Budi Santoso)
        $bookCom3 = Book::create([
            'book_code' => 'BK-003',
            'user_id' => $authorBudi->id,
            'category_id' => $categories['pengembangan-diri']->id,
            'title' => 'Seni Bekerja Lambat',
            'slug' => 'seni-bekerja-lambat',
            'synopsis' => 'Melawan kultus kecepatan dan kelelahan kronis dengan membangun ritme kerja yang tenang, terarah, dan berkelanjutan.',
            'cover_path' => null,
            'status' => 'published',
            'views_count' => 740,
        ]);

        $chCom3_1 = Chapter::create([
            'book_id' => $bookCom3->id,
            'chapter_number' => 1,
            'title' => 'Ilusi Kesibukan dan Efisiensi Palsu',
            'content' => "Kita sering membanggakan kalender yang penuh sesak dan puluhan tab peramban yang terbuka. Kita mengira kesibukan adalah sinonim dari produktivitas.\n\nFaktanya, sebagian besar kesibukan hanyalah pelarian dari rasa cemas ketika dihadapkan pada keheningan. Pekerjaan yang benar-benar bernilai tinggi membutuhkan konsentrasi tunggal yang mendalam, bukan multitasking yang dangkal.",
            'status' => 'published',
        ]);

        // Community Book 4 (Draft by Ahmad Dahlan)
        Book::create([
            'book_code' => 'BK-004',
            'user_id' => $authorAhmad->id,
            'category_id' => $categories['bisnis-ekonomi']->id,
            'title' => 'Jaringan yang Tak Pernah Tidur',
            'slug' => 'jaringan-yang-tak-pernah-tidur',
            'synopsis' => 'Analisis mendalam mengenai ekonomi data, kapitalisme pengawasan, dan cara individu mempertahankan otonomi finansial.',
            'cover_path' => null,
            'status' => 'draft',
            'views_count' => 0,
        ]);

        $this->call(CuratedBookChaptersSeeder::class);
        $this->call(BookCoversSeeder::class);

        // 4. Follows
        // Ahmad follows Lestari
        DB::table('follows')->insert([
            ['follower_id' => $authorAhmad->id, 'following_id' => $authorLestari->id, 'created_at' => now()],
            ['follower_id' => $authorBudi->id, 'following_id' => $authorAhmad->id, 'created_at' => now()],
            ['follower_id' => $authorLestari->id, 'following_id' => $authorAhmad->id, 'created_at' => now()],
            ['follower_id' => $authorBudi->id, 'following_id' => $authorLestari->id, 'created_at' => now()],
        ]);

        // 5. Bookmarks
        Bookmark::create(['user_id' => $authorAhmad->id, 'book_id' => $bookAdm1->id]);
        Bookmark::create(['user_id' => $authorAhmad->id, 'book_id' => $bookCom2->id]);
        Bookmark::create(['user_id' => $authorBudi->id, 'book_id' => $bookAdm1->id]);
        Bookmark::create(['user_id' => $authorBudi->id, 'book_id' => $bookCom1->id]);

        // 6. Reading Histories
        ReadingHistory::create([
            'user_id' => $authorAhmad->id,
            'book_id' => $bookAdm1->id,
            'last_chapter_id' => $chAdm1_2->id,
        ]);
        ReadingHistory::create([
            'user_id' => $authorAhmad->id,
            'book_id' => $bookCom2->id,
            'last_chapter_id' => $chCom2_1->id,
        ]);
        ReadingHistory::create([
            'user_id' => $authorBudi->id,
            'book_id' => $bookCom1->id,
            'last_chapter_id' => $chCom1_1->id,
        ]);

        // 7. Comments
        Comment::create([
            'chapter_id' => $chAdm1_1->id,
            'user_id' => $authorAhmad->id,
            'body' => 'Sangat sepakat dengan gagasan bahwa whitespace adalah napas tata letak visual. Terlalu banyak aplikasi saat ini terasa sesak seperti pasar malam.',
            'created_at' => now()->subHours(6),
        ]);

        Comment::create([
            'chapter_id' => $chAdm1_1->id,
            'user_id' => $authorBudi->id,
            'body' => 'Membaca tulisan ini memberi rasa tenang tersendiri. Gaya editorial Aksara benar-benar terbukti lewat pengalaman bacanya.',
            'created_at' => now()->subHours(4),
        ]);

        Comment::create([
            'chapter_id' => $chCom1_1->id,
            'user_id' => $authorLestari->id,
            'body' => 'Kutipan tentang kerentanan hati (*vulnerability*) sangat menyentuh Mas Ahmad. Itulah alasan kita tetap menulis.',
            'created_at' => now()->subHours(12),
        ]);

        // 8. Site visits (past 14 days)
        $dailyVisits = [
            13 => 24,
            12 => 28,
            11 => 35,
            10 => 31,
            9 => 42,
            8 => 39,
            7 => 47,
            6 => 52,
            5 => 49,
            4 => 58,
            3 => 64,
            2 => 61,
            1 => 72,
            0 => 78, // today
        ];

        foreach ($dailyVisits as $daysAgo => $count) {
            $date = now()->subDays($daysAgo)->toDateString();
            for ($i = 0; $i < $count; $i++) {
                $hash = hash('sha256', "visitor-{$daysAgo}-{$i}-".Str::random(8));
                SiteVisit::create([
                    'visitor_hash' => $hash,
                    'user_id' => ($i % 3 === 0) ? $authorAhmad->id : null,
                    'visit_date' => $date,
                    'created_at' => now()->subDays($daysAgo)->startOfDay()->addMinutes($i * 15),
                ]);
            }
        }
    }
}
