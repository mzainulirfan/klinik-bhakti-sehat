<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$role = session('user_role');
$queueSummary = [
    'waiting_exam' => ['label' => 'Menunggu', 'count' => 0],
    'called' => ['label' => 'Dipanggil', 'count' => 0],
    'in_examination' => ['label' => 'Diperiksa', 'count' => 0],
    'waiting_payment' => ['label' => 'Kasir', 'count' => 0],
];

foreach ($visits as $visit) {
    if (isset($queueSummary[$visit['status']])) {
        $queueSummary[$visit['status']]['count']++;
    }
}

// Personalized Stat Cards based on Role
$statCards = [];
if ($role === 'owner' || $role === 'admin') {
    $statCards = [
        ['label' => 'Total Pasien Hari Ini', 'value' => $stats['today_patients'], 'icon' => 'bx-user', 'hint' => 'Kunjungan terdaftar'],
        ['label' => 'Antrean Aktif', 'value' => $stats['active_queue'], 'icon' => 'bx-list-ol', 'hint' => 'Belum selesai'],
        ['label' => 'Pemeriksaan Selesai', 'value' => $stats['completed_exam'], 'icon' => 'bx-check-circle', 'hint' => 'Selesai hari ini'],
        ['label' => 'Pendapatan Hari Ini', 'value' => format_rupiah($stats['today_revenue']), 'icon' => 'bx-wallet', 'hint' => 'Pembayaran lunas'],
    ];
} elseif ($role === 'dokter') {
    $statCards = [
        ['label' => 'Pasien Menunggu', 'value' => $queueSummary['waiting_exam']['count'], 'icon' => 'bx-time-five', 'hint' => 'Perlu dipanggil'],
        ['label' => 'Sedang Diperiksa', 'value' => $queueSummary['in_examination']['count'], 'icon' => 'bx-pulse', 'hint' => 'Pasien di ruangan'],
        ['label' => 'Selesai Diperiksa', 'value' => $stats['completed_exam'], 'icon' => 'bx-check-double', 'hint' => 'Total hari ini'],
        ['label' => 'Total Antrean', 'value' => $stats['today_patients'], 'icon' => 'bx-group', 'hint' => 'Kunjungan hari ini'],
    ];
} elseif ($role === 'apotek') {
    $statCards = [
        ['label' => 'Resep Baru', 'value' => $queueSummary['waiting_exam']['count'], 'icon' => 'bx-capsule', 'hint' => 'Perlu disiapkan'], // Simplified for logic
        ['label' => 'Total Obat', 'value' => count(dummy_medicines()), 'icon' => 'bx-package', 'hint' => 'Master data obat'],
        ['label' => 'Pasien Hari Ini', 'value' => $stats['today_patients'], 'icon' => 'bx-user', 'hint' => 'Kunjungan hari ini'],
        ['label' => 'Selesai', 'value' => $stats['completed_exam'], 'icon' => 'bx-check-circle', 'hint' => 'Total diselesaikan'],
    ];
} else { // Kasir
    $statCards = [
        ['label' => 'Menunggu Pembayaran', 'value' => $queueSummary['waiting_payment']['count'], 'icon' => 'bx-wallet', 'hint' => 'Siap ke kasir'],
        ['label' => 'Lunas Hari Ini', 'value' => $stats['completed_exam'], 'icon' => 'bx-badge-check', 'hint' => 'Sudah bayar'],
        ['label' => 'Total Pendapatan', 'value' => format_rupiah($stats['today_revenue']), 'icon' => 'bx-money', 'hint' => 'Shift hari ini'],
        ['label' => 'Total Pasien', 'value' => $stats['today_patients'], 'icon' => 'bx-group', 'hint' => 'Kunjungan hari ini'],
    ];
}
?>

<div class="space-y-6">
    <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
            <div>
                <div class="inline-flex items-center rounded-md border border-gray-200 bg-gray-50 px-2.5 py-1 text-xs font-medium text-gray-700">Ringkasan Operasional</div>
                <h1 class="mt-4 text-3xl font-semibold tracking-tight text-gray-950">Halo, <?= esc(session('nama')) ?></h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-gray-500">
                    <?php if ($role === 'dokter'): ?>
                        Pantau antrean pasien dan riwayat medis untuk memberikan diagnosa terbaik hari ini.
                    <?php elseif ($role === 'apotek'): ?>
                        Pastikan ketersediaan stok obat dan siapkan resep pasien dengan teliti.
                    <?php elseif ($role === 'kasir'): ?>
                        Kelola tagihan kunjungan dan konfirmasi pembayaran pasien dengan cepat.
                    <?php else: ?>
                        Pantau aktivitas klinik secara menyeluruh dari pendaftaran hingga laporan keuangan.
                    <?php endif; ?>
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <?php if ($role === 'admin' || $role === 'owner'): ?>
                    <a href="/pendaftaran" class="inline-flex h-9 items-center gap-2 rounded-md bg-gray-950 px-3 text-sm font-medium text-white hover:bg-gray-800">
                        <i class="bx bx-plus text-lg"></i>
                        Kunjungan Baru
                    </a>
                <?php endif; ?>
                <?php if ($role === 'dokter'): ?>
                    <a href="/antrean" class="inline-flex h-9 items-center gap-2 rounded-md bg-gray-950 px-3 text-sm font-medium text-white hover:bg-gray-800">
                        <i class="bx bx-list-ol text-lg"></i>
                        Panggil Antrean
                    </a>
                <?php endif; ?>
                <?php if ($role === 'apotek'): ?>
                    <a href="/apotek" class="inline-flex h-9 items-center gap-2 rounded-md bg-gray-950 px-3 text-sm font-medium text-white hover:bg-gray-800">
                        <i class="bx bx-capsule text-lg"></i>
                        Proses Resep
                    </a>
                <?php endif; ?>
                <?php if ($role === 'kasir'): ?>
                    <a href="/pembayaran" class="inline-flex h-9 items-center gap-2 rounded-md bg-gray-950 px-3 text-sm font-medium text-white hover:bg-gray-800">
                        <i class="bx bx-wallet text-lg"></i>
                        Lihat Tagihan
                    </a>
                <?php endif; ?>
                <?php if ($role === 'owner'): ?>
                    <a href="/laporan" class="inline-flex h-9 items-center gap-2 rounded-md border border-gray-300 bg-white px-3 text-sm font-medium text-gray-900 hover:bg-gray-50">
                        <i class="bx bx-bar-chart-alt-2 text-lg"></i>
                        Laporan
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <?php foreach ($statCards as $card): ?>
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-gray-500"><?= esc($card['label']) ?></p>
                        <p class="mt-2 text-3xl font-semibold tracking-tight text-gray-950"><?= esc((string) $card['value']) ?></p>
                    </div>
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg border border-gray-200 bg-gray-50 text-gray-700">
                        <i class="bx <?= esc($card['icon']) ?> text-xl"></i>
                    </span>
                </div>
                <p class="mt-4 text-xs text-gray-500"><?= esc($card['hint']) ?></p>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="grid gap-6 xl:grid-cols-[1fr_360px]">
        <section class="rounded-xl border border-gray-200 bg-white shadow-sm">
            <div class="flex flex-col gap-3 border-b border-gray-200 p-6 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-base font-semibold text-gray-950">Kunjungan Terbaru</h2>
                    <p class="mt-1 text-sm text-gray-500">Status alur pasien hari ini.</p>
                </div>
                <?php 
                $targetUrl = '/dashboard';
                if ($role === 'dokter') $targetUrl = '/antrean';
                elseif ($role === 'apotek') $targetUrl = '/apotek';
                elseif ($role === 'kasir') $targetUrl = '/pembayaran';
                elseif ($role === 'admin') $targetUrl = '/pendaftaran';
                ?>
                <a href="<?= $targetUrl ?>" class="inline-flex h-9 items-center gap-2 rounded-md border border-gray-300 bg-white px-3 text-sm font-medium text-gray-900 hover:bg-gray-50">
                    Detail Pekerjaan
                    <i class="bx bx-right-arrow-alt text-lg"></i>
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full border-collapse">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">No Antrean</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Pasien</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Jam</th>
                            <?php if ($role === 'kasir' || $role === 'owner'): ?>
                                <th class="px-4 py-3 text-right text-xs font-medium uppercase text-gray-500">Aksi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($visits, 0, 5) as $visit): ?>
                            <tr class="border-b border-gray-100 hover:bg-gray-50">
                                <td class="px-4 py-3 text-sm font-semibold text-gray-950"><?= esc($visit['no_antrean']) ?></td>
                                <td class="px-4 py-3">
                                    <p class="text-sm font-medium text-gray-950"><?= esc($visit['patient']['nama'] ?? '-') ?></p>
                                    <?php if ($role !== 'dokter'): ?>
                                        <p class="text-xs text-gray-500"><?= esc($visit['doctor']['nama'] ?? '-') ?></p>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 py-3 text-sm"><span class="<?= badge_class($visit['status']) ?>"><?= esc(status_label($visit['status'])) ?></span></td>
                                <td class="px-4 py-3 text-sm text-gray-700"><?= esc(format_tanggal($visit['created_at'], true)) ?></td>
                                <?php if ($role === 'kasir' || $role === 'owner'): ?>
                                    <td class="px-4 py-3 text-right">
                                        <?php if ($visit['status'] === 'completed'): ?>
                                            <a href="/pembayaran/cetak/<?= esc($visit['id']) ?>" target="_blank" class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-600 hover:bg-gray-50 hover:text-gray-950 transition shadow-sm" title="Cetak Struk">
                                                <i class="bx bx-printer text-lg"></i>
                                            </a>
                                        <?php elseif ($visit['status'] === 'waiting_payment'): ?>
                                            <a href="/pembayaran/detail/<?= esc($visit['id']) ?>" class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-gray-950 text-white hover:bg-gray-800 transition shadow-sm" title="Proses Pembayaran">
                                                <i class="bx bx-wallet text-lg"></i>
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($visits)): ?>
                            <tr><td colspan="4" class="px-4 py-10 text-center text-sm text-gray-500">Belum ada kunjungan hari ini.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <aside class="space-y-6">
            <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-base font-semibold text-gray-950">Ringkasan Status</h2>
                        <p class="mt-1 text-sm text-gray-500">Antrean aktif hari ini.</p>
                    </div>
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg border border-gray-200 bg-gray-50 text-gray-700">
                        <i class="bx bx-pulse text-xl"></i>
                    </span>
                </div>
                <div class="mt-5 space-y-3">
                    <?php foreach ($queueSummary as $summary): ?>
                        <div class="flex items-center justify-between rounded-lg border border-gray-200 bg-gray-50 px-3 py-2">
                            <span class="text-sm text-gray-700"><?= esc($summary['label']) ?></span>
                            <span class="text-sm font-semibold text-gray-950"><?= esc($summary['count']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <h2 class="text-base font-semibold text-gray-950">Aksi Cepat</h2>
                <div class="mt-4 grid gap-2">
                    <?php if ($role === 'admin' || $role === 'owner'): ?>
                        <a href="/pendaftaran" class="flex items-center justify-between rounded-lg border border-gray-200 px-3 py-2 text-sm font-medium text-gray-900 hover:bg-gray-50">
                            Pendaftaran
                            <i class="bx bx-right-arrow-alt text-lg text-gray-500"></i>
                        </a>
                    <?php endif; ?>
                    <?php if ($role === 'dokter' || $role === 'owner'): ?>
                        <a href="/antrean" class="flex items-center justify-between rounded-lg border border-gray-200 px-3 py-2 text-sm font-medium text-gray-900 hover:bg-gray-50">
                            Antrean Pemeriksaan
                            <i class="bx bx-right-arrow-alt text-lg text-gray-500"></i>
                        </a>
                    <?php endif; ?>
                    <?php if ($role === 'apotek' || $role === 'owner'): ?>
                        <a href="/apotek" class="flex items-center justify-between rounded-lg border border-gray-200 px-3 py-2 text-sm font-medium text-gray-900 hover:bg-gray-50">
                            Apotek / Resep
                            <i class="bx bx-right-arrow-alt text-lg text-gray-500"></i>
                        </a>
                    <?php endif; ?>
                    <?php if ($role === 'kasir' || $role === 'owner'): ?>
                        <a href="/pembayaran" class="flex items-center justify-between rounded-lg border border-gray-200 px-3 py-2 text-sm font-medium text-gray-900 hover:bg-gray-50">
                            Kasir / Pembayaran
                            <i class="bx bx-right-arrow-alt text-lg text-gray-500"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </section>
        </aside>
    </div>
</div>

<?= $this->endSection() ?>
