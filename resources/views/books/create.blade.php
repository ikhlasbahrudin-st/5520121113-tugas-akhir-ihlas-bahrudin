@extends('layouts.app')

@section('content')

<div class="max-w-5xl mx-auto">

    <div class="flex justify-between items-center mb-6">

        <h1 class="text-3xl font-bold text-gray-800">
            Tambah Buku
        </h1>

        <a href="{{ route('books.index') }}"
            class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
            Kembali
        </a>

    </div>

    <div class="bg-white rounded-xl shadow-lg p-6">

        <form action="{{ route('books.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="grid md:grid-cols-2 gap-5">

                <div>
                    <label class="block mb-2 font-medium">Kategori</label>

                    <select name="category_id"
                            class="w-full border rounded-lg p-3"
                            required>

                        <option value="">Pilih Kategori</option>

                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">
                                {{ $category->nama_kategori }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div>
                    <label class="block mb-2 font-medium">Kode Buku</label>

                    <input type="text"
                           name="kode_buku"
                           value="{{ old('kode_buku') }}"
                           class="w-full border rounded-lg p-3"
                           required>
                </div>

                <div>
                    <label class="block mb-2 font-medium">Judul Buku</label>

                    <input type="text"
                           name="judul"
                           value="{{ old('judul') }}"
                           class="w-full border rounded-lg p-3"
                           required>
                </div>

                <div>
                    <label class="block mb-2 font-medium">Penulis</label>

                    <input type="text"
                           name="penulis"
                           value="{{ old('penulis') }}"
                           class="w-full border rounded-lg p-3"
                           required>
                </div>

                <div>
                    <label class="block mb-2 font-medium">Penerbit</label>

                    <input type="text"
                           name="penerbit"
                           value="{{ old('penerbit') }}"
                           class="w-full border rounded-lg p-3"
                           required>
                </div>

                <div>
                    <label class="block mb-2 font-medium">Tahun Terbit</label>

                    <input type="number"
                           name="tahun_terbit"
                           value="{{ old('tahun_terbit') }}"
                           class="w-full border rounded-lg p-3"
                           required>
                </div>

                <div>
                    <label class="block mb-2 font-medium">Stok</label>

                    <input type="number"
                           name="stok"
                           value="{{ old('stok') }}"
                           class="w-full border rounded-lg p-3"
                           required>
                </div>

                <div>
                    <label class="block mb-2 font-medium">Cover Buku</label>

                    <input type="file"
                           name="cover"
                           class="w-full border rounded-lg p-3">
                </div>

            </div>

            <div class="mt-5">

                <label class="block mb-2 font-medium">
                    Deskripsi
                </label>

                <textarea
                    name="deskripsi"
                    rows="5"
                    class="w-full border rounded-lg p-3">{{ old('deskripsi') }}</textarea>

            </div>

            <div class="mt-6">

                <button
                    type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg">

                    Simpan Buku

                </button>

            </div>

        </form>

    </div>

</div>

@endsection