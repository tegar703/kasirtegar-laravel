# Sistem Admin Kategori dan Barang

Sistem CRUD lengkap untuk mengelola kategori dan barang produk dengan tema Sneat Admin Template.

## Fitur yang Tersedia

### Kategori
- ✅ Tambah kategori baru
- ✅ Lihat daftar kategori
- ✅ Edit kategori
- ✅ Hapus kategori
- ✅ Status aktif/nonaktif
- ✅ Deskripsi kategori

### Barang
- ✅ Tambah barang baru
- ✅ Lihat daftar barang
- ✅ Edit barang
- ✅ Hapus barang
- ✅ Upload gambar barang
- ✅ Kategori barang
- ✅ Harga dan stok
- ✅ Status tersedia/habis/nonaktif

## Instalasi dan Setup

### 1. Jalankan Migration
```bash
php artisan migrate
```

### 2. Jalankan Seeder (Opsional)
```bash
php artisan db:seed
```

### 3. Buat Link Storage untuk Gambar
```bash
php artisan storage:link
```

## Struktur Database

### Tabel `kategoris`
- `id` - Primary key
- `nama` - Nama kategori
- `deskripsi` - Deskripsi kategori (nullable)
- `status` - Status aktif/nonaktif
- `created_at` - Timestamp pembuatan
- `updated_at` - Timestamp update

### Tabel `barangs`
- `id` - Primary key
- `nama` - Nama barang
- `kategori_id` - Foreign key ke tabel kategoris
- `harga` - Harga barang
- `stok` - Jumlah stok
- `deskripsi` - Deskripsi barang (nullable)
- `gambar` - Nama file gambar (nullable)
- `status` - Status tersedia/habis/nonaktif
- `created_at` - Timestamp pembuatan
- `updated_at` - Timestamp update

## Routes yang Tersedia

### Admin Routes (dengan middleware auth)
```
GET    /admin/kategori          - Daftar kategori
GET    /admin/kategori/create   - Form tambah kategori
POST   /admin/kategori          - Simpan kategori
GET    /admin/kategori/{id}     - Detail kategori
GET    /admin/kategori/{id}/edit - Form edit kategori
PUT    /admin/kategori/{id}     - Update kategori
DELETE /admin/kategori/{id}     - Hapus kategori

GET    /admin/barang            - Daftar barang
GET    /admin/barang/create     - Form tambah barang
POST   /admin/barang            - Simpan barang
GET    /admin/barang/{id}       - Detail barang
GET    /admin/barang/{id}/edit  - Form edit barang
PUT    /admin/barang/{id}       - Update barang
DELETE /admin/barang/{id}       - Hapus barang
```

## Cara Penggunaan

### 1. Akses Admin Panel
- Login ke sistem
- Akses `/admin/kategori` untuk mengelola kategori
- Akses `/admin/barang` untuk mengelola barang

### 2. Mengelola Kategori
- Klik "Tambah Kategori" untuk membuat kategori baru
- Isi nama, deskripsi, dan pilih status
- Klik "Simpan" untuk menyimpan

### 3. Mengelola Barang
- Klik "Tambah Barang" untuk membuat barang baru
- Pilih kategori, isi nama, harga, stok
- Upload gambar (opsional)
- Pilih status dan isi deskripsi
- Klik "Simpan" untuk menyimpan

### 4. Edit dan Hapus
- Gunakan tombol dropdown pada setiap baris data
- Pilih "Edit" untuk mengubah data
- Pilih "Hapus" untuk menghapus data (dengan konfirmasi)

## Validasi Input

### Kategori
- Nama: Required, string, max 255 karakter, unique
- Status: Required, enum (aktif/nonaktif)
- Deskripsi: Optional, string

### Barang
- Nama: Required, string, max 255 karakter
- Kategori: Required, exists di tabel kategoris
- Harga: Required, numeric, min 0
- Stok: Required, integer, min 0
- Status: Required, enum (tersedia/habis/nonaktif)
- Gambar: Optional, image, max 2MB, format: jpg/png/gif
- Deskripsi: Optional, string

## Tema dan UI

Sistem menggunakan tema Sneat Admin Template dengan:
- Bootstrap 5
- Boxicons untuk icon
- Responsive design
- Modern card-based layout
- Form validation styling
- Alert notifications
- Pagination

## Keamanan

- Middleware authentication untuk semua route admin
- CSRF protection pada semua form
- File upload validation
- SQL injection protection dengan Eloquent ORM
- XSS protection dengan Blade templating

## Troubleshooting

### Gambar tidak muncul
- Pastikan sudah menjalankan `php artisan storage:link`
- Periksa permission folder storage
- Pastikan file gambar ada di `storage/app/public/barang/`

### Error database
- Jalankan `php artisan migrate:fresh` untuk reset database
- Jalankan `php artisan db:seed` untuk data sample

### Route tidak ditemukan
- Jalankan `php artisan route:clear`
- Jalankan `php artisan config:clear`
- Periksa file `routes/web.php`

## Support

Untuk bantuan lebih lanjut, silakan hubungi tim development.
