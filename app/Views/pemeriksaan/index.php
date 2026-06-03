<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$readyCount = count($visits);
$calledCount = count(array_filter($visits, static fn ($visit) => $visit['status'] === 'called'));
$examCount = count(array_filter($visits, static fn ($visit) => $visit['status'] === 'in_examination'));
$summaryCards = [
    ['label' => 'Siap Diperiksa', 'value' => $readyCount, 'icon' => 'bx-user-check'],
    ['label' => 'Dipanggil', 'value' => $calledCount, 'icon' => 'bx-volume-full'],
    ['label' => 'Sedang Diperiksa', 'value' => $examCount, 'icon' => 'bx-clipboard'],
];
?>

<div class="space-y-6">
    <section class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
            <div>
                <div class="inline-flex items-center rounded-md border border-gray-200 bg-gray-50 px-2.5 py-1 text-xs font-medium text-gray-700">Dokter</div>
                <h1 class="mt-4 text-3xl font-semibold tracking-tight text-gray-950">Pemeriksaan</h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-gray-500">Pilih pasien yang sudah dipanggil atau sedang diperiksa, lalu isi hasil pemeriksaan klinis.</p>
            </div>
            <a href="/antrean" class="inline-flex h-9 items-center gap-2 rounded-md border border-gray-300 bg-white px-3 text-sm font-medium text-gray-900 shadow-sm hover:bg-gray-50">
                <i class="bx bx-list-ol text-lg"></i>
                Lihat Antrean
            </a>
        </div>
    </section>

    <div class="grid gap-4 md:grid-cols-3">
        <?php foreach ($summaryCards as $card): ?>
            <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-gray-500"><?= esc($card['label']) ?></p>
                        <p class="mt-2 text-3xl font-semibold tracking-tight text-gray-950"><?= esc($card['value']) ?></p>
                    </div>
                    <span class="flex h-10 w-10 items-center justify-center rounded-md border border-gray-200 bg-gray-50 text-gray-700">
                        <i class="bx <?= esc($card['icon']) ?> text-xl"></i>
                    </span>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <section class="rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="flex flex-col gap-4 border-b border-gray-200 p-6 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-base font-semibold text-gray-950">Pasien Siap Diperiksa</h2>
                <p class="mt-1 text-sm text-gray-500">Daftar pasien dari antrean aktif dokter.</p>
            </div>
            <div class="relative w-full lg:max-w-xs">
                <i class="bx bx-search absolute left-3 top-1/2 -translate-y-1/2 text-xl text-gray-400"></i>
                <input class="h-10 w-full rounded-md border border-gray-300 bg-white py-2 pl-10 pr-3 text-sm focus:outline-none focus:ring-2 focus:ring-gray-950" placeholder="Cari pasien">
            </div>
        </div>

        <div class="grid gap-4 p-6 lg:grid-cols-2">
            <?php foreach ($visits as $visit): ?>
                <article class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm hover:bg-gray-50">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-medium uppercase tracking-wide text-gray-500"><?= esc($visit['no_antrean']) ?> - <?= esc($visit['layanan']) ?></p>
                            <h3 class="mt-2 text-lg font-semibold text-gray-950"><?= esc($visit['patient']['nama'] ?? '-') ?></h3>
                            <p class="mt-1 text-sm text-gray-500"><?= esc($visit['patient']['no_rm'] ?? '-') ?></p>
                        </div>
                        <span class="<?= badge_class($visit['status']) ?>"><?= esc(status_label($visit['status'])) ?></span>
                    </div>
                    <div class="mt-4 rounded-md border border-gray-200 bg-gray-50 p-3">
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Keluhan awal</p>
                        <p class="mt-1 text-sm text-gray-700"><?= esc($visit['keluhan_awal']) ?></p>
                    </div>
                    <div class="mt-4 flex items-center justify-between gap-3">
                        <p class="text-xs text-gray-500">
                            <?php if (session('user_role') !== 'dokter'): ?>
                                <?= esc($visit['doctor']['nama'] ?? '-') ?>
                            <?php endif; ?>
                        </p>
                        <a href="/pemeriksaan/detail/<?= esc($visit['id']) ?>" class="inline-flex h-9 items-center gap-2 rounded-md bg-gray-950 px-3 text-sm font-medium text-white hover:bg-gray-800">
                            Isi Pemeriksaan
                            <i class="bx bx-right-arrow-alt text-lg"></i>
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
            <?php if ($visits === []): ?>
                <div class="rounded-lg border border-gray-200 bg-gray-50 p-8 text-center text-sm text-gray-500 lg:col-span-2">Belum ada pasien yang siap diperiksa.</div>
            <?php endif; ?>
        </div>
    </section>
</div>

<?= $this->endSection() ?>
