<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPERPUS Mahasiswa</title>

    @vite(['resources/css/app.css','resources/js/app.js'])

    <style>
        #sidebar::-webkit-scrollbar{
            width:6px;
        }

        #sidebar::-webkit-scrollbar-thumb{
            background:#2563eb;
            border-radius:20px;
        }
    </style>
</head>

<body class="bg-slate-100">

<div id="overlay"
     onclick="toggleSidebar()"
     class="fixed inset-0 bg-black/50 z-30 hidden lg:hidden">
</div>

<!-- Sidebar -->
<aside id="sidebar"
class="fixed top-0 left-0 z-40 w-64 h-screen bg-blue-900 text-white shadow-xl overflow-y-auto transform -translate-x-full lg:translate-x-0 transition duration-300">

    <div class="p-6 border-b border-blue-800">

        <h2 class="text-2xl font-bold">
            📚 SIPERPUS
        </h2>

        <p class="text-sm text-blue-200">
            Portal Mahasiswa
        </p>

    </div>

    <div class="flex flex-col justify-between h-[calc(100vh-90px)]">

        <nav class="p-4 space-y-2">

            <a href="{{ route('mahasiswa.dashboard') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-lg
            {{ request()->routeIs('mahasiswa.dashboard') ? 'bg-blue-700' : 'hover:bg-blue-800' }}">

                🏠 Dashboard

            </a>

            <a href="{{ route('mahasiswa.books.index') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-lg
            {{ request()->routeIs('mahasiswa.books.*') ? 'bg-blue-700' : 'hover:bg-blue-800' }}">

                📚 Daftar Buku

            </a>

            <a href="{{ route('mahasiswa.loans.index') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-lg
            {{ request()->routeIs('mahasiswa.loans.*') ? 'bg-blue-700' : 'hover:bg-blue-800' }}">

                🔄 Riwayat Peminjaman

            </a>

            <a href="{{ route('profile.edit') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-lg
            {{ request()->routeIs('profile.*') ? 'bg-blue-700' : 'hover:bg-blue-800' }}">

                👤 Profil

            </a>

        </nav>

        <div class="p-4 border-t border-blue-800">

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button
                class="w-full bg-red-500 hover:bg-red-600 py-3 rounded-lg">

                    Logout

                </button>

            </form>

        </div>

    </div>

</aside>

<div class="lg:ml-64 min-h-screen flex flex-col">

    <header class="bg-white shadow">

        <div class="px-4 lg:px-8 py-4 flex justify-between items-center">

            <div class="flex items-center gap-4">

                <button
                onclick="toggleSidebar()"
                class="lg:hidden text-2xl">

                    ☰

                </button>

                <div>

                    <h1 class="font-bold text-slate-700">
                        Portal Mahasiswa
                    </h1>

                    <p class="text-xs text-gray-500">
                        SIPERPUS
                    </p>

                </div>

            </div>

            <div class="flex items-center gap-3">

                <div class="text-right">

                    <p class="font-semibold">

                        {{ auth()->user()->name }}

                    </p>

                    <p class="text-xs text-gray-500">

                        Mahasiswa

                    </p>

                </div>

                <div class="w-10 h-10 bg-blue-900 text-white rounded-full flex items-center justify-center">

                    {{ strtoupper(substr(auth()->user()->name,0,1)) }}

                </div>

            </div>

        </div>

    </header>

    <main class="flex-1 p-4 lg:p-8">

        @if(session('success'))

            <div class="bg-green-500 text-white p-4 rounded-lg mb-5">

                {{ session('success') }}

            </div>

        @endif

        @yield('content')

    </main>

</div>

<script>

function toggleSidebar(){

    document
        .getElementById('sidebar')
        .classList
        .toggle('-translate-x-full');

    document
        .getElementById('overlay')
        .classList
        .toggle('hidden');
}

</script>

</body>
</html>