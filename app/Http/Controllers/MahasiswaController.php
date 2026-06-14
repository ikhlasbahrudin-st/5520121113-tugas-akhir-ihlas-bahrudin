<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;

class MahasiswaController extends Controller
{
    public function dashboard()
    {
        $totalBooks = Book::count();

        $myLoans = Loan::where('user_id', auth()->id())->count();

        $activeLoans = Loan::where('user_id', auth()->id())
            ->where('status', 'dipinjam')
            ->count();

        // 🔥 TAMBAHAN INI
        $latestBooks = Book::latest()->take(5)->get();

        return view('mahasiswa.dashboard', compact(
            'totalBooks',
            'myLoans',
            'activeLoans',
            'latestBooks' // 🔥 jangan lupa ini
        ));
    }
}