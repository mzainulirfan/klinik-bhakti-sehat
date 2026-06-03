<!doctype html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Panduan Pengguna') ?> - KlinikKu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-950 selection:bg-gray-950 selection:text-white">
    <header class="sticky top-0 z-50 border-b border-gray-200 bg-white/90 backdrop-blur">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <a href="/" class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gray-950 text-white shadow-sm">
                    <i class="bx bx-plus-medical text-xl"></i>
                </span>
                <span>
                    <span class="block text-base font-extrabold tracking-tight">KlinikKu</span>
                    <span class="hidden text-xs font-medium text-gray-500 sm:block">Panduan Pengguna</span>
                </span>
            </a>
            <div class="flex items-center gap-2">
                <a href="/login" class="inline-flex h-10 items-center justify-center rounded-md bg-gray-950 px-4 text-sm font-semibold text-white shadow-sm transition hover:bg-gray-800">
                    Masuk
                </a>
            </div>
        </div>
    </header>

    <main>
        <section class="border-b border-gray-200 bg-white">
            <div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 lg:grid-cols-[0.85fr_1.15fr] lg:px-8 lg:py-20">
                <div>
                    <p class="text-xs font-extrabold uppercase tracking-[0.22em] text-gray-400">Dokumentasi Singkat</p>
                    <h1 class="mt-4 text-4xl font-extrabold tracking-tight sm:text-5xl">Cara menggunakan aplikasi KlinikKu.</h1>
                    <p class="mt-5 text-base leading-8 text-gray-600">
                        Panduan ini membantu staf memahami alur dasar aplikasi: masuk ke sistem, memilih menu sesuai role, menjalankan pelayanan pasien, mencetak dokumen, dan menangani kendala umum.
                    </p>
                    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                        <a href="/login" class="inline-flex h-12 items-center justify-center rounded-lg bg-gray-950 px-6 text-sm font-bold text-white shadow-sm hover:bg-gray-800">
                            Buka Login
                        </a>
                        <a href="#alur-pelayanan" class="inline-flex h-12 items-center justify-center rounded-lg border border-gray-300 bg-white px-6 text-sm font-bold text-gray-800 shadow-sm hover:bg-gray-50">
                            Mulai dari Alur
                        </a>
                    </div>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-gray-50 p-5 shadow-sm">
                    <h2 class="text-sm font-extrabold uppercase tracking-[0.18em] text-gray-400">Isi Panduan</h2>
                    <div class="mt-5 grid gap-3 sm:grid-cols-2">
                        <?php
                        $toc = [
                            ['#akses-akun', 'Akses Akun', 'Login, role, dan lupa sandi'],
                            ['#alur-pelayanan', 'Alur Pelayanan', 'Pendaftaran sampai pembayaran'],
                            ['#panduan-role', 'Panduan Role', 'Tugas tiap jenis pengguna'],
                            ['#cetak-dokumen', 'Cetak Dokumen', 'Struk, resep, dan kwitansi'],
                            ['#bantuan-teknis', 'Bantuan Teknis', 'Solusi kendala umum'],
                            ['#tips-aman', 'Tips Aman', 'Kebiasaan penggunaan yang baik'],
                        ];
                        ?>
                        <?php foreach ($toc as [$href, $label, $desc]): ?>
                            <a href="<?= esc($href) ?>" class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                                <span class="block text-sm font-extrabold text-gray-950"><?= esc($label) ?></span>
                                <span class="mt-1 block text-xs leading-5 text-gray-500"><?= esc($desc) ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>

        <section class="mx-auto grid max-w-7xl gap-6 px-4 py-10 sm:px-6 lg:grid-cols-[260px_1fr] lg:px-8 lg:py-14">
            <aside class="hidden lg:block">
                <nav class="sticky top-24 rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                    <p class="mb-3 px-2 text-xs font-extrabold uppercase tracking-[0.18em] text-gray-400">Navigasi</p>
                    <a href="#akses-akun" class="block rounded-lg px-3 py-2 text-sm font-semibold text-gray-600 hover:bg-gray-50 hover:text-gray-950">Akses Akun</a>
                    <a href="#alur-pelayanan" class="block rounded-lg px-3 py-2 text-sm font-semibold text-gray-600 hover:bg-gray-50 hover:text-gray-950">Alur Pelayanan</a>
                    <a href="#panduan-role" class="block rounded-lg px-3 py-2 text-sm font-semibold text-gray-600 hover:bg-gray-50 hover:text-gray-950">Panduan Role</a>
                    <a href="#cetak-dokumen" class="block rounded-lg px-3 py-2 text-sm font-semibold text-gray-600 hover:bg-gray-50 hover:text-gray-950">Cetak Dokumen</a>
                    <a href="#bantuan-teknis" class="block rounded-lg px-3 py-2 text-sm font-semibold text-gray-600 hover:bg-gray-50 hover:text-gray-950">Bantuan Teknis</a>
                    <a href="#tips-aman" class="block rounded-lg px-3 py-2 text-sm font-semibold text-gray-600 hover:bg-gray-50 hover:text-gray-950">Tips Aman</a>
                </nav>
            </aside>

            <div class="space-y-6">
                <section id="akses-akun" class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                    <div class="flex items-start gap-4">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gray-950 text-white">
                            <i class="bx bx-lock-alt text-xl"></i>
                        </span>
                        <div>
                            <h2 class="text-2xl font-extrabold tracking-tight">1. Akses Akun</h2>
                            <p class="mt-2 text-sm leading-7 text-gray-600">Masuk melalui halaman login menggunakan username dan kata sandi yang sudah dibuat oleh owner atau admin sistem.</p>
                        </div>
                    </div>

                    <div class="mt-6 grid gap-4 md:grid-cols-2">
                        <div class="rounded-xl border border-gray-200 bg-gray-50 p-5">
                            <h3 class="font-extrabold">Langkah Login</h3>
                            <ol class="mt-4 space-y-3 text-sm leading-6 text-gray-600">
                                <li><span class="font-bold text-gray-950">1.</span> Buka `/login`.</li>
                                <li><span class="font-bold text-gray-950">2.</span> Isi Nama Pengguna dan Kata Sandi.</li>
                                <li><span class="font-bold text-gray-950">3.</span> Klik `Masuk Sekarang`.</li>
                                <li><span class="font-bold text-gray-950">4.</span> Sistem membuka dashboard sesuai hak akses pengguna.</li>
                            </ol>
                        </div>
                        <div class="rounded-xl border border-gray-200 bg-gray-50 p-5">
                            <h3 class="font-extrabold">Jika Lupa Sandi</h3>
                            <p class="mt-4 text-sm leading-7 text-gray-600">
                                Klik `Lupa Sandi?` pada halaman login, isi username, nama, kontak, dan alasan reset. Permintaan akan masuk ke tab `Reset Password` pada menu Pengaturan.
                            </p>
                            <p class="mt-3 text-sm leading-7 text-gray-600">
                                Owner memproses permintaan tersebut dengan memilih password default berbasis username, misalnya `dokter123`, atau membuat kata sandi baru manual. Jika Anda sudah ingat password dan berhasil masuk, buka Profil lalu batalkan request agar owner tidak memprosesnya. Jika owner lupa sandi, minta developer memperbarui password hash di database development.
                            </p>
                        </div>
                    </div>
                </section>

                <section id="alur-pelayanan" class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                    <div class="flex items-start gap-4">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gray-950 text-white">
                            <i class="bx bx-git-branch text-xl"></i>
                        </span>
                        <div>
                            <h2 class="text-2xl font-extrabold tracking-tight">2. Alur Pelayanan Pasien</h2>
                            <p class="mt-2 text-sm leading-7 text-gray-600">Gunakan urutan ini untuk simulasi atau operasional dasar klinik.</p>
                        </div>
                    </div>

                    <div class="mt-6 grid gap-4">
                        <?php
                        $steps = [
                            ['Pendaftaran', 'Admin membuka menu Pendaftaran, mencari pasien lama atau membuat pasien baru, memilih dokter dan layanan, lalu membuat antrean.', 'Status: waiting_exam'],
                            ['Antrean', 'Petugas atau dokter membuka menu Antrean, memanggil pasien, lalu memulai pemeriksaan saat pasien masuk ruang dokter.', 'Status: called -> in_examination'],
                            ['Pemeriksaan', 'Dokter mengisi keluhan, tanda vital, diagnosis, tindakan, catatan, dan resep jika diperlukan.', 'Status: waiting_pharmacy atau waiting_payment'],
                            ['Apotek', 'Petugas apotek melihat resep masuk, menandai obat sedang disiapkan, lalu menyelesaikan resep.', 'Status resep: pending -> preparing -> completed'],
                            ['Pembayaran', 'Kasir membuka detail tagihan, memilih metode pembayaran, dan mengonfirmasi pelunasan.', 'Status pembayaran: paid'],
                        ];
                        ?>
                        <?php foreach ($steps as $index => [$title, $description, $status]): ?>
                            <div class="grid gap-4 rounded-xl border border-gray-200 bg-gray-50 p-4 md:grid-cols-[52px_1fr_auto] md:items-center">
                                <span class="flex h-11 w-11 items-center justify-center rounded-lg bg-white text-sm font-extrabold text-gray-950 shadow-sm"><?= esc(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)) ?></span>
                                <div>
                                    <h3 class="font-extrabold"><?= esc($title) ?></h3>
                                    <p class="mt-1 text-sm leading-6 text-gray-600"><?= esc($description) ?></p>
                                </div>
                                <span class="w-fit rounded-full border border-gray-200 bg-white px-3 py-1 text-xs font-bold text-gray-500"><?= esc($status) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>

                <section id="panduan-role" class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                    <div class="flex items-start gap-4">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gray-950 text-white">
                            <i class="bx bx-user-check text-xl"></i>
                        </span>
                        <div>
                            <h2 class="text-2xl font-extrabold tracking-tight">3. Panduan Berdasarkan Role</h2>
                            <p class="mt-2 text-sm leading-7 text-gray-600">Menu yang terlihat bergantung pada permission pengguna. Owner memiliki akses penuh.</p>
                        </div>
                    </div>

                    <div class="mt-6 grid gap-4 md:grid-cols-2">
                        <?php
                        $roles = [
                            ['Admin / Front Office', 'Gunakan Pendaftaran, Data Pasien, dan Data Dokter untuk menyiapkan kunjungan pasien.'],
                            ['Dokter', 'Gunakan Antrean dan Pemeriksaan untuk memanggil pasien, mengisi hasil pemeriksaan, serta membuat resep.'],
                            ['Petugas Apotek', 'Gunakan Apotek dan Data Obat untuk memproses resep dan menjaga stok obat.'],
                            ['Kasir', 'Gunakan Pembayaran untuk memeriksa rincian biaya, memilih metode bayar, dan mencetak kwitansi.'],
                            ['Owner', 'Gunakan Laporan, Data Pengguna, dan Pengaturan untuk memantau operasional dan mengatur hak akses.'],
                            ['Profil Akun', 'Semua role dapat membuka Profil untuk memperbarui nama dan mengganti kata sandi sendiri.'],
                        ];
                        ?>
                        <?php foreach ($roles as [$role, $description]): ?>
                            <div class="rounded-xl border border-gray-200 bg-gray-50 p-5">
                                <h3 class="font-extrabold"><?= esc($role) ?></h3>
                                <p class="mt-2 text-sm leading-7 text-gray-600"><?= esc($description) ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>

                <section id="cetak-dokumen" class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                    <div class="flex items-start gap-4">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gray-950 text-white">
                            <i class="bx bx-printer text-xl"></i>
                        </span>
                        <div>
                            <h2 class="text-2xl font-extrabold tracking-tight">4. Cetak Dokumen</h2>
                            <p class="mt-2 text-sm leading-7 text-gray-600">KlinikKu menyediakan preview cetak thermal untuk dokumen yang umum diberikan ke pasien.</p>
                        </div>
                    </div>

                    <div class="mt-6 grid gap-4 md:grid-cols-3">
                        <div class="rounded-xl border border-gray-200 bg-gray-50 p-5">
                            <h3 class="font-extrabold">Struk Antrean</h3>
                            <p class="mt-2 text-sm leading-7 text-gray-600">Muncul setelah pendaftaran kunjungan berhasil.</p>
                        </div>
                        <div class="rounded-xl border border-gray-200 bg-gray-50 p-5">
                            <h3 class="font-extrabold">Salinan Resep</h3>
                            <p class="mt-2 text-sm leading-7 text-gray-600">Muncul setelah resep diselesaikan oleh apotek.</p>
                        </div>
                        <div class="rounded-xl border border-gray-200 bg-gray-50 p-5">
                            <h3 class="font-extrabold">Kwitansi Pembayaran</h3>
                            <p class="mt-2 text-sm leading-7 text-gray-600">Muncul setelah kasir mengonfirmasi pembayaran.</p>
                        </div>
                    </div>
                </section>

                <section id="bantuan-teknis" class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                    <div class="flex items-start gap-4">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gray-950 text-white">
                            <i class="bx bx-support text-xl"></i>
                        </span>
                        <div>
                            <h2 class="text-2xl font-extrabold tracking-tight">5. Bantuan Teknis</h2>
                            <p class="mt-2 text-sm leading-7 text-gray-600">Gunakan daftar ini untuk menangani kendala umum sebelum menghubungi developer.</p>
                        </div>
                    </div>

                    <div class="mt-6 divide-y divide-gray-200 rounded-xl border border-gray-200 bg-gray-50">
                        <?php
                        $issues = [
                            ['Tidak bisa login', 'Pastikan username dan kata sandi benar. Jika akun nonaktif, owner perlu mengaktifkannya dari Data Pengguna.'],
                            ['Menu tidak muncul', 'Menu mengikuti permission. Minta owner memeriksa Pengaturan > Peran & Izin.'],
                            ['Data tidak berubah setelah aksi', 'Refresh halaman dan cek apakah flash message sukses muncul. Jika tidak, catat langkah yang dilakukan.'],
                            ['Cetak tidak muncul', 'Pastikan pop-up/print dialog browser tidak diblokir dan printer thermal sudah terpasang di sistem operasi.'],
                            ['Aplikasi tidak bisa dibuka lokal', 'Pastikan server development berjalan dengan `php spark serve` dan akses `http://localhost:8080`.'],
                        ];
                        ?>
                        <?php foreach ($issues as [$issue, $solution]): ?>
                            <div class="p-4">
                                <h3 class="font-extrabold"><?= esc($issue) ?></h3>
                                <p class="mt-1 text-sm leading-7 text-gray-600"><?= esc($solution) ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>

                <section id="tips-aman" class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                    <div class="flex items-start gap-4">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gray-950 text-white">
                            <i class="bx bx-shield-quarter text-xl"></i>
                        </span>
                        <div>
                            <h2 class="text-2xl font-extrabold tracking-tight">6. Tips Penggunaan Aman</h2>
                            <p class="mt-2 text-sm leading-7 text-gray-600">Beberapa kebiasaan kecil membuat data klinik lebih rapi dan aman.</p>
                        </div>
                    </div>

                    <ul class="mt-6 grid gap-3 text-sm leading-7 text-gray-600 md:grid-cols-2">
                        <li class="rounded-xl border border-gray-200 bg-gray-50 p-4">Gunakan akun masing-masing staf, jangan berbagi akun untuk operasional harian.</li>
                        <li class="rounded-xl border border-gray-200 bg-gray-50 p-4">Klik Keluar setelah selesai memakai komputer bersama.</li>
                        <li class="rounded-xl border border-gray-200 bg-gray-50 p-4">Periksa nama pasien dan nomor antrean sebelum memproses pemeriksaan, resep, atau pembayaran.</li>
                        <li class="rounded-xl border border-gray-200 bg-gray-50 p-4">Gunakan Pengaturan untuk mengelola spesialisasi, jadwal praktik, dan izin akses, bukan mengubah kode.</li>
                    </ul>
                </section>
            </div>
        </section>
    </main>

    <footer class="border-t border-gray-200 bg-white py-8">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-4 text-center sm:px-6 md:flex-row md:text-left lg:px-8">
            <p class="text-sm font-semibold text-gray-500">&copy; <?= date('Y') ?> KlinikKu. Panduan pengguna aplikasi klinik.</p>
            <a href="/login" class="text-sm font-bold text-gray-950 underline decoration-gray-300 underline-offset-4 hover:decoration-gray-950">Kembali ke Login</a>
        </div>
    </footer>
</body>
</html>
