<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$statusOptions = [
    '' => 'Semua',
    'pending' => 'Menunggu',
    'preparing' => 'Disiapkan',
    'completed' => 'Selesai',
];

$statusCounts = [
    'pending' => 0,
    'preparing' => 0,
    'completed' => 0,
];

foreach ($prescriptions as $prescription) {
    if (isset($statusCounts[$prescription['status']])) {
        $statusCounts[$prescription['status']]++;
    }
}

$summaryCards = [
    [
        'label' => 'Resep Masuk',
        'value' => count($prescriptions),
        'icon' => 'bx-receipt',
        'description' => 'Resep dalam antrean apotek',
    ],
    [
        'label' => 'Menunggu',
        'value' => $statusCounts['pending'],
        'icon' => 'bx-time-five',
        'description' => 'Belum mulai disiapkan',
    ],
    [
        'label' => 'Disiapkan',
        'value' => $statusCounts['preparing'],
        'icon' => 'bx-loader-circle',
        'description' => 'Sedang diproses petugas',
    ],
    [
        'label' => 'Selesai',
        'value' => $statusCounts['completed'],
        'icon' => 'bx-check-circle',
        'description' => 'Siap lanjut pembayaran',
    ],
];
?>

<div class="space-y-6">
    <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2 rounded-full border border-gray-200 bg-gray-50 px-3 py-1 text-xs font-medium text-gray-600">
                    <i class="bx bx-capsule text-base"></i>
                    Workspace Apotek
                </div>
                <h1 class="mt-4 text-2xl font-semibold tracking-tight text-gray-950">Resep Masuk</h1>
                <p class="mt-2 text-sm leading-6 text-gray-500">Pantau resep dari ruang pemeriksaan, siapkan obat, lalu selesaikan resep agar pasien bisa lanjut ke pembayaran.</p>
            </div>
            <a href="/obat" class="inline-flex items-center justify-center gap-2 rounded-lg bg-gray-950 px-4 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-950 focus:ring-offset-2">
                <i class="bx bx-package text-base"></i>
                Stok Obat
            </a>
        </div>
    </section>

    <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <?php foreach ($summaryCards as $card): ?>
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-gray-500"><?= esc($card['label']) ?></p>
                        <p class="mt-2 text-3xl font-semibold tracking-tight text-gray-950"><?= esc($card['value']) ?></p>
                    </div>
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-gray-200 bg-gray-50 text-gray-700">
                        <i class="bx <?= esc($card['icon']) ?> text-xl"></i>
                    </span>
                </div>
                <p class="mt-3 text-xs text-gray-500"><?= esc($card['description']) ?></p>
            </div>
        <?php endforeach; ?>
    </section>

    <section class="rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="flex flex-col gap-4 border-b border-gray-200 p-5 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-base font-semibold text-gray-950">Daftar Resep</h2>
                <p class="mt-1 text-sm text-gray-500">Filter berdasarkan status proses apotek.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <?php foreach ($statusOptions as $key => $label): ?>
                    <a href="/apotek<?= $key !== '' ? '?status=' . esc($key) : '' ?>" class="<?= $status === $key ? 'bg-gray-950 text-white shadow-sm' : 'border border-gray-200 bg-white text-gray-700 hover:bg-gray-50' ?> inline-flex items-center rounded-lg px-3 py-2 text-sm font-medium transition">
                        <?= esc($label) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">No Antrean</th>
                        <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Pasien</th>
                        <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Dokter</th>
                        <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Item</th>
                        <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Status</th>
                        <th class="px-5 py-3 text-right text-xs font-medium uppercase tracking-wide text-gray-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    <?php if (empty($prescriptions)): ?>
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center">
                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full border border-gray-200 bg-gray-50 text-gray-500">
                                    <i class="bx bx-receipt text-2xl"></i>
                                </div>
                                <p class="mt-3 text-sm font-medium text-gray-950">Tidak ada resep</p>
                                <p class="mt-1 text-sm text-gray-500">Resep dengan filter ini belum tersedia.</p>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($prescriptions as $prescription): ?>
                        <tr class="transition hover:bg-gray-50">
                            <td class="px-5 py-4 text-sm font-semibold text-gray-950"><?= esc($prescription['visit']['no_antrean'] ?? '-') ?></td>
                            <td class="px-5 py-4">
                                <p class="text-sm font-medium text-gray-950"><?= esc($prescription['visit']['patient']['nama'] ?? '-') ?></p>
                                <p class="mt-0.5 text-xs text-gray-500"><?= esc($prescription['visit']['patient']['no_rm'] ?? '-') ?></p>
                            </td>
                            <td class="px-5 py-4 text-sm text-gray-600"><?= esc($prescription['visit']['doctor']['nama'] ?? '-') ?></td>
                            <td class="px-5 py-4 text-sm text-gray-600"><?= count($prescription['items']) ?> obat</td>
                            <td class="px-5 py-4 text-sm"><span class="<?= badge_class($prescription['status']) ?>"><?= esc(status_label($prescription['status'])) ?></span></td>
                            <td class="px-5 py-4 text-right text-sm">
                                <a href="/apotek/detail/<?= esc($prescription['id']) ?>" class="inline-flex items-center justify-center rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<?= $this->endSection() ?>
