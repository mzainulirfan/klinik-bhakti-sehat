# PRD KlinikKu

## 1. Ringkasan Produk

KlinikKu adalah aplikasi manajemen klinik sederhana berbasis web untuk membantu klinik umum mengelola alur pasien dari pendaftaran, antrean pemeriksaan, pemeriksaan dokter, penyiapan obat, pembayaran, sampai laporan harian. Pada kondisi terverifikasi 1 Juni 2026, sistem sudah memakai SQLite sebagai sumber data utama, menyediakan autentikasi role/permission, landing page publik, dashboard operasional, tampilan antarmuka monokrom yang bersih, dan struktur CodeIgniter 4 yang rapi sebagai fondasi pengembangan berikutnya.

## 2. Latar Belakang Masalah

Banyak klinik kecil masih mencatat data pasien, antrean, resep, dan pembayaran secara manual atau terpisah di beberapa file. Cara ini membuat petugas sulit mengetahui posisi pasien secara real-time, dokter sulit melihat riwayat singkat pasien, apotek terlambat menerima resep, dan kasir harus menghitung tagihan secara manual. KlinikKu dibutuhkan agar alur pelayanan lebih terlihat, konsisten, dan mudah diajarkan kepada petugas baru.

Contoh masalah nyata:

- Admin sudah mendaftarkan pasien, tetapi dokter belum tahu pasien tersebut sudah menunggu.
- Dokter sudah selesai memeriksa, tetapi apotek belum melihat resep yang harus disiapkan.
- Kasir tidak tahu apakah pasien harus membayar obat atau hanya konsultasi.
- Owner ingin melihat pendapatan hari ini, tetapi data masih harus dihitung manual.

## 3. Tujuan Sistem

- Menyediakan dashboard ringkas untuk melihat kondisi klinik hari ini.
- Mencatat data pasien baru dan pasien lama secara konsisten.
- Mengatur kunjungan, dokter tujuan, layanan, dan nomor antrean.
- Membantu dokter mengisi hasil pemeriksaan dan resep.
- Membantu apotek memproses resep dari status menunggu sampai selesai.
- Membantu kasir menghitung tagihan dan mencatat pembayaran.
- Menyediakan laporan sederhana untuk owner.
- Menjadi kerangka awal yang mudah dikembangkan menjadi sistem produksi.

## 4. Target Pengguna

| Pengguna | Konteks Penggunaan | Kebutuhan Utama |
|---|---|---|
| Admin / Front Office | Digunakan saat pasien datang ke meja pendaftaran. | Mendaftarkan pasien dan membuat kunjungan baru dengan cepat. |
| Dokter | Digunakan di ruang pemeriksaan. | Melihat antrean, memanggil pasien, mengisi diagnosis, tindakan, dan resep. |
| Petugas Apotek | Digunakan setelah dokter membuat resep. | Melihat resep masuk, menandai obat sedang disiapkan, lalu menyelesaikan resep. |
| Kasir | Digunakan saat pasien akan membayar. | Melihat tagihan, memilih metode pembayaran, dan mengonfirmasi pelunasan. |
| Owner / Manajemen | Digunakan untuk pemantauan operasional. | Melihat semua halaman dan laporan harian/periode. |

## 5. Scope dan Out-of-Scope MVP

| Area | Masuk Scope MVP | Tidak Masuk Scope MVP |
|---|---|---|
| Antarmuka | Landing page publik dan 13 halaman/modul operasional dapat dibuka dan menampilkan data dinamis. | Desain mobile kompleks, animasi lanjutan, tema gelap. |
| Data | Integrasi database SQLite penuh untuk semua modul operasional. | Multi-cabang, rawat inap. |
| Login | Autentikasi terpadu (Unified Auth), session login, manajemen user, permission-based RBAC, multi-role, dan reset password berbasis permintaan owner. | Reset password email/OTP, audit log granulasi tinggi. |
| Klinik | Alur klinik umum sederhana. | BPJS, asuransi pihak ketiga. |
| Pembayaran | Simulasi pembayaran cash, QRIS, transfer dengan detail tagihan. | Payment gateway otomatis, refund terintegrasi. |
| Laporan | Laporan harian/periode dan monitoring pendapatan. | Export Excel/PDF, dashboard analitik lanjut. |

## 6. Role dan Izin Pengguna

Sistem menggunakan **Permission-based RBAC** yang dinamis:
- Tabel `users` menjadi pusat login untuk seluruh staf.
- Hak akses tidak lagi terikat pada nama role secara hardcoded, melainkan pada **Izin (Permissions)** yang dipetakan ke setiap peran (Role).
- Owner dapat menentukan izin apa saja yang dimiliki oleh setiap role (misal: Kasir hanya bisa akses Pembayaran, sedangkan Dokter bisa akses Antrean dan Pemeriksaan).
- Role `owner` memiliki akses absolut ke seluruh sistem secara default.
- Role `dokter` secara teknis terhubung dengan tabel `doctors` melalui `user_id` untuk filter data otomatis (hanya melihat antrean sendiri).
- Satu user dapat memiliki beberapa role sekaligus (Multi-role).
- Reset kata sandi dilakukan melalui permintaan publik di `/reset-password`, lalu diproses oleh owner dari tab `Reset Password` pada modul Pengaturan (`/pengaturan?tab=reset-password`) dengan opsi password default `username123` atau password manual. Jika pengguna sudah ingat password dan berhasil login, pengguna dapat membatalkan request aktif dari Profil.

## 7. Flow Utama Sistem

```text
1. Pendaftaran
   Pasien datang
   -> Admin membuka /pendaftaran
   -> Admin memilih pasien baru atau pasien lama
   -> Admin memilih dokter dan layanan
   -> Sistem membuat kunjungan dan nomor antrean A001, A002, dst
   -> Status kunjungan: registered atau waiting_exam

2. Antrean Pemeriksaan
   Dokter membuka /antrean
   -> Dokter melihat pasien dengan status waiting_exam
   -> Dokter klik Panggil
   -> Status kunjungan: called
   -> Dokter klik Mulai Pemeriksaan
   -> Status kunjungan: in_examination

3. Pemeriksaan Dokter
   Dokter membuka /pemeriksaan/detail/{id}
   -> Dokter mengisi keluhan, tanda vital, diagnosis, tindakan, resep, catatan
   -> Dokter klik Selesai Pemeriksaan
   -> Jika ada resep: status kunjungan waiting_pharmacy
   -> Jika tidak ada resep: status kunjungan waiting_payment

4. Apotek
   Petugas membuka /apotek
   -> Petugas melihat resep dengan status pending
   -> Petugas klik Tandai Sedang Disiapkan
   -> Status resep: preparing
   -> Petugas klik Selesaikan Resep
   -> Status resep: completed
   -> Status kunjungan: waiting_payment

5. Pembayaran
   Kasir membuka /pembayaran
   -> Kasir membuka detail tagihan
   -> Sistem menampilkan konsultasi, tindakan, obat, diskon, total
   -> Kasir memilih cash, qris, atau transfer
   -> Kasir klik Konfirmasi Pembayaran
   -> Status pembayaran: paid
   -> Status kunjungan: completed
```

## 8. Daftar Fitur dan Prioritas

| Fitur | Prioritas | Alasan |
|---|---|---|
| Dynamic RBAC (Owner) | High | Mengontrol hak akses staf secara granular dan fleksibel melalui UI. |
| Reset Password oleh Owner | High | Membantu staf yang lupa sandi tanpa membuka reset otomatis yang tidak tervalidasi; prosesnya berada di tab Reset Password pada Pengaturan. |
| Notifikasi Header | Medium | Mengingatkan owner terhadap pekerjaan pending seperti permintaan reset kata sandi. |
| Identitas Klinik Dinamis | High | Memungkinkan owner mengubah info klinik (nama, telp, pesan struk) tanpa menyentuh kode. |
| Unified Auth & Profile Linking | High | Menghubungkan akun login dengan data profesional dokter. |
| Cetak Struk, Resep, & Kwitansi (Thermal) | High | Kebutuhan fisik pasien untuk bukti antrean, obat, dan bayar. |
| Tabbed Management Interface | Medium | Meningkatkan UX pada modul yang kompleks seperti Pengaturan dan Profil. |
| Role-based Data Filtering | High | Menjaga privasi dan fokus kerja dokter pada pasiennya sendiri. |
| Dashboard, Laporan, Master Data | High | Fondasi operasional klinik harian. |

## 9. Data Utama yang Dikelola

| Data | Atribut Utama | Contoh |
|---|---|---|
| Identitas Klinik | `nama`, `alamat`, `telepon`, `pesan_struk` | KlinikKu, Jl. Raya No 1, Semoga Sembuh |
| Pasien | `no_rm`, `nama`, `tgl_lahir`, `jenis_kelamin`, `no_telp`, `alamat`, `gol_darah`, `alergi`, `status` | `RM-2025-001`, Budi Santoso, L |
| Dokter | `nama`, `spesialisasi`, `no_telp`, `jadwal`, `status` | dr. Ahmad Fauzi, Umum |
| Peran (Role) | `name`, `label`, `permissions` | kasir, Kasir / Pembayaran |
| Izin (Permission) | `key`, `label` | `pendaftaran`, Kelola Pendaftaran |
| Kunjungan | `patient_id`, `doctor_id`, `no_antrean`, `layanan`, `keluhan_awal`, `status`, `tgl_kunjungan` | A001, Umum, waiting_exam |
| Antrean | `visit_id`, `no_antrean`, `status`, `called_at`, `started_at`, `done_at` | waiting_exam, called |
| Pemeriksaan | `visit_id`, `keluhan`, `tekanan_darah`, `suhu`, `berat_badan`, `tinggi_badan`, `diagnosis`, `tindakan`, `catatan_dokter` | 120/80, ISPA |
| Obat | `nama`, `satuan`, `harga`, `stok`, `stok_minimum`, `keterangan` | Paracetamol, tablet, 5000 |
| Spesialisasi Dokter | `nama`, `status` | Umum, aktif |
| Template Jadwal Praktik | `label`, `hari`, `jam_mulai`, `jam_selesai`, `status` | Senin-Jumat 08:00-14:00 |
| Resep | `visit_id`, `status`, item obat, dosis, aturan pakai, jumlah | pending, 3x1 sesudah makan |
| Pembayaran | `visit_id`, `biaya_konsultasi`, `biaya_tindakan`, `biaya_obat`, `diskon`, `total_amount`, `metode_pembayaran`, `status` | Rp 125.000, cash, paid |

## 10. Status Sistem

### Status Kunjungan

| Label | Kode | Konteks |
|---|---|---|
| Terdaftar | `registered` | Kunjungan baru dibuat. |
| Menunggu Pemeriksaan | `waiting_exam` | Pasien sudah masuk antrean dokter. |
| Dipanggil | `called` | Dokter memanggil pasien. |
| Sedang Diperiksa | `in_examination` | Pemeriksaan sedang berlangsung. |
| Menunggu Obat | `waiting_pharmacy` | Pemeriksaan selesai dan ada resep. |
| Menunggu Pembayaran | `waiting_payment` | Pasien siap ke kasir. |
| Selesai | `completed` | Pembayaran sudah lunas. |
| Dibatalkan | `cancelled` | Kunjungan dibatalkan. |

### Status Resep dan Pembayaran

| Jenis | Label | Kode |
|---|---|---|
| Resep | Menunggu | `pending` |
| Resep | Disiapkan | `preparing` |
| Resep | Selesai | `completed` |
| Pembayaran | Belum Bayar | `unpaid` |
| Pembayaran | Lunas | `paid` |
| Pembayaran | Dibatalkan | `cancelled` |

## 11. Success Criteria

- Landing page `/`, login `/login`, dan 13 halaman/modul operasional terverifikasi dapat dibuka melalui route yang ditentukan di `app/Config/Routes.php`.
- Semua halaman memakai layout utama `app/Views/layouts/main.php`.
- Dashboard menampilkan 4 stat cards, tabel pasien terbaru, dan ringkasan antrean.
- Data seed aktual tersedia minimal: 8 user, 11 pasien, 6 dokter, 17 kunjungan, 10 obat, 9 pembayaran, 5 role, dan 12 permission.
- Setiap status utama memiliki badge warna yang konsisten.
- Alur pendaftaran sampai pembayaran dapat didemonstrasikan dengan data SQLite.
- Halaman list besar memakai pagination dan menghindari N+1 query.
- Dashboard dan Laporan memakai query agregat database untuk ringkasan angka utama.
- Tidak ada label, tombol, atau pesan error berbahasa Inggris di UI.
- Tampilan desktop dan tablet tidak pecah.
- Junior developer bisa mengerjakan task dari `task.md` tanpa bertanya struktur dasar proyek.

## 11A. Status Verifikasi Terakhir

Diverifikasi pada 1 Juni 2026 di lingkungan lokal `http://localhost:8080`:

- PHP CLI `8.3.30`, CodeIgniter `4.7.3`, dan `composer.json` valid.
- Database aktif memakai SQLite di `writable/database.sqlite`.
- Semua migration utama sudah migrated.
- PHPUnit menjalankan 5 test dengan 7 assertion lulus; ada warning non-fungsional karena coverage driver belum tersedia.
- Login `owner` berhasil dan halaman berikut merespons `200 OK` tanpa halaman error debug: `/dashboard`, `/pendaftaran`, `/pasien`, `/dokter`, `/antrean`, `/pemeriksaan`, `/apotek`, `/obat`, `/pembayaran`, `/laporan`, `/user`, `/pengaturan`, `/pengaturan?tab=reset-password`, `/profil`.
- Log aplikasi tanggal 1 Juni 2026 tidak berisi `ERROR`, `CRITICAL`, atau `WARNING` saat pemeriksaan.

## 12. Risiko, Asumsi, dan Catatan

| Jenis | Isi | Mitigasi |
|---|---|---|
| Risiko | Data seed tidak sinkron dengan skema database. | Seeder wajib mengikuti migration dan model aktif. |
| Risiko | Status kunjungan membingungkan antara `registered` dan `waiting_exam`. | Setelah kunjungan dibuat, gunakan `waiting_exam` untuk antrean aktif; `registered` hanya untuk catatan awal jika diperlukan. |
| Risiko | Controller menjadi terlalu gemuk. | Controller hanya ambil data, pilih view, dan redirect. Logika format dibuat helper sederhana bila perlu. |
| Asumsi | MVP sudah memakai login sederhana berbasis tabel `users`. | Auth cukup untuk role operasional dasar; reset password berbasis request owner sudah masuk scope, audit log granulasi tinggi belum masuk scope. |
| Asumsi | SQLite dan migration sudah aktif. | Controller memakai model sebagai sumber data utama; helper dummy data hanya boleh dipakai untuk seed atau fallback pengembangan. |
| Catatan | Nama folder project lokal saat ini `klinik`, sedangkan nama produk `KlinikKu`. | Dokumentasi memakai nama produk KlinikKu dan path CodeIgniter relatif dari root project. |
| Catatan Teknis | Route `/` adalah landing page publik (`Landing::index`), sedangkan dashboard operasional berada di `/dashboard`. | Dokumentasi route dan onboarding harus membedakan landing page dari dashboard. |
| Follow-up | Route `POST /switch-role` masih dikecualikan dari `AuthFilter` walaupun komentar route menyebut protected by Auth. | Hapus `switch-role` dari exception auth atau validasi session login di controller sebelum menerima pergantian role. |
