@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('content')
<a href="{{ route('borrowings.index') }}" class="text-indigo-600 hover:text-indigo-700 font-semibold mb-6 inline-block">← Kembali</a>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-lg p-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-6">Detail Transaksi Peminjaman</h1>

            <div class="space-y-6">
                <div class="bg-gray-50 rounded-lg p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">📖 Informasi Buku</h2>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-700 font-medium">Judul:</span>
                            <span class="text-gray-900 font-semibold">{{ $borrowing->book->title }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-700 font-medium">Pengarang:</span>
                            <span class="text-gray-900 font-semibold">{{ $borrowing->book->author }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-700 font-medium">ISBN:</span>
                            <span class="text-gray-900 font-semibold">{{ $borrowing->book->isbn }}</span>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 rounded-lg p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">👤 Informasi Anggota</h2>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-700 font-medium">Nama:</span>
                            <span class="text-gray-900 font-semibold">{{ $borrowing->user->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-700 font-medium">Email:</span>
                            <span class="text-gray-900 font-semibold">{{ $borrowing->user->email }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-700 font-medium">Telepon:</span>
                            <span class="text-gray-900 font-semibold">{{ $borrowing->user->phone }}</span>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 rounded-lg p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">📅 Informasi Transaksi</h2>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-700 font-medium">Kode Peminjaman:</span>
                            <span class="text-gray-900 font-semibold font-mono bg-gray-100 px-2 py-1 rounded">{{ $borrowing->transaction_code }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-700 font-medium">Tanggal Peminjaman:</span>
                            <span class="text-gray-900 font-semibold">{{ $borrowing->borrowed_at->format('d M Y H:i') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-700 font-medium">Jatuh Tempo:</span>
                            <span class="text-gray-900 font-semibold">{{ $borrowing->due_date->format('d M Y') }}</span>
                        </div>
                        @if($borrowing->returned_at)
                            <div class="flex justify-between">
                                <span class="text-gray-700 font-medium">Tanggal Pengembalian:</span>
                                <span class="text-gray-900 font-semibold">{{ $borrowing->returned_at->format('d M Y H:i') }}</span>
                            </div>
                        @elseif($borrowing->status === 'approved')
                            <div class="flex justify-between">
                                <span class="text-gray-700 font-medium">Tanggal Disetujui:</span>
                                <span class="text-gray-900 font-semibold">{{ $borrowing->updated_at->format('d M Y H:i') }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between border-t border-gray-200 pt-3">
                            <span class="text-gray-700 font-medium">Status:</span>
                            <span id="status-badge" class="inline-block px-3 py-1 {{ $borrowing->getStatusColorClass() }} rounded-full text-sm font-semibold">{{ $borrowing->getStatusLabel() }}</span>
                        </div>
                    </div>
                </div>

                @if($borrowing->notes)
                    <div class="bg-blue-50 rounded-lg p-6">
                        <h2 class="text-lg font-bold text-blue-900 mb-2">📝 Catatan</h2>
                        <p class="text-blue-800">{{ $borrowing->notes }}</p>
                    </div>
                @endif

                <div class="flex gap-4 pt-4">
                    @if(Auth::user()->isAdmin())
                        @if($borrowing->status === 'pending')
                            <form action="{{ route('borrowings.approve', $borrowing) }}" method="POST" class="flex-1" onsubmit="return confirm('Setujui permintaan peminjaman ini?');">
                                @csrf
                                <button type="submit" class="w-full px-6 py-3 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700">
                                    ✓ Setujui Permintaan
                                </button>
                            </form>
                            <form action="{{ route('borrowings.reject', $borrowing) }}" method="POST" class="flex-1" onsubmit="return confirm('Tolak permintaan peminjaman ini?');">
                                @csrf
                                <button type="submit" class="w-full px-6 py-3 bg-red-600 text-white font-semibold rounded-lg hover:bg-red-700">
                                    ✗ Tolak Permintaan
                                </button>
                            </form>
                        @elseif($borrowing->status === 'approved')
                            <div class="flex-1 px-6 py-3 bg-purple-100 text-purple-800 font-semibold rounded-lg text-center">
                                Menunggu anggota mengambil buku
                            </div>
                        @elseif($borrowing->status === 'borrowed')
                            <form action="{{ route('borrowings.return', $borrowing) }}" method="POST" class="flex-1" data-confirm="Kembalikan buku ini?">
                                @csrf
                                <button type="submit" class="w-full px-6 py-3 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700">
                                    ✓ Kembalikan Buku
                                </button>
                            </form>
                        @endif
                        <form action="{{ route('borrowings.destroy', $borrowing) }}" method="POST" class="flex-1" onsubmit="return confirm('Hapus transaksi ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full px-6 py-3 bg-red-600 text-white font-semibold rounded-lg hover:bg-red-700">
                                🗑 Hapus
                            </button>
                        </form>
                    @elseif($borrowing->user_id === Auth::id())
                        @if($borrowing->status === 'approved' && !$borrowing->borrowed_at)
                            <form action="{{ route('borrowings.pickup', $borrowing) }}" method="POST" class="w-full" onsubmit="return confirm('Ambil buku ini sekarang? Pastikan Anda datang ke perpustakaan.');">
                                @csrf
                                <button type="submit" class="w-full px-6 py-3 bg-purple-600 text-white font-semibold rounded-lg hover:bg-purple-700">
                                    📚 Ambil Buku
                                </button>
                            </form>
                        @elseif($borrowing->status === 'borrowed' || $borrowing->getRealTimeStatus() === 'borrowed' || $borrowing->getRealTimeStatus() === 'overdue')
                            <form action="{{ route('borrowings.return', $borrowing) }}" method="POST" class="w-full">
                                @csrf
                                <button type="submit" class="w-full px-6 py-3 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700">
                                    ✓ Kembalikan Buku
                                </button>
                            </form>
                        @elseif($borrowing->status === 'pending')
                            <div class="w-full px-6 py-3 bg-blue-100 text-blue-800 font-semibold rounded-lg text-center">
                                Menunggu persetujuan admin
                            </div>
                        @elseif($borrowing->status === 'rejected')
                            <div class="w-full px-6 py-3 bg-gray-100 text-gray-800 font-semibold rounded-lg text-center">
                                Permintaan ditolak
                            </div>
                        @elseif($borrowing->status === 'returned')
                            <div class="w-full px-6 py-3 bg-green-100 text-green-800 font-semibold rounded-lg text-center">
                                Buku sudah dikembalikan
                            </div>
                        @else
                            <div class="w-full px-6 py-3 bg-gray-100 text-gray-800 font-semibold rounded-lg text-center">
                                Status saat ini: {{ $borrowing->getStatusLabel() }}
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div>
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">📊 Ringkasan</h3>
            <div class="space-y-3 text-sm">
                <div>
                    <span class="font-semibold text-gray-700">Status:</span>
                    <span id="status-summary" class="block font-bold">
                        @if($borrowing->getRealTimeStatus() === 'pending')
                            <span class="text-blue-600">Menunggu Persetujuan</span>
                        @elseif($borrowing->getRealTimeStatus() === 'approved')
                            <span class="text-purple-600">Disetujui (Belum Diambil)</span>
                        @elseif($borrowing->getRealTimeStatus() === 'borrowed')
                            <span class="text-yellow-600">Sedang Dipinjam (Tepat Waktu)</span>
                        @elseif($borrowing->getRealTimeStatus() === 'overdue')
                            <span class="text-red-600">Sedang Dipinjam (Terlambat)</span>
                        @elseif($borrowing->getRealTimeStatus() === 'returned_ontime')
                            <span class="text-green-600">Dikembalikan (Tepat Waktu)</span>
                        @elseif($borrowing->getRealTimeStatus() === 'returned_late')
                            <span class="text-orange-600">Dikembalikan (Terlambat)</span>
                        @elseif($borrowing->getRealTimeStatus() === 'rejected')
                            <span class="text-gray-600">Ditolak</span>
                        @endif
                    </span>
                </div>
                <div>
                    <span class="font-semibold text-gray-700">Durasi:</span>
                    <span class="block">{{ $borrowing->borrowed_at->diffInDays($borrowing->due_date) }} hari</span>
                </div>
                @if($borrowing->returned_at)
                    <div>
                        <span class="font-semibold text-gray-700">Lama Peminjaman:</span>
                        <span id="actual-duration" class="block">@php
                            $diff = $borrowing->borrowed_at->diff($borrowing->returned_at);
                            echo $diff->d . ' hari ' . $diff->h . ' jam ' . $diff->i . ' menit';
                        @endphp</span>
                    </div>
                @else
                    <div>
                        <span class="font-semibold text-gray-700">Lama Peminjaman Saat Ini:</span>
                        <span id="current-duration" class="block">@php
                            $diff = $borrowing->borrowed_at->diff(now());
                            echo $diff->d . ' hari ' . $diff->h . ' jam ' . $diff->i . ' menit';
                        @endphp</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Fine Information -->
        @if($borrowing->isOverdue())
            <div class="mt-6 bg-red-50 rounded-xl shadow-lg border-2 border-red-200 p-6">
                <h3 class="text-lg font-bold text-red-900 mb-4">⚠️ Informasi Denda</h3>
                <div class="space-y-3 text-sm">
                    <div>
                        <span class="font-semibold text-red-700">Terlambat:</span>
                        <span class="block font-bold text-lg text-red-600">{{ $borrowing->getDaysLate() }} hari</span>
                    </div>
                    <div>
                        <span class="font-semibold text-red-700">Denda:</span>
                        <span class="block font-bold text-lg text-red-600">Rp {{ number_format($borrowing->calculateFine(), 0, ',', '.') }}</span>
                    </div>
                    @if($borrowing->status === 'returned' && $borrowing->fine > 0)
                        <div class="border-t border-red-200 pt-3 mt-3">
                            <span class="font-semibold text-red-700">Denda Terbayar:</span>
                            <span class="block font-bold text-lg text-green-600">Rp {{ number_format($borrowing->fine, 0, ',', '.') }}</span>
                        </div>
                    @endif
                </div>
            </div>
        @elseif($borrowing->status === 'returned' && $borrowing->fine > 0)
            <div class="mt-6 bg-green-50 rounded-xl shadow-lg border-2 border-green-200 p-6">
                <h3 class="text-lg font-bold text-green-900 mb-4">✓ Denda Telah Dibayar</h3>
                <div class="space-y-3 text-sm">
                    <div>
                        <span class="font-semibold text-green-700">Jumlah Denda:</span>
                        <span class="block font-bold text-lg text-green-600">Rp {{ number_format($borrowing->fine, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        @elseif($borrowing->status === 'borrowed')
            <div class="mt-6 bg-blue-50 rounded-xl shadow-lg border-2 border-blue-200 p-6">
                <h3 class="text-lg font-bold text-blue-900 mb-4">ℹ️ Status Tepat Waktu</h3>
                <div class="space-y-3 text-sm">
                    <div>
                        <span class="font-semibold text-blue-700">Sisa Waktu:</span>
                        <span id="remaining-time" class="block font-bold text-lg text-blue-600">{{ now()->diffInDays($borrowing->due_date) }} hari</span>
                    </div>
                    <p class="text-blue-600 text-xs mt-2">Kembalikan sebelum jatuh tempo untuk menghindari denda</p>
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Confirmation Modal -->
<div id="confirmationModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 px-4">
    <div class="w-full max-w-md rounded-2xl bg-white shadow-2xl">
        <div class="border-b border-gray-200 bg-gradient-to-r from-indigo-600 to-blue-600 px-6 py-5 text-white">
            <h2 class="text-lg font-semibold">Konfirmasi Aksi</h2>
            <p class="mt-1 text-sm text-indigo-100">Pastikan data sudah benar sebelum melanjutkan</p>
        </div>
        <div class="px-6 py-6">
            <p id="confirmationMessage" class="text-gray-900"></p>
        </div>
        <div class="flex gap-3 border-t border-gray-200 bg-gray-50 px-6 py-4">
            <button id="cancelBtn" type="button" class="flex-1 rounded-lg border border-gray-300 bg-white px-4 py-2 font-medium text-gray-700 hover:bg-gray-100 transition">Batal</button>
            <button id="confirmBtn" type="button" class="flex-1 rounded-lg bg-indigo-600 px-4 py-2 font-medium text-white hover:bg-indigo-700 transition">Lanjutkan</button>
        </div>
    </div>
</div>

<script>
    // Confirmation modal handler
    document.addEventListener('DOMContentLoaded', function() {
        const confirmationModal = document.getElementById('confirmationModal');
        const confirmationMessage = document.getElementById('confirmationMessage');
        const cancelBtn = document.getElementById('cancelBtn');
        const confirmBtn = document.getElementById('confirmBtn');
        let pendingForm = null;

        // Intercept form submissions with data-confirm attribute
        document.querySelectorAll('form[data-confirm]').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const message = this.getAttribute('data-confirm');
                pendingForm = this;
                confirmationMessage.textContent = message;
                confirmationModal.classList.remove('hidden');
            });
        });

        // Handle confirm button
        confirmBtn.addEventListener('click', function() {
            if (pendingForm) {
                pendingForm.removeAttribute('data-confirm');
                confirmationModal.classList.add('hidden');
                pendingForm.submit();
            }
        });

        // Handle cancel button
        cancelBtn.addEventListener('click', function() {
            confirmationModal.classList.add('hidden');
            pendingForm = null;
        });

        // Close modal on backdrop click
        confirmationModal.addEventListener('click', function(e) {
            if (e.target === confirmationModal) {
                confirmationModal.classList.add('hidden');
                pendingForm = null;
            }
        });
    });

    // Data for real-time status update
    const borrowingData = {
        status: '{{ $borrowing->status }}',
        dueDate: '{{ $borrowing->due_date->toISOString() }}',
        returnedAt: '{{ $borrowing->returned_at ? $borrowing->returned_at->toISOString() : null }}',
        borrowedAt: '{{ $borrowing->borrowed_at->toISOString() }}'
    };

    function updateStatus() {
        const now = new Date();
        const dueDate = new Date(borrowingData.dueDate);
        const returnedAt = borrowingData.returnedAt ? new Date(borrowingData.returnedAt) : null;
        const borrowedAt = new Date(borrowingData.borrowedAt);

        let currentStatus, statusLabel, colorClass;

        if (borrowingData.status === 'returned') {
            const checkDate = returnedAt || now;
            const isLate = checkDate > dueDate;
            currentStatus = isLate ? 'returned_late' : 'returned_ontime';
            statusLabel = isLate ? 'Dikembalikan (Terlambat)' : 'Dikembalikan (Tepat Waktu)';
            colorClass = isLate ? 'bg-orange-100 text-orange-800' : 'bg-green-100 text-green-800';
        } else {
            const isOverdue = now > dueDate;
            currentStatus = isOverdue ? 'overdue' : 'borrowed';
            statusLabel = isOverdue ? 'Sedang Dipinjam (Terlambat)' : 'Sedang Dipinjam (Tepat Waktu)';
            colorClass = isOverdue ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800';

            // Update remaining time if still borrowed
            if (!isOverdue) {
                const remainingTime = document.getElementById('remaining-time');
                if (remainingTime) {
                    const diffTime = dueDate - now;
                    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                    remainingTime.textContent = diffDays + ' hari';
                }
            }

            // Update current duration for active borrowings
            const currentDuration = document.getElementById('current-duration');
            if (currentDuration) {
                const diffTime = now - borrowedAt;
                const diffDays = Math.floor(diffTime / (1000 * 60 * 60 * 24));
                const diffHours = Math.floor((diffTime % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const diffMinutes = Math.floor((diffTime % (1000 * 60 * 60)) / (1000 * 60));

                currentDuration.textContent = diffDays + ' hari ' + diffHours + ' jam ' + diffMinutes + ' menit';
            }
        }

        // Update actual duration for returned books (more detailed format)
        if (borrowingData.status === 'returned' && returnedAt) {
            const actualDuration = document.getElementById('actual-duration');
            if (actualDuration) {
                const diffTime = returnedAt - borrowedAt;
                const diffDays = Math.floor(diffTime / (1000 * 60 * 60 * 24));
                const diffHours = Math.floor((diffTime % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const diffMinutes = Math.floor((diffTime % (1000 * 60 * 60)) / (1000 * 60));

                actualDuration.textContent = diffDays + ' hari ' + diffHours + ' jam ' + diffMinutes + ' menit';
            }
        }

        // Update status badge
        const statusBadge = document.getElementById('status-badge');
        if (statusBadge) {
            statusBadge.className = `inline-block px-3 py-1 ${colorClass} rounded-full text-sm font-semibold`;
            statusBadge.textContent = statusLabel;
        }

        // Update status summary
        const statusSummary = document.getElementById('status-summary');
        if (statusSummary) {
            let summaryColor;
            if (currentStatus === 'borrowed') summaryColor = 'text-yellow-600';
            else if (currentStatus === 'overdue') summaryColor = 'text-red-600';
            else if (currentStatus === 'returned_ontime') summaryColor = 'text-green-600';
            else if (currentStatus === 'returned_late') summaryColor = 'text-orange-600';

            statusSummary.innerHTML = `<span class="${summaryColor}">${statusLabel}</span>`;
        }
    }

    // Update status immediately
    updateStatus();

    // Update every minute for real-time duration
    setInterval(updateStatus, 60000);
</script>
@endsection
