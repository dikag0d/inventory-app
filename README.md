# Sistem Pendataan Barang - Laravel

Aplikasi manajemen inventori berbasis Laravel dengan antarmuka bahasa Indonesia.

## 🚀 Cara Menjalankan Aplikasi

### Menjalankan Server Development

```bash
cd /home/dika/web/inventory-app
php artisan serve
```

Aplikasi akan berjalan di: **http://127.0.0.1:8000**

### Menghentikan Server

Tekan `Ctrl+C` di terminal tempat server berjalan.

## 📋 Fitur Aplikasi

- ✅ **Tambah Barang** - Menambahkan data barang baru dengan validasi
- ✅ **Lihat Daftar** - Menampilkan semua barang dengan pagination
- ✅ **Cari Barang** - Mencari berdasarkan kode, nama, atau kategori
- ✅ **Detail Barang** - Melihat informasi lengkap barang
- ✅ **Edit Barang** - Mengubah data barang yang sudah ada
- ✅ **Hapus Barang** - Menghapus data barang dengan konfirmasi

## 🗂️ Struktur Data

Setiap barang memiliki informasi:
- **Kode Barang** - Kode unik untuk identifikasi (wajib)
- **Nama Barang** - Nama lengkap barang (wajib)
- **Kategori** - Kategori/jenis barang (wajib)
- **Jumlah** - Stok barang dalam angka (wajib)
- **Satuan** - Unit pengukuran (Pcs, Unit, Box, Kg, dll) (wajib)
- **Harga** - Harga barang dalam Rupiah (wajib)
- **Keterangan** - Deskripsi tambahan (opsional)

## 💻 Teknologi yang Digunakan

- **Backend**: Laravel 12
- **Database**: SQLite
- **Frontend**: Bootstrap 5
- **JavaScript**: SweetAlert2 untuk konfirmasi
- **PHP**: 8.3.6

## 📊 Data Contoh

Aplikasi sudah dilengkapi dengan 5 data contoh:
1. Laptop ASUS ROG (Elektronik)
2. Mouse Logitech MX Master (Elektronik)
3. Kertas A4 (Alat Tulis)
4. Meja Kantor (Furniture)
5. Tinta Printer Epson (Elektronik)

## 🎨 Tampilan

Aplikasi menggunakan desain modern dengan:
- Gradient warna ungu sebagai tema utama
- Animasi smooth pada hover
- Responsive design untuk semua ukuran layar
- Badge berwarna untuk kode dan kategori
- Format mata uang Rupiah otomatis

## 📝 Panduan Penggunaan

### Menambah Barang Baru
1. Klik tombol **"Tambah Barang"**
2. Isi semua field yang bertanda bintang (*)
3. Pilih satuan dari dropdown
4. Klik **"Simpan Data"**

### Mencari Barang
1. Ketik kata kunci di kotak pencarian
2. Klik tombol **"Cari"**
3. Untuk reset, klik tombol **"Reset"**

### Mengedit Barang
1. Klik ikon pensil (✏️) pada baris barang
2. Ubah data yang diinginkan
3. Klik **"Update Data"**

### Menghapus Barang
1. Klik ikon tempat sampah (🗑️) pada baris barang
2. Konfirmasi penghapusan di dialog yang muncul
3. Klik **"Ya, Hapus!"** untuk menghapus

## 🔒 Validasi

Aplikasi memiliki validasi untuk:
- Kode barang harus unik (tidak boleh duplikat)
- Semua field wajib harus diisi
- Jumlah dan harga harus berupa angka
- Tidak boleh ada nilai negatif

## 📂 Lokasi File Penting

- **Controller**: `app/Http/Controllers/BarangController.php`
- **Model**: `app/Models/Barang.php`
- **Views**: `resources/views/barang/`
- **Routes**: `routes/web.php`
- **Database**: `database/database.sqlite`

## 🛠️ Perintah Artisan Berguna

```bash
# Melihat daftar route
php artisan route:list

# Menjalankan migration
php artisan migrate

# Membersihkan cache
php artisan cache:clear

# Melihat informasi aplikasi
php artisan about
```

## 📞 Informasi Tambahan

Aplikasi ini dibuat dengan Laravel dan menggunakan SQLite sebagai database, sehingga tidak memerlukan instalasi MySQL/PostgreSQL. Semua data tersimpan di file `database.sqlite`.

Untuk pengembangan lebih lanjut, Anda dapat:
- Menambahkan fitur export ke Excel/PDF
- Menambahkan upload gambar barang
- Membuat sistem notifikasi stok rendah
- Menambahkan autentikasi user
- Membuat laporan dan statistik
