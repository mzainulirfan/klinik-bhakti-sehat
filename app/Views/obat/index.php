<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$filterOptions = [
    '' => 'Semua',
    'normal' => 'Stok Normal',
    'low' => 'Hampir Habis',
    'empty' => 'Habis',
];

$summaryCards = [
    [
        'label' => 'Total Obat',
        'value' => $summary['total'] ?? 0,
        'icon' => 'bx-package',
        'description' => 'Item dalam master obat',
    ],
    [
        'label' => 'Stok Normal',
        'value' => $summary['normal'] ?? 0,
        'icon' => 'bx-check-circle',
        'description' => 'Stok aman untuk resep',
    ],
    [
        'label' => 'Perlu Restock',
        'value' => ($summary['low'] ?? 0) + ($summary['empty'] ?? 0),
        'icon' => 'bx-error-circle',
        'description' => 'Hampir habis atau habis',
    ],
];
?>

<div class="space-y-6">
    <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2 rounded-full border border-gray-200 bg-gray-50 px-3 py-1 text-xs font-medium text-gray-600">
                    <i class="bx bx-package text-base"></i>
                    Master Data
                </div>
                <h1 class="mt-4 text-2xl font-semibold tracking-tight text-gray-950">Manajemen Obat</h1>
                <p class="mt-2 text-sm leading-6 text-gray-500">Pantau stok, harga, satuan, dan keterangan obat yang digunakan pada resep klinik.</p>
            </div>
            <button onclick="openModal('modal-obat')" class="inline-flex items-center justify-center gap-2 rounded-lg bg-gray-950 px-4 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-950 focus:ring-offset-2">
                <i class="bx bx-plus text-base"></i>
                Tambah Obat
            </button>
        </div>
    </section>

    <section class="grid gap-4 md:grid-cols-3">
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
                <h2 class="text-base font-semibold text-gray-950">Daftar Obat</h2>
                <p class="mt-1 text-sm text-gray-500">Gunakan filter untuk melihat stok yang perlu diprioritaskan.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <?php foreach ($filterOptions as $key => $label): ?>
                    <a href="/obat<?= $key !== '' ? '?filter=' . esc($key) : '' ?>" class="<?= $filter === $key ? 'bg-gray-950 text-white shadow-sm' : 'border border-gray-200 bg-white text-gray-700 hover:bg-gray-50' ?> inline-flex items-center rounded-lg px-3 py-2 text-sm font-medium transition">
                        <?= esc($label) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">No.</th>
                        <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Nama Obat</th>
                        <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Satuan</th>
                        <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Harga</th>
                        <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Stok</th>
                        <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Status Stok</th>
                        <th class="px-5 py-3 text-right text-xs font-medium uppercase tracking-wide text-gray-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    <?php if (empty($medicines)): ?>
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">
                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full border border-gray-200 bg-gray-50 text-gray-500">
                                    <i class="bx bx-package text-2xl"></i>
                                </div>
                                <p class="mt-3 text-sm font-medium text-gray-950">Tidak ada obat</p>
                                <p class="mt-1 text-sm text-gray-500">Data obat dengan filter ini belum tersedia.</p>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($medicines as $index => $medicine): ?>
                        <?php $stock = medicine_stock_status($medicine); ?>
                        <tr class="transition hover:bg-gray-50">
                            <td class="px-5 py-4 text-sm text-gray-600"><?= $index + 1 ?></td>
                            <td class="px-5 py-4">
                                <p class="text-sm font-semibold text-gray-950"><?= esc($medicine['nama']) ?></p>
                                <p class="mt-0.5 text-xs text-gray-500"><?= esc($medicine['keterangan']) ?></p>
                            </td>
                            <td class="px-5 py-4 text-sm text-gray-600"><?= esc($medicine['satuan']) ?></td>
                            <td class="px-5 py-4 text-sm font-medium text-gray-950"><?= esc(format_rupiah($medicine['harga'])) ?></td>
                            <td class="px-5 py-4">
                                <p class="text-sm font-medium text-gray-950"><?= esc($medicine['stok']) ?></p>
                                <p class="mt-0.5 text-xs text-gray-500">Min. <?= esc($medicine['stok_minimum']) ?></p>
                            </td>
                            <td class="px-5 py-4 text-sm"><span class="<?= badge_class($stock['status']) ?>"><?= esc($stock['label']) ?></span></td>
                            <td class="px-5 py-4 text-right text-sm">
                                <div class="inline-flex overflow-hidden rounded-lg border border-gray-200 bg-white">
                                    <button 
                                        onclick="editObat(<?= htmlspecialchars(json_encode($medicine)) ?>)"
                                        class="px-3 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50"
                                    >
                                        Ubah
                                    </button>
                                    <form action="/obat/delete/<?= esc($medicine['id']) ?>" method="post" onsubmit="return confirm('Hapus obat ini?')" class="inline">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="border-l border-gray-200 px-3 py-2 text-sm font-medium text-red-600 transition hover:bg-red-50">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php if (isset($pager)): ?>
            <div class="border-t border-gray-200 px-6 py-4">
                <?= $pager->links('medicines') ?>
            </div>
        <?php endif; ?>
    </section>
</div>

<!-- Modal Obat -->
<div id="modal-obat" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
        <div onclick="closeModal('modal-obat')" class="fixed inset-0 bg-gray-500/75 transition-opacity"></div>

        <div class="relative transform overflow-hidden rounded-xl bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-xl">
            <div class="border-b border-gray-200 bg-white px-6 py-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-950" id="modal-title">Tambah Obat</h3>
                    <button onclick="closeModal('modal-obat')" class="text-gray-400 hover:text-gray-500">
                        <i class="bx bx-x text-2xl"></i>
                    </button>
                </div>
            </div>

            <form id="form-obat" action="/obat/store" method="post">
                <?= csrf_field() ?>
                <div class="bg-white px-6 py-5">
                    <div class="grid gap-4 md:grid-cols-2">
                        <div class="md:col-span-2">
                            <label class="mb-1.5 block text-sm font-medium text-gray-700">Nama Obat <span class="text-red-600">*</span></label>
                            <input name="nama" id="input-nama" value="<?= old('nama') ?>" required class="<?= isset($validation) && $validation->hasError('nama') ? 'border-red-500 focus:ring-red-500' : 'border-gray-300 focus:ring-gray-950' ?> w-full rounded-lg border bg-white px-3 py-2.5 text-sm text-gray-950 outline-none transition focus:ring-2">
                            <?php if (isset($validation) && $validation->hasError('nama')): ?>
                                <p class="mt-1 text-xs text-red-600"><?= $validation->getError('nama') ?></p>
                            <?php endif; ?>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700">Satuan <span class="text-red-600">*</span></label>
                            <select name="satuan" id="input-satuan" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-950 outline-none transition focus:border-gray-950 focus:ring-2 focus:ring-gray-950/10">
                                <?php $satuans = ['tablet', 'kapsul', 'botol', 'sachet', 'ampul', 'tube']; ?>
                                <?php foreach ($satuans as $s): ?>
                                    <option value="<?= $s ?>" <?= old('satuan') === $s ? 'selected' : '' ?>><?= $s ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700">Harga Jual (Rp) <span class="text-red-600">*</span></label>
                            <input type="number" name="harga" id="input-harga" value="<?= old('harga') ?>" required class="<?= isset($validation) && $validation->hasError('harga') ? 'border-red-500 focus:ring-red-500' : 'border-gray-300 focus:ring-gray-950' ?> w-full rounded-lg border bg-white px-3 py-2.5 text-sm text-gray-950 outline-none transition focus:ring-2">
                            <?php if (isset($validation) && $validation->hasError('harga')): ?>
                                <p class="mt-1 text-xs text-red-600"><?= $validation->getError('harga') ?></p>
                            <?php endif; ?>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700">Stok Saat Ini <span class="text-red-600">*</span></label>
                            <input type="number" name="stok" id="input-stok" value="<?= old('stok') ?>" required class="<?= isset($validation) && $validation->hasError('stok') ? 'border-red-500 focus:ring-red-500' : 'border-gray-300 focus:ring-gray-950' ?> w-full rounded-lg border bg-white px-3 py-2.5 text-sm text-gray-950 outline-none transition focus:ring-2">
                            <?php if (isset($validation) && $validation->hasError('stok')): ?>
                                <p class="mt-1 text-xs text-red-600"><?= $validation->getError('stok') ?></p>
                            <?php endif; ?>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700">Stok Minimum <span class="text-red-600">*</span></label>
                            <input type="number" name="stok_minimum" id="input-stok-minimum" value="<?= old('stok_minimum', '10') ?>" required class="<?= isset($validation) && $validation->hasError('stok_minimum') ? 'border-red-500 focus:ring-red-500' : 'border-gray-300 focus:ring-gray-950' ?> w-full rounded-lg border bg-white px-3 py-2.5 text-sm text-gray-950 outline-none transition focus:ring-2">
                            <?php if (isset($validation) && $validation->hasError('stok_minimum')): ?>
                                <p class="mt-1 text-xs text-red-600"><?= $validation->getError('stok_minimum') ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="md:col-span-2">
                            <label class="mb-1.5 block text-sm font-medium text-gray-700">Keterangan</label>
                            <input name="keterangan" id="input-keterangan" value="<?= old('keterangan') ?>" class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-950 outline-none transition placeholder:text-gray-400 focus:border-gray-950 focus:ring-2 focus:ring-gray-950/10">
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-6 py-4 sm:flex sm:flex-row-reverse">
                    <button type="submit" id="btn-submit" class="inline-flex w-full justify-center rounded-lg bg-gray-950 px-4 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-gray-800 sm:ml-3 sm:w-auto">
                        Simpan Obat
                    </button>
                    <button type="button" onclick="closeModal('modal-obat')" class="mt-3 inline-flex w-full justify-center rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 sm:mt-0 sm:w-auto">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openModal(id) {
    const modal = document.getElementById(id);
    modal.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
}

function closeModal(id) {
    const modal = document.getElementById(id);
    modal.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
    
    if (id === 'modal-obat') {
        setTimeout(() => {
            document.getElementById('modal-title').textContent = 'Tambah Obat';
            document.getElementById('form-obat').action = '/obat/store';
            document.getElementById('btn-submit').textContent = 'Simpan Obat';
            document.getElementById('form-obat').reset();
        }, 300);
    }
}

function editObat(medicine) {
    openModal('modal-obat');
    document.getElementById('modal-title').textContent = 'Ubah Obat';
    document.getElementById('form-obat').action = '/obat/update/' + medicine.id;
    document.getElementById('btn-submit').textContent = 'Simpan Perubahan';
    
    document.getElementById('input-nama').value = medicine.nama;
    document.getElementById('input-satuan').value = medicine.satuan;
    document.getElementById('input-harga').value = medicine.harga;
    document.getElementById('input-stok').value = medicine.stok;
    document.getElementById('input-stok-minimum').value = medicine.stok_minimum;
    document.getElementById('input-keterangan').value = medicine.keterangan || '';
}

// Auto-open modal if validation failed
<?php if (session('openModal')): ?>
    document.addEventListener('DOMContentLoaded', () => {
        <?php if (session('openModal') === true): ?>
            openModal('modal-obat');
        <?php else: ?>
            // It's an ID for editing
            const medicines = <?= json_encode($medicines) ?>;
            const med = medicines.find(m => m.id == <?= session('openModal') ?>);
            if (med) editObat(med);
        <?php endif; ?>
    });
<?php endif; ?>

// Close on escape
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        closeModal('modal-obat');
    }
});
</script>

<?= $this->endSection() ?>
