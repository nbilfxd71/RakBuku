@extends('layouts.app')

@section('title', 'Edit Transaksi')

@section('content')
<div class="mb-8">
    <h1 class="text-4xl font-bold text-gray-900 mb-2">✎ Edit Transaksi Peminjaman</h1>
    <p class="text-gray-600">Update informasi transaksi di bawah</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-lg p-8">
            <form action="{{ route('borrowings.update', $borrowing) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="bg-gray-50 rounded-lg p-6">
                    <h3 class="font-semibold text-gray-900 mb-3">Informasi Buku dan Anggota</h3>
                    <div class="space-y-2 text-sm text-gray-600">
                        <p><span class="font-semibold">Anggota:</span> {{ $borrowing->user->name }}</p>
                        <p><span class="font-semibold">Buku:</span> {{ $borrowing->book->title }}</p>
                        <p><span class="font-semibold">Tanggal Pinjam:</span> {{ $borrowing->borrowed_at->format('d M Y H:i') }}</p>
                    </div>
                </div>

                <div>
                    <label for="due_date" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Jatuh Tempo *</label>
                    <input type="date" name="due_date" id="due_date" value="{{ old('due_date', $borrowing->due_date->format('Y-m-d')) }}" required
                        min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    @error('due_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Catatan</label>
                    <textarea name="notes" id="notes" rows="4"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('notes', $borrowing->notes) }}</textarea>
                </div>

                <div class="flex gap-4 pt-4">
                    <button type="submit" class="flex-1 px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700">
                        ✓ Simpan Perubahan
                    </button>
                    <a href="{{ route('borrowings.show', $borrowing) }}" class="flex-1 px-6 py-3 bg-gray-300 text-gray-700 font-semibold rounded-lg hover:bg-gray-400 text-center">
                        ✕ Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div>
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-6">
            <h3 class="text-lg font-bold text-blue-900 mb-4">ℹ️ Informasi Saat Ini</h3>
            <ul class="space-y-2 text-sm text-blue-800">
                <li>
                    <span class="font-semibold">Jatuh Tempo Saat Ini:</span>
                    <span class="block">{{ $borrowing->due_date->format('d M Y') }}</span>
                </li>
                <li>
                    <span class="font-semibold">Status:</span>
                    <span class="block">
                        @if($borrowing->status === 'borrowed')
                            Sedang Dipinjam
                        @elseif($borrowing->status === 'returned')
                            Dikembalikan
                        @else
                            Terlambat
                        @endif
                    </span>
                </li>
            </ul>
        </div>
    </div>
</div>
@endsection
