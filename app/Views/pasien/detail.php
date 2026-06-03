<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="space-y-6">
    <section class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
            <div>
                <a href="/pasien" class="inline-flex items-center gap-1 text-sm font-medium text-gray-900 hover:text-gray-600">
                    <i class="bx bx-arrow-back"></i>
                    Kembali ke data pasien
                </a>
                <h1 class="mt-4 text-3xl font-semibold tracking-tight text-gray-950"><?= esc($patient['nama']) ?></h1>
                <p class="mt-1 text-sm text-gray-500"><?= esc($patient['no_rm']) ?></p>
            </div>
            <span class="<?= badge_class($patient['status']) ?>"><?= esc(status_label($patient['status'])) ?></span>
        </div>
    </section>

    <div class="grid gap-6 xl:grid-cols-[340px_1fr]">
        <aside class="space-y-6">
            <section class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center gap-3">
                    <span class="flex h-12 w-12 items-center justify-center rounded-lg bg-gray-950 text-base font-semibold text-white">
                        <?= esc(strtoupper(substr($patient['nama'], 0, 1))) ?>
                    </span>
                    <div>
                        <h2 class="text-base font-semibold text-gray-950"><?= esc($patient['nama']) ?></h2>
                        <p class="text-sm text-gray-500"><?= esc($patient['no_rm']) ?></p>
                    </div>
                </div>
                <div class="mt-5 space-y-3">
                    <div class="rounded-md border border-gray-200 bg-gray-50 p-3">
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-500">No. Telepon</p>
                        <p class="mt-1 text-sm font-medium text-gray-950"><?= esc($patient['no_telp']) ?></p>
                    </div>
                    <div class="rounded-md border border-gray-200 bg-gray-50 p-3">
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Golongan Darah</p>
                        <p class="mt-1 text-sm font-medium text-gray-950"><?= esc($patient['gol_darah']) ?></p>
                    </div>
                    <div class="rounded-md border border-gray-200 bg-gray-50 p-3">
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Alergi</p>
                        <p class="mt-1 text-sm font-medium text-gray-950"><?= esc($patient['alergi']) ?></p>
                    </div>
                </div>
            </section>

            <section class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
                <h2 class="text-base font-semibold text-gray-950">Aksi Pasien</h2>
                <div class="mt-4 grid gap-2">
                    <a href="/pendaftaran" class="flex items-center justify-between rounded-md border border-gray-200 px-3 py-2 text-sm font-medium text-gray-900 hover:bg-gray-50">
                        Buat Kunjungan
                        <i class="bx bx-right-arrow-alt text-lg text-gray-500"></i>
                    </a>
                    <a href="/pembayaran" class="flex items-center justify-between rounded-md border border-gray-200 px-3 py-2 text-sm font-medium text-gray-900 hover:bg-gray-50">
                        Lihat Pembayaran
                        <i class="bx bx-right-arrow-alt text-lg text-gray-500"></i>
                    </a>
                </div>
            </section>
        </aside>

        <div class="space-y-6">
            <section class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                <div class="border-b border-gray-200 pb-4">
                    <h2 class="text-base font-semibold text-gray-950">Informasi Pasien</h2>
                    <p class="mt-1 text-sm text-gray-500">Data identitas dan kontak pasien.</p>
                </div>
                <div class="mt-5 grid gap-4 md:grid-cols-2">
                    <div class="rounded-md border border-gray-200 bg-gray-50 p-4"><p class="text-xs uppercase text-gray-500">Tanggal Lahir</p><p class="mt-1 text-sm font-medium text-gray-950"><?= esc(format_tanggal($patient['tgl_lahir'])) ?></p></div>
                    <div class="rounded-md border border-gray-200 bg-gray-50 p-4"><p class="text-xs uppercase text-gray-500">Jenis Kelamin</p><p class="mt-1 text-sm font-medium text-gray-950"><?= esc($patient['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan') ?></p></div>
                    <div class="rounded-md border border-gray-200 bg-gray-50 p-4 md:col-span-2"><p class="text-xs uppercase text-gray-500">Alamat</p><p class="mt-1 text-sm font-medium text-gray-950"><?= esc($patient['alamat']) ?></p></div>
                </div>
            </section>

            <section class="rounded-lg border border-gray-200 bg-white shadow-sm">
                <div class="flex flex-col gap-3 border-b border-gray-200 p-6 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-base font-semibold text-gray-950">Riwayat Kunjungan</h2>
                        <p class="mt-1 text-sm text-gray-500">Daftar kunjungan yang tercatat untuk pasien ini.</p>
                    </div>
                    <span class="inline-flex w-fit items-center gap-2 rounded-md border border-gray-200 bg-gray-50 px-2.5 py-1 text-xs font-medium text-gray-700">
                        <i class="bx bx-history text-base"></i>
                        <?= count($visits) ?> riwayat
                    </span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Tanggal</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Dokter</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Layanan</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Keluhan</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($visits as $visit): ?>
                                <tr class="border-b border-gray-100 hover:bg-gray-50">
                                    <td class="px-4 py-3 text-sm text-gray-700"><?= esc(format_tanggal($visit['tgl_kunjungan'])) ?></td>
                                    <td class="px-4 py-3 text-sm text-gray-700"><?= esc($visit['doctor']['nama'] ?? '-') ?></td>
                                    <td class="px-4 py-3 text-sm text-gray-700"><?= esc($visit['layanan']) ?></td>
                                    <td class="px-4 py-3 text-sm text-gray-700"><?= esc($visit['keluhan_awal']) ?></td>
                                    <td class="px-4 py-3 text-sm"><span class="<?= badge_class($visit['status']) ?>"><?= esc(status_label($visit['status'])) ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if ($visits === []): ?>
                                <tr><td colspan="5" class="px-4 py-10 text-center text-sm text-gray-500">Belum ada riwayat kunjungan.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
