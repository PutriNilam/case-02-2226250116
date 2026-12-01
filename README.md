# MyTix: Case 02 — Pemesanan Tiket Bioskop

> Asesmen Kompetensi Pengembang Web (Web Developer) | LSP UMDP | Batch 8
> Asesor: Ahmad Farisi, M.Kom.

## Identitas Asesi

| | |
|---|---|
| Nama | Putri Nilam |
| NPM | 2226250116 |
| Case | 02 — Pemesanan Tiket Bioskop |

## Deskripsi Aplikasi

MyTiket adalah aplikasi pemesanan tiket bioskop berbasis web yang dikembangkan menggunakan Laravel. Pelanggan dapat melihat film dan jadwal, memilih hingga 10 kursi dalam satu pesanan, mengirim permintaan pemesanan, mengunggah bukti pembayaran, serta melihat status pesanan dan e-ticket. Admin mengelola film, studio, kursi, jadwal, pendaftaran, pemesanan, pembayaran, dan pengumuman.

## Fitur Utama

**Pelanggan**
- [x] Mendaftar akun dan melihat status pendaftaran; akun menunggu persetujuan admin.
- [x] Login setelah pendaftaran disetujui.
- [x] Melihat film Sedang Tayang dan Coming Soon, detail film, poster, trailer, sinopsis, rating, harga, dan jadwal.
- [x] Memesan maksimal 10 kursi per pesanan serta mengisi nama dan email setiap penumpang.
- [x] Mengirim permintaan pemesanan untuk ditinjau admin dan melihat statusnya.
- [x] Mengunggah bukti pembayaran JPG/JPEG maksimal 5 MB setelah pemesanan disetujui.
- [x] Melihat status pembayaran dan e-ticket pada halaman status akun.
- [x] Melihat pengumuman.

**Admin**
- [x] Login ke dashboard admin.
- [x] Memverifikasi pendaftaran akun (menyetujui atau menolak).
- [x] Memverifikasi permintaan pemesanan tiket (menyetujui atau menolak).
- [x] Memverifikasi pembayaran berdasarkan bukti transfer (menyetujui atau menolak).
- [x] Mengelola film, termasuk poster, trailer YouTube, sinopsis, rating, harga, tanggal, dan status tayang.
- [x] Mengelola studio, layout kursi, dan jadwal tayang.
- [x] Mengelola pengumuman (menambah, mengubah, dan menghapus).

## Spesifikasi Teknis

| Komponen | Versi / Keterangan |
|---|---|
| PHP | 8.3 atau lebih baru (project mensyaratkan `^8.3`) |
| Laravel | 13.x (`laravel/framework ^13.17`) |
| Database | MySQL; database aplikasi `case_02_2226250116` (dapat dijalankan melalui Laragon dan dikelola dengan phpMyAdmin) |
| Antarmuka | Blade, CSS kustom, dan JavaScript; aset utama berada di `laravel-app/public/css` dan `laravel-app/public/js` |
| Library tambahan | Laravel Tinker; PHPUnit dan Faker untuk pengujian; Vite 8 dan Tailwind CSS 4 tersedia untuk pipeline aset |

## Struktur Database

Database `case_02_2226250116` terdiri dari tabel aplikasi `users`, `movies`, `studios`, `studio_seats`, `movie_schedules`, `ticket_bookings`, `ticket_booking_items`, `ticket_seat_holds`, dan `announcements`, serta tabel infrastruktur Laravel `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `migrations`, dan `password_reset_tokens`. ERD lengkap untuk alur pelanggan dan admin tersedia di [laravel-app/docs/ERD.md](laravel-app/docs/ERD.md).

<img width="134" height="402" alt="Struktur tabel database MyTiket di phpMyAdmin" src="https://github.com/user-attachments/assets/dd59c2dd-a1ab-482a-acbc-5c9abccb1a6d" />

## Instalasi

Project Laravel berada di folder `laravel-app`, sedangkan README asesmen berada di root repository.

1. Instal dan buka Laragon (atau siapkan PHP 8.3+, Composer, dan MySQL), lalu jalankan layanan MySQL.
2. Buat database MySQL kosong bernama `case_02_2226250116` melalui phpMyAdmin.
3. Buka PowerShell atau terminal Laragon pada root repository dan siapkan dependensi:

   ```powershell
   Set-Location .\laravel-app
   composer install
   if (-not (Test-Path .env)) { Copy-Item .env.example .env }
   ```

4. Atur koneksi database pada `laravel-app/.env` agar sama dengan database di phpMyAdmin:

   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=case_02_2226250116
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Sesuaikan `DB_USERNAME` dan `DB_PASSWORD` dengan konfigurasi MySQL lokal Anda.
5. Jalankan migrasi, isi akun demo, buat tautan storage untuk poster, dan mulai server:

   ```powershell
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   php artisan serve --host=127.0.0.1 --port=8000
   ```

6. Buka `http://127.0.0.1:8000`. Migrasi menyiapkan katalog film, studio awal dengan 20 kursi, dan pengumuman. Seeder menambahkan akun demo; admin perlu menambahkan jadwal tayang sebelum pelanggan dapat memesan.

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
| Claude.ai | Membantu mengembangkan keseluruhan aplikasi MyTiket. | [Percakapan 1](https://claude.ai/chat/4100a84b-29f1-48d4-a083-f30aa680c998)<br>[Percakapan 2](https://claude.ai/chat/1c054007-e4fa-4b30-9749-8aae3a9834be) |

## Screenshot

<img width="954" height="437" alt="Screenshot halaman utama MyTiket" src="https://github.com/user-attachments/assets/1c2242ff-9595-45e2-af3b-e609948b3aee" />
