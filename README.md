# [MyTix]: Case [02] [Pemesanan Tiket Bioskop]

> Asesmen Kompetensi Pengembang Web (Web Developer) | LSP UMDP | Batch 8
> Asesor: Ahmad Farisi, M.Kom.

## Identitas Asesi

| | |
|---|---|
| Nama | [Putri Nilam] |
| NPM | [2226250116] |
| Case | [NN]: [02-Pemesanan Tiket Bioskop] |

## Deskripsi Aplikasi

[MyTiket merupakan aplikasi pemesanan tiket bioskop berbasis web yang dikembangkan menggunakan framework Laravel. Aplikasi ini memungkinkan pelanggan untuk melihat informasi film, memilih film yang ingin ditonton, melakukan pemesanan tiket, melakukan pembayaran serta melihat status transaksi dan pembayaran. Admin bertugas mengelola data aplikasi, melakukan verifikasi pendaftaran pelanggan, transaksi dan pembayaran, serta mengelola pengumuman.]

## Fitur Utama

**Pelanggan**
- [ ] Pendaftaran akun dan melihat status pendaftaran
- [ ] Login
- [ ] [Transaksi utama sesuai case]
- [ ] Melihat status transaksi
- [ ] Konfirmasi pembayaran
- [ ] Melihat pengumuman

**Admin**
- [ ] Login
- [ ] Verifikasi pendaftaran akun (terima/tolak)
- [ ] Verifikasi transaksi (terima/tolak)
- [ ] Verifikasi pembayaran (terima/tolak)
- [ ] Kelola pengumuman (tambah, ubah, hapus)

## Spesifikasi Teknis

| Komponen | Versi / Keterangan |
|---|---|
| PHP | 8.3.37|
| Laravel | Versi stabil terbaru yang kompatibel, dibuat melalui Composer |
| Database | MySQL dari Laragon |
| Framework CSS | Tailwind CSS (bawaan starter Laravel) |
| Library tambahan | Mengikuti dependensi bawaan starter Laravel |

## Struktur Database

[Daftar tabel dan relasinya, atau lampirkan gambar ERD.]

## Instalasi

Project Laravel dibuat di folder `laravel-app` agar README asesmen ini tetap berada di root repository.

1. Instal dan buka Laragon, lalu pilih PHP versi 8.2 atau lebih baru dan jalankan layanan yang diperlukan.
2. Buka terminal Laragon pada folder repository ini. Pastikan perintah `php` dan `composer` tersedia.
3. Jalankan bootstrap project dari PowerShell:

   ```powershell
   .\setup-laravel.ps1
   ```

   Alternatifnya, buat project secara manual:

   ```powershell
   composer create-project laravel/laravel laravel-app
   cd laravel-app
   php artisan key:generate
   ```

4. Buat database MySQL bernama `case_02_2226250116` melalui HeidiSQL atau phpMyAdmin Laragon.
5. Atur koneksi database pada `laravel-app/.env`:

   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=case_02_2226250116
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. Jalankan migrasi dan server development:

   ```powershell
   cd laravel-app
   php artisan migrate
   php artisan serve
   ```

7. Buka alamat yang ditampilkan Artisan (biasanya `http://127.0.0.1:8000`).

Gunakan terminal Laragon agar versi PHP yang dipilih Laragon digunakan oleh Composer dan Artisan.

## Akun Demo

| Role | Email | Password |
|---|---|---|
| Admin | [email] | [password] |
| Pelanggan | [email] | [password] |

## Dependensi

[Daftar package Composer/NPM utama beserta fungsinya.]

## Penggunaan AI

| Tools AI | Dipakai untuk | Link percakapan |
|---|---|---|
| [ChatGPT/Claude/Gemini/...] | [mis. membuat migration, debugging] | [link share] |

## Screenshot

[Tambahkan screenshot halaman utama aplikasi.]
