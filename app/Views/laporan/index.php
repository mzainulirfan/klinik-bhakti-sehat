<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<style>
    .period-card input:checked + .period-card-body .period-card-hint {
        color: rgb(209 213 219);
    }
</style>

<?php
$periodeOptions = [
    'today' => ['label' => 'Hari ini', 'hint' => 'Data operasional tanggal berjalan'],
    '7days' => ['label' => '7 hari terakhir', 'hint' => 'Satu pekan terakhir termasuk hari ini'],
    '30days' => ['label' => '30 hari terakhir', 'hint' => 'Performa klinik satu bulan terakhir'],
    'custom' => ['label' => 'Rentang tanggal', 'hint' => 'Pilih tanggal awal dan akhir sendiri'],
];

$activePeriode = $periode ?? 'today';
$activePeriodeLabel = $periodeOptions[$activePeriode]['label'] ?? 'Hari ini';
$periodRange = format_tanggal($dari) . ' - ' . format_tanggal($sampai);
$paidCount = $summary['paid'] ?? 0;
$unpaidCount = $summary['unpaid'] ?? 0;
$totalTransactions = $summary['transactions'] ?? 0;
$cashCount = $summary['cash'] ?? 0;
$qrisCount = $summary['qris'] ?? 0;
$transferCount = $summary['transfer'] ?? 0;

$summaryCards = [
    ['label' => 'Total Pasien', 'value' => $summary['patients'], 'icon' => 'bx-user', 'hint' => 'Seluruh pasien terdaftar'],
    ['label' => 'Total Kunjungan', 'value' => $summary['visits'], 'icon' => 'bx-list-check', 'hint' => 'Kunjungan pada periode aktif'],
    ['label' => 'Total Pendapatan', 'value' => format_rupiah($summary['revenue']), 'icon' => 'bx-wallet', 'hint' => 'Pembayaran lunas'],
    ['label' => 'Rata-rata Per Hari', 'value' => format_rupiah($summary['average']), 'icon' => 'bx-trending-up', 'hint' => 'Pendapatan dibagi jumlah hari'],
];
?>

<div class="space-y-6">
    <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 bg-gray-50/70 px-6 py-4">
            <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                <div class="inline-flex w-fit items-center gap-2 rounded-md border border-gray-200 bg-white px-2.5 py-1 text-xs font-medium text-gray-700">
                    <i class="bx bx-bar-chart-alt-2 text-base"></i>
                    Owner / Manajemen
                </div>
                <div class="inline-flex w-fit items-center gap-2 rounded-md border border-gray-200 bg-white px-2.5 py-1 text-xs font-medium text-gray-700">
                    <i class="bx bx-calendar text-base"></i>
                    <?= esc($activePeriodeLabel) ?>: <?= esc($periodRange) ?>
                </div>
            </div>
        </div>
        <div class="p-6">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between">
                <div>
                    <h1 class="text-3xl font-semibold tracking-tight text-gray-950">Laporan Operasional</h1>
                    <p class="mt-2 max-w-2xl text-sm leading-6 text-gray-500">
                        Pantau transaksi pembayaran, pendapatan, dan volume kunjungan KlinikKu dalam periode yang dipilih.
                    </p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <button type="button" disabled class="inline-flex h-9 cursor-not-allowed items-center gap-2 rounded-md border border-gray-200 bg-gray-50 px-3 text-sm font-medium text-gray-400">
                        <i class="bx bx-download text-lg"></i>
                        Export
                    </button>
                    <a href="/dashboard" class="inline-flex h-9 items-center gap-2 rounded-md bg-gray-950 px-3 text-sm font-medium text-white hover:bg-gray-800">
                        <i class="bx bx-grid-alt text-lg"></i>
                        Dashboard
                    </a>
                </div>
            </div>

            <div class="mt-6 grid gap-3 sm:grid-cols-3">
                <div class="rounded-lg border border-gray-200 bg-gray-50 p-4">
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Transaksi</p>
                    <p class="mt-2 text-2xl font-semibold text-gray-950"><?= esc((string) $totalTransactions) ?></p>
                </div>
                <div class="rounded-lg border border-gray-200 bg-gray-50 p-4">
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Lunas</p>
                    <p class="mt-2 text-2xl font-semibold text-gray-950"><?= esc((string) $paidCount) ?></p>
                </div>
                <div class="rounded-lg border border-gray-200 bg-gray-50 p-4">
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Belum Lunas</p>
                    <p class="mt-2 text-2xl font-semibold text-gray-950"><?= esc((string) $unpaidCount) ?></p>
                </div>
            </div>
        </div>
    </section>

    <form class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm" method="get" action="/laporan">
        <div class="flex flex-col gap-5">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <h2 class="text-base font-semibold text-gray-950">Filter Periode</h2>
                    <p class="mt-1 text-sm text-gray-500">Pilih preset cepat atau gunakan rentang tanggal manual.</p>
                </div>
                <button class="inline-flex h-10 w-fit items-center justify-center gap-2 rounded-md bg-gray-950 px-4 text-sm font-medium text-white hover:bg-gray-800">
                    <i class="bx bx-filter-alt text-lg"></i>
                    Terapkan
                </button>
            </div>

            <div class="grid gap-3 md:grid-cols-4">
                <?php foreach ($periodeOptions as $key => $option): ?>
                    <label class="period-card relative cursor-pointer">
                        <input type="radio" name="periode" value="<?= esc($key) ?>" class="peer sr-only" <?= $activePeriode === $key ? 'checked' : '' ?>>
                        <span class="period-card-body block rounded-lg border border-gray-200 bg-white p-4 transition hover:bg-gray-50 peer-checked:border-gray-950 peer-checked:bg-gray-950 peer-checked:text-white">
                            <span class="block text-sm font-semibold"><?= esc($option['label']) ?></span>
                            <span class="period-card-hint mt-1 block text-xs leading-5 text-gray-500"><?= esc($option['hint']) ?></span>
                        </span>
                    </label>
                <?php endforeach; ?>
            </div>

            <div id="custom-date-range" class="custom-date-field grid gap-3 rounded-lg border border-gray-200 bg-gray-50 p-4 md:grid-cols-[1fr_1fr]">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-900">Dari Tanggal</label>
                    <input type="date" name="dari" class="h-10 w-full rounded-md border border-gray-300 bg-white px-3 text-sm focus:outline-none focus:ring-2 focus:ring-gray-950" value="<?= esc($dari) ?>">
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-900">Sampai Tanggal</label>
                    <input type="date" name="sampai" class="h-10 w-full rounded-md border border-gray-300 bg-white px-3 text-sm focus:outline-none focus:ring-2 focus:ring-gray-950" value="<?= esc($sampai) ?>">
                </div>
            </div>
        </div>
    </form>

    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <?php foreach ($summaryCards as $card): ?>
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-gray-500"><?= esc($card['label']) ?></p>
                        <p class="mt-2 text-2xl font-semibold tracking-tight text-gray-950"><?= esc((string) $card['value']) ?></p>
                    </div>
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg border border-gray-200 bg-gray-50 text-gray-700">
                        <i class="bx <?= esc($card['icon']) ?> text-xl"></i>
                    </span>
                </div>
                <p class="mt-4 text-xs text-gray-500"><?= esc($card['hint']) ?></p>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="grid gap-6 xl:grid-cols-[1fr_320px]">
        <section class="rounded-xl border border-gray-200 bg-white shadow-sm">
            <div class="flex flex-col gap-3 border-b border-gray-200 p-6 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-base font-semibold text-gray-950">Transaksi Pembayaran</h2>
                    <p class="mt-1 text-sm text-gray-500">Daftar pembayaran sesuai periode aktif.</p>
                </div>
                <span class="inline-flex w-fit items-center gap-2 rounded-md border border-gray-200 bg-gray-50 px-2.5 py-1 text-xs font-medium text-gray-700">
                    <i class="bx bx-receipt text-base"></i>
                    <?= esc((string) $totalTransactions) ?> transaksi
                </span>
            </div>

            <?php if (empty($payments)): ?>
                <div class="flex flex-col items-center justify-center px-6 py-16 text-center">
                    <span class="flex h-12 w-12 items-center justify-center rounded-full border border-gray-200 bg-gray-50 text-gray-700">
                        <i class="bx bx-receipt text-2xl"></i>
                    </span>
                    <h3 class="mt-4 text-sm font-semibold text-gray-950">Belum ada transaksi</h3>
                    <p class="mt-1 max-w-sm text-sm text-gray-500">Tidak ada pembayaran yang tercatat pada periode ini.</p>
                </div>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Tanggal</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Pasien</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Metode</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Status</th>
                                <th class="px-4 py-3 text-right text-xs font-medium uppercase text-gray-500">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($payments as $payment): ?>
                                <tr class="border-b border-gray-100 hover:bg-gray-50">
                                    <td class="px-4 py-3 text-sm text-gray-700"><?= esc(format_tanggal($payment['created_at'], true)) ?></td>
                                    <td class="px-4 py-3">
                                        <p class="text-sm font-medium text-gray-950"><?= esc($payment['patient']['nama'] ?? '-') ?></p>
                                        <p class="text-xs text-gray-500"><?= esc($payment['no_antrean'] ?? '-') ?></p>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-700"><?= esc($payment['metode_pembayaran'] ?: '-') ?></td>
                                    <td class="px-4 py-3 text-sm"><span class="<?= badge_class($payment['status']) ?>"><?= esc(status_label($payment['status'])) ?></span></td>
                                    <td class="px-4 py-3 text-right text-sm font-semibold text-gray-950"><?= esc(format_rupiah($payment['total_amount'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php if (isset($pager)): ?>
                    <div class="border-t border-gray-200 px-6 py-4">
                        <?= $pager->links('payments') ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </section>

        <aside class="space-y-6">
            <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <h2 class="text-base font-semibold text-gray-950">Komposisi Pembayaran</h2>
                <p class="mt-1 text-sm text-gray-500">Metode pembayaran lunas pada periode aktif.</p>
                <div class="mt-5 space-y-3">
                    <?php foreach ([['Cash', $cashCount], ['QRIS', $qrisCount], ['Transfer', $transferCount]] as [$label, $count]): ?>
                        <div class="flex items-center justify-between rounded-lg border border-gray-200 bg-gray-50 px-3 py-2">
                            <span class="text-sm font-medium text-gray-700"><?= esc($label) ?></span>
                            <span class="text-sm font-semibold text-gray-950"><?= esc((string) $count) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <h2 class="text-base font-semibold text-gray-950">Periode Aktif</h2>
                <dl class="mt-4 space-y-3 text-sm">
                    <div class="flex justify-between gap-4">
                        <dt class="text-gray-500">Preset</dt>
                        <dd class="font-medium text-gray-950"><?= esc($activePeriodeLabel) ?></dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-gray-500">Dari</dt>
                        <dd class="font-medium text-gray-950"><?= esc(format_tanggal($dari)) ?></dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-gray-500">Sampai</dt>
                        <dd class="font-medium text-gray-950"><?= esc(format_tanggal($sampai)) ?></dd>
                    </div>
                </dl>
            </section>
        </aside>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const periodeInputs = document.querySelectorAll('input[name="periode"]');
    const customDateRange = document.getElementById('custom-date-range');

    function syncCustomDateFields() {
        const selected = document.querySelector('input[name="periode"]:checked')?.value;
        customDateRange.classList.toggle('hidden', selected !== 'custom');
    }

    periodeInputs.forEach(input => input.addEventListener('change', syncCustomDateFields));
    syncCustomDateFields();
});
</script>

<?= $this->endSection() ?>
