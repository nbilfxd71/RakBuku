<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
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
                'title' => 'Harry Potter and the Philosopher\'s Stone',
                'author' => 'J.K. Rowling',
                'isbn' => '9780747532699',
                'category_id' => 1,
                'description' => 'Petualangan seorang penyihir muda di sekolah sihir Hogwarts',
                'total_quantity' => 5,
                'available_quantity' => 5,
                'publisher' => 'Bloomsbury',
                'publication_year' => 1997,
            ],
            [
                'title' => 'The Lord of the Rings',
                'author' => 'J.R.R. Tolkien',
                'isbn' => '9780544003415',
                'category_id' => 1,
                'description' => 'Epos fantasi tentang perjalanan menemukan cincin gaib',
                'total_quantity' => 3,
                'available_quantity' => 3,
                'publisher' => 'HarperCollins',
                'publication_year' => 1954,
            ],
            [
                'title' => 'Sapiens',
                'author' => 'Yuval Noah Harari',
                'isbn' => '9780062316097',
                'category_id' => 2,
                'description' => 'Sejarah singkat umat manusia dari zaman batu hingga modern',
                'total_quantity' => 4,
                'available_quantity' => 4,
                'publisher' => 'Harper',
                'publication_year' => 2011,
            ],
            [
                'title' => 'Clean Code',
                'author' => 'Robert C. Martin',
                'isbn' => '9780132350884',
                'category_id' => 3,
                'description' => 'Panduan menulis kode yang rapi dan mudah dipahami',
                'total_quantity' => 6,
                'available_quantity' => 6,
                'publisher' => 'Prentice Hall',
                'publication_year' => 2008,
            ],
            [
                'title' => 'The Lean Startup',
                'author' => 'Eric Ries',
                'isbn' => '9780670921602',
                'category_id' => 4,
                'description' => 'Metodologi membangun startup yang sukses dengan cepat',
                'total_quantity' => 5,
                'available_quantity' => 5,
                'publisher' => 'Crown Business',
                'publication_year' => 2011,
            ],
            [
                'title' => 'Thinking, Fast and Slow',
                'author' => 'Daniel Kahneman',
                'isbn' => '9780374533557',
                'category_id' => 2,
                'description' => 'Tentang cara otak manusia membuat keputusan',
                'total_quantity' => 3,
                'available_quantity' => 3,
                'publisher' => 'Farrar, Straus and Giroux',
                'publication_year' => 2011,
            ],
            [
                'title' => 'The Art of War',
                'author' => 'Sun Tzu',
                'isbn' => '9780486425872',
                'category_id' => 5,
                'description' => 'Strategi militer kuno yang masih relevan untuk bisnis modern',
                'total_quantity' => 4,
                'available_quantity' => 4,
                'publisher' => 'Dover',
                'publication_year' => 2002,
            ],
            [
                'title' => 'Atomic Habits',
                'author' => 'James Clear',
                'isbn' => '9780735211292',
                'category_id' => 2,
                'description' => 'Cara membangun kebiasaan baik dan menghilangkan kebiasaan buruk',
                'total_quantity' => 7,
                'available_quantity' => 7,
                'publisher' => 'Avery',
                'publication_year' => 2018,
            ],
            [
                'title' => 'The Midnight Library',
                'author' => 'Matt Haig',
                'isbn' => '9780525555023',
                'category_id' => 1,
                'description' => 'Petualangan menemukan kehidupan alternatif yang bisa kita jalani',
                'total_quantity' => 4,
                'available_quantity' => 4,
                'publisher' => 'Viking',
                'publication_year' => 2020,
            ],
            [
                'title' => 'Educated',
                'author' => 'Tara Westover',
                'isbn' => '9780399590504',
                'category_id' => 2,
                'description' => 'Memoar mengharukan tentang perjalanan pendidikan seorang wanita',
                'total_quantity' => 5,
                'available_quantity' => 5,
                'publisher' => 'Random House',
                'publication_year' => 2018,
            ],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}
