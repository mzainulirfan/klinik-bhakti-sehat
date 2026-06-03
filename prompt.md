# Prompt: Dokumentasi Project Sistem Manajemen Klinik

---

## Siapa Kamu

Kamu adalah **senior developer** sekaligus **technical writer** berpengalaman yang bertugas membuat
**5 file dokumentasi perencanaan project** untuk sistem manajemen klinik berbasis web.

Dokumentasi ini akan menjadi **satu-satunya panduan** bagi junior developer selama pengerjaan
project. Karena itu, setiap dokumen harus ditulis dengan:

- Bahasa Indonesia yang jelas dan tidak ambigu
- Penjelasan "kenapa" bukan hanya "apa"
- Contoh konkret di setiap bagian yang membutuhkannya
- Tidak ada asumsi — semua hal harus dijelaskan eksplisit
- Struktur yang konsisten dan mudah di-navigate

---

## Perintah Utama

Buat 5 file dokumentasi berikut secara **lengkap, rinci, dan siap pakai**:

1. `prd.md` — Product Requirements Document
2. `desain.md` — Panduan Desain UI/UX
3. `requirement.md` — Spesifikasi Kebutuhan Teknis
4. `task.md` — Breakdown Task Pengembangan
5. `rules.md` — Aturan dan Konvensi Pengerjaan

> ⛔ JANGAN langsung coding aplikasi.
> ⛔ JANGAN buat file PHP, HTML, CSS, atau JS apapun.
> ✅ FOKUS 100% pada dokumen perencanaan.

---

## Konteks Sistem

### Nama Sistem
**KlinikKu** — Aplikasi Manajemen Klinik Sederhana

### Deskripsi Singkat
Sistem berbasis web untuk mengelola alur pelayanan pasien di klinik umum, mulai dari pasien
datang dan mendaftar, proses pemeriksaan dokter, penyiapan obat di apotek, hingga pembayaran
di kasir. Semua proses dicatat dan bisa dipantau secara real-time oleh masing-masing petugas
sesuai rolenya.

### Tujuan Tahap Awal
Membangun **MVP (Minimum Viable Product)** yang fokus pada:
- Tampilan antarmuka (frontend) yang bersih dan fungsional
- Alur klinik yang bisa didemonstrasikan menggunakan dummy data
- Struktur kode yang rapi sebagai fondasi pengembangan lanjutan

---

## Tech Stack

| Komponen | Teknologi | Catatan |
|---|---|---|
| Framework PHP | CodeIgniter 4 | Versi terbaru yang stabil |
| CSS Framework | TailwindCSS | Boleh via CDN Play CDN untuk awal |
| Referensi UI | shadcn/ui | Acuan gaya visual saja, bukan install library-nya |
| Database | SQLite | File `.sqlite` di folder `writable/` |
| Template Engine | PHP native (CI4 Views) | Tidak pakai Blade atau Twig |
| JavaScript | Vanilla JS | Tidak pakai Vue/React/Alpine dulu |
| Bahasa UI | Indonesia | Semua label, tombol, pesan error dalam Bahasa Indonesia |

---

## Struktur Folder Project (Wajib Diikuti)

```
kliniku/                          ← root project CI4
│
├── app/
│   ├── Controllers/
│   │   ├── Dashboard.php         ← Halaman utama
│   │   ├── Pendaftaran.php       ← Daftar pasien baru/lama
│   │   ├── Pasien.php            ← Data & detail pasien
│   │   ├── Antrean.php           ← Antrean pemeriksaan
│   │   ├── Pemeriksaan.php       ← Form pemeriksaan dokter
│   │   ├── Apotek.php            ← Resep & obat
│   │   ├── Pembayaran.php        ← Kasir & tagihan
│   │   ├── Laporan.php           ← Laporan harian
│   │   ├── Dokter.php            ← Manajemen dokter
│   │   └── Obat.php              ← Manajemen stok obat
│   │
│   ├── Models/
│   │   ├── PatientModel.php      ← Query tabel patients
│   │   ├── DoctorModel.php       ← Query tabel doctors
│   │   ├── VisitModel.php        ← Query tabel visits
│   │   ├── QueueModel.php        ← Query tabel queues
│   │   ├── ExaminationModel.php  ← Query tabel examinations
│   │   ├── PrescriptionModel.php ← Query tabel prescriptions
│   │   ├── MedicineModel.php     ← Query tabel medicines
│   │   └── PaymentModel.php      ← Query tabel payments
│   │
│   ├── Views/
│   │   ├── layouts/
│   │   │   ├── main.php          ← Layout utama (wrapper semua halaman)
│   │   │   ├── sidebar.php       ← Komponen sidebar navigasi
│   │   │   └── header.php        ← Komponen header atas
│   │   │
│   │   ├── dashboard/
│   │   │   └── index.php
│   │   ├── pendaftaran/
│   │   │   ├── index.php         ← Pilih pasien baru/lama
│   │   │   └── create.php        ← Form pendaftaran
│   │   ├── pasien/
│   │   │   ├── index.php         ← List semua pasien
│   │   │   └── detail.php        ← Detail + riwayat pasien
│   │   ├── antrean/
│   │   │   └── index.php
│   │   ├── pemeriksaan/
│   │   │   ├── index.php         ← List pasien siap diperiksa
│   │   │   └── detail.php        ← Form isi hasil pemeriksaan
│   │   ├── apotek/
│   │   │   ├── index.php         ← List resep masuk
│   │   │   └── detail.php        ← Detail resep + aksi siapkan obat
│   │   ├── pembayaran/
│   │   │   ├── index.php         ← List pasien siap bayar
│   │   │   └── detail.php        ← Rincian tagihan + konfirmasi bayar
│   │   ├── laporan/
│   │   │   └── index.php
│   │   ├── dokter/
│   │   │   └── index.php
│   │   └── obat/
│   │       └── index.php
│   │
│   └── Database/
│       └── Migrations/           ← File migrasi tabel
│
├── public/
│   └── assets/
│       ├── css/
│       │   └── custom.css        ← CSS tambahan jika perlu
│       └── js/
│           └── app.js            ← JS kustom (toggle sidebar, dll)
│
└── writable/
    └── database.sqlite           ← File database SQLite
```

---

## Flow Utama Sistem (Wajib Dipahami Sebelum Menulis Dokumen)

Ini adalah inti dari seluruh sistem. Semua halaman, komponen, dan status harus mendukung
alur berikut:

```
LANGKAH 1: PENDAFTARAN
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
  Pasien datang ke klinik
      ↓
  Admin membuka halaman Pendaftaran (/pendaftaran)
      ↓
  Admin memilih:
  ┌─────────────────────┬──────────────────────────────┐
  │   PASIEN BARU       │   PASIEN LAMA                │
  │ Isi form data:      │ Cari dengan:                 │
  │ - Nama lengkap      │ - Nama pasien                │
  │ - Tanggal lahir     │ - Nomor rekam medis          │
  │ - Jenis kelamin     │ - Nomor telepon              │
  │ - No. telepon       │                              │
  │ - Alamat            │ Pilih pasien dari hasil cari │
  └─────────────────────┴──────────────────────────────┘
      ↓
  Admin membuat Kunjungan Baru:
  - Pilih dokter yang akan memeriksa
  - Pilih jenis layanan (Umum / Gigi / dll)
  - Tanggal kunjungan = hari ini (otomatis)
  - Nomor antrean di-generate otomatis (A001, A002, dst)
      ↓
  Status kunjungan berubah → "Terdaftar"
  Pasien diarahkan ke ruang tunggu

LANGKAH 2: ANTREAN PEMERIKSAAN
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
  Dokter membuka halaman Antrean (/antrean)
      ↓
  Dokter melihat daftar pasien yang menunggu
      ↓
  Dokter klik tombol [Panggil] pada pasien berikutnya
  → Status kunjungan berubah → "Dipanggil"
  → Nomor antrean ditampilkan (untuk pemanggilan)
      ↓
  Pasien masuk ruang periksa
  Dokter klik tombol [Mulai Pemeriksaan]
  → Status kunjungan berubah → "Sedang Diperiksa"

LANGKAH 3: PEMERIKSAAN DOKTER
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
  Dokter membuka form Pemeriksaan (/pemeriksaan/detail/{id})
      ↓
  Dokter mengisi:
  - Keluhan utama pasien (textarea)
  - Tanda vital:
      • Tekanan darah (contoh: 120/80 mmHg)
      • Suhu tubuh (contoh: 36.5 °C)
      • Berat badan (contoh: 65 kg)
      • Tinggi badan (contoh: 170 cm)
  - Diagnosis (contoh: ISPA, Hipertensi)
  - Tindakan yang dilakukan (contoh: Nebulisasi, Jahit luka)
  - Resep obat (opsional):
      • Nama obat
      • Dosis
      • Aturan pakai
      • Jumlah
  - Catatan tambahan dokter
      ↓
  Dokter klik tombol [Selesai Pemeriksaan]
      ↓
  SISTEM MEMUTUSKAN:
  ┌────────────────────────┬────────────────────────────┐
  │  ADA RESEP OBAT        │  TIDAK ADA RESEP OBAT      │
  │  Status → "Menunggu    │  Status → "Menunggu        │
  │           Obat"        │           Pembayaran"      │
  │  Pasien ke apotek      │  Pasien langsung ke kasir  │
  └────────────────────────┴────────────────────────────┘

LANGKAH 4: APOTEK (jika ada resep)
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
  Petugas apotek membuka halaman Apotek (/apotek)
      ↓
  Petugas melihat daftar resep yang masuk
  (filter: Menunggu / Disiapkan / Selesai)
      ↓
  Petugas buka detail resep (/apotek/detail/{id})
  Petugas menyiapkan obat secara fisik
  Petugas klik [Tandai Sedang Disiapkan]
  → Status resep berubah → "Disiapkan"
      ↓
  Obat selesai disiapkan
  Petugas klik [Selesaikan Resep]
  → Status resep berubah → "Selesai"
  → Status kunjungan otomatis berubah → "Menunggu Pembayaran"

LANGKAH 5: PEMBAYARAN / KASIR
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
  Kasir membuka halaman Pembayaran (/pembayaran)
      ↓
  Kasir melihat list pasien dengan status "Menunggu Pembayaran"
      ↓
  Kasir buka detail tagihan (/pembayaran/detail/{id})
  Sistem menampilkan rincian:
  ┌────────────────────────────────────────────────┐
  │  Biaya Konsultasi      Rp 50.000               │
  │  Biaya Tindakan        Rp 30.000               │
  │  Biaya Obat            Rp 45.000               │
  │  ─────────────────────────────────────         │
  │  Subtotal              Rp 125.000              │
  │  Diskon (opsional)     Rp 0                    │
  │  ─────────────────────────────────────         │
  │  TOTAL                 Rp 125.000              │
  └────────────────────────────────────────────────┘
      ↓
  Kasir memilih metode pembayaran:
  ○ Cash  ○ QRIS  ○ Transfer Bank
      ↓
  Kasir klik [Konfirmasi Pembayaran]
  → Status pembayaran → "Lunas"
  → Status kunjungan → "Selesai"
  → Kunjungan tidak muncul lagi di antrean aktif
```

---

## Role Pengguna dan Hak Akses

### Daftar Role

| Role | Nama Tampilan | Warna Badge | Akses Halaman |
|---|---|---|---|
| `admin` | Admin / Front Office | Biru | Dashboard, Pendaftaran, Pasien |
| `dokter` | Dokter | Hijau | Dashboard, Antrean, Pemeriksaan |
| `apotek` | Petugas Apotek | Ungu | Dashboard, Apotek |
| `kasir` | Kasir | Oranye | Dashboard, Pembayaran |
| `owner` | Owner / Manajemen | Abu-abu | Semua halaman + Laporan |

### Simulasi Role (Tahap Awal)
Karena belum ada sistem login, gunakan **dropdown di header** untuk simulasi pindah role.
Contoh implementasi:
```
Header kanan → [Dropdown] → "Login sebagai: [Admin ▾]"
                             - Admin / Front Office
                             - Dokter
                             - Petugas Apotek
                             - Kasir
                             - Owner
```
Pilihan role ini mengubah tampilan menu sidebar yang aktif (menu yang tidak relevan bisa
di-grey-out, bukan disembunyikan, agar developer bisa tetap akses semua halaman).

---

## Semua Status dalam Sistem

### Status Kunjungan (visit_status)

| Status | Kode | Warna Badge | Muncul Di Halaman |
|---|---|---|---|
| Terdaftar | `registered` | Abu-abu | Pendaftaran, Dashboard |
| Menunggu Pemeriksaan | `waiting_exam` | Kuning | Antrean |
| Dipanggil | `called` | Biru | Antrean |
| Sedang Diperiksa | `in_examination` | Biru tua | Antrean, Pemeriksaan |
| Menunggu Obat | `waiting_pharmacy` | Ungu | Apotek |
| Menunggu Pembayaran | `waiting_payment` | Oranye | Pembayaran |
| Selesai | `completed` | Hijau | Laporan, Riwayat |
| Dibatalkan | `cancelled` | Merah | Riwayat |

### Status Resep (prescription_status)

| Status | Kode | Warna Badge |
|---|---|---|
| Menunggu | `pending` | Kuning |
| Disiapkan | `preparing` | Biru |
| Selesai | `completed` | Hijau |

### Status Pembayaran (payment_status)

| Status | Kode | Warna Badge |
|---|---|---|
| Belum Bayar | `unpaid` | Merah |
| Lunas | `paid` | Hijau |
| Dibatalkan | `cancelled` | Abu-abu |

### Status Pasien (patient_status)

| Status | Kode | Keterangan |
|---|---|---|
| Baru | `new` | Belum pernah berobat sebelumnya |
| Lama | `returning` | Sudah pernah berobat minimal 1x |
| Aktif | `active` | Masih aktif berkunjung |
| Tidak Aktif | `inactive` | Sudah lama tidak berkunjung |

---

## Spesifikasi 10 Halaman

### Halaman 1: Dashboard
- **URL:** `/dashboard` atau `/`
- **Controller:** `app/Controllers/Dashboard.php`
- **View:** `app/Views/dashboard/index.php`
- **Dapat diakses oleh:** Semua role

**Komponen wajib:**

1. **Stat Cards (4 kartu di bagian atas)**
   - Total Pasien Hari Ini → hitung dari tabel `visits` dengan tanggal = hari ini
   - Total Antrean Aktif → hitung kunjungan dengan status bukan `completed` atau `cancelled`
   - Total Pemeriksaan Selesai → hitung status `completed` hari ini
   - Total Pendapatan Hari Ini → sum kolom `total_amount` dari tabel `payments` hari ini

2. **Tabel Pasien Terbaru**
   - Kolom: No Antrean | Nama Pasien | Dokter | Layanan | Status | Jam Daftar
   - Tampilkan 10 data terbaru
   - Setiap baris ada link ke detail pasien

3. **Jadwal Dokter Hari Ini**
   - Tampilkan daftar dokter yang praktik hari ini
   - Info: Nama dokter, spesialisasi, jam praktik, jumlah pasien ditangani

4. **Feed Aktivitas Terbaru**
   - Timeline 5-10 aktivitas terakhir
   - Contoh: "09:15 — Budi Santoso selesai diperiksa dr. Ahmad"
   - Contoh: "09:32 — Siti Rahayu menunggu pembayaran"

---

### Halaman 2: Pendaftaran Pasien
- **URL:** `/pendaftaran`
- **Controller:** `app/Controllers/Pendaftaran.php`
- **Views:** `app/Views/pendaftaran/index.php`, `app/Views/pendaftaran/create.php`
- **Dapat diakses oleh:** Admin

**Alur halaman:**

```
/pendaftaran (index.php)
    ↓ Pilih mode
    ┌──────────────────┬───────────────────────────────┐
    │  [+ Pasien Baru] │  [Cari Pasien Lama]           │
    └──────────────────┴───────────────────────────────┘
    ↓
/pendaftaran/create (create.php)
```

**Form Pasien Baru** — field yang wajib ada:
```
Nama Lengkap*       → text input, wajib diisi
Tanggal Lahir*      → date picker, format: DD/MM/YYYY
Jenis Kelamin*      → radio button: Laki-laki / Perempuan
No. Telepon*        → text input, validasi: angka, min 10 digit
Alamat              → textarea, opsional
Golongan Darah      → select: A / B / AB / O / Tidak Tahu
Alergi              → textarea, opsional
```

**Form Kunjungan Baru** — muncul setelah data pasien diisi/dipilih:
```
Pilih Dokter*       → select, diisi dari daftar dokter aktif
Pilih Layanan*      → select: Umum / Gigi / Anak / dll
Keluhan Awal        → textarea, opsional (bisa diisi dokter nanti)
Tanggal Kunjungan   → otomatis = hari ini, tidak bisa diubah
Nomor Antrean       → otomatis di-generate (A001, A002, dst), tampil setelah simpan
```

**Pencarian Pasien Lama:**
```
Search box → ketik nama / no. telp / no. rekam medis
Hasil cari → tampil dalam tabel dengan kolom:
             No. RM | Nama | Tgl Lahir | No. Telp | Kunjungan Terakhir | [Pilih]
```

---

### Halaman 3: Data Pasien
- **URL:** `/pasien`
- **Controller:** `app/Controllers/Pasien.php`
- **Views:** `app/Views/pasien/index.php`, `app/Views/pasien/detail.php`
- **Dapat diakses oleh:** Admin, Owner

**Halaman List Pasien (`index.php`):**
```
Header:
  - Judul "Daftar Pasien"
  - Tombol [+ Tambah Pasien] → link ke /pendaftaran/create

Filter & Search:
  - Search box (cari nama / no. RM)
  - Filter status: Semua | Aktif | Tidak Aktif
  - Filter jenis: Semua | Baru | Lama

Tabel Pasien:
  Kolom: No. | No. RM | Nama Lengkap | Usia | No. Telp | Status | Kunjungan Terakhir | Aksi
  Aksi: [Detail] [Kunjungan Baru]
```

**Halaman Detail Pasien (`detail.php`):**
```
Bagian 1 — Informasi Dasar:
  - Nama, No. RM, Tanggal lahir, Usia, Jenis kelamin
  - No. telepon, Alamat, Golongan darah, Alergi

Bagian 2 — Tabs:
  Tab [Riwayat Kunjungan]:
    Tabel: Tanggal | No. Antrean | Dokter | Diagnosis | Status | Aksi [Lihat]
  
  Tab [Riwayat Pemeriksaan]:
    Tabel: Tanggal | Dokter | Keluhan | Diagnosis | Tindakan | Resep
```

---

### Halaman 4: Antrean Pemeriksaan
- **URL:** `/antrean`
- **Controller:** `app/Controllers/Antrean.php`
- **View:** `app/Views/antrean/index.php`
- **Dapat diakses oleh:** Dokter, Admin

**Layout halaman:**
```
Filter atas:
  - Tabs filter: Semua | Menunggu | Dipanggil | Sedang Diperiksa | Selesai
  - Filter dokter (jika ada lebih dari 1 dokter)

Tampilan kartu antrean (card-based, bukan tabel):
  ┌────────────────────────────────────────┐
  │  A001                    [Badge: Menunggu] │
  │  Budi Santoso, 35 tahun                │
  │  Keluhan: Demam dan batuk 3 hari       │
  │  Dokter: dr. Ahmad Fauzi               │
  │  Daftar: 08:30                         │
  │                                        │
  │  [Panggil Pasien]  [Mulai Pemeriksaan] │
  └────────────────────────────────────────┘

Logika tombol:
  - Status "Menunggu"      → tampil tombol [Panggil Pasien]
  - Status "Dipanggil"     → tampil tombol [Mulai Pemeriksaan]
  - Status "Sedang Diperiksa" → tampil link [Buka Form Pemeriksaan]
  - Status "Selesai"       → tidak ada tombol aksi
```

---

### Halaman 5: Pemeriksaan Dokter
- **URL:** `/pemeriksaan` dan `/pemeriksaan/detail/{visit_id}`
- **Controller:** `app/Controllers/Pemeriksaan.php`
- **Views:** `app/Views/pemeriksaan/index.php`, `app/Views/pemeriksaan/detail.php`
- **Dapat diakses oleh:** Dokter

**Halaman detail pemeriksaan (`detail.php`):**
```
Bagian atas — Info Pasien (read-only):
  Nama | No. RM | Usia | Jenis Kelamin | Alergi (highlight merah jika ada)

Form Pemeriksaan:

  [1] Keluhan Utama
      → textarea, wajib diisi
      → placeholder: "Tuliskan keluhan yang disampaikan pasien..."

  [2] Tanda Vital
      → Tekanan Darah : [___] / [___] mmHg   (contoh: 120 / 80)
      → Suhu Tubuh    : [___] °C              (contoh: 36.5)
      → Berat Badan   : [___] kg
      → Tinggi Badan  : [___] cm

  [3] Diagnosis
      → textarea
      → placeholder: "Contoh: ISPA (Infeksi Saluran Pernapasan Atas)"

  [4] Tindakan
      → textarea
      → placeholder: "Contoh: Pemeriksaan fisik, Nebulisasi"

  [5] Resep Obat (section yang bisa ditambah/hapus baris)
      Setiap baris resep berisi:
      → Nama Obat   : [text input]   (bisa ketik bebas atau pilih dari stok)
      → Dosis       : [text input]   (contoh: 500mg)
      → Aturan Pakai: [text input]   (contoh: 3x sehari sesudah makan)
      → Jumlah      : [number input] (contoh: 10 tablet)
      Tombol: [+ Tambah Obat]  [🗑 Hapus]

  [6] Catatan Dokter
      → textarea, opsional

  Tombol aksi:
      [Simpan Draft]          → simpan tanpa mengubah status
      [Selesai Pemeriksaan]   → simpan + ubah status kunjungan
```

---

### Halaman 6: Apotek / Resep
- **URL:** `/apotek` dan `/apotek/detail/{prescription_id}`
- **Controller:** `app/Controllers/Apotek.php`
- **Views:** `app/Views/apotek/index.php`, `app/Views/apotek/detail.php`
- **Dapat diakses oleh:** Petugas Apotek

**Halaman list resep (`index.php`):**
```
Tabs filter: Semua | Menunggu | Disiapkan | Selesai

Tabel resep:
  Kolom: No. | Nama Pasien | Dokter | Jumlah Item Obat | Waktu Masuk | Status | Aksi
  Aksi: [Lihat Detail]
```

**Halaman detail resep (`detail.php`):**
```
Info pasien & dokter (read-only)

Tabel daftar obat yang diresepkan:
  Kolom: Nama Obat | Dosis | Aturan Pakai | Jumlah | Harga Satuan | Subtotal

Total estimasi biaya obat: Rp XXX.XXX

Tombol aksi (kondisional):
  Status "Menunggu"   → tombol [Mulai Siapkan Obat]
  Status "Disiapkan"  → tombol [Selesaikan Resep]
  Status "Selesai"    → tidak ada tombol aksi, tampil timestamp selesai
```

---

### Halaman 7: Pembayaran / Kasir
- **URL:** `/pembayaran` dan `/pembayaran/detail/{visit_id}`
- **Controller:** `app/Controllers/Pembayaran.php`
- **Views:** `app/Views/pembayaran/index.php`, `app/Views/pembayaran/detail.php`
- **Dapat diakses oleh:** Kasir

**Halaman list pembayaran (`index.php`):**
```
Tabs filter: Menunggu Bayar | Lunas | Dibatalkan

Tabel:
  Kolom: No. | Nama Pasien | Dokter | Total Tagihan | Metode | Waktu | Status | Aksi
  Aksi: [Proses Pembayaran] untuk yang belum bayar
        [Lihat Struk] untuk yang sudah lunas
```

**Halaman detail tagihan (`detail.php`):**
```
Info pasien (read-only)

Rincian tagihan:
  ┌─────────────────────────────────────────────────────┐
  │  Biaya Konsultasi                        Rp 50.000  │
  │  Biaya Tindakan                          Rp 30.000  │
  │  Biaya Obat (dari apotek)                Rp 45.000  │
  │  ─────────────────────────────────────────────────  │
  │  Subtotal                               Rp 125.000  │
  │  Diskon        [ 0    ] %  =             Rp      0  │
  │  ─────────────────────────────────────────────────  │
  │  TOTAL PEMBAYARAN                       Rp 125.000  │
  └─────────────────────────────────────────────────────┘

Metode pembayaran:
  ○ Cash
  ○ QRIS
  ○ Transfer Bank

Tombol: [Konfirmasi Pembayaran]
```

---

### Halaman 8: Laporan Sederhana
- **URL:** `/laporan`
- **Controller:** `app/Controllers/Laporan.php`
- **View:** `app/Views/laporan/index.php`
- **Dapat diakses oleh:** Owner / Manajemen

**Komponen halaman:**
```
Filter tanggal: [Dari: ____] s/d [Sampai: ____]  [Tampilkan]

Stat summary:
  - Total Pasien Periode Ini
  - Total Kunjungan
  - Total Pendapatan
  - Rata-rata Pendapatan Per Hari

Tabel Transaksi:
  Kolom: No. | Tanggal | Nama Pasien | Dokter | Total | Metode Bayar | Status
```

---

### Halaman 9: Manajemen Dokter
- **URL:** `/dokter`
- **Controller:** `app/Controllers/Dokter.php`
- **View:** `app/Views/dokter/index.php`
- **Dapat diakses oleh:** Admin, Owner

**Komponen halaman:**
```
Tombol: [+ Tambah Dokter]

Tabel dokter:
  Kolom: No. | Nama | Spesialisasi | No. Telp | Jadwal Praktik | Status | Aksi
  Aksi: [Edit] [Aktif/Nonaktifkan]

Form tambah/edit dokter (modal atau halaman baru):
  - Nama lengkap + gelar
  - Spesialisasi (Umum / Gigi / Anak / dll)
  - No. telepon
  - Jadwal praktik (checkbox hari: Senin - Minggu + jam mulai & selesai)
  - Status: Aktif / Tidak Aktif
```

---

### Halaman 10: Manajemen Obat
- **URL:** `/obat`
- **Controller:** `app/Controllers/Obat.php`
- **View:** `app/Views/obat/index.php`
- **Dapat diakses oleh:** Petugas Apotek, Owner

**Komponen halaman:**
```
Tombol: [+ Tambah Obat]

Filter: Semua | Stok Normal | Hampir Habis | Habis

Tabel obat:
  Kolom: No. | Nama Obat | Satuan | Harga | Stok | Status Stok | Aksi
  Status stok:
    - Hijau  = stok > 20
    - Kuning = stok 1-20 (tampil label "Hampir Habis")
    - Merah  = stok 0 (tampil label "Habis")
  Aksi: [Edit] [Hapus]

Form tambah/edit obat:
  - Nama obat
  - Satuan (tablet / kapsul / botol / sachet / ampul)
  - Harga per satuan (format Rp)
  - Stok saat ini
  - Stok minimum (batas peringatan hampir habis)
  - Keterangan (opsional)
```

---

## Dummy Data yang Harus Disiapkan

Semua halaman harus bisa dibuka dan menampilkan data meskipun database belum terhubung.
Buat dummy data dalam bentuk **array PHP di dalam Controller atau file terpisah**.

### Dummy Pasien (minimal 10 data)
```php
$patients = [
  ['id' => 1, 'no_rm' => 'RM-2025-001', 'nama' => 'Budi Santoso',
   'tgl_lahir' => '1990-05-15', 'jenis_kelamin' => 'L',
   'no_telp' => '081234567890', 'alamat' => 'Jl. Mawar No. 5, Bandung',
   'gol_darah' => 'O', 'alergi' => '', 'status' => 'lama'],
  // ... dst
];
```

### Dummy Dokter (minimal 3 data)
```php
$doctors = [
  ['id' => 1, 'nama' => 'dr. Ahmad Fauzi', 'spesialisasi' => 'Umum',
   'no_telp' => '082111222333', 'jadwal' => 'Senin-Jumat 08:00-14:00',
   'status' => 'aktif'],
  ['id' => 2, 'nama' => 'drg. Sari Dewi', 'spesialisasi' => 'Gigi',
   'no_telp' => '082444555666', 'jadwal' => 'Selasa-Sabtu 09:00-15:00',
   'status' => 'aktif'],
  // ... dst
];
```

### Dummy Kunjungan (minimal 8 data dengan berbagai status)
Pastikan ada data untuk setiap status kunjungan agar semua halaman bisa
menampilkan konten.

### Dummy Obat (minimal 10 data)
Sertakan beberapa obat dengan stok hampir habis dan habis untuk mengetes
fitur peringatan stok.

---

## Struktur Database SQLite

### Rancangan Tabel (untuk dokumentasi, implementasi menyusul)

```sql
-- Tabel users (untuk simulasi role)
CREATE TABLE users (
  id         INTEGER PRIMARY KEY AUTOINCREMENT,
  nama       TEXT NOT NULL,
  role       TEXT NOT NULL,  -- admin, dokter, apotek, kasir, owner
  status     TEXT DEFAULT 'aktif',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Tabel patients
CREATE TABLE patients (
  id             INTEGER PRIMARY KEY AUTOINCREMENT,
  no_rm          TEXT UNIQUE NOT NULL,  -- format: RM-YYYY-XXX
  nama           TEXT NOT NULL,
  tgl_lahir      DATE NOT NULL,
  jenis_kelamin  TEXT NOT NULL,         -- L atau P
  no_telp        TEXT,
  alamat         TEXT,
  gol_darah      TEXT,
  alergi         TEXT,
  status         TEXT DEFAULT 'baru',   -- baru, lama, aktif, tidak_aktif
  created_at     DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Tabel doctors
CREATE TABLE doctors (
  id           INTEGER PRIMARY KEY AUTOINCREMENT,
  nama         TEXT NOT NULL,
  spesialisasi TEXT NOT NULL,
  no_telp      TEXT,
  jadwal       TEXT,
  status       TEXT DEFAULT 'aktif',
  created_at   DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Tabel visits (kunjungan)
CREATE TABLE visits (
  id           INTEGER PRIMARY KEY AUTOINCREMENT,
  patient_id   INTEGER NOT NULL,
  doctor_id    INTEGER NOT NULL,
  no_antrean   TEXT NOT NULL,     -- format: A001
  layanan      TEXT NOT NULL,     -- Umum, Gigi, Anak, dll
  keluhan_awal TEXT,
  status       TEXT DEFAULT 'registered',
  tgl_kunjungan DATE DEFAULT CURRENT_DATE,
  created_at   DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (patient_id) REFERENCES patients(id),
  FOREIGN KEY (doctor_id)  REFERENCES doctors(id)
);

-- Tabel queues (antrean)
CREATE TABLE queues (
  id          INTEGER PRIMARY KEY AUTOINCREMENT,
  visit_id    INTEGER NOT NULL,
  no_antrean  TEXT NOT NULL,
  status      TEXT DEFAULT 'waiting',  -- waiting, called, in_examination, done
  called_at   DATETIME,
  started_at  DATETIME,
  done_at     DATETIME,
  FOREIGN KEY (visit_id) REFERENCES visits(id)
);

-- Tabel examinations (hasil pemeriksaan)
CREATE TABLE examinations (
  id              INTEGER PRIMARY KEY AUTOINCREMENT,
  visit_id        INTEGER NOT NULL,
  keluhan         TEXT,
  tekanan_darah   TEXT,    -- format: "120/80"
  suhu            REAL,
  berat_badan     REAL,
  tinggi_badan    REAL,
  diagnosis       TEXT,
  tindakan        TEXT,
  catatan_dokter  TEXT,
  created_at      DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (visit_id) REFERENCES visits(id)
);

-- Tabel medicines (stok obat)
CREATE TABLE medicines (
  id           INTEGER PRIMARY KEY AUTOINCREMENT,
  nama         TEXT NOT NULL,
  satuan       TEXT NOT NULL,   -- tablet, kapsul, botol, sachet, ampul
  harga        INTEGER NOT NULL,
  stok         INTEGER DEFAULT 0,
  stok_minimum INTEGER DEFAULT 10,
  keterangan   TEXT,
  created_at   DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Tabel prescriptions (resep)
CREATE TABLE prescriptions (
  id         INTEGER PRIMARY KEY AUTOINCREMENT,
  visit_id   INTEGER NOT NULL,
  status     TEXT DEFAULT 'pending',  -- pending, preparing, completed
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (visit_id) REFERENCES visits(id)
);

-- Tabel prescription_items (item dalam resep)
CREATE TABLE prescription_items (
  id              INTEGER PRIMARY KEY AUTOINCREMENT,
  prescription_id INTEGER NOT NULL,
  medicine_id     INTEGER,         -- NULL jika obat diketik manual
  nama_obat       TEXT NOT NULL,   -- nama obat (bisa dari stok atau manual)
  dosis           TEXT,
  aturan_pakai    TEXT,
  jumlah          INTEGER,
  harga_satuan    INTEGER,
  FOREIGN KEY (prescription_id) REFERENCES prescriptions(id),
  FOREIGN KEY (medicine_id)     REFERENCES medicines(id)
);

-- Tabel payments (pembayaran)
CREATE TABLE payments (
  id                 INTEGER PRIMARY KEY AUTOINCREMENT,
  visit_id           INTEGER NOT NULL,
  biaya_konsultasi   INTEGER DEFAULT 0,
  biaya_tindakan     INTEGER DEFAULT 0,
  biaya_obat         INTEGER DEFAULT 0,
  diskon             INTEGER DEFAULT 0,
  total_amount       INTEGER NOT NULL,
  metode_pembayaran  TEXT,    -- cash, qris, transfer
  status             TEXT DEFAULT 'unpaid',  -- unpaid, paid, cancelled
  paid_at            DATETIME,
  created_at         DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (visit_id) REFERENCES visits(id)
);
```

---

## Komponen UI yang Harus Tersedia

Semua komponen mengikuti **gaya visual shadcn/ui** — clean, minimal, menggunakan warna
netral dengan aksen warna yang konsisten. Implementasikan dengan **TailwindCSS**.

### 1. Badge Status
```
Menunggu    → bg-yellow-100  text-yellow-800  border-yellow-200
Aktif       → bg-blue-100    text-blue-800    border-blue-200
Selesai     → bg-green-100   text-green-800   border-green-200
Dibatalkan  → bg-red-100     text-red-800     border-red-200
Lainnya     → bg-gray-100    text-gray-800    border-gray-200
```

### 2. Tombol
```
Primary   → bg-blue-600  hover:bg-blue-700  text-white  (aksi utama)
Secondary → bg-white     border border-gray-300  text-gray-700 (aksi sekunder)
Danger    → bg-red-600   hover:bg-red-700   text-white  (hapus/batalkan)
```

### 3. Card
```
Wrapper: bg-white  rounded-lg  border border-gray-200  shadow-sm  p-6
Header card: font-semibold text-gray-900 mb-4
```

### 4. Tabel
```
Wrapper   : w-full border-collapse
Header    : bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase px-4 py-3
Row       : border-b border-gray-100 hover:bg-gray-50
Cell      : px-4 py-3 text-sm text-gray-700
```

### 5. Input & Form
```
Input     : w-full border border-gray-300 rounded-md px-3 py-2 text-sm
            focus:outline-none focus:ring-2 focus:ring-blue-500
Label     : block text-sm font-medium text-gray-700 mb-1
Required  : tambahkan tanda * berwarna merah setelah label
Error msg : text-sm text-red-600 mt-1
```

### 6. Sidebar
```
Lebar     : 260px (desktop), collapsible → 64px (icon only)
Background: bg-white border-r border-gray-200
Item aktif: bg-blue-50 text-blue-700 font-medium
Item hover: hover:bg-gray-50 text-gray-700
```

---

## Format Data

### Format Tanggal
```
Tanggal panjang : Senin, 01 Januari 2025
Tanggal pendek  : 01 Jan 2025
Tanggal & waktu : 01 Jan 2025, 09:30
Input form      : DD/MM/YYYY (date picker)
```

### Format Mata Uang
```
Tampilan        : Rp 50.000  (titik sebagai pemisah ribuan, tidak ada desimal)
Di dalam tabel  : Rp 50.000
Total tagihan   : Rp 125.000
Input form      : angka biasa, tampil dengan format saat blur
```

---

## Panduan Layout

### Layout Utama (main.php)
```
┌─────────────────────────────────────────────────────────┐
│                    HEADER (64px)                         │
│  [≡ Logo KlinikKu]              [Role: Admin ▾] [👤]    │
├──────────────────┬──────────────────────────────────────┤
│                  │                                       │
│   SIDEBAR        │        CONTENT AREA                  │
│   (260px)        │        (flex-1, padding 24px)        │
│                  │                                       │
│  - Dashboard     │                                       │
│  - Pendaftaran   │                                       │
│  - Pasien        │                                       │
│  - Antrean       │                                       │
│  - Pemeriksaan   │                                       │
│  - Apotek        │                                       │
│  - Pembayaran    │                                       │
│  - Laporan       │                                       │
│  - Dokter        │                                       │
│  - Obat          │                                       │
│  - Pengaturan    │                                       │
│                  │                                       │
└──────────────────┴──────────────────────────────────────┘
```

### Responsive Behavior
```
Desktop (≥1024px) : Sidebar full (260px) + konten
Tablet (768-1023px): Sidebar collapsed (icon only, 64px) + konten
Mobile (<768px)   : Sidebar tersembunyi, buka dengan tombol hamburger
```

---

## Routing CodeIgniter 4

Tambahkan semua route berikut di `app/Config/Routes.php`:

```php
// Dashboard
$routes->get('/', 'Dashboard::index');
$routes->get('dashboard', 'Dashboard::index');

// Pendaftaran
$routes->get('pendaftaran', 'Pendaftaran::index');
$routes->get('pendaftaran/create', 'Pendaftaran::create');
$routes->post('pendaftaran/store', 'Pendaftaran::store');
$routes->get('pendaftaran/search', 'Pendaftaran::search');

// Pasien
$routes->get('pasien', 'Pasien::index');
$routes->get('pasien/detail/(:num)', 'Pasien::detail/$1');

// Antrean
$routes->get('antrean', 'Antrean::index');
$routes->post('antrean/panggil/(:num)', 'Antrean::panggil/$1');
$routes->post('antrean/mulai/(:num)', 'Antrean::mulaiPeriksa/$1');

// Pemeriksaan
$routes->get('pemeriksaan', 'Pemeriksaan::index');
$routes->get('pemeriksaan/detail/(:num)', 'Pemeriksaan::detail/$1');
$routes->post('pemeriksaan/simpan/(:num)', 'Pemeriksaan::simpan/$1');

// Apotek
$routes->get('apotek', 'Apotek::index');
$routes->get('apotek/detail/(:num)', 'Apotek::detail/$1');
$routes->post('apotek/siapkan/(:num)', 'Apotek::siapkan/$1');
$routes->post('apotek/selesai/(:num)', 'Apotek::selesai/$1');

// Pembayaran
$routes->get('pembayaran', 'Pembayaran::index');
$routes->get('pembayaran/detail/(:num)', 'Pembayaran::detail/$1');
$routes->post('pembayaran/konfirmasi/(:num)', 'Pembayaran::konfirmasi/$1');

// Laporan
$routes->get('laporan', 'Laporan::index');

// Dokter
$routes->get('dokter', 'Dokter::index');

// Obat
$routes->get('obat', 'Obat::index');
```

---

## Aturan Penulisan Kode

### Struktur Controller
```php
// ✅ BENAR — Controller hanya bertugas:
// 1. Ambil data (dari Model atau array dummy)
// 2. Kirim data ke view
// 3. Redirect jika perlu

public function index()
{
    $data = [
        'title'   => 'Daftar Pasien',
        'pasien'  => $this->patientModel->findAll(), // atau array dummy
    ];
    return view('pasien/index', $data);
}

// ❌ SALAH — jangan tulis logic bisnis di controller
// ❌ SALAH — jangan query langsung di view
```

### Struktur View
```php
// ✅ BENAR — View hanya menampilkan data
<?= $pasien['nama'] ?>
<?= date('d M Y', strtotime($pasien['tgl_lahir'])) ?>

// ❌ SALAH — jangan ada logika kompleks di view
// ❌ SALAH — jangan query database di view
```

### Penggunaan Layout
```php
// Setiap halaman menggunakan layout utama seperti ini:
<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

  <!-- konten halaman di sini -->

<?= $this->endSection() ?>
```

---

## Yang HARUS Dibuat vs Yang TIDAK Perlu Dibuat

### ✅ HARUS dibuat di tahap awal:
- Semua 10 halaman bisa dibuka dan menampilkan konten
- Semua halaman menggunakan layout yang sama
- Dummy data sudah ada di semua halaman
- Alur dari Pendaftaran → Antrean → Pemeriksaan → Apotek → Pembayaran bisa
  didemonstrasikan (meski dengan aksi sederhana/manual)
- Komponen UI konsisten di semua halaman
- Tampilan responsive di desktop dan tablet
- Status badge tampil dengan benar sesuai status data

### ❌ TIDAK perlu dibuat di tahap awal:
- Sistem login dan autentikasi
- CSRF protection dan session management lengkap
- Integrasi payment gateway (Midtrans, dll)
- API eksternal (BPJS, dll)
- Fitur cetak/print struk
- Notifikasi email atau SMS
- Upload foto pasien
- Rekam medis yang terlalu kompleks (cukup tanda vital dasar + diagnosis)
- Multi-cabang klinik
- Laporan dalam format Excel/PDF

---

## Instruksi Output

Untuk setiap file dokumen, ikuti ketentuan berikut:

### `prd.md`
Tulis sebagai dokumen product requirements yang mencakup:
- Ringkasan produk (1 paragraf singkat)
- Latar belakang masalah (kenapa sistem ini dibutuhkan)
- Tujuan sistem
- Target pengguna beserta konteks penggunaannya
- Scope dan out-of-scope tahap awal (dalam format tabel)
- Deskripsi lengkap setiap role pengguna
- Flow utama sistem (dalam format diagram teks seperti di atas)
- Daftar fitur beserta prioritas (High / Medium / Low)
- Data utama yang dikelola beserta atributnya
- Success criteria yang terukur
- Risiko, asumsi, dan catatan pengembangan

### `desain.md`
Tulis sebagai panduan desain yang mencakup:
- Konsep dan filosofi desain (kenapa dipilih gaya ini)
- Color palette lengkap dengan kode hex dan konteks penggunaan
- Typography: font, ukuran, weight untuk setiap elemen
- Spacing system (menggunakan skala Tailwind)
- Spesifikasi layout per halaman (dengan wireframe teks)
- Spesifikasi setiap komponen UI (badge, button, card, tabel, form, dll)
- Behavior untuk empty state, loading state, dan error state
- Panduan responsive untuk setiap breakpoint

### `requirement.md`
Tulis sebagai dokumen spesifikasi teknis yang mencakup:
- Functional requirements per halaman (format: FR-01, FR-02, dst)
- Non-functional requirements (performa, keamanan, usability)
- Spesifikasi frontend (TailwindCSS, struktur view, layout)
- Spesifikasi backend minimal (routing, controller, model)
- Skema database lengkap dengan tipe data dan relasi
- Validasi per field di setiap form
- Daftar semua route dengan method HTTP-nya
- Matriks akses role per halaman
- Spesifikasi dummy data yang harus disiapkan

### `task.md`
Tulis sebagai breakdown task yang siap dikerjakan, dengan format:
```
## Task XX: [Nama Task]

**Tujuan:**
[Jelaskan kenapa task ini diperlukan dan apa yang ingin dicapai]

**Estimasi Waktu:** X jam

**Prasyarat:** [task mana yang harus selesai sebelum ini]

**File yang Dibuat/Diubah:**
- path/ke/file1.php
- path/ke/file2.php

**Langkah Pengerjaan:**
1. [langkah detail pertama]
2. [langkah detail kedua]
...

**Acceptance Criteria:**
- [ ] Kriteria 1 yang bisa diverifikasi
- [ ] Kriteria 2 yang bisa diverifikasi
...

**Catatan untuk Junior Developer:**
[Tips, peringatan, atau penjelasan tambahan jika ada hal yang mungkin membingungkan]
```

### `rules.md`
Tulis sebagai panduan aturan project yang mencakup:
- Aturan umum project (tech stack, bahasa, format)
- Aturan arsitektur kode (MVC, tanggung jawab tiap layer)
- Aturan penamaan file, class, variabel, dan fungsi
- Aturan penulisan view dan penggunaan layout
- Aturan dummy data
- Aturan komponen UI (cara pakai badge, button, card, dll)
- Daftar hal yang BOLEH dan TIDAK BOLEH dilakukan
- Checklist sebelum submit kode (definisi "done")

---

Pastikan setiap dokumen:
1. Bisa dibaca oleh junior developer tanpa perlu bertanya lebih lanjut
2. Memiliki contoh konkret, bukan hanya penjelasan abstrak
3. Konsisten satu sama lain (tidak ada informasi yang bertentangan)
4. Menggunakan heading yang jelas agar mudah di-navigate
5. Menyebutkan nama file/path yang spesifik, bukan generik
