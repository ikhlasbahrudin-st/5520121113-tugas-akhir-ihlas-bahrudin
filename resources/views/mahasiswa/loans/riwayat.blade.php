@extends('layouts.app')

@section('content')

<div class="max-w-6xl mx-auto p-6">

    <h1 class="text-2xl font-bold text-gray-800 mb-6">
        Riwayat Peminjaman
    </h1>

    <div class="bg-white shadow-md rounded-lg overflow-hidden">

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-600">

                <thead class="text-xs text-gray-700 uppercase bg-gray-100">
                    <tr>
                        <th class="px-6 py-3">Buku</th>
                        <th class="px-6 py-3">Tanggal Pinjam</th>
                        <th class="px-6 py-3">Tanggal Kembali</th>
                        <th class="px-6 py-3">Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($loans as $loan)
                        <tr class="border-b hover:bg-gray-50">

                            <td class="px-6 py-4 font-medium text-gray-900">
                                {{ $loan->book->judul ?? '-' }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $loan->tanggal_pinjam }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $loan->tanggal_kembali }}
                            </td>

                            <td class="px-6 py-4">
                                @if ($loan->status == 'dipinjam')
                                    <span class="px-3 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700">
                                        Dipinjam
                                    </span>
                                @else
                                    <span class="px-3 py-1 text-xs rounded-full bg-green-100 text-green-700">
                                        Dikembalikan
                                    </span>
                                @endif
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-6 text-gray-500">
                                Belum ada riwayat peminjaman
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

</div>

@endsection