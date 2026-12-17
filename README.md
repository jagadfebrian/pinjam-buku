# PinjamBuku.id — Sistem Peminjaman Buku Perpustakaan

Aplikasi web peminjaman buku perpustakaan berbasis **Laravel 12 + MySQL**, dibuat sesuai
dokumen *Desain Proyek – Sistem Peminjaman Buku (Revisi)*. Dijalankan secara lokal dengan **Laragon**.

## Fitur

**Admin (petugas)**
- Dashboard: 8 widget ringkasan (Total Buku, Stok Buku, Sedang Dipinjam, Terlambat, Total Anggota,
  Peminjam Aktif, Total Peminjaman, Total Denda) dan panel **Pengingat Jatuh Tempo** (H-2 s.d. terlambat).
- Data Buku: kelola **Kategori** (kode klasifikasi DDC), **Buku** (ISBN, deskripsi, sampul), dan
  **Eksemplar** (kode unik, lokasi rak, kondisi baik/rusak/hilang) + **cetak label barcode**.
- Peminjaman Buku: tambah peminjaman (info anggota otomatis, kode eksemplar bisa diketik atau
  di-scan barcode), Kembalikan (denda dihitung otomatis), Tandai Lunas, dan Perpanjang.
- Riwayat Peminjaman semua transaksi dengan filter tanggal, nama anggota, dan status.
- Manajemen Member: kelola akun admin dan anggota.

**Anggota**
- Pinjaman Saya (halaman pertama setelah login): pengingat jatuh tempo, ringkasan, dan tombol Perpanjang.
- Katalog Buku: cari judul, penulis, atau ISBN dengan filter kategori, lengkap dengan jumlah eksemplar
  tersedia dan lokasi rak.
- Riwayat peminjaman pribadi.

**Aturan peminjaman** (bisa diubah di `config/perpustakaan.php`, lalu jalankan `php artisan config:clear`):

| Aturan | Nilai |
|---|---|
| Maksimal pinjaman aktif per anggota | 3 eksemplar |
| Lama peminjaman | 7 hari (jatuh tempo otomatis) |
| Perpanjangan | 1 kali, +7 hari, sebelum/tepat pada jatuh tempo |
| Syarat meminjam & memperpanjang | tidak ada pinjaman terlambat dan tidak ada denda belum lunas |
| Denda | Rp1.000 per hari per eksemplar |
| Pengingat jatuh tempo | mulai H-2, tampil di dashboard (tanpa email) |

## Kebutuhan

- **Laragon** (Full) dengan **PHP 8.2 atau lebih baru** dan MySQL/MariaDB.
  Cek versi PHP: klik kanan Laragon → *PHP* → *Version*. Jika masih PHP 8.1 atau lebih lama,
  tambahkan PHP 8.2/8.3 (unduh versi *Thread Safe x64* dari windows.php.net, ekstrak ke
  `C:\laragon\bin\php\`, lalu pilih versinya di menu tersebut).
- Ekstensi PHP `fileinfo`, `pdo_mysql`, `mbstring`, `openssl` aktif (klik kanan Laragon → *PHP* → *Extensions*).
  Biasanya sudah aktif secara bawaan.
- Tidak perlu internet saat aplikasi dipakai. Folder `vendor` (library Laravel) serta Bootstrap, Bootstrap Icons,
  Flatpickr (kalender), Tom Select (dropdown filter), dan font Plus Jakarta Sans sudah disertakan di `public/vendor/`.

## Cara Menjalankan di Laragon

### Cara cepat (otomatis)

1. Ekstrak folder `pinjambuku` ke `C:\laragon\www\` sehingga menjadi `C:\laragon\www\pinjambuku`.
2. Buka Laragon, klik **Start All** (Apache/Nginx dan MySQL harus menyala).
3. Klik **Terminal** di Laragon, lalu jalankan:
   ```
   cd C:\laragon\www\pinjambuku
   setup.bat
   ```
4. Klik kanan Laragon → **Reload** (atau Stop lalu Start All) agar alamat `pinjambuku.test` dibuat.
5. Buka **http://pinjambuku.test** di browser.

### Cara manual (langkah demi langkah)

Jalankan dari Terminal Laragon di folder `C:\laragon\www\pinjambuku`:

```
copy .env.example .env
composer install          (lewati jika folder vendor sudah ada)
php artisan key:generate
```

Buat database bernama `pinjambuku` lewat HeidiSQL (tombol **Database** di Laragon) atau perintah:

```
mysql -u root -e "CREATE DATABASE pinjambuku"
```

Lalu buat tabel dan isi data contoh:

```
php artisan migrate --seed
```

Buka **http://pinjambuku.test**. Jika alamat itu tidak terbuka, gunakan
**http://localhost/pinjambuku/public**, atau jalankan `php artisan serve` lalu buka http://127.0.0.1:8000.

Pengaturan koneksi database ada di file `.env` (bawaan Laragon: user `root`, tanpa password):

```
DB_DATABASE=pinjambuku
DB_USERNAME=root
DB_PASSWORD=
```

## Akun Demo

| Peran | Email | Kata sandi | Keterangan data contoh |
|---|---|---|---|
| Admin | admin@pinjambuku.test | admin123 | |
| Admin | siti@pinjambuku.test | admin123 | |
| Anggota | budi@pinjambuku.test | anggota123 | 2 pinjaman, 1 jatuh tempo besok |
| Anggota | ani@pinjambuku.test | anggota123 | sudah 3 pinjaman (batas maksimal) |
| Anggota | citra@pinjambuku.test | anggota123 | pinjaman terlambat 2 hari |
| Anggota | dodi@pinjambuku.test | anggota123 | denda Rp5.000 belum lunas |
| Anggota | eka@pinjambuku.test | anggota123 | tidak ada pinjaman aktif, riwayat lengkap |
| Anggota | fajar@pinjambuku.test | anggota123 | pinjaman jatuh tempo hari ini |
| Anggota | gita@pinjambuku.test | anggota123 | pinjaman sudah diperpanjang 1 kali |
| Anggota | hendra@pinjambuku.test | anggota123 | pinjaman terlambat 6 hari |

Tanggal pada data contoh dihitung dari tanggal saat seeder dijalankan, jadi kondisi di atas
selalu sesuai. Untuk mengulang data contoh dari awal: `php artisan migrate:fresh --seed`.

> **Penting sebelum dipakai sungguhan:** ganti kata sandi akun demo (menu Manajemen Member),
> atau kosongkan data contoh dengan `php artisan migrate:fresh` (tanpa `--seed`) lalu buat
> akun admin baru dengan `php artisan tinker`:
> `App\Models\User::create(['name'=>'Admin','email'=>'admin@contoh.id','password'=>'rahasia123','role'=>'admin']);`
>
> Nomor ISBN pada data contoh adalah nomor fiktif, bukan ISBN asli buku tersebut.

## Struktur Basis Data

Lima tabel sesuai dokumen desain: `users`, `kategori`, `bukus`, `eksemplar`, `peminjaman`.
Semua foreign key memakai `ON DELETE RESTRICT`. Stok buku tidak disimpan sebagai kolom, tetapi dihitung
dari jumlah eksemplar berstatus `tersedia`. Status terlambat juga dihitung (bukan kolom). Perubahan
status eksemplar dan penyimpanan transaksi dilakukan dalam satu *database transaction*.

## Letak Kode Penting

| Bagian | File |
|---|---|
| Aturan peminjaman (nilai) | `config/perpustakaan.php` |
| Logika pinjam, kembali, denda, perpanjang | `app/Services/AturanPeminjaman.php` |
| Model | `app/Models/` (User, Kategori, Buku, Eksemplar, Peminjaman) |
| Controller | `app/Http/Controllers/` |
| Tampilan (Blade + Bootstrap 5) | `resources/views/` |
| Tema warna, font, gaya tombol/tabel | `public/css/app.css` (ganti warna utama di variabel `--tema`) |
| Interaksi (modal form, kalender, dropdown filter) | `public/js/app.js` |
| Migrasi & data contoh | `database/migrations/`, `database/seeders/DatabaseSeeder.php` |
| Hak akses berdasarkan role | `app/Http/Middleware/CekRole.php`, `routes/web.php` |
| Barcode label eksemplar (Code 39) | `app/Support/Barcode39.php` |
| Pengujian otomatis | `tests/Feature/` (jalankan `php artisan test`) |

Sampul buku yang diunggah disimpan di `public/uploads/sampul/` (tidak perlu `storage:link`).

## Mengatasi Masalah

- **"could not find driver" / koneksi database gagal**: pastikan MySQL di Laragon sudah Start dan
  database `pinjambuku` sudah dibuat. Cek isi `.env`.
- **"Your Composer dependencies require a PHP version >= 8.2"**: ganti versi PHP Laragon ke 8.2/8.3 (lihat Kebutuhan).
- **"No application encryption key has been specified"**: jalankan `php artisan key:generate`.
- **Halaman 404 di pinjambuku.test**: klik kanan Laragon → Reload, atau pakai `http://localhost/pinjambuku/public`.
- **Perubahan di `.env` atau config tidak terbaca**: jalankan `php artisan optimize:clear`.
