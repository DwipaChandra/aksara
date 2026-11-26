<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookCoversSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $covers = [
            'manifesto-desain-editorial-modern' => 'assets/img/cover-manifesto-desain-editorial.svg',
            'menulis-esai-yang-bernyawa' => 'assets/img/cover-menulis-esai.svg',
            'antologi-cerpen-aksara-volume-i' => 'assets/img/cover-antologi-cerpen.svg',
            'kecerdasan-buatan-dan-jiwa-manusia' => 'assets/img/cover-ai-jiwa-manusia.svg',
            'hujan-di-pinggir-batavia' => 'assets/img/cover-hujan-batavia.svg',
            'seni-bekerja-lambat' => 'assets/img/cover-seni-bekerja-lambat.svg',
            'jaringan-yang-tak-pernah-tidur' => 'assets/img/cover-jaringan-data.svg',
            'start-with-why' => 'https://covers.openlibrary.org/b/id/6395237-M.jpg',
            'outliers' => 'https://covers.openlibrary.org/b/id/10021591-M.jpg',
            'zero-to-one' => 'https://covers.openlibrary.org/b/id/9002334-M.jpg',
            'good-to-great' => 'https://covers.openlibrary.org/b/id/7431270-M.jpg',
            'dare-to-lead' => 'https://covers.openlibrary.org/b/id/10304768-M.jpg',
            'quiet' => 'https://covers.openlibrary.org/b/id/7079753-M.jpg',
            'grit' => 'https://covers.openlibrary.org/b/id/7438753-M.jpg',
        ];

        foreach ($covers as $slug => $coverPath) {
            Book::where('slug', $slug)->update(['cover_path' => $coverPath]);
        }
    }
}
