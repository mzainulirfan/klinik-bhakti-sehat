<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$subtotal = (int)$payment['biaya_konsultasi'] + (int)$payment['biaya_tindakan'] + (int)$payment['biaya_obat'];
$paymentMethods = [
    'cash' => ['label' => 'Tunai (Cash)', 'icon' => 'bx-money', 'desc' => 'Pembayaran langsung di kasir'],
    'qris' => ['label' => 'QRIS', 'icon' => 'bx-qr', 'desc' => 'Gopay, OVO, Dana, LinkAja, dll'],
    'transfer' => ['label' => 'Transfer Bank', 'icon' => 'bx-transfer', 'desc' => 'Transfer antar bank / Virtual Account'],
];
?>

<div class="space-y-6">
    <!-- Breadcrumb & Header -->
    <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
            <div class="space-y-4">
                <nav class="flex items-center gap-2 text-sm font-medium text-gray-500">
                    <a href="/pembayaran" class="hover:text-gray-950 transition">Pembayaran</a>
                    <i class="bx bx-chevron-right text-base text-gray-400"></i>
                    <span class="text-gray-950">Detail Tagihan</span>
                </nav>
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-gray-950 text-white shadow-sm">
                        <i class="bx bx-receipt text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold tracking-tight text-gray-950"><?= esc($visit['patient']['nama'] ?? '-') ?></h1>
                        <p class="text-sm text-gray-500 font-medium">No. Antrean: <span class="text-gray-950"><?= esc($visit['no_antrean']) ?></span> • Layanan: <span class="text-gray-950"><?= esc($visit['layanan']) ?></span></p>
                    </div>
                </div>
            </div>
            <div class="flex flex-col items-end gap-2">
                <span class="<?= badge_class($payment['status']) ?> px-3 py-1 text-sm font-semibold"><?= esc(status_label($payment['status'])) ?></span>
                <p class="text-[11px] font-medium uppercase tracking-wider text-gray-400">Tgl Kunjungan: <?= date('d M Y', strtotime($visit['tgl_kunjungan'])) ?></p>
            </div>
        </div>
    </section>

    <form action="/pembayaran/konfirmasi/<?= esc($visit['id']) ?>" method="post" class="grid gap-6 xl:grid-cols-[1fr_380px]">
        <div class="space-y-6">
            <!-- Billing Details -->
            <section class="rounded-xl border border-gray-200 bg-white shadow-sm overflow-hidden">
                <div class="border-b border-gray-100 bg-gray-50/50 px-6 py-4">
                    <h2 class="text-base font-semibold text-gray-950">Rincian Biaya Layanan</h2>
                </div>

                <div class="p-0">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-white border-b border-gray-100">
                            <tr>
                                <th class="px-6 py-3 text-[11px] font-bold uppercase tracking-wider text-gray-400">Item Layanan</th>
                                <th class="px-6 py-3 text-right text-[11px] font-bold uppercase tracking-wider text-gray-400">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="px-6 py-4">
                                    <p class="text-sm font-medium text-gray-900">Biaya Konsultasi Dokter</p>
                                    <p class="text-xs text-gray-500">Layanan pemeriksaan awal oleh <?= esc($visit['doctor']['nama'] ?? '-') ?></p>
                                </td>
                                <td class="px-6 py-4 text-right text-sm font-semibold text-gray-900"><?= esc(format_rupiah($payment['biaya_konsultasi'])) ?></td>
                            </tr>
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="px-6 py-4">
                                    <p class="text-sm font-medium text-gray-900">Biaya Tindakan Medis</p>
                                    <p class="text-xs text-gray-500">Tindakan medis yang dilakukan selama pemeriksaan</p>
                                </td>
                                <td class="px-6 py-4 text-right text-sm font-semibold text-gray-900"><?= esc(format_rupiah($payment['biaya_tindakan'])) ?></td>
                            </tr>
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="px-6 py-4">
                                    <p class="text-sm font-medium text-gray-900">Biaya Obat & Farmasi</p>
                                    <p class="text-xs text-gray-500">Item obat-obatan sesuai resep dokter</p>
                                </td>
                                <td class="px-6 py-4 text-right text-sm font-semibold text-gray-900"><?= esc(format_rupiah($payment['biaya_obat'])) ?></td>
                            </tr>
                        </tbody>
                        <tfoot class="bg-gray-50/30">
                            <tr>
                                <td class="px-6 py-4 text-sm font-semibold text-gray-700">Subtotal</td>
                                <td class="px-6 py-4 text-right text-sm font-bold text-gray-950"><?= esc(format_rupiah($subtotal)) ?></td>
                            </tr>
                            <tr>
                                <td class="px-6 py-4 text-sm font-semibold text-gray-700">Diskon / Potongan</td>
                                <td class="px-6 py-4 text-right text-sm font-bold text-red-600">- <?= esc(format_rupiah($payment['diskon'])) ?></td>
                            </tr>
                            <tr class="border-t-2 border-gray-950 bg-gray-950 text-white">
                                <td class="px-6 py-5 text-base font-bold">Total Pembayaran</td>
                                <td class="px-6 py-5 text-right text-2xl font-bold tracking-tight"><?= esc(format_rupiah($payment['total_amount'])) ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </section>

            <!-- Important Note -->
            <div class="rounded-xl border border-yellow-200 bg-yellow-50/50 p-4">
                <div class="flex gap-3">
                    <i class="bx bx-info-circle text-xl text-yellow-600"></i>
                    <div>
                        <p class="text-sm font-semibold text-yellow-900">Catatan Penting</p>
                        <p class="mt-1 text-xs leading-relaxed text-yellow-700">Pastikan rincian biaya di atas sudah diperiksa oleh pasien sebelum Anda melakukan konfirmasi pembayaran. Status tidak dapat dibatalkan setelah tagihan dikonfirmasi lunas.</p>
                    </div>
                </div>
            </div>
        </div>

        <aside class="space-y-6">
            <!-- Patient Summary Card -->
            <section class="rounded-xl border border-gray-200 bg-white shadow-sm overflow-hidden">
                <div class="border-b border-gray-100 bg-gray-50/50 px-5 py-3">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400">Informasi Pasien</h3>
                </div>
                <div class="p-5 space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-gray-100 text-sm font-bold text-gray-900">
                            <?= strtoupper(substr($visit['patient']['nama'] ?? 'P', 0, 1)) ?>
                        </div>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-gray-950"><?= esc($visit['patient']['nama'] ?? '-') ?></p>
                            <p class="text-xs text-gray-500 font-mono"><?= esc($visit['patient']['no_rm'] ?? '-') ?></p>
                        </div>
                    </div>
                    <div class="space-y-3 pt-2 border-t border-gray-50 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500 font-medium">Dokter</span>
                            <span class="text-gray-950 font-semibold text-right"><?= esc($visit['doctor']['nama'] ?? '-') ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500 font-medium">Layanan</span>
                            <span class="text-gray-950 font-semibold"><?= esc($visit['layanan']) ?></span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Payment Method -->
            <section class="rounded-xl border border-gray-200 bg-white shadow-sm overflow-hidden">
                <div class="border-b border-gray-100 bg-gray-50/50 px-5 py-3">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400">Metode Pembayaran</h3>
                </div>
                <div class="p-5">
                    <div class="space-y-3">
                        <?php foreach ($paymentMethods as $value => $method): ?>
                            <label class="group relative flex cursor-pointer items-start gap-3 rounded-xl border border-gray-200 bg-white p-4 transition-all hover:border-gray-950 hover:bg-gray-50/50 has-[:checked]:border-gray-950 has-[:checked]:bg-gray-950 has-[:checked]:text-white">
                                <input type="radio" name="metode_pembayaran" value="<?= esc($value) ?>" class="peer sr-only" <?= $value === 'cash' ? 'checked' : '' ?>>
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-gray-200 bg-gray-50 text-gray-950 group-hover:border-gray-950 peer-checked:border-white/20 peer-checked:bg-white/10 peer-checked:text-white transition-colors">
                                    <i class="bx <?= esc($method['icon']) ?> text-xl"></i>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-bold leading-tight"><?= esc($method['label']) ?></p>
                                    <p class="mt-1 text-[11px] font-medium leading-none opacity-60 group-hover:opacity-100 peer-checked:opacity-80"><?= esc($method['desc']) ?></p>
                                </div>
                                <div class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full border border-gray-300 peer-checked:border-white peer-checked:bg-white transition-all">
                                    <div class="h-2 w-2 rounded-full bg-gray-950 opacity-0 peer-checked:opacity-100 transition-opacity"></div>
                                </div>
                            </label>
                        <?php endforeach; ?>
                    </div>

                    <div class="mt-8 space-y-3">
                        <button class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-gray-950 py-3.5 text-sm font-bold text-white shadow-lg shadow-gray-200 transition hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-950 focus:ring-offset-2 active:scale-[0.98]">
                            <i class="bx bx-check-circle text-lg"></i>
                            Konfirmasi Pembayaran
                        </button>
                        <a href="/pembayaran" class="inline-flex w-full items-center justify-center rounded-xl border border-gray-200 bg-white py-3.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                            Batal & Kembali
                        </a>
                    </div>
                </div>
            </section>
        </div>
    </aside>
</form>
</div>

<?= $this->endSection() ?>
