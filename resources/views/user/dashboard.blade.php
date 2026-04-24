@extends('layouts.app')

@section('title', 'User Dashboard')

@section('content')
<div class="mb-6 sm:mb-8">
    <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold text-gray-900 mb-2">Dashboard Saya</h1>
    <p class="text-sm sm:text-base text-gray-600">Halo {{ Auth::user()->name }}! 👋</p>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 sm:gap-6 mb-8 sm:mb-12">
    <div class="bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl shadow-lg p-4 sm:p-6 text-white">
        <div class="text-2xl sm:text-3xl mb-2">📚</div>
        <h3 class="text-xs sm:text-sm font-medium opacity-90 mb-1">Sedang Dipinjam</h3>
        <p class="text-2xl sm:text-3xl font-bold">{{ $activeBorrowings }}</p>
    </div>

    <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-4 sm:p-6 text-white">
        <div class="text-2xl sm:text-3xl mb-2">✓</div>
        <h3 class="text-xs sm:text-sm font-medium opacity-90 mb-1">Total Peminjaman</h3>
        <p class="text-2xl sm:text-3xl font-bold">{{ $totalBorrowings }}</p>
    </div>

    <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-4 sm:p-6 text-white">
        <div class="text-2xl sm:text-3xl mb-2">📖</div>
        <h3 class="text-xs sm:text-sm font-medium opacity-90 mb-1">Jelajahi Buku</h3>
        <p class="text-2xl sm:text-3xl font-bold"><a href="{{ route('books.index') }}" class="hover:underline">Lihat</a></p>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 mb-8 sm:mb-12">
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6">
            <h2 class="text-xl sm:text-2xl font-bold text-gray-900 mb-4">📚 Riwayat Peminjaman Saya</h2>
            
            @if($myBorrowings->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-gray-200">
                                <th class="text-left py-2 px-2 sm:py-3 sm:px-4 font-semibold text-gray-700 text-xs sm:text-sm">Judul Buku</th>
                                <th class="text-left py-2 px-2 sm:py-3 sm:px-4 font-semibold text-gray-700 text-xs sm:text-sm">Tanggal Peminjaman</th>
                                <th class="text-left py-2 px-2 sm:py-3 sm:px-4 font-semibold text-gray-700 text-xs sm:text-sm">Jatuh Tempo</th>
                                <th class="text-left py-2 px-2 sm:py-3 sm:px-4 font-semibold text-gray-700 text-xs sm:text-sm">Status</th>
                                <th class="text-left py-2 px-2 sm:py-3 sm:px-4 font-semibold text-gray-700 text-xs sm:text-sm">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($myBorrowings as $borrowing)
                                <tr class="border-b border-gray-100 hover:bg-gray-50">
                                    <td class="py-2 px-2 sm:py-4 sm:px-4 text-gray-900 text-xs sm:text-sm">{{ $borrowing->book->title }}</td>
                                    <td class="py-2 px-2 sm:py-4 sm:px-4 text-gray-600 text-xs sm:text-sm">{{ $borrowing->borrowed_at->format('d M Y') }}</td>
                                    <td class="py-2 px-2 sm:py-4 sm:px-4 text-gray-600 text-xs sm:text-sm">{{ $borrowing->due_date->format('d M Y') }}</td>
                                    <td class="py-2 px-2 sm:py-4 sm:px-4">
                                        @if($borrowing->status === 'active')
                                            <span class="inline-block px-2 py-1 sm:px-3 sm:py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-semibold">Sedang Dipinjam</span>
                                        @elseif($borrowing->status === 'returned')
                                            <span class="inline-block px-2 py-1 sm:px-3 sm:py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">Dikembalikan</span>
                                        @elseif($borrowing->status === 'pending')
                                            <span class="inline-block px-2 py-1 sm:px-3 sm:py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-semibold">Menunggu Persetujuan</span>
                                        @elseif($borrowing->status === 'approved')
                                            <span class="inline-block px-2 py-1 sm:px-3 sm:py-1 bg-purple-100 text-purple-800 rounded-full text-xs font-semibold">Disetujui - Ambil Buku</span>
                                        @elseif($borrowing->status === 'rejected')
                                            <span class="inline-block px-2 py-1 sm:px-3 sm:py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold">Ditolak</span>
                                        @else
                                            <span class="inline-block px-2 py-1 sm:px-3 sm:py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold">Terlambat</span>
                                        @endif
                                    </td>
                                    <td class="py-2 px-2 sm:py-4 sm:px-4">
                                        <div class="flex gap-1 sm:gap-2 flex-wrap">
                                            <a href="{{ route('borrowings.show', $borrowing) }}" class="text-indigo-600 hover:text-indigo-700 font-semibold text-xs sm:text-sm">Lihat</a>
                                            @if($borrowing->status === 'approved')
                                                <form action="{{ route('borrowings.pickup', $borrowing) }}" method="POST" class="inline" onsubmit="return confirm('Ambil buku ini sekarang? Pastikan Anda datang ke perpustakaan.');">
                                                    @csrf
                                                    <button type="submit" class="text-purple-600 hover:text-purple-700 font-semibold text-xs sm:text-sm">📚 Ambil</button>
                                                </form>
                                            @elseif($borrowing->status === 'borrowed')
                                                <form action="{{ route('borrowings.return', $borrowing) }}" method="POST" class="inline" onsubmit="return confirm('Kembalikan buku ini?');">
                                                    @csrf
                                                    <button type="submit" class="text-green-600 hover:text-green-700 font-semibold text-xs sm:text-sm">Kembalikan</button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $myBorrowings->links() }}
                </div>
            @else
                <p class="text-gray-600 text-center py-8">Anda belum meminjam buku. <a href="{{ route('books.index') }}" class="text-indigo-600 hover:text-indigo-700 font-semibold">Jelajahi buku sekarang</a></p>
            @endif
        </div>
    </div>

    <div>
        <div class="bg-indigo-50 border border-indigo-200 rounded-xl p-4 sm:p-6 h-full">
            <h2 class="text-base sm:text-lg font-bold text-indigo-900 mb-4">📌 Panduan Cepat</h2>
            <ul class="space-y-3 text-xs sm:text-sm text-indigo-800">
                <li class="flex items-start">
                    <span class="font-bold mr-2">1.</span>
                    <span>Kunjungi halaman <a href="{{ route('books.index') }}" class="underline">Buku</a> untuk melihat koleksi</span>
                </li>
                <li class="flex items-start">
                    <span class="font-bold mr-2">2.</span>
                    <span>Klik tombol "Pinjam" pada buku pilihan</span>
                </li>
                <li class="flex items-start">
                    <span class="font-bold mr-2">3.</span>
                    <span>Pilih tanggal pengembalian dan ajukan permintaan</span>
                </li>
                <li class="flex items-start">
                    <span class="font-bold mr-2">4.</span>
                    <span>Tunggu persetujuan dari admin</span>
                </li>
                <li class="flex items-start">
                    <span class="font-bold mr-2">5.</span>
                    <span>Setelah disetujui, ambil buku di perpustakaan</span>
                </li>
                <li class="flex items-start">
                    <span class="font-bold mr-2">6.</span>
                    <span>Kembalikan melalui halaman riwayat peminjaman</span>
                </li>
            </ul>
        </div>
    </div>
</div>
@endsection
