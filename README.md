# Aplikasi Penjualan (Laravel 11/12 + MySQL)

Fitur: login (admin/kasir), dashboard, CRUD kategori/produk/pelanggan/pengguna,
kasir (keranjang, stok berkurang otomatis, kembalian), riwayat + filter tanggal, struk cetak.

Hak akses: **admin** = semua menu. **kasir** = dashboard, kasir, riwayat (miliknya), pelanggan.

## Persyaratan
PHP 8.2+, Composer, MySQL/MariaDB (XAMPP / Laragon cukup).

## Langkah instalasi
1. Buat project Laravel baru:
   ```
   composer create-project laravel/laravel penjualan
   ```
2. Salin isi folder zip ini (`app`, `database`, `resources`, `routes`) ke dalam folder `penjualan`,
   pilih **Replace/Timpa** jika ditanya. (Migration users bawaan Laravel otomatis tertimpa.)
3. Buat database kosong bernama `db_penjualan` (phpMyAdmin atau `CREATE DATABASE db_penjualan;`).
4. Edit file `.env` di folder `penjualan`:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_penjualan
   DB_USERNAME=root
   DB_PASSWORD=

   SESSION_DRIVER=file
   CACHE_STORE=file
   QUEUE_CONNECTION=sync
   ```
5. Jalankan:
   ```
   cd penjualan
   php artisan migrate:fresh --seed
   php artisan serve
   ```
6. Buka http://127.0.0.1:8000

## Akun contoh
| Role  | Username | Password  |
|-------|----------|-----------|
| Admin | admin    | admin123  |
| Kasir | kasir    | kasir123  |

Segera ganti password lewat menu Pengguna sebelum dipakai sungguhan.
