<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBuku = Book::count();

        $totalKategori = Category::count();

        $totalMahasiswa = User::where(
            'role',
            'mahasiswa'
        )->count();

        $totalPinjaman = Loan::count();

        return view('dashboard', compact(
            'totalBuku',
            'totalKategori',
            'totalMahasiswa',
            'totalPinjaman'
        ));
    }
}