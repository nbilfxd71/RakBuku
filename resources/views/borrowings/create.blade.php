@extends('layouts.app')

@section('title', 'Buat Transaksi Baru')

@section('content')
<div class="mb-8">
    <h1 class="text-4xl font-bold text-gray-900 mb-2">➕ Buat Transaksi Peminjaman Baru</h1>
    <p class="text-gray-600">Buat transaksi peminjaman untuk anggota</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-lg p-8">
            <form action="{{ route('borrowings.store') }}" method="POST" class="space-y-6">
                @csrf

                <div>
                    <label for="user_id" class="block text-sm font-medium text-gray-700 mb-2">Anggota *</label>
                    <select name="user_id" id="user_id" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">Pilih Anggota</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }} ({{ $user->email }})
                            </option>
                        @endforeach
                    </select>
                    @error('user_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="book_id" class="block text-sm font-medium text-gray-700 mb-2">Buku *</label>
                    <select name="book_id" id="book_id" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">Pilih Buku</option>
                        @foreach($books as $book)
                            <option value="{{ $book->id }}" {{ old('book_id') == $book->id ? 'selected' : '' }}>
                                {{ $book->title }} ({{ $book->available_quantity }} tersedia)
                            </option>
                        @endforeach
                    </select>
                    @error('book_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="due_date" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Jatuh Tempo *</label>
                    <input type="date" name="due_date" id="due_date" value="{{ old('due_date') }}" required
                        min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    @error('due_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Catatan</label>
                    <textarea name="notes" id="notes" rows="3"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('notes') }}</textarea>
                </div>

                <div class="flex gap-4 pt-4">
                    <button type="submit" class="flex-1 px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700">
                        ✓ Buat Transaksi
                    </button>
                    <a href="{{ route('borrowings.index') }}" class="flex-1 px-6 py-3 bg-gray-300 text-gray-700 font-semibold rounded-lg hover:bg-gray-400 text-center">
                        ✕ Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div>
        <div class="bg-indigo-50 border border-indigo-200 rounded-xl p-6">
            <h3 class="text-lg font-bold text-indigo-900 mb-4">💡 Panduan</h3>
            <ul class="space-y-2 text-sm text-indigo-800">
                <li>• Pilih anggota yang akan meminjam buku</li>
                <li>• Pilih buku yang tersedia untuk dipinjam</li>
                <li>• Atur tanggal jatuh tempo peminjaman</li>
                <li>• Tambahkan catatan jika diperlukan</li>
                <li>• Klik "Buat Transaksi" untuk menyimpan</li>
            </ul>
        </div>
    </div>
</div>
@endsection
