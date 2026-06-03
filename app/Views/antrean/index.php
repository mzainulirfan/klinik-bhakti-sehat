<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$waitingCount = count(array_filter($visits, static fn ($visit) => $visit['status'] === 'waiting_exam'));
$calledCount = count(array_filter($visits, static fn ($visit) => $visit['status'] === 'called'));
$examCount = count(array_filter($visits, static fn ($visit) => $visit['status'] === 'in_examination'));
$nextVisit = $visits[0] ?? null;
$summaryCards = [
    ['label' => 'Menunggu', 'value' => $waitingCount, 'icon' => 'bx-time-five'],
    ['label' => 'Dipanggil', 'value' => $calledCount, 'icon' => 'bx-volume-full'],
    ['label' => 'Sedang Diperiksa', 'value' => $examCount, 'icon' => 'bx-clipboard'],
];
?>

<div class="space-y-6">
    <section class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
            <div>
                <div class="inline-flex items-center rounded-md border border-gray-200 bg-gray-50 px-2.5 py-1 text-xs font-medium text-gray-700">Ruang Pemeriksaan</div>
                <h1 class="mt-4 text-3xl font-semibold tracking-tight text-gray-950">Antrean Pemeriksaan</h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-gray-500">Pantau pasien yang menunggu, panggil pasien berikutnya, dan lanjutkan ke form pemeriksaan dokter.</p>
            </div>
            <a href="/pemeriksaan" class="inline-flex h-9 items-center gap-2 rounded-md bg-gray-950 px-3 text-sm font-medium text-white hover:bg-gray-800">
                <i class="bx bx-clipboard text-lg"></i>
                Buka Pemeriksaan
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

    <div class="grid gap-6 xl:grid-cols-[1fr_360px]">
        <section class="rounded-lg border border-gray-200 bg-white shadow-sm">
            <div class="flex flex-col gap-4 border-b border-gray-200 p-6 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <h2 class="text-base font-semibold text-gray-950">Daftar Antrean Aktif</h2>
                    <p class="mt-1 text-sm text-gray-500">Menampilkan pasien dengan status menunggu, dipanggil, atau sedang diperiksa.</p>
                </div>
                <div class="grid w-full gap-3 sm:grid-cols-2 lg:max-w-md">
                    <?php if (session('user_role') !== 'dokter'): ?>
                        <select class="h-10 rounded-md border border-gray-300 bg-white px-3 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-950">
                            <option>Semua Dokter</option>
                            <?php foreach ($doctors as $doctor): ?>
                                <option><?= esc($doctor['nama']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    <?php else: ?>
                        <div class="flex h-10 items-center rounded-md border border-gray-200 bg-gray-50 px-3 text-sm text-gray-600">
                            <i class="bx bx-user-pin mr-2"></i>
                            <?= esc(session('nama')) ?>
                        </div>
                    <?php endif; ?>
                    <select class="h-10 rounded-md border border-gray-300 bg-white px-3 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-950">
                        <option>Semua Status</option>
                        <option>Menunggu</option>
                        <option>Dipanggil</option>
                        <option>Sedang Diperiksa</option>
                    </select>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full border-collapse">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Antrean</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Pasien</th>
                            <?php if (session('user_role') !== 'dokter'): ?>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Dokter</th>
                            <?php endif; ?>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Layanan</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Status</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase text-gray-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($visits as $visit): ?>
                            <tr class="border-b border-gray-100 hover:bg-gray-50">
                                <td class="px-4 py-3">
                                    <p class="text-lg font-semibold tracking-tight text-gray-950"><?= esc($visit['no_antrean']) ?></p>
                                    <p class="text-xs text-gray-500"><?= esc(format_tanggal($visit['created_at'], true)) ?></p>
                                </td>
                                <td class="px-4 py-3">
                                    <p class="text-sm font-medium text-gray-950"><?= esc($visit['patient']['nama'] ?? '-') ?></p>
                                    <p class="text-xs text-gray-500"><?= esc($visit['patient']['no_rm'] ?? '-') ?></p>
                                </td>
                                <?php if (session('user_role') !== 'dokter'): ?>
                                    <td class="px-4 py-3 text-sm text-gray-700"><?= esc($visit['doctor']['nama'] ?? '-') ?></td>
                                <?php endif; ?>
                                <td class="px-4 py-3 text-sm text-gray-700"><?= esc($visit['layanan']) ?></td>
                                <td class="px-4 py-3 text-sm"><span class="<?= badge_class($visit['status']) ?>"><?= esc(status_label($visit['status'])) ?></span></td>
                                <td class="px-4 py-3 text-right text-sm">
                                    <?php if (session('user_role') === 'admin'): ?>
                                        <a href="/pendaftaran/cetak/<?= esc($visit['id']) ?>" target="_blank" class="inline-flex h-8 items-center gap-2 rounded-md border border-gray-300 bg-white px-3 text-sm font-medium text-gray-900 hover:bg-gray-50">
                                            <i class="bx bx-printer"></i>
                                            Struk
                                        </a>
                                    <?php else: ?>
                                        <?php if ($visit['status'] === 'waiting_exam'): ?>
                                            <form action="/antrean/panggil/<?= esc($visit['id']) ?>" method="post" class="inline">
                                                <button class="inline-flex h-8 items-center rounded-md bg-gray-950 px-3 text-sm font-medium text-white hover:bg-gray-800">Panggil</button>
                                            </form>
                                        <?php elseif ($visit['status'] === 'called'): ?>
                                            <form action="/antrean/mulai/<?= esc($visit['id']) ?>" method="post" class="inline">
                                                <button class="inline-flex h-8 items-center rounded-md bg-gray-950 px-3 text-sm font-medium text-white hover:bg-gray-800">Mulai</button>
                                            </form>
                                        <?php else: ?>
                                            <a href="/pemeriksaan/detail/<?= esc($visit['id']) ?>" class="inline-flex h-8 items-center rounded-md border border-gray-300 bg-white px-3 text-sm font-medium text-gray-900 hover:bg-gray-50">Lanjutkan</a>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if ($visits === []): ?>
                            <tr>
                                <td colspan="6" class="px-4 py-10 text-center text-sm text-gray-500">Belum ada antrean aktif.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <aside class="space-y-6">
            <section class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-base font-semibold text-gray-950">Pasien Berikutnya</h2>
                        <p class="mt-1 text-sm text-gray-500">Prioritas antrean paling atas.</p>
                    </div>
                    <span class="flex h-10 w-10 items-center justify-center rounded-md border border-gray-200 bg-gray-50 text-gray-700">
                        <i class="bx bx-user-voice text-xl"></i>
                    </span>
                </div>

                <?php if ($nextVisit): ?>
                    <div class="mt-5 rounded-lg border border-gray-200 bg-gray-50 p-4">
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Nomor antrean</p>
                        <p class="mt-1 text-4xl font-semibold tracking-tight text-gray-950"><?= esc($nextVisit['no_antrean']) ?></p>
                        <p class="mt-3 text-sm font-medium text-gray-950"><?= esc($nextVisit['patient']['nama'] ?? '-') ?></p>
                        <p class="text-xs text-gray-500"><?= esc($nextVisit['doctor']['nama'] ?? '-') ?> - <?= esc($nextVisit['layanan']) ?></p>
                    </div>
                <?php else: ?>
                    <p class="mt-5 rounded-lg border border-gray-200 bg-gray-50 p-4 text-sm text-gray-500">Belum ada pasien berikutnya.</p>
                <?php endif; ?>
            </section>

            <section class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
                <h2 class="text-base font-semibold text-gray-950">Aksi Cepat</h2>
                <div class="mt-4 grid gap-2">
                    <a href="/pendaftaran" class="flex items-center justify-between rounded-md border border-gray-200 px-3 py-2 text-sm font-medium text-gray-900 hover:bg-gray-50">
                        Tambah Kunjungan
                        <i class="bx bx-right-arrow-alt text-lg text-gray-500"></i>
                    </a>
                    <a href="/pemeriksaan" class="flex items-center justify-between rounded-md border border-gray-200 px-3 py-2 text-sm font-medium text-gray-900 hover:bg-gray-50">
                        Daftar Pemeriksaan
                        <i class="bx bx-right-arrow-alt text-lg text-gray-500"></i>
                    </a>
                </div>
            </section>
        </aside>
    </div>
</div>

<?= $this->endSection() ?>
