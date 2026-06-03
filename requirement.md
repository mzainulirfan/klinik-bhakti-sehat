# Spesifikasi Kebutuhan Teknis KlinikKu

## 1. Ringkasan Teknis

KlinikKu dibangun sebagai aplikasi web MVP menggunakan CodeIgniter 4, TailwindCSS Play CDN, SQLite, CI4 native views, dan Vanilla JS. Kondisi terverifikasi 1 Juni 2026 sudah database-backed: halaman operasional membaca dan menulis data melalui model CodeIgniter ke SQLite, sedangkan helper dummy data dipertahankan untuk kebutuhan seeding, helper format, atau fallback pengembangan.

## 2. Functional Requirements

### Dashboard

| ID | Requirement |
|---|---|
| FR-01 | Sistem menampilkan landing page publik di `/` dan dashboard operasional terproteksi di `/dashboard`. |
| FR-02 | Sistem menampilkan 4 stat cards: total pasien hari ini, total antrean aktif, pemeriksaan selesai, pendapatan hari ini. |
| FR-03 | Sistem menampilkan tabel pasien terbaru dengan kolom no antrean, nama pasien, dokter, layanan, status, jam daftar. |
| FR-04 | Sistem menampilkan ringkasan jumlah antrean berdasarkan status aktif. |
| FR-04A | Dashboard memakai tema monokrom ala shadcn dengan hero card, metric cards, ringkasan antrean, dan panel aksi cepat. |

### Pendaftaran

| ID | Requirement |
|---|---|
| FR-05 | Sistem menampilkan pilihan pasien baru dan pasien lama di `/pendaftaran`. |
| FR-06 | Sistem menyediakan form pasien baru di `/pendaftaran/create`. |
| FR-07 | Sistem menyediakan pencarian pasien lama berdasarkan nama, nomor rekam medis, atau nomor telepon. |
| FR-08 | Sistem membuat kunjungan baru dengan dokter, layanan, tanggal hari ini, dan nomor antrean otomatis. |
| FR-09 | Setelah kunjungan dibuat, status kunjungan untuk antrean adalah `waiting_exam`. |
| FR-09A | Halaman `/pendaftaran` menampilkan panel sticky Buat Kunjungan di desktop agar petugas dapat membuat antrean tanpa kehilangan konteks hasil pencarian. |
| FR-09B | Halaman `/pendaftaran/create` menampilkan stepper visual Identitas Pasien dan Kunjungan Pertama. |
| FR-09C | Halaman pendaftaran mengikuti tema monokrom global ala shadcn: permukaan putih, border abu-abu, teks hitam, dan tombol utama hitam. |

### Pasien

| ID | Requirement |
|---|---|
| FR-10 | Sistem menampilkan daftar pasien di `/pasien`. |
| FR-11 | Sistem menyediakan pencarian atau filter pasien sederhana. |
| FR-12 | Sistem menampilkan detail pasien dan riwayat kunjungan di `/pasien/detail/{id}`. |
| FR-12A | Halaman pasien memakai tema monokrom ala shadcn dengan hero card, metric cards, search toolbar, tabel pasien, dan detail dua kolom. |

### Antrean

| ID | Requirement |
|---|---|
| FR-13 | Sistem menampilkan pasien dengan status `waiting_exam`, `called`, dan `in_examination` di `/antrean`. |
| FR-14 | Dokter dapat menekan tombol Panggil untuk mengubah status menjadi `called`. |
| FR-15 | Dokter dapat menekan tombol Mulai Pemeriksaan untuk mengubah status menjadi `in_examination`. |
| FR-15A | Halaman antrean memakai tema monokrom ala shadcn dengan hero card, metric cards, filter toolbar, tabel antrean, panel pasien berikutnya, dan aksi cepat. |

### Pemeriksaan

| ID | Requirement |
|---|---|
| FR-16 | Sistem menampilkan daftar pasien siap diperiksa di `/pemeriksaan`. |
| FR-17 | Sistem menampilkan form pemeriksaan di `/pemeriksaan/detail/{id}`. |
| FR-18 | Dokter dapat mengisi keluhan, tekanan darah, suhu, berat badan, tinggi badan, diagnosis, tindakan, resep, dan catatan dokter. |
| FR-18A | Pada form resep, dropdown obat tidak boleh menampilkan pilihan obat yang sudah dipilih pada baris resep lain. |
| FR-18B | Dropdown dosis pada form resep harus menyesuaikan nama dan satuan obat yang dipilih. |
| FR-18C | Aturan pakai pada form resep harus memakai dropdown pilihan standar, bukan input teks bebas. |
| FR-19 | Jika resep diisi, status kunjungan berubah menjadi `waiting_pharmacy`. |
| FR-20 | Jika resep tidak diisi, status kunjungan berubah menjadi `waiting_payment`. |
| FR-20A | Halaman pemeriksaan memakai tema monokrom ala shadcn dengan hero card, metric cards, daftar pasien, form tiga section, panel konteks pasien, dan panel alur setelah simpan. |

### Apotek

| ID | Requirement |
|---|---|
| FR-21 | Sistem menampilkan daftar resep di `/apotek`. |
| FR-22 | Sistem menyediakan filter status resep: `pending`, `preparing`, `completed`. |
| FR-23 | Petugas dapat membuka detail resep di `/apotek/detail/{id}`. |
| FR-24 | Petugas dapat mengubah status resep menjadi `preparing`. |
| FR-25 | Petugas dapat menyelesaikan resep sehingga status resep menjadi `completed` dan status kunjungan menjadi `waiting_payment`. |
| FR-25A | Halaman apotek memakai tema monokrom ala shadcn dengan hero card, metric cards, filter status, tabel resep, detail resep, panel konteks pasien, dan panel proses resep. |

### Pembayaran

| ID | Requirement |
|---|---|
| FR-26 | Sistem menampilkan pasien dengan status `waiting_payment` di `/pembayaran`. |
| FR-27 | Sistem menampilkan detail tagihan di `/pembayaran/detail/{id}`. |
| FR-28 | Sistem menghitung total dari konsultasi, tindakan, obat, dikurangi diskon. |
| FR-29 | Kasir dapat memilih metode pembayaran `cash`, `qris`, atau `transfer`. |
| FR-30 | Setelah konfirmasi, status pembayaran menjadi `paid` dan status kunjungan menjadi `completed`. |
| FR-30A | Halaman pembayaran memakai tema monokrom ala shadcn dengan hero card, metric cards, daftar tagihan, detail dua kolom, rincian biaya, konteks kunjungan, dan panel metode pembayaran. |

### Laporan

| ID | Requirement |
|---|---|
| FR-31 | Owner dapat membuka laporan sederhana di `/laporan`. |
| FR-32 | Laporan menyediakan pilihan periode: Hari ini, 7 hari terakhir, 30 hari terakhir, dan Rentang tanggal. |
| FR-33 | Jika Rentang tanggal dipilih, sistem menampilkan field `dari` dan `sampai` untuk filter manual. |
| FR-34 | Sistem menampilkan ringkasan total pasien, total kunjungan, total pendapatan, dan rata-rata pendapatan per hari sesuai periode. |
| FR-35 | Sistem menampilkan tabel transaksi pembayaran sesuai periode. |

### Manajemen User & Role (Owner Only)

| ID | Requirement |
|---|---|
| FR-36 | Sistem menyediakan modul manajemen user di `/user` khusus untuk role `owner`. |
| FR-37 | Owner dapat menambah, mengedit, menonaktifkan, dan menghapus akun staf. |
| FR-38 | Sistem mendukung Multi-role dengan pemetaan ke tabel `roles` dinamis. |
| FR-39 | Penghapusan user secara otomatis menonaktifkan profil profesional terkait (seperti dokter) untuk menjaga integritas data klinis. |

### Pengaturan (Owner Only)

| ID | Requirement |
|---|---|
| FR-39A | Owner dapat membuka modul Pengaturan di `/pengaturan` dengan antarmuka berbasis Tab. |
| FR-39B | Owner dapat mengelola Identitas Klinik (Nama, Alamat, Telp, Email, Pesan Struk). |
| FR-39C | Owner dapat mengelola master spesialisasi dokter. |
| FR-39D | Owner dapat mengelola template jadwal praktik. |
| FR-39E | Owner dapat mengelola Izin Akses (Permissions) secara dinamis untuk setiap Peran (Role). |
| FR-39F | Sistem menyimpan status tab aktif di `localStorage` dan memperbarui URL `?tab=...` agar tab aktif dapat dibagikan serta mengikuti tombol back/forward browser. |
| FR-39G | Owner dapat memproses permintaan reset kata sandi dari tab `Reset Password` pada `/pengaturan?tab=reset-password`. |

### Cetak Struk, Resep, & Kwitansi

| ID | Requirement |
|---|---|
| FR-40 | Sistem menampilkan modal konfirmasi cetak otomatis setelah: (a) Pendaftaran Kunjungan, (b) Penyelesaian Resep, (c) Konfirmasi Pembayaran. |
| FR-41 | Modal cetak menyediakan preview dokumen yang menyerupai format kertas thermal 80mm secara proporsional. |
| FR-42 | Petugas dapat mencetak dokumen langsung dari modal tanpa harus membuka tab baru atau berpindah halaman. |
| FR-43 | Struk Antrean berisi: Nama Klinik, Waktu, Nomor Antrean (Besar), Nama Pasien, Layanan, dan Nama Dokter. |
| FR-43A | Salinan Resep berisi: Detail Pasien, Dokter, dan Daftar Obat (Nama, Dosis, Aturan Pakai, Jumlah). |
| FR-43B | Kwitansi Pembayaran berisi: Rincian biaya (Konsultasi, Tindakan, Obat), Diskon, dan Total yang dibayar. |
| FR-43C | Khusus Kasir: Sistem menyediakan Dual-Preview untuk mencetak Kwitansi dan Salinan Resep sekaligus dalam satu modal. |


### Autentikasi dan Filter Data

| ID | Requirement |
|---|---|
| FR-44 | Sistem menggunakan tabel `users` sebagai pusat autentikasi login tunggal. |
| FR-45 | Role `dokter` secara otomatis terhubung dengan profil di tabel `doctors` melalui `user_id`. |
| FR-46 | Akses rute dan menu difilter secara dinamis berdasarkan Permission-key yang tersimpan di session. |
| FR-47 | Role `owner` memiliki akses absolut tanpa pengecekan permission granular. |
| FR-48 | Data Dashboard, Antrean, dan Pemeriksaan difilter otomatis untuk role `dokter`. |
| FR-49 | Route internal untuk pergantian role demo, jika tetap dipertahankan, wajib hanya dapat dipakai oleh session yang sudah login. |
| FR-50 | Pengguna yang lupa sandi dapat mengirim permintaan reset dari `/reset-password` tanpa login. |
| FR-51 | Owner dapat melihat, memproses, atau menolak permintaan reset kata sandi dari `/pengaturan?tab=reset-password`. |
| FR-52 | Saat memproses reset, owner dapat memilih password default `username123` atau membuat password baru manual dengan ikon mata untuk melihat/menyembunyikan input. |
| FR-53 | Header menampilkan notifikasi berkala untuk hal yang perlu perhatian owner, seperti permintaan reset kata sandi pending. |
| FR-54 | Pengguna yang sudah berhasil login dapat melihat permintaan reset aktif di Profil dan membatalkannya sendiri. |
| FR-55 | Owner mendapatkan notifikasi jika permintaan reset kata sandi dibatalkan oleh pengguna. |

## 3. Non-Functional Requirements

| Area | Requirement |
|---|---|
| Performa | Halaman MVP harus dapat dimuat kurang dari 2 detik dengan data SQLite seed awal. |
| Usability | Semua label, tombol, pesan error, dan empty state memakai Bahasa Indonesia. |
| Konsistensi | Semua halaman memakai layout `app/Views/layouts/main.php`, sidebar berkelompok, dan ikon Boxicons. |
| Maintainability | Controller hanya mengambil data, mengatur flow, dan mengirim data ke view. |
| Query Efficiency | Halaman list tidak boleh memakai pola N+1 untuk relasi anak; gunakan bulk query seperti `whereIn` lalu grouping di PHP. |
| Pagination | Halaman list besar seperti Pasien, Dokter, Obat, dan Laporan wajib memakai pagination. |
| Aggregation | Summary Dashboard dan Laporan dihitung dengan query agregat database seperti `COUNT` dan `SUM`, bukan mengambil semua row lalu dihitung di PHP. |
| Keamanan | Escape output di view memakai `esc()` untuk data yang ditampilkan. |
| Responsif | Tampilan desktop dan tablet wajib rapi; mobile minimal tidak overflow horizontal. |
| Mobile Overflow | Body halaman tidak boleh memiliki horizontal scroll pada viewport mobile; tabel lebar harus scroll di wrapper `overflow-x-auto` masing-masing. |
| Dependency | Tidak menggunakan Vue, React, Alpine, Blade, Twig, atau payment gateway pada MVP. |

## 4. Frontend

- CSS memakai TailwindCSS Play CDN pada tahap awal.
- Ikon memakai Boxicons CSS CDN melalui `https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css`.
- Referensi visual mengikuti shadcn/ui, tetapi tidak menginstall library shadcn/ui.
- Semua view memakai CI4 native views.
- Setiap halaman memakai pola:

```php
<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<!-- konten halaman -->

<?= $this->endSection() ?>
```

- JavaScript hanya Vanilla JS di `public/assets/js/app.js` untuk kebutuhan ringan seperti toggle sidebar dan dropdown akun header.
- CSS tambahan jika sangat diperlukan diletakkan di `public/assets/css/custom.css`.
- Logo/brand KlinikKu berada di `app/Views/layouts/sidebar.php`, bukan di header.
- Sidebar desktop wajib penuh dari atas ke bawah (`h-screen`) dan header hanya berada di area konten kanan, bukan full width.
- Menu sidebar dikelompokkan menjadi: Ringkasan, Pasien, Pelayanan, Farmasi, Transaksi, dan Sistem.
- Setiap menu wajib memiliki ikon Boxicons dengan class `bx`.
- Sidebar dan header wajib memakai tema monokrom ala shadcn: active menu hitam, brand icon hitam, tombol akun putih dengan border abu-abu.
- Sidebar wajib memakai item rounded-xl, ikon Boxicons dalam kotak kecil, label menu bersih (tanpa role), dan indikator aktif.
- Header wajib memiliki breadcrumb kecil, judul halaman, tombol aksi cepat Kunjungan, tombol notifikasi, dan dropdown akun di sisi kanan dengan item Profil Akun dan Keluar (tanpa Pengaturan).
- Halaman Profil dan Pengaturan memakai antarmuka berbasis Tab untuk mengorganisir informasi yang kompleks.
- Halaman Pengaturan memiliki tab: Identitas Klinik, Spesialisasi Dokter, Template Jadwal, Peran & Izin, dan Reset Password. Perpindahan tab wajib memperbarui URL `?tab=...`.
- Halaman login memakai tema hitam-putih/grayscale, hanya menampilkan satu link Panduan Pengguna di bawah form, dan tetap mempertahankan fitur submit `/login`, CSRF, link lupa sandi, serta toggle password.
- Header tidak menampilkan teks `Login sebagai` atau dropdown pilihan role.
- URL aplikasi wajib clean URL tanpa `index.php`; set `public string $indexPage = ''` di `app/Config/App.php` dan gunakan rewrite rule `public/.htaccess`.

## 5. Backend Minimal

Controller wajib dibuat sesuai halaman:

| Controller | Tanggung Jawab |
|---|---|
| `app/Controllers/Dashboard.php` | Menyiapkan data dashboard. |
| `app/Controllers/Landing.php` | Menampilkan landing page publik di `/`. |
| `app/Controllers/Auth.php` | Menangani login, logout, dan permintaan reset kata sandi. |
| `app/Controllers/Pendaftaran.php` | Menampilkan pendaftaran, pencarian pasien, dan menyimpan pasien/kunjungan/antrean. |
| `app/Controllers/Pasien.php` | Menampilkan list dan detail pasien. |
| `app/Controllers/Antrean.php` | Menampilkan antrean dan aksi panggil/mulai. |
| `app/Controllers/Pemeriksaan.php` | Menampilkan form pemeriksaan, menyimpan hasil pemeriksaan, resep, item resep, pembayaran awal, dan status kunjungan. |
| `app/Controllers/Apotek.php` | Menampilkan resep dan aksi status resep. |
| `app/Controllers/Pembayaran.php` | Menampilkan tagihan dan mengonfirmasi pembayaran. |
| `app/Controllers/Laporan.php` | Menampilkan laporan sederhana. |
| `app/Controllers/Dokter.php` | Menampilkan master dokter. |
| `app/Controllers/Obat.php` | Menampilkan master obat. |
| `app/Controllers/User.php` | Mengelola akun staf dan role. |
| `app/Controllers/Profil.php` | Mengelola profil dan password pengguna login. |
| `app/Controllers/Pengaturan.php` | Mengelola identitas klinik, master spesialisasi dokter, template jadwal praktik, permission role, dan proses reset kata sandi oleh owner. |

## 5A. Optimasi Query dan Index

- SQLite memakai index tambahan di `app/Database/Migrations/2026-06-01-000002_AddPerformanceIndexes.php`.
- Kolom join dan filter utama wajib memiliki index: `patient_id`, `doctor_id`, `visit_id`, `status`, `tgl_kunjungan`, dan `created_at`.
- Halaman Apotek mengambil semua item resep dengan satu query `whereIn('prescription_id', ...)` untuk menghindari N+1 query.
- Halaman Pasien, Dokter, Obat, dan Laporan memakai `paginate(10, group)` agar jumlah row yang dirender tetap kecil.
- Dashboard menghitung total pasien hari ini, antrean aktif, pemeriksaan selesai, dan pendapatan lewat query agregat.
- Laporan menghitung total transaksi, lunas, belum lunas, metode pembayaran, total pendapatan, dan rata-rata lewat query agregat sesuai periode.

Model disiapkan untuk tahap database:

- `app/Models/UserModel.php`
- `app/Models/PatientModel.php`
- `app/Models/DoctorModel.php`
- `app/Models/VisitModel.php`
- `app/Models/QueueModel.php`
- `app/Models/ExaminationModel.php`
- `app/Models/PrescriptionModel.php`
- `app/Models/PrescriptionItemModel.php`
- `app/Models/MedicineModel.php`
- `app/Models/PaymentModel.php`
- `app/Models/PasswordResetRequestModel.php`
- `app/Models/RoleModel.php`
- `app/Models/PermissionModel.php`
- `app/Models/SettingModel.php`
- `app/Models/DoctorSpecialtyModel.php`
- `app/Models/PracticeScheduleModel.php`

## 6. Skema Database SQLite

Database berada di `writable/database.sqlite`.
Koneksi default CodeIgniter berada di `app/Config/Database.php` dengan driver `SQLite3`, `foreignKeys` aktif, dan path database `WRITEPATH . 'database.sqlite'`.
Migration dibuat per tabel agar mudah dilacak:

- `app/Database/Migrations/2026-05-31-000001_CreateUsersTable.php`
- `app/Database/Migrations/2026-05-31-000002_CreatePatientsTable.php`
- `app/Database/Migrations/2026-05-31-000003_CreateDoctorsTable.php`
- `app/Database/Migrations/2026-05-31-000004_CreateMedicinesTable.php`
- `app/Database/Migrations/2026-05-31-000005_CreateVisitsTable.php`
- `app/Database/Migrations/2026-05-31-000006_CreateQueuesTable.php`
- `app/Database/Migrations/2026-05-31-000007_CreateExaminationsTable.php`
- `app/Database/Migrations/2026-05-31-000008_CreatePrescriptionsTable.php`
- `app/Database/Migrations/2026-05-31-000009_CreatePrescriptionItemsTable.php`
- `app/Database/Migrations/2026-05-31-000010_CreatePaymentsTable.php`
- `app/Database/Migrations/2026-06-01-000001_AddUserIdToDoctors.php`
- `app/Database/Migrations/2026-06-01-000002_AddPerformanceIndexes.php`
- `app/Database/Migrations/2026-06-01-000003_CreateSettingTables.php`
- `app/Database/Migrations/2026-06-01-000004_CreatePasswordResetRequestsTable.php`
- `app/Database/Migrations/2026-05-31-150524_CreateSettingsTable.php`
- `app/Database/Migrations/2026-05-31-151641_CreateRolesPermissionsTables.php`

```sql
CREATE TABLE users (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  username TEXT UNIQUE NOT NULL,
  password TEXT NOT NULL,
  nama TEXT NOT NULL,
  role TEXT NOT NULL,
  status TEXT DEFAULT 'aktif',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE settings (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  key TEXT NOT NULL UNIQUE,
  value TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE roles (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name TEXT NOT NULL UNIQUE,
  label TEXT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE permissions (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  key TEXT NOT NULL UNIQUE,
  label TEXT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE role_permissions (
  role_id INTEGER NOT NULL,
  permission_id INTEGER NOT NULL,
  PRIMARY KEY (role_id, permission_id),
  FOREIGN KEY (role_id) REFERENCES roles (id) ON DELETE CASCADE,
  FOREIGN KEY (permission_id) REFERENCES permissions (id) ON DELETE CASCADE
);

CREATE TABLE patients (
...
  no_rm TEXT UNIQUE NOT NULL,
  nama TEXT NOT NULL,
  tgl_lahir DATE NOT NULL,
  jenis_kelamin TEXT NOT NULL,
  no_telp TEXT,
  alamat TEXT,
  gol_darah TEXT,
  alergi TEXT,
  status TEXT DEFAULT 'baru',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE doctors (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  user_id INTEGER,
  nama TEXT NOT NULL,
  spesialisasi TEXT NOT NULL,
  no_telp TEXT,
  jadwal TEXT,
  status TEXT DEFAULT 'aktif',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE doctor_specialties (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  nama TEXT NOT NULL UNIQUE,
  status TEXT DEFAULT 'aktif',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE practice_schedules (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  label TEXT NOT NULL UNIQUE,
  hari TEXT NOT NULL,
  jam_mulai TEXT NOT NULL,
  jam_selesai TEXT NOT NULL,
  status TEXT DEFAULT 'aktif',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE visits (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  patient_id INTEGER NOT NULL,
  doctor_id INTEGER NOT NULL,
  no_antrean TEXT NOT NULL,
  layanan TEXT NOT NULL,
  keluhan_awal TEXT,
  status TEXT DEFAULT 'registered',
  tgl_kunjungan DATE DEFAULT CURRENT_DATE,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (patient_id) REFERENCES patients(id),
  FOREIGN KEY (doctor_id) REFERENCES doctors(id)
);

CREATE TABLE queues (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  visit_id INTEGER NOT NULL,
  no_antrean TEXT NOT NULL,
  status TEXT DEFAULT 'waiting_exam',
  called_at DATETIME,
  started_at DATETIME,
  done_at DATETIME,
  FOREIGN KEY (visit_id) REFERENCES visits(id)
);

CREATE TABLE examinations (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  visit_id INTEGER NOT NULL,
  keluhan TEXT,
  tekanan_darah TEXT,
  suhu REAL,
  berat_badan REAL,
  tinggi_badan REAL,
  diagnosis TEXT,
  tindakan TEXT,
  catatan_dokter TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (visit_id) REFERENCES visits(id)
);

CREATE TABLE medicines (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  nama TEXT NOT NULL,
  satuan TEXT NOT NULL,
  harga INTEGER NOT NULL,
  stok INTEGER DEFAULT 0,
  stok_minimum INTEGER DEFAULT 10,
  keterangan TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE prescriptions (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  visit_id INTEGER NOT NULL,
  status TEXT DEFAULT 'pending',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (visit_id) REFERENCES visits(id)
);

CREATE TABLE prescription_items (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  prescription_id INTEGER NOT NULL,
  medicine_id INTEGER,
  nama_obat TEXT NOT NULL,
  dosis TEXT,
  aturan_pakai TEXT,
  jumlah INTEGER,
  harga_satuan INTEGER,
  FOREIGN KEY (prescription_id) REFERENCES prescriptions(id),
  FOREIGN KEY (medicine_id) REFERENCES medicines(id)
);

CREATE TABLE payments (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  visit_id INTEGER NOT NULL,
  biaya_konsultasi INTEGER DEFAULT 0,
  biaya_tindakan INTEGER DEFAULT 0,
  biaya_obat INTEGER DEFAULT 0,
  diskon INTEGER DEFAULT 0,
  total_amount INTEGER NOT NULL,
  metode_pembayaran TEXT,
  status TEXT DEFAULT 'unpaid',
  paid_at DATETIME,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (visit_id) REFERENCES visits(id)
);

CREATE TABLE password_reset_requests (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  user_id INTEGER,
  username TEXT NOT NULL,
  nama TEXT,
  kontak TEXT,
  alasan TEXT,
  status TEXT DEFAULT 'pending',
  requested_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  completed_at DATETIME,
  completed_by INTEGER,
  catatan TEXT,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
  FOREIGN KEY (completed_by) REFERENCES users(id) ON DELETE SET NULL
);
```

## 7. Validasi Form

| Form | Field | Validasi | Pesan Error |
|---|---|---|---|
| Pasien Baru | `nama` | Wajib, minimal 3 karakter | Nama lengkap wajib diisi minimal 3 karakter. |
| Pasien Baru | `tgl_lahir` | Wajib, format tanggal valid | Tanggal lahir wajib diisi. |
| Pasien Baru | `jenis_kelamin` | Wajib, nilai `L` atau `P` | Pilih jenis kelamin. |
| Pasien Baru | `no_telp` | Opsional, angka 10-15 digit | Nomor telepon harus 10-15 digit. |
| Pasien Baru | `alamat` | Wajib | Alamat wajib diisi. |
| Kunjungan | `doctor_id` | Wajib, dokter aktif | Pilih dokter pemeriksa. |
| Kunjungan | `layanan` | Wajib | Pilih jenis layanan. |
| Pemeriksaan | `keluhan` | Wajib | Keluhan pasien wajib diisi. |
| Pemeriksaan | `tekanan_darah` | Opsional, contoh `120/80` | Format tekanan darah tidak valid. |
| Pemeriksaan | `suhu` | Opsional, angka | Suhu harus berupa angka. |
| Pemeriksaan | `diagnosis` | Wajib | Diagnosis wajib diisi. |
| Resep | `nama_obat` | Wajib jika resep ditambahkan | Nama obat wajib diisi. |
| Resep | `dosis` | Opsional, dipilih dari opsi sesuai obat | Dosis disesuaikan dengan obat yang dipilih. |
| Resep | `aturan` | Opsional, dipilih dari opsi standar | Aturan pakai dipilih dari dropdown. |
| Resep | Duplikasi `nama_obat` | Tidak boleh duplikat dalam satu resep | Obat yang sama cukup dimasukkan satu kali. |
| Resep | `jumlah` | Wajib jika resep ditambahkan, angka > 0 | Jumlah obat harus lebih dari 0. |
| Pembayaran | `metode_pembayaran` | Wajib, `cash`, `qris`, atau `transfer` | Pilih metode pembayaran. |
| Obat | `nama` | Wajib | Nama obat wajib diisi. |
| Obat | `harga` | Wajib, angka >= 0 | Harga harus berupa angka. |
| Obat | `stok` | Wajib, angka >= 0 | Stok harus berupa angka. |

## 8. Route

Route aktif berikut didefinisikan di `app/Config/Routes.php`.

| Method | Path | Controller |
|---|---|---|
| GET | `/` | `Landing::index` |
| GET | `/dashboard` | `Dashboard::index` |
| GET | `/login` | `Auth::login` |
| POST | `/login` | `Auth::attemptLogin` |
| GET | `/reset-password` | `Auth::forgotPassword` |
| POST | `/reset-password` | `Auth::submitResetRequest` |
| GET | `/logout` | `Auth::logout` |
| POST | `/switch-role` | `Home::switchRole` |
| GET | `/notifications` | `Notifications::index` |
| GET | `/pendaftaran` | `Pendaftaran::index` |
| GET | `/pendaftaran/create` | `Pendaftaran::create` |
| POST | `/pendaftaran/store` | `Pendaftaran::store` |
| GET | `/pendaftaran/search` | `Pendaftaran::search` |
| GET | `/pendaftaran/cetak/(:num)` | `Pendaftaran::cetak/$1` |
| GET | `/pasien` | `Pasien::index` |
| GET | `/pasien/detail/(:num)` | `Pasien::detail/$1` |
| GET | `/antrean` | `Antrean::index` |
| POST | `/antrean/panggil/(:num)` | `Antrean::panggil/$1` |
| POST | `/antrean/mulai/(:num)` | `Antrean::mulaiPeriksa/$1` |
| GET | `/pemeriksaan` | `Pemeriksaan::index` |
| GET | `/pemeriksaan/detail/(:num)` | `Pemeriksaan::detail/$1` |
| POST | `/pemeriksaan/simpan/(:num)` | `Pemeriksaan::simpan/$1` |
| GET | `/apotek` | `Apotek::index` |
| GET | `/apotek/detail/(:num)` | `Apotek::detail/$1` |
| POST | `/apotek/siapkan/(:num)` | `Apotek::siapkan/$1` |
| POST | `/apotek/selesai/(:num)` | `Apotek::selesai/$1` |
| GET | `/apotek/cetak/(:num)` | `Apotek::cetak/$1` |
| GET | `/pembayaran` | `Pembayaran::index` |
| GET | `/pembayaran/detail/(:num)` | `Pembayaran::detail/$1` |
| POST | `/pembayaran/konfirmasi/(:num)` | `Pembayaran::konfirmasi/$1` |
| GET | `/pembayaran/cetak/(:num)` | `Pembayaran::cetak/$1` |
| GET | `/laporan` | `Laporan::index` |
| GET | `/dokter` | `Dokter::index` |
| POST | `/dokter/store` | `Dokter::store` |
| POST | `/dokter/update/(:num)` | `Dokter::update/$1` |
| POST | `/dokter/toggle/(:num)` | `Dokter::toggleStatus/$1` |
| GET | `/obat` | `Obat::index` |
| POST | `/obat/store` | `Obat::store` |
| POST | `/obat/update/(:num)` | `Obat::update/$1` |
| POST | `/obat/delete/(:num)` | `Obat::delete/$1` |
| GET | `/user` | `User::index` |
| POST | `/user/store` | `User::store` |
| POST | `/user/update/(:num)` | `User::update/$1` |
| POST | `/user/toggle/(:num)` | `User::toggleStatus/$1` |
| POST | `/user/delete/(:num)` | `User::delete/$1` |
| GET | `/pengaturan` | `Pengaturan::index` |
| POST | `/pengaturan/reset-password-request/(:num)` | `Pengaturan::completeResetRequest/$1` |
| POST | `/pengaturan/reset-password-request/reject/(:num)` | `Pengaturan::rejectResetRequest/$1` |
| POST | `/pengaturan/spesialisasi/store` | `Pengaturan::storeSpecialty` |
| POST | `/pengaturan/spesialisasi/update/(:num)` | `Pengaturan::updateSpecialty/$1` |
| POST | `/pengaturan/spesialisasi/toggle/(:num)` | `Pengaturan::toggleSpecialty/$1` |
| POST | `/pengaturan/jadwal/store` | `Pengaturan::storeSchedule` |
| POST | `/pengaturan/jadwal/update/(:num)` | `Pengaturan::updateSchedule/$1` |
| POST | `/pengaturan/jadwal/toggle/(:num)` | `Pengaturan::toggleSchedule/$1` |
| POST | `/pengaturan/identitas/update` | `Pengaturan::updateIdentity` |
| POST | `/pengaturan/role/update-permissions` | `Pengaturan::updatePermissions` |
| GET | `/profil` | `Profil::index` |
| POST | `/profil/update` | `Profil::update` |
| POST | `/profil/password` | `Profil::changePassword` |
| POST | `/profil/reset-password/cancel` | `Profil::cancelResetRequest` |

## 9. Matriks Akses Role

| Halaman | Admin | Dokter | Apotek | Kasir | Owner |
|---|---|---|---|---|---|
| Dashboard | Ya | Ya | Ya | Ya | Ya |
| Pendaftaran | Ya | Tidak utama | Tidak utama | Tidak utama | Ya |
| Pasien | Ya | Lihat jika perlu | Tidak utama | Tidak utama | Ya |
| Antrean | Tidak utama | Ya | Tidak | Tidak | Ya |
| Pemeriksaan | Tidak | Ya | Tidak | Tidak | Ya |
| Apotek | Tidak | Tidak | Ya | Tidak | Ya |
| Pembayaran | Tidak | Tidak | Tidak | Ya | Ya |
| Laporan | Tidak | Tidak | Tidak | Tidak | Ya |
| Dokter | Ya | Tidak utama | Tidak | Tidak | Ya |
| Obat | Tidak | Tidak | Ya | Tidak | Ya |
| User & Role | Tidak | Tidak | Tidak | Tidak | Ya |
| Pengaturan | Tidak | Tidak | Tidak | Tidak | Ya |
| Profil | Ya | Ya | Ya | Ya | Ya |

Catatan akses: route operasional dilindungi oleh `AuthFilter` dan `RoleFilter`. Owner memiliki akses absolut, sedangkan role lain hanya dapat membuka route sesuai permission/grupnya. Pada kondisi 1 Juni 2026, `POST /switch-role` masih tercatat sebagai route demo dan perlu dipastikan tidak dapat dipakai tanpa session login.

## 10. Seed Data Wajib

- Minimal 10 pasien dengan variasi jenis kelamin, golongan darah, alergi, dan status.
- Minimal 3 dokter aktif dengan spesialisasi berbeda.
- Minimal 4 spesialisasi dokter aktif.
- Minimal 3 template jadwal praktik aktif.
- Minimal 8 kunjungan yang mencakup status `registered`, `waiting_exam`, `called`, `in_examination`, `waiting_pharmacy`, `waiting_payment`, `completed`, dan `cancelled`.
- Minimal 10 obat dengan stok normal, hampir habis, dan habis.
- Minimal 3 resep dengan status `pending`, `preparing`, dan `completed`.
- Minimal 3 pembayaran dengan status `unpaid`, `paid`, dan `cancelled`.

Sumber seed awal berada di `app/Database/Seeds/MainSeeder.php` dan boleh mengambil referensi dari `app/Helpers/dummy_data_helper.php`. Controller operasional tidak boleh kembali menjadikan dummy helper sebagai sumber data utama.

Data aktual terverifikasi pada 1 Juni 2026:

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
- `password_reset_requests`: sesuai jumlah permintaan reset yang masuk

## 11. Status Verifikasi Teknis Terakhir

- PHP CLI `8.3.30`; requirement PHP `^8.2` terpenuhi.
- CodeIgniter `4.7.3`.
- `composer validate --no-check-publish` lulus.
- `php spark routes` berhasil membaca seluruh route.
- `php spark migrate:status` menunjukkan seluruh migration utama sudah migrated.
- `vendor\bin\phpunit` menjalankan 5 test dan 7 assertion lulus; warning tersisa hanya coverage driver belum tersedia.
- Smoke test HTTP dengan session `owner` berhasil untuk `/dashboard`, `/pendaftaran`, `/pasien`, `/dokter`, `/antrean`, `/pemeriksaan`, `/apotek`, `/obat`, `/pembayaran`, `/laporan`, `/user`, `/pengaturan`, `/pengaturan?tab=reset-password`, dan `/profil`.
- Log tanggal 1 Juni 2026 tidak menunjukkan error baru saat pengecekan.
