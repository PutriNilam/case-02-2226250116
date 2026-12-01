# [MyTix]: Case [02] [Pemesanan Tiket Bioskop]

> Asesmen Kompetensi Pengembang Web (Web Developer) | LSP UMDP | Batch 8
> Asesor: Ahmad Farisi, M.Kom.

## Identitas Asesi

| | |
|---|---|
| Nama | Putri Nilam |
| NPM | 2226250116 |
| Case | 02 — Pemesanan Tiket Bioskop |

## Deskripsi Aplikasi

[MyTiket merupakan aplikasi pemesanan tiket bioskop berbasis web yang dikembangkan menggunakan framework Laravel. Aplikasi ini memungkinkan pelanggan untuk melihat informasi film, memilih film yang ingin ditonton, melakukan pemesanan tiket, melakukan pembayaran serta melihat status transaksi dan pembayaran. Admin bertugas mengelola data aplikasi, melakukan verifikasi pendaftaran pelanggan, transaksi dan pembayaran, serta mengelola pengumuman.]

## Fitur Utama

**Pelanggan**
- [] Mendaftar akun dan melihat status pendaftaran; akun menunggu persetujuan admin.
- [] Login setelah pendaftaran disetujui.
- [] Melihat film Sedang Tayang dan Coming Soon, detail film, poster, trailer, sinopsis, rating, harga, dan jadwal.
- [] Memesan maksimal 10 kursi per pesanan serta mengisi nama dan email setiap penumpang.
- [] Mengirim permintaan pemesanan untuk ditinjau admin dan melihat statusnya.
- [] Mengunggah bukti pembayaran JPG/JPEG maksimal 5 MB setelah pemesanan disetujui.
- [] Melihat status pembayaran dan e-ticket pada halaman status akun.
- [] Melihat pengumuman.

**Admin**
- [] Login ke dashboard admin.
- [] Memverifikasi pendaftaran akun (menyetujui atau menolak).
- [] Memverifikasi permintaan pemesanan tiket (menyetujui atau menolak).
- [] Memverifikasi pembayaran berdasarkan bukti transfer (menyetujui atau menolak).
- [] Mengelola film, termasuk poster, trailer YouTube, sinopsis, rating, harga, tanggal, dan status tayang.
- [] Mengelola studio, layout kursi, dan jadwal tayang.
- [] Mengelola pengumuman (menambah, mengubah, dan menghapus).

## Spesifikasi Teknis

| Komponen | Versi / Keterangan |
|---|---|
| PHP | 8.3 atau lebih baru (project mensyaratkan `^8.3`) |
| Laravel | 13.x (`laravel/framework ^13.17`) |
| Database | MySQL; database aplikasi `case_02_2226250116` (dapat dijalankan melalui Laragon dan dikelola dengan phpMyAdmin) |
| Antarmuka | Blade, CSS kustom, dan JavaScript; aset utama berada di `laravel-app/public/css` dan `laravel-app/public/js` |
| Library tambahan | Laravel Tinker; PHPUnit dan Faker untuk pengujian; Vite 8 dan Tailwind CSS 4 tersedia untuk pipeline aset |

## Struktur Database
Database `case_02_2226250116` terdiri dari tabel aplikasi `users`, `movies`, `studios`, `studio_seats`, `movie_schedules`, `ticket_bookings`, `ticket_booking_items`, `ticket_seat_holds`, dan `announcements`, serta tabel infrastruktur Laravel `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `migrations`, dan `password_reset_tokens`.

<img width="134" height="402" alt="image" src="https://github.com/user-attachments/assets/dd59c2dd-a1ab-482a-acbc-5c9abccb1a6d" />
[<img width="595" height="319" alt="image" src="https://github.com/user-attachments/assets/3a2b4f89-b569-49f3-866f-1ee3ce339495" />
]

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
| Admin | `everdeen@gmail.com` | `1234qweasd` |
| User  | `Lucy` | `lucygray@gmail.com` |`1234qweasd` |

## Dependensi

### Package Composer Utama

| Package | Jenis | Fungsi |
|---|---|---|
| `laravel/framework` | Dependensi utama | Kerangka kerja aplikasi Laravel untuk routing, controller, Eloquent ORM, Blade, sesi, validasi, migrasi, dan fitur inti lainnya. |
| `laravel/tinker` | Dependensi utama | Shell interaktif untuk menjalankan kode PHP aplikasi melalui REPL dan Artisan. |
| `fakerphp/faker` | Dependensi pengembangan | Membuat data uji palsu untuk factory dan proses pengujian. |
| `laravel/pail` | Dependensi pengembangan | Menampilkan dan menelusuri log aplikasi Laravel langsung dari terminal. |
| `laravel/pao` | Dependensi pengembangan | Mengoptimalkan keluaran hasil pengujian PHP untuk penggunaan dengan agent atau alat pengembangan berbantuan AI. |
| `laravel/pint` | Dependensi pengembangan | Pemformat dan pemeriksa gaya kode PHP bawaan ekosistem Laravel. |
| `mockery/mockery` | Dependensi pengembangan | Membuat mock dan test double untuk mengisolasi komponen saat pengujian. |
| `nunomaduro/collision` | Dependensi pengembangan | Menampilkan stack trace dan pesan error pengujian Laravel/PHPUnit dengan format terminal yang lebih mudah dibaca. |
| `phpunit/phpunit` | Dependensi pengembangan | Menjalankan automated test unit dan feature Laravel. |

### Package NPM Utama

| Package | Jenis | Fungsi |
|---|---|---|
| `vite` | Dependensi pengembangan | Menjalankan development server dan membundel aset JavaScript/CSS untuk produksi. |
| `laravel-vite-plugin` | Dependensi pengembangan | Mengintegrasikan aset Vite dengan Blade dan Laravel, termasuk hot module replacement saat pengembangan. |
| `tailwindcss` | Dependensi pengembangan | Menyediakan framework utility-first CSS untuk styling antarmuka. |
| `@tailwindcss/vite` | Dependensi pengembangan | Plugin Tailwind CSS yang terintegrasi dengan pipeline Vite. |
| `concurrently` | Dependensi pengembangan | Menjalankan beberapa proses pengembangan, seperti server Laravel dan Vite, secara bersamaan. |
| `@laravel/multiplex` | Dependensi opsional | Mendukung fitur JavaScript tambahan pada ekosistem Laravel. |

Tes dijalankan dengan `php artisan test` dari folder `laravel-app`. PHPUnit menggunakan SQLite in-memory, bukan database MySQL aplikasi.

## Penggunaan AI

| Tools AI | Dipakai untuk | Link percakapan |
|---|---|---|
| [Claude.ai] | [membantu mengembangkan keseluruhan aplikasi ] | [https://claude.ai/chat/4100a84b-29f1-48d4-a083-f30aa680c998 https://claude.ai/chat/1c054007-e4fa-4b30-9749-8aae3a9834be] |

## Screenshot

[<img width="954" height="437" alt="image" src="https://github.com/user-attachments/assets/1c2242ff-9595-45e2-af3b-e609948b3aee" />
]<img width="959" height="440" alt="image" src="https://github.com/user-attachments/assets/7a315341-9b56-4507-9f0e-5894dd41211d" />
<img width="957" height="443" alt="image" src="https://github.com/user-attachments/assets/6e3d8f3d-c8db-4d51-a445-c36e152aa920" />
<img width="950" height="438" alt="image" src="https://github.com/user-attachments/assets/95ef2217-6a96-4192-af52-05b6d1596767" />
<img width="958" height="443" alt="image" src="https://github.com/user-attachments/assets/a56ab1f6-e103-42b8-ab63-031ab3781929" />


