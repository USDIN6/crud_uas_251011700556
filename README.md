# UAS Rekayasa Web - Aplikasi CRUD Alat Musik Studio (Laravel)

- **Nama Mahasiswa**: Fithran Fuadi
- **NIM**: 251011700556 (Digit Terakhir: `6` -> Kategori **Data Alat Musik Studio**)
- **Mata Kuliah**: Rekayasa Web - Program Studi Sistem Informasi, Universitas Pamulang

## Kredensial Login Admin
- **URL Login**: `/login`
- **Username**: `admin`
- **Password**: `admin123`

## Fitur Aplikasi
1. **Storefront Publik**:
   - **Overview (`/`)**: Halaman utama Auralis Acoustics dengan Flagship Bento Showcase, Acoustic Engine Explorer interaktif, dan prinsip rekayasa audio.
   - **Products (`/products`, `/products/{id}`, `/detail/{id}`)**: Halaman katalog terpisah dengan pencarian, filter kategori/ketersediaan, urutkan harga, serta pagination **AJAX tanpa reload halaman**, dilengkapi **Audio Bag** (keranjang & checkout langsung ke database `orders`).
   - **Lacak Pesanan (`/track`)**: Pelacakan status pesanan real-time menggunakan kode order (`AUR-...`).
2. **Autentikasi Manual (`/admin` -> `/login`, `/logout`)**: Akses admin hanya melalui URL `/admin` (tidak ditampilkan di halaman publik), memakai kolom `username` + `password` pada tabel `users`.
3. **Backend Admin (`/admin/alat-musik`, `/admin/orders`)**:
   - Terproteksi middleware `auth` dengan layout sidebar gelap + Bootstrap 5.
   - Tabel interaktif **DataTables** (search, sort, pagination bahasa Indonesia).
   - **CRUD Lengkap** (`index`, `create`, `show`, `store`, `edit`, `update`, `destroy`) termasuk manajemen pesanan pelanggan (`orders`).
   - Upload & update gambar ke `storage/app/public/uploads` (otomatis menghapus file gambar lama saat edit/hapus).
   - Validasi input server-side dengan pesan error bahasa Indonesia.
   - **Export PDF** katalog & valuasi produk menggunakan `barryvdh/laravel-dompdf`.

## Cara Menjalankan di Laptop Penguji
1. Ekstrak folder project ke direktori web server (mis. `C:\laragon\www\crud_uas_251011700556`) atau folder kerja lain.
2. Jalankan instalasi dependency:
   ```bash
   composer install
   ```
3. Salin `.env.example` menjadi `.env`:
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```
4. Buat database kosong di MySQL dengan nama `db_uas_251011700556`, lalu jalankan migrasi & seeder (atau import file cadangan `db_uas_251011700556.sql`):
   ```bash
   php artisan migrate --seed
   ```
5. Buat symlink storage agar gambar upload tampil:
   ```bash
   php artisan storage:link
   ```
6. Jalankan server lokal:
   ```bash
   php artisan serve
   ```
7. Buka browser ke `http://localhost:8000` (publik) atau `http://localhost:8000/login` (admin).
