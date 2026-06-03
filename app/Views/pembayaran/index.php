<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$paymentsByVisit = [];
foreach ($payments as $payment) {
    $paymentsByVisit[(int) $payment['visit_id']] = $payment;
}

$totalTagihan = 0;
foreach ($visits as $visit) {
    $totalTagihan += (int) ($paymentsByVisit[(int) $visit['id']]['total_amount'] ?? 0);
}

$summaryCards = [
    [
        'label' => 'Siap Bayar',
        'value' => count($visits),
        'icon' => 'bx-wallet',
        'description' => 'Pasien menunggu kasir',
    ],
    [
        'label' => 'Total Tagihan',
        'value' => format_rupiah($totalTagihan),
        'icon' => 'bx-receipt',
        'description' => 'Akumulasi tagihan terbuka',
    ],
    [
        'label' => 'Metode',
        'value' => '3',
        'icon' => 'bx-credit-card',
        'description' => 'Cash, QRIS, transfer',
    ],
];
?>

<div class="space-y-6">
    <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2 rounded-full border border-gray-200 bg-gray-50 px-3 py-1 text-xs font-medium text-gray-600">
                    <i class="bx bx-wallet text-base"></i>
                    Workspace Kasir
                </div>
                <h1 class="mt-4 text-2xl font-semibold tracking-tight text-gray-950">Pembayaran</h1>
                <p class="mt-2 text-sm leading-6 text-gray-500">Kelola pasien yang sudah selesai pemeriksaan atau apotek dan siap menutup kunjungan di kasir.</p>
            </div>
            <a href="/laporan" class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-950 focus:ring-offset-2">
                <i class="bx bx-line-chart text-base"></i>
                Lihat Laporan
            </a>
        </div>
    </section>

    <section class="grid gap-4 md:grid-cols-3">
        <?php foreach ($summaryCards as $card): ?>
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-gray-500"><?= esc($card['label']) ?></p>
                        <p class="mt-2 text-2xl font-semibold tracking-tight text-gray-950"><?= esc($card['value']) ?></p>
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
        <div class="border-b border-gray-200 p-5">
            <h2 class="text-base font-semibold text-gray-950">Daftar Tagihan</h2>
            <p class="mt-1 text-sm text-gray-500">Buka detail tagihan untuk memilih metode pembayaran dan konfirmasi transaksi.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">No Antrean</th>
                        <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Pasien</th>
                        <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Dokter</th>
                        <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Layanan</th>
                        <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Tagihan</th>
                        <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Status</th>
                        <th class="px-5 py-3 text-right text-xs font-medium uppercase tracking-wide text-gray-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    <?php if (empty($visits)): ?>
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">
                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full border border-gray-200 bg-gray-50 text-gray-500">
                                    <i class="bx bx-wallet text-2xl"></i>
                                </div>
                                <p class="mt-3 text-sm font-medium text-gray-950">Belum ada tagihan terbuka</p>
                                <p class="mt-1 text-sm text-gray-500">Pasien akan muncul setelah status kunjungan menunggu pembayaran.</p>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($visits as $visit): ?>
                        <?php $payment = $paymentsByVisit[(int) $visit['id']] ?? null; ?>
                        <tr class="transition hover:bg-gray-50">
                            <td class="px-5 py-4 text-sm font-semibold text-gray-950"><?= esc($visit['no_antrean']) ?></td>
                            <td class="px-5 py-4">
                                <p class="text-sm font-medium text-gray-950"><?= esc($visit['patient']['nama'] ?? '-') ?></p>
                                <p class="mt-0.5 text-xs text-gray-500"><?= esc($visit['patient']['no_rm'] ?? '-') ?></p>
                            </td>
                            <td class="px-5 py-4 text-sm text-gray-600"><?= esc($visit['doctor']['nama'] ?? '-') ?></td>
                            <td class="px-5 py-4 text-sm text-gray-600"><?= esc($visit['layanan']) ?></td>
                            <td class="px-5 py-4 text-sm font-medium text-gray-950"><?= esc(format_rupiah($payment['total_amount'] ?? 0)) ?></td>
                            <td class="px-5 py-4 text-sm"><span class="<?= badge_class($visit['status']) ?>"><?= esc(status_label($visit['status'])) ?></span></td>
                            <td class="px-5 py-4 text-right text-sm">
                                <a href="/pembayaran/detail/<?= esc($visit['id']) ?>" class="inline-flex items-center justify-center rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50">
                                    Buka Tagihan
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
