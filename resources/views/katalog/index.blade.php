@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold mb-6">
    Katalog Buku
</h1>

<div class="grid grid-cols-4 gap-5">

@foreach($books as $book)

<div class="bg-white rounded shadow p-4">

    <h3 class="font-bold text-lg">
        {{ $book->judul }}
    </h3>

    <p>
        {{ $book->penulis }}
    </p>

    <p>
        {{ $book->category->nama_kategori }}
    </p>

    <p class="mt-2">
        Stok : {{ $book->stok }}
    </p>

</div>

@endforeach

</div>

@endsection