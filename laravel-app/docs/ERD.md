# ERD MyTiket

Diagram berikut diselaraskan dengan skema MySQL `case_02_2226250116` yang digunakan aplikasi (MySQL 8.4.3, 17 tabel). Diagram pelanggan dan admin adalah tampilan berbeda dari database yang sama; tabel `users` dipakai bersama, dengan admin dibedakan oleh `role = 'admin'`.

## ERD Pelanggan

Diagram ini berfokus pada pendaftaran/login, melihat film dan pengumuman, pemesanan beberapa kursi, serta status pembayaran dan e-ticket.

```mermaid
erDiagram
    USERS ||--o{ TICKET_BOOKINGS : membuat
    MOVIES ||--o{ MOVIE_SCHEDULES : ditayangkan
    STUDIOS ||--o{ MOVIE_SCHEDULES : memiliki
    STUDIOS ||--o{ STUDIO_SEATS : menyediakan
    MOVIE_SCHEDULES ||--o{ TICKET_BOOKINGS : dipesan
    TICKET_BOOKINGS ||--|{ TICKET_BOOKING_ITEMS : berisi
    STUDIO_SEATS o|--o{ TICKET_BOOKING_ITEMS : dipilih
    TICKET_BOOKINGS ||--o{ TICKET_SEAT_HOLDS : menahan
    MOVIE_SCHEDULES o|--o{ TICKET_SEAT_HOLDS : untuk_jadwal
    STUDIO_SEATS o|--o{ TICKET_SEAT_HOLDS : kursi_ditahan
    TICKET_BOOKING_ITEMS o|--o| TICKET_SEAT_HOLDS : hold_item

    USERS {
        bigint id PK
        string name
        string email UK
        timestamp email_verified_at "nullable"
        string password
        string role "nullable; pelanggan atau admin"
        string registration_status "default pending; pending, approved, rejected"
        timestamp status_notified_at "nullable"
        string remember_token "nullable"
        timestamp created_at "nullable"
        timestamp updated_at "nullable"
    }

    MOVIES {
        bigint id PK
        string slug UK
        string title
        string genre
        unsigned_smallint duration_minutes
        string rating "nullable"
        string age_rating "default SU"
        string release_label "nullable"
        date release_date "nullable"
        unsigned_integer price
        string status "default showing; showing, coming_soon, hidden"
        text synopsis "nullable"
        string poster_path "nullable"
        string trailer_url "nullable"
        string color_primary "nullable"
        string color_secondary "nullable"
        timestamp created_at "nullable"
        timestamp updated_at "nullable"
    }

    STUDIOS {
        bigint id PK
        string name UK
        text description "nullable"
        boolean is_active "default true"
        timestamp created_at "nullable"
        timestamp updated_at "nullable"
    }

    STUDIO_SEATS {
        bigint id PK
        bigint studio_id FK
        string seat_number
        boolean is_active "default true"
        timestamp created_at "nullable"
        timestamp updated_at "nullable"
    }

    MOVIE_SCHEDULES {
        bigint id PK
        bigint movie_id FK
        bigint studio_id FK
        date show_date
        string starts_at
        string ends_at
        timestamp created_at "nullable"
        timestamp updated_at "nullable"
    }

    TICKET_BOOKINGS {
        bigint id PK
        bigint user_id FK
        bigint schedule_id FK "nullable untuk pesanan lama"
        string movie_slug
        string movie_title
        date show_date
        string starts_at
        string ends_at
        string seat_number "kursi pertama; kompatibilitas lama"
        unsigned_integer amount
        string status "default pending_review"
        string payment_proof_path "nullable"
        timestamp payment_submitted_at "nullable"
        timestamp payment_expires_at "nullable"
        timestamp booking_approved_at "nullable"
        timestamp schedule_changed_at "nullable"
        timestamp user_notified_at "nullable"
        text admin_note "nullable"
        timestamp created_at "nullable"
        timestamp updated_at "nullable"
    }

    TICKET_BOOKING_ITEMS {
        bigint id PK
        bigint ticket_booking_id FK
        bigint studio_seat_id FK "nullable jika kursi dihapus"
        string seat_number
        string passenger_name
        string passenger_email
        timestamp created_at "nullable"
        timestamp updated_at "nullable"
    }

    TICKET_SEAT_HOLDS {
        bigint id PK
        bigint ticket_booking_id FK
        bigint schedule_id FK "nullable untuk pesanan lama"
        bigint studio_seat_id FK "nullable untuk pesanan lama"
        bigint ticket_booking_item_id FK "nullable untuk pesanan lama"
        string movie_slug
        date show_date
        string seat_number
        timestamp expires_at "nullable setelah bukti pembayaran dikirim"
        timestamp created_at "nullable"
        timestamp updated_at "nullable"
    }

    ANNOUNCEMENTS {
        bigint id PK
        date announcement_date
        text message
        timestamp created_at "nullable"
        timestamp updated_at "nullable"
    }

    CACHE {
        string key PK
        mediumtext value
        bigint expiration
    }

    CACHE_LOCKS {
        string key PK
        string owner
        bigint expiration
    }

    FAILED_JOBS {
        bigint id PK
        string uuid UK
        string connection
        string queue
        longtext payload
        longtext exception
        timestamp failed_at
    }

    JOB_BATCHES {
        string id PK
        string name
        int total_jobs
        int pending_jobs
        int failed_jobs
        longtext failed_job_ids
        mediumtext options "nullable"
        int cancelled_at "nullable"
        int created_at
        int finished_at "nullable"
    }

    JOBS {
        bigint id PK
        string queue
        longtext payload
        unsigned_smallint attempts
        unsigned_int reserved_at "nullable"
        unsigned_int available_at
        unsigned_int created_at
    }

    MIGRATIONS {
        unsigned_int id PK
        string migration
        int batch
    }

    PASSWORD_RESET_TOKENS {
        string email PK
        string token
        timestamp created_at "nullable"
    }

    SESSIONS {
        string id PK
        bigint user_id "nullable; no FK"
        string ip_address "nullable"
        text user_agent "nullable"
        longtext payload
        int last_activity
    }
```

## ERD Admin

Diagram ini berfokus pada verifikasi akun, pengelolaan film/studio/jadwal/kursi, verifikasi pesanan dan pembayaran, serta pengelolaan pengumuman.

```mermaid
erDiagram
    USERS ||--o{ TICKET_BOOKINGS : pelanggan_memiliki
    MOVIES ||--o{ MOVIE_SCHEDULES : dijadwalkan
    STUDIOS ||--o{ MOVIE_SCHEDULES : digunakan
    STUDIOS ||--o{ STUDIO_SEATS : memiliki
    MOVIE_SCHEDULES ||--o{ TICKET_BOOKINGS : terkait
    TICKET_BOOKINGS ||--|{ TICKET_BOOKING_ITEMS : memuat
    STUDIO_SEATS o|--o{ TICKET_BOOKING_ITEMS : kursi_pesanan
    TICKET_BOOKINGS ||--o{ TICKET_SEAT_HOLDS : membuat
    MOVIE_SCHEDULES o|--o{ TICKET_SEAT_HOLDS : jadwal_hold
    STUDIO_SEATS o|--o{ TICKET_SEAT_HOLDS : kursi_hold
    TICKET_BOOKING_ITEMS o|--o| TICKET_SEAT_HOLDS : item_hold

    USERS {
        bigint id PK
        string name
        string email UK
        timestamp email_verified_at "nullable"
        string password
        string role "nullable; admin atau pelanggan"
        string registration_status "default pending; pending, approved, rejected"
        timestamp status_notified_at "nullable"
        string remember_token "nullable"
        timestamp created_at "nullable"
        timestamp updated_at "nullable"
    }

    MOVIES {
        bigint id PK
        string slug UK
        string title
        string genre
        unsigned_smallint duration_minutes
        string rating "nullable"
        string age_rating "default SU"
        string release_label "nullable"
        date release_date "nullable"
        unsigned_integer price
        string status "default showing; showing, coming_soon, hidden"
        text synopsis "nullable"
        string poster_path "nullable"
        string trailer_url "nullable"
        string color_primary "nullable"
        string color_secondary "nullable"
        timestamp created_at "nullable"
        timestamp updated_at "nullable"
    }

    STUDIOS {
        bigint id PK
        string name UK
        text description "nullable"
        boolean is_active "default true"
        timestamp created_at "nullable"
        timestamp updated_at "nullable"
    }

    STUDIO_SEATS {
        bigint id PK
        bigint studio_id FK
        string seat_number
        boolean is_active "default true"
        timestamp created_at "nullable"
        timestamp updated_at "nullable"
    }

    MOVIE_SCHEDULES {
        bigint id PK
        bigint movie_id FK
        bigint studio_id FK
        date show_date
        string starts_at
        string ends_at
        timestamp created_at "nullable"
        timestamp updated_at "nullable"
    }

    TICKET_BOOKINGS {
        bigint id PK
        bigint user_id FK "pelanggan pemilik pesanan"
        bigint schedule_id FK "nullable untuk pesanan lama"
        string movie_slug
        string movie_title
        date show_date
        string starts_at
        string ends_at
        string seat_number "kursi pertama; kompatibilitas lama"
        unsigned_integer amount
        string status "default pending_review; status pemesanan dan pembayaran"
        string payment_proof_path "nullable"
        timestamp payment_submitted_at "nullable"
        timestamp payment_expires_at "nullable"
        timestamp booking_approved_at "nullable"
        timestamp schedule_changed_at "nullable"
        timestamp user_notified_at "nullable"
        text admin_note "nullable"
        timestamp created_at "nullable"
        timestamp updated_at "nullable"
    }

    TICKET_BOOKING_ITEMS {
        bigint id PK
        bigint ticket_booking_id FK
        bigint studio_seat_id FK "nullable jika kursi dihapus"
        string seat_number
        string passenger_name
        string passenger_email
        timestamp created_at "nullable"
        timestamp updated_at "nullable"
    }

    TICKET_SEAT_HOLDS {
        bigint id PK
        bigint ticket_booking_id FK
        bigint schedule_id FK "nullable untuk pesanan lama"
        bigint studio_seat_id FK "nullable untuk pesanan lama"
        bigint ticket_booking_item_id FK "nullable untuk pesanan lama"
        string movie_slug
        date show_date
        string seat_number
        timestamp expires_at "nullable setelah bukti pembayaran dikirim"
        timestamp created_at "nullable"
        timestamp updated_at "nullable"
    }

    ANNOUNCEMENTS {
        bigint id PK
        date announcement_date
        text message
        timestamp created_at "nullable"
        timestamp updated_at "nullable"
    }

    CACHE {
        string key PK
        mediumtext value
        bigint expiration
    }

    CACHE_LOCKS {
        string key PK
        string owner
        bigint expiration
    }

    FAILED_JOBS {
        bigint id PK
        string uuid UK
        string connection
        string queue
        longtext payload
        longtext exception
        timestamp failed_at
    }

    JOB_BATCHES {
        string id PK
        string name
        int total_jobs
        int pending_jobs
        int failed_jobs
        longtext failed_job_ids
        mediumtext options "nullable"
        int cancelled_at "nullable"
        int created_at
        int finished_at "nullable"
    }

    JOBS {
        bigint id PK
        string queue
        longtext payload
        unsigned_smallint attempts
        unsigned_int reserved_at "nullable"
        unsigned_int available_at
        unsigned_int created_at
    }

    MIGRATIONS {
        unsigned_int id PK
        string migration
        int batch
    }

    PASSWORD_RESET_TOKENS {
        string email PK
        string token
        timestamp created_at "nullable"
    }

    SESSIONS {
        string id PK
        bigint user_id "nullable; no FK"
        string ip_address "nullable"
        text user_agent "nullable"
        longtext payload
        int last_activity
    }
```

## Keterangan

- Diagram pelanggan menampilkan hubungan pemilik pesanan melalui `ticket_bookings.user_id`. Satu pesanan grup dapat memiliki maksimal 10 item di `ticket_booking_items`.
- Diagram admin memetakan tabel yang dikelola atau diverifikasi admin. `users` tetap tabel bersama; admin dikenali dari nilai `role`, bukan tabel admin terpisah.
- Tidak ada kolom `admin_id` pada film, jadwal, pengumuman, atau pesanan. Karena itu, ERD tidak mencatat admin mana yang membuat perubahan atau menyetujui pesanan.
- Persetujuan pesanan membuat `ticket_seat_holds` untuk item kursi. Kursi yang tertahan, menunggu verifikasi pembayaran, atau telah dibayar tidak dapat dipesan ulang untuk jadwal yang sama.
- Perubahan tanggal, jam, atau studio pada jadwal memperbarui snapshot pesanan serta menandai `schedule_changed_at`; jadwal yang telah memiliki pesanan tidak dapat dihapus.
- Informasi bukti dan status pembayaran tetap berada di `ticket_bookings`; tidak ada tabel pembayaran terpisah. E-ticket dibuat dari item pesanan pada riwayat pembayaran.
- Kedua diagram mencakup seluruh 17 tabel yang ada di database `case_02_2226250116`, termasuk tabel infrastruktur Laravel. Tabel infrastruktur tidak memiliki relasi foreign key ke tabel domain pada skema ini.
- Kolom waktu `created_at` dan `updated_at` tercantum untuk tabel yang memilikinya. Kolom `created_at` pada `jobs` dan `job_batches` adalah integer Unix timestamp, bukan kolom timestamp SQL.
- Constraint unik gabungan di database: `studio_seats(studio_id, seat_number)`, `ticket_booking_items(ticket_booking_id, seat_number)`, `ticket_seat_holds(schedule_id, studio_seat_id)`, serta `ticket_seat_holds(ticket_booking_item_id)`.
