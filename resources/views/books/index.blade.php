@extends('layouts.app')

@section('title', 'Daftar Buku')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h1 class="text-4xl font-bold text-gray-900 mb-2">📚 Daftar Buku</h1>
        <p class="text-gray-600">Temukan dan pinjam buku yang Anda inginkan</p>
    </div>
    @if(Auth::user()->isAdmin())
        <a href="{{ route('books.create') }}" class="px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 font-semibold">
            + Tambah Buku
        </a>
    @endif
</div>

<div class="bg-white rounded-xl shadow-lg p-6 mb-8">
    <form action="{{ route('books.index') }}" method="GET" class="space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul, pengarang, atau ISBN..."
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <select name="category" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <select name="availability" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">Semua Status</option>
                    <option value="available" {{ request('availability') === 'available' ? 'selected' : '' }}>Tersedia</option>
                </select>
            </div>
            <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-semibold">
                🔍 Cari
            </button>
        </div>
    </form>
</div>

@if($books->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        @foreach($books as $book)
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition">
                @if($book->image)
                    <img src="{{ asset('storage/' . $book->image) }}" alt="{{ $book->title }}" class="w-full h-48 object-cover">
                @else
                    <div class="bg-gradient-to-r from-indigo-500 to-purple-600 p-6 h-48 flex items-center justify-center">
                        <div class="text-6xl">📖</div>
                    </div>
                @endif
                <div class="p-6">
                    <h3 class="font-bold text-gray-900 mb-2 line-clamp-2">{{ $book->title }}</h3>
                    <p class="text-sm text-gray-600 mb-1">{{ $book->author }}</p>
                    <p class="text-xs text-gray-500 mb-4">{{ $book->category->name }}</p>
                    
                    <div class="mb-4 flex justify-between items-center">
                        <span class="text-sm font-semibold text-indigo-600">
                            Tersedia: {{ $book->available_quantity }}/{{ $book->total_quantity }}
                        </span>
                        @if($book->available_quantity === 0)
                            <span class="text-xs bg-red-100 text-red-800 px-2 py-1 rounded-full">Habis</span>
                        @else
                            <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded-full">Tersedia</span>
                        @endif
                    </div>

                    <div class="flex gap-2">
                        <a href="{{ route('books.show', $book) }}" class="flex-1 px-3 py-2 text-center bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-semibold text-sm">
                            Lihat
                        </a>
                        @if(!Auth::user()->isAdmin() && $book->available_quantity > 0)
                            <form action="{{ route('books.borrow', $book) }}" method="POST" class="flex-1">
                                @csrf
                                <button type="submit" class="w-full px-3 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-semibold text-sm">
                                    Pinjam
                                </button>
                            </form>
                        @elseif(Auth::user()->isAdmin())
                            <a href="{{ route('books.edit', $book) }}" class="flex-1 px-3 py-2 text-center bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 font-semibold text-sm">
                                Edit
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div>
        {{ $books->links() }}
    </div>
@else
    <div class="bg-white rounded-xl shadow-lg p-12 text-center">
        <p class="text-gray-600 text-lg">Tidak ada buku yang ditemukan. Coba ubah filter pencarian Anda.</p>
    </div>
@endif
@endsection
