<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CuratedBooksSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        $categories = Category::whereIn('slug', [
            'pengembangan-diri',
            'bisnis-ekonomi',
            'filsafat',
            'fiksi-sastra',
            'sains-alam',
            'teknologi-desain',
        ])->get()->keyBy('slug');

        $books = [
            ['The Psychology of Money', 'Morgan Housel', 'bisnis-ekonomi', 'Cerita dan perilaku manusia di balik keputusan finansial, risiko, kesuksesan, dan kebahagiaan.'],
            ['Atomic Habits', 'James Clear', 'pengembangan-diri', 'Cara membangun kebiasaan baik dan mengurangi kebiasaan buruk melalui perubahan kecil yang konsisten.'],
            ['Deep Work', 'Cal Newport', 'pengembangan-diri', 'Strategi untuk berkonsentrasi tanpa gangguan dalam dunia yang dipenuhi distraksi digital.'],
            ['Ikigai: The Japanese Secret', 'Hector Garcia & Francesc Miralles', 'pengembangan-diri', 'Telaah tentang arah hidup, rasa memiliki, dan keseimbangan untuk menjalani kehidupan yang bermakna.'],
            ['Sapiens', 'Yuval Noah Harari', 'filsafat', 'Narasi ringkas evolusi manusia dari kumpulan pemburu hingga membentuk peradaban modern.'],
            ['Homo Deus', 'Yuval Noah Harari', 'filsafat', 'Refleksi tentang masa depan manusia di tengah kemajuan teknologi, data, dan bioteknologi.'],
            ['The 48 Laws of Power', 'Robert Greene', 'bisnis-ekonomi', 'Kajian strategis tentang kekuasaan, pengaruh, dinamika hierarki, dan politik organisasi.'],
            ['Rich Dad Poor Dad', 'Robert T. Kiyosaki', 'bisnis-ekonomi', 'Pelajaran keuangan dasar tentang aset, kewirausahaan, dan cara memandang uang secara berbeda.'],
            ['The 7 Habits of Highly Effective People', 'Stephen R. Covey', 'pengembangan-diri', 'Prinsip karakter dan kebiasaan yang mendukung efektivitas pribadi serta kepemimpinan.'],
            ['Thinking, Fast and Slow', 'Daniel Kahneman', 'filsafat', 'Eksplorasi dua sistem berpikir manusia dan berbagai bias yang memengaruhi keputusan.'],
            ['The Alchemist', 'Paulo Coelho', 'fiksi-sastra', 'Novel alegoris tentang pencarian, keberanian, dan makna dari perjalanan menemukan tujuan hidup.'],
            ['Man\'s Search for Meaning', 'Viktor E. Frankl', 'filsafat', 'Pengalaman hidup Frankl dan gagasan logoterapi tentang pencarian makna dalam penderitaan.'],
            ['The Lean Startup', 'Eric Ries', 'bisnis-ekonomi', 'Metode membangun dan menguji produk baru secara iteratif dengan pembelajaran berbasis eksperimen.'],
            ['The Intelligent Investor', 'Benjamin Graham', 'bisnis-ekonomi', 'Pendekatan klasik investasi bernilai dan disiplin pengelolaan risiko pasar.'],
            ['The Power of Habit', 'Charles Duhigg', 'pengembangan-diri', 'Bagaimana kebiasaan terbentuk dan bagaimana individu serta organisasi dapat mengubahnya.'],
            ['A Brief History of Time', 'Stephen Hawking', 'sains-alam', 'Penjelasan populer tentang alam semesta, waktu, lubang hitam, dan asal-usul kosmos.'],
            ['Cosmos', 'Carl Sagan', 'sains-alam', 'Perjalanan lintas ruang dan waktu untuk mengenal alam semesta dan tempat manusia di dalamnya.'],
            ['The Four Agreements', 'Don Miguel Ruiz', 'filsafat', 'Empat pedoman praktis untuk membangun kebebasan pribadi, integritas, dan hubungan yang sehat.'],
            ['Harry Potter and the Philosopher\'s Stone', 'J. K. Rowling', 'fiksi-sastra', 'Novel fantasi tentang persahabatan, keberanian, dan seorang anak yang menemukan tempatnya di dunia sihir.'],
            ['The Hobbit', 'J. R. R. Tolkien', 'fiksi-sastra', 'Petualangan fantasi tentang Bilbo Baggins, perjalanan berbahaya, dan keberanian yang tumbuh di luar dugaan.'],
            ['1984', 'George Orwell', 'fiksi-sastra', 'Novel distopia tentang pengawasan, propaganda, bahasa, dan ketahanan pikiran individu.'],
            ['To Kill a Mockingbird', 'Harper Lee', 'fiksi-sastra', 'Kisah tentang masa kanak-kanak, keadilan, prasangka, dan empati di sebuah kota kecil.'],
            ['The Subtle Art of Not Giving a F*ck', 'Mark Manson', 'pengembangan-diri', 'Refleksi populer tentang memilih nilai yang penting dan menerima bahwa hidup selalu memiliki keterbatasan.'],
            ['Steve Jobs', 'Walter Isaacson', 'teknologi-desain', 'Biografi tentang kehidupan, karya, dan gagasan desain pendiri Apple.'],
            ['The Midnight Library', 'Matt Haig', 'fiksi-sastra', 'Novel tentang penyesalan, kemungkinan hidup, dan menemukan alasan untuk tetap menjalani hari.'],
        ];

        $realCoverAssets = [
            'the-psychology-of-money' => 'assets/img/optimized/book-psychology-of-money.jpg',
            'atomic-habits' => 'assets/img/optimized/book-atomic-habits.jpg',
            'deep-work' => 'assets/img/optimized/book-deep-work.jpg',
            'ikigai-the-japanese-secret' => 'assets/img/optimized/book-ikigai.jpg',
            'sapiens' => 'assets/img/optimized/book-sapiens.jpg',
            'thinking-fast-and-slow' => 'assets/img/optimized/book-thinking-fast-and-slow.jpg',
            'the-alchemist' => 'assets/img/optimized/book-alchemist.jpg',
            'mans-search-for-meaning' => 'assets/img/optimized/book-man-search-for-meaning.jpg',
            'steve-jobs' => 'assets/img/optimized/book-steve-jobs.jpg',
            'the-midnight-library' => 'assets/img/optimized/book-midnight-library.jpg',
        ];

        $openLibraryCoverIds = [
            'homo-deus' => 14060659,
            'the-48-laws-of-power' => 6424160,
            'rich-dad-poor-dad' => 8315603,
            'the-7-habits-of-highly-effective-people' => 10079937,
            'the-lean-startup' => 7104760,
            'the-intelligent-investor' => 36434,
            'the-power-of-habit' => 9078085,
            'a-brief-history-of-time' => 10432365,
            'cosmos' => 8283901,
            'the-four-agreements' => 924521,
            'harry-potter-and-the-philosophers-stone' => 15155833,
            'the-hobbit' => 14627509,
            '1984' => 9267242,
            'to-kill-a-mockingbird' => 14351077,
            'the-subtle-art-of-not-giving-a-fck' => 8231990,
        ];

        $retiredSlugs = [
            'start-with-why',
            'outliers',
            'zero-to-one',
            'good-to-great',
            'dare-to-lead',
            'quiet',
            'grit',
        ];

        foreach (Book::whereIn('slug', $retiredSlugs)->get() as $retiredBook) {
            $retiredBook->book_code = 'ARC-'.$retiredBook->id;
            $retiredBook->status = 'draft';
            $retiredBook->save();
        }

        foreach ($books as $index => [$title, $author, $categorySlug, $synopsis]) {
            $slug = Str::slug($title);

            Book::updateOrCreate(
                ['slug' => $slug],
                [
                    'book_code' => 'CUR-'.str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT),
                    'user_id' => $admin->id,
                    'category_id' => $categories[$categorySlug]->id,
                    'title' => $title,
                    'author_name' => $author,
                    'synopsis' => $synopsis,
                    'cover_path' => $realCoverAssets[$slug]
                        ?? (isset($openLibraryCoverIds[$slug])
                            ? 'https://covers.openlibrary.org/b/id/'.$openLibraryCoverIds[$slug].'-M.jpg'
                            : null),
                    'status' => 'published',
                    'views_count' => 1200 - ($index * 17),
                ],
            );
        }
    }
}
