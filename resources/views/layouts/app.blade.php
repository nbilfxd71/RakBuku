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
        <nav class="bg-white shadow-md">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <div class="flex items-center">
                        <a href="{{ route('dashboard') }}" class="text-2xl font-bold text-indigo-600">📚 RakBuku</a>
                    </div>
                    <div class="hidden md:flex items-center space-x-8">
                        <a href="{{ route('books.index') }}" class="text-gray-700 hover:text-indigo-600">Buku</a>
                        <a href="{{ route('borrowings.index') }}" class="text-gray-700 hover:text-indigo-600">Transaksi</a>
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('categories.index') }}" class="text-gray-700 hover:text-indigo-600">Kategori</a>
                            <a href="{{ route('users.index') }}" class="text-gray-700 hover:text-indigo-600">Anggota</a>
                            <a href="{{ route('fine-settings.show') }}" class="text-gray-700 hover:text-indigo-600">⚙️ Denda</a>
                        @endif
                    </div>
                    <div class="flex items-center space-x-4">
                        <div id="live-clock" class="text-sm text-gray-600 font-mono"></div>
                        <span class="text-sm text-gray-600">{{ Auth::user()->name }}</span>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium">Logout</button>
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
            document.getElementById('live-clock').textContent = formattedTime;
        }

        // Update clock immediately
        updateClock();

        // Update every second
        setInterval(updateClock, 1000);
    </script>
</body>
</html>
