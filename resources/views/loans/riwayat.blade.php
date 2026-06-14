<h1>Riwayat Peminjaman</h1>

<table border="1" cellpadding="8">
    <tr>
        <th>Judul Buku</th>
        <th>Tanggal Pinjam</th>
        <th>Tanggal Kembali</th>
        <th>Status</th>
    </tr>

    @foreach ($loans as $loan)
        <tr>
            <td>{{ $loan->book->judul ?? '-' }}</td>
            <td>{{ $loan->tanggal_pinjam }}</td>
            <td>{{ $loan->tanggal_kembali }}</td>
            <td>{{ $loan->status }}</td>
        </tr>
    @endforeach
</table>