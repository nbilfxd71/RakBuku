@extends('layouts.app')

@section('title', 'Request Peminjaman Buku')

@section('content')
<a href="{{ route('books.index') }}" class="text-indigo-600 hover:text-indigo-700 font-semibold mb-6 inline-block">← Kembali ke Daftar Buku</a>

<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg p-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">📖 Request Peminjaman Buku</h1>

        <form action="{{ route('borrowings.storeRequest') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label for="book_id" class="block text-sm font-medium text-gray-700 mb-2">Pilih Buku</label>
                <select name="book_id" id="book_id" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">Pilih buku yang ingin dipinjam</option>
                    @foreach($books as $book)
                        <option value="{{ $book->id }}" {{ request('book') == $book->id ? 'selected' : '' }}>
                            {{ $book->title }} - {{ $book->author }} (Tersedia: {{ $book->available_quantity }})
                        </option>
                    @endforeach
                </select>
                @error('book_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="due_date" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Pengembalian</label>
                <input type="date" name="due_date" id="due_date" required
                    min="{{ now()->addDay()->format('Y-m-d') }}"
                    max="{{ now()->addDays(30)->format('Y-m-d') }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <p class="mt-1 text-sm text-gray-600">Maksimal 30 hari dari hari ini</p>
                @error('due_date')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Catatan (Opsional)</label>
                <textarea name="notes" id="notes" rows="4"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    placeholder="Tambahkan catatan jika diperlukan...">{{ old('notes') }}</textarea>
                @error('notes')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="bg-blue-50 rounded-lg p-4">
                <h3 class="text-lg font-semibold text-blue-900 mb-2">ℹ️ Informasi Penting</h3>
                <ul class="text-blue-800 text-sm space-y-1">
                    <li>• Permintaan peminjaman akan ditinjau oleh admin</li>
                    <li>• Anda akan mendapat notifikasi jika disetujui</li>
                    <li>• Buku harus diambil di perpustakaan dalam waktu yang ditentukan</li>
                    <li>• Pastikan tanggal pengembalian realistis</li>
                </ul>
            </div>

            <button type="submit" class="w-full px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700 transition">
                📤 Kirim Permintaan
            </button>
        </form>
    </div>
</div>
@endsection