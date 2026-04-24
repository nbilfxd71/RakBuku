@extends('layouts.app')

@section('title', 'Kelola Transaksi')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h1 class="text-4xl font-bold text-gray-900 mb-2">📋 Kelola Transaksi</h1>
        <p class="text-gray-600">Lihat dan kelola semua riwayat peminjaman</p>
    </div>
    @if(Auth::user()->isAdmin())
        <a href="{{ route('borrowings.create') }}" class="px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 font-semibold">
            + Buat Transaksi
        </a>
    @endif
</div>

<div class="bg-white rounded-xl shadow-lg p-6 mb-8">
    <form action="{{ route('borrowings.index') }}" method="GET" class="space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama anggota, kode transaksi, atau judul buku..."
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu Persetujuan</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Disetujui</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Sedang Dipinjam</option>
                    <option value="returned" {{ request('status') === 'returned' ? 'selected' : '' }}>Dikembalikan</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-semibold">
                🔍 Cari
            </button>
        </div>
    </form>
</div>

@if($borrowings->count() > 0)
    <div class="overflow-x-auto bg-white rounded-xl shadow-lg">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-100 border-b border-gray-200">
                    <th class="text-left py-4 px-6 font-semibold text-gray-700">Kode</th>
                    <th class="text-left py-4 px-6 font-semibold text-gray-700">Anggota</th>
                    <th class="text-left py-4 px-6 font-semibold text-gray-700">Judul Buku</th>
                    <th class="text-left py-4 px-6 font-semibold text-gray-700">Tanggal Pinjam</th>
                    <th class="text-left py-4 px-6 font-semibold text-gray-700">Jatuh Tempo</th>
                    <th class="text-left py-4 px-6 font-semibold text-gray-700">Denda</th>
                    <th class="text-left py-4 px-6 font-semibold text-gray-700">Status</th>
                    <th class="text-left py-4 px-6 font-semibold text-gray-700">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($borrowings as $borrowing)
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="py-4 px-6 text-gray-900 font-mono font-medium">{{ $borrowing->transaction_code }}</td>
                        <td class="py-4 px-6 text-gray-900 font-medium">{{ $borrowing->user->name }}</td>
                        <td class="py-4 px-6 text-gray-600">{{ $borrowing->book->title }}</td>
                        <td class="py-4 px-6 text-gray-600">{{ $borrowing->borrowed_at->format('d M Y') }}</td>
                        <td class="py-4 px-6 text-gray-600">{{ $borrowing->due_date->format('d M Y') }}</td>
                        <td class="py-4 px-6">
                            @if($borrowing->isOverdue())
                                <span class="inline-block px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm font-semibold">Rp {{ number_format($borrowing->calculateFine(), 0, ',', '.') }}</span>
                            @elseif($borrowing->status === 'returned' && $borrowing->fine > 0)
                                <span class="inline-block px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-semibold">✓ Rp {{ number_format($borrowing->fine, 0, ',', '.') }}</span>
                            @else
                                <span class="inline-block px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-sm font-semibold">-</span>
                            @endif
                        </td>
                        <td class="py-4 px-6">
                            @if($borrowing->getRealTimeStatus() === 'pending')
                                <span class="inline-block px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-semibold">Menunggu Persetujuan</span>
                            @elseif($borrowing->getRealTimeStatus() === 'approved')
                                <span class="inline-block px-3 py-1 bg-purple-100 text-purple-800 rounded-full text-sm font-semibold">Disetujui</span>
                            @elseif($borrowing->getRealTimeStatus() === 'borrowed')
                                <span class="inline-block px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm font-semibold">Sedang Dipinjam</span>
                            @elseif($borrowing->getRealTimeStatus() === 'overdue')
                                <span class="inline-block px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm font-semibold">Terlambat</span>
                            @elseif($borrowing->getRealTimeStatus() === 'returned_ontime')
                                <span class="inline-block px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-semibold">Dikembalikan</span>
                            @elseif($borrowing->getRealTimeStatus() === 'returned_late')
                                <span class="inline-block px-3 py-1 bg-orange-100 text-orange-800 rounded-full text-sm font-semibold">Dikembalikan (Terlambat)</span>
                            @elseif($borrowing->getRealTimeStatus() === 'rejected')
                                <span class="inline-block px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-sm font-semibold">Ditolak</span>
                            @endif
                        </td>
                        <td class="py-4 px-6">
                            <div class="flex gap-2 flex-wrap">
                                <a href="{{ route('borrowings.show', $borrowing) }}" class="text-indigo-600 hover:text-indigo-700 font-semibold text-sm">
                                    Lihat
                                </a>
                                @if(Auth::user()->isAdmin())
                                    @if($borrowing->status === 'pending')
                                        <form action="{{ route('borrowings.approve', $borrowing) }}" method="POST" class="inline" onsubmit="return confirm('Setujui permintaan peminjaman ini?');">
                                            @csrf
                                            <button type="submit" class="text-green-600 hover:text-green-700 font-semibold text-sm">
                                                ✓ Setujui
                                            </button>
                                        </form>
                                        <form action="{{ route('borrowings.reject', $borrowing) }}" method="POST" class="inline" onsubmit="return confirm('Tolak permintaan peminjaman ini?');">
                                            @csrf
                                            <button type="submit" class="text-red-600 hover:text-red-700 font-semibold text-sm">
                                                ✗ Tolak
                                            </button>
                                        </form>
                                    @elseif($borrowing->status === 'approved')
                                        <span class="text-purple-600 text-sm">Menunggu diambil</span>
                                    @elseif($borrowing->status === 'borrowed')
                                        <form action="{{ route('borrowings.return', $borrowing) }}" method="POST" class="inline" onsubmit="return confirm('Kembalikan buku ini?');">
                                            @csrf
                                            <button type="submit" class="text-green-600 hover:text-green-700 font-semibold text-sm">
                                                Kembalikan
                                            </button>
                                        </form>
                                    @endif
                                @else
                                    @if($borrowing->status === 'approved' && $borrowing->user_id === Auth::id())
                                        <form action="{{ route('borrowings.pickup', $borrowing) }}" method="POST" class="inline" onsubmit="return confirm('Ambil buku ini sekarang?');">
                                            @csrf
                                            <button type="submit" class="text-purple-600 hover:text-purple-700 font-semibold text-sm">
                                                📚 Ambil Buku
                                            </button>
                                        </form>
                                    @elseif($borrowing->status === 'borrowed' && $borrowing->user_id === Auth::id())
                                        <form action="{{ route('borrowings.return', $borrowing) }}" method="POST" class="inline" onsubmit="return confirm('Kembalikan buku ini?');">
                                            @csrf
                                            <button type="submit" class="text-green-600 hover:text-green-700 font-semibold text-sm">
                                                Kembalikan
                                            </button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $borrowings->links() }}
    </div>
@else
    <div class="bg-white rounded-xl shadow-lg p-12 text-center">
        <p class="text-gray-600 text-lg">Tidak ada transaksi yang ditemukan.</p>
    </div>
@endif
@endsection
