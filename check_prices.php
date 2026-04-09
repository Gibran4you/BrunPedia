<?php
require 'vendor/autoload.php';
require 'bootstrap/app.php';

use App\Models\Book;

$books = Book::select('id', 'title', 'price')->limit(5)->get();

echo "Books in Database:\n";
foreach ($books as $book) {
    echo "ID: {$book->id}, Title: {$book->title}, Price: " . ($book->price ? $book->price : 'NULL') . "\n";
}

echo "\nTotal books: " . Book::count() . "\n";
