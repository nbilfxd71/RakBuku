@extends('layouts.app')

@section('title', 'Konfigurasi Denda')

@section('content')
<a href="{{ route('dashboard') }}" class="text-indigo-600 hover:text-indigo-700 font-semibold mb-6 inline-block">← Kembali</a>

<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg p-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">⚙️ Konfigurasi Denda</h1>
        <p class="text-gray-600 mb-8">Atur tarif denda untuk keterlambatan pengembalian buku</p>

        <form method="POST" action="{{ route('fine-settings.update') }}">
            @csrf
            @method('PUT')

            <div class="space-y-6">
                <!-- Fine Per Day -->
                <div>
                    <label for="fine_per_day" class="block text-sm font-medium text-gray-700 mb-2">
                        Tarif Denda Per Hari (Rp)
                    </label>
                    <input 
                        type="number" 
                        id="fine_per_day" 
                        name="fine_per_day" 
                        value="{{ $fineSetting->fine_per_day }}"
                        min="1000"
                        step="1000"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('fine_per_day') border-red-500 @enderror"
                    >
                    @error('fine_per_day')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-gray-500 text-sm mt-1">Contoh: 5000 = Rp 5.000 per hari</p>
                </div>

                <!-- Maximum Fine -->
                <div>
                    <label for="max_fine" class="block text-sm font-medium text-gray-700 mb-2">
                        Maksimal Denda (Rp)
                    </label>
                    <input 
                        type="number" 
                        id="max_fine" 
                        name="max_fine" 
                        value="{{ $fineSetting->max_fine }}"
                        min="5000"
                        step="1000"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('max_fine') border-red-500 @enderror"
                    >
                    @error('max_fine')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-gray-500 text-sm mt-1">Contoh: 100000 = Rp 100.000 maksimal denda</p>
                </div>

                <!-- Info Box -->
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <h3 class="font-semibold text-blue-900 mb-2">📝 Contoh Perhitungan:</h3>
                    <ul class="text-sm text-blue-800 space-y-1">
                        <li>• Jika denda per hari Rp 5.000 dan terlambat 5 hari = Rp 25.000</li>
                        <li>• Jika terlambat 25 hari (Rp 125.000) tapi maksimal denda Rp 100.000 = Rp 100.000</li>
                    </ul>
                </div>
            </div>

            <div class="mt-8 flex gap-4">
                <button 
                    type="submit" 
                    class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-semibold transition"
                >
                    💾 Simpan Perubahan
                </button>
                <a 
                    href="{{ route('dashboard') }}" 
                    class="px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 font-semibold transition"
                >
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
