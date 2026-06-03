<!doctype html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>KlinikKu - Manajemen Klinik dari Pendaftaran sampai Pembayaran</title>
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
                    <span class="hidden text-xs font-medium text-gray-500 sm:block">Manajemen Klinik</span>
                </span>
            </a>

            <nav class="hidden items-center gap-7 md:flex">
                <a href="#fitur" class="text-sm font-semibold text-gray-600 hover:text-gray-950">Fitur</a>
                <a href="#alur" class="text-sm font-semibold text-gray-600 hover:text-gray-950">Alur</a>
                <a href="#role" class="text-sm font-semibold text-gray-600 hover:text-gray-950">Role</a>
                <a href="#teknologi" class="text-sm font-semibold text-gray-600 hover:text-gray-950">Teknologi</a>
            </nav>

            <div class="flex items-center gap-2">
                <a href="/login" class="hidden rounded-md px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-100 sm:inline-flex">Masuk</a>
                <a href="/login" class="inline-flex h-10 items-center justify-center rounded-md bg-gray-950 px-4 text-sm font-semibold text-white shadow-sm transition hover:bg-gray-800">
                    Buka Aplikasi
                </a>
            </div>
        </div>
    </header>

    <main>
        <section class="relative overflow-hidden border-b border-gray-200 bg-white">
            <div class="absolute inset-0 bg-[linear-gradient(to_right,#f3f4f6_1px,transparent_1px),linear-gradient(to_bottom,#f3f4f6_1px,transparent_1px)] bg-[size:56px_56px] opacity-70"></div>
            <div class="relative mx-auto grid max-w-7xl gap-12 px-4 py-16 sm:px-6 lg:grid-cols-[0.95fr_1.05fr] lg:px-8 lg:py-24">
                <div class="flex flex-col justify-center">
                    <div class="mb-6 inline-flex w-fit items-center gap-2 rounded-full border border-gray-200 bg-white px-3 py-1.5 text-xs font-bold uppercase tracking-[0.18em] text-gray-600 shadow-sm">
                        <span class="h-2 w-2 rounded-full bg-green-500"></span>
                        Terverifikasi lokal 1 Juni 2026
                    </div>

                    <h1 class="max-w-3xl text-4xl font-extrabold tracking-tight text-gray-950 sm:text-5xl lg:text-6xl">
                        Satu layar untuk mengatur ritme klinik harian.
                    </h1>
                    <p class="mt-6 max-w-2xl text-base leading-8 text-gray-600 sm:text-lg">
                        KlinikKu menyatukan pendaftaran, antrean, pemeriksaan, resep, pembayaran, laporan, dan pengaturan akses dalam aplikasi CodeIgniter 4 yang ringan dan siap didemonstrasikan.
                    </p>

                    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                        <a href="/login" class="inline-flex h-12 items-center justify-center gap-2 rounded-lg bg-gray-950 px-6 text-sm font-bold text-white shadow-lg shadow-gray-200 transition hover:bg-gray-800">
                            Masuk ke Dashboard
                            <i class="bx bx-right-arrow-alt text-xl"></i>
                        </a>
                        <a href="#alur" class="inline-flex h-12 items-center justify-center rounded-lg border border-gray-300 bg-white px-6 text-sm font-bold text-gray-800 shadow-sm transition hover:bg-gray-50">
                            Lihat Alur Kerja
                        </a>
                    </div>

                    <dl class="mt-10 grid max-w-xl grid-cols-3 gap-3">
                        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
                            <dt class="text-xs font-semibold text-gray-500">Modul</dt>
                            <dd class="mt-1 text-2xl font-extrabold">13</dd>
                        </div>
                        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
                            <dt class="text-xs font-semibold text-gray-500">User Demo</dt>
                            <dd class="mt-1 text-2xl font-extrabold">8</dd>
                        </div>
                        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
                            <dt class="text-xs font-semibold text-gray-500">DB</dt>
                            <dd class="mt-1 text-2xl font-extrabold">SQLite</dd>
                        </div>
                    </dl>
                </div>

                <div class="relative">
                    <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-gray-200 blur-3xl"></div>
                    <div class="relative rounded-2xl border border-gray-200 bg-gray-950 p-2 shadow-2xl shadow-gray-200">
                        <div class="overflow-hidden rounded-xl bg-white">
                            <div class="flex items-center justify-between border-b border-gray-200 px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <span class="h-3 w-3 rounded-full bg-red-400"></span>
                                    <span class="h-3 w-3 rounded-full bg-yellow-400"></span>
                                    <span class="h-3 w-3 rounded-full bg-green-400"></span>
                                </div>
                                <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-500">/dashboard</span>
                            </div>

                            <div class="grid min-h-[440px] grid-cols-[72px_1fr] bg-gray-50 sm:grid-cols-[180px_1fr]">
                                <aside class="border-r border-gray-200 bg-white p-3">
                                    <div class="mb-5 flex items-center gap-2">
                                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-gray-950 text-white">
                                            <i class="bx bx-plus-medical"></i>
                                        </span>
                                        <span class="hidden text-sm font-bold sm:inline">KlinikKu</span>
                                    </div>
                                    <?php
                                    $mockMenus = [
                                        ['Dashboard', 'bx-grid-alt', true],
                                        ['Pendaftaran', 'bx-user-plus', false],
                                        ['Antrean', 'bx-list-ol', false],
                                        ['Apotek', 'bx-capsule', false],
                                        ['Pembayaran', 'bx-wallet', false],
                                    ];
                                    ?>
                                    <div class="space-y-1.5">
                                        <?php foreach ($mockMenus as [$label, $icon, $active]): ?>
                                            <div class="<?= $active ? 'bg-gray-950 text-white' : 'text-gray-500' ?> flex items-center gap-2 rounded-lg px-2.5 py-2 text-xs font-semibold">
                                                <i class="bx <?= esc($icon) ?> text-base"></i>
                                                <span class="hidden sm:inline"><?= esc($label) ?></span>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </aside>

                                <section class="min-w-0 p-4 sm:p-5">
                                    <div class="mb-5 flex items-start justify-between gap-3">
                                        <div>
                                            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-gray-400">Dashboard operasional</p>
                                            <h2 class="mt-1 text-xl font-extrabold">Kondisi Klinik Hari Ini</h2>
                                        </div>
                                        <span class="rounded-md bg-white px-3 py-2 text-xs font-bold shadow-sm">Owner</span>
                                    </div>

                                    <div class="grid grid-cols-2 gap-3">
                                        <?php
                                        $stats = [
                                            ['Pasien', '11', 'bx-id-card'],
                                            ['Antrean', '6', 'bx-list-check'],
                                            ['Selesai', '9', 'bx-check-circle'],
                                            ['Revenue', 'Rp 1,2jt', 'bx-wallet'],
                                        ];
                                        ?>
                                        <?php foreach ($stats as [$label, $value, $icon]): ?>
                                            <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                                                <div class="flex items-center justify-between gap-2">
                                                    <span class="text-xs font-semibold text-gray-500"><?= esc($label) ?></span>
                                                    <i class="bx <?= esc($icon) ?> text-lg text-gray-400"></i>
                                                </div>
                                                <p class="mt-2 text-xl font-extrabold"><?= esc($value) ?></p>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>

                                    <div class="mt-4 rounded-xl border border-gray-200 bg-white shadow-sm">
                                        <div class="flex items-center justify-between border-b border-gray-100 px-4 py-3">
                                            <h3 class="text-sm font-bold">Pasien Terbaru</h3>
                                            <span class="text-xs font-semibold text-gray-400">Live</span>
                                        </div>
                                        <div class="divide-y divide-gray-100">
                                            <?php
                                            $patients = [
                                                ['A001', 'Budi Santoso', 'waiting_exam'],
                                                ['A002', 'Siti Aminah', 'called'],
                                                ['A003', 'Dewi Lestari', 'waiting_payment'],
                                            ];
                                            ?>
                                            <?php foreach ($patients as [$queue, $name, $status]): ?>
                                                <div class="grid grid-cols-[52px_1fr_auto] items-center gap-3 px-4 py-3 text-xs">
                                                    <span class="font-extrabold"><?= esc($queue) ?></span>
                                                    <span class="truncate font-semibold text-gray-700"><?= esc($name) ?></span>
                                                    <span class="rounded-full bg-gray-100 px-2 py-1 font-bold text-gray-600"><?= esc($status) ?></span>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </section>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="fitur" class="py-16 sm:py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mb-10 max-w-2xl">
                    <p class="text-xs font-extrabold uppercase tracking-[0.24em] text-gray-400">Fitur Operasional</p>
                    <h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">Dibangun sesuai alur kerja klinik kecil.</h2>
                    <p class="mt-4 text-sm leading-7 text-gray-600">Setiap modul dibuat sebagai alat kerja yang langsung bisa dipakai staf, bukan sekadar halaman demo.</p>
                </div>

                <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                    <?php
                    $features = [
                        ['bx-user-plus', 'Pendaftaran Cepat', 'Pasien baru dan lama masuk ke antrean dokter dengan nomor antrean otomatis.'],
                        ['bx-clipboard', 'Pemeriksaan Dokter', 'Keluhan, tanda vital, diagnosis, tindakan, dan resep dicatat dalam satu form.'],
                        ['bx-capsule', 'Apotek Terhubung', 'Resep dari dokter langsung muncul untuk disiapkan dan diselesaikan petugas apotek.'],
                        ['bx-receipt', 'Kwitansi Thermal', 'Struk antrean, salinan resep, dan kwitansi pembayaran dapat dicetak dari modal preview.'],
                        ['bx-shield-quarter', 'Permission RBAC', 'Owner mengatur hak akses tiap role lewat permission yang tersimpan di database.'],
                        ['bx-bar-chart-alt-2', 'Laporan Ringkas', 'Pantau pendapatan, kunjungan, dan komposisi pembayaran berdasarkan periode.'],
                    ];
                    ?>
                    <?php foreach ($features as [$icon, $title, $description]): ?>
                        <article class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                            <div class="mb-5 flex h-11 w-11 items-center justify-center rounded-lg bg-gray-950 text-white">
                                <i class="bx <?= esc($icon) ?> text-xl"></i>
                            </div>
                            <h3 class="text-base font-extrabold"><?= esc($title) ?></h3>
                            <p class="mt-3 text-sm leading-7 text-gray-600"><?= esc($description) ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section id="alur" class="border-y border-gray-200 bg-white py-16 sm:py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid gap-10 lg:grid-cols-[0.85fr_1.15fr] lg:items-start">
                    <div>
                        <p class="text-xs font-extrabold uppercase tracking-[0.24em] text-gray-400">Alur Kerja</p>
                        <h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">Dari pintu depan sampai pasien pulang.</h2>
                        <p class="mt-4 text-sm leading-7 text-gray-600">Status kunjungan mengalir dari pendaftaran, dokter, apotek, sampai kasir sehingga setiap staf tahu aksi berikutnya.</p>
                    </div>

                    <div class="grid gap-3">
                        <?php
                        $steps = [
                            ['01', 'Pendaftaran', 'Admin membuat kunjungan, memilih dokter, dan mencetak struk antrean.', 'registered -> waiting_exam'],
                            ['02', 'Antrean & Pemeriksaan', 'Dokter memanggil pasien, memulai pemeriksaan, lalu menyimpan diagnosis dan resep.', 'called -> in_examination'],
                            ['03', 'Apotek', 'Petugas memproses resep, menyiapkan obat, dan mengarahkan pasien ke kasir.', 'pending -> completed'],
                            ['04', 'Pembayaran', 'Kasir mengonfirmasi metode bayar dan mencetak kwitansi plus salinan resep.', 'unpaid -> paid'],
                        ];
                        ?>
                        <?php foreach ($steps as [$number, $title, $description, $status]): ?>
                            <div class="grid gap-4 rounded-xl border border-gray-200 bg-gray-50 p-4 sm:grid-cols-[56px_1fr_auto] sm:items-center">
                                <span class="flex h-12 w-12 items-center justify-center rounded-lg bg-gray-950 text-sm font-extrabold text-white"><?= esc($number) ?></span>
                                <div>
                                    <h3 class="font-extrabold"><?= esc($title) ?></h3>
                                    <p class="mt-1 text-sm leading-6 text-gray-600"><?= esc($description) ?></p>
                                </div>
                                <span class="w-fit rounded-full border border-gray-200 bg-white px-3 py-1 text-xs font-bold text-gray-500"><?= esc($status) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>

        <section id="role" class="py-16 sm:py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mb-10 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                    <div>
                        <p class="text-xs font-extrabold uppercase tracking-[0.24em] text-gray-400">Role & Permission</p>
                        <h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">Setiap staf melihat area kerjanya.</h2>
                    </div>
                    <p class="max-w-xl text-sm leading-7 text-gray-600">Menu sidebar dan akses route dikontrol oleh permission yang dimuat ke session saat login.</p>
                </div>

                <div class="grid gap-4 md:grid-cols-5">
                    <?php
                    $roles = [
                        ['Admin', 'Pendaftaran, pasien, dokter'],
                        ['Dokter', 'Antrean dan pemeriksaan pribadi'],
                        ['Apotek', 'Resep dan stok obat'],
                        ['Kasir', 'Tagihan dan pembayaran'],
                        ['Owner', 'Laporan, user, pengaturan'],
                    ];
                    ?>
                    <?php foreach ($roles as [$role, $scope]): ?>
                        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                            <div class="mb-4 flex h-10 w-10 items-center justify-center rounded-lg bg-gray-100 text-gray-700">
                                <i class="bx bx-user text-xl"></i>
                            </div>
                            <h3 class="font-extrabold"><?= esc($role) ?></h3>
                            <p class="mt-2 text-xs leading-6 text-gray-500"><?= esc($scope) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section id="teknologi" class="border-y border-gray-200 bg-gray-950 py-16 text-white sm:py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid gap-10 lg:grid-cols-[0.9fr_1.1fr] lg:items-center">
                    <div>
                        <p class="text-xs font-extrabold uppercase tracking-[0.24em] text-gray-500">Fondasi Teknis</p>
                        <h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">Ringan untuk demo, jelas untuk dikembangkan.</h2>
                        <p class="mt-4 text-sm leading-7 text-gray-400">Stack dibuat sederhana: CodeIgniter 4, SQLite, Tailwind Play CDN, Boxicons, dan Vanilla JS. Tidak ada framework frontend berat pada MVP.</p>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2">
                        <?php
                        $techs = [
                            ['CodeIgniter 4.7.3', 'MVC, routing, migration, model'],
                            ['SQLite3', 'Database lokal di writable/database.sqlite'],
                            ['Tailwind CSS', 'Utility class untuk UI monokrom'],
                            ['Vanilla JS', 'Interaksi ringan untuk sidebar dan dropdown'],
                        ];
                        ?>
                        <?php foreach ($techs as [$name, $detail]): ?>
                            <div class="rounded-xl border border-white/10 bg-white/5 p-5">
                                <h3 class="font-extrabold"><?= esc($name) ?></h3>
                                <p class="mt-2 text-sm leading-6 text-gray-400"><?= esc($detail) ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>

        <section class="bg-white py-16 sm:py-20">
            <div class="mx-auto max-w-5xl px-4 text-center sm:px-6 lg:px-8">
                <div class="rounded-2xl border border-gray-200 bg-gray-50 px-6 py-12 shadow-sm sm:px-10">
                    <p class="text-xs font-extrabold uppercase tracking-[0.24em] text-gray-400">Siap Dicoba</p>
                    <h2 class="mx-auto mt-3 max-w-3xl text-3xl font-extrabold tracking-tight sm:text-4xl">Masuk sebagai owner dan lihat seluruh alur KlinikKu.</h2>
                    <p class="mx-auto mt-4 max-w-2xl text-sm leading-7 text-gray-600">Gunakan akun demo dari seeder untuk menguji dashboard, permission, pendaftaran, pemeriksaan, apotek, pembayaran, dan laporan.</p>
                    <div class="mt-8 flex flex-col items-center justify-center gap-3 sm:flex-row">
                        <a href="/login" class="inline-flex h-12 items-center justify-center rounded-lg bg-gray-950 px-6 text-sm font-bold text-white shadow-sm hover:bg-gray-800">
                            Buka Halaman Login
                        </a>
                        <span class="rounded-lg border border-gray-200 bg-white px-4 py-3 text-xs font-semibold text-gray-500">
                            Akun demo tersedia di README project
                        </span>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t border-gray-200 bg-gray-50 py-10">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-4 text-center sm:px-6 md:flex-row md:text-left lg:px-8">
            <div class="flex items-center gap-3">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-gray-950 text-white">
                    <i class="bx bx-plus-medical"></i>
                </span>
                <span class="font-extrabold">KlinikKu</span>
            </div>
            <p class="text-sm font-medium text-gray-500">&copy; <?= date('Y') ?> KlinikKu. Aplikasi manajemen klinik berbasis CodeIgniter 4.</p>
        </div>
    </footer>
</body>
</html>
