# Sistem Informasi PPDB Online (Laravel + MySQL)

**Projek UAS - Pemrograman Web Lanjutan**

Aplikasi web **Penerimaan Peserta Didik Baru (PPDB) Online** berbasis **Laravel** dan **MySQL** untuk mendigitalisasi proses pendaftaran peserta didik baru secara daring - mulai dari portal informasi publik, formulir pendaftaran online beserta unggah berkas, pencetakan kartu bukti pendaftaran, pengecekan status seleksi secara mandiri, hingga panel administrasi panitia untuk verifikasi dan ekspor data.

Instansi default dikonfigurasi sebagai **SMK Negeri 1 Nusantara** dan seluruh profil sekolah maupun teks hero dapat diubah secara dinamis melalui menu **Pengaturan Sekolah** di panel admin.

## Demo Langsung (Live Production)

- **Portal Publik:** https://ppdb.simagangapp.my.id
- **Formulir Pendaftaran:** https://ppdb.simagangapp.my.id/daftar
- **Cek Status Seleksi:** https://ppdb.simagangapp.my.id/cek-status
- **Panel Admin:** https://ppdb.simagangapp.my.id/login (`admin@ppdb.test` / `password`)

---

## Teknologi yang Digunakan

- **Backend:** PHP >= 8.2, Laravel (MVC, Blade Server-Side Rendering, Session Auth)
- **Database:** MySQL / MariaDB (`utf8mb4_unicode_ci`)
- **Frontend / Styling:** Blade Templates, Tailwind CSS (CDN), Google Fonts (`Plus Jakarta Sans`)
- **Storage:** Laravel Local `public` disk (`storage/app/public/ppdb/{photos,kk,ijazah}`)
- **Testing & Code Style:** PHPUnit (`php artisan test`), Laravel Pint

---

## Alur Sistem (User Flow)

```mermaid
flowchart TD
    A["Calon Siswa Buka Portal (/)"] --> B["Isi Formulir & Upload Berkas (/daftar)"]
    B --> C["Simpan ke MySQL + Generate Nomor PPDB-YYYY-XXXX"]
    C --> D["Cetak Kartu Bukti Pendaftaran (/bukti-pendaftaran/{no})"]
    C --> E["Status Awal: Menunggu Verifikasi (pending)"]

    F["Panitia Login Admin (/login)"] --> G["Dashboard & Daftar Pendaftar (/admin/pendaftar)"]
    G --> H["Periksa Biodata & Berkas Terunggah"]
    H --> I{"Update Status & Catatan Admin"}
    I -->|Terverifikasi / Diterima / Ditolak| J["Simpan Status & verified_at"]
    G --> K["Export Rekap CSV (/admin/pendaftar/export-csv)"]

    J --> L["Calon Siswa Cek Status (/cek-status)"]
    E --> L
```

1. **Akses Portal & Informasi (`/`):** Calon siswa melihat kuota jurusan, jadwal gelombang aktif, dan pengumuman terbaru.
2. **Pendaftaran Online (`/daftar`):** Calon siswa memilih gelombang serta jurusan, mengisi biodata lengkap, dan mengunggah berkas opsional (Pas Foto, Kartu Keluarga, Ijazah/SKL).
3. **Bukti Pendaftaran (`/bukti-pendaftaran/{registrationNumber}`):** Sistem membuat nomor registrasi unik berformat `PPDB-YYYY-XXXX` dan menampilkan kartu bukti siap cetak (`pending`).
4. **Verifikasi Panitia (`/login` -> `/admin/pendaftar`):** Admin memeriksa berkas pendaftar, memperbarui status seleksi (`pending`, `verified`, `accepted`, `rejected`) beserta catatan panitia, serta dapat mengunduh rekap CSV.
5. **Cek Status Mandiri (`/cek-status`):** Calon siswa mencari hasil seleksi menggunakan Nomor Pendaftaran atau NISN tanpa menampilkan data sensitif seperti NIK, alamat, atau nomor HP orang tua.

---

## Fitur Utama

### 1. Portal Publik (Calon Siswa & Orang Tua)
- **Landing Page (`/`):** Hero dinamis, statistik pendaftar & kuota secara real-time, alur pendaftaran 4 langkah, daftar program keahlian & kuota aktif, jadwal gelombang pendaftaran aktif, serta pengumuman terbaru.
- **Formulir Pendaftaran Online (`/daftar`):** Pengisian pilihan gelombang & jurusan, biodata calon siswa (NISN unik, NIK, TTL, agama, alamat, kontak), data asal sekolah & nilai rata-rata, data orang tua/wali, serta unggah berkas opsional maksimal 2 MB:
  - Pas Foto (`image`)
  - Kartu Keluarga (`pdf`, `jpg`, `jpeg`, `png`)
  - Ijazah / SKL (`pdf`, `jpg`, `jpeg`, `png`)
  - Nomor pendaftaran otomatis berformat `PPDB-YYYY-XXXX`.
- **Kartu Bukti Pendaftaran (`/bukti-pendaftaran/{registrationNumber}`):** Tampilan ringkasan bukti pendaftaran siap cetak (`window.print()`) dengan mode cetak bersih (`.no-print`).
- **Cek Status Seleksi (`/cek-status`):** Pencarian status seleksi (`MENUNGGU VERIFIKASI`, `TERVERIFIKASI`, `DITERIMA`, `DITOLAK`) menggunakan Nomor Pendaftaran atau NISN beserta catatan panitia tanpa membocorkan data sensitif (NIK/alamat/kontak).

### 2. Panel Admin (`/login` & `/admin`)
- **Autentikasi Admin (`/login`, `/logout`):** Login berbasis sesi Laravel dengan proteksi middleware `auth` pada seluruh rute `/admin/*`.
- **Dashboard (`/admin`):** 5 kartu ringkasan status pendaftar (`Total`, `Menunggu`, `Terverifikasi`, `Diterima`, `Ditolak`), tabel 8 pendaftar terbaru, serta progress bar rekap pendaftar terhadap kuota per jurusan.
- **Manajemen Pendaftar (`/admin/pendaftar`):**
  - Pencarian (nama, nomor pendaftaran, NISN, asal sekolah), filter status & jurusan, serta paginasi 15 data per halaman.
  - Halaman detail pendaftar lengkap beserta tautan pratinjau berkas terunggah.
  - Verifikasi & pembaruan status seleksi (`pending`, `verified`, `accepted`, `rejected`) + catatan panitia (`admin_notes`) dan pencatatan waktu verifikasi (`verified_at`).
  - Hapus data pendaftar beserta pembersihan berkas terunggah terkait.
  - **Export CSV** (`/admin/pendaftar/export-csv`) untuk mengunduh rekap data pendaftar (`data-ppdb-YYYY-MM-DD.csv`).
- **Master Data & Pengaturan:**
  - **Jurusan & Kuota (`/admin/jurusan`):** Tambah, perbarui, dan hapus program keahlian.
  - **Gelombang Pendaftaran (`/admin/gelombang`):** Kelola periode dan status aktif gelombang.
  - **Pengumuman (`/admin/pengumuman`):** Kelola pengumuman publik/draft dengan slug unik otomatis.
  - **Pengaturan Sekolah (`/admin/pengaturan`):** Ubah nama sekolah, tahun ajaran, tagline, alamat, telepon, email, serta judul & subjudul hero landing page.

---

## Struktur Database (`ppdb`)

| Tabel | Fungsi Utama |
| :--- | :--- |
| `users` | Akun administrator panel PPDB |
| `majors` | Master program keahlian/jurusan, kode unik, dan kuota |
| `admission_waves` | Master gelombang pendaftaran beserta tanggal mulai–selesai |
| `registrations` | Data pendaftar, relasi jurusan & gelombang, path berkas, status seleksi, dan catatan admin |
| `announcements` | Informasi dan pengumuman PPDB |
| `settings` | Konfigurasi key-value profil sekolah & teks landing page |

---

## Daftar Route Utama

| Akses | Method | URI | Keterangan |
| :--- | :--- | :--- | :--- |
| Publik | `GET` | `/` | Halaman utama (Landing Page) |
| Publik | `GET` | `/daftar` | Formulir pendaftaran siswa baru |
| Publik | `POST` | `/daftar` | Simpan pendaftaran & upload berkas |
| Publik | `GET` | `/bukti-pendaftaran/{registrationNumber}` | Kartu bukti pendaftaran cetak |
| Publik | `GET` | `/cek-status` | Cek status seleksi (No. Pendaftaran / NISN) |
| Auth | `GET` / `POST` | `/login` | Form & proses login admin |
| Auth | `POST` | `/logout` | Logout admin |
| Admin (`auth`) | `GET` | `/admin` | Dashboard statistik & rekap jurusan |
| Admin (`auth`) | `GET` | `/admin/pendaftar` | Daftar, cari & filter pendaftar |
| Admin (`auth`) | `GET` | `/admin/pendaftar/export-csv` | Unduh rekap pendaftar format CSV |
| Admin (`auth`) | `GET` | `/admin/pendaftar/{registration}` | Detail pendaftar & berkas |
| Admin (`auth`) | `PATCH` | `/admin/pendaftar/{registration}/status` | Update status seleksi & catatan panitia |
| Admin (`auth`) | `DELETE` | `/admin/pendaftar/{registration}` | Hapus data pendaftar |
| Admin (`auth`) | Resource | `/admin/jurusan` | Kelola jurusan & kuota (`index, store, update, destroy`) |
| Admin (`auth`) | Resource | `/admin/gelombang` | Kelola gelombang (`index, store, update, destroy`) |
| Admin (`auth`) | Resource | `/admin/pengumuman` | Kelola pengumuman (`index, store, update, destroy`) |
| Admin (`auth`) | `GET` / `POST` | `/admin/pengaturan` | Kelola pengaturan profil sekolah |

---

## Panduan Instalasi & Menjalankan Lokal

### Prasyarat
- PHP >= 8.2 (ekstensi `pdo_mysql`, `mbstring`, `fileinfo`, `openssl`)
- Composer
- MySQL / MariaDB (misal melalui Laragon atau XAMPP)

### Langkah Setup

1. **Clone repository dan install dependensi PHP:**
   ```powershell
   git clone https://github.com/ajiarl/UAS-WEB-LANJUTAN.git
   cd UAS-WEB-LANJUTAN
   composer install
   ```

2. **Buat database MySQL bernama `ppdb`:**
   ```sql
   CREATE DATABASE ppdb CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

3. **Salin file environment & generate application key:**
   ```powershell
   copy .env.example .env
   php artisan key:generate
   ```
   Sesuaikan kredensial `DB_HOST`, `DB_PORT`, `DB_DATABASE=ppdb`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env` jika diperlukan.

4. **Buat symlink storage publik:**
   ```powershell
   php artisan storage:link
   ```

5. **Jalankan migrasi & seeder data awal:**
   ```powershell
   php artisan migrate --seed
   ```

6. **Jalankan server lokal:**
   ```powershell
   php artisan serve
   ```
   Akses aplikasi di browser:
   - **Portal Publik:** `http://127.0.0.1:8000`
   - **Panel Admin:** `http://127.0.0.1:8000/login`

---

## Akun Demo & Data Uji (Seeder)

- **Login Admin (`http://127.0.0.1:8000/login`):**
  - Email: `admin@ppdb.test`
  - Password: `password`
- **Contoh Cek Status (`http://127.0.0.1:8000/cek-status`):**
  - `PPDB-2026-0001` / NISN `0091234561` - Ahmad Fauzi (**Diterima**)
  - `PPDB-2026-0002` / NISN `0091234562` - Siti Nurhaliza (**Terverifikasi**)
  - `PPDB-2026-0003` / NISN `0091234563` - Raka Pratama (**Menunggu Verifikasi**)

---

## Pengujian Otomatis & Code Style

```powershell
# Jalankan seluruh Feature & Unit Test (terisolasi dengan SQLite in-memory)
php artisan test

# Periksa standar format kode PHP (PSR-12 / Laravel Pint)
php vendor/bin/pint --test
```
