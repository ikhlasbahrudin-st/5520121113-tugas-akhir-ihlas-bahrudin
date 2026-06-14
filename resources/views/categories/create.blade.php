@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-bold mb-5">
    Tambah Kategori
</h1>

<form method="POST"
      action="{{ route('categories.store') }}">

    @csrf

    <input
        type="text"
        name="nama_kategori"
        class="border w-full p-3 rounded"
        placeholder="Nama Kategori">

    <button
        class="bg-blue-500 text-white px-5 py-2 rounded mt-3">

        Simpan

    </button>

</form>

@endsection