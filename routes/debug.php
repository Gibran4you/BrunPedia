<?php

use Illuminate\Support\Facades\Route;
use App\Models\Book;
use App\Models\Category;

Route::get('/debug/books', function () {
    $books = Book::with('category')->get();

    echo "<h1>📚 DEBUG: Daftar Buku di Database</h1>";
    echo "<p><strong>Total Buku:</strong> " . $books->count() . "</p>";

    if ($books->isEmpty()) {
        echo "<p style='color: red; font-weight: bold;'>❌ TIDAK ADA BUKU! Jalankan: php artisan db:seed --class=BookSeeder</p>";
    } else {
        echo "<table border='1' cellpadding='10' style='border-collapse: collapse; margin-top: 20px;'>";
        echo "<tr style='background-color: #f0f0f0;'>
                <th>ID</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Status Harga</th>
              </tr>";

        foreach ($books as $book) {
            $priceStatus = $book->price ? '✅ Ada' : '❌ NULL';
            $priceDisplay = $book->price ? 'Rp ' . number_format($book->price, 0, ',', '.') : 'TIDAK ADA';

            echo "<tr>
                    <td>{$book->id}</td>
                    <td>{$book->title}</td>
                    <td>{$book->author}</td>
                    <td>" . ($book->category ? $book->category->name : 'N/A') . "</td>
                    <td><strong>$priceDisplay</strong></td>
                    <td>{$book->stock}</td>
                    <td>$priceStatus</td>
                  </tr>";
        }

        echo "</table>";
    }

    echo "<hr>";
    echo "<h2>Jika Table Kosong atau Harga NULL, Jalankan:</h2>";
    echo "<pre style='background-color: #f5f5f5; padding: 10px; border-radius: 5px;'>
php artisan migrate:reset
php artisan migrate
php artisan db:seed --class=CategorySeeder
php artisan db:seed --class=BookSeeder
    </pre>";
});

Route::get('/debug/categories', function () {
    $categories = Category::withCount('books')->get();

    echo "<h1>📂 DEBUG: Daftar Kategori</h1>";
    echo "<p><strong>Total Kategori:</strong> " . $categories->count() . "</p>";

    echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
    echo "<tr style='background-color: #f0f0f0;'><th>ID</th><th>Nama Kategori</th><th>Jumlah Buku</th></tr>";

    foreach ($categories as $cat) {
        echo "<tr><td>{$cat->id}</td><td>{$cat->name}</td><td>{$cat->books_count}</td></tr>";
    }

    echo "</table>";
});
