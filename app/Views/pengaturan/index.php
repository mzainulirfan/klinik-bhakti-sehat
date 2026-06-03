<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="space-y-6">
    <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
            <div>
                <div class="inline-flex items-center gap-2 rounded-md border border-gray-200 bg-gray-50 px-2.5 py-1 text-xs font-medium text-gray-700">
                    <i class="bx bx-cog text-base"></i>
                    Owner / Pengaturan
                </div>
                <h1 class="mt-4 text-3xl font-semibold tracking-tight text-gray-950">Pengaturan Klinik</h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-gray-500">Kelola identitas klinik dan data master pendukung pelayanan.</p>
            </div>
        </div>

        <!-- Tab Navigation -->
        <div class="mt-8 border-b border-gray-200">
            <nav class="-mb-px flex gap-8" aria-label="Tabs">
                <button onclick="switchTab('identity')" id="tab-btn-identity" class="tab-btn border-b-2 border-gray-950 px-1 pb-4 text-sm font-semibold text-gray-950 transition-all">
                    Identitas Klinik
                </button>
                <button onclick="switchTab('specialty')" id="tab-btn-specialty" class="tab-btn border-b-2 border-transparent px-1 pb-4 text-sm font-medium text-gray-500 hover:border-gray-300 hover:text-gray-700 transition-all">
                    Spesialisasi Dokter
                </button>
                <button onclick="switchTab('schedule')" id="tab-btn-schedule" class="tab-btn border-b-2 border-transparent px-1 pb-4 text-sm font-medium text-gray-500 hover:border-gray-300 hover:text-gray-700 transition-all">
                    Template Jadwal
                </button>
                <button onclick="switchTab('role')" id="tab-btn-role" class="tab-btn border-b-2 border-transparent px-1 pb-4 text-sm font-medium text-gray-500 hover:border-gray-300 hover:text-gray-700 transition-all">
                    Peran & Izin
                </button>
                <button onclick="switchTab('reset-password')" id="tab-btn-reset-password" class="tab-btn border-b-2 border-transparent px-1 pb-4 text-sm font-medium text-gray-500 hover:border-gray-300 hover:text-gray-700 transition-all">
                    Reset Password
                </button>
            </nav>
        </div>
    </section>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="rounded-lg border border-gray-200 bg-gray-50 px-4 py-3 text-sm font-medium text-gray-800">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <!-- Tab Contents -->
    <div id="tab-content-identity" class="tab-content">
        <section class="rounded-xl border border-gray-200 bg-white shadow-sm overflow-hidden">
            <div class="border-b border-gray-200 bg-gray-50/50 p-5">
                <h2 class="text-base font-semibold text-gray-950">Profil & Kontak</h2>
                <p class="mt-1 text-sm text-gray-500">Informasi ini akan muncul pada kop surat, struk, dan kwitansi.</p>
            </div>
            <form action="/pengaturan/identitas/update" method="post" class="p-6">
                <?= csrf_field() ?>
                <div class="grid gap-8 md:grid-cols-2">
                    <div class="space-y-5">
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700">Nama Klinik <span class="text-red-600">*</span></label>
                            <input name="nama_klinik" value="<?= esc($settings['nama_klinik'] ?? '') ?>" required class="h-10 w-full rounded-md border border-gray-300 bg-white px-3 text-sm focus:outline-none focus:ring-2 focus:ring-gray-950" placeholder="Contoh: Klinik Pratama Sehat">
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700">Alamat Klinik <span class="text-red-600">*</span></label>
                            <textarea name="alamat_klinik" required class="w-full rounded-md border border-gray-300 bg-white p-3 text-sm focus:outline-none focus:ring-2 focus:ring-gray-950" rows="4" placeholder="Alamat lengkap klinik"><?= esc($settings['alamat_klinik'] ?? '') ?></textarea>
                        </div>
                    </div>
                    <div class="space-y-5">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-gray-700">Nomor Telepon <span class="text-red-600">*</span></label>
                                <input name="telepon_klinik" value="<?= esc($settings['telepon_klinik'] ?? '') ?>" required class="h-10 w-full rounded-md border border-gray-300 bg-white px-3 text-sm focus:outline-none focus:ring-2 focus:ring-gray-950" placeholder="Contoh: 021-123456">
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-gray-700">Alamat Email</label>
                                <input type="email" name="email_klinik" value="<?= esc($settings['email_klinik'] ?? '') ?>" class="h-10 w-full rounded-md border border-gray-300 bg-white px-3 text-sm focus:outline-none focus:ring-2 focus:ring-gray-950" placeholder="info@klinik.com">
                            </div>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700">Pesan Kaki Struk (Slogan)</label>
                            <input name="pesan_struk" value="<?= esc($settings['pesan_struk'] ?? '') ?>" class="h-10 w-full rounded-md border border-gray-300 bg-white px-3 text-sm focus:outline-none focus:ring-2 focus:ring-gray-950" placeholder="Contoh: Semoga Cepat Sembuh">
                            <p class="mt-2 text-xs text-gray-500 leading-relaxed">Pesan ini akan tercetak di bagian paling bawah pada setiap struk antrean atau kwitansi pembayaran.</p>
                        </div>
                    </div>
                </div>
                <div class="mt-8 flex justify-end border-t border-gray-100 pt-6">
                    <button class="inline-flex h-10 items-center justify-center rounded-md bg-gray-950 px-8 text-sm font-medium text-white hover:bg-gray-800 transition shadow-sm">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </section>
    </div>

    <div id="tab-content-specialty" class="tab-content hidden">
        <section class="rounded-xl border border-gray-200 bg-white shadow-sm overflow-hidden">
            <div class="flex flex-col gap-3 border-b border-gray-200 bg-gray-50/50 p-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-base font-semibold text-gray-950">Master Spesialisasi</h2>
                    <p class="mt-1 text-sm text-gray-500">Daftar spesialisasi yang muncul saat menambah atau mengubah data dokter.</p>
                </div>
                <button onclick="openSpecialtyModal()" class="inline-flex h-9 items-center justify-center gap-2 rounded-md bg-gray-950 px-4 text-sm font-medium text-white hover:bg-gray-800 transition">
                    <i class="bx bx-plus text-lg"></i>
                    Tambah Spesialisasi
                </button>
            </div>

            <div class="divide-y divide-gray-100">
                <?php foreach ($specialties as $specialty): ?>
                    <div class="flex flex-col gap-3 p-5 sm:flex-row sm:items-center sm:justify-between hover:bg-gray-50/50 transition">
                        <div>
                            <p class="text-sm font-semibold text-gray-950"><?= esc($specialty['nama']) ?></p>
                            <p class="mt-1 text-xs text-gray-500">Status: <?= esc(status_label($specialty['status'])) ?></p>
                        </div>
                        <div class="inline-flex w-fit overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
                            <button onclick="editSpecialty(<?= htmlspecialchars(json_encode($specialty)) ?>)" class="px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition border-r border-gray-200">Ubah</button>
                            <form action="/pengaturan/spesialisasi/toggle/<?= esc($specialty['id']) ?>" method="post" class="inline">
                                <?= csrf_field() ?>
                                <button class="px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition"><?= $specialty['status'] === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' ?></button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
                <?php if ($specialties === []): ?>
                    <div class="p-12 text-center">
                        <div class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-gray-100 text-gray-400 mb-4">
                            <i class="bx bx-list-ul text-2xl"></i>
                        </div>
                        <p class="text-sm text-gray-500">Belum ada data spesialisasi dokter.</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </div>

    <div id="tab-content-schedule" class="tab-content hidden">
        <section class="rounded-xl border border-gray-200 bg-white shadow-sm overflow-hidden">
            <div class="flex flex-col gap-3 border-b border-gray-200 bg-gray-50/50 p-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-base font-semibold text-gray-950">Master Jadwal Praktik</h2>
                    <p class="mt-1 text-sm text-gray-500">Template hari dan jam kerja yang bisa dipilih untuk setiap dokter.</p>
                </div>
                <button onclick="openScheduleModal()" class="inline-flex h-9 items-center justify-center gap-2 rounded-md bg-gray-950 px-4 text-sm font-medium text-white hover:bg-gray-800 transition">
                    <i class="bx bx-plus text-lg"></i>
                    Tambah Template
                </button>
            </div>

            <div class="divide-y divide-gray-100">
                <?php foreach ($schedules as $schedule): ?>
                    <div class="flex flex-col gap-3 p-5 sm:flex-row sm:items-center sm:justify-between hover:bg-gray-50/50 transition">
                        <div>
                            <p class="text-sm font-semibold text-gray-950"><?= esc($schedule['label']) ?></p>
                            <div class="mt-1 flex items-center gap-2 text-xs text-gray-500">
                                <span class="inline-flex items-center gap-1 rounded bg-gray-100 px-1.5 py-0.5 font-medium text-gray-600">
                                    <i class="bx bx-calendar"></i> <?= esc($schedule['hari']) ?>
                                </span>
                                <span class="inline-flex items-center gap-1 rounded bg-gray-100 px-1.5 py-0.5 font-medium text-gray-600">
                                    <i class="bx bx-time"></i> <?= esc($schedule['jam_mulai']) ?> - <?= esc($schedule['jam_selesai']) ?>
                                </span>
                                <span class="mx-1">•</span>
                                <span>Status: <?= esc(status_label($schedule['status'])) ?></span>
                            </div>
                        </div>
                        <div class="inline-flex w-fit overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
                            <button onclick="editSchedule(<?= htmlspecialchars(json_encode($schedule)) ?>)" class="px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition border-r border-gray-200">Ubah</button>
                            <form action="/pengaturan/jadwal/toggle/<?= esc($schedule['id']) ?>" method="post" class="inline">
                                <?= csrf_field() ?>
                                <button class="px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition"><?= $schedule['status'] === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' ?></button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
                <?php if ($schedules === []): ?>
                    <div class="p-12 text-center">
                        <div class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-gray-100 text-gray-400 mb-4">
                            <i class="bx bx-calendar-event text-2xl"></i>
                        </div>
                        <p class="text-sm text-gray-500">Belum ada template jadwal praktik.</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </div>

    <div id="tab-content-role" class="tab-content hidden">
        <section class="rounded-xl border border-gray-200 bg-white shadow-sm overflow-hidden">
            <div class="flex flex-col gap-3 border-b border-gray-200 bg-gray-50/50 p-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-base font-semibold text-gray-950">Manajemen Peran (Role)</h2>
                    <p class="mt-1 text-sm text-gray-500">Tentukan izin akses untuk setiap peran pengguna di sistem.</p>
                </div>
            </div>

            <div class="divide-y divide-gray-100">
                <?php foreach ($roles as $role): ?>
                    <div class="p-6 hover:bg-gray-50/30 transition">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                            <div class="space-y-1">
                                <div class="flex items-center gap-2">
                                    <h3 class="font-semibold text-gray-950"><?= esc($role['label']) ?></h3>
                                    <span class="rounded bg-gray-100 px-1.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-gray-500 font-mono"><?= esc($role['name']) ?></span>
                                </div>
                                <p class="text-xs text-gray-500">Izin aktif: <?= count($role['permissions']) ?> dari <?= count($allPermissions) ?></p>
                            </div>
                            <?php if ($role['name'] !== 'owner'): ?>
                                <button onclick="editPermissions(<?= htmlspecialchars(json_encode($role)) ?>)" class="inline-flex h-8 items-center justify-center rounded-md border border-gray-200 bg-white px-3 text-xs font-medium text-gray-700 hover:bg-gray-50 shadow-sm transition">
                                    Atur Izin
                                </button>
                            <?php else: ?>
                                <span class="inline-flex h-8 items-center justify-center rounded-md bg-gray-50 px-3 text-xs font-medium text-gray-400 italic">
                                    Akses Penuh (Default)
                                </span>
                            <?php endif; ?>
                        </div>

                        <div class="mt-4 flex flex-wrap gap-1.5">
                            <?php foreach ($role['permissions'] as $permKey): ?>
                                <span class="inline-flex items-center rounded-md bg-gray-50 px-2 py-0.5 text-[11px] font-medium text-gray-600 ring-1 ring-inset ring-gray-500/10">
                                    <?= esc($permKey) ?>
                                </span>
                            <?php endforeach; ?>
                            <?php if (empty($role['permissions']) && $role['name'] !== 'owner'): ?>
                                <p class="text-xs italic text-gray-400">Belum ada izin yang diberikan.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </div>

    <div id="tab-content-reset-password" class="tab-content hidden">
        <?= $this->include('pengaturan/tabs/reset_password') ?>
    </div>
</div>

<!-- Modal Permissions -->
<div id="modal-permissions" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex min-h-full items-center justify-center p-4">
        <div onclick="closeModal('modal-permissions')" class="fixed inset-0 bg-gray-500/75 backdrop-blur-sm transition-opacity"></div>
        <div class="relative w-full max-w-2xl transform rounded-xl bg-white shadow-2xl transition-all">
            <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4">
                <div>
                    <h3 class="text-lg font-semibold text-gray-950">Atur Izin Akses</h3>
                    <p id="perm-role-label" class="text-xs text-gray-500 font-medium mt-0.5"></p>
                </div>
                <button onclick="closeModal('modal-permissions')" class="text-gray-400 hover:text-gray-500 transition">
                    <i class="bx bx-x text-2xl"></i>
                </button>
            </div>
            <form id="perm-form" action="/pengaturan/role/update-permissions" method="post" class="p-6">
                <?= csrf_field() ?>
                <input type="hidden" name="role_id" id="perm-role-id">
                
                <div class="grid gap-4 sm:grid-cols-2">
                    <?php foreach ($allPermissions as $perm): ?>
                        <label class="relative flex cursor-pointer items-start rounded-lg border border-gray-200 p-4 hover:bg-gray-50 transition">
                            <div class="flex h-5 items-center">
                                <input type="checkbox" name="permissions[]" value="<?= esc($perm['id']) ?>" id="perm-<?= esc($perm['key']) ?>" class="h-4 w-4 rounded border-gray-300 text-gray-900 focus:ring-gray-900">
                            </div>
                            <div class="ml-3 text-sm">
                                <span class="block font-medium text-gray-900"><?= esc($perm['label']) ?></span>
                                <span class="block text-xs text-gray-400 font-mono"><?= esc($perm['key']) ?></span>
                            </div>
                        </label>
                    <?php endforeach; ?>
                </div>

                <div class="mt-8 flex justify-end gap-3 border-t border-gray-100 pt-6">
                    <button type="button" onclick="closeModal('modal-permissions')" class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">Batal</button>
                    <button class="rounded-md bg-gray-950 px-8 py-2 text-sm font-medium text-white hover:bg-gray-800 transition shadow-sm">Simpan Izin</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modals remain the same but with minor style improvements -->
<div id="modal-specialty" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex min-h-full items-center justify-center p-4">
        <div onclick="closeModal('modal-specialty')" class="fixed inset-0 bg-gray-500/75 backdrop-blur-sm transition-opacity"></div>
        <div class="relative w-full max-w-md transform rounded-xl bg-white shadow-2xl transition-all">
            <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4">
                <h3 id="specialty-title" class="text-lg font-semibold text-gray-950">Tambah Spesialisasi</h3>
                <button onclick="closeModal('modal-specialty')" class="text-gray-400 hover:text-gray-500">
                    <i class="bx bx-x text-2xl"></i>
                </button>
            </div>
            <form id="specialty-form" action="/pengaturan/spesialisasi/store" method="post" class="p-6">
                <?= csrf_field() ?>
                <label class="mb-1.5 block text-sm font-medium text-gray-700">Nama Spesialisasi <span class="text-red-600">*</span></label>
                <input name="nama" id="specialty-nama" required class="h-10 w-full rounded-md border border-gray-300 bg-white px-3 text-sm focus:outline-none focus:ring-2 focus:ring-gray-950" placeholder="Contoh: Penyakit Dalam">
                <div class="mt-8 flex justify-end gap-3">
                    <button type="button" onclick="closeModal('modal-specialty')" class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">Batal</button>
                    <button class="rounded-md bg-gray-950 px-6 py-2 text-sm font-medium text-white hover:bg-gray-800 transition shadow-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="modal-schedule" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex min-h-full items-center justify-center p-4">
        <div onclick="closeModal('modal-schedule')" class="fixed inset-0 bg-gray-500/75 backdrop-blur-sm transition-opacity"></div>
        <div class="relative w-full max-w-lg transform rounded-xl bg-white shadow-2xl transition-all">
            <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4">
                <h3 id="schedule-title" class="text-lg font-semibold text-gray-950">Tambah Jadwal Praktik</h3>
                <button onclick="closeModal('modal-schedule')" class="text-gray-400 hover:text-gray-500">
                    <i class="bx bx-x text-2xl"></i>
                </button>
            </div>
            <form id="schedule-form" action="/pengaturan/jadwal/store" method="post" class="p-6">
                <?= csrf_field() ?>
                <div class="space-y-5">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700">Hari <span class="text-red-600">*</span></label>
                        <input name="hari" id="schedule-hari" required class="h-10 w-full rounded-md border border-gray-300 bg-white px-3 text-sm focus:outline-none focus:ring-2 focus:ring-gray-950" placeholder="Contoh: Senin-Jumat">
                    </div>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700">Jam Mulai <span class="text-red-600">*</span></label>
                            <input type="time" name="jam_mulai" id="schedule-jam-mulai" required class="h-10 w-full rounded-md border border-gray-300 bg-white px-3 text-sm focus:outline-none focus:ring-2 focus:ring-gray-950">
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700">Jam Selesai <span class="text-red-600">*</span></label>
                            <input type="time" name="jam_selesai" id="schedule-jam-selesai" required class="h-10 w-full rounded-md border border-gray-300 bg-white px-3 text-sm focus:outline-none focus:ring-2 focus:ring-gray-950">
                        </div>
                    </div>
                </div>
                <div class="mt-8 flex justify-end gap-3">
                    <button type="button" onclick="closeModal('modal-schedule')" class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">Batal</button>
                    <button class="rounded-md bg-gray-950 px-6 py-2 text-sm font-medium text-white hover:bg-gray-800 transition shadow-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function updateSettingTabUrl(tabId, mode = 'push') {
    if (mode === 'none') {
        return;
    }

    const url = new URL(window.location.href);
    url.searchParams.set('tab', tabId);

    if (url.href === window.location.href) {
        return;
    }

    const state = { tab: tabId };
    if (mode === 'replace') {
        window.history.replaceState(state, '', url);
        return;
    }

    window.history.pushState(state, '', url);
}

function switchTab(tabId, historyMode = 'push') {
    const selectedContent = document.getElementById('tab-content-' + tabId);
    const activeBtn = document.getElementById('tab-btn-' + tabId);
    if (!selectedContent || !activeBtn) {
        tabId = 'identity';
    }

    // Hide all contents
    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.add('hidden');
    });
    
    // Show selected content
    document.getElementById('tab-content-' + tabId).classList.remove('hidden');
    
    // Update button styles
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('border-gray-950', 'text-gray-950', 'font-semibold');
        btn.classList.add('border-transparent', 'text-gray-500', 'font-medium');
    });
    
    const selectedBtn = document.getElementById('tab-btn-' + tabId);
    selectedBtn.classList.remove('border-transparent', 'text-gray-500', 'font-medium');
    selectedBtn.classList.add('border-gray-950', 'text-gray-950', 'font-semibold');

    // Save active tab to localStorage
    localStorage.setItem('active_setting_tab', tabId);
    updateSettingTabUrl(tabId, historyMode);
}

function editPermissions(role) {
    document.getElementById('perm-role-label').textContent = role.label + ' (' + role.name + ')';
    document.getElementById('perm-role-id').value = role.id;
    
    // Reset checkboxes
    const checkboxes = document.querySelectorAll('#perm-form input[type="checkbox"]');
    checkboxes.forEach(cb => cb.checked = false);
    
    // Check checkboxes based on role permissions
    // Note: We need to map keys to IDs or just use the keys if they were passed.
    // Actually, it's easier to fetch permission IDs in the controller and pass them.
    // But since I only have keys in the 'role' object here, I'll use a hack or update the controller.
    
    // Re-fetching role permissions keys
    const rolePerms = role.permissions || [];
    
    // Find permission keys in the document (this is a bit fragile but works for this scope)
    rolePerms.forEach(key => {
        const cb = document.getElementById('perm-' + key);
        if (cb) cb.checked = true;
    });
    
    openModal('modal-permissions');
}

// Load active tab on page load
document.addEventListener('DOMContentLoaded', () => {
    const queryTab = new URLSearchParams(window.location.search).get('tab');
    const activeTab = queryTab || localStorage.getItem('active_setting_tab') || 'identity';
    switchTab(activeTab, 'replace');
});

window.addEventListener('popstate', () => {
    const queryTab = new URLSearchParams(window.location.search).get('tab') || 'identity';
    switchTab(queryTab, 'none');
});

function openModal(id) {
    document.getElementById(id).classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
}

function closeModal(id) {
    document.getElementById(id).classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
}

function openSpecialtyModal() {
    document.getElementById('specialty-title').textContent = 'Tambah Spesialisasi';
    document.getElementById('specialty-form').action = '/pengaturan/spesialisasi/store';
    document.getElementById('specialty-nama').value = '';
    openModal('modal-specialty');
}

function editSpecialty(specialty) {
    document.getElementById('specialty-title').textContent = 'Ubah Spesialisasi';
    document.getElementById('specialty-form').action = '/pengaturan/spesialisasi/update/' + specialty.id;
    document.getElementById('specialty-nama').value = specialty.nama || '';
    openModal('modal-specialty');
}

function openScheduleModal() {
    document.getElementById('schedule-title').textContent = 'Tambah Jadwal Praktik';
    document.getElementById('schedule-form').action = '/pengaturan/jadwal/store';
    document.getElementById('schedule-hari').value = '';
    document.getElementById('schedule-jam-mulai').value = '';
    document.getElementById('schedule-jam-selesai').value = '';
    openModal('modal-schedule');
}

function editSchedule(schedule) {
    document.getElementById('schedule-title').textContent = 'Ubah Jadwal Praktik';
    document.getElementById('schedule-form').action = '/pengaturan/jadwal/update/' + schedule.id;
    document.getElementById('schedule-hari').value = schedule.hari || '';
    document.getElementById('schedule-jam-mulai').value = schedule.jam_mulai || '';
    document.getElementById('schedule-jam-selesai').value = schedule.jam_selesai || '';
    openModal('modal-schedule');
}
</script>

<?= $this->endSection() ?>
