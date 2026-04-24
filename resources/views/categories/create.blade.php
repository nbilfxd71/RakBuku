@extends('layouts.app')

@section('title', 'Tambah Kategori Baru')

@section('content')
<div class="mb-8">
    <h1 class="text-4xl font-bold text-gray-900 mb-2">➕ Tambah Kategori Baru</h1>
    <p class="text-gray-600">Buat kategori baru untuk mengorganisir koleksi buku</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-lg p-8">
            <form action="{{ route('categories.store') }}" method="POST" class="space-y-6">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Kategori *</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                    <textarea name="description" id="description" rows="4"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex gap-4 pt-4">
                    <button type="submit" class="flex-1 px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700">
                        ✓ Buat Kategori
                    </button>
                    <a href="{{ route('categories.index') }}" class="flex-1 px-6 py-3 bg-gray-300 text-gray-700 font-semibold rounded-lg hover:bg-gray-400 text-center">
                        ✕ Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div>
        <div class="bg-indigo-50 border border-indigo-200 rounded-xl p-6">
            <h3 class="text-lg font-bold text-indigo-900 mb-4">💡 Tips</h3>
            <ul class="space-y-2 text-sm text-indigo-800">
                <li>• Nama kategori harus unik</li>
                <li>• Gunakan nama yang deskriptif</li>
                <li>• Deskripsi bersifat opsional</li>
                <li>• Anda dapat mengedit kategori nanti</li>
            </ul>
        </div>
    </div>
</div>
@endsection
