# 📌 Panduan Sistem Denda Keterlambatan

Sistem denda telah diimplementasikan untuk menangani keterlambatan pengembalian buku di RakBuku. Berikut adalah panduan lengkapnya:

## 🎯 Fitur Utama

### 1. **Perhitungan Denda Otomatis**
- Denda dihitung secara otomatis ketika buku dikembalikan melewati tanggal jatuh tempo
- Formula: `Hari Terlambat × Tarif Per Hari`
- Denda memiliki batas maksimal untuk mencegah akumulasi yang berlebihan

### 2. **Konfigurasi Denda (Admin)**
- Admin dapat mengatur tarif denda per hari
- Admin dapat mengatur batas maksimal denda
- Akses: Menu navigasi → **⚙️ Denda** (Admin Only)

### 3. **Status Denda pada Peminjaman**
Terdapat 3 status denda:
- **Tidak Ada Denda (-)**  → Pengembalian tepat waktu
- **Rp X.XXX (Merah)**   → Terlambat, denda menunggu pembayaran
- **✓ Rp X.XXX (Hijau)**  → Denda sudah dibayar

### 4. **Kolom Informasi Denda**
Setiap detail peminjaman menampilkan:
- **Terlambat**: Jumlah hari keterlambatan
- **Denda**: Jumlah denda yang harus dibayar
- **Denda Terbayar**: Jumlah denda yang telah dibayar (jika sudah dikembalikan)

---

## 📊 Contoh Perhitungan Denda

**Skenario:**
- Tanggal Jatuh Tempo: 25 April 2026
- Tanggal Pengembalian: 30 April 2026
- Tarif Per Hari: Rp 5.000
- Batas Maksimal: Rp 100.000

**Perhitungan:**
- Hari Terlambat: 5 hari
- Denda = 5 × Rp 5.000 = **Rp 25.000**

**Skenario dengan Batas Maksimal:**
- Hari Terlambat: 25 hari
- Perhitungan: 25 × Rp 5.000 = Rp 125.000
- Karena melebihi batas maksimal, denda dibatasi menjadi **Rp 100.000**

---

## 🔧 Cara Mengatur Konfigurasi Denda

### Langkah 1: Akses Menu Denda
1. Login sebagai **Admin**
2. Klik menu **⚙️ Denda** di navbar
3. Anda akan melihat halaman konfigurasi denda

### Langkah 2: Atur Tarif Denda
1. **Tarif Denda Per Hari (Rp)**: Masukkan nominal untuk setiap hari terlambat
   - Contoh: `5000` = Rp 5.000 per hari

2. **Maksimal Denda (Rp)**: Masukkan batas maksimal total denda
   - Contoh: `100000` = Rp 100.000 maksimal

### Langkah 3: Simpan Perubahan
- Klik tombol **💾 Simpan Perubahan**
- Konfirmasi perubahan dengan pesan sukses

---

## 📋 Menampilkan Informasi Denda

### Di Tabel Transaksi (Borrowings Index)
Kolom baru "Denda" menampilkan:
- **Rp X.XXX** (Warna Merah) = Masih terhutang
- **✓ Rp X.XXX** (Warna Hijau) = Sudah dibayar
- **-** (Warna Abu-abu) = Tidak ada denda

### Di Detail Transaksi (Borrowings Show)
**Sidebar Kanan:**
- **Jika Terlambat**: Menampilkan kotak merah dengan detail denda
- **Jika Sudah Dikembalikan dengan Denda**: Menampilkan kotak hijau
- **Jika Tepat Waktu**: Menampilkan kotak biru dengan sisa waktu

---

## 💼 Proses Pengembalian Buku

### Alur Admin Mengembalikan Buku:
1. Buka detail transaksi peminjaman
2. Klik tombol **✓ Kembalikan Buku**
3. Sistem otomatis:
   - Menghitung denda (jika ada)
   - Update status menjadi "Dikembalikan"
   - Tambah jumlah buku tersedia
   - Tampilkan pesan dengan info denda

### Pesan Konfirmasi:
```
✓ Buku berhasil dikembalikan. Denda: Rp 25.000
```
(Pesan ini hanya tampil jika ada denda)

---

## 📱 Status di Halaman Transaksi

Tabel transaksi menampilkan status dengan warna:
- 🟡 **Sedang Dipinjam** (Kuning) = Masih dalam periode peminjaman
- 🟢 **Dikembalikan** (Hijau) = Sudah dikembalikan (tepat waktu atau terlambat)
- 🔴 **Terlambat** (Merah) = Keterlambatan belum diatasi

---

## ⚠️ Catatan Penting

1. **Denda Otomatis**: Denda dihitung otomatis saat pengembalian, tidak perlu input manual
2. **Batas Maksimal**: Untuk melindungi dari denda yang terlalu tinggi, selalu ada batas maksimal
3. **Status Overdue**: Sistem mendeteksi otomatis buku yang belum dikembalikan melewati jatuh tempo
4. **Field Fine**: Field `fine` di database menyimpan nilai denda yang sudah dibayar

---

## 🔄 Sinkronisasi dengan Sistem

### Kolom Database yang Digunakan:
- `fine` → Menyimpan jumlah denda (diisi saat return)
- `status` → Menunjukkan status (borrowed/returned/overdue)
- `returned_at` → Tanggal pengembalian aktual

### Query Denda Otomatis:
```php
// Di Borrowing Model
$daysLate = $this->due_date->diffInDays($this->returned_at);
$fine = $daysLate * $fineSetting->fine_per_day;
$fine = min($fine, $fineSetting->max_fine); // Apply max limit
```

---

## ✅ Checklist Implementasi

- ✅ Tabel `fine_settings` dibuat
- ✅ Model `FineSetting` dibuat
- ✅ Method `calculateFine()` di Borrowing Model
- ✅ Method `getDaysLate()` di Borrowing Model
- ✅ Method `isOverdue()` di Borrowing Model
- ✅ Controller `FineSettingController` dibuat
- ✅ Routes untuk fine-settings dibuat
- ✅ View fine-settings/show.blade.php dibuat
- ✅ View borrowings/show.blade.php diupdate
- ✅ View borrowings/index.blade.php diupdate (kolom denda)
- ✅ Navbar diupdate dengan link konfigurasi denda
- ✅ BorrowingController.return() diupdate untuk kalkulasi denda
- ✅ Migration dijalankan

---

## 🚀 Testing Sistem Denda

### Test Case 1: Pengembalian Tepat Waktu
- Pinjam buku dengan jatuh tempo 5 hari
- Kembalikan dalam 5 hari atau kurang
- **Expected**: Tidak ada denda

### Test Case 2: Pengembalian Terlambat
- Pinjam buku dengan jatuh tempo 5 hari
- Kembalikan setelah 8 hari (3 hari terlambat)
- **Expected**: Denda = 3 × Rp 5.000 = Rp 15.000

### Test Case 3: Denda Melebihi Batas Maksimal
- Pinjam buku dengan jatuh tempo 5 hari
- Kembalikan setelah 30 hari (25 hari terlambat)
- Tarif: Rp 5.000/hari, Max: Rp 100.000
- **Expected**: Denda dibatasi ke Rp 100.000 (bukan Rp 125.000)

---

## 📞 Support

Jika ada pertanyaan atau masalah dengan sistem denda, hubungi admin sistem.
