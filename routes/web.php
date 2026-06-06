<?php

use App\Models\Author;
use App\Models\Book;
use Illuminate\Support\Facades\Route;

$showAuthors = function () {
    $authors = Author::with('books')
        ->orderBy('name')
        ->get();

    return view('authors.index', compact('authors'));
};

Route::get('/', $showAuthors)->name('home');
Route::get('/authors', $showAuthors)->name('authors.index');

Route::get('/books', function () {
    $books = Book::with('author')
        ->orderBy('title')
        ->get();

    return view('books.index', compact('books'));
})->name('books.index');
