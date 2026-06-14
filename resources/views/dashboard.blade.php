@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold mb-6">
    Dashboard SIPERPUS
</h1>

<div class="grid grid-cols-4 gap-5">

    <div class="bg-white p-5 rounded shadow">
        <h3 class="font-bold">Total Buku</h3>
        <p class="text-3xl">{{ $totalBuku }}</p>
    </div>

    <div class="bg-white p-5 rounded shadow">
        <h3 class="font-bold">Kategori</h3>
        <p class="text-3xl">{{ $totalKategori }}</p>
    </div>

    <div class="bg-white p-5 rounded shadow">
        <h3 class="font-bold">Mahasiswa</h3>
        <p class="text-3xl">{{ $totalMahasiswa }}</p>
    </div>

    <div class="bg-white p-5 rounded shadow">
        <h3 class="font-bold">Peminjaman</h3>
        <p class="text-3xl">{{ $totalPinjaman }}</p>
    </div>

</div>

@endsection