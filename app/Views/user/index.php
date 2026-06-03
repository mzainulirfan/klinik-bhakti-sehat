<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="space-y-6">
    <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2 rounded-full border border-gray-200 bg-gray-50 px-3 py-1 text-xs font-medium text-gray-600">
                    <i class="bx bx-shield-quarter text-base"></i>
                    Owner Control Panel
                </div>
                <h1 class="mt-4 text-2xl font-semibold tracking-tight text-gray-950">Manajemen Pengguna & Peran</h1>
                <p class="mt-2 text-sm leading-6 text-gray-500">Kelola akun staf klinik, atur hak akses (role), dan pantau status aktif pengguna sistem.</p>
            </div>
            <button onclick="openModal('modal-user')" class="inline-flex items-center justify-center gap-2 rounded-lg bg-gray-950 px-4 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-950 focus:ring-offset-2">
                <i class="bx bx-user-plus text-base"></i>
                Tambah Pengguna
            </button>
        </div>
    </section>

    <section class="rounded-xl border border-gray-200 bg-white shadow-sm overflow-hidden">
        <div class="border-b border-gray-100 p-5">
            <h2 class="text-base font-semibold text-gray-950">Daftar Akun Pengguna</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left">
                <thead class="bg-gray-50/50">
                    <tr>
                        <th class="px-6 py-3 text-xs font-medium uppercase tracking-wider text-gray-500">Pengguna</th>
                        <th class="px-6 py-3 text-xs font-medium uppercase tracking-wider text-gray-500">Role Terdaftar</th>
                        <th class="px-6 py-3 text-xs font-medium uppercase tracking-wider text-gray-500">Status</th>
                        <th class="px-6 py-3 text-xs font-medium uppercase tracking-wider text-gray-500">Terdaftar</th>
                        <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php foreach ($users as $u): ?>
                        <tr class="transition hover:bg-gray-50/50">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-gray-100 text-sm font-bold text-gray-900">
                                        <?= strtoupper(substr($u['nama'], 0, 1)) ?>
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-gray-950"><?= esc($u['nama']) ?></p>
                                        <p class="text-xs text-gray-500">@<?= esc($u['username']) ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-1">
                                    <?php foreach (explode(',', $u['role']) as $r): ?>
                                        <span class="inline-flex items-center rounded-md bg-gray-100 px-2 py-0.5 text-[11px] font-medium text-gray-600 ring-1 ring-inset ring-gray-200">
                                            <?= ucfirst(esc($r)) ?>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="<?= badge_class($u['status']) ?>"><?= esc(status_label($u['status'])) ?></span>
                            </td>
                            <td class="px-6 py-4 text-xs text-gray-500">
                                <?= date('d M Y', strtotime($u['created_at'])) ?>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
                                    <button 
                                        onclick="editUser(<?= htmlspecialchars(json_encode($u)) ?>)"
                                        class="px-3 py-2 text-xs font-medium text-gray-700 transition hover:bg-gray-50"
                                    >Ubah</button>
                                    <form action="/user/toggle/<?= esc($u['id']) ?>" method="post" class="inline">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="border-l border-gray-200 px-3 py-2 text-xs font-medium text-gray-700 transition hover:bg-gray-50">
                                            <?= $u['status'] === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' ?>
                                        </button>
                                    </form>
                                    <form action="/user/delete/<?= esc($u['id']) ?>" method="post" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna ini? Tindakan ini tidak dapat dibatalkan.')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="border-l border-gray-200 px-3 py-2 text-xs font-medium text-red-600 transition hover:bg-red-50">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<!-- Modal Pengguna -->
<div id="modal-user" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
        <div onclick="closeModal('modal-user')" class="fixed inset-0 bg-gray-500/75 transition-opacity backdrop-blur-sm"></div>

        <div class="relative transform overflow-hidden rounded-xl bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
            <div class="border-b border-gray-200 bg-white px-6 py-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-950" id="modal-title">Tambah Pengguna Baru</h3>
                    <button onclick="closeModal('modal-user')" class="text-gray-400 hover:text-gray-500 transition">
                        <i class="bx bx-x text-2xl"></i>
                    </button>
                </div>
            </div>

            <form id="form-user" action="/user/store" method="post">
                <?= csrf_field() ?>
                <div class="bg-white px-6 py-5 space-y-4">
                    <div id="field-username">
                        <label class="mb-1.5 block text-sm font-medium text-gray-700">Nama Pengguna <span class="text-red-600">*</span></label>
                        <input name="username" id="input-username" required class="<?= isset($validation) && $validation->hasError('username') ? 'border-red-500 focus:ring-red-500' : 'border-gray-200 focus:ring-gray-950' ?> w-full rounded-lg border bg-white px-3 py-2.5 text-sm text-gray-950 outline-none transition focus:ring-2">
                        <?php if (isset($validation) && $validation->hasError('username')): ?>
                            <p class="mt-1 text-xs text-red-600 font-medium"><?= $validation->getError('username') ?></p>
                        <?php endif; ?>
                    </div>
                    
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700">Nama Lengkap <span class="text-red-600">*</span></label>
                        <input name="nama" id="input-nama" value="<?= old('nama') ?>" required class="<?= isset($validation) && $validation->hasError('nama') ? 'border-red-500 focus:ring-red-500' : 'border-gray-200 focus:ring-gray-950' ?> w-full rounded-lg border bg-white px-3 py-2.5 text-sm text-gray-950 outline-none transition focus:ring-2">
                        <?php if (isset($validation) && $validation->hasError('nama')): ?>
                            <p class="mt-1 text-xs text-red-600 font-medium"><?= $validation->getError('nama') ?></p>
                        <?php endif; ?>
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700">Kata Sandi <span id="pwd-required" class="text-red-600">*</span></label>
                        <input type="password" name="password" id="input-password" class="<?= isset($validation) && $validation->hasError('password') ? 'border-red-500 focus:ring-red-500' : 'border-gray-200 focus:ring-gray-950' ?> w-full rounded-lg border bg-white px-3 py-2.5 text-sm text-gray-950 outline-none transition focus:ring-2" placeholder="Minimal 6 karakter">
                        <p id="pwd-hint" class="mt-1.5 text-[11px] text-gray-400 hidden">Kosongkan jika tidak ingin mengubah kata sandi.</p>
                        <?php if (isset($validation) && $validation->hasError('password')): ?>
                            <p class="mt-1 text-xs text-red-600 font-medium"><?= $validation->getError('password') ?></p>
                        <?php endif; ?>
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700">Pilih Peran (multi-pilih) <span class="text-red-600">*</span></label>
                        <div class="grid grid-cols-2 gap-2 mt-2">
                            <?php foreach($roles as $role): ?>
                                <label class="flex items-center gap-2 rounded-lg border border-gray-200 px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 transition cursor-pointer">
                                    <input type="checkbox" name="roles[]" value="<?= esc($role['name']) ?>" class="rounded border-gray-300 text-gray-950 focus:ring-gray-950 checkbox-role">
                                    <?= esc($role['label']) ?>
                                </label>
                            <?php endforeach; ?>
                        </div>
                        <?php if (isset($validation) && $validation->hasError('roles')): ?>
                            <p class="mt-1 text-xs text-red-600 font-medium">Pilih minimal satu peran.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="bg-gray-50 px-6 py-4 sm:flex sm:flex-row-reverse">
                    <button type="submit" id="btn-submit" class="inline-flex w-full justify-center rounded-lg bg-gray-950 px-4 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-gray-800 transition sm:ml-3 sm:w-auto focus:ring-2 focus:ring-gray-950 focus:ring-offset-2">
                        Simpan Pengguna
                    </button>
                    <button type="button" onclick="closeModal('modal-user')" class="mt-3 inline-flex w-full justify-center rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 transition sm:mt-0 sm:w-auto">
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
    
    if (id === 'modal-user') {
        setTimeout(() => {
            document.getElementById('modal-title').textContent = 'Tambah Pengguna Baru';
            document.getElementById('form-user').action = '/user/store';
            document.getElementById('btn-submit').textContent = 'Simpan Pengguna';
            document.getElementById('form-user').reset();
            
            document.getElementById('field-username').classList.remove('hidden');
            document.getElementById('input-username').required = true;
            document.getElementById('pwd-required').classList.remove('hidden');
            document.getElementById('input-password').required = true;
            document.getElementById('pwd-hint').classList.add('hidden');
        }, 300);
    }
}

function editUser(u) {
    openModal('modal-user');
    document.getElementById('modal-title').textContent = 'Ubah Pengguna';
    document.getElementById('form-user').action = '/user/update/' + u.id;
    document.getElementById('btn-submit').textContent = 'Simpan Perubahan';
    
    document.getElementById('input-nama').value = u.nama;
    
    // Hide username (read-only context)
    document.getElementById('field-username').classList.add('hidden');
    document.getElementById('input-username').required = false;

    // Kata sandi menjadi opsional saat ubah data.
    document.getElementById('pwd-required').classList.add('hidden');
    document.getElementById('input-password').required = false;
    document.getElementById('pwd-hint').classList.remove('hidden');

    // Reset and Set roles
    const checkboxes = document.querySelectorAll('.checkbox-role');
    const userRoles = u.role.split(',');
    checkboxes.forEach(cb => {
        cb.checked = userRoles.includes(cb.value);
    });
}

// Auto-open if validation error
<?php $openModal = session()->getFlashdata('openModal'); ?>
<?php if ($openModal): ?>
    document.addEventListener('DOMContentLoaded', () => {
        <?php if ($openModal === true): ?>
            openModal('modal-user');
        <?php else: ?>
            const users = <?= json_encode($users) ?>;
            const u = users.find(x => x.id == <?= (int)$openModal ?>);
            if (u) editUser(u);
        <?php endif; ?>
    });
<?php endif; ?>

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeModal('modal-user');
});
</script>

<?= $this->endSection() ?>
