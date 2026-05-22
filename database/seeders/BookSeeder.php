<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $books = [
            [
                'title' => 'Pemrograman Web Modern',
                'author' => 'Nur Alam',
                'isbn' => '9786022251116',
                'publisher' => 'Penerbit Teknologi',
                'year_published' => 2024,
                'description' => 'Buku komprehensif tentang teknologi web modern termasuk HTML, CSS, JavaScript, dan framework populer.',
                'quantity' => 5,
                'available_quantity' => 5,
                'category' => 'Teknologi',
            ],
            [
                'title' => 'Manajemen Perpustakaan',
                'author' => 'Siti Aisyah',
                'isbn' => '9786020320157',
                'publisher' => 'Penerbit Manajemen',
                'year_published' => 2023,
                'description' => 'Panduan lengkap manajemen perpustakaan modern dengan sistem digital dan pengelolaan koleksi.',
                'quantity' => 8,
                'available_quantity' => 8,
                'category' => 'Manajemen',
            ],
            [
                'title' => 'Sejarah Perpustakaan Indonesia',
                'author' => 'Budi Hartono',
                'isbn' => '9786021234567',
                'publisher' => 'Penerbit Sejarah',
                'year_published' => 2022,
                'description' => 'Sejarah lengkap perkembangan perpustakaan di Indonesia dari masa kolonia hingga modern.',
                'quantity' => 6,
                'available_quantity' => 6,
                'category' => 'Sejarah',
            ],
            [
                'title' => 'The Clean Code',
                'author' => 'Robert C. Martin',
                'isbn' => '9780132350884',
                'publisher' => 'Prentice Hall',
                'year_published' => 2008,
                'description' => 'Pedoman praktis menulis kode yang bersih, mudah dibaca, dan dapat dipelihara.',
                'quantity' => 4,
                'available_quantity' => 4,
                'category' => 'Teknologi',
            ],
            [
                'title' => 'Design Patterns',
                'author' => 'Gang of Four',
                'isbn' => '9780201633610',
                'publisher' => 'Addison-Wesley',
                'year_published' => 1994,
                'description' => 'Katalog lengkap design patterns yang sering digunakan dalam software engineering.',
                'quantity' => 3,
                'available_quantity' => 3,
                'category' => 'Teknologi',
            ],
            [
                'title' => 'Laravel untuk Pemula',
                'author' => 'Ahmad Sudrajat',
                'isbn' => '9786022256879',
                'publisher' => 'Elex Media',
                'year_published' => 2023,
                'description' => 'Tutorial lengkap belajar Laravel framework dari dasar hingga membuat aplikasi production-ready.',
                'quantity' => 7,
                'available_quantity' => 7,
                'category' => 'Teknologi',
            ],
            [
                'title' => 'Psikologi Manusia',
                'author' => 'Dr. Bambang Suharto',
                'isbn' => '9786024924567',
                'publisher' => 'Penerbit Psikologi',
                'year_published' => 2021,
                'description' => 'Pengenalan dasar tentang psikologi manusia dan perilaku dalam kehidupan sehari-hari.',
                'quantity' => 5,
                'available_quantity' => 5,
                'category' => 'Psikologi',
            ],
            [
                'title' => 'Belajar Data Science',
                'author' => 'Dr. Hendro Subrata',
                'isbn' => '9786024950123',
                'publisher' => 'Penerbit Data',
                'year_published' => 2023,
                'description' => 'Panduan praktis belajar data science dengan Python dan machine learning.',
                'quantity' => 6,
                'available_quantity' => 6,
                'category' => 'Teknologi',
            ],
            [
                'title' => 'Filsafat Timur dan Barat',
                'author' => 'Prof. Mudji Sutrisno',
                'isbn' => '9786021298456',
                'publisher' => 'Penerbit Filsafat',
                'year_published' => 2022,
                'description' => 'Perbandingan filsafat tradisional timur dengan pemikiran filsafat barat modern.',
                'quantity' => 4,
                'available_quantity' => 4,
                'category' => 'Filsafat',
            ],
            [
                'title' => 'Ekonomi Digital',
                'author' => 'Dr. Bambang Sukamto',
                'isbn' => '9786025678901',
                'publisher' => 'Penerbit Ekonomi',
                'year_published' => 2024,
                'description' => 'Analisis mendalam tentang ekonomi digital dan transformasi bisnis di era internet.',
                'quantity' => 5,
                'available_quantity' => 5,
                'category' => 'Ekonomi',
            ],
            [
                'title' => 'Seni Berkomunikasi Efektif',
                'author' => 'Mas Adit',
                'isbn' => '9786027654321',
                'publisher' => 'Penerbit Komunikasi',
                'year_published' => 2023,
                'description' => 'Tips dan trik berkomunikasi efektif dalam kehidupan personal dan profesional.',
                'quantity' => 8,
                'available_quantity' => 8,
                'category' => 'Komunikasi',
            ],
            [
                'title' => 'Kesehatan Mental di Era Digital',
                'author' => 'Dr. Dwi Hardiana',
                'isbn' => '9786028765432',
                'publisher' => 'Penerbit Kesehatan',
                'year_published' => 2024,
                'description' => 'Panduan menjaga kesehatan mental di tengah kemajuan teknologi dan internet.',
                'quantity' => 6,
                'available_quantity' => 6,
                'category' => 'Kesehatan',
            ],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}
