@extends('layouts.app')

@section('content')

<div class="max-w-5xl mx-auto">

    <div class="flex justify-between items-center mb-6">

        <h1 class="text-3xl font-bold text-gray-800">
            Edit Buku
        </h1>

        <a href="{{ route('books.index') }}"
           class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">

            Kembali

        </a>

    </div>

    <div class="bg-white rounded-xl shadow-lg p-6">

        <form action="{{ route('books.update',$book->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="grid md:grid-cols-2 gap-5">

                <div>

                    <label class="block mb-2 font-medium">
                        Kategori
                    </label>

                    <select
                        name="category_id"
                        class="w-full border rounded-lg p-3"
                        required>

                        @foreach($categories as $category)

                            <option
                                value="{{ $category->id }}"
                                {{ $book->category_id == $category->id ? 'selected' : '' }}>

                                {{ $category->nama_kategori }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div>

                    <label class="block mb-2 font-medium">
                        Kode Buku
                    </label>

                    <input
                        type="text"
                        name="kode_buku"
                        value="{{ $book->kode_buku }}"
                        class="w-full border rounded-lg p-3"
                        required>

                </div>

                <div>

                    <label class="block mb-2 font-medium">
                        Judul Buku
                    </label>

                    <input
                        type="text"
                        name="judul"
                        value="{{ $book->judul }}"
                        class="w-full border rounded-lg p-3"
                        required>

                </div>

                <div>

                    <label class="block mb-2 font-medium">
                        Penulis
                    </label>

                    <input
                        type="text"
                        name="penulis"
                        value="{{ $book->penulis }}"
                        class="w-full border rounded-lg p-3"
                        required>

                </div>

                <div>

                    <label class="block mb-2 font-medium">
                        Penerbit
                    </label>

                    <input
                        type="text"
                        name="penerbit"
                        value="{{ $book->penerbit }}"
                        class="w-full border rounded-lg p-3"
                        required>

                </div>

                <div>

                    <label class="block mb-2 font-medium">
                        Tahun Terbit
                    </label>

                    <input
                        type="number"
                        name="tahun_terbit"
                        value="{{ $book->tahun_terbit }}"
                        class="w-full border rounded-lg p-3"
                        required>

                </div>

                <div>

                    <label class="block mb-2 font-medium">
                        Stok
                    </label>

                    <input
                        type="number"
                        name="stok"
                        value="{{ $book->stok }}"
                        class="w-full border rounded-lg p-3"
                        required>

                </div>

                <div>

                    <label class="block mb-2 font-medium">
                        Ganti Cover
                    </label>

                    <input
                        type="file"
                        name="cover"
                        class="w-full border rounded-lg p-3">

                </div>

            </div>

            @if($book->cover)

            <div class="mt-5">

                <label class="block mb-2 font-medium">
                    Cover Saat Ini
                </label>

                <img
                    src="{{ asset('storage/'.$book->cover) }}"
                    class="w-40 rounded-lg shadow">

            </div>

            @endif

            <div class="mt-5">

                <label class="block mb-2 font-medium">
                    Deskripsi
                </label>

                <textarea
                    name="deskripsi"
                    rows="5"
                    class="w-full border rounded-lg p-3">{{ $book->deskripsi }}</textarea>

            </div>

            <div class="mt-6 flex gap-3">

                <button
                    type="submit"
                    class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-3 rounded-lg">

                    Update Buku

                </button>

                <a href="{{ route('books.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg">

                    Batal

                </a>

            </div>

        </form>

    </div>

</div>

@endsection