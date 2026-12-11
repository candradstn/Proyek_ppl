# Hotel California — Sistem Informasi Manajemen & Reservasi Hotel

Aplikasi web manajemen operasional perhotelan terintegrasi berbasis **Laravel** dan **PostgreSQL** yang mencakup katalog kamar publik, pemesanan kamar daring (*online booking*) maupun langsung (*walk-in*), transaksi *front-office* (*check-in*, pencatatan *folio* & denda, *check-out*), hingga alur pembersihan kamar oleh tim *housekeeping*.

---

## Tim Pengembang & Pembagian Peran

Proyek ini disusun untuk memenuhi Tugas Project UAS Mata Kuliah **Pengembangan Perangkat Lunak Web (Framework) (Praktikum)** — Program Studi D4 Teknik Informatika, Universitas Airlangga:

| Nama | NIM | Peran | Master / Transaksi | Bagian yang Dikerjakan |
| :--- | :--- | :--- | :--- | :--- |
| **Candra Destiawan** | `434251056` | Anggota 1 | **M1:** Tipe Kamar & Data Tamu<br>**T1:** Reservasi (Online & Walk-In)<br>**T2:** Check-In & Pelunasan | Pengelolaan repository & branch GitHub, autentikasi, RBAC (tabel `roles`, `user_roles`, middleware `CheckRole`), `RoleSeeder` & `UserSeeder`, serta lapisan penuh (migration, model, controller, Form Request, Blade) untuk M1, T1, dan T2 (`routes/candra.php`). |
| **Nafis Adi Masetyo** | `434251072` | Anggota 2 | **M2:** Unit Kamar & Metode Pembayaran<br>**T3:** Folio & Pencatatan Denda<br>**T4:** Check-Out & Penyelesaian Tagihan | Perancangan layout Blade utama (AdminLTE 4 & layout publik), halaman publik Guest (katalog & detail kamar), dashboard operasional, serta lapisan penuh untuk M2, T3, dan T4 (`routes/nafis.php`). |
| **Faldian Adiwirangga Yudhistyra** | `434251058` | Anggota 3 | **M3:** Jenis Denda & Channel Reservasi<br>**T5:** Housekeeping / Cleaning Kamar | Pengujian otomatis (Feature & End-to-End PHPUnit Tests), laporan rekapitulasi berbasis Query Builder (`LaporanController`), penyusunan `README.md` & ERD, konfigurasi deployment Docker, serta lapisan penuh untuk M3 dan T5 (`routes/rangga.php`). |

---

## Daftar Data Master & Transaksi

### 1. Data Master (M1 – M3)
Seluruh data master dilengkapi dengan operasi **CRUD penuh**, validasi sisi server, fitur pencarian, serta *seeding* data awal:
* **M1 — Tipe Kamar (`tipe_kamar`):** Mengelola kategori kamar beserta kapasitas tamu, tarif per malam, fasilitas (berelasi `1:N` dengan `kamar`).
* **M2 — Unit Kamar (`kamar`):** Mengelola nomor kamar, lantai, foto kamar, dan status operasional kamar (`Tersedia`, `Dipesan`, `Terisi`, `Kotor`, `Sedang Dibersihkan`) yang berelasi `belongsTo` ke `tipe_kamar`.
* **M3 — Jenis Denda (`jenis_denda`):** Mengelola katalog tarif denda pelanggaran/kerusakan.
* **M4 — Data Tamu (`tamu`):** Profil data tamu terdaftar maupun *walk-in* (berelasi dengan `users`).
* **M5 — Metode Pembayaran (`metode_pembayaran`):** Daftar kanal pembayaran hotel.
* **M6 — Channel Reservasi (`channel_reservasi`):** Pengaturan skema pembayaran awal tiap kanal reservasi (`Online Website` dengan DP 30% dan `Di Tempat` dengan pelunasan 100%).

### 2. Transaksi Utama (T1 – T5) & Laporan
* **T1 — Reservasi Online & Walk-In (`reservasi` & `detail_reservasi`):** Transaksi berbentuk *header* dan *detail* yang disimpan secara atomik menggunakan `DB::transaction()`. Mendukung validasi anti-bentrok tanggal, penguncian kamar sementara selama 15 menit pada pemesanan online hingga bukti DP 30% diunggah, serta mengubah status kamar menjadi `Dipesan`.
* **T2 — Check-In & Pelunasan Kamar (`check_in`):** Transaksi lintas dua *role* (reservasi dibuat oleh `Tamu`, lalu direalisasikan oleh `Resepsionis`). Mencatat waktu *check-in* aktual, pelunasan sisa tagihan 70%, penahanan dokumen jaminan (KTP/SIM/Paspor), mengubah status kamar menjadi `Terisi`, dan otomatis membuka *header* `folio` aktif.
* **T3 — Folio & Pencatatan Denda (`folio` & `detail_folio`):** Transaksi *header-detail* untuk mencatat temuan pelanggaran atau kerusakan selama tamu menginap, sekaligus menghitung ulang `total_biaya_denda` dan `sisa_tagihan` pada *folio* secara otomatis.
* **T4 — Check-Out & Penyelesaian Tagihan (`check_out`):** Menyelesaikan pelunasan tagihan akhir, mengubah status jaminan menjadi `Dikembalikan`, menutup *folio* menjadi `Lunas`, mengubah status kamar menjadi `Kotor`, serta otomatis menerbitkan tiket pembersihan pada tabel `cleaning_kamar`.
* **T5 — Housekeeping / Cleaning Kamar (`cleaning_kamar`):** Menangani antrean pembersihan kamar pasca-*check-out* oleh petugas `Housekeeper` dari status `Menunggu` $\rightarrow$ `Sedang Dikerjakan` (`Sedang Dibersihkan`) hingga `Selesai`, yang otomatis mengembalikan status unit kamar menjadi `Tersedia`.
* **Laporan Rekapitulasi (`LaporanController`):** Menyajikan rekapitulasi pendapatan reservasi, denda, dan okupansi berdasarkan rentang tanggal menggunakan **Laravel Query Builder** (`join`, `groupBy`, dan fungsi agregat).

---

## Matriks Hak Akses (RBAC)

Pembatasan akses dikelola dari basis data melalui tabel `roles` dan `user_roles` serta diverifikasi di sisi server menggunakan middleware `auth` dan `role` (`CheckRole`).

**Keterangan Kode:** `C` = Create, `R` = Read, `U` = Update, `D` = Delete, `-` = Tidak ada akses.

| Fitur / Modul | Guest | Tamu | Resepsionis | Housekeeper | Admin |
| :--- | :---: | :---: | :---: | :---: | :---: |
| Katalog & Detail Kamar Publik | R | R | R | - | R |
| Dashboard Operasional Hotel | - | - | R | - | R |
| **M1** — Data Master Tipe Kamar | - | - | - | - | CRUD |
| **M2** — Data Master Unit Kamar | R | R | - | - | CRUD |
| **M3** — Data Master Jenis Denda | - | - | - | - | CRUD |
| **M4** — Data Master Tamu | - | - | CRUD | - | CRUD |
| **M5** — Data Master Metode Pembayaran | - | R | - | - | CRUD |
| **M6** — Data Master Channel Reservasi | - | - | - | - | CRUD |
| **T1** — Reservasi Online & Walk-In | - | CRU *(miliknya)* | CR | - | - |
| **T2** — Check-In & Pelunasan | - | R *(miliknya)* | CR | - | - |
| **T3** — Folio & Pencatatan Denda | - | - | CR | CR | - |
| **T4** — Check-Out & Penyelesaian Tagihan | - | - | CR | - | - |
| **T5** — Housekeeping / Cleaning Kamar | - | - | R | RU | - |
| Laporan Rekapitulasi Transaksi | - | - | R | - | - |

---

## Entity Relationship Diagram (PDM)

Basis data **PostgreSQL 16** terdiri atas **16 tabel inti domain** yang dirancang melalui Laravel Migration:

```mermaid
erDiagram
    users ||--o{ user_roles : "memiliki"
    roles ||--o{ user_roles : "diberikan ke"
    users ||--o{ tamu : "akun tamu"
    tipe_kamar ||--o{ kamar : "kategori"
    tamu ||--o{ reservasi : "membuat"
    channel_reservasi ||--o{ reservasi : "kanal"
    users ||--o{ reservasi : "memproses"
    metode_pembayaran ||--o{ reservasi : "bayar awal"
    reservasi ||--|{ detail_reservasi : "rincian"
    kamar ||--o{ detail_reservasi : "dipesan"
    reservasi ||--o| check_in : "realisasi"
    users ||--o{ check_in : "memproses"
    metode_pembayaran ||--o{ check_in : "pelunasan"
    check_in ||--o| folio : "tagihan"
    folio ||--o{ detail_folio : "rincian denda"
    jenis_denda ||--o{ detail_folio : "jenis denda"
    users ||--o{ detail_folio : "mencatat"
    check_in ||--o| check_out : "penyelesaian"
    folio ||--o{ check_out : "menutup"
    users ||--o{ check_out : "memproses"
    metode_pembayaran ||--o{ check_out : "bayar akhir"
    kamar ||--o{ cleaning_kamar : "dibersihkan"
    check_out ||--o{ cleaning_kamar : "memicu"
    users ||--o{ cleaning_kamar : "petugas HK"

    users {
        bigint id PK
        varchar name
        varchar email UK
        timestamp email_verified_at
        varchar password
    }

    roles {
        bigint id PK
        varchar nama_role
    }

    user_roles {
        bigint id PK
        bigint user_id FK
        bigint role_id FK
    }

    tamu {
        bigint id_tamu PK
        bigint user_id FK
        varchar nik_ktp UK
        varchar nama_lengkap
        varchar no_hp
        varchar email
        text alamat
    }

    tipe_kamar {
        bigint id_tipe PK
        varchar nama_tipe
        smallint kapasitas_tamu
        bigint harga_per_malam
        text fasilitas
    }

    kamar {
        bigint id_kamar PK
        bigint id_tipe FK
        varchar nomor_kamar UK
        smallint lantai
        varchar status_kamar
        varchar foto
        varchar foto_2
        varchar foto_3
        varchar foto_4
        varchar foto_5
    }

    channel_reservasi {
        bigint id_channel PK
        varchar nama_channel
        varchar skema_bayar_awal
        smallint persen_bayar_awal
    }

    jenis_denda {
        bigint id_jenis_denda PK
        varchar nama_item
        varchar kategori
        bigint nominal_denda
    }

    metode_pembayaran {
        bigint id_metode PK
        varchar nama_metode
        varchar nomor_rekening
    }

    reservasi {
        bigint id_reservasi PK
        varchar kode_booking UK
        bigint id_tamu FK
        bigint id_channel FK
        bigint id_pegawai FK
        bigint id_metode_bayar_awal FK
        timestamp tgl_pesan
        date tgl_checkin_rencana
        date tgl_checkout_rencana
        bigint total_harga_kamar
        bigint nominal_bayar_awal
        bigint sisa_tagihan_kamar
        varchar bukti_bayar
        varchar status_bayar_kamar
        varchar status_reservasi
        timestamp expired_at
    }

    detail_reservasi {
        bigint id_detail PK
        bigint id_reservasi FK
        bigint id_kamar FK
        bigint harga_saat_pesan
        bigint subtotal
    }

    check_in {
        bigint id_checkin PK
        bigint id_reservasi FK,UK
        bigint id_pegawai FK
        bigint id_metode_pelunasan FK
        timestamp waktu_checkin_aktual
        bigint nominal_pelunasan_kamar
        varchar jenis_dokumen_jaminan
        varchar nomor_dokumen_jaminan
        varchar status_jaminan
    }

    folio {
        bigint id_folio PK
        bigint id_checkin FK,UK
        bigint total_biaya_kamar
        bigint total_biaya_denda
        bigint total_sudah_dibayar
        bigint sisa_tagihan
        varchar status_folio
    }

    detail_folio {
        bigint id_detail_folio PK
        bigint id_folio FK
        bigint id_jenis_denda FK
        bigint id_pegawai FK
        timestamp waktu_kejadian
        int jumlah
        bigint nominal_satuan
        bigint subtotal
        text catatan_kejadian
    }

    check_out {
        bigint id_checkout PK
        bigint id_checkin FK,UK
        bigint id_folio FK
        bigint id_pegawai FK
        bigint id_metode_bayar_akhir FK
        timestamp waktu_checkout_aktual
        bigint total_biaya_kamar
        bigint total_denda_folio
        bigint total_keseluruhan
        bigint nominal_bayar_akhir
        boolean jaminan_dikembalikan
        text catatan_checkout
    }

    cleaning_kamar {
        bigint id_cleaning PK
        bigint id_kamar FK
        bigint id_checkout FK
        bigint id_pegawai_hk FK
        timestamp waktu_mulai
        timestamp waktu_selesai
        varchar status_cleaning
        text catatan_kondisi_kamar
    }
```

---

## Teknologi yang Digunakan

| Lapisan | Teknologi |
| :--- | :--- |
| **Backend** | Laravel Framework (PHP 8.5) |
| **Frontend & UI** | Blade Template, AdminLTE 4, Bootstrap 5, Vite |
| **Database** | PostgreSQL 16 |
| **Containerization** | Docker & Docker Compose (`php:8.5-fpm`, `nginx:1.27-alpine`, `postgres:16`) |
| **Automated Testing** | PHPUnit / Laravel Feature & End-to-End Tests |

---

## Cara Instalasi & Menjalankan Aplikasi
**Clone repositori dan masuk ke direktori proyek:**
   ```bash
   git clone https://github.com/candradstn/Proyek_ppl.git
   cd Proyek_ppl
   ```

### Opsi 1: Menggunakan Docker (Direkomendasikan)

Pastikan **Docker Desktop** sudah terpasang dan berjalan.

1. **Siapkan file konfigurasi environment:**
   ```bash
   cp .env.example .env
   ```
   Sesuaikan pengaturan koneksi database di file `.env` agar terhubung ke layanan PostgreSQL di dalam container:
   ```env
   APP_URL=http://localhost:8080

   DB_CONNECTION=pgsql
   DB_HOST=db
   DB_PORT=5432
   DB_DATABASE=db_database
   DB_USERNAME=postgres
   DB_PASSWORD=Post123
   ```

2. **Bangun image dan jalankan seluruh container (`app`, `web`, `db`):**
   ```bash
   docker compose up -d --build
   ```

3. **Instal dependensi PHP, generate key, jalankan migrasi + seeder, dan buat symlink storage:**
   ```bash
   docker compose exec app composer install
   docker compose exec app php artisan key:generate
   docker compose exec app php artisan migrate --seed
   docker compose exec app sh -c "rm -rf public/storage && php artisan storage:link"
   ```

4. **Buka aplikasi di browser:** `http://localhost:8080`

---

### Opsi 2: Instalasi Lokal Manual (Tanpa Docker)

1. Pastikan **PHP 8.5+**, **Composer**, **Node.js**, dan **PostgreSQL 16** terpasang.
2. Buat database kosong di PostgreSQL (misalnya `db_reservasi_hotel`), salin `.env.example` menjadi `.env`, dan sesuaikan kredensial `DB_HOST=127.0.0.1`, `DB_PORT=5432`, `DB_DATABASE`, `DB_USERNAME`, serta `DB_PASSWORD`.
3. Jalankan perintah berikut secara berurutan:
   ```bash
   composer install
   npm install && npm run build
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   php artisan serve
   ```
4. **Buka aplikasi di browser:** `http://127.0.0.1:8000`

---

## Daftar Akun Seeder

Perintah `php artisan migrate --seed` otomatis mengisi data master (4 tipe kamar, 8 unit kamar, 2 channel reservasi, 5 jenis denda, 3 metode pembayaran) beserta akun pengguna berikut untuk keperluan pengujian dan demo:

| Role | Nama Pengguna | Email | Password | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| **Admin** | Admin Hotel | `admin@hotel.test` | `password` | Mengelola seluruh data master (M1–M3) & dashboard |
| **Resepsionis** | Budi Resepsionis | `resepsionis@hotel.test` | `password` | Operasional reservasi walk-in, check-in, folio/denda, check-out & laporan |
| **Housekeeper** | Siti Housekeeper | `housekeeper@hotel.test` | `password` | Mengelola antrean & penyelesaian kebersihan kamar |
| **Tamu** | Andi Pratama | `tamu@hotel.test` | `password` | Akun tamu terdaftar (NIK: `3578011205990001`) |
| **Tamu** | Rina Kusuma | `rina@hotel.test` | `password` | Akun tamu terdaftar (NIK: `3578022408000002`) |

---

## Pengujian Otomatis (Automated Testing)

Proyek ini dilengkapi 15 skenario pengujian otomatis (`RanggaFeatureTest`, `IntegrasiSistemInformasiHotelTest`, dan `TransaksiEndToEndTest`) yang menguji proteksi RBAC lintas role, pencegahan *double booking*, reservasi *walk-in*, hingga siklus transaksi penuh dari pemesanan online sampai pembersihan kamar selesai:

```bash
# Menjalankan test di dalam container Docker
docker compose exec app php artisan test

# Menjalankan test di lingkungan lokal
php artisan test
```
