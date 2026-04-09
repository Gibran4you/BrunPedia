<?php

require 'vendor/autoload.php';

use App\Models\Book;

// Simulate what KatalogController does
$query = Book::with('category');
$books = $query->latest()->paginate(12);

echo "=== KATALOG CONTROLLER DEBUG ===\n\n";
echo "Total books di database: " . Book::count() . "\n";
echo "Books dalam pagination (halaman 1): " . $books->count() . "\n\n";

if ($books->count() > 0) {
    $firstBook = $books->first();
    echo "Book Pertama:\n";
    echo "  ID: " . $firstBook->id . "\n";
    echo "  Title: " . $firstBook->title . "\n";
    echo "  Price: " . ($firstBook->price ? $firstBook->price : 'NULL') . "\n";
    echo "  Price Type: " . gettype($firstBook->price) . "\n";
    echo "  Category: " . ($firstBook->category ? $firstBook->category->name : 'NULL') . "\n";

    echo "\n\nSemua Books pada Halaman 1:\n";
    foreach ($books as $book) {
        $priceStatus = $book->price ? '✅' : '❌ NULL';
        echo "  - {$book->title} | Harga: " . ($book->price ? 'Rp ' . number_format($book->price, 0, ',', '.') : 'NONE') . " $priceStatus\n";
    }
} else {
    echo "❌ TIDAK ADA BOOKS!\n";
}
