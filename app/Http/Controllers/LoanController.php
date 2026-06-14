<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Book;
use App\Models\User;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Loan::with([
            'user',
            'book'
        ])->latest()->paginate(10);

        return view(
            'loans.index',
            compact('loans')
        );
    }

    public function create()
    {
        $users = User::where(
            'role',
            'mahasiswa'
        )->get();

        $books = Book::all();

        return view(
            'loans.create',
            compact('users', 'books')
        );
    }

    public function store(Request $request)
    {
        Loan::create([
            'user_id' => $request->user_id,
            'book_id' => $request->book_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => 'dipinjam'
        ]);

        return redirect()
            ->route('loans.index')
            ->with('success', 'Peminjaman berhasil');
    }

    public function show(Loan $loan)
    {
        return view(
            'loans.show',
            compact('loan')
        );
    }

    public function edit(Loan $loan)
    {
        $users = User::all();
        $books = Book::all();

        return view(
            'loans.edit',
            compact('loan', 'users', 'books')
        );
    }

    public function update(Request $request, Loan $loan)
    {
        $loan->update($request->all());

        return redirect()
            ->route('loans.index')
            ->with('success', 'Data berhasil diubah');
    }

    public function destroy(Loan $loan)
    {
        $loan->delete();

        return redirect()
            ->route('loans.index')
            ->with('success', 'Data berhasil dihapus');
    }

    public function riwayat()
{
    $loans = Loan::with(['book'])
        ->where('user_id', auth()->id())
        ->latest()
        ->get();

    return view('mahasiswa.loans.riwayat', compact('loans'));
}
}