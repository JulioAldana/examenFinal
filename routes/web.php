<?php

use App\Http\Controllers\BookController;
use App\Models\Author;
use Illuminate\Support\Facades\Route;

$showAuthors = function () {
    $authors = Author::with('books')
        ->orderBy('name')
        ->get();

    return view('authors.index', compact('authors'));
};

Route::get('/', $showAuthors)->name('home');
Route::get('/authors', $showAuthors)->name('authors.index');

Route::get('/books', [BookController::class, 'index'])->name('books.index');
