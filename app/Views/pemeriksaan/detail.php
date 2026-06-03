<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="space-y-6">
    <section class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
            <div>
                <a href="/pemeriksaan" class="inline-flex items-center gap-1 text-sm font-medium text-gray-900 hover:text-gray-600">
                    <i class="bx bx-arrow-back"></i>
                    Kembali ke pemeriksaan
                </a>
                <h1 class="mt-4 text-3xl font-semibold tracking-tight text-gray-950">Form Pemeriksaan</h1>
                <p class="mt-1 text-sm text-gray-500"><?= esc($visit['no_antrean']) ?> - <?= esc($visit['patient']['nama'] ?? '-') ?></p>
            </div>
            <span class="<?= badge_class($visit['status']) ?>"><?= esc(status_label($visit['status'])) ?></span>
        </div>
    </section>

    <div class="grid gap-6 xl:grid-cols-[1fr_340px]">
        <form action="/pemeriksaan/simpan/<?= esc($visit['id']) ?>" method="post" class="space-y-6">
            <?= csrf_field() ?>
            <section class="rounded-lg border border-gray-200 bg-white shadow-sm">
                <div class="flex items-center gap-3 border-b border-gray-200 p-6">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-gray-950 text-sm font-semibold text-white">1</span>
                    <div>
                        <h2 class="text-base font-semibold text-gray-950">Keluhan dan Tanda Vital</h2>
                        <p class="text-sm text-gray-500">Catat keluhan utama dan data vital pasien.</p>
                    </div>
                </div>
                <div class="grid gap-4 p-6 md:grid-cols-4">
                    <div class="md:col-span-4">
                        <label class="mb-1.5 block text-sm font-medium text-gray-900">Keluhan Utama <span class="text-red-600">*</span></label>
                        <textarea name="keluhan" rows="4" class="<?= isset($validation) && $validation->hasError('keluhan') ? 'border-red-500 focus:ring-red-500' : 'border-gray-300 focus:ring-gray-950' ?> w-full rounded-md border bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2"><?= old('keluhan', $visit['keluhan_awal']) ?></textarea>
                        <?php if (isset($validation) && $validation->hasError('keluhan')): ?>
                            <p class="mt-1 text-xs text-red-600"><?= $validation->getError('keluhan') ?></p>
                        <?php endif; ?>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-900">Tekanan Darah</label>
                        <input name="tekanan_darah" value="<?= old('tekanan_darah') ?>" placeholder="120/80" class="h-10 w-full rounded-md border border-gray-300 bg-white px-3 text-sm focus:outline-none focus:ring-2 focus:ring-gray-950">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-900">Suhu (C)</label>
                        <input name="suhu" value="<?= old('suhu') ?>" placeholder="36.5" class="<?= isset($validation) && $validation->hasError('suhu') ? 'border-red-500 focus:ring-red-500' : 'border-gray-300 focus:ring-gray-950' ?> h-10 w-full rounded-md border bg-white px-3 text-sm focus:outline-none focus:ring-2">
                        <?php if (isset($validation) && $validation->hasError('suhu')): ?>
                            <p class="mt-1 text-xs text-red-600"><?= $validation->getError('suhu') ?></p>
                        <?php endif; ?>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-900">Berat Badan (kg)</label>
                        <input name="berat_badan" value="<?= old('berat_badan') ?>" placeholder="65" class="<?= isset($validation) && $validation->hasError('berat_badan') ? 'border-red-500 focus:ring-red-500' : 'border-gray-300 focus:ring-gray-950' ?> h-10 w-full rounded-md border bg-white px-3 text-sm focus:outline-none focus:ring-2">
                        <?php if (isset($validation) && $validation->hasError('berat_badan')): ?>
                            <p class="mt-1 text-xs text-red-600"><?= $validation->getError('berat_badan') ?></p>
                        <?php endif; ?>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-900">Tinggi Badan (cm)</label>
                        <input name="tinggi_badan" value="<?= old('tinggi_badan') ?>" placeholder="170" class="<?= isset($validation) && $validation->hasError('tinggi_badan') ? 'border-red-500 focus:ring-red-500' : 'border-gray-300 focus:ring-gray-950' ?> h-10 w-full rounded-md border bg-white px-3 text-sm focus:outline-none focus:ring-2">
                        <?php if (isset($validation) && $validation->hasError('tinggi_badan')): ?>
                            <p class="mt-1 text-xs text-red-600"><?= $validation->getError('tinggi_badan') ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </section>

            <section class="rounded-lg border border-gray-200 bg-white shadow-sm">
                <div class="flex items-center gap-3 border-b border-gray-200 p-6">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-gray-950 text-sm font-semibold text-white">2</span>
                    <div>
                        <h2 class="text-base font-semibold text-gray-950">Diagnosis dan Tindakan</h2>
                        <p class="text-sm text-gray-500">Isi hasil pemeriksaan dokter.</p>
                    </div>
                </div>
                <div class="space-y-4 p-6">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-900">Diagnosis <span class="text-red-600">*</span></label>
                        <input name="diagnosis" value="<?= old('diagnosis') ?>" class="<?= isset($validation) && $validation->hasError('diagnosis') ? 'border-red-500 focus:ring-red-500' : 'border-gray-300 focus:ring-gray-950' ?> h-10 w-full rounded-md border bg-white px-3 text-sm focus:outline-none focus:ring-2" placeholder="Contoh: ISPA">
                        <?php if (isset($validation) && $validation->hasError('diagnosis')): ?>
                            <p class="mt-1 text-xs text-red-600"><?= $validation->getError('diagnosis') ?></p>
                        <?php endif; ?>
                    </div>
                    <div><label class="mb-1.5 block text-sm font-medium text-gray-900">Tindakan</label><textarea name="tindakan" rows="3" class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-gray-950"><?= old('tindakan') ?></textarea></div>
                    <div><label class="mb-1.5 block text-sm font-medium text-gray-900">Catatan Dokter</label><textarea name="catatan_dokter" rows="3" class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-gray-950"><?= old('catatan_dokter') ?></textarea></div>
                </div>
            </section>

            <section class="rounded-lg border border-gray-200 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-gray-200 p-6">
                    <div class="flex items-center gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-gray-950 text-sm font-semibold text-white">3</span>
                        <div>
                            <h2 class="text-base font-semibold text-gray-950">Resep Obat Opsional</h2>
                            <p class="text-sm text-gray-500">Kosongkan jika pasien langsung ke kasir.</p>
                        </div>
                    </div>
                    <button type="button" id="add-medicine" class="inline-flex h-9 items-center gap-2 rounded-md border border-gray-300 bg-white px-3 text-sm font-medium text-gray-900 hover:bg-gray-50">
                        <i class="bx bx-plus"></i>
                        Tambah Obat
                    </button>
                </div>
                <div id="medicine-container" class="divide-y divide-gray-100 p-6">
                    <?php 
                    $oldObat = old('nama_obat', ['']); 
                    $oldDosis = old('dosis', ['']); 
                    $oldAturan = old('aturan', ['']); 
                    $oldJumlah = old('jumlah', ['1']); 
                    
                    foreach ($oldObat as $i => $val): ?>
                    <div class="medicine-row grid gap-4 py-4 first:pt-0 last:pb-0 md:grid-cols-4 relative">
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-900">Nama Obat</label>
                            <select name="nama_obat[]" class="medicine-select h-10 w-full rounded-md border border-gray-300 bg-white px-3 text-sm focus:outline-none focus:ring-2 focus:ring-gray-950">
                                <option value="">Pilih obat</option>
                                <?php foreach ($medicines as $medicine): ?>
                                    <option
                                        value="<?= esc($medicine['nama']) ?>"
                                        data-satuan="<?= esc($medicine['satuan']) ?>"
                                        <?= ($oldObat[$i] ?? '') === $medicine['nama'] ? 'selected' : '' ?>
                                    >
                                        <?= esc($medicine['nama']) ?> - Stok <?= esc($medicine['stok']) ?> <?= esc($medicine['satuan']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-900">Dosis</label>
                            <select name="dosis[]" data-current="<?= esc($oldDosis[$i] ?? '') ?>" class="dose-select h-10 w-full rounded-md border border-gray-300 bg-white px-3 text-sm focus:outline-none focus:ring-2 focus:ring-gray-950">
                                <option value="">Pilih obat dulu</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-900">Aturan Pakai</label>
                            <select name="aturan[]" class="h-10 w-full rounded-md border border-gray-300 bg-white px-3 text-sm focus:outline-none focus:ring-2 focus:ring-gray-950">
                                <option value="">Pilih aturan pakai</option>
                                <?php foreach (['3x1 sesudah makan', '3x1 sebelum makan', '2x1 sesudah makan', '1x1 malam hari', 'Jika perlu (p.r.n)', 'Sebelum tidur'] as $aturan): ?>
                                    <option value="<?= esc($aturan) ?>" <?= ($oldAturan[$i] ?? '') === $aturan ? 'selected' : '' ?>><?= esc($aturan) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="relative"><label class="mb-1.5 block text-sm font-medium text-gray-900">Jumlah</label>
                            <div class="flex gap-2">
                                <input name="jumlah[]" type="number" min="1" value="<?= esc($oldJumlah[$i]) ?>" class="h-10 w-full rounded-md border border-gray-300 bg-white px-3 text-sm focus:outline-none focus:ring-2 focus:ring-gray-950">
                                <?php if ($i > 0): ?>
                                <button type="button" class="remove-row inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-md border border-red-200 bg-red-50 text-red-600 hover:bg-red-100">
                                    <i class="bx bx-trash text-lg"></i>
                                </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <a href="/pemeriksaan" class="inline-flex h-10 items-center justify-center rounded-md border border-gray-300 bg-white px-4 text-sm font-medium text-gray-900 hover:bg-gray-50">Batal</a>
                <button class="inline-flex h-10 items-center justify-center gap-2 rounded-md bg-gray-950 px-4 text-sm font-medium text-white hover:bg-gray-800">
                    <i class="bx bx-check text-lg"></i>
                    Selesai Pemeriksaan
                </button>
            </div>
        </form>

        <aside class="space-y-6 xl:sticky xl:top-20 xl:self-start">
            <section class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
                <h2 class="text-base font-semibold text-gray-950">Konteks Pasien</h2>
                <div class="mt-4 rounded-lg border border-gray-200 bg-gray-50 p-4">
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Pasien</p>
                    <p class="mt-2 font-semibold text-gray-950"><?= esc($visit['patient']['nama'] ?? '-') ?></p>
                    <p class="text-sm text-gray-500"><?= esc($visit['patient']['no_rm'] ?? '-') ?></p>
                </div>
                <div class="mt-4 space-y-3 text-sm">
                    <div class="flex justify-between gap-3"><span class="text-gray-500">No Antrean</span><span class="font-medium text-gray-950"><?= esc($visit['no_antrean']) ?></span></div>
                    <div class="flex justify-between gap-3"><span class="text-gray-500">Dokter</span><span class="text-right font-medium text-gray-950"><?= esc($visit['doctor']['nama'] ?? '-') ?></span></div>
                    <div class="flex justify-between gap-3"><span class="text-gray-500">Layanan</span><span class="font-medium text-gray-950"><?= esc($visit['layanan']) ?></span></div>
                </div>
            </section>

            <section class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
                <h2 class="text-base font-semibold text-gray-950">Alur Setelah Simpan</h2>
                <div class="mt-4 space-y-4">
                    <div class="flex gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full border border-gray-200 bg-gray-50 text-gray-700"><i class="bx bx-capsule"></i></span>
                        <div><p class="text-sm font-medium text-gray-950">Jika ada resep</p><p class="text-xs text-gray-500">Pasien diarahkan ke apotek.</p></div>
                    </div>
                    <div class="flex gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full border border-gray-200 bg-gray-50 text-gray-700"><i class="bx bx-wallet"></i></span>
                        <div><p class="text-sm font-medium text-gray-950">Jika tanpa resep</p><p class="text-xs text-gray-500">Pasien langsung ke kasir.</p></div>
                    </div>
                </div>
            </section>
        </aside>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('medicine-container');
    const addButton = document.getElementById('add-medicine');
    const medicines = <?= json_encode(array_map(static fn ($medicine) => [
        'nama' => $medicine['nama'],
        'satuan' => $medicine['satuan'],
        'stok' => $medicine['stok'],
    ], $medicines), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;

    function escapeHtml(value) {
        return String(value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function doseOptionsFor(medicineName) {
        const medicine = medicines.find(item => item.nama === medicineName);
        if (!medicine) return [];

        const name = medicine.nama.toLowerCase();
        const unit = medicine.satuan.toLowerCase();
        const options = [];
        const strength = medicine.nama.match(/(\d+(?:[.,]\d+)?)\s*(mg|mcg|g|ml)/i);

        if (strength) options.push(strength[0].replace(',', '.'));

        if (unit.includes('tablet')) {
            options.push('1/2 tablet', '1 tablet', '2 tablet');
        } else if (unit.includes('kapsul')) {
            options.push('1 kapsul', '2 kapsul');
        } else if (unit.includes('botol') || name.includes('sirup')) {
            options.push('5 ml', '10 ml', '1 sendok teh', '1 sendok makan');
        } else if (unit.includes('sachet')) {
            options.push('1 sachet', '2 sachet');
        } else {
            options.push('Sesuai aturan dokter');
        }

        return [...new Set(options)];
    }

    function medicineOptionsHtml() {
        return medicines.map(medicine => `
            <option value="${escapeHtml(medicine.nama)}" data-satuan="${escapeHtml(medicine.satuan)}">
                ${escapeHtml(medicine.nama)} - Stok ${escapeHtml(medicine.stok)} ${escapeHtml(medicine.satuan)}
            </option>
        `).join('');
    }

    function usageOptionsHtml() {
        return [
            '3x1 sesudah makan',
            '3x1 sebelum makan',
            '2x1 sesudah makan',
            '1x1 malam hari',
            'Jika perlu (p.r.n)',
            'Sebelum tidur',
        ].map(option => `<option value="${escapeHtml(option)}">${escapeHtml(option)}</option>`).join('');
    }

    function selectedMedicineNames() {
        return [...container.querySelectorAll('.medicine-select')]
            .map(select => select.value)
            .filter(Boolean);
    }

    function syncMedicineOptions() {
        const selected = new Set(selectedMedicineNames());

        container.querySelectorAll('.medicine-select').forEach(select => {
            [...select.options].forEach(option => {
                if (!option.value) return;
                const usedInOtherRow = selected.has(option.value) && option.value !== select.value;
                option.disabled = usedInOtherRow;
                option.hidden = usedInOtherRow;
            });
        });

        const allSelected = selected.size >= medicines.length;
        addButton.disabled = allSelected;
        addButton.classList.toggle('cursor-not-allowed', allSelected);
        addButton.classList.toggle('opacity-50', allSelected);
    }

    function syncDoseOptions(row) {
        const medicineSelect = row.querySelector('.medicine-select');
        const doseSelect = row.querySelector('.dose-select');
        const currentValue = doseSelect.dataset.current || doseSelect.value;
        const options = doseOptionsFor(medicineSelect.value);

        doseSelect.innerHTML = options.length
            ? '<option value="">Pilih dosis</option>'
            : '<option value="">Pilih obat dulu</option>';

        options.forEach(option => {
            const item = document.createElement('option');
            item.value = option;
            item.textContent = option;
            doseSelect.appendChild(item);
        });

        if (currentValue && !options.includes(currentValue)) {
            const custom = document.createElement('option');
            custom.value = currentValue;
            custom.textContent = currentValue;
            doseSelect.appendChild(custom);
        }

        doseSelect.value = currentValue && [...doseSelect.options].some(option => option.value === currentValue)
            ? currentValue
            : '';
        doseSelect.disabled = false;
        doseSelect.dataset.current = '';
    }

    function bindRow(row) {
        const medicineSelect = row.querySelector('.medicine-select');

        medicineSelect.addEventListener('change', function() {
            row.querySelector('.dose-select').dataset.current = '';
            syncDoseOptions(row);
            syncMedicineOptions();
        });

        row.querySelector('.remove-row')?.addEventListener('click', function() {
            row.remove();
            syncMedicineOptions();
        });

        syncDoseOptions(row);
    }

    addButton.addEventListener('click', function() {
        if (selectedMedicineNames().length >= medicines.length) return;

        const row = document.createElement('div');
        row.className = 'medicine-row grid gap-4 py-4 border-t border-gray-100 md:grid-cols-4 relative';
        row.innerHTML = `
            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-900">Nama Obat</label>
                <select name="nama_obat[]" class="medicine-select h-10 w-full rounded-md border border-gray-300 bg-white px-3 text-sm focus:outline-none focus:ring-2 focus:ring-gray-950">
                    <option value="">Pilih obat</option>
                    ${medicineOptionsHtml()}
                </select>
            </div>
            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-900">Dosis</label>
                <select name="dosis[]" data-current="" class="dose-select h-10 w-full rounded-md border border-gray-300 bg-white px-3 text-sm focus:outline-none focus:ring-2 focus:ring-gray-950">
                    <option value="">Pilih obat dulu</option>
                </select>
            </div>
            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-900">Aturan Pakai</label>
                <select name="aturan[]" class="h-10 w-full rounded-md border border-gray-300 bg-white px-3 text-sm focus:outline-none focus:ring-2 focus:ring-gray-950">
                    <option value="">Pilih aturan pakai</option>
                    ${usageOptionsHtml()}
                </select>
            </div>
            <div class="relative"><label class="mb-1.5 block text-sm font-medium text-gray-900">Jumlah</label>
                <div class="flex gap-2">
                    <input name="jumlah[]" type="number" min="1" value="1" class="h-10 w-full rounded-md border border-gray-300 bg-white px-3 text-sm focus:outline-none focus:ring-2 focus:ring-gray-950">
                    <button type="button" class="remove-row inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-md border border-red-200 bg-red-50 text-red-600 hover:bg-red-100">
                        <i class="bx bx-trash text-lg"></i>
                    </button>
                </div>
            </div>
        `;
        container.appendChild(row);
        bindRow(row);
        syncMedicineOptions();
    });

    container.querySelectorAll('.medicine-row').forEach(bindRow);
    syncMedicineOptions();
});
</script>

<?= $this->endSection() ?>
