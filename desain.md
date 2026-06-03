# Panduan Desain UI/UX KlinikKu

## 1. Konsep Desain

KlinikKu memakai gaya visual bersih, netral, hitam-putih, dan fungsional dengan acuan shadcn/ui. Gaya ini dipilih karena petugas klinik perlu membaca status pasien dengan cepat, bukan melihat dekorasi yang mengganggu. Setiap halaman harus terasa seperti alat kerja: jelas, rapi, responsif, dan tidak ambigu.

Status implementasi 1 Juni 2026: layout utama, sidebar, header, landing page publik, login hitam-putih, dashboard, dan 13 halaman/modul operasional sudah memakai arah visual ini dan terverifikasi dapat dibuka di lokal.

Prinsip utama:

- Informasi penting tampil lebih dulu: status, nama pasien, nomor antrean, dan aksi berikutnya.
- Warna utama UI adalah hitam, putih, dan abu-abu. Warna lain hanya dipakai untuk kondisi semantik penting seperti error atau status klinis.
- Semua tombol aksi memakai label Bahasa Indonesia yang langsung menjelaskan hasil aksi.
- Komponen konsisten di semua halaman agar petugas tidak perlu belajar ulang.
- Ikon navigasi menggunakan Boxicons agar sidebar lebih mudah dipindai tanpa menambah library frontend berat.

## 2. Color Palette

| Token | Hex | Tailwind Setara | Penggunaan |
|---|---|---|---|
| Background | `#F9FAFB` | `bg-gray-50` | Latar konten utama. |
| Surface | `#FFFFFF` | `bg-white` | Card, tabel, modal, header, sidebar. |
| Border | `#E5E7EB` | `border-gray-200` | Garis pembatas ringan. |
| Text Primary | `#111827` | `text-gray-900` | Judul dan teks utama. |
| Text Secondary | `#374151` | `text-gray-700` | Isi tabel, label, deskripsi. |
| Text Muted | `#6B7280` | `text-gray-500` | Hint, placeholder, metadata. |
| Primary Black | `#030712` | `bg-gray-950` | Tombol utama dan menu aktif. |
| Primary Black Hover | `#1F2937` | `hover:bg-gray-800` | Hover tombol utama. |
| Success Green | `#16A34A` | `bg-green-600` | Status selesai/lunas. |
| Warning Yellow | `#F59E0B` | `bg-yellow-500` | Status menunggu/perhatian. |
| Danger Red | `#DC2626` | `bg-red-600` | Hapus, batal, gagal, stok habis. |
| Purple | `#7C3AED` | `bg-violet-600` | Alur apotek/resep. |
| Orange | `#F97316` | `bg-orange-500` | Alur pembayaran/kasir. |

Catatan penerapan tema: layout global, halaman login, dashboard, laporan, pasien, antrean, pemeriksaan, apotek, pembayaran, dokter, obat, dan pendaftaran memakai tema monokrom ala shadcn. Gunakan `bg-white`, `bg-gray-50`, `text-gray-950`, `border-gray-200`, dan tombol utama `bg-gray-950 text-white`. Hindari hero atau navigasi utama berwarna biru pada area yang sudah dimigrasikan. Halaman login wajib hitam-putih murni tanpa aksen warna semantik kecuali bila benar-benar dibutuhkan untuk pesan sistem.

## 3. Tipografi

Gunakan font sistem melalui Tailwind default: `font-sans`. Ini cukup cepat, stabil, dan tidak butuh dependency tambahan.

| Elemen | Class Tailwind | Contoh |
|---|---|---|
| Judul halaman | `text-2xl font-semibold text-gray-900` | Daftar Pasien |
| Subjudul section | `text-lg font-semibold text-gray-900` | Antrean Hari Ini |
| Judul card | `text-base font-semibold text-gray-900` | Total Pasien |
| Body | `text-sm text-gray-700` | Nama pasien, alamat, diagnosis |
| Metadata | `text-xs text-gray-500` | Jam daftar, nomor RM |
| Label form | `text-sm font-medium text-gray-700` | Nama Lengkap |
| Tombol | `text-sm font-medium` | Simpan, Panggil |

## 4. Spacing System

Gunakan skala Tailwind agar jarak konsisten.

| Kebutuhan | Class | Catatan |
|---|---|---|
| Padding konten halaman | `p-6` | Desktop dan tablet. |
| Jarak antar section | `space-y-6` | Antara header halaman, stat card, tabel. |
| Jarak antar field form | `space-y-4` | Form vertikal. |
| Gap grid card | `gap-4` atau `gap-6` | Sesuaikan kepadatan halaman. |
| Padding card | `p-6` | Default card. |
| Padding cell tabel | `px-4 py-3` | Header dan body tabel. |
| Radius | `rounded-lg` | Card, dropdown, container besar. |
| Radius input/tombol | `rounded-md` | Komponen kecil. |

## 5. Layout Utama

File layout:

- `app/Views/layouts/main.php`
- `app/Views/layouts/header.php`
- `app/Views/layouts/sidebar.php`

Wireframe:

```text
+------------------------------------------------------------+
| SIDEBAR 260px        | HEADER 64px                         |
| full height          | [Breadcrumb + Judul] [Aksi] [Akun]  |
| [Logo KlinikKu]      +-------------------------------------+
| Ringkasan            | CONTENT                             |
| - Dashboard          | p-6, bg-gray-50                     |
| Pasien               |                                     |
| - Pendaftaran        |                                     |
| - Data Pasien        |                                     |
| Pelayanan            |                                     |
| - Antrean            |                                     |
| - Pemeriksaan        |                                     |
| Farmasi              |                                     |
| - Apotek             |                                     |
| - Data Obat          |                                     |
| Transaksi            |                                     |
| - Pembayaran         |                                     |
| - Laporan            |                                     |
| Sistem               |                                     |
| - Data Dokter        |                                     |
| - Data Pengguna      |                                     |
| - Pengaturan         |                                     |
+----------------------+-------------------------------------+
```

Responsive:

| Breakpoint | Perilaku |
|---|---|
| Desktop `>=1024px` | Sidebar penuh 260px dari atas ke bawah, header hanya di area konten kanan, konten `p-6`. |
| Tablet `768-1023px` | Sidebar tetap full-height; boleh disederhanakan menjadi ikon-only pada iterasi lanjutan. |
| Mobile `<768px` | Sidebar tersembunyi, dibuka dengan tombol hamburger. Konten `p-4`. |

Shell global wajib mencegah horizontal scroll pada body di mobile dengan `overflow-x-hidden`, `max-w-full`, dan `min-w-0` pada wrapper utama. Tabel yang lebar tetap memakai wrapper `overflow-x-auto` agar scroll horizontal hanya terjadi di area tabel, bukan di seluruh halaman.

### Ikon dan Navigasi Sidebar

Gunakan Boxicons CSS CDN di `app/Views/layouts/main.php`:

```html
<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
```

Struktur sidebar wajib dikelompokkan berdasarkan fungsi:

| Grup | Menu | Ikon Boxicons |
|---|---|---|
| Ringkasan | Dashboard | `bx-grid-alt` |
| Pasien | Pendaftaran, Data Pasien | `bx-user-plus`, `bx-id-card` |
| Pelayanan | Antrean, Pemeriksaan | `bx-list-ol`, `bx-clipboard` |
| Farmasi | Apotek, Data Obat | `bx-capsule`, `bx-package` |
| Transaksi | Pembayaran, Laporan | `bx-wallet`, `bx-bar-chart-alt-2` |
| Sistem | Data Dokter, Data Pengguna, Pengaturan | `bx-user-pin`, `bx-shield-quarter`, `bx-cog` |

Logo/brand KlinikKu berada di bagian atas sidebar tanpa border pemisah bawah dan menggunakan ikon `bx-plus-medical` di dalam kotak hitam. Area brand berbentuk link rounded ala shadcn dengan hover `bg-gray-50`. Header tidak menampilkan logo lagi agar tidak terjadi duplikasi brand.
Sidebar harus memakai `h-screen` dan dimulai dari bagian paling atas viewport. Header tidak boleh `full width`; header berada di sibling area konten kanan setelah sidebar.
Sidebar dan header memakai tema monokrom: active menu `bg-gray-950 text-white`, brand icon `bg-gray-950 text-white`, tombol akun border abu-abu, dan focus ring `focus:ring-gray-950`.
Menu sidebar memakai item rounded-xl dengan ikon Boxicons di dalam kotak kecil, label menu, dan indikator titik putih pada menu aktif. Menu difilter dari `user_permissions`; role `owner` melihat semua menu. Role info dan panel status multi-role tidak ditampilkan untuk menjaga kebersihan visual.

Header memakai gaya monokrom shadcn: background putih dengan border bawah, breadcrumb kecil, judul halaman, tombol aksi cepat `Kunjungan`, tombol notifikasi, dan dropdown akun. Dropdown akun berisi ringkasan pengguna, menu Profil Akun, dan Keluar.

Landing page publik `/` memakai layout sendiri di `app/Views/landing_page.php` dan tidak memakai shell operasional. Dashboard operasional berada di `/dashboard`.

### Login `app/Views/auth/login.php`

```text
[Panel kiri desktop: Brand KlinikKu + pesan ringkas akses staf]
[Panel kanan: Card login]
  [Ikon lock monokrom]
  [Judul Masuk ke akun Anda]
  [Alert error bila ada]
  [Input Nama Pengguna]
  [Input Kata Sandi + toggle mata]
  [Link Lupa sandi?]
  [Tombol Masuk]
  [Link Panduan Pengguna]
```

Halaman login memakai tema hitam-putih/grayscale. Semua aksen teal, amber, merah dekoratif, atau kartu informasi yang mengulang fungsi panduan dihapus. Link `Panduan Pengguna` hanya boleh muncul satu kali, tepat di bawah form login. Fitur yang wajib dipertahankan: CSRF, action `/login`, link `/reset-password`, autofocus username, dan tombol tampil/sembunyikan kata sandi.

### Modal Cetak Struk Antrean & Resep
Sistem memunculkan modal otomatis setelah aksi pendaftaran (Admin) atau penyelesaian resep (Apotek):
- **Visual:** Card modal di tengah dengan ikon sukses dan preview tunggal.
- **Preview:** Area preview dengan latar abu-abu yang menampilkan simulasi kertas thermal 80mm.
- **Aksi:** Tombol utama "Cetak Sekarang" (hitam) dan tombol tutup.

### Modal Konfirmasi Pembayaran (Dual-Preview)
Setelah konfirmasi pembayaran di Kasir:
- **Visual:** Card modal lebar (max-w-2xl) dengan dua kolom preview.
- **Kolom Kiri:** Preview Kwitansi Pembayaran (Rincian biaya & Total).
- **Kolom Kanan:** Preview Salinan Resep (jika ada) atau informasi kosong.
- **Aksi:** Tombol cetak mandiri untuk masing-masing dokumen.

## 6. Layout Per Halaman

### Dashboard `app/Views/dashboard/index.php`

```text
[Card hero monokrom: Dashboard KlinikKu + CTA Kunjungan Baru + CTA Laporan]
[Metric Card 1] [Metric Card 2] [Metric Card 3] [Metric Card 4]

[Card: Pasien Terbaru]
Tabel: No Antrean | Nama Pasien | Dokter | Layanan | Status | Jam Daftar

Sidebar kanan:
[Card: Ringkasan Antrean]
[Card: Aksi Cepat]
```

Dashboard memakai gaya monokrom shadcn: metric cards putih dengan ikon abu-abu, badge status netral, tombol utama hitam, dan tabel pasien terbaru yang padat.

Catatan route: `/dashboard` adalah halaman dashboard operasional yang dilindungi login. Route `/` adalah landing page publik untuk pengenalan KlinikKu.

### Pendaftaran `app/Views/pendaftaran/index.php` dan `create.php`

```text
[Hero/card monokrom: Pendaftaran Kunjungan]
[CTA Daftarkan Pasien Baru] [CTA Lihat Semua Pasien] [Nomor antrean berikutnya]

Layout /pendaftaran:
[Search pasien lama + jumlah hasil]
[List hasil pencarian pasien lama]
                                      [Panel sticky Buat Kunjungan]
                                      [Pasien dipilih]
                                      [Dokter, layanan, keluhan]
                                      [Buat Antrean Pemeriksaan]

Layout /pendaftaran/create:
[Back link + judul + info No. RM otomatis]
[Step 1 Identitas Pasien]
[Step 2 Kunjungan Pertama]
                                      [Panel Alur Setelah Simpan]
                                      [Catatan petugas]
```

Halaman pendaftaran memakai bentuk workflow front office dengan tema hitam-putih ala shadcn. `/pendaftaran` diprioritaskan untuk pasien lama: pencarian dan hasil pasien berada di kiri, sementara panel kunjungan berada di kanan dan sticky pada desktop. `/pendaftaran/create` memakai stepper visual 1-2 agar petugas mengisi identitas pasien dulu sebelum data kunjungan.

### Pasien `app/Views/pasien/index.php` dan `detail.php`

```text
[Card hero monokrom: Data Pasien + CTA Pasien Baru]
[Metric Card: Total Pasien] [Pasien Aktif] [Pasien Baru] [Tidak Aktif]
[Card toolbar: Search pasien]
[Tabel pasien]

Detail:
[Card hero: Nama pasien + nomor RM + status]
[Sidebar profil: avatar, kontak, golongan darah, alergi, aksi pasien]
[Card Informasi Pasien]
[Card Riwayat Kunjungan]
```

Halaman pasien memakai tema monokrom shadcn. `/pasien` berfungsi sebagai master data dengan metric cards, search toolbar, dan tabel pasien. `/pasien/detail/{id}` memakai layout dua kolom agar profil penting selalu terlihat di sidebar kiri dan riwayat kunjungan berada di area utama.

### Antrean `app/Views/antrean/index.php`

```text
[Card hero monokrom: Antrean Pemeriksaan + CTA Buka Pemeriksaan]
[Metric Card: Menunggu] [Dipanggil] [Sedang Diperiksa]
[Card tabel: Daftar Antrean Aktif + filter Dokter + filter Status]
                                      [Card Pasien Berikutnya]
                                      [Card Aksi Cepat]
```

Halaman antrean memakai tema monokrom shadcn. Fokus utamanya adalah nomor antrean, pasien, dokter, status, dan aksi berikutnya. Aksi utama seperti Panggil dan Mulai memakai tombol hitam, sedangkan aksi sekunder memakai tombol putih dengan border abu-abu.

### Pemeriksaan `app/Views/pemeriksaan/index.php` dan `detail.php`

```text
[Card hero monokrom: Pemeriksaan + CTA Lihat Antrean]
[Metric Card: Siap Diperiksa] [Dipanggil] [Sedang Diperiksa]
[Card daftar: Pasien Siap Diperiksa + search]

Detail:
[Card hero: Form Pemeriksaan + status]
[Section 1: Keluhan dan Tanda Vital]
[Section 2: Diagnosis dan Tindakan]
[Section 3: Resep Obat Opsional]
  - Dropdown Nama Obat
  - Dropdown Dosis yang mengikuti obat
  - Dropdown Aturan Pakai
  - Input Jumlah
                                      [Panel Konteks Pasien]
                                      [Panel Alur Setelah Simpan]
```

Halaman pemeriksaan memakai tema monokrom shadcn. `/pemeriksaan` berfungsi sebagai workspace dokter untuk memilih pasien, sedangkan `/pemeriksaan/detail/{id}` memakai form bertahap tiga section dan panel konteks pasien di kanan. Pada section resep, obat dipilih lewat dropdown. Obat yang sudah dipilih pada satu baris tidak boleh tampil lagi sebagai opsi aktif pada baris lain. Dropdown dosis harus berubah mengikuti nama dan satuan obat, misalnya tablet menampilkan opsi tablet/mg, kapsul menampilkan kapsul/mg, sirup atau botol menampilkan ml/sendok, dan sachet menampilkan sachet. Aturan pakai juga memakai dropdown agar instruksi obat konsisten.

### Apotek `app/Views/apotek/index.php` dan `detail.php`

```text
[Card hero monokrom: Resep Masuk + CTA Stok Obat]
[Metric Card: Resep Masuk] [Menunggu] [Disiapkan] [Selesai]
[Card Daftar Resep]
Toolbar: Semua | Menunggu | Disiapkan | Selesai
Kolom: No Antrean | Pasien | Dokter | Item | Status | Aksi

Detail:
[Card hero monokrom: Detail Resep + Status]
[Card Daftar Obat]
Kolom: Nama Obat | Dosis | Aturan Pakai | Jumlah | Subtotal
                                      [Panel Konteks Pasien]
                                      [Panel Proses Resep]
```

Apotek memakai tema monokrom shadcn. `/apotek` berfungsi sebagai workspace petugas apotek untuk memantau resep masuk, sedangkan `/apotek/detail/{id}` memakai layout dua kolom agar daftar obat tetap luas dan aksi proses resep berada di panel kanan.

### Pembayaran `app/Views/pembayaran/index.php` dan `detail.php`

```text
[Card hero monokrom: Pembayaran + CTA Lihat Laporan]
[Metric Card: Siap Bayar] [Total Tagihan] [Metode]
[Card Daftar Tagihan]
Kolom: No Antrean | Pasien | Dokter | Layanan | Tagihan | Status | Aksi

Detail:
[Card hero monokrom: Detail Tagihan + Status]
[Card Rincian Biaya]
                                      [Panel Konteks Kunjungan]
                                      [Panel Metode Pembayaran]
```

Pembayaran memakai tema monokrom shadcn. `/pembayaran` berfungsi sebagai workspace kasir dengan daftar tagihan terbuka, sedangkan `/pembayaran/detail/{id}` memakai layout dua kolom agar rincian biaya dan metode pembayaran mudah dipindai.

### Laporan `app/Views/laporan/index.php`

```text
[Card hero monokrom: Laporan Sederhana + CTA Export + CTA Dashboard]
[Panel Filter Periode: segmented cards Hari ini | 7 hari terakhir | 30 hari terakhir | Rentang tanggal]
[Jika Rentang tanggal dipilih: Dari Tanggal | Sampai Tanggal | Tampilkan]
[Metric Card: Total Pasien] [Total Kunjungan] [Total Pendapatan] [Rata-rata Per Hari]
[Card: Tabel Transaksi]                                      [Panel Komposisi Pembayaran]
                                                             [Panel Periode Aktif]
Kolom: No. | Tanggal | Nama Pasien | Total | Metode | Status
```

Laporan memakai tema monokrom shadcn: hero memakai band abu-abu halus, filter periode berbentuk segmented cards, metric cards putih dengan ikon abu-abu, tombol utama hitam, tabel transaksi dengan empty state, dan panel samping untuk komposisi pembayaran serta periode aktif. Pilihan periode wajib menyediakan Hari ini, 7 hari terakhir, 30 hari terakhir, dan Rentang tanggal. Field tanggal manual hanya ditampilkan saat Rentang tanggal dipilih.

### Dokter dan Obat

```text
Dokter:
[Card hero monokrom: Manajemen Dokter + CTA Tambah Dokter]
[Metric Card: Total Dokter] [Dokter Aktif] [Spesialisasi]
[Card Daftar Dokter]
[Modal Tambah/Edit Dokter: spesialisasi dari Pengaturan + jadwal praktik dari Pengaturan]

Obat:
[Card hero monokrom: Manajemen Obat + CTA Tambah Obat]
[Metric Card: Total Obat] [Stok Normal] [Perlu Restock]
[Card Daftar Obat + filter stok]
[Card Form Tambah/Edit Obat]

Pengaturan:
[Card hero monokrom: Pengaturan Klinik]
[Tab Navigation: Identitas Klinik | Spesialisasi Dokter | Template Jadwal | Peran & Izin | Reset Password]
[Panel Identitas Klinik: Form profil dan kontak klinik]
[Panel Spesialisasi Dokter: Daftar dan modal tambah/edit spesialisasi]
[Panel Template Jadwal Praktik: Daftar dan modal tambah/edit template]
[Panel Peran & Izin: Manajemen izin akses (RBAC) per peran]
[Panel Reset Password: Permintaan pending, form reset/tolak, dan riwayat reset terbaru]

Profil:
[Card hero monokrom: Profil Pengguna]
[Tab Navigation: Informasi Umum | Keamanan]
[Panel Informasi Umum: Form nama lengkap, info username, dan lencana peran aktif]
[Panel Keamanan: Form pembaruan kata sandi dengan validasi sandi saat ini]
```

Dokter, Obat, dan Pengaturan memakai tema monokrom shadcn. Ketiganya berupa master data berbasis SQLite dengan tabel, tombol aksi netral, dan form tambah/edit yang menyimpan perubahan melalui controller dan model. Modal dokter tidak boleh memakai daftar spesialisasi hardcoded; opsi spesialisasi dan jadwal praktik berasal dari modul Pengaturan. Tab Pengaturan harus memperbarui URL dengan query `?tab=...` saat aktif agar halaman dapat dibagikan dan tombol back/forward browser mengikuti tab.

## 7. Komponen UI

### Badge Status

| Status | Class |
|---|---|
| Menunggu | `inline-flex items-center rounded-full border border-yellow-200 bg-yellow-100 px-2.5 py-0.5 text-xs font-medium text-yellow-800` |
| Aktif / Dipanggil | `inline-flex items-center rounded-full border border-blue-200 bg-blue-100 px-2.5 py-0.5 text-xs font-medium text-blue-800` |
| Selesai / Lunas | `inline-flex items-center rounded-full border border-green-200 bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-800` |
| Dibatalkan / Habis | `inline-flex items-center rounded-full border border-red-200 bg-red-100 px-2.5 py-0.5 text-xs font-medium text-red-800` |
| Apotek | `inline-flex items-center rounded-full border border-violet-200 bg-violet-100 px-2.5 py-0.5 text-xs font-medium text-violet-800` |
| Kasir | `inline-flex items-center rounded-full border border-orange-200 bg-orange-100 px-2.5 py-0.5 text-xs font-medium text-orange-800` |

### Tombol

| Jenis | Class | Contoh |
|---|---|---|
| Primary | `inline-flex items-center rounded-md bg-gray-950 px-4 py-2 text-sm font-medium text-white hover:bg-gray-800` | Simpan |
| Secondary | `inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50` | Kembali |
| Danger | `inline-flex items-center rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700` | Batalkan |

### Card

```html
<div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
  <h2 class="mb-4 text-base font-semibold text-gray-900">Judul Card</h2>
  <div class="text-sm text-gray-700">Isi card</div>
</div>
```

### Tabel

```html
<table class="w-full border-collapse">
  <thead class="bg-gray-50">
    <tr>
      <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Nama</th>
    </tr>
  </thead>
  <tbody>
    <tr class="border-b border-gray-100 hover:bg-gray-50">
      <td class="px-4 py-3 text-sm text-gray-700">Budi Santoso</td>
    </tr>
  </tbody>
</table>
```

### Form

```html
<label class="mb-1 block text-sm font-medium text-gray-700">
  Nama Lengkap <span class="text-red-600">*</span>
</label>
<input class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-gray-950">
<p class="mt-1 text-sm text-red-600">Nama lengkap wajib diisi.</p>
```

## 8. Empty, Loading, dan Error State

| State | Tampilan | Contoh Teks |
|---|---|---|
| Empty | Card putih dengan ikon sederhana atau teks muted. | Belum ada pasien yang menunggu pemeriksaan. |
| Loading | Skeleton bar abu-abu atau teks `Memuat data...`. | Memuat daftar resep... |
| Error | Alert merah muda dengan border merah. | Data gagal dimuat. Silakan coba lagi. |

Empty state harus menyarankan aksi berikutnya jika relevan. Contoh di halaman Pendaftaran: "Belum ada hasil pencarian. Coba gunakan nama atau nomor rekam medis lain."

## 9. Format Data

| Jenis | Format UI | Contoh |
|---|---|---|
| Tanggal panjang | `dddd, DD MMMM YYYY` | Senin, 01 Januari 2025 |
| Tanggal pendek | `DD MMM YYYY` | 01 Jan 2025 |
| Tanggal waktu | `DD MMM YYYY, HH:mm` | 01 Jan 2025, 09:30 |
| Mata uang | `Rp #.###` | Rp 50.000 |
| Nomor antrean | Huruf + 3 digit | A001 |
| Nomor rekam medis | `RM-YYYY-XXX` | RM-2025-001 |
