<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$summaryCards = [
    ['label' => 'Total Pasien', 'value' => $summary['total'] ?? 0, 'icon' => 'bx-user'],
    ['label' => 'Pasien Aktif', 'value' => $summary['active'] ?? 0, 'icon' => 'bx-user-check'],
    ['label' => 'Pasien Baru', 'value' => $summary['new'] ?? 0, 'icon' => 'bx-user-plus'],
    ['label' => 'Tidak Aktif', 'value' => $summary['inactive'] ?? 0, 'icon' => 'bx-user-x'],
];
?>

<div class="space-y-6">
    <section class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
            <div>
                <div class="inline-flex items-center rounded-md border border-gray-200 bg-gray-50 px-2.5 py-1 text-xs font-medium text-gray-700">Master Pasien</div>
                <h1 class="mt-4 text-3xl font-semibold tracking-tight text-gray-950">Data Pasien</h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-gray-500">Kelola identitas pasien, nomor rekam medis, kontak, dan status kunjungan pasien KlinikKu.</p>
            </div>
            <a href="/pendaftaran/create" class="inline-flex h-9 items-center gap-2 rounded-md bg-gray-950 px-3 text-sm font-medium text-white hover:bg-gray-800">
                <i class="bx bx-user-plus text-lg"></i>
                Pasien Baru
            </a>
        </div>
    </section>

    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <?php foreach ($summaryCards as $card): ?>
            <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-gray-500"><?= esc($card['label']) ?></p>
                        <p class="mt-2 text-2xl font-semibold tracking-tight text-gray-950"><?= esc($card['value']) ?></p>
                    </div>
                    <span class="flex h-10 w-10 items-center justify-center rounded-md border border-gray-200 bg-gray-50 text-gray-700">
                        <i class="bx <?= esc($card['icon']) ?> text-xl"></i>
                    </span>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <section class="rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="flex flex-col gap-4 border-b border-gray-200 p-6 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <h2 class="text-base font-semibold text-gray-950">Daftar Pasien</h2>
                <p class="mt-1 text-sm text-gray-500">Cari pasien berdasarkan nama, nomor RM, atau nomor telepon.</p>
            </div>
            <form action="/pasien" method="get" class="flex w-full flex-col gap-3 sm:flex-row lg:max-w-lg">
                <div class="relative flex-1">
                    <i class="bx bx-search absolute left-3 top-1/2 -translate-y-1/2 text-xl text-gray-400"></i>
                    <input name="q" value="<?= esc($keyword ?? '') ?>" class="h-10 w-full rounded-md border border-gray-300 bg-white py-2 pl-10 pr-3 text-sm text-gray-900 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-950" placeholder="Cari pasien">
                </div>
                <button class="inline-flex h-10 items-center justify-center gap-2 rounded-md bg-gray-950 px-4 text-sm font-medium text-white hover:bg-gray-800">
                    <i class="bx bx-search-alt text-lg"></i>
                    Cari
                </button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Pasien</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Tanggal Lahir</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Jenis Kelamin</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Kontak</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Status</th>
                        <th class="px-4 py-3 text-right text-xs font-medium uppercase text-gray-500">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($patients as $patient): ?>
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <p class="text-sm font-medium text-gray-950"><?= esc($patient['nama']) ?></p>
                                <p class="text-xs text-gray-500"><?= esc($patient['no_rm']) ?></p>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-700"><?= esc(format_tanggal($patient['tgl_lahir'])) ?></td>
                            <td class="px-4 py-3 text-sm text-gray-700"><?= esc($patient['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan') ?></td>
                            <td class="px-4 py-3 text-sm text-gray-700"><?= esc($patient['no_telp']) ?></td>
                            <td class="px-4 py-3 text-sm"><span class="<?= badge_class($patient['status']) ?>"><?= esc(status_label($patient['status'])) ?></span></td>
                            <td class="px-4 py-3 text-right text-sm">
                                <a href="/pasien/detail/<?= esc($patient['id']) ?>" class="inline-flex h-8 items-center rounded-md border border-gray-300 bg-white px-3 text-sm font-medium text-gray-900 hover:bg-gray-50">Detail</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if ($patients === []): ?>
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-sm text-gray-500">Tidak ada pasien yang sesuai pencarian.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if (isset($pager)): ?>
            <div class="border-t border-gray-200 px-6 py-4">
                <?= $pager->links('patients') ?>
            </div>
        <?php endif; ?>
    </section>
</div>

<?= $this->endSection() ?>
