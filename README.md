# SABANA POS – Management System

Aplikasi Laravel 11 untuk sistem kasir dan manajemen internal UMKM Sabana Fried Chicken.

## Fitur
- Login dan role Owner / Cashier.
- Dashboard ringkas.
- CRUD Produk, Kategori, dan Pengguna (khusus Owner).
- Kasir dengan keranjang, tunai/QRIS, total dan kembalian otomatis.
- Stok otomatis berkurang saat transaksi berhasil.
- Riwayat transaksi dan pembatalan transaksi oleh Owner (stok dikembalikan).
- Pencatatan pengeluaran.
- Laporan periode tertentu dan export CSV/PDF.
- Pencarian, filter, sorting dasar, validasi dan tampilan responsif.

## Kebutuhan
- PHP 8.2 atau lebih baru
- Composer 2
- Ekstensi PHP: PDO, pdo_sqlite (atau pdo_mysql), mbstring, openssl, tokenizer, xml, ctype, json, fileinfo

## Cara menjalankan (Laragon / Windows)
1. Extract ZIP ke folder `C:\laragon\www\sabana-pos`.
2. Buka Terminal/CMD pada folder project.
3. Jalankan:

```bash
composer install
copy .env.example .env
php artisan key:generate
```

4. Untuk SQLite (paling mudah), buat file kosong `database/database.sqlite`, lalu pastikan `.env` berisi:

```env
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

5. Jalankan migrasi dan data demo:

```bash
php artisan migrate --seed
```

6. Jalankan server:

```bash
php artisan serve
```

7. Buka `http://127.0.0.1:8000`.

## Akun demo
- Owner: `owner` / `password123`
- Kasir: `kasir` / `password123`

Ganti password demo sebelum dipakai dengan data usaha sungguhan.

## Jika menggunakan MySQL Laragon
Buat database `sabana_pos`, lalu ubah `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sabana_pos
DB_USERNAME=root
DB_PASSWORD=
```

Kemudian jalankan `php artisan migrate --seed`.

## Catatan pengembangan
- Export PDF menggunakan `barryvdh/laravel-dompdf` yang akan dipasang saat `composer install`.
- Produk contoh dan harga di seeder adalah data dummy, silakan sesuaikan dengan daftar menu dan harga outlet Sabana yang menjadi objek tugas.
- Estimasi selisih laporan saat ini dihitung dari penjualan dikurangi pengeluaran yang dicatat. HPP bahan baku belum dimodelkan terpisah, sehingga angka ini belum merupakan laba bersih akuntansi.
- Upload foto produk, integrasi payment gateway QRIS, dan pencetakan printer kasir belum diintegrasikan.
