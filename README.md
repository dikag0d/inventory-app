# Sistem Pendataan Barang - Laravel

Aplikasi manajemen inventori berbasis Laravel dengan antarmuka bahasa Indonesia.

## 🚀 Cara Menjalankan Aplikasi (Docker/Sail)

Aplikasi ini menggunakan environment **Laravel Sail** (Docker) untuk kemudahan development.

### Prasyarat
- Docker Desktop / Docker Engine sudah terinstall dan berjalan.

### Langkah-langkah
1. Masuk ke direktori project:
    ```bash
    cd inventory-app
    ```
2. Jalankan aplikasi menggunakan Sail:
    ```bash
    ./vendor/bin/sail up -d
    ```
3. Akses aplikasi di browser:
    - **Aplikasi Utama**: [http://localhost](http://localhost)
    - **Database Manager (phpMyAdmin)**: [http://localhost:8080](http://localhost:8080)

### Detail Login Database
Jika Anda perlu mengakses database secara manual atau via phpMyAdmin:
- **Server**: `mysql`
- **Username**: `sail`
- **Password**: `password`
- **Database**: `laravel`

### Menghentikan Aplikasi
Untuk mematikan container:
```bash
./vendor/bin/sail down
```

---

## 💻 Cara Menjalankan Alternatif (Tanpa Docker)

Jika Anda ingin menjalankan secara manual menggunakan PHP built-in server:

1. Install dependensi:
    ```bash
    composer install
    npm install && npm run build
    ```
2. Konfigurasi `.env` (sesuaikan database ke MySQL lokal atau SQLite).
3. Jalankan migrasi:
    ```bash
    php artisan migrate
    ```
4. Jalankan server:
    ```bash
    php artisan serve
    ```
   Akses di [http://localhost:8000](http://localhost:8000)

---

## 📋 Fitur Aplikasi

- ✅ **Tambah Barang** - Menambahkan data barang baru dengan validasi
- ✅ **Lihat Daftar** - Menampilkan semua barang dengan pagination
- ✅ **Cari Barang** - Mencari berdasarkan kode, nama, atau kategori
- ✅ **Detail Barang** - Melihat informasi lengkap barang
- ✅ **Edit Barang** - Mengubah data barang yang sudah ada
- ✅ **Hapus Barang** - Menghapus data barang dengan konfirmasi

## 💻 Teknologi yang Digunakan

- **Backend**: Laravel 12
- **Database**: MySQL (via Docker)
- **Frontend**: Bootstrap 5
- **Asset Bundler**: Vite (Tailwind CSS support)

## 🛠️ Perintah Berguna (via Sail)

```bash
# Menjalankan migrasi database
./vendor/bin/sail artisan migrate

# Membersihkan cache
./vendor/bin/sail artisan cache:clear

# Masuk ke terminal container
./vendor/bin/sail shell
```
