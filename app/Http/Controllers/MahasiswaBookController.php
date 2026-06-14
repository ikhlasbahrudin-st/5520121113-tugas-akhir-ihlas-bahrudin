<?php

namespace App\Http\Controllers;

use App\Models\Book;

class MahasiswaBookController extends Controller
{
    public function index()
    {
        $books = Book::with('category')
            ->latest()
            ->paginate(12);

        return view(
            'mahasiswa.books.index',
            compact('books')
        );
    }

    public function show(Book $book)
    {
        return view(
            'mahasiswa.books.show',
            compact('book')
        );
    }
}