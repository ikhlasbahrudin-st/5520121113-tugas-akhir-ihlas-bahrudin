<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPERPUS - Sistem Informasi Perpustakaan</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        #sidebar::-webkit-scrollbar {
            width: 6px;
        }

        #sidebar::-webkit-scrollbar-thumb {
            background: #3b82f6;
            border-radius: 20px;
        }

        #sidebar::-webkit-scrollbar-track {
            background: #1e3a8a;
        }
    </style>
</head>

<body class="bg-slate-100">

<!-- Overlay Mobile -->
<div id="overlay"
     class="fixed inset-0 bg-black/50 z-30 hidden lg:hidden"
     onclick="toggleSidebar()">
</div>

<!-- SIDEBAR -->
<aside id="sidebar"
       class="fixed top-0 left-0 z-40 w-64 h-screen bg-blue-900 text-white shadow-xl overflow-y-auto transform -translate-x-full lg:translate-x-0 transition-all duration-300">

    <!-- Logo -->
    <div class="p-6 border-b border-blue-800">

        <div class="flex items-center justify-between">

            <div>
                <h2 class="text-2xl font-bold">📚 SIPERPUS</h2>
                <p class="text-sm text-blue-200">Sistem Informasi Perpustakaan</p>
            </div>

            <button onclick="toggleSidebar()" class="lg:hidden text-xl">✕</button>

        </div>

    </div>

    <!-- CONTENT SIDEBAR -->
    <div class="flex flex-col justify-between h-[calc(100vh-96px)]">

        <!-- MENU -->
        <nav class="p-4 space-y-2">

            {{-- ================= ADMIN ================= --}}
            @if(auth()->user()->role == 'admin')

                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg transition
                   {{ request()->routeIs('dashboard') ? 'bg-blue-700 shadow' : 'hover:bg-blue-800' }}">
                    🏠 Dashboard
                </a>

                <a href="{{ route('categories.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg transition
                   {{ request()->routeIs('categories.*') ? 'bg-blue-700 shadow' : 'hover:bg-blue-800' }}">
                    📂 Kategori
                </a>

                <a href="{{ route('books.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg transition
                   {{ request()->routeIs('books.*') ? 'bg-blue-700 shadow' : 'hover:bg-blue-800' }}">
                    📖 Buku
                </a>

                <a href="{{ route('loans.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg transition
                   {{ request()->routeIs('loans.*') ? 'bg-blue-700 shadow' : 'hover:bg-blue-800' }}">
                    🔄 Peminjaman
                </a>

            {{-- ================= MAHASISWA ================= --}}
            @else

                <a href="{{ url('/mahasiswa/dashboard') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-blue-800">
                    🏠 Dashboard
                </a>

                <a href="{{ url('/mahasiswa/books') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-blue-800">
                    📖 Buku
                </a>

                <a href="{{ url('/mahasiswa/loans') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-blue-800">
                    📑 Riwayat Pinjaman
                </a>

            @endif

        </nav>

        <!-- LOGOUT -->
        <div class="p-4 border-t border-blue-800">

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button class="w-full bg-red-500 hover:bg-red-600 py-3 rounded-lg font-semibold transition">
                    Logout
                </button>

            </form>

        </div>

    </div>
</aside>

<!-- MAIN CONTENT -->
<div class="lg:ml-64 min-h-screen flex flex-col">

    <!-- HEADER -->
    <header class="sticky top-0 z-20 bg-white shadow-sm">

        <div class="px-4 lg:px-8 py-4 flex items-center justify-between">

            <div class="flex items-center gap-4">

                <button onclick="toggleSidebar()" class="lg:hidden text-2xl">☰</button>

                <div>
                    <h1 class="text-xl font-bold text-slate-700">SIPERPUS</h1>
                    <p class="text-xs text-gray-500">Sistem Informasi Perpustakaan</p>
                </div>

            </div>

            <div class="flex items-center gap-3">

                <div class="text-right">
                    <p class="font-semibold text-slate-700">
                        {{ auth()->user()->name ?? 'Guest' }}
                    </p>
                    <p class="text-xs text-gray-500">
                        {{ auth()->user()->role ?? 'User' }}
                    </p>
                </div>

                <div class="w-10 h-10 rounded-full bg-blue-900 text-white flex items-center justify-center font-bold">
                    {{ strtoupper(substr(auth()->user()->name ?? 'U',0,1)) }}
                </div>

            </div>

        </div>

    </header>

    <!-- CONTENT -->
    <main class="flex-1 p-4 lg:p-8">

        @if(session('success'))
            <div class="mb-5 bg-green-500 text-white p-4 rounded-lg shadow">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 bg-red-500 text-white p-4 rounded-lg shadow">
                <ul class="list-disc ml-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')

    </main>

</div>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');

        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
    }
</script>

</body>
</html>