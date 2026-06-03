<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="space-y-6">
    <!-- Header Section -->
    <section class="rounded-xl border border-gray-200 bg-white p-6 pb-0 shadow-sm">
        <div class="flex flex-col gap-4 md:flex-row md:items-center pb-6">
            <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-gray-950 text-2xl font-bold text-white shadow-sm ring-4 ring-gray-50">
                <?= strtoupper(substr($user['nama'], 0, 1)) ?>
            </div>
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-gray-950"><?= esc($user['nama']) ?></h1>
                <p class="text-sm text-gray-500">Kelola pengaturan akun dan preferensi keamanan Anda.</p>
            </div>
        </div>

        <!-- Tab Navigation -->
        <div class="border-t border-gray-100">
            <nav class="-mb-px flex gap-8" aria-label="Tabs">
                <button onclick="switchTab('info')" id="tab-btn-info" class="tab-btn border-b-2 border-gray-950 px-1 py-4 text-sm font-semibold text-gray-950 transition-all">
                    Informasi Umum
                </button>
                <button onclick="switchTab('security')" id="tab-btn-security" class="tab-btn border-b-2 border-transparent px-1 py-4 text-sm font-medium text-gray-500 hover:border-gray-300 hover:text-gray-700 transition-all">
                    Keamanan
                </button>
            </nav>
        </div>
    </section>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="rounded-lg border border-gray-200 bg-gray-50 px-4 py-3 text-sm font-medium text-gray-800">
            <i class="bx bx-check-circle mr-1 text-lg align-middle"></i>
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800">
            <i class="bx bx-error-circle mr-1 text-lg align-middle"></i>
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <!-- Tab Contents -->
    <div id="tab-content-info" class="tab-content">
        <section class="rounded-xl border border-gray-200 bg-white shadow-sm overflow-hidden">
            <div class="border-b border-gray-100 bg-gray-50/50 p-6">
                <h2 class="text-lg font-semibold text-gray-950">Informasi Umum</h2>
                <p class="mt-1 text-sm text-gray-500">Data identitas Anda yang terdaftar di sistem KlinikKu.</p>
            </div>
            <form action="/profil/update" method="post" class="p-6">
                <?= csrf_field() ?>
                <div class="grid gap-6 max-w-xl">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">ID Pengguna (Username)</label>
                        <input disabled value="<?= esc($user['username']) ?>" class="w-full rounded-lg border border-gray-200 bg-gray-50 px-3 py-2.5 text-sm text-gray-500 cursor-not-allowed font-mono">
                        <p class="mt-2 text-xs text-gray-400">Username bersifat permanen dan tidak dapat diubah.</p>
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">Nama Lengkap <span class="text-red-600">*</span></label>
                        <input name="nama" value="<?= old('nama', $user['nama']) ?>" required class="<?= isset($validation) && $validation->hasError('nama') ? 'border-red-500 focus:ring-red-500' : 'border-gray-200 focus:ring-gray-950' ?> w-full rounded-lg border bg-white px-3 py-2.5 text-sm text-gray-950 outline-none transition focus:ring-2">
                        <?php if (isset($validation) && $validation->hasError('nama')): ?>
                            <p class="mt-1.5 text-xs text-red-600 font-medium"><?= $validation->getError('nama') ?></p>
                        <?php endif; ?>
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">Peran Sistem</label>
                        <div class="flex items-center gap-2">
                            <?php 
                            $roles = array_map('trim', explode(',', $user['role']));
                            foreach ($roles as $role): 
                            ?>
                            <span class="inline-flex items-center rounded-md border border-gray-200 bg-gray-50 px-2.5 py-0.5 text-xs font-medium text-gray-700">
                                <i class="bx bxs-shield-alt mr-1 text-gray-400"></i>
                                <?= ucfirst(esc($role)) ?>
                            </span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <div class="mt-8 border-t border-gray-100 pt-6 flex justify-end">
                    <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-gray-950 px-8 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-950 focus:ring-offset-2">
                        <i class="bx bx-save text-lg"></i>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </section>
    </div>

    <div id="tab-content-security" class="tab-content hidden">
        <?php if (!empty($pendingResetRequest)): ?>
            <section class="mb-6 rounded-xl border border-yellow-200 bg-yellow-50 p-5 shadow-sm">
                <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
                    <div class="flex gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-yellow-100 text-yellow-700">
                            <i class="bx bx-key text-xl"></i>
                        </span>
                        <div>
                            <h2 class="text-sm font-semibold text-yellow-900">Akun ini memiliki permintaan reset kata sandi aktif.</h2>
                            <p class="mt-1 text-sm leading-6 text-yellow-800">
                                Permintaan dibuat pada <?= date('d M Y, H:i', strtotime($pendingResetRequest['requested_at'])) ?>.
                                Jika Anda sudah berhasil masuk dan tidak membutuhkan reset lagi, batalkan permintaan agar owner tidak memprosesnya.
                            </p>
                        </div>
                    </div>
                    <form action="/profil/reset-password/cancel" method="post" onsubmit="return confirm('Batalkan permintaan reset kata sandi ini?')">
                        <?= csrf_field() ?>
                        <button type="submit" class="inline-flex items-center justify-center rounded-lg border border-yellow-300 bg-white px-4 py-2 text-sm font-semibold text-yellow-900 shadow-sm hover:bg-yellow-100">
                            Batalkan Request
                        </button>
                    </form>
                </div>
            </section>
        <?php endif; ?>

        <section class="rounded-xl border border-gray-200 bg-white shadow-sm overflow-hidden">
            <div class="border-b border-gray-100 bg-gray-50/50 p-6">
                <h2 class="text-lg font-semibold text-gray-950">Keamanan & Kata Sandi</h2>
                <p class="mt-1 text-sm text-gray-500">Perbarui kata sandi Anda secara berkala untuk menjaga keamanan akun.</p>
            </div>
            <form action="/profil/password" method="post" class="p-6">
                <?= csrf_field() ?>
                <div class="grid gap-6 max-w-xl">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">Kata Sandi Saat Ini</label>
                        <div class="relative">
                            <input type="password" name="current_password" required class="<?= isset($validation) && $validation->hasError('current_password') ? 'border-red-500 focus:ring-red-500' : 'border-gray-200 focus:ring-gray-950' ?> w-full rounded-lg border bg-white px-4 py-2.5 text-sm text-gray-950 outline-none transition focus:ring-2" placeholder="Masukkan kata sandi saat ini">
                            <i class="bx bx-lock absolute right-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        </div>
                        <?php if (isset($validation) && $validation->hasError('current_password')): ?>
                            <p class="mt-1.5 text-xs text-red-600 font-medium"><?= $validation->getError('current_password') ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="grid gap-6 md:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700">Kata Sandi Baru</label>
                            <input type="password" name="new_password" required class="<?= isset($validation) && $validation->hasError('new_password') ? 'border-red-500 focus:ring-red-500' : 'border-gray-200 focus:ring-gray-950' ?> w-full rounded-lg border bg-white px-4 py-2.5 text-sm text-gray-950 outline-none transition focus:ring-2" placeholder="Min. 6 karakter">
                            <?php if (isset($validation) && $validation->hasError('new_password')): ?>
                                <p class="mt-1.5 text-xs text-red-600 font-medium"><?= $validation->getError('new_password') ?></p>
                            <?php endif; ?>
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700">Konfirmasi Kata Sandi Baru</label>
                            <input type="password" name="confirm_password" required class="<?= isset($validation) && $validation->hasError('confirm_password') ? 'border-red-500 focus:ring-red-500' : 'border-gray-200 focus:ring-gray-950' ?> w-full rounded-lg border bg-white px-4 py-2.5 text-sm text-gray-950 outline-none transition focus:ring-2" placeholder="Ulangi kata sandi baru">
                            <?php if (isset($validation) && $validation->hasError('confirm_password')): ?>
                                <p class="mt-1.5 text-xs text-red-600 font-medium"><?= $validation->getError('confirm_password') ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="mt-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                        <i class="bx bx-error-circle mr-1 text-lg align-middle"></i>
                        <?= esc(session()->getFlashdata('error')) ?>
                    </div>
                <?php endif; ?>

                <div class="mt-8 border-t border-gray-100 pt-6 flex justify-end">
                    <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-gray-950 px-8 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-950 focus:ring-offset-2">
                        <i class="bx bx-shield-quarter text-lg"></i>
                        Perbarui Keamanan
                    </button>
                </div>
            </form>
        </section>
    </div>
</div>

<script>
function switchTab(tabId) {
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
    
    const activeBtn = document.getElementById('tab-btn-' + tabId);
    activeBtn.classList.remove('border-transparent', 'text-gray-500', 'font-medium');
    activeBtn.classList.add('border-gray-950', 'text-gray-950', 'font-semibold');

    // Save active tab to localStorage
    localStorage.setItem('active_profile_tab', tabId);
}

// Load active tab on page load
document.addEventListener('DOMContentLoaded', () => {
    const activeTab = localStorage.getItem('active_profile_tab') || 'info';
    switchTab(activeTab);
});
</script>

<?= $this->endSection() ?>
