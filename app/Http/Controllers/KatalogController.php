<?php

namespace App\Http\Controllers;

use App\Models\Book;

class KatalogController extends Controller
{
    public function index()
    {
        $books = Book::with('category')
            ->latest()
            ->paginate(12);

        return view(
            'katalog.index',
            compact('books')
        );
    }
}