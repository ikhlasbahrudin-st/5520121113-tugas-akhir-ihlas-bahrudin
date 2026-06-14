@extends('layouts.app')

@section('content')

<div class="max-w-6xl mx-auto">

    <div class="flex justify-between items-center mb-6">

        <div>

            <h1 class="text-3xl font-bold text-gray-800">
                Detail Buku
            </h1>

            <p class="text-gray-500">
                Informasi lengkap buku perpustakaan
            </p>

        </div>

        <a href="{{ route('books.index') }}"
           class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-3 rounded-lg">

            Kembali

        </a>

    </div>

    <div class="bg-white rounded-xl shadow-lg overflow-hidden">

        <div class="grid md:grid-cols-3 gap-8 p-8">

            <div>

                @if($book->cover)

                    <img
                        src="{{ asset('storage/'.$book->cover) }}"
                        class="w-full rounded-lg shadow">

                @else

                    <div class="h-96 bg-gray-200 rounded-lg flex items-center justify-center text-7xl">

                        📚

                    </div>

                @endif

            </div>

            <div class="md:col-span-2">

                <table class="w-full">

                    <tbody>

                        <tr class="border-b">

                            <td class="py-4 font-semibold w-48">
                                Kode Buku
                            </td>

                            <td>
                                {{ $book->kode_buku }}
                            </td>

                        </tr>

                        <tr class="border-b">

                            <td class="py-4 font-semibold">
                                Judul Buku
                            </td>

                            <td>
                                {{ $book->judul }}
                            </td>

                        </tr>

                        <tr class="border-b">

                            <td class="py-4 font-semibold">
                                Kategori
                            </td>

                            <td>
                                {{ $book->category->nama_kategori }}
                            </td>

                        </tr>

                        <tr class="border-b">

                            <td class="py-4 font-semibold">
                                Penulis
                            </td>

                            <td>
                                {{ $book->penulis }}
                            </td>

                        </tr>

                        <tr class="border-b">

                            <td class="py-4 font-semibold">
                                Penerbit
                            </td>

                            <td>
                                {{ $book->penerbit }}
                            </td>

                        </tr>

                        <tr class="border-b">

                            <td class="py-4 font-semibold">
                                Tahun Terbit
                            </td>

                            <td>
                                {{ $book->tahun_terbit }}
                            </td>

                        </tr>

                        <tr class="border-b">

                            <td class="py-4 font-semibold">
                                Stok
                            </td>

                            <td>

                                @if($book->stok > 5)

                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">
                                        {{ $book->stok }} Buku
                                    </span>

                                @elseif($book->stok > 0)

                                    <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full">
                                        {{ $book->stok }} Buku
                                    </span>

                                @else

                                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full">
                                        Habis
                                    </span>

                                @endif

                            </td>

                        </tr>

                        <tr>

                            <td class="py-4 font-semibold align-top">
                                Deskripsi
                            </td>

                            <td>
                                {{ $book->deskripsi ?? '-' }}
                            </td>

                        </tr>

                    </tbody>

                </table>

                <div class="mt-8 flex gap-3">

                    <a href="{{ route('books.edit',$book->id) }}"
                       class="bg-yellow-500 hover:bg-yellow-600 text-white px-5 py-3 rounded-lg">

                        Edit Buku

                    </a>

                    <form action="{{ route('books.destroy',$book->id) }}"
                          method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus buku ini?')">

                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="bg-red-500 hover:bg-red-600 text-white px-5 py-3 rounded-lg">

                            Hapus Buku

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection