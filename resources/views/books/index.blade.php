@extends('layouts.app')

@section('content')

<div class="flex flex-col md:flex-row md:justify-between md:items-center mb-6">

    <div>
        <h1 class="text-3xl font-bold text-gray-800">
            Data Buku
        </h1>

        <p class="text-gray-500">
            Kelola data buku perpustakaan
        </p>
    </div>

    <a href="{{ route('books.create') }}"
       class="mt-3 md:mt-0 bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg shadow">

        + Tambah Buku

    </a>

</div>

<div class="bg-white rounded-xl shadow overflow-x-auto">

    <table class="w-full min-w-[1000px]">

        <thead>

            <tr class="bg-gray-100 text-gray-700">

                <th class="p-4 text-left">Cover</th>
                <th class="p-4 text-left">Kode</th>
                <th class="p-4 text-left">Judul</th>
                <th class="p-4 text-left">Kategori</th>
                <th class="p-4 text-left">Penulis</th>
                <th class="p-4 text-left">Penerbit</th>
                <th class="p-4 text-center">Tahun</th>
                <th class="p-4 text-center">Stok</th>
                <th class="p-4 text-center">Aksi</th>

            </tr>

        </thead>

        <tbody>

        @forelse($books as $book)

            <tr class="border-b hover:bg-gray-50">

                <td class="p-4">

                    @if($book->cover)

                        <img
                            src="{{ asset('storage/'.$book->cover) }}"
                            class="w-14 h-20 object-cover rounded shadow">

                    @else

                        <div class="w-14 h-20 bg-gray-200 rounded flex items-center justify-center">

                            📚

                        </div>

                    @endif

                </td>

                <td class="p-4 font-medium">
                    {{ $book->kode_buku }}
                </td>

                <td class="p-4">
                    {{ $book->judul }}
                </td>

                <td class="p-4">
                    {{ $book->category->nama_kategori ?? '-' }}
                </td>

                <td class="p-4">
                    {{ $book->penulis }}
                </td>

                <td class="p-4">
                    {{ $book->penerbit }}
                </td>

                <td class="p-4 text-center">
                    {{ $book->tahun_terbit }}
                </td>

                <td class="p-4 text-center">

                    @if($book->stok > 5)

                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                            {{ $book->stok }}
                        </span>

                    @elseif($book->stok > 0)

                        <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">
                            {{ $book->stok }}
                        </span>

                    @else

                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">
                            Habis
                        </span>

                    @endif

                </td>

                <td class="p-4">

                    <div class="flex gap-2 justify-center">

    <a href="{{ route('books.show',$book->id) }}"
       class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
        Detail
    </a>

    <a href="{{ route('books.edit',$book->id) }}"
       class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">
        Edit
    </a>

    <form action="{{ route('books.destroy',$book->id) }}"
          method="POST"
          onsubmit="return confirm('Yakin ingin menghapus buku ini?')">

        @csrf
        @method('DELETE')

        <button
            type="submit"
            class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">

            Hapus

        </button>

    </form>

</div>
                </td>

            </tr>

        @empty

            <tr>

                <td colspan="9" class="text-center p-10 text-gray-500">

                    Data buku belum tersedia

                </td>

            </tr>

        @endforelse

        </tbody>

    </table>

</div>

<div class="mt-5">

    {{ $books->links() }}

</div>

@endsection