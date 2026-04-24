@extends('layouts.app')

@section('title', 'Kelola Kategori')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h1 class="text-4xl font-bold text-gray-900 mb-2">📂 Kelola Kategori</h1>
        <p class="text-gray-600">Atur kategori buku di perpustakaan Anda</p>
    </div>
    <a href="{{ route('categories.create') }}" class="px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 font-semibold">
        + Tambah Kategori
    </a>
</div>

@if($categories->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        @foreach($categories as $category)
            <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition">
                <div class="flex justify-between items-start mb-4">
                    <h3 class="text-xl font-bold text-gray-900">{{ $category->name }}</h3>
                    <span class="px-3 py-1 bg-indigo-100 text-indigo-800 rounded-full text-sm font-semibold">
                        {{ $category->books_count }} buku
                    </span>
                </div>
                
                <p class="text-gray-600 text-sm mb-6 line-clamp-2">{{ $category->description ?? 'Tidak ada deskripsi' }}</p>

                <div class="flex gap-2">
                    <a href="{{ route('categories.edit', $category) }}" class="flex-1 px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 font-semibold text-center text-sm">
                        ✎ Edit
                    </a>
                    <form action="{{ route('categories.destroy', $category) }}" method="POST" class="flex-1" onsubmit="return confirm('Apakah Anda yakin? Kategori ini tidak memiliki buku.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-semibold text-sm">
                            🗑 Hapus
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <div>
        {{ $categories->links() }}
    </div>
@else
    <div class="bg-white rounded-xl shadow-lg p-12 text-center">
        <p class="text-gray-600 text-lg mb-4">Belum ada kategori. Buat kategori pertama Anda sekarang!</p>
        <a href="{{ route('categories.create') }}" class="inline-block px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 font-semibold">
            + Buat Kategori
        </a>
    </div>
@endif
@endsection
