<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$totalObat = 0;
foreach ($prescription['items'] as $item) {
    $totalObat += ((int) $item['jumlah']) * ((int) $item['harga_satuan']);
}

$visit = $prescription['visit'] ?? [];
$patient = $visit['patient'] ?? [];
$doctor = $visit['doctor'] ?? [];
?>

<div class="space-y-6">
    <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
            <div>
                <a href="/apotek" class="inline-flex items-center gap-2 text-sm font-medium text-gray-500 transition hover:text-gray-950">
                    <i class="bx bx-arrow-back text-base"></i>
                    Kembali ke Apotek
                </a>
                <div class="mt-4 inline-flex items-center gap-2 rounded-full border border-gray-200 bg-gray-50 px-3 py-1 text-xs font-medium text-gray-600">
                    <i class="bx bx-receipt text-base"></i>
                    Detail Resep
                </div>
                <h1 class="mt-4 text-2xl font-semibold tracking-tight text-gray-950"><?= esc($patient['nama'] ?? '-') ?></h1>
                <p class="mt-2 text-sm leading-6 text-gray-500">Nomor antrean <?= esc($visit['no_antrean'] ?? '-') ?> dengan resep dari <?= esc($doctor['nama'] ?? '-') ?>.</p>
            </div>
            <span class="<?= badge_class($prescription['status']) ?>"><?= esc(status_label($prescription['status'])) ?></span>
        </div>
    </section>

    <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_360px]">
        <section class="rounded-xl border border-gray-200 bg-white shadow-sm">
            <div class="flex flex-col gap-3 border-b border-gray-200 p-5 md:flex-row md:items-center md:justify-between">
                <div>
                    <h2 class="text-base font-semibold text-gray-950">Daftar Obat</h2>
                    <p class="mt-1 text-sm text-gray-500"><?= count($prescription['items']) ?> item obat harus diverifikasi sebelum diserahkan.</p>
                </div>
                <div class="rounded-lg border border-gray-200 bg-gray-50 px-3 py-2 text-sm font-medium text-gray-700">
                    Total obat: <?= esc(format_rupiah($totalObat)) ?>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full border-collapse">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Nama Obat</th>
                            <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Dosis</th>
                            <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Aturan Pakai</th>
                            <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Jumlah</th>
                            <th class="px-5 py-3 text-right text-xs font-medium uppercase tracking-wide text-gray-500">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        <?php foreach ($prescription['items'] as $item): ?>
                            <?php $subtotal = ((int) $item['jumlah']) * ((int) $item['harga_satuan']); ?>
                            <tr class="transition hover:bg-gray-50">
                                <td class="px-5 py-4">
                                    <p class="text-sm font-semibold text-gray-950"><?= esc($item['nama_obat']) ?></p>
                                    <p class="mt-0.5 text-xs text-gray-500"><?= esc(format_rupiah($item['harga_satuan'])) ?> / satuan</p>
                                </td>
                                <td class="px-5 py-4 text-sm text-gray-600"><?= esc($item['dosis']) ?></td>
                                <td class="px-5 py-4 text-sm text-gray-600"><?= esc($item['aturan_pakai']) ?></td>
                                <td class="px-5 py-4 text-sm font-medium text-gray-950"><?= esc($item['jumlah']) ?></td>
                                <td class="px-5 py-4 text-right text-sm font-medium text-gray-950"><?= esc(format_rupiah($subtotal)) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <aside class="space-y-6">
            <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <h2 class="text-base font-semibold text-gray-950">Konteks Pasien</h2>
                <dl class="mt-4 space-y-4 text-sm">
                    <div class="flex items-start justify-between gap-4">
                        <dt class="text-gray-500">No. RM</dt>
                        <dd class="font-medium text-gray-950"><?= esc($patient['no_rm'] ?? '-') ?></dd>
                    </div>
                    <div class="flex items-start justify-between gap-4">
                        <dt class="text-gray-500">Antrean</dt>
                        <dd class="font-medium text-gray-950"><?= esc($visit['no_antrean'] ?? '-') ?></dd>
                    </div>
                    <div class="flex items-start justify-between gap-4">
                        <dt class="text-gray-500">Dokter</dt>
                        <dd class="text-right font-medium text-gray-950"><?= esc($doctor['nama'] ?? '-') ?></dd>
                    </div>
                    <div class="flex items-start justify-between gap-4">
                        <dt class="text-gray-500">Layanan</dt>
                        <dd class="text-right font-medium text-gray-950"><?= esc($visit['jenis_layanan'] ?? '-') ?></dd>
                    </div>
                </dl>
            </section>

            <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <h2 class="text-base font-semibold text-gray-950">Proses Resep</h2>
                <p class="mt-1 text-sm text-gray-500">Ubah status resep sesuai progres aktual di apotek.</p>

                <div class="mt-4 rounded-lg border border-gray-200 bg-gray-50 p-4">
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Status saat ini</p>
                    <div class="mt-2"><span class="<?= badge_class($prescription['status']) ?>"><?= esc(status_label($prescription['status'])) ?></span></div>
                </div>

                <div class="mt-5 space-y-3">
                    <?php if ($prescription['status'] === 'pending'): ?>
                        <form action="/apotek/siapkan/<?= esc($prescription['id']) ?>" method="post">
                            <button class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-950 focus:ring-offset-2">
                                <i class="bx bx-loader-circle text-base"></i>
                                Tandai Sedang Disiapkan
                            </button>
                        </form>
                    <?php elseif ($prescription['status'] === 'preparing'): ?>
                        <button disabled class="inline-flex w-full cursor-not-allowed items-center justify-center gap-2 rounded-lg border border-gray-200 bg-gray-100 px-4 py-2.5 text-sm font-medium text-gray-700">
                            <i class="bx bx-loader-circle bx-spin text-base"></i>
                            Sedang Disiapkan
                        </button>
                    <?php else: ?>
                        <button disabled class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm font-medium text-gray-500 cursor-not-allowed">
                            <i class="bx bx-check-double text-base"></i>
                            Sudah Disiapkan
                        </button>
                    <?php endif; ?>

                    <?php if ($prescription['status'] !== 'completed'): ?>
                        <form action="/apotek/selesai/<?= esc($prescription['id']) ?>" method="post">
                            <button class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-gray-950 px-4 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-950 focus:ring-offset-2">
                                <i class="bx bx-check-circle text-base"></i>
                                Selesaikan Resep
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </section>
        </aside>
    </div>
</div>

<?= $this->endSection() ?>
