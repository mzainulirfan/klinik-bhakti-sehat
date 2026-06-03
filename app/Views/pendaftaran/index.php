<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$selectedPatient = $patients[0] ?? null;
$queueNumber = $nextQueue ?? 'A001';
?>

<div class="space-y-6">
    <section class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between">
            <div class="max-w-2xl">
                <div class="inline-flex items-center rounded-md border border-gray-200 bg-gray-50 px-2.5 py-1 text-xs font-medium text-gray-700">Front Office</div>
                <h1 class="mt-4 text-3xl font-semibold tracking-tight text-gray-950">Pendaftaran Kunjungan</h1>
                <p class="mt-2 text-sm leading-6 text-gray-500">Cari pasien lama, pilih dokter, lalu buat antrean pemeriksaan. Untuk pasien yang belum punya nomor rekam medis, gunakan form pasien baru.</p>
                <div class="mt-5 flex flex-wrap gap-3">
                    <a href="/pendaftaran/create" class="inline-flex items-center gap-2 rounded-md bg-gray-950 px-4 py-2 text-sm font-medium text-white hover:bg-gray-800">
                        <i class="bx bx-user-plus text-lg"></i>
                        Daftarkan Pasien Baru
                    </a>
                    <a href="/pasien" class="inline-flex items-center gap-2 rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-900 hover:bg-gray-50">
                        <i class="bx bx-search-alt text-lg"></i>
                        Lihat Semua Pasien
                    </a>
                </div>
            </div>
            <div class="w-full rounded-lg border border-gray-200 bg-gray-50 p-5 lg:w-72">
                <p class="text-sm text-gray-500">Nomor antrean berikutnya</p>
                <p class="mt-2 text-4xl font-semibold tracking-tight text-gray-950"><?= esc($queueNumber) ?></p>
                <p class="mt-3 text-xs leading-5 text-gray-500">Nomor dibuat otomatis berdasarkan jumlah kunjungan hari ini.</p>
            </div>
        </div>
    </section>

    <div class="grid gap-6 xl:grid-cols-[1fr_380px]">
        <div class="space-y-6">
            <section class="rounded-lg border border-gray-200 bg-white shadow-sm">
                <div class="flex flex-col gap-4 border-b border-gray-200 p-6 md:flex-row md:items-center md:justify-between">
                    <div>
                        <h2 class="text-base font-semibold text-gray-950">Cari Pasien Lama</h2>
                        <p class="mt-1 text-sm text-gray-500">Gunakan nama, nomor rekam medis, atau nomor telepon.</p>
                    </div>
                    <span class="inline-flex w-fit items-center gap-2 rounded-md border border-gray-200 bg-white px-2.5 py-1 text-xs font-medium text-gray-700">
                        <i class="bx bx-id-card text-base"></i>
                        <?= count($patients) ?> hasil
                    </span>
                </div>
                <form action="/pendaftaran/search" method="get" class="flex flex-col gap-3 p-6 sm:flex-row">
                    <div class="relative flex-1">
                        <i class="bx bx-search absolute left-3 top-1/2 -translate-y-1/2 text-xl text-gray-400"></i>
                        <input name="q" value="<?= esc($keyword ?? '') ?>" class="h-10 w-full rounded-md border border-gray-300 bg-white py-2 pl-10 pr-3 text-sm text-gray-900 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-950" placeholder="Contoh: Budi, RM-2026-001, 0812...">
                    </div>
                    <button class="inline-flex h-10 items-center justify-center gap-2 rounded-md bg-gray-950 px-5 text-sm font-medium text-white hover:bg-gray-800">
                        <i class="bx bx-search-alt text-lg"></i>
                        Cari
                    </button>
                </form>
            </section>

            <section class="rounded-lg border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-200 p-6">
                    <h2 class="text-base font-semibold text-gray-950">Hasil Pencarian</h2>
                    <p class="mt-1 text-sm text-gray-500">Pilih pasien yang akan dibuatkan kunjungan baru.</p>
                </div>
                <div class="divide-y divide-gray-100">
                    <?php foreach ($patients as $index => $patient): ?>
                        <label class="group flex cursor-pointer items-start gap-4 p-5 hover:bg-gray-50">
                            <input type="radio" name="preview_patient" value="<?= esc($patient['id']) ?>" data-patient-name="<?= esc($patient['nama']) ?>" data-patient-rm="<?= esc($patient['no_rm']) ?>" class="mt-1 h-4 w-4 border-gray-300 text-gray-950 focus:ring-gray-950" <?= $index === 0 ? 'checked' : '' ?>>
                            <span class="flex min-w-0 flex-1 flex-col gap-2">
                                <span class="flex flex-col justify-between gap-2 sm:flex-row sm:items-start">
                                    <span>
                                        <span class="block font-medium text-gray-950"><?= esc($patient['nama']) ?></span>
                                        <span class="mt-0.5 block text-sm text-gray-500"><?= esc($patient['no_rm']) ?> - <?= esc($patient['no_telp']) ?></span>
                                    </span>
                                    <span class="<?= badge_class($patient['status']) ?>"><?= esc(status_label($patient['status'])) ?></span>
                                </span>
                                <span class="grid gap-2 text-xs text-gray-500 sm:grid-cols-3">
                                    <span><i class="bx bx-calendar mr-1"></i><?= esc(format_tanggal($patient['tgl_lahir'])) ?></span>
                                    <span><i class="bx bx-droplet mr-1"></i>Gol. darah <?= esc($patient['gol_darah']) ?></span>
                                    <span class="truncate"><i class="bx bx-map mr-1"></i><?= esc($patient['alamat']) ?></span>
                                </span>
                            </span>
                        </label>
                    <?php endforeach; ?>
                    <?php if ($patients === []): ?>
                        <div class="p-8 text-center">
                            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-gray-100 text-gray-500">
                                <i class="bx bx-search-alt text-2xl"></i>
                            </div>
                            <p class="mt-3 text-sm font-medium text-gray-950">Pasien tidak ditemukan</p>
                            <p class="mt-1 text-sm text-gray-500">Coba kata kunci lain atau daftarkan sebagai pasien baru.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        </div>

        <aside class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm xl:sticky xl:top-20 xl:self-start">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="text-base font-semibold text-gray-950">Buat Kunjungan</h2>
                    <p class="mt-1 text-sm text-gray-500">Data antrean untuk pasien terpilih.</p>
                </div>
                <span class="rounded-md border border-gray-200 bg-gray-50 px-3 py-2 text-lg font-semibold text-gray-950"><?= esc($queueNumber) ?></span>
            </div>

            <div id="selected-patient-panel" class="mt-5 <?= $selectedPatient ? '' : 'hidden' ?> rounded-lg border border-gray-200 bg-gray-50 p-4">
                <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Pasien dipilih</p>
                <p id="display-patient-name" class="mt-2 font-semibold text-gray-950"><?= esc($selectedPatient['nama'] ?? '') ?></p>
                <p id="display-patient-rm" class="mt-1 text-sm text-gray-500"><?= esc($selectedPatient['no_rm'] ?? '') ?></p>
            </div>

            <form action="/pendaftaran/store" method="post" class="mt-5 space-y-4">
                <input type="hidden" name="patient_id" id="input-patient-id" value="<?= esc($selectedPatient['id'] ?? '') ?>">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-900">Dokter <span class="text-red-600">*</span></label>
                    <select name="doctor_id" class="h-10 w-full rounded-md border border-gray-300 bg-white px-3 text-sm focus:outline-none focus:ring-2 focus:ring-gray-950">
                        <?php foreach ($doctors as $doctor): ?>
                            <option value="<?= esc($doctor['id']) ?>"><?= esc($doctor['nama']) ?> - <?= esc($doctor['spesialisasi']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-900">Layanan <span class="text-red-600">*</span></label>
                    <select name="layanan" class="h-10 w-full rounded-md border border-gray-300 bg-white px-3 text-sm focus:outline-none focus:ring-2 focus:ring-gray-950">
                        <option>Umum</option>
                        <option>Gigi</option>
                        <option>Anak</option>
                    </select>
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-900">Keluhan Awal</label>
                    <textarea name="keluhan_awal" rows="4" class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-gray-950" placeholder="Contoh: demam sejak tadi malam"></textarea>
                </div>
                <button class="inline-flex h-10 w-full items-center justify-center gap-2 rounded-md bg-gray-950 px-4 text-sm font-medium text-white hover:bg-gray-800">
                    <i class="bx bx-list-plus text-lg"></i>
                    Buat Antrean Pemeriksaan
                </button>
            </form>
        </aside>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const radioButtons = document.querySelectorAll('input[name="preview_patient"]');
    const inputPatientId = document.getElementById('input-patient-id');
    const displayPatientName = document.getElementById('display-patient-name');
    const displayPatientRm = document.getElementById('display-patient-rm');
    const panel = document.getElementById('selected-patient-panel');

    radioButtons.forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.checked) {
                inputPatientId.value = this.value;
                displayPatientName.textContent = this.dataset.patientName;
                displayPatientRm.textContent = this.dataset.patientRm;
                panel.classList.remove('hidden');
            }
        });
    });
});
</script>

<?= $this->endSection() ?>
