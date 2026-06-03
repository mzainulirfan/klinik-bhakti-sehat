<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="space-y-6">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
        <div>
            <a href="/pendaftaran" class="inline-flex items-center gap-1 text-sm font-medium text-gray-900 hover:text-gray-600">
                <i class="bx bx-arrow-back"></i>
                Kembali ke pendaftaran
            </a>
            <h1 class="mt-3 text-2xl font-semibold tracking-tight text-gray-950">Pendaftaran Pasien Baru</h1>
            <p class="mt-1 text-sm text-gray-500">Lengkapi identitas pasien dan buat kunjungan pertama dalam satu alur.</p>
        </div>
        <div class="rounded-lg border border-gray-200 bg-white px-4 py-3 text-sm text-gray-700 shadow-sm">
            <i class="bx bx-info-circle mr-1 text-lg align-[-3px]"></i>
            No. RM akan dibuat otomatis oleh sistem.
        </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-[1fr_340px]">
        <form action="/pendaftaran/store" method="post" class="space-y-6">
            <?= csrf_field() ?>
            <section class="rounded-lg border border-gray-200 bg-white shadow-sm">
                <div class="flex items-center gap-3 border-b border-gray-200 p-6">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-gray-950 text-sm font-semibold text-white">1</span>
                    <div>
                        <h2 class="text-base font-semibold text-gray-950">Identitas Pasien</h2>
                        <p class="text-sm text-gray-500">Data dasar untuk nomor rekam medis.</p>
                    </div>
                </div>
                <div class="grid gap-4 p-6 md:grid-cols-2">
                    <div class="md:col-span-2">
                        <label class="mb-1.5 block text-sm font-medium text-gray-900">Nama Lengkap <span class="text-red-600">*</span></label>
                        <input name="nama" value="<?= old('nama') ?>" class="<?= isset($validation) && $validation->hasError('nama') ? 'border-red-500 focus:ring-red-500' : 'border-gray-300 focus:ring-gray-950' ?> h-10 w-full rounded-md border bg-white px-3 text-sm focus:outline-none focus:ring-2" placeholder="Contoh: Andi Setiawan">
                        <?php if (isset($validation) && $validation->hasError('nama')): ?>
                            <p class="mt-1 text-xs text-red-600"><?= $validation->getError('nama') ?></p>
                        <?php endif; ?>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-900">Tanggal Lahir <span class="text-red-600">*</span></label>
                        <input type="date" name="tgl_lahir" value="<?= old('tgl_lahir') ?>" class="<?= isset($validation) && $validation->hasError('tgl_lahir') ? 'border-red-500 focus:ring-red-500' : 'border-gray-300 focus:ring-gray-950' ?> h-10 w-full rounded-md border bg-white px-3 text-sm focus:outline-none focus:ring-2">
                        <?php if (isset($validation) && $validation->hasError('tgl_lahir')): ?>
                            <p class="mt-1 text-xs text-red-600"><?= $validation->getError('tgl_lahir') ?></p>
                        <?php endif; ?>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-900">Jenis Kelamin <span class="text-red-600">*</span></label>
                        <div class="grid grid-cols-2 gap-3">
                            <label class="rounded-md border border-gray-200 bg-white p-3 text-sm text-gray-700 hover:bg-gray-50"><input type="radio" name="jenis_kelamin" value="L" class="mr-2 text-gray-950 focus:ring-gray-950" <?= old('jenis_kelamin') === 'P' ? '' : 'checked' ?>> Laki-laki</label>
                            <label class="rounded-md border border-gray-200 bg-white p-3 text-sm text-gray-700 hover:bg-gray-50"><input type="radio" name="jenis_kelamin" value="P" class="mr-2 text-gray-950 focus:ring-gray-950" <?= old('jenis_kelamin') === 'P' ? 'checked' : '' ?>> Perempuan</label>
                        </div>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-900">No. Telepon</label>
                        <input name="no_telp" value="<?= old('no_telp') ?>" class="<?= isset($validation) && $validation->hasError('no_telp') ? 'border-red-500 focus:ring-red-500' : 'border-gray-300 focus:ring-gray-950' ?> h-10 w-full rounded-md border bg-white px-3 text-sm focus:outline-none focus:ring-2" placeholder="08xxxxxxxxxx">
                        <?php if (isset($validation) && $validation->hasError('no_telp')): ?>
                            <p class="mt-1 text-xs text-red-600"><?= $validation->getError('no_telp') ?></p>
                        <?php endif; ?>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-900">Golongan Darah</label>
                        <select name="gol_darah" class="h-10 w-full rounded-md border border-gray-300 bg-white px-3 text-sm focus:outline-none focus:ring-2 focus:ring-gray-950">
                            <option value="">Belum diketahui</option>
                            <?php foreach(['A', 'B', 'AB', 'O'] as $g): ?>
                                <option value="<?= $g ?>" <?= old('gol_darah') === $g ? 'selected' : '' ?>><?= $g ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="mb-1.5 block text-sm font-medium text-gray-900">Alamat <span class="text-red-600">*</span></label>
                        <textarea name="alamat" rows="3" class="<?= isset($validation) && $validation->hasError('alamat') ? 'border-red-500 focus:ring-red-500' : 'border-gray-300 focus:ring-gray-950' ?> w-full rounded-md border bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2" placeholder="Alamat lengkap pasien"><?= old('alamat') ?></textarea>
                        <?php if (isset($validation) && $validation->hasError('alamat')): ?>
                            <p class="mt-1 text-xs text-red-600"><?= $validation->getError('alamat') ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="md:col-span-2">
                        <label class="mb-1.5 block text-sm font-medium text-gray-900">Alergi</label>
                        <input name="alergi" value="<?= old('alergi') ?>" class="h-10 w-full rounded-md border border-gray-300 bg-white px-3 text-sm focus:outline-none focus:ring-2 focus:ring-gray-950" placeholder="Contoh: Amoxicillin, seafood, atau tulis '-'">
                    </div>
                </div>
            </section>

            <section class="rounded-lg border border-gray-200 bg-white shadow-sm">
                <div class="flex items-center gap-3 border-b border-gray-200 p-6">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-gray-950 text-sm font-semibold text-white">2</span>
                    <div>
                        <h2 class="text-base font-semibold text-gray-950">Kunjungan Pertama</h2>
                        <p class="text-sm text-gray-500">Pilih dokter dan layanan yang akan dituju.</p>
                    </div>
                </div>
                <div class="grid gap-4 p-6 md:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-900">Dokter <span class="text-red-600">*</span></label>
                        <select name="doctor_id" class="h-10 w-full rounded-md border border-gray-300 bg-white px-3 text-sm focus:outline-none focus:ring-2 focus:ring-gray-950">
                            <?php foreach ($doctors as $doctor): ?>
                                <option value="<?= esc($doctor['id']) ?>" <?= old('doctor_id') == $doctor['id'] ? 'selected' : '' ?>><?= esc($doctor['nama']) ?> - <?= esc($doctor['spesialisasi']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-900">Layanan <span class="text-red-600">*</span></label>
                        <select name="layanan" class="h-10 w-full rounded-md border border-gray-300 bg-white px-3 text-sm focus:outline-none focus:ring-2 focus:ring-gray-950">
                            <?php foreach(['Umum', 'Gigi', 'Anak'] as $l): ?>
                                <option value="<?= $l ?>" <?= old('layanan') === $l ? 'selected' : '' ?>><?= $l ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="mb-1.5 block text-sm font-medium text-gray-900">Keluhan Awal</label>
                        <textarea name="keluhan_awal" rows="4" class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-gray-950" placeholder="Ringkas keluhan awal pasien untuk membantu dokter."><?= old('keluhan_awal') ?></textarea>
                    </div>
                </div>
            </section>

            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <a href="/pendaftaran" class="inline-flex h-10 items-center justify-center rounded-md border border-gray-300 bg-white px-4 text-sm font-medium text-gray-900 hover:bg-gray-50">Batal</a>
                <button class="inline-flex h-10 items-center justify-center gap-2 rounded-md bg-gray-950 px-4 text-sm font-medium text-white hover:bg-gray-800">
                    <i class="bx bx-save text-lg"></i>
                    Simpan dan Buat Antrean
                </button>
            </div>
        </form>

        <aside class="space-y-4 xl:sticky xl:top-20 xl:self-start">
            <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
                <h2 class="text-base font-semibold text-gray-950">Alur Setelah Simpan</h2>
                <div class="mt-4 space-y-4">
                    <div class="flex gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full border border-gray-200 bg-gray-50 text-gray-700"><i class="bx bx-id-card"></i></span>
                        <div><p class="text-sm font-medium text-gray-950">Rekam medis dibuat</p><p class="text-xs text-gray-500">Pasien mendapat nomor RM.</p></div>
                    </div>
                    <div class="flex gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full border border-gray-200 bg-gray-50 text-gray-700"><i class="bx bx-list-ol"></i></span>
                        <div><p class="text-sm font-medium text-gray-950">Antrean dibuat</p><p class="text-xs text-gray-500">Status masuk `waiting_exam`.</p></div>
                    </div>
                    <div class="flex gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full border border-gray-200 bg-gray-50 text-gray-700"><i class="bx bx-building-house"></i></span>
                        <div><p class="text-sm font-medium text-gray-950">Pasien menunggu dokter</p><p class="text-xs text-gray-500">Arahkan pasien ke ruang tunggu.</p></div>
                    </div>
                </div>
            </div>

            <div class="rounded-lg border border-gray-200 bg-gray-50 p-5 text-sm text-gray-700">
                <p class="font-semibold text-gray-950">Catatan petugas</p>
                <p class="mt-1 leading-6">Pastikan nomor telepon dapat dihubungi dan alergi obat ditulis jelas jika pasien menyebutkan riwayat alergi.</p>
            </div>
        </aside>
    </div>
</div>

<?= $this->endSection() ?>
