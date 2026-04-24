@extends('layouts.app')

@section('title', 'Detail Buku')

@section('content')
<a href="{{ route('books.index') }}" class="text-indigo-600 hover:text-indigo-700 font-semibold mb-6 inline-block">← Kembali</a>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-lg p-8">
            @if($book->image)
                <img src="{{ asset('storage/' . $book->image) }}" alt="{{ $book->title }}" class="w-full h-96 object-contain rounded-lg mb-6">
            @else
                <div class="bg-gradient-to-r from-indigo-500 to-purple-600 h-96 rounded-lg flex items-center justify-center mb-6">
                    <div class="text-7xl">📖</div>
                </div>
            @endif

            <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $book->title }}</h1>
            <p class="text-xl text-indigo-600 font-semibold mb-4">{{ $book->author }}</p>

            <div class="bg-gray-50 rounded-lg p-6 mb-6 space-y-3">
                <div class="flex justify-between">
                    <span class="text-gray-700 font-medium">Kategori:</span>
                    <span class="text-gray-900 font-semibold">{{ $book->category->name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-700 font-medium">ISBN:</span>
                    <span class="text-gray-900 font-semibold">{{ $book->isbn }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-700 font-medium">Penerbit:</span>
                    <span class="text-gray-900 font-semibold">{{ $book->publisher ?? '-' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-700 font-medium">Tahun Terbit:</span>
                    <span class="text-gray-900 font-semibold">{{ $book->publication_year ?? '-' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-700 font-medium">Total Stok:</span>
                    <span class="text-gray-900 font-semibold">{{ $book->total_quantity }}</span>
                </div>
                <div class="flex justify-between border-t border-gray-200 pt-3">
                    <span class="text-gray-700 font-medium">Tersedia:</span>
                    <span class="text-green-600 font-bold text-lg">{{ $book->available_quantity }}</span>
                </div>
            </div>

            @if($book->description)
                <h2 class="text-xl font-bold text-gray-900 mb-3">Deskripsi</h2>
                <p class="text-gray-600 leading-relaxed mb-6">{{ $book->description }}</p>
            @endif

            @if(Auth::user()->isAdmin())
                <div class="flex gap-4">
                    <a href="{{ route('books.edit', $book) }}" class="flex-1 px-6 py-3 bg-yellow-600 text-white font-semibold rounded-lg hover:bg-yellow-700 text-center">
                        ✎ Edit Buku
                    </a>
                    <form action="{{ route('books.destroy', $book) }}" method="POST" class="flex-1" onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full px-6 py-3 bg-red-600 text-white font-semibold rounded-lg hover:bg-red-700">
                            🗑 Hapus Buku
                        </button>
                    </form>
                </div>
            @elseif($book->available_quantity > 0)
                <form action="{{ route('books.borrow', $book) }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full px-6 py-3 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700">
                        📚 Pinjam Buku
                    </button>
                </form>
            @else
                <button disabled class="w-full px-6 py-3 bg-gray-400 text-white font-semibold rounded-lg cursor-not-allowed">
                    Buku Tidak Tersedia
                </button>
            @endif
        </div>
    </div>

    <div>
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">ℹ️ Informasi Buku</h3>
            <ul class="space-y-3 text-sm text-gray-600">
                <li>
                    <span class="font-semibold">Status Stok:</span>
                    @if($book->available_quantity > 0)
                        <span class="block text-green-600 font-bold">✓ Tersedia {{ $book->available_quantity }} Eksemplar</span>
                    @else
                        <span class="block text-red-600 font-bold">✕ Sedang Tidak Tersedia</span>
                    @endif
                </li>
                <li>
                    <span class="font-semibold">Persentase Stok:</span>
                    <div class="w-full bg-gray-200 rounded-full h-2 mt-1">
                        <div class="bg-indigo-600 h-2 rounded-full" style="width: {{ ($book->available_quantity / $book->total_quantity) * 100 }}%"></div>
                    </div>
                    <span class="text-xs text-gray-600">{{ round(($book->available_quantity / $book->total_quantity) * 100) }}% tersedia</span>
                </li>
            </ul>
        </div>
    </div>
</div>
@endsection
