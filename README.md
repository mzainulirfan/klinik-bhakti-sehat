# KlinikKu

KlinikKu adalah aplikasi manajemen klinik sederhana berbasis CodeIgniter 4 untuk mengelola alur pasien dari pendaftaran, antrean, pemeriksaan dokter, apotek, pembayaran, sampai laporan operasional.

Status terakhir terverifikasi pada 1 Juni 2026:

- CodeIgniter `4.7.3`
- PHP CLI `8.3.30`
- Database SQLite di `writable/database.sqlite`
- Landing page publik di `/`
- Dashboard operasional di `/dashboard`
- Login dan 13 halaman/modul operasional dapat dibuka di lokal
- Semua migration utama sudah migrated
- PHPUnit: 5 test dan 7 assertion lulus, dengan warning coverage driver belum tersedia

## Modul Utama

- Landing page publik
- Login dan logout
- Reset kata sandi berbasis permintaan owner
- Owner dapat reset ke password default `username123` atau membuat password baru manual
- Notifikasi header untuk pending request, termasuk reset kata sandi
- Pengguna dapat membatalkan permintaan reset dari Profil jika sudah berhasil login lagi
- Dashboard operasional
- Pendaftaran kunjungan
- Data pasien dan detail riwayat
- Manajemen dokter
- Antrean pemeriksaan
- Pemeriksaan dokter dan resep
- Apotek
- Manajemen obat
- Pembayaran
- Laporan
- Manajemen user dan role
- Pengaturan klinik
- Profil akun

## Menjalankan Aplikasi

Pastikan dependency Composer sudah tersedia:

```bash
composer install
```

Jalankan server development:

```bash
php spark serve
```

Akses aplikasi:

```text
http://localhost:8080
```

## Database

Aplikasi memakai SQLite dengan konfigurasi default CodeIgniter di `app/Config/Database.php`.

Perintah migration:

```bash
php spark migrate:status
php spark migrate
```

Seeder utama:

```bash
php spark db:seed MainSeeder
```

Data aktual saat pemeriksaan terakhir:

- `users`: 8
- `patients`: 11
- `doctors`: 6
- `medicines`: 10
- `visits`: 17
- `queues`: 11
- `examinations`: 9
- `prescriptions`: 9
- `prescription_items`: 15
- `payments`: 9
- `roles`: 5
- `permissions`: 12
- `role_permissions`: 26
- `password_reset_requests`: sesuai permintaan reset yang masuk

## Akun Demo

Seeder menyediakan akun demo berikut:

| Username | Password | Role |
|---|---|---|
| `admin` | `admin123` | admin |
| `dokter` | `dokter123` | dokter |
| `apotek` | `apotek123` | apotek |
| `kasir` | `kasir123` | kasir |
| `owner` | `owner123` | owner |
| `stafumun` | `staf123` | apotek, kasir |

## Verifikasi Cepat

```bash
composer validate --no-check-publish
php spark routes
php spark migrate:status
vendor\bin\phpunit
```

Catatan: PHPUnit dapat mengembalikan warning `No code coverage driver available` jika Xdebug/PCOV belum tersedia. Warning ini tidak berarti test fungsional gagal.

## Dokumentasi Project

- `prd.md`: product requirement dan status produk
- `desain.md`: panduan UI/UX
- `requirement.md`: spesifikasi teknis dan route
- `task.md`: breakdown task dan status QA
- `rules.md`: aturan dan konvensi pengembangan

## Catatan Follow-up

- `POST /switch-role` masih perlu dipastikan hanya dapat dipakai oleh session yang sudah login.
- README dan dokumen project mencatat kondisi lokal terakhir; jalankan ulang verifikasi setelah perubahan besar.
