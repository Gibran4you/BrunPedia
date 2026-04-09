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
                'title' => 'Laskar Pelangi',
                'author' => 'Andrea Hirata',
                'description' => 'Cerita tentang perjuangan anak-anak di Kepulauan Belitong untuk mengejar pendidikan.',
                'price' => 89500,
                'stock' => 15,
                'isbn' => '978-9793054726',
                'category_id' => 1, // Fiksi
            ],
            [
                'title' => 'Sapiens',
                'author' => 'Yuval Noah Harari',
                'description' => 'Sejarah singkat umat manusia dari era Stone Age hingga modern era.',
                'price' => 125000,
                'stock' => 10,
                'isbn' => '978-0062316097',
                'category_id' => 2, // Non-Fiksi
            ],
            [
                'title' => 'Clean Code',
                'author' => 'Robert C. Martin',
                'description' => 'Panduan menulis kode yang bersih, mudah dibaca, dan maintainable.',
                'price' => 215000,
                'stock' => 8,
                'isbn' => '978-0132350884',
                'category_id' => 3, // Teknologi
            ],
            [
                'title' => 'The Lean Startup',
                'author' => 'Eric Ries',
                'description' => 'Metodologi untuk membangun startup dengan pendekatan iteratif dan eksperimental.',
                'price' => 145000,
                'stock' => 12,
                'isbn' => '978-0307887894',
                'category_id' => 4, // Bisnis
            ],
            [
                'title' => 'Atomic Habits',
                'author' => 'James Clear',
                'description' => 'Mengubah hidup melalui kebiasaan kecil yang dilakukan secara konsisten.',
                'price' => 129000,
                'stock' => 20,
                'isbn' => '978-0735211292',
                'category_id' => 5, // Self-Help
            ],
            [
                'title' => 'Perahu Kertas',
                'author' => 'Dewi Lestari',
                'description' => 'Kisah cinta dan petualangan dua orang muda melalui Indonesia.',
                'price' => 99000,
                'stock' => 18,
                'isbn' => '978-9793068559',
                'category_id' => 1, // Fiksi
            ],
            [
                'title' => 'One Piece Volume 1',
                'author' => 'Eiichiro Oda',
                'description' => 'Adventure manga tentang Monkey D. Luffy mencari One Piece.',
                'price' => 58000,
                'stock' => 25,
                'isbn' => '978-3473585069',
                'category_id' => 6, // Komik
            ],
            [
                'title' => 'The Phoenix Project',
                'author' => 'Gene Kim, Kevin Behr, George Spafford',
                'description' => 'Novel tentang DevOps dan transformasi digital dalam perusahaan.',
                'price' => 185000,
                'stock' => 7,
                'isbn' => '978-0988262935',
                'category_id' => 3, // Teknologi
            ],
            [
                'title' => 'Bulan',
                'author' => 'Tere Liye',
                'description' => 'Kisah seorang remaja putri dengan misteri masa lalunya.',
                'price' => 85000,
                'stock' => 22,
                'isbn' => '978-9793068122',
                'category_id' => 1, // Fiksi
            ],
            [
                'title' => 'Good to Great',
                'author' => 'Jim Collins',
                'description' => 'Analisis mendalam tentang perusahaan yang berhasil dari baik menjadi hebat.',
                'price' => 155000,
                'stock' => 11,
                'isbn' => '978-0066620992',
                'category_id' => 4, // Bisnis
            ],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}
