<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - RakBuku</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    @if(Auth::check())
        <nav class="bg-white shadow-sm border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between py-4">
                    <div class="flex items-center gap-3">
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-2xl font-extrabold tracking-tight text-indigo-600">
                            <span class="text-3xl">📚</span>
                            <span>RakBuku</span>
                        </a>
                        <span class="hidden sm:inline-block px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 text-sm font-medium">Perpustakaan Digital</span>
                    </div>

                    <div class="flex items-center justify-between gap-3 md:gap-6">
                        <div class="hidden md:flex items-center gap-2 rounded-full bg-gray-100 px-4 py-2">
                            <span class="text-sm text-gray-500">Halo,</span>
                            <span class="text-sm font-semibold text-gray-800">{{ Auth::user()->name }}</span>
                        </div>
                        <button id="navToggle" type="button" class="md:hidden inline-flex items-center justify-center rounded-full border border-gray-200 bg-white p-2 text-gray-600 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <span class="sr-only">Buka menu</span>
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                        </button>
                    </div>
                </div>
            </div>

            <div id="mobileMenu" class="md:hidden hidden border-t border-gray-200 bg-white">
                <div class="space-y-2 px-4 py-4">
                    <a href="{{ route('books.index') }}" class="block rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-gray-700 hover:border-indigo-300 hover:bg-indigo-50 transition">Buku</a>
                    <a href="{{ route('borrowings.index') }}" class="block rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-gray-700 hover:border-indigo-300 hover:bg-indigo-50 transition">Transaksi</a>
                    @if(Auth::user()->isAdmin())
                        <a href="{{ route('categories.index') }}" class="block rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-gray-700 hover:border-indigo-300 hover:bg-indigo-50 transition">Kategori</a>
                        <a href="{{ route('users.index') }}" class="block rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-gray-700 hover:border-indigo-300 hover:bg-indigo-50 transition">Anggota</a>
                        <a href="{{ route('borrowings.index', ['status' => 'active']) }}" class="block rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-gray-700 hover:border-indigo-300 hover:bg-indigo-50 transition">Pengembalian</a>
                        <a href="{{ route('fine-settings.show') }}" class="block rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-gray-700 hover:border-indigo-300 hover:bg-indigo-50 transition">⚙️ Denda</a>
                    @endif
                    <a href="{{ route('borrowings.request') }}" class="block rounded-xl bg-indigo-600 px-4 py-3 text-center text-sm font-semibold text-white hover:bg-indigo-700 transition">Ajukan Peminjaman</a>
                    <div class="pt-3 border-t border-gray-200">
                        <div class="text-sm font-semibold text-gray-800">{{ Auth::user()->name }}</div>
                        <div class="text-xs text-gray-500">{{ Auth::user()->email }}</div>
                        <form action="{{ route('logout') }}" method="POST" class="mt-3">
                            @csrf
                            <button type="submit" class="w-full rounded-full border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-600 hover:bg-red-100 transition">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>
    @endif

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if($errors->any())
            <div class="mb-4 bg-red-50 border border-red-200 rounded-lg p-4">
                <h3 class="text-red-800 font-semibold mb-2">Kesalahan:</h3>
                <ul class="text-red-700 text-sm">
                    @foreach($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(session('success'))
            <div class="mb-4 bg-green-50 border border-green-200 rounded-lg p-4 text-green-800">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 bg-red-50 border border-red-200 rounded-lg p-4 text-red-800">
                ✗ {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </div>

    <script>
        function updateClock() {
            const clockElement = document.getElementById('live-clock');
            if (clockElement) {
                const now = new Date();
                const options = {
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    timeZone: 'Asia/Jakarta'
                };
                const formattedTime = now.toLocaleDateString('id-ID', options);
                clockElement.textContent = formattedTime;
            }
        }

        // Update clock immediately if element exists
        updateClock();

        // Update every second if element exists
        if (document.getElementById('live-clock')) {
            setInterval(updateClock, 1000);
        }

        const navToggle = document.getElementById('navToggle');
        const mobileMenu = document.getElementById('mobileMenu');

        if (navToggle && mobileMenu) {
            navToggle.addEventListener('click', function () {
                mobileMenu.classList.toggle('hidden');
            });
        }
    </script>
</body>
</html>
