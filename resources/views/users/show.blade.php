@extends('layouts.app')

@section('title', 'Detail Anggota')

@section('content')
<a href="{{ route('users.index') }}" class="text-indigo-600 hover:text-indigo-700 font-semibold mb-6 inline-block">← Kembali</a>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-lg p-8 mb-6">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $user->name }}</h1>
                    <p class="text-gray-600">{{ $user->email }}</p>
                </div>
                <span class="px-4 py-2 bg-green-100 text-green-800 rounded-full font-semibold">Anggota Aktif</span>
            </div>

            <div class="bg-gray-50 rounded-lg p-6 mb-6 space-y-3">
                <div class="flex justify-between">
                    <span class="text-gray-700 font-medium">Email:</span>
                    <span class="text-gray-900 font-semibold">{{ $user->email }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-700 font-medium">Telepon:</span>
                    <span class="text-gray-900 font-semibold">{{ $user->phone }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-700 font-medium">Alamat:</span>
                    <span class="text-gray-900 font-semibold">{{ $user->address }}</span>
                </div>
                <div class="flex justify-between border-t border-gray-200 pt-3">
                    <span class="text-gray-700 font-medium">Bergabung Sejak:</span>
                    <span class="text-gray-900 font-semibold">{{ $user->created_at->format('d M Y H:i') }}</span>
                </div>
            </div>

            <h2 class="text-2xl font-bold text-gray-900 mb-4">📚 Riwayat Peminjaman</h2>

            @if($user->borrowings->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-gray-200">
                                <th class="text-left py-3 px-4 font-semibold text-gray-700">Judul Buku</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-700">Tanggal Pinjam</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-700">Jatuh Tempo</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-700">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($user->borrowings as $borrowing)
                                <tr class="border-b border-gray-100 hover:bg-gray-50">
                                    <td class="py-4 px-4 text-gray-900">{{ $borrowing->book->title }}</td>
                                    <td class="py-4 px-4 text-gray-600">{{ $borrowing->borrowed_at->format('d M Y') }}</td>
                                    <td class="py-4 px-4 text-gray-600">{{ $borrowing->due_date->format('d M Y') }}</td>
                                    <td class="py-4 px-4">
                                        @if($borrowing->status === 'borrowed')
                                            <span class="inline-block px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-semibold">Sedang Dipinjam</span>
                                        @elseif($borrowing->status === 'returned')
                                            <span class="inline-block px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">Dikembalikan</span>
                                        @else
                                            <span class="inline-block px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold">Terlambat</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-gray-600 text-center py-8">Anggota ini belum memiliki riwayat peminjaman</p>
            @endif

            <div class="flex gap-4 mt-8">
                <a href="{{ route('users.edit', $user) }}" class="flex-1 px-6 py-3 bg-yellow-600 text-white font-semibold rounded-lg hover:bg-yellow-700 text-center">
                    ✎ Edit Data
                </a>
                <form action="{{ route('users.destroy', $user) }}" method="POST" class="flex-1" onsubmit="return confirm('Apakah Anda yakin ingin menghapus anggota ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full px-6 py-3 bg-red-600 text-white font-semibold rounded-lg hover:bg-red-700">
                        🗑 Hapus Anggota
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div>
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">📊 Statistik</h3>
            <ul class="space-y-3 text-sm text-gray-600">
                <li>
                    <span class="font-semibold">Total Peminjaman:</span>
                    <span class="block text-lg font-bold text-indigo-600">{{ $user->borrowings->count() }}</span>
                </li>
                <li>
                    <span class="font-semibold">Sedang Dipinjam:</span>
                    <span class="block text-lg font-bold text-yellow-600">{{ $user->borrowings->where('status', 'borrowed')->count() }}</span>
                </li>
                <li>
                    <span class="font-semibold">Terlambat:</span>
                    <span class="block text-lg font-bold text-red-600">{{ $user->borrowings->where('status', 'overdue')->count() }}</span>
                </li>
            </ul>
        </div>
    </div>
</div>
@endsection
