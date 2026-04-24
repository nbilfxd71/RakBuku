@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('content')
<a href="{{ route('borrowings.index') }}" class="text-indigo-600 hover:text-indigo-700 font-semibold mb-6 inline-block">← Kembali</a>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-lg p-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-6">Detail Transaksi Peminjaman</h1>

            <div class="space-y-6">
                <div class="bg-gray-50 rounded-lg p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">📖 Informasi Buku</h2>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-700 font-medium">Judul:</span>
                            <span class="text-gray-900 font-semibold">{{ $borrowing->book->title }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-700 font-medium">Pengarang:</span>
                            <span class="text-gray-900 font-semibold">{{ $borrowing->book->author }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-700 font-medium">ISBN:</span>
                            <span class="text-gray-900 font-semibold">{{ $borrowing->book->isbn }}</span>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 rounded-lg p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">👤 Informasi Anggota</h2>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-700 font-medium">Nama:</span>
                            <span class="text-gray-900 font-semibold">{{ $borrowing->user->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-700 font-medium">Email:</span>
                            <span class="text-gray-900 font-semibold">{{ $borrowing->user->email }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-700 font-medium">Telepon:</span>
                            <span class="text-gray-900 font-semibold">{{ $borrowing->user->phone }}</span>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 rounded-lg p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">📅 Informasi Transaksi</h2>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-700 font-medium">Tanggal Peminjaman:</span>
                            <span class="text-gray-900 font-semibold">{{ $borrowing->borrowed_at->format('d M Y H:i') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-700 font-medium">Jatuh Tempo:</span>
                            <span class="text-gray-900 font-semibold">{{ $borrowing->due_date->format('d M Y') }}</span>
                        </div>
                        @if($borrowing->returned_at)
                            <div class="flex justify-between">
                                <span class="text-gray-700 font-medium">Tanggal Pengembalian:</span>
                                <span class="text-gray-900 font-semibold">{{ $borrowing->returned_at->format('d M Y H:i') }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between border-t border-gray-200 pt-3">
                            <span class="text-gray-700 font-medium">Status:</span>
                            @if($borrowing->status === 'borrowed')
                                <span class="inline-block px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm font-semibold">Sedang Dipinjam</span>
                            @elseif($borrowing->status === 'returned')
                                <span class="inline-block px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-semibold">Dikembalikan</span>
                            @else
                                <span class="inline-block px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm font-semibold">Terlambat</span>
                            @endif
                        </div>
                    </div>
                </div>

                @if($borrowing->notes)
                    <div class="bg-blue-50 rounded-lg p-6">
                        <h2 class="text-lg font-bold text-blue-900 mb-2">📝 Catatan</h2>
                        <p class="text-blue-800">{{ $borrowing->notes }}</p>
                    </div>
                @endif

                <div class="flex gap-4 pt-4">
                    @if(Auth::user()->isAdmin())
                        @if($borrowing->status === 'borrowed')
                            <form action="{{ route('borrowings.return', $borrowing) }}" method="POST" class="flex-1" onsubmit="return confirm('Kembalikan buku ini?');">
                                @csrf
                                <button type="submit" class="w-full px-6 py-3 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700">
                                    ✓ Kembalikan Buku
                                </button>
                            </form>
                            <a href="{{ route('borrowings.edit', $borrowing) }}" class="flex-1 px-6 py-3 bg-yellow-600 text-white font-semibold rounded-lg hover:bg-yellow-700 text-center">
                                ✎ Edit
                            </a>
                        @endif
                        <form action="{{ route('borrowings.destroy', $borrowing) }}" method="POST" class="flex-1" onsubmit="return confirm('Hapus transaksi ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full px-6 py-3 bg-red-600 text-white font-semibold rounded-lg hover:bg-red-700">
                                🗑 Hapus
                            </button>
                        </form>
                    @elseif($borrowing->user_id === Auth::id() && $borrowing->status === 'borrowed')
                        <form action="{{ route('borrowings.return', $borrowing) }}" method="POST" class="w-full">
                            @csrf
                            <button type="submit" class="w-full px-6 py-3 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700">
                                ✓ Kembalikan Buku
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div>
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">📊 Ringkasan</h3>
            <div class="space-y-3 text-sm">
                <div>
                    <span class="font-semibold text-gray-700">Status:</span>
                    <span class="block font-bold">
                        @if($borrowing->status === 'borrowed')
                            <span class="text-yellow-600">Sedang Dipinjam</span>
                        @elseif($borrowing->status === 'returned')
                            <span class="text-green-600">Dikembalikan</span>
                        @else
                            <span class="text-red-600">Terlambat</span>
                        @endif
                    </span>
                </div>
                <div>
                    <span class="font-semibold text-gray-700">Durasi:</span>
                    <span class="block">{{ $borrowing->borrowed_at->diffInDays($borrowing->due_date) }} hari</span>
                </div>
                @if($borrowing->returned_at)
                    <div>
                        <span class="font-semibold text-gray-700">Lama Peminjaman:</span>
                        <span class="block">{{ $borrowing->borrowed_at->diffInDays($borrowing->returned_at) }} hari</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Fine Information -->
        @if($borrowing->isOverdue())
            <div class="mt-6 bg-red-50 rounded-xl shadow-lg border-2 border-red-200 p-6">
                <h3 class="text-lg font-bold text-red-900 mb-4">⚠️ Informasi Denda</h3>
                <div class="space-y-3 text-sm">
                    <div>
                        <span class="font-semibold text-red-700">Terlambat:</span>
                        <span class="block font-bold text-lg text-red-600">{{ $borrowing->getDaysLate() }} hari</span>
                    </div>
                    <div>
                        <span class="font-semibold text-red-700">Denda:</span>
                        <span class="block font-bold text-lg text-red-600">Rp {{ number_format($borrowing->calculateFine(), 0, ',', '.') }}</span>
                    </div>
                    @if($borrowing->status === 'returned' && $borrowing->fine > 0)
                        <div class="border-t border-red-200 pt-3 mt-3">
                            <span class="font-semibold text-red-700">Denda Terbayar:</span>
                            <span class="block font-bold text-lg text-green-600">Rp {{ number_format($borrowing->fine, 0, ',', '.') }}</span>
                        </div>
                    @endif
                </div>
            </div>
        @elseif($borrowing->status === 'returned' && $borrowing->fine > 0)
            <div class="mt-6 bg-green-50 rounded-xl shadow-lg border-2 border-green-200 p-6">
                <h3 class="text-lg font-bold text-green-900 mb-4">✓ Denda Telah Dibayar</h3>
                <div class="space-y-3 text-sm">
                    <div>
                        <span class="font-semibold text-green-700">Jumlah Denda:</span>
                        <span class="block font-bold text-lg text-green-600">Rp {{ number_format($borrowing->fine, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        @elseif($borrowing->status === 'borrowed')
            <div class="mt-6 bg-blue-50 rounded-xl shadow-lg border-2 border-blue-200 p-6">
                <h3 class="text-lg font-bold text-blue-900 mb-4">ℹ️ Status Tepat Waktu</h3>
                <div class="space-y-3 text-sm">
                    <div>
                        <span class="font-semibold text-blue-700">Sisa Waktu:</span>
                        <span class="block font-bold text-lg text-blue-600">{{ now()->diffInDays($borrowing->due_date) }} hari</span>
                    </div>
                    <p class="text-blue-600 text-xs mt-2">Kembalikan sebelum jatuh tempo untuk menghindari denda</p>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
