@extends('layouts.app')

@section('content')

<div class="flex justify-between mb-5">

    <h1 class="text-2xl font-bold">
        Data Kategori
    </h1>

    <a href="{{ route('categories.create') }}"
       class="bg-blue-500 text-white px-4 py-2 rounded">

        Tambah

    </a>

</div>

<table class="w-full bg-white shadow">

    <thead>
        <tr class="bg-gray-200">
            <th class="p-3">No</th>
            <th class="p-3">Kategori</th>
            <th class="p-3">Aksi</th>
        </tr>
    </thead>

    <tbody>

        @foreach($categories as $category)

        <tr>

            <td class="p-3">
                {{ $loop->iteration }}
            </td>

            <td class="p-3">
                {{ $category->nama_kategori }}
            </td>

            <td class="p-3">

                <a href="{{ route('categories.edit',$category) }}"
                   class="bg-yellow-500 text-white px-2 py-1 rounded">
                    Edit
                </a>

                <form
                    action="{{ route('categories.destroy',$category) }}"
                    method="POST"
                    class="inline">

                    @csrf
                    @method('DELETE')

                    <button
                        onclick="return confirm('Hapus?')"
                        class="bg-red-500 text-white px-2 py-1 rounded">

                        Hapus

                    </button>

                </form>

            </td>

        </tr>

        @endforeach

    </tbody>

</table>

@endsection