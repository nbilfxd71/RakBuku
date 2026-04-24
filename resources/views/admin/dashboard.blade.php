@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="mb-8">
    <h1 class="text-4xl font-bold text-gray-900 mb-2">Dashboard Admin</h1>
    <p class="text-gray-600">Selamat datang, {{ Auth::user()->name }}! 👋</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-12">
    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white">
        <div class="text-3xl mb-2">📚</div>
        <h3 class="text-sm font-medium opacity-90 mb-1">Total Buku</h3>
        <p class="text-3xl font-bold">{{ $totalBooks }}</p>
    </div>

    <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white">
        <div class="text-3xl mb-2">👥</div>
        <h3 class="text-sm font-medium opacity-90 mb-1">Total Member</h3>
        <p class="text-3xl font-bold">{{ $totalUsers }}</p>
    </div>

    <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-6 text-white">
        <div class="text-3xl mb-2">📋</div>
        <h3 class="text-sm font-medium opacity-90 mb-1">Total Transaksi</h3>
        <p class="text-3xl font-bold">{{ $totalBorrowings }}</p>
    </div>

    <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-xl shadow-lg p-6 text-white">
        <div class="text-3xl mb-2">⏰</div>
        <h3 class="text-sm font-medium opacity-90 mb-1">Sedang Dipinjam</h3>
        <p class="text-3xl font-bold">{{ $activeBorrowings }}</p>
    </div>

    <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-xl shadow-lg p-6 text-white">
        <div class="text-3xl mb-2">⚠️</div>
        <h3 class="text-sm font-medium opacity-90 mb-1">Terlambat</h3>
        <p class="text-3xl font-bold">{{ $overdueBorrowings }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-12">
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4">📖 Manajemen</h2>
        <ul class="space-y-3">
            <li>
                <a href="{{ route('books.index') }}" class="text-indigo-600 hover:text-indigo-700 font-semibold">
                    Kelola Buku
                </a>
            </li>
            <li>
                <a href="{{ route('categories.index') }}" class="text-indigo-600 hover:text-indigo-700 font-semibold">
                    Kelola Kategori
                </a>
            </li>
            <li>
                <a href="{{ route('borrowings.index') }}" class="text-indigo-600 hover:text-indigo-700 font-semibold">
                    Kelola Transaksi
                </a>
            </li>
            <li>
                <a href="{{ route('users.index') }}" class="text-indigo-600 hover:text-indigo-700 font-semibold">
                    Kelola Anggota
                </a>
            </li>
        </ul>
    </div>

    <div class="bg-white rounded-xl shadow-lg p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4">➕ Tambah Baru</h2>
        <ul class="space-y-3">
            <li>
                <a href="{{ route('books.create') }}" class="text-green-600 hover:text-green-700 font-semibold">
                    Tambah Buku Baru
                </a>
            </li>
            <li>
                <a href="{{ route('categories.create') }}" class="text-green-600 hover:text-green-700 font-semibold">
                    Tambah Kategori Baru
                </a>
            </li>
            <li>
                <a href="{{ route('borrowings.create') }}" class="text-green-600 hover:text-green-700 font-semibold">
                    Buat Transaksi Baru
                </a>
            </li>
            <li>
                <a href="{{ route('users.create') }}" class="text-green-600 hover:text-green-700 font-semibold">
                    Tambah Anggota Baru
                </a>
            </li>
        </ul>
    </div>
</div>

<div class="bg-blue-50 border border-blue-200 rounded-xl p-6">
    <h2 class="text-lg font-bold text-blue-900 mb-2">💡 Tips</h2>
    <p class="text-blue-800">Gunakan menu di atas untuk mengelola semua aspek aplikasi RakBuku. Pastikan untuk memeriksa transaksi terlambat secara berkala.</p>
</div>
@endsection
