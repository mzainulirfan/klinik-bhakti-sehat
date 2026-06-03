<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$summaryCards = [
    [
        'label' => 'Total Dokter',
        'value' => $summary['total'] ?? 0,
        'icon' => 'bx-user-pin',
        'description' => 'Dokter dalam master data',
    ],
    [
        'label' => 'Dokter Aktif',
        'value' => $summary['active'] ?? 0,
        'icon' => 'bx-check-circle',
        'description' => 'Bisa dipilih saat pendaftaran',
    ],
    [
        'label' => 'Spesialisasi',
        'value' => $summary['specialties'] ?? 0,
        'icon' => 'bx-category',
        'description' => 'Jenis layanan tersedia',
    ],
];
?>

<div class="space-y-6">
    <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2 rounded-full border border-gray-200 bg-gray-50 px-3 py-1 text-xs font-medium text-gray-600">
                    <i class="bx bx-user-pin text-base"></i>
                    Master Data
                </div>
                <h1 class="mt-4 text-2xl font-semibold tracking-tight text-gray-950">Manajemen Dokter</h1>
                <p class="mt-2 text-sm leading-6 text-gray-500">Kelola data dokter yang menjadi pilihan layanan pada pendaftaran dan antrean pemeriksaan.</p>
            </div>
            <button onclick="openModal('modal-dokter')" class="inline-flex items-center justify-center gap-2 rounded-lg bg-gray-950 px-4 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-950 focus:ring-offset-2">
                <i class="bx bx-plus text-base"></i>
                Tambah Dokter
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
        <div class="flex flex-col gap-3 border-b border-gray-200 p-5 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-base font-semibold text-gray-950">Daftar Dokter</h2>
                <p class="mt-1 text-sm text-gray-500">Data ini digunakan oleh pendaftaran, antrean, dan pemeriksaan.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">No.</th>
                        <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Nama</th>
                        <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Spesialisasi</th>
                        <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">No. Telp</th>
                        <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Jadwal Praktik</th>
                        <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Status</th>
                        <th class="px-5 py-3 text-right text-xs font-medium uppercase tracking-wide text-gray-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    <?php foreach ($doctors as $index => $doctor): ?>
                        <tr class="transition hover:bg-gray-50">
                            <td class="px-5 py-4 text-sm text-gray-600"><?= $index + 1 ?></td>
                            <td class="px-5 py-4">
                                <p class="text-sm font-semibold text-gray-950"><?= esc($doctor['nama']) ?></p>
                                <p class="mt-0.5 text-xs text-gray-500">ID Dokter: <?= esc($doctor['id']) ?></p>
                            </td>
                            <td class="px-5 py-4 text-sm text-gray-600"><?= esc($doctor['spesialisasi']) ?></td>
                            <td class="px-5 py-4 text-sm text-gray-600"><?= esc($doctor['no_telp']) ?></td>
                            <td class="px-5 py-4 text-sm text-gray-600"><?= esc($doctor['jadwal']) ?></td>
                            <td class="px-5 py-4 text-sm"><span class="<?= badge_class($doctor['status']) ?>"><?= esc(status_label($doctor['status'])) ?></span></td>
                            <td class="px-5 py-4 text-right text-sm">
                                <div class="inline-flex overflow-hidden rounded-lg border border-gray-200 bg-white">
                                    <button 
                                        onclick="editDokter(<?= htmlspecialchars(json_encode($doctor)) ?>)"
                                        class="px-3 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50"
                                    >
                                        Ubah
                                    </button>
                                    <form action="/dokter/toggle/<?= esc($doctor['id']) ?>" method="post" class="inline">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="border-l border-gray-200 px-3 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50">
                                            <?= (in_array($doctor['status'], ['active', 'aktif'], true)) ? 'Nonaktifkan' : 'Aktifkan' ?>
                                        </button>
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
                <?= $pager->links('doctors') ?>
            </div>
        <?php endif; ?>
    </section>
</div>

<!-- Modal Dokter -->
<div id="modal-dokter" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
        <div onclick="closeModal('modal-dokter')" class="fixed inset-0 bg-gray-500/75 transition-opacity"></div>

        <div class="relative transform overflow-hidden rounded-xl bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
            <div class="border-b border-gray-200 bg-white px-6 py-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-950" id="modal-title">Tambah Dokter</h3>
                    <button onclick="closeModal('modal-dokter')" class="text-gray-400 hover:text-gray-500">
                        <i class="bx bx-x text-2xl"></i>
                    </button>
                </div>
            </div>

            <form id="form-dokter" action="/dokter/store" method="post">
                <?= csrf_field() ?>
                <div class="bg-white px-6 py-5">
                    <div class="space-y-4">
                        <div id="field-username">
                            <label class="mb-1.5 block text-sm font-medium text-gray-700">Nama Pengguna <span class="text-red-600">*</span></label>
                            <input name="username" id="input-username" required class="<?= isset($validation) && $validation->hasError('username') ? 'border-red-500 focus:ring-red-500' : 'border-gray-300 focus:ring-gray-950' ?> w-full rounded-lg border bg-white px-3 py-2.5 text-sm text-gray-950 outline-none transition focus:ring-2">
                            <?php if (isset($validation) && $validation->hasError('username')): ?>
                                <p class="mt-1 text-xs text-red-600 font-medium"><?= $validation->getError('username') ?></p>
                            <?php endif; ?>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700">Kata Sandi <span id="pwd-required" class="text-red-600">*</span></label>
                            <input type="password" name="password" id="input-password" class="<?= isset($validation) && $validation->hasError('password') ? 'border-red-500 focus:ring-red-500' : 'border-gray-300 focus:ring-gray-950' ?> w-full rounded-lg border bg-white px-3 py-2.5 text-sm text-gray-950 outline-none transition focus:ring-2" placeholder="Minimal 6 karakter">
                            <p id="pwd-hint" class="mt-1.5 text-[11px] text-gray-400 hidden">Kosongkan jika tidak ingin mengubah kata sandi.</p>
                            <?php if (isset($validation) && $validation->hasError('password')): ?>
                                <p class="mt-1 text-xs text-red-600 font-medium"><?= $validation->getError('password') ?></p>
                            <?php endif; ?>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700">Nama lengkap + gelar <span class="text-red-600">*</span></label>
                            <input name="nama" id="input-nama" value="<?= old('nama') ?>" required class="<?= isset($validation) && $validation->hasError('nama') ? 'border-red-500 focus:ring-red-500' : 'border-gray-300 focus:ring-gray-950' ?> w-full rounded-lg border bg-white px-3 py-2.5 text-sm text-gray-950 outline-none transition focus:ring-2">
                            <?php if (isset($validation) && $validation->hasError('nama')): ?>
                                <p class="mt-1 text-xs text-red-600"><?= $validation->getError('nama') ?></p>
                            <?php endif; ?>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700">Spesialisasi <span class="text-red-600">*</span></label>
                            <select name="spesialisasi" id="input-spesialisasi" class="<?= isset($validation) && $validation->hasError('spesialisasi') ? 'border-red-500 focus:ring-red-500' : 'border-gray-300 focus:ring-gray-950' ?> w-full rounded-lg border bg-white px-3 py-2.5 text-sm text-gray-950 outline-none transition focus:ring-2">
                                <option value="">Pilih spesialisasi</option>
                                <?php foreach($specialties as $specialty): ?>
                                    <option value="<?= esc($specialty['nama']) ?>" <?= old('spesialisasi') === $specialty['nama'] ? 'selected' : '' ?>><?= esc($specialty['nama']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (isset($validation) && $validation->hasError('spesialisasi')): ?>
                                <p class="mt-1 text-xs text-red-600"><?= $validation->getError('spesialisasi') ?></p>
                            <?php endif; ?>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700">No. Telepon</label>
                            <input name="no_telp" id="input-no-telp" value="<?= old('no_telp') ?>" class="<?= isset($validation) && $validation->hasError('no_telp') ? 'border-red-500 focus:ring-red-500' : 'border-gray-300 focus:ring-gray-950' ?> w-full rounded-lg border bg-white px-3 py-2.5 text-sm text-gray-950 outline-none transition focus:ring-2">
                            <?php if (isset($validation) && $validation->hasError('no_telp')): ?>
                                <p class="mt-1 text-xs text-red-600"><?= $validation->getError('no_telp') ?></p>
                            <?php endif; ?>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700">Jadwal Praktik</label>
                            <select name="jadwal" id="input-jadwal" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-950 outline-none transition focus:border-gray-950 focus:ring-2 focus:ring-gray-950/10">
                                <option value="">Pilih jadwal praktik</option>
                                <?php foreach($schedules as $schedule): ?>
                                    <option value="<?= esc($schedule['label']) ?>" <?= old('jadwal') === $schedule['label'] ? 'selected' : '' ?>><?= esc($schedule['label']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-6 py-4 sm:flex sm:flex-row-reverse">
                    <button type="submit" id="btn-submit" class="inline-flex w-full justify-center rounded-lg bg-gray-950 px-4 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-gray-800 sm:ml-3 sm:w-auto">
                        Simpan Dokter
                    </button>
                    <button type="button" onclick="closeModal('modal-dokter')" class="mt-3 inline-flex w-full justify-center rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 sm:mt-0 sm:w-auto">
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
    
    // Reset to "Tambah" state when closing
    if (id === 'modal-dokter') {
        setTimeout(() => {
            document.getElementById('modal-title').textContent = 'Tambah Dokter';
            document.getElementById('form-dokter').action = '/dokter/store';
            document.getElementById('btn-submit').textContent = 'Simpan Dokter';
            document.getElementById('form-dokter').reset();
            
            document.getElementById('field-username').classList.remove('hidden');
            document.getElementById('input-username').required = true;
            document.getElementById('pwd-required').classList.remove('hidden');
            document.getElementById('input-password').required = true;
            document.getElementById('pwd-hint').classList.add('hidden');
        }, 300);
    }
}

function editDokter(doctor) {
    openModal('modal-dokter');
    document.getElementById('modal-title').textContent = 'Ubah Dokter';
    document.getElementById('form-dokter').action = '/dokter/update/' + doctor.id;
    document.getElementById('btn-submit').textContent = 'Simpan Perubahan';
    
    document.getElementById('input-nama').value = doctor.nama;
    document.getElementById('input-spesialisasi').value = doctor.spesialisasi;
    document.getElementById('input-no-telp').value = doctor.no_telp || '';
    document.getElementById('input-jadwal').value = doctor.jadwal || '';

    // Hide username (read-only context)
    document.getElementById('field-username').classList.add('hidden');
    document.getElementById('input-username').required = false;

    // Kata sandi menjadi opsional saat ubah data.
    document.getElementById('pwd-required').classList.add('hidden');
    document.getElementById('input-password').required = false;
    document.getElementById('pwd-hint').classList.remove('hidden');
}

// Auto-open modal if validation failed
<?php $openModal = session()->getFlashdata('openModal'); ?>
<?php if ($openModal): ?>
    document.addEventListener('DOMContentLoaded', () => {
        <?php if ($openModal === true): ?>
            openModal('modal-dokter');
        <?php else: ?>
            // It's an ID for editing
            const doctors = <?= json_encode($doctors) ?>;
            const doc = doctors.find(d => d.id == <?= (int)$openModal ?>);
            if (doc) editDokter(doc);
        <?php endif; ?>
    });
<?php endif; ?>

// Close on escape
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        closeModal('modal-dokter');
    }
});
</script>

<?= $this->endSection() ?>
