# Breakdown Task Pengembangan KlinikKu

## Task 01: Setup Struktur Dasar CodeIgniter 4

**Tujuan:**
Menyiapkan fondasi project agar semua developer bekerja pada struktur folder yang sama.

**Estimasi Waktu:** 2 jam

**Prasyarat:** Tidak ada

**File yang Dibuat/Diubah:**
- `app/Config/Routes.php`
- `app/Controllers/Dashboard.php`
- `app/Views/layouts/main.php`
- `app/Views/layouts/header.php`
- `app/Views/layouts/sidebar.php`
- `public/assets/css/custom.css`
- `public/assets/js/app.js`

**Langkah Pengerjaan:**
1. Pastikan project berjalan sebagai aplikasi CodeIgniter 4.
2. Tambahkan TailwindCSS Play CDN di layout `app/Views/layouts/main.php`.
3. Tambahkan Boxicons CSS CDN di layout `app/Views/layouts/main.php`.
4. Buat layout utama berisi header, sidebar, dan area konten.
5. Susun layout sebagai sidebar full-height di kiri dan wrapper konten di kanan.
6. Letakkan header di dalam wrapper konten kanan, bukan full width.
7. Tempatkan logo/brand KlinikKu di bagian atas sidebar.
8. Kelompokkan menu sidebar menjadi Ringkasan, Pasien, Pelayanan, Farmasi, Transaksi, dan Sistem.
9. Tambahkan ikon Boxicons pada setiap menu sidebar.
10. Gunakan gaya sidebar monokrom ala shadcn: item rounded-xl, ikon di dalam kotak kecil, label menu bersih (tanpa role), active state hitam, and indikator aktif.
11. Pastikan shell global memakai `overflow-x-hidden`, `max-w-full`, dan `min-w-0` agar body tidak horizontal scroll di mobile.
12. Buat route `/` dan `/dashboard`.
13. Buat controller `Dashboard.php` dengan method `index`.
14. Buat view dashboard kosong sementara untuk menguji layout.

**Acceptance Criteria:**
- [x] URL `/` dapat dibuka.
- [x] URL `/dashboard` dapat dibuka.
- [x] Header, sidebar, dan area konten terlihat.
- [x] Sidebar memenuhi tinggi layar dari atas ke bawah.
- [x] Header hanya tampil pada area konten kanan, bukan full width.
- [x] Logo KlinikKu tampil di sidebar, bukan di header.
- [x] Menu sidebar berkelompok sesuai fungsi.
- [x] Setiap menu sidebar memiliki ikon Boxicons.
- [x] Sidebar memakai tema monokrom ala shadcn tanpa aksen biru.
- [x] Sidebar tidak menampilkan panel status/role tambahan; menu bersih dan difilter berdasarkan permission session.
- [x] Viewport mobile 375px tidak memiliki horizontal scroll pada body.
- [x] Tidak ada error PHP.

**Catatan untuk Junior Developer:**
Jangan mulai membuat halaman lain sebelum layout utama stabil, karena semua halaman akan memakai layout yang sama.

## Task 02: Membuat Seed Data Awal

**Tujuan:**
Menyiapkan data contoh agar semua halaman bisa didemonstrasikan setelah database SQLite aktif.

**Estimasi Waktu:** 3 jam

**Prasyarat:** Task 01

**File yang Dibuat/Diubah:**
- `app/Helpers/dummy_data_helper.php`
- `app/Database/Seeds/MainSeeder.php`

**Langkah Pengerjaan:**
1. Buat data pasien minimal 10 item.
2. Buat data dokter minimal 3 item.
3. Buat data kunjungan minimal 8 item dengan semua status kunjungan.
4. Buat data obat minimal 10 item dengan stok normal, hampir habis, dan habis.
5. Buat data resep dan pembayaran untuk mendukung halaman apotek dan kasir.
6. Pastikan ID antar data saling cocok, misalnya `patient_id` pada visits mengarah ke pasien yang ada.

**Acceptance Criteria:**
- [x] Seed data pasien minimal 10.
- [x] Seed data dokter minimal 3.
- [x] Seed data kunjungan mencakup semua status utama.
- [x] Seed data obat mencakup stok normal, hampir habis, dan habis.
- [x] Tidak ada referensi ID yang kosong atau tidak cocok.

**Catatan untuk Junior Developer:**
Helper data contoh hanya boleh menjadi referensi historis; controller operasional membaca data dari model/database.

## Task 03: Komponen UI Dasar

**Tujuan:**
Membuat pola komponen konsisten untuk badge, tombol, card, tabel, form, empty state, dan alert.

**Estimasi Waktu:** 3 jam

**Prasyarat:** Task 01

**File yang Dibuat/Diubah:**
- `app/Views/layouts/main.php`
- `public/assets/css/custom.css`
- view halaman yang membutuhkan contoh komponen

**Langkah Pengerjaan:**
1. Tentukan class Tailwind untuk tombol primary, secondary, dan danger.
2. Tentukan class badge untuk semua status.
3. Buat contoh card dan tabel di dashboard.
4. Buat pola form field dengan label, input, required marker, dan error text.
5. Gunakan style yang sama di halaman berikutnya.

**Acceptance Criteria:**
- [x] Badge status punya warna sesuai makna.
- [x] Tombol utama dan sekunder konsisten.
- [x] Tabel memakai header, row hover, dan padding konsisten.
- [x] Form field punya label dan focus state.

**Catatan untuk Junior Developer:**
Jika class Tailwind panjang, boleh buat helper kecil di PHP untuk status badge. Jangan menulis warna badge berbeda-beda secara acak di tiap halaman.

## Task 04: Dashboard

**Tujuan:**
Memberikan gambaran kondisi klinik hari ini.

**Estimasi Waktu:** 3 jam

**Prasyarat:** Task 02 dan Task 03

**File yang Dibuat/Diubah:**
- `app/Controllers/Dashboard.php`
- `app/Views/dashboard/index.php`

**Langkah Pengerjaan:**
1. Ambil data kunjungan, pembayaran, pasien, dan dokter dari model.
2. Hitung total pasien hari ini.
3. Hitung total antrean aktif selain `completed` dan `cancelled`.
4. Hitung pemeriksaan selesai hari ini.
5. Hitung pendapatan hari ini dari pembayaran `paid`.
6. Tampilkan hero card monokrom dengan CTA Kunjungan Baru dan Laporan.
7. Tampilkan metric cards dengan ikon netral.
8. Tampilkan tabel pasien terbaru.
9. Tampilkan ringkasan antrean dan aksi cepat di panel kanan.

**Acceptance Criteria:**
- [x] 4 stat cards tampil.
- [x] Tabel pasien terbaru tampil.
- [x] Status tampil dengan badge.
- [x] Angka rupiah diformat seperti `Rp 50.000`.
- [x] Dashboard memakai tema monokrom ala shadcn tanpa aksen biru.

**Catatan untuk Junior Developer:**
Dashboard memakai hasil hitung dari database. Jangan hardcode angka stat jika datanya sudah tersedia.

## Task 05: Pendaftaran Pasien dan Kunjungan

**Tujuan:**
Membuat titik awal alur klinik dari pasien datang sampai masuk antrean dokter.

**Estimasi Waktu:** 5 jam

**Prasyarat:** Task 02 dan Task 03

**File yang Dibuat/Diubah:**
- `app/Controllers/Pendaftaran.php`
- `app/Views/pendaftaran/index.php`
- `app/Views/pendaftaran/create.php`
- `app/Config/Routes.php`

**Langkah Pengerjaan:**
1. Tambahkan route pendaftaran sesuai `requirement.md`.
2. Buat hero pendaftaran dengan CTA pasien baru dan nomor antrean berikutnya.
3. Buat area pencarian pasien lama dan list hasil pencarian.
4. Buat panel sticky Buat Kunjungan di sisi kanan untuk desktop.
5. Buat form pasien baru dengan stepper visual Identitas Pasien dan Kunjungan Pertama.
6. Tambahkan field identitas dasar, alergi, dokter, layanan, dan keluhan awal.
7. Simulasikan nomor antrean otomatis, contoh `A001`.
8. Setelah submit, redirect ke `/antrean` dengan flash message.

**Acceptance Criteria:**
- [x] `/pendaftaran` dapat dibuka.
- [x] `/pendaftaran/create` dapat dibuka.
- [x] Pasien lama ditangani melalui pencarian dan panel sticky Buat Kunjungan.
- [x] Form pasien baru memakai stepper visual Identitas Pasien dan Kunjungan Pertama.
- [x] Halaman pendaftaran memakai tema hitam-putih ala shadcn, bukan hero berwarna biru.
- [x] Pilihan dokter memakai data dokter aktif dari database.
- [x] Kirim form membuat pasien/kunjungan/antrean tanpa error.

**Catatan untuk Junior Developer:**
Karena database sudah aktif, aksi store wajib memakai model dan melakukan redirect dengan flash message.

## Task 06: Data Pasien dan Detail Riwayat

**Tujuan:**
Menampilkan daftar pasien dan informasi riwayatnya agar petugas punya konteks sebelum pelayanan.

**Estimasi Waktu:** 4 jam

**Prasyarat:** Task 02 dan Task 03

**File yang Dibuat/Diubah:**
- `app/Controllers/Pasien.php`
- `app/Views/pasien/index.php`
- `app/Views/pasien/detail.php`
- `app/Config/Routes.php`

**Langkah Pengerjaan:**
1. Tambahkan route pasien.
2. Buat hero card monokrom dengan CTA Pasien Baru.
3. Tampilkan metric cards ringkas untuk total pasien, aktif, baru, dan tidak aktif.
4. Tambahkan search toolbar dan tabel semua pasien.
5. Buat halaman detail pasien dengan layout dua kolom.
6. Tampilkan profil pasien, aksi pasien, informasi identitas, dan riwayat kunjungan berdasarkan `patient_id`.

**Acceptance Criteria:**
- [x] `/pasien` menampilkan minimal 10 pasien.
- [x] `/pasien/detail/{id}` menampilkan profil pasien.
- [x] Riwayat kunjungan tampil jika ada.
- [x] Empty state tampil jika pasien tidak punya riwayat.
- [x] Halaman pasien memakai tema monokrom ala shadcn tanpa aksen biru.

**Catatan untuk Junior Developer:**
Gunakan `esc()` saat menampilkan nama, alamat, dan catatan pasien.

## Task 07: Antrean Pemeriksaan

**Tujuan:**
Membantu dokter melihat pasien yang menunggu dan mengubah status antrean secara visual.

**Estimasi Waktu:** 4 jam

**Prasyarat:** Task 02 dan Task 03

**File yang Dibuat/Diubah:**
- `app/Controllers/Antrean.php`
- `app/Views/antrean/index.php`
- `app/Config/Routes.php`

**Langkah Pengerjaan:**
1. Tambahkan route antrean.
2. Tampilkan hero card monokrom dengan CTA Buka Pemeriksaan.
3. Tampilkan metric cards untuk Menunggu, Dipanggil, dan Sedang Diperiksa.
4. Tampilkan kunjungan dengan status `waiting_exam`, `called`, dan `in_examination`.
5. Tambahkan filter toolbar visual untuk dokter dan status.
6. Tampilkan nomor antrean, pasien, dokter, layanan, status, dan aksi dalam tabel.
7. Buat panel Pasien Berikutnya dan Aksi Cepat.
8. Buat tombol Panggil untuk status `waiting_exam`.
9. Buat tombol Mulai Pemeriksaan untuk status `called`.
10. Aksi POST memperbarui status melalui model lalu redirect dengan flash message.

**Acceptance Criteria:**
- [x] `/antrean` menampilkan antrean aktif.
- [x] Tombol Panggil hanya relevan untuk pasien menunggu.
- [x] Tombol Mulai Pemeriksaan hanya relevan untuk pasien dipanggil.
- [x] Status memakai badge yang benar.
- [x] Halaman antrean memakai tema monokrom ala shadcn tanpa aksen biru.

**Catatan untuk Junior Developer:**
Perubahan status dilakukan lewat model, bukan langsung dari view.

## Task 08: Pemeriksaan Dokter

**Tujuan:**
Mencatat hasil pemeriksaan dasar dan menentukan alur pasien berikutnya.

**Estimasi Waktu:** 6 jam

**Prasyarat:** Task 07

**File yang Dibuat/Diubah:**
- `app/Controllers/Pemeriksaan.php`
- `app/Views/pemeriksaan/index.php`
- `app/Views/pemeriksaan/detail.php`
- `app/Config/Routes.php`

**Langkah Pengerjaan:**
1. Tambahkan route pemeriksaan.
2. Buat hero card monokrom dengan CTA Lihat Antrean.
3. Tampilkan metric cards untuk Siap Diperiksa, Dipanggil, dan Sedang Diperiksa.
4. Tampilkan pasien dengan status `called` dan `in_examination`.
5. Buat daftar pasien siap diperiksa dengan search visual.
6. Buat form detail pemeriksaan tiga section: Keluhan dan Tanda Vital, Diagnosis dan Tindakan, Resep Obat Opsional.
7. Tambahkan panel Konteks Pasien dan Alur Setelah Simpan di sisi kanan.
8. Pada section resep, gunakan dropdown obat agar opsi yang sudah dipilih di satu baris tidak tampil lagi pada baris lain.
9. Buat dropdown dosis yang opsinya mengikuti nama dan satuan obat.
10. Ubah aturan pakai menjadi dropdown pilihan standar.
11. Simulasikan submit: jika resep ada, arahkan ke apotek; jika tidak, arahkan ke pembayaran.

**Acceptance Criteria:**
- [x] `/pemeriksaan` menampilkan pasien siap diperiksa.
- [x] `/pemeriksaan/detail/{id}` menampilkan form lengkap.
- [x] Field diagnosis wajib terlihat.
- [x] Section resep dapat diisi lebih dari satu obat secara visual atau minimal beberapa baris input.
- [x] Dropdown obat resep mencegah pilihan obat duplikat antarbaris.
- [x] Dropdown dosis resep berubah sesuai jenis/satuan obat yang dipilih.
- [x] Aturan pakai resep memakai dropdown pilihan standar.
- [x] Halaman pemeriksaan memakai tema monokrom ala shadcn tanpa aksen biru.

**Catatan untuk Junior Developer:**
Jangan membuat form terlalu panjang tanpa section. Pisahkan menjadi info pasien, tanda vital, diagnosis, dan resep.

## Task 09: Apotek

**Tujuan:**
Memproses resep setelah dokter selesai memeriksa pasien.

**Estimasi Waktu:** 4 jam

**Prasyarat:** Task 08

**File yang Dibuat/Diubah:**
- `app/Controllers/Apotek.php`
- `app/Views/apotek/index.php`
- `app/Views/apotek/detail.php`
- `app/Config/Routes.php`

**Langkah Pengerjaan:**
1. Tambahkan route apotek.
2. Tampilkan hero card monokrom dengan CTA Stok Obat.
3. Tampilkan metric cards untuk Resep Masuk, Menunggu, Disiapkan, dan Selesai.
4. Buat toolbar filter status: Semua, Menunggu, Disiapkan, dan Selesai.
5. Tampilkan tabel resep berisi no antrean, pasien, dokter, jumlah item, status, dan aksi Detail.
6. Buat detail resep berisi daftar obat dengan dosis, aturan pakai, jumlah, harga satuan, dan subtotal.
7. Buat panel kanan untuk konteks pasien dan proses resep.
8. Tambahkan tombol Tandai Sedang Disiapkan.
9. Tambahkan tombol Selesaikan Resep.
10. Simulasikan redirect ke pembayaran setelah resep selesai.

**Acceptance Criteria:**
- [x] `/apotek` menampilkan daftar resep.
- [x] Filter status terlihat.
- [x] Detail resep menampilkan item obat, dosis, aturan pakai, dan jumlah.
- [x] Aksi status tidak error.
- [x] Halaman apotek memakai tema monokrom ala shadcn tanpa aksen biru.
- [x] Detail resep memakai layout dua kolom pada desktop dan tetap nyaman di mobile.

**Catatan untuk Junior Developer:**
Halaman apotek tidak boleh mengedit diagnosis dokter. Apotek hanya memproses resep.

## Task 10: Pembayaran

**Tujuan:**
Menutup alur kunjungan dengan tagihan dan status pembayaran.

**Estimasi Waktu:** 5 jam

**Prasyarat:** Task 08 dan Task 09

**File yang Dibuat/Diubah:**
- `app/Controllers/Pembayaran.php`
- `app/Views/pembayaran/index.php`
- `app/Views/pembayaran/detail.php`
- `app/Config/Routes.php`

**Langkah Pengerjaan:**
1. Tambahkan route pembayaran.
2. Buat hero card monokrom dengan CTA Lihat Laporan.
3. Tampilkan metric cards untuk Siap Bayar, Total Tagihan, dan Metode.
4. Tampilkan pasien dengan status `waiting_payment` pada tabel daftar tagihan.
5. Buat detail tagihan dua kolom: rincian biaya di area utama, konteks kunjungan dan metode pembayaran di panel kanan.
6. Rincian biaya wajib mencakup konsultasi, tindakan, obat, subtotal, diskon, dan total.
7. Tambahkan pilihan metode pembayaran.
8. Simulasikan konfirmasi pembayaran.

**Acceptance Criteria:**
- [x] `/pembayaran` menampilkan pasien siap bayar.
- [x] Detail tagihan memakai format rupiah.
- [x] Metode pembayaran tersedia: Cash, QRIS, Transfer Bank.
- [x] Konfirmasi pembayaran redirect dengan flash message sukses.
- [x] Halaman pembayaran memakai tema monokrom ala shadcn tanpa aksen biru.

**Catatan untuk Junior Developer:**
Total harus dihitung dari komponen biaya. Jangan hanya menampilkan angka total tanpa rincian.

## Task 11: Laporan Sederhana

**Tujuan:**
Memberikan ringkasan operasional kepada owner.

**Estimasi Waktu:** 4 jam

**Prasyarat:** Task 10

**File yang Dibuat/Diubah:**
- `app/Controllers/Laporan.php`
- `app/Views/laporan/index.php`
- `app/Config/Routes.php`

**Langkah Pengerjaan:**
1. Tambahkan route laporan.
2. Buat hero card monokrom dengan CTA Export dan Dashboard.
3. Buat toolbar filter periode dengan pilihan Hari ini, 7 hari terakhir, 30 hari terakhir, dan Rentang tanggal.
4. Tampilkan field tanggal dari dan sampai hanya saat Rentang tanggal dipilih.
5. Tampilkan stat total pasien, total kunjungan, total pendapatan, rata-rata pendapatan per hari sebagai metric cards.
6. Tampilkan tabel transaksi dengan badge status netral.
7. Tambahkan panel komposisi pembayaran dan periode aktif.
8. Tambahkan empty state saat tidak ada transaksi pada periode yang dipilih.

**Acceptance Criteria:**
- [x] `/laporan` dapat dibuka.
- [x] Filter periode tersedia untuk Hari ini, 7 hari terakhir, 30 hari terakhir, dan Rentang tanggal.
- [x] Field tanggal manual hanya dipakai untuk Rentang tanggal.
- [x] Stat summary tampil.
- [x] Tabel transaksi tampil dengan status pembayaran.
- [x] Panel komposisi pembayaran dan periode aktif tampil.
- [x] Empty state transaksi tersedia.
- [x] Laporan memakai tema monokrom ala shadcn tanpa aksen biru.

**Catatan untuk Junior Developer:**
Laporan MVP cukup tampil di halaman web. Jangan membuat export Excel atau PDF.

## Task 12: Manajemen Dokter (Selesai)
## Task 13: Manajemen Obat (Selesai)
## Task 16: Manajemen User & Role (Selesai)

**Tujuan:**
Menyediakan kendali akses bagi Owner untuk mengelola staf dan hak akses dinamis berbasis izin (Permission-based RBAC).

**Acceptance Criteria:**
- [x] `/user` dapat dibuka oleh owner.
- [x] Mendukung Multi-role (checkbox) dengan data peran dinamis dari database.
- [x] Sinkronisasi otomatis dengan tabel `doctors`.
- [x] Validasi username unik dan panjang password.
- [x] Izin akses (Permissions) dimuat ke session untuk performa tinggi.

## Task 17: Cetak Struk, Resep, & Kwitansi (Selesai)

**Tujuan:**
Memberikan bukti fisik layanan dan instruksi obat bagi pasien di setiap titik alur (Pendaftaran, Apotek, Kasir).

**Acceptance Criteria:**
- [x] Modal konfirmasi cetak muncul otomatis setelah store/update data sukses.
- [x] Preview struk tampil dengan format thermal 80mm di dalam modal.
- [x] Dukungan cetak langsung (iframe print) tanpa pindah halaman.
- [x] Dual-preview di modul Kasir (Kwitansi + Salinan Resep).


## Task 18: Personalisasi Dashboard & Antrean (Selesai)

**Tujuan:**
Memastikan privasi dan fokus kerja setiap dokter.

**Acceptance Criteria:**
- [x] Dokter hanya melihat pasien/antrean miliknya.
- [x] Dashboard menampilkan statistik personal untuk role dokter.
- [x] Admin dapat melihat list antrean tetapi tanpa akses pemeriksaan.

## Task 19: Optimasi Query, Index, dan Pagination (Selesai)

**Tujuan:**
Meningkatkan performa halaman utama agar tetap nyaman saat data mulai bertambah.

**File yang Dibuat/Diubah:**
- `app/Database/Migrations/2026-06-01-000002_AddPerformanceIndexes.php`
- `app/Controllers/Apotek.php`
- `app/Controllers/Dashboard.php`
- `app/Controllers/Laporan.php`
- `app/Controllers/Pasien.php`
- `app/Controllers/Dokter.php`
- `app/Controllers/Obat.php`
- `app/Views/pasien/index.php`
- `app/Views/dokter/index.php`
- `app/Views/obat/index.php`
- `app/Views/laporan/index.php`

**Langkah Pengerjaan:**
1. Tambahkan index database untuk kolom join, status, dan tanggal utama.
2. Hilangkan pola N+1 pada daftar resep Apotek dengan bulk load item resep.
3. Tambahkan pagination pada Pasien, Dokter, Obat, dan Laporan.
4. Hitung summary Dashboard memakai query agregat database.
5. Hitung summary Laporan memakai query agregat database sesuai periode.
6. Pastikan view menerima data siap tampil tanpa query database langsung.

**Acceptance Criteria:**
- [x] Tersedia migration index performa.
- [x] Apotek tidak mengambil item resep satu per satu di loop.
- [x] Pasien, Dokter, Obat, dan Laporan memakai pagination.
- [x] Dashboard memakai query `COUNT`/`SUM` untuk summary.
- [x] Laporan memakai query `COUNT`/`SUM` untuk summary dan komposisi pembayaran.
- [x] View list tidak melakukan query database langsung untuk summary.

## Task 20: Modul Pengaturan Master (Selesai)

**Tujuan:**
Membuat identitas klinik, spesialisasi dokter, dan template jadwal praktik dapat dikelola manual oleh Owner.

**File yang Dibuat/Diubah:**
- `app/Database/Migrations/2026-06-01-000003_CreateSettingTables.php`
- `app/Database/Migrations/2026-05-31-150524_CreateSettingsTable.php`
- `app/Models/DoctorSpecialtyModel.php`
- `app/Models/PracticeScheduleModel.php`
- `app/Models/SettingModel.php`
- `app/Controllers/Pengaturan.php`
- `app/Views/pengaturan/index.php`
- `app/Controllers/Dokter.php`
- `app/Views/dokter/index.php`
- `app/Config/Routes.php`
- `app/Views/layouts/sidebar.php`

**Langkah Pengerjaan:**
1. Buat tabel `settings` untuk identitas klinik (nama, alamat, telp, dll).
2. Buat tabel `doctor_specialties` untuk master spesialisasi dokter.
3. Buat tabel `practice_schedules` untuk template jadwal praktik.
4. Isi data awal melalui migration.
5. Buat halaman `/pengaturan` khusus owner.
6. Tambahkan form Identitas Klinik untuk mengatur informasi operasional.
7. Tambahkan form tambah/edit dan aksi aktif/nonaktif untuk spesialisasi.
8. Tambahkan form tambah/edit dan aksi aktif/nonaktif untuk jadwal praktik.
9. Ubah modal dokter agar spesialisasi dan jadwal praktik mengambil data aktif dari database.
10. Tambahkan menu Pengaturan pada grup Sistem di sidebar.

**Acceptance Criteria:**
- [x] Owner dapat membuka `/pengaturan`.
- [x] Owner dapat mengelola Identitas Klinik (Nama, Alamat, Telp, Pesan Struk).
- [x] Owner dapat mengelola spesialisasi dokter.
- [x] Owner dapat mengelola template jadwal praktik.
- [x] Modal tambah/edit dokter tidak lagi memakai daftar spesialisasi hardcoded.
- [x] Modal tambah/edit dokter memakai dropdown jadwal praktik dari database.

## Task 21: Modul Reset Kata Sandi (Selesai, Terverifikasi)

**Tujuan:**
Membuat link `Lupa Sandi?` pada halaman login benar-benar berfungsi tanpa membuka celah reset otomatis dari halaman publik.

**File yang Dibuat/Diubah:**
- `app/Database/Migrations/2026-06-01-000004_CreatePasswordResetRequestsTable.php`
- `app/Models/PasswordResetRequestModel.php`
- `app/Controllers/Auth.php`
- `app/Controllers/Pengaturan.php`
- `app/Views/auth/reset_password.php`
- `app/Views/pengaturan/index.php`
- `app/Views/pengaturan/tabs/reset_password.php`
- `app/Views/auth/login.php`
- `app/Views/panduan_pengguna.php`
- `app/Config/Routes.php`
- `app/Config/Filters.php`

**Langkah Pengerjaan:**
1. Tambahkan tabel `password_reset_requests`.
2. Buat halaman publik `/reset-password` untuk mengirim permintaan reset.
3. Sambungkan link `Lupa Sandi?` di halaman login.
4. Tampilkan permintaan pending pada tab `Reset Password` di modul Pengaturan.
5. Owner dapat memilih reset ke password default `username123`, membuat kata sandi baru manual, atau menolak permintaan.
6. Update panduan pengguna dan dokumentasi teknis.

**Acceptance Criteria:**
- [x] `/reset-password` dapat dibuka tanpa login.
- [x] Permintaan reset tersimpan ke tabel `password_reset_requests`.
- [x] Owner melihat permintaan pending di `/pengaturan?tab=reset-password`.
- [x] Owner dapat mereset kata sandi ke password default `username123` atau kata sandi manual.
- [x] Field password manual memiliki ikon mata untuk melihat/menyembunyikan input.
- [x] Status permintaan berubah menjadi `completed` setelah reset.
- [x] Akun yang direset dapat login memakai kata sandi baru.
- [x] Panduan pengguna menjelaskan flow reset kata sandi.

## Task 22: Notifikasi Header Realtime Ringan (Selesai, Terverifikasi)

**Tujuan:**
Memanfaatkan ikon notifikasi di header untuk memberi tahu owner ketika ada pekerjaan yang perlu diproses, seperti permintaan reset kata sandi.

**File yang Dibuat/Diubah:**
- `app/Controllers/Notifications.php`
- `app/Config/Routes.php`
- `app/Views/layouts/header.php`
- `public/assets/js/app.js`

**Langkah Pengerjaan:**
1. Buat endpoint `/notifications` yang mengembalikan JSON.
2. Tampilkan badge angka pada ikon bell saat ada notifikasi.
3. Buat dropdown notifikasi berisi daftar pending request.
4. Polling endpoint setiap 20 detik dari `public/assets/js/app.js`.
5. Batasi notifikasi reset kata sandi hanya untuk owner/user dengan permission `user`.

**Acceptance Criteria:**
- [x] Header memiliki dropdown notifikasi.
- [x] Badge muncul saat ada pending reset request.
- [x] Dropdown menampilkan pesan reset kata sandi dan link ke `/pengaturan?tab=reset-password`.
- [x] Endpoint `/notifications` dilindungi auth.
- [x] Polling berjalan tanpa mengganggu UI utama.

## Task 23: Pembatalan Request Reset dari Profil (Selesai, Terverifikasi)

**Tujuan:**
Memungkinkan user membatalkan permintaan reset kata sandi jika sudah ingat password dan berhasil login kembali.

**File yang Dibuat/Diubah:**
- `app/Controllers/Profil.php`
- `app/Config/Routes.php`
- `app/Views/profil/index.php`
- `app/Controllers/Notifications.php`
- `app/Controllers/Pengaturan.php`
- `app/Views/pengaturan/tabs/reset_password.php`

**Acceptance Criteria:**
- [x] Profil menampilkan info jika akun memiliki request reset pending.
- [x] User dapat membatalkan request reset dari Profil.
- [x] Status request berubah menjadi `canceled`.
- [x] Owner mendapat notifikasi request reset dibatalkan.
- [x] Tab Reset Password di Pengaturan menampilkan riwayat reset terbaru termasuk status dibatalkan.

## Task 24: Pemisahan Manajemen User dan Reset Password (Selesai, Terverifikasi)

**Tujuan:**
Memisahkan tanggung jawab halaman agar `/user` fokus pada manajemen akun staf, sementara reset kata sandi berada di konteks Pengaturan.

**File yang Dibuat/Diubah:**
- `app/Controllers/User.php`
- `app/Controllers/Pengaturan.php`
- `app/Config/Routes.php`
- `app/Views/user/index.php`
- `app/Views/pengaturan/index.php`
- `app/Views/pengaturan/tabs/reset_password.php`
- `app/Views/layouts/header.php`
- `app/Controllers/Notifications.php`
- `app/Views/panduan_pengguna.php`

**Acceptance Criteria:**
- [x] `/user` hanya menampilkan manajemen pengguna dan role.
- [x] Reset password tersedia sebagai tab `Reset Password` pada `/pengaturan`.
- [x] URL berubah sesuai tab aktif, misalnya `/pengaturan?tab=reset-password`.
- [x] Browser back/forward mengikuti tab Pengaturan yang aktif.
- [x] Form reset/tolak memakai route `/pengaturan/reset-password-request/...`.
- [x] Notifikasi reset mengarah ke `/pengaturan?tab=reset-password`.

## Task 25: Redesign Login Monokrom (Selesai, Terverifikasi)

**Tujuan:**
Merapikan halaman login agar konsisten hitam-putih, tidak redundant, dan tetap mempertahankan fungsi autentikasi.

**File yang Dibuat/Diubah:**
- `app/Views/auth/login.php`

**Acceptance Criteria:**
- [x] Form login tetap memakai `POST /login` dan CSRF.
- [x] Link `Lupa sandi?` tetap mengarah ke `/reset-password`.
- [x] Toggle lihat/sembunyikan password tetap berjalan.
- [x] Tema login hitam-putih/grayscale tanpa aksen warna dekoratif.
- [x] Hanya ada satu link `Panduan Pengguna`, ditempatkan di bawah form.
- [x] Link bantuan teknis, link panduan di header, dan footer redundant dihapus.

## Task 14: SQLite Migration dan Model (Selesai, Terverifikasi)

**Tujuan:**
Menyiapkan struktur database SQLite dan model untuk sumber data utama aplikasi.

**Estimasi Waktu:** 6 jam

**Prasyarat:** Task 01 sampai Task 13 selesai secara tampilan

**File yang Dibuat/Diubah:**
- `app/Config/Database.php`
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

**Langkah Pengerjaan:**
1. Aktifkan konfigurasi SQLite di `app/Config/Database.php`.
2. Buat file `writable/database.sqlite`.
3. Buat migration per tabel sesuai skema di `requirement.md`.
4. Buat model untuk setiap tabel utama.
5. Jalankan migration.
6. Pastikan tidak ada error koneksi.

**Acceptance Criteria:**
- [x] Database SQLite berada di `writable/database.sqlite`.
- [x] Semua tabel utama berhasil dibuat.
- [x] Setiap tabel utama memiliki file migration terpisah.
- [x] Model memiliki `$table`, `$primaryKey`, dan `$allowedFields`.
- [x] Aplikasi tetap dapat dibuka setelah migration.
- [x] Tabel `doctors` memiliki `user_id` untuk relasi akun dokter.
- [x] Index performa tersedia untuk kolom join, status, dan tanggal utama.
- [x] Tabel pengaturan `doctor_specialties` dan `practice_schedules` tersedia.

**Catatan untuk Junior Developer:**
Task ini dilakukan setelah tampilan MVP stabil. Jangan mencampur pekerjaan migration dengan pembuatan halaman awal agar debugging lebih mudah.

## Task 15: QA, Responsif, dan Konsistensi (Selesai, Terverifikasi)

**Tujuan:**
Memastikan MVP rapi, konsisten, dan siap didemonstrasikan.

**Estimasi Waktu:** 5 jam

**Prasyarat:** Task 01 sampai Task 13

**File yang Dibuat/Diubah:**
- Semua view yang perlu perbaikan tampilan
- `public/assets/css/custom.css`
- `public/assets/js/app.js`
- `task.md`

**Langkah Pengerjaan:**
1. Buka semua route utama satu per satu.
2. Periksa badge status dan warna.
3. Periksa format tanggal dan rupiah.
4. Periksa layout desktop, tablet, dan mobile 375px.
5. Periksa empty state.
6. Periksa bahwa semua teks UI berbahasa Indonesia.
7. Catat bug dan perbaiki sebelum submit.
8. Jalankan lint PHP, status migration, route smoke per role, dan alur end-to-end pendaftaran sampai pembayaran.

**Acceptance Criteria:**
- [x] Semua route utama dapat dibuka.
- [x] Tidak ada error PHP di halaman.
- [x] Tidak ada teks tombol utama berbahasa Inggris.
- [x] Layout tidak overflow horizontal di tablet dan mobile 375px.
- [x] Alur demo pendaftaran sampai pembayaran teruji via HTTP dan status database berakhir `completed/paid`.

**Status QA Terakhir - 1 Juni 2026:**
- [x] `php -l` lulus untuk file PHP yang diubah pada sesi QA.
- [x] `php spark migrate:status` menunjukkan seluruh migration utama sudah migrated.
- [x] `composer validate --no-check-publish` lulus.
- [x] `php spark routes` berhasil membaca route aktif.
- [x] `vendor\bin\phpunit` menjalankan 5 test dan 7 assertion lulus; warning tersisa hanya coverage driver belum tersedia.
- [x] Smoke test HTTP owner lulus untuk `/dashboard`, `/pendaftaran`, `/pasien`, `/dokter`, `/antrean`, `/pemeriksaan`, `/apotek`, `/obat`, `/pembayaran`, `/laporan`, `/user`, `/pengaturan`, `/pengaturan?tab=reset-password`, dan `/profil`.
- [x] Landing page `/` dan login `/login` dapat dibuka.
- [x] Dashboard tanpa login redirect ke login.
- [x] Log tanggal 1 Juni 2026 tidak berisi `ERROR`, `CRITICAL`, atau `WARNING` saat pengecekan.
- [x] Responsif lulus pada viewport 375px dan 768px tanpa horizontal overflow.

**Catatan Follow-up QA:**
- [ ] Pastikan `POST /switch-role` tidak dapat dipakai tanpa session login; saat ini route masih dikecualikan dari `AuthFilter`.
- [ ] Tambahkan coverage driver jika laporan coverage PHPUnit dibutuhkan.

**Catatan untuk Junior Developer:**
QA bukan pekerjaan tambahan di akhir saja. Setiap task harus diuji saat selesai, lalu Task 15 menjadi pemeriksaan menyeluruh.
