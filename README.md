# SIRELAB — Reservasi Laboratorium Politeknik Caltex Riau

Aplikasi web untuk memesan laboratorium kampus. Mahasiswa dan dosen melihat laboratorium beserta fasilitas dan jadwal tetapnya, mengajukan reservasi, lalu memantau persetujuannya. Admin mengelola data laboratorium dan memproses reservasi.

Proyek akhir mata kuliah **Praktikum Pemrograman Framework** — Program Studi Sistem Informasi, Politeknik Caltex Riau.

| | |
|---|---|
| Nama | Muhammad Ilham |
| NIM | 2557301079 |
| Kelas | 2 SI.C |
| Dosen pengampu | Anggy Trisnadoli S.S.T., M.T. |
| PLP | Hidayatul Mukmin S.Tr.Kom. |

## Teknologi

- Laravel 13 dan PHP 8.4
- MySQL 8 (database `sirelab`)
- Blade (layout, component, dan partial) dengan CSS biasa di `public/css/style.css`, tanpa Node.js
- Laragon sebagai lingkungan pengembangan di Windows

## Fitur

### Tamu (tanpa login)
- Beranda dengan ringkasan sistem dan tiga laboratorium aktif terbaru
- Daftar laboratorium dengan pencarian nama, filter kapasitas minimal, dan pagination
- Detail laboratorium: fasilitas (jumlah dan kondisi) dan jadwal tetap
- Registrasi akun baru dan login

### Pengguna (mahasiswa/dosen)
- Mengajukan reservasi dengan validasi tanggal, jam, dan jumlah peserta
- Cek bentrok otomatis terhadap jadwal tetap laboratorium dan reservasi yang sudah disetujui
- Unggah lampiran lebih dari satu berkas (PDF, JPG, PNG, maksimal 2 MB per berkas)
- Riwayat reservasi sendiri dan pembatalan reservasi yang masih menunggu

### Admin
- Dashboard dan kelola reservasi (cari, filter status, setujui, tolak dengan catatan)
- CRUD laboratorium dengan unggah foto, termasuk penggantian dan penghapusan foto
- Mengatur fasilitas tiap laboratorium (jumlah dan kondisi) dan CRUD fasilitas
- CRUD jadwal tetap laboratorium
- Laporan reservasi per periode dengan riwayat laporan dan cetak

## Aturan bisnis penting

- Dua kegiatan tidak boleh tumpang tindih. Waktu dianggap bentrok bila `mulai A < selesai B` dan `selesai A > mulai B`, dicek terhadap reservasi berstatus disetujui dan jadwal tetap laboratorium (berdasarkan nama hari).
- Saat admin menyetujui, pengecekan bentrok diulang untuk menghindari dua reservasi disetujui pada waktu yang sama.
- Laboratorium yang sudah punya reservasi tidak dapat dihapus; ubah statusnya menjadi nonaktif.
- Role akun hasil registrasi selalu `pengguna`. Akun admin hanya dibuat lewat seeder.

## Cara pasang

Prasyarat: PHP 8.4, Composer, dan MySQL (mis. lewat Laragon).

```bash
# 1. Ambil kode dan pasang dependensi
git clone https://github.com/ilham25si-web/SIRELAB-RESERVASI-LAB.git
cd SIRELAB-RESERVASI-LAB
composer install

# 2. Siapkan konfigurasi
copy .env.example .env        # Windows (Linux/Mac: cp .env.example .env)
php artisan key:generate
```

Buat database kosong bernama `sirelab`, lalu sesuaikan `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sirelab
DB_USERNAME=root
DB_PASSWORD=

APP_LOCALE=id
APP_FALLBACK_LOCALE=en
APP_TIMEZONE=Asia/Jakarta
```

```bash
# 3. Buat tabel, isi data awal, dan hubungkan folder unggahan
php artisan migrate --seed
php artisan storage:link

# 4. Jalankan
php artisan serve
```

Buka `http://127.0.0.1:8000`.

## Akun contoh

Dibuat oleh seeder (`php artisan migrate --seed`).

| Peran | Email | Kata sandi |
|---|---|---|
| Admin | admin@pcr.ac.id | password |
| Pengguna | ilham25si@mahasiswa.pcr.ac.id | password |

## Rute utama

| Area | Alamat | Keterangan |
|---|---|---|
| Publik | `/` | Beranda |
| Publik | `/laboratorium`, `/laboratorium/{id}` | Daftar dan detail laboratorium |
| Publik | `/login`, `/register` | Masuk dan registrasi |
| Pengguna | `/laboratorium/{id}/reservasi` | Form dan simpan reservasi |
| Pengguna | `/reservasi`, `/reservasi/{id}/batal` | Riwayat dan pembatalan |
| Admin | `/admin` | Dashboard |
| Admin | `/admin/reservasi` | Kelola reservasi (setujui dan tolak) |
| Admin | `/admin/laboratorium` | CRUD laboratorium, fasilitas lab, dan jadwal |
| Admin | `/admin/fasilitas` | CRUD fasilitas |
| Admin | `/admin/laporan` | Laporan reservasi |

Area pengguna dilindungi middleware `auth` dan `role:pengguna`; area admin dilindungi `auth` dan `role:admin`.

## Basis data

![ERD SIRELAB](docs/erd.png)

Delapan tabel utama:

| Tabel | Fungsi |
|---|---|
| `users` | Akun dengan role `admin` atau `pengguna` |
| `laboratorium` | Data laboratorium, foto, dan status aktif/nonaktif |
| `fasilitas` | Master fasilitas |
| `lab_fasilitas` | Penghubung laboratorium dan fasilitas, menyimpan jumlah dan kondisi |
| `jadwal_lab` | Jadwal tetap mingguan per laboratorium |
| `reservasi` | Pengajuan reservasi beserta status dan catatan admin |
| `reservasi_lampiran` | Berkas lampiran milik reservasi (satu reservasi, banyak berkas) |
| `laporan` | Riwayat laporan yang pernah dibuat admin (periode dan waktu cetak) |

Kunci utama memakai nama kolom tersendiri (`id_user`, `id_lab`, `id_reservasi`, dan seterusnya), sehingga setiap model Eloquent menetapkan `$primaryKey` dan, bila tabel tidak punya `created_at/updated_at`, `$timestamps = false`.

Relasi utama:
- `users` 1 — N `reservasi` (pengaju) dan 1 — N `reservasi` melalui `diverifikasi_oleh` (admin pemroses)
- `users` 1 — N `laporan`
- `laboratorium` 1 — N `reservasi`, 1 — N `jadwal_lab`
- `laboratorium` N — N `fasilitas` melalui `lab_fasilitas` (kolom pivot `jumlah` dan `kondisi`)
- `reservasi` 1 — N `reservasi_lampiran`

## Struktur kode

```
app/Http/Controllers/   Controller publik, pengguna, dan Admin* untuk area admin
app/Http/Middleware/    RoleMiddleware (alias "role")
app/Models/             Model Eloquent beserta relasinya
database/migrations/    Skema tabel
database/seeders/       Akun contoh, laboratorium, fasilitas, dan jadwal awal
lang/id/validation.php  Pesan validasi berbahasa Indonesia
resources/views/
    layouts/            Kerangka halaman
    partials/           Navbar
    components/         alert, lab-card, input
    auth/ laboratorium/ reservasi/ pengguna/ admin/
routes/web.php          Seluruh rute
```

## Konsep yang diterapkan

Route, Controller, dan Blade (layout, component, partial) · Migration dan Seeder · Relasi Eloquent (belongsTo, hasMany, belongsToMany dengan pivot) · Autentikasi dan Middleware berbasis role · Unggah satu berkas (foto laboratorium) dan banyak berkas (lampiran reservasi) · Flash message · Pencarian, filter, dan pagination · Validasi server dengan pesan bahasa Indonesia · Area tamu dan area admin yang terpisah.
