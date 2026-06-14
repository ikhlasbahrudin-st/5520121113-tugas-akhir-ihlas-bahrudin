<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPERPUS - Sistem Informasi Perpustakaan</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">

    <nav class="bg-blue-900 text-white shadow-lg">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">

            <h1 class="text-2xl font-bold">
                SIPERPUS
            </h1>

            <div class="space-x-3">

                @auth
                    <a href="{{ route('dashboard') }}"
                       class="bg-yellow-500 px-4 py-2 rounded">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="bg-green-500 px-4 py-2 rounded">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                       class="bg-blue-500 px-4 py-2 rounded">
                        Register
                    </a>
                @endauth

            </div>

        </div>
    </nav>

    <section class="container mx-auto px-6 py-20">

        <div class="grid md:grid-cols-2 gap-10 items-center">

            <div>

                <h1 class="text-5xl font-bold text-blue-900 mb-6">
                    Sistem Informasi Perpustakaan Digital
                </h1>

                <p class="text-gray-600 text-lg mb-8">
                    SIPERPUS membantu mahasiswa dan pustakawan
                    dalam mengelola koleksi buku, peminjaman,
                    pengembalian, dan monitoring perpustakaan
                    secara digital.
                </p>

                <a href="{{ route('login') }}"
                   class="bg-blue-900 text-white px-6 py-3 rounded-lg">
                    Mulai Sekarang
                </a>

            </div>

            <div>
                <img src="https://images.unsplash.com/photo-1521587760476-6c12a4b040da"
                     alt="Perpustakaan"
                     class="rounded-xl shadow-lg">
            </div>

        </div>

    </section>

    <section class="bg-white py-16">

        <div class="container mx-auto px-6">

            <h2 class="text-3xl font-bold text-center mb-10">
                Fitur SIPERPUS
            </h2>

            <div class="grid md:grid-cols-3 gap-8">

                <div class="bg-gray-100 p-6 rounded-lg">
                    <h3 class="font-bold text-xl mb-3">
                        Manajemen Buku
                    </h3>
                    <p>
                        Kelola data buku, kategori dan stok buku.
                    </p>
                </div>

                <div class="bg-gray-100 p-6 rounded-lg">
                    <h3 class="font-bold text-xl mb-3">
                        Peminjaman
                    </h3>
                    <p>
                        Monitoring peminjaman dan pengembalian buku.
                    </p>
                </div>

                <div class="bg-gray-100 p-6 rounded-lg">
                    <h3 class="font-bold text-xl mb-3">
                        Dashboard
                    </h3>
                    <p>
                        Statistik buku, mahasiswa dan transaksi.
                    </p>
                </div>

            </div>

        </div>

    </section>

    <footer class="bg-blue-900 text-white text-center py-4">
        © {{ date('Y') }} SIPERPUS - Sistem Informasi Perpustakaan
    </footer>

</body>
</html>