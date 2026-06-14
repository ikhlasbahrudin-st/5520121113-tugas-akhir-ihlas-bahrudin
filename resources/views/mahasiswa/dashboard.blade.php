@extends('layouts.mahasiswa')

@section('content')

<div class="mb-8">

    <h1 class="text-3xl font-bold text-gray-800">
        Dashboard Mahasiswa
    </h1>

    <p class="text-gray-500 mt-2">
        Selamat datang, {{ auth()->user()->name }}
    </p>

</div>

<!-- Statistik -->

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

    <div class="bg-white p-6 rounded-xl shadow">

        <h3 class="text-gray-500 text-sm">
            Total Buku
        </h3>

        <h2 class="text-4xl font-bold text-blue-600 mt-2">
            {{ $totalBooks }}
        </h2>

    </div>

    <div class="bg-white p-6 rounded-xl shadow">

        <h3 class="text-gray-500 text-sm">
            Total Pinjaman Saya
        </h3>

        <h2 class="text-4xl font-bold text-green-600 mt-2">
            {{ $myLoans }}
        </h2>

    </div>

    <div class="bg-white p-6 rounded-xl shadow">

        <h3 class="text-gray-500 text-sm">
            Sedang Dipinjam
        </h3>

        <h2 class="text-4xl font-bold text-orange-500 mt-2">
            {{ $activeLoans }}
        </h2>

    </div>

</div>

<!-- Profil -->

<div class="bg-white rounded-xl shadow p-6 mb-8">

    <h2 class="text-xl font-bold mb-4">
        Profil Mahasiswa
    </h2>

    <table class="w-full">

        <tr>
            <td class="py-2 font-semibold w-40">
                Nama
            </td>
            <td>
                {{ auth()->user()->name }}
            </td>
        </tr>

        <tr>
            <td class="py-2 font-semibold">
                Email
            </td>
            <td>
                {{ auth()->user()->email }}
            </td>
        </tr>

        <tr>
            <td class="py-2 font-semibold">
                Role
            </td>
            <td>
                {{ auth()->user()->role }}
            </td>
        </tr>

    </table>

</div>

<!-- Buku Terbaru -->

<div class="bg-white rounded-xl shadow">

    <div class="p-5 border-b">

        <h2 class="text-xl font-bold">
            Buku Terbaru
        </h2>

    </div>

    <div class="overflow-x-auto">

        <table class="w-full">

            <thead class="bg-gray-100">

                <tr>

                    <th class="p-3 text-left">
                        Kode
                    </th>

                    <th class="p-3 text-left">
                        Judul
                    </th>

                    <th class="p-3 text-left">
                        Penulis
                    </th>

                    <th class="p-3 text-left">
                        Stok
                    </th>

                </tr>

            </thead>

            <tbody>

                @forelse($latestBooks as $book)

                <tr class="border-b hover:bg-gray-50">

                    <td class="p-3">
                        {{ $book->kode_buku }}
                    </td>

                    <td class="p-3">
                        {{ $book->judul }}
                    </td>

                    <td class="p-3">
                        {{ $book->penulis }}
                    </td>

                    <td class="p-3">
                        {{ $book->stok }}
                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="4" class="text-center p-5">

                        Belum ada data buku

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection