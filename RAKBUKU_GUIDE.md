# RakBuku - Aplikasi Manajemen Peminjaman Buku

Aplikasi web modern untuk mengelola peminjaman buku di perpustakaan dengan fitur lengkap untuk admin dan pengguna biasa.

## 🎯 Fitur Utama

### Admin
- 📊 Dashboard dengan statistik
- 📚 CRUD (Create, Read, Update, Delete) Data Buku
- 📂 Kelola Kategori Buku
- 👥 Kelola Anggota Perpustakaan
- 📋 CRUD Transaksi Peminjaman
- 🔍 Pencarian dan Filter Data

### User
- 🏠 Dashboard dengan riwayat peminjaman
- 🔍 Pencarian buku
- 📚 Peminjaman dan pengembalian buku
- 👤 Kelola profil pengguna

## 🚀 Teknologi

- **Framework**: Laravel 11
- **UI/CSS**: Tailwind CSS 4
- **Database**: MySQL/SQLite
- **JavaScript**: Vite

## 📋 Instalasi & Setup

### 1. Clone Repository
```bash
cd c:\laragon\www\RakBuku
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Setup Environment
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Database Setup
```bash
php artisan migrate
php artisan db:seed
```

### 5. Build Assets
```bash
npm run build
# atau untuk development:
npm run dev
```

### 6. Jalankan Server
```bash
php artisan serve
```

Server akan berjalan di `http://localhost:8000`

## 👤 Akun Test

### Admin
- **Email**: admin@rakbuku.com
- **Password**: password

### User 1
- **Email**: budi@example.com
- **Password**: password

### User 2
- **Email**: siti@example.com
- **Password**: password

## 📚 Fitur Aplikasi

### Halaman Publik
- Halaman Landing dengan informasi aplikasi
- Login & Register untuk pengguna baru

### Admin Dashboard
- Statistik jumlah buku, member, dan transaksi
- Menu cepat untuk akses CRUD

### Manajemen Buku
- ✅ Tambah buku baru dengan detail lengkap
- ✅ Lihat daftar buku dengan filter kategori
- ✅ Edit informasi buku
- ✅ Hapus buku dari sistem
- ✅ Pantau ketersediaan stok buku

### Manajemen Kategori (Admin)
- ✅ Buat kategori buku baru
- ✅ Edit kategori
- ✅ Hapus kategori
- ✅ Lihat jumlah buku per kategori

### Manajemen Transaksi
- **Admin**: Buat, lihat, edit, dan hapus transaksi untuk semua pengguna
- **User**: Lihat riwayat peminjaman, pinjam buku, dan kembalikan buku

### Fitur Pencarian
- Pencarian berdasarkan judul, pengarang, ISBN
- Filter berdasarkan kategori
- Filter berdasarkan ketersediaan stok

## 🎨 Desain UI

Aplikasi dirancang dengan prinsip modern dan user-friendly:
- Tampilan responsif untuk desktop, tablet, dan mobile
- Warna gradient yang menarik
- Ikon emoji untuk visual yang lebih baik
- Navigation yang intuitif
- Feedback pesan untuk setiap aksi

## 📊 Struktur Database

### Users
- Menyimpan data pengguna dengan role (admin/user)
- Fields: name, email, password, role, phone, address

### Categories
- Kategori buku
- Fields: name, description

### Books
- Data buku
- Fields: title, author, isbn, category_id, description, total_quantity, available_quantity, publisher, publication_year

### Borrowings
- Riwayat peminjaman
- Fields: user_id, book_id, borrowed_at, due_date, returned_at, status, fine, notes

## 🔐 Keamanan

- Password di-hash menggunakan bcrypt
- CSRF protection pada semua form
- Authentication middleware untuk proteksi route
- Authorization checks untuk admin-only actions

## 🛣️ Routes Utama

```
GET  /                           - Halaman landing
GET  /login                      - Form login
POST /login                      - Process login
GET  /register                   - Form register
POST /register                   - Process register
POST /logout                     - Logout

GET  /dashboard                  - Dashboard (admin/user)

GET  /books                      - Daftar buku
GET  /books/{id}                - Detail buku
GET  /books/create              - Form tambah buku (admin)
POST /books                      - Store buku baru (admin)
GET  /books/{id}/edit           - Form edit buku (admin)
PUT  /books/{id}                - Update buku (admin)
DELETE /books/{id}              - Hapus buku (admin)
POST /books/{book}/borrow       - Pinjam buku (user)

GET  /borrowings                 - Daftar transaksi
GET  /borrowings/{id}           - Detail transaksi
GET  /borrowings/create         - Form buat transaksi (admin)
POST /borrowings                 - Store transaksi (admin)
GET  /borrowings/{id}/edit      - Form edit transaksi (admin)
PUT  /borrowings/{id}           - Update transaksi (admin)
POST /borrowings/{id}/return    - Kembalikan buku
DELETE /borrowings/{id}         - Hapus transaksi (admin)

GET  /categories                 - Kelola kategori (admin)
GET  /categories/create         - Form tambah kategori (admin)
POST /categories                 - Store kategori (admin)
GET  /categories/{id}/edit      - Form edit kategori (admin)
PUT  /categories/{id}           - Update kategori (admin)
DELETE /categories/{id}         - Hapus kategori (admin)
```

## 📝 Catatan Pengembangan

- Aplikasi menggunakan Laravel's built-in authentication
- Semua blade templates menggunakan Tailwind CSS untuk styling
- Form validation dilakukan di server-side
- Database relationships menggunakan Eloquent ORM

## 🐛 Troubleshooting

### Migrasi gagal
```bash
php artisan migrate:reset
php artisan migrate
php artisan db:seed
```

### Assets tidak loaded
```bash
npm run build
```

### Cache issues
```bash
php artisan cache:clear
php artisan route:clear
php artisan config:clear
```

## 📄 License

Ini adalah aplikasi untuk tujuan pembelajaran.

## 👨‍💻 Developer Notes

Aplikasi ini telah dikembangkan dengan best practices Laravel:
- MVC architecture yang jelas
- Eloquent models dengan relationships
- Form validation
- Middleware untuk authorization
- Blade template engine untuk views
- Tailwind CSS untuk responsive design

Untuk development lebih lanjut, pastikan untuk:
1. Menjalankan `npm run dev` untuk development assets
2. Menggunakan `php artisan tinker` untuk testing
3. Membaca dokumentasi Laravel untuk referensi

Selamat menggunakan RakBuku! 📚✨
