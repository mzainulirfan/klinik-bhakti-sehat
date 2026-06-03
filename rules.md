# Aturan dan Konvensi Project KlinikKu

## 1. Aturan Umum Project

- Nama produk adalah KlinikKu.
- Framework backend adalah CodeIgniter 4.
- CSS memakai TailwindCSS, boleh Play CDN pada MVP.
- Ikon memakai Boxicons melalui CDN CSS.
- Referensi visual mengikuti shadcn/ui, tetapi tidak menginstall library shadcn/ui.
- Database target adalah SQLite di `writable/database.sqlite`.
- Koneksi database default berada di `app/Config/Database.php` dengan driver `SQLite3`.
- Template memakai PHP native CodeIgniter Views.
- JavaScript memakai Vanilla JS.
- Semua teks UI wajib Bahasa Indonesia.
- Tahap saat ini memakai SQLite sebagai sumber data utama untuk modul operasional.
- Helper dummy data hanya boleh dipakai untuk seeding, fallback pengembangan, atau pembuatan data contoh.
- Route `/` adalah landing page publik. Dashboard operasional berada di `/dashboard` dan wajib dilindungi login.
- Jangan membuat fitur di luar scope MVP tanpa persetujuan.

## 2. Arsitektur Kode

Gunakan pola MVC CodeIgniter 4.

| Layer | Tanggung Jawab | Tidak Boleh |
|---|---|---|
| Controller | Ambil data, validasi ringan, pilih view, redirect. | Menulis HTML panjang atau query langsung yang berulang. |
| Model | Query database dan aturan akses data. | Menghasilkan HTML. |
| View | Menampilkan data dan komponen UI. | Query database, logika bisnis kompleks, update data. |
| Helper | Format rupiah, tanggal, badge status, dan data contoh untuk seeding jika diperlukan. | Menjadi tempat semua logic tanpa struktur atau sumber data utama controller. |

Contoh controller yang benar:

```php
public function index()
{
    $data = [
        'title' => 'Daftar Pasien',
        'patients' => (new \App\Models\PatientModel())->findAll(),
    ];

    return view('pasien/index', $data);
}
```

Contoh yang salah:

```php
// Salah: view melakukan query database.
// Salah: controller berisi HTML tabel panjang.
// Salah: status ditulis bebas tanpa kode yang disepakati.
```

## 3. Penamaan File dan Class

| Jenis | Aturan | Contoh |
|---|---|---|
| Controller | PascalCase, sesuai nama halaman | `Dashboard.php`, `Pendaftaran.php` |
| Model | PascalCase + suffix Model | `PatientModel.php`, `VisitModel.php` |
| View folder | lowercase | `dashboard`, `pasien`, `pembayaran` |
| View file | lowercase | `index.php`, `detail.php`, `create.php` |
| Route | lowercase, Bahasa Indonesia | `/pendaftaran`, `/pemeriksaan/detail/1` |
| Variabel PHP | camelCase atau snake_case konsisten dalam file | `$patients`, `$visitStatus` |
| Key array/request | snake_case | `no_rm`, `tgl_lahir`, `jenis_kelamin` |

Gunakan nama yang menjelaskan isi. Hindari nama seperti `$data1`, `$x`, `$temp`, atau `$list2`.

## 4. Aturan Status

Gunakan kode status berikut secara konsisten.

### Kunjungan

- `registered`
- `waiting_exam`
- `called`
- `in_examination`
- `waiting_pharmacy`
- `waiting_payment`
- `completed`
- `cancelled`

### Resep

- `pending`
- `preparing`
- `completed`

Aturan form resep:
- Nama obat wajib memakai dropdown dari tabel `medicines`.
- Obat yang sudah dipilih pada satu baris tidak boleh dipilih ulang pada baris resep lain.
- Dosis memakai dropdown yang mengikuti nama dan satuan obat.
- Aturan pakai memakai dropdown pilihan standar.
- Backend tetap harus mengabaikan duplikasi obat jika request manual mengirim obat yang sama lebih dari satu kali.

### Pembayaran

- `unpaid`
- `paid`
- `cancelled`

Jangan membuat kode baru seperti `done`, `finish`, `menunggu`, atau `lunas` jika tidak didefinisikan. Label boleh Bahasa Indonesia, tetapi value internal harus memakai kode di atas.

## 5. Aturan View dan Layout

Semua halaman wajib memakai layout utama.

```php
<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<!-- Konten halaman -->

<?= $this->endSection() ?>
```

Aturan view:

- Gunakan `esc()` untuk data yang berasal dari array, request, atau database.
- Jangan query database di view.
- Jangan menulis logika status yang panjang di view. Gunakan helper jika diperlukan.
- Gunakan heading yang jelas di setiap halaman.
- Gunakan empty state jika data kosong.
- Gunakan path view sesuai folder halaman, misalnya `app/Views/pasien/index.php`.

## 6. Aturan Seed Data

- Seed data harus cukup untuk menguji semua halaman.
- Minimal 10 pasien, 3 dokter, 8 kunjungan, 10 obat.
- Kunjungan harus mencakup semua status utama.
- Obat harus mencakup stok normal, hampir habis, dan habis.
- ID antar tabel harus cocok.
- Seed data tidak boleh mengandung data pribadi nyata.

## 6A. Aturan Performa Query

- Hindari pola N+1 query pada halaman list. Jika list induk membutuhkan data anak, ambil data anak dengan `whereIn`, lalu kelompokkan di PHP.
- Halaman list besar wajib memakai pagination, minimal untuk Pasien, Dokter, Obat, dan Laporan.
- Summary angka wajib dihitung di database menggunakan `COUNT`, `SUM`, atau query agregat lain jika memungkinkan.
- View tidak boleh menjalankan query database untuk menghitung summary.
- Kolom yang sering dipakai untuk join dan filter wajib diberi index melalui migration.
- Pilih kolom seperlunya pada query list; hindari `select('*')` untuk halaman yang hanya membutuhkan beberapa field.

## 6B. Aturan Modul Pengaturan

- Modul Pengaturan hanya dapat diakses oleh user yang memiliki permission `pengaturan` (biasanya role `owner`).
- Seluruh informasi operasional (Identitas Klinik, Spesialisasi, Jadwal, Izin Akses) dikelola melalui antarmuka berbasis **Tab**.
- Tab Pengaturan wajib mencakup Identitas Klinik, Spesialisasi Dokter, Template Jadwal, Peran & Izin, dan Reset Password.
- Perpindahan tab Pengaturan wajib memperbarui URL `?tab=...` dan mendukung tombol back/forward browser.
- Identitas klinik disimpan di tabel `settings` dan wajib digunakan pada seluruh dokumen cetak.
- Spesialisasi dokter disimpan di tabel `doctor_specialties`.
- Template jadwal praktik disimpan di tabel `practice_schedules`.
- Modal tambah/edit dokter wajib mengambil opsi spesialisasi dan jadwal dari tabel pengaturan yang berstatus `aktif`.
- **Izin Akses (RBAC)**: Owner dapat mengubah pemetaan Permission ke Role secara dinamis; perubahan ini berdampak langsung setelah session diperbarui (login ulang atau switch role).
- **Reset Password**: Owner memproses permintaan reset dari tab Reset Password di Pengaturan, bukan dari halaman Data Pengguna.

Contoh:

```php
[
    'id' => 1,
    'no_rm' => 'RM-2025-001',
    'nama' => 'Budi Santoso',
    'tgl_lahir' => '1990-05-15',
    'jenis_kelamin' => 'L',
    'no_telp' => '081234567890',
    'alamat' => 'Jl. Mawar No. 5, Bandung',
    'gol_darah' => 'O',
    'alergi' => '',
    'status' => 'returning',
]
```

## 7. Aturan Komponen UI

### Badge

- Status menunggu memakai kuning.
- Status aktif/dipanggil memakai biru.
- Status selesai/lunas memakai hijau.
- Status batal/habis memakai merah.
- Status apotek memakai ungu.
- Status pembayaran menunggu memakai oranye.

### Button

- Primary untuk aksi utama seperti Simpan, Panggil, Konfirmasi Pembayaran.
- Secondary untuk aksi netral seperti Kembali atau Lihat Detail.
- Danger untuk aksi Batalkan atau Hapus.

### Card

- Gunakan `bg-white`, `border`, `rounded-lg`, `shadow-sm`, `p-6`.
- Jangan membuat terlalu banyak card bersarang.
- Gunakan card untuk stat, form section, dan konten detail.

### Tabel

- Header memakai uppercase kecil.
- Row memakai hover state.
- Kolom aksi selalu berada di paling kanan.
- Jika data kosong, jangan tampilkan tabel kosong tanpa penjelasan.

### Form

- Field wajib diberi tanda `*` merah.
- Error tampil tepat di bawah field.
- Placeholder tidak menggantikan label.
- Input uang memakai angka biasa saat input, lalu ditampilkan format rupiah saat output.

## 8. Format Data

| Jenis | Format | Contoh |
|---|---|---|
| Nomor RM | `RM-YYYY-XXX` | `RM-2025-001` |
| Nomor antrean | Huruf + 3 digit | `A001` |
| Rupiah | `Rp #.###` | `Rp 125.000` |
| Tanggal pendek | `DD MMM YYYY` | `01 Jan 2025` |
| Tanggal waktu | `DD MMM YYYY, HH:mm` | `01 Jan 2025, 09:30` |
| Tekanan darah | `sistolik/diastolik` | `120/80` |

## 9. Routing

Semua route utama didefinisikan di `app/Config/Routes.php`. Jangan membuat URL asal di view.

Gunakan route berikut:

- `/`
- `/dashboard`
- `/login`
- `/logout`
- `/pendaftaran`
- `/pendaftaran/create`
- `/pasien`
- `/pasien/detail/{id}`
- `/antrean`
- `/pemeriksaan`
- `/pemeriksaan/detail/{id}`
- `/apotek`
- `/apotek/detail/{id}`
- `/pembayaran`
- `/pembayaran/detail/{id}`
- `/laporan`
- `/dokter`
- `/obat`
- `/user`
- `/pengaturan`
- `/pengaturan?tab=reset-password`

Untuk aksi perubahan data gunakan method POST, misalnya:

- `/login`
- `/switch-role` (hanya boleh menerima request dari session yang sudah login)
- `/antrean/panggil/{id}`
- `/antrean/mulai/{id}`
- `/pemeriksaan/simpan/{id}`
- `/apotek/siapkan/{id}`
- `/apotek/selesai/{id}`
- `/pembayaran/konfirmasi/{id}`
- `/pengaturan/reset-password-request/{id}`
- `/pengaturan/reset-password-request/reject/{id}`

## 10. Hal yang Boleh dan Tidak Boleh

### Boleh

- Membuat halaman yang membaca data melalui model.
- Membuat helper format rupiah, tanggal, dan badge status.
- Menggunakan Tailwind utility class langsung di view.
- Membuat redirect dan flash message setelah aksi database berhasil.
- Membuat empty state untuk data kosong.
- Menyiapkan migration setelah tampilan MVP selesai.

### Tidak Boleh

- Membuat fitur auth di luar scope role operasional dasar tanpa persetujuan.
- Membuka route demo seperti `switch-role` untuk pengguna yang belum login.
- Menggunakan React, Vue, Alpine, Blade, atau Twig.
- Menghubungkan payment gateway.
- Membuat export Excel/PDF.
- Query database langsung dari view.
- Menjadikan helper dummy data sebagai sumber data utama controller operasional.
- Menggunakan label UI berbahasa Inggris seperti `Submit`, `Cancel`, atau `Edit` jika sudah ada padanan Indonesia.
- Mengubah kode status internal tanpa memperbarui semua dokumen dan halaman terkait.

## 11. Checklist Sebelum Submit Kode

Gunakan checklist ini sebelum menganggap task selesai.

- [ ] Route halaman dapat dibuka tanpa error.
- [ ] Halaman memakai `app/Views/layouts/main.php`.
- [ ] Data ditampilkan dengan `esc()` jika berasal dari array/request/database.
- [ ] Tidak ada query database di view.
- [ ] Semua teks UI berbahasa Indonesia.
- [ ] Badge status memakai warna yang benar.
- [ ] Tombol utama, sekunder, dan danger konsisten.
- [ ] Empty state tersedia jika data kosong.
- [ ] Format rupiah dan tanggal benar.
- [ ] Tampilan desktop dan tablet tidak pecah.
- [ ] Tidak ada fitur di luar scope MVP.
- [ ] File yang diubah sesuai task.
- [ ] Jika route menyentuh autentikasi/role, pastikan route tidak masuk exception auth tanpa alasan yang jelas.
- [ ] Jalankan minimal `composer validate --no-check-publish`, `php spark routes`, `php spark migrate:status`, dan smoke test route utama sebelum update status dokumentasi.

Aturan khusus laporan:
- Filter periode wajib menyediakan Hari ini, 7 hari terakhir, 30 hari terakhir, dan Rentang tanggal.
- Field `dari` dan `sampai` hanya ditampilkan ketika Rentang tanggal dipilih.
- Rata-rata pendapatan per hari dihitung dari total pendapatan dibagi jumlah hari dalam periode aktif.

## 12. Definition of Done

Sebuah task dianggap selesai jika:

- Fungsi utama task berjalan sesuai acceptance criteria.
- Tidak ada error PHP saat halaman dibuka.
- UI mengikuti `desain.md`.
- Behavior mengikuti `requirement.md`.
- Struktur dan konvensi mengikuti `rules.md`.
- Jika task membuat halaman baru, route dan sidebar sudah diperbarui.
- Jika task menambah menu sidebar, menu harus masuk grup fungsi yang benar dan memakai ikon Boxicons.
- Jika task menampilkan status, badge sesuai daftar status resmi.
- Developer lain bisa membaca kode dan memahami alurnya tanpa penjelasan lisan.

## 13. Aturan Sidebar dan Ikon

- Brand/logo KlinikKu wajib berada di bagian atas `app/Views/layouts/sidebar.php`.
- Area brand/logo sidebar tidak memakai border bawah agar tampilan navigasi lebih bersih.
- Area brand/logo sidebar memakai link rounded ala shadcn and ikon `bx-plus-medical` dalam kotak hitam.
- Header tidak menampilkan logo agar identitas aplikasi tidak duplikatif.
- Sidebar desktop wajib full-height dari atas ke bawah.
- Header wajib berada di wrapper konten kanan sehingga tidak full width melewati sidebar.
- Sidebar wajib memakai grup menu: Ringkasan, Pasien, Pelayanan, Farmasi, Transaksi, dan Sistem.
- Setiap menu wajib memiliki ikon Boxicons dengan class `bx`.
- Item menu sidebar wajib rounded-xl, memakai ikon Boxicons dalam kotak kecil, label menu bersih (tanpa role), dan indikator aktif.
- Kontrol visibilitas menu sidebar wajib menggunakan pengecekan Permission yang tersimpan di session (`user_permissions`).
- CDN Boxicons didefinisikan sekali di `app/Views/layouts/main.php`.
- Jangan mencampur library ikon lain kecuali ada keputusan desain baru.

## 14. Aturan Dropdown Akun

- Dropdown akun berada di kanan header.
- Header tidak boleh menampilkan teks `Login sebagai` atau dropdown pilihan role.
- Header wajib mempertahankan gaya monokrom: background putih, border abu-abu, tombol putih atau hitam, tanpa aksen biru.
- Header boleh menampilkan breadcrumb kecil, judul halaman, tombol aksi cepat, dan tombol notifikasi.
- Tombol akun wajib memiliki `aria-expanded` yang diperbarui saat dropdown dibuka atau ditutup.
- Dropdown akun minimal berisi identitas pengguna login, Profil Akun, dan Keluar (Pengaturan dipindah hanya ke sidebar).
- Interaksi dropdown memakai Vanilla JS di `public/assets/js/app.js`.
- Dropdown harus tertutup saat klik di luar area menu atau menekan tombol Escape.

## 14A. Aturan Notifikasi Header

- Ikon bell di header dipakai untuk notifikasi pekerjaan yang perlu perhatian pengguna login.
- Endpoint notifikasi wajib dilindungi auth dan mengembalikan JSON.
- Untuk MVP, polling ringan setiap 20 detik boleh dipakai sebagai mekanisme realtime.
- Notifikasi reset kata sandi hanya boleh ditampilkan untuk owner atau user dengan permission `user`.
- Notifikasi pembatalan reset kata sandi boleh ditampilkan sebagai info terbaru untuk owner.
- Dropdown notifikasi wajib memiliki empty state saat tidak ada item.

## 15. Aturan URL

- URL aplikasi wajib menggunakan clean URL tanpa `index.php`.
- `app/Config/App.php` harus memakai `public string $indexPage = '';`.
- `public/.htaccess` harus tetap ada agar Apache/Laragon dapat meneruskan route ke front controller.
- Link internal di view harus memakai path bersih seperti `/dashboard`, `/pasien`, dan `/pembayaran/detail/5`.

## 16. Aturan Tema Monokrom

- Arah UI utama adalah hitam-putih ala shadcn: `bg-white`, `bg-gray-50`, `border-gray-200`, `text-gray-950`, dan tombol utama `bg-gray-950 text-white`.
- Layout global, dashboard, laporan, pasien, antrean, pemeriksaan, apotek, pembayaran, dokter, obat, dan halaman pendaftaran adalah referensi pertama untuk tema monokrom ini.
- Header dan sidebar wajib memakai active/focus state hitam atau abu-abu, bukan biru.
- Hindari hero, navigasi aktif, atau tombol utama berwarna biru pada halaman yang sudah dimigrasikan ke tema monokrom.
- Warna merah tetap boleh dipakai untuk error atau tanda wajib, dan warna status klinis boleh dipakai bila status perlu dibedakan cepat.
- Halaman login adalah pengecualian yang lebih ketat: gunakan hitam-putih/grayscale saja, jangan memakai aksen teal/amber/biru/ungu/oranye dekoratif. Pertahankan hanya fungsi penting: form login, link lupa sandi, toggle password, dan satu link Panduan Pengguna di bawah form.

## 18. Aturan Autentikasi dan Relasi
- Gunakan tabel `users` sebagai satu-satunya otoritas login.
- Jangan membuat tabel login terpisah untuk tiap role.
- Gunakan **Permission-based access control**: cek hak akses berdasarkan Permission key, bukan nama role secara hardcoded di dalam logika aplikasi (kecuali untuk pengecekan level Owner).
- Sinkronisasi status: Jika akun user dinonaktifkan, profil profesional terkait wajib ikut dinonaktifkan.
- Reset kata sandi publik tidak boleh langsung mengubah password. Halaman publik hanya boleh membuat permintaan reset, lalu owner memprosesnya dari tab Reset Password pada modul Pengaturan.

## 19. Aturan Filter Data dan Izin
- Role `owner` memiliki akses absolut tanpa pengecekan permission granular.
- Role `dokter` wajib difilter hanya melihat data (antrean/dashboard) yang ditugaskan kepada mereka.
- Seluruh rute yang dilindungi filter `role` harus memetakan rute tersebut ke permission key yang sesuai di `Routes.php`.
- Session wajib menyimpan `user_permissions` (array of keys) untuk mempercepat pengecekan akses di Filter dan View.

## 19A. Aturan Reset Kata Sandi
- Route `/reset-password` boleh dibuka tanpa login untuk mengirim permintaan reset.
- Permintaan reset disimpan di tabel `password_reset_requests` dengan status `pending`, `completed`, `rejected`, atau `canceled`.
- Jika pengguna sudah berhasil login, pengguna boleh membatalkan request pending dari Profil. Statusnya menjadi `canceled`, bukan dihapus.
- Hanya user dengan akses Pengaturan/Owner yang boleh memproses permintaan reset dari `/pengaturan?tab=reset-password`.
- Owner boleh memilih password default dengan pola `username123` atau membuat password baru manual.
- Kata sandi baru harus minimal 6 karakter dan wajib dikonfirmasi.
- Field password manual wajib menyediakan kontrol lihat/sembunyikan dengan ikon mata.
- Setelah reset berhasil, owner wajib memberikan kata sandi baru secara langsung kepada staf terkait.
- Jangan menampilkan kata sandi baru di daftar, log, atau dokumentasi.

## 20. Aturan Cetak Struk
- Gunakan font *monospace* (Courier New) untuk seluruh dokumen cetak (Antrean, Resep, Kwitansi) agar kompatibel dengan printer thermal POS.
- Format lebar struk wajib 80mm dengan penyesuaian skala pada preview modal (scale 0.75 - 0.85).
- Khusus Kasir: Izinkan akses cetak salinan resep untuk melengkapi dokumen yang diberikan ke pasien saat pulang.
- Mode Preview: Gunakan parameter `?preview=1` pada URL untuk mencegah pemicuan otomatis `window.print()` di dalam iframe preview.
