@extends('layouts.app')

@section('title', 'Kelola Anggota')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h1 class="text-4xl font-bold text-gray-900 mb-2">👥 Kelola Anggota</h1>
        <p class="text-gray-600">Kelola data anggota perpustakaan</p>
    </div>
    <a href="{{ route('users.create') }}" class="px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 font-semibold">
        + Tambah Anggota
    </a>
</div>

<div class="bg-white rounded-xl shadow-lg p-6 mb-8">
    <form action="{{ route('users.index') }}" method="GET" class="space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, atau nomor telepon..."
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div class="md:col-span-2 flex gap-2">
                <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-semibold">
                    🔍 Cari
                </button>
                <a href="{{ route('users.index') }}" class="px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 font-semibold">
                    Reset
                </a>
            </div>
        </div>
    </form>
</div>

@if($users->count() > 0)
    <div class="overflow-x-auto bg-white rounded-xl shadow-lg">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-100 border-b border-gray-200">
                    <th class="text-left py-4 px-6 font-semibold text-gray-700">Nama</th>
                    <th class="text-left py-4 px-6 font-semibold text-gray-700">Email</th>
                    <th class="text-left py-4 px-6 font-semibold text-gray-700">Telepon</th>
                    <th class="text-left py-4 px-6 font-semibold text-gray-700">Peminjaman</th>
                    <th class="text-left py-4 px-6 font-semibold text-gray-700">Bergabung</th>
                    <th class="text-left py-4 px-6 font-semibold text-gray-700">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="py-4 px-6 text-gray-900 font-medium">{{ $user->name }}</td>
                        <td class="py-4 px-6 text-gray-600">{{ $user->email }}</td>
                        <td class="py-4 px-6 text-gray-600">{{ $user->phone }}</td>
                        <td class="py-4 px-6">
                            <span class="inline-block px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-semibold">
                                {{ $user->borrowings_count }}
                            </span>
                        </td>
                        <td class="py-4 px-6 text-gray-600 text-sm">{{ $user->created_at->format('d M Y') }}</td>
                        <td class="py-4 px-6">
                            <div class="flex gap-2">
                                <a href="{{ route('users.show', $user) }}" class="text-indigo-600 hover:text-indigo-700 font-semibold text-sm">
                                    Lihat
                                </a>
                                <a href="{{ route('users.edit', $user) }}" class="text-yellow-600 hover:text-yellow-700 font-semibold text-sm">
                                    Edit
                                </a>
                                <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus anggota ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-700 font-semibold text-sm">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $users->links() }}
    </div>
@else
    <div class="bg-white rounded-xl shadow-lg p-12 text-center">
        <p class="text-gray-600 text-lg mb-4">Belum ada anggota yang terdaftar.</p>
        <a href="{{ route('users.create') }}" class="inline-block px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 font-semibold">
            + Tambah Anggota Pertama
        </a>
    </div>
@endif
@endsection
