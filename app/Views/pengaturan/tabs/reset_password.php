<section class="rounded-xl border border-gray-200 bg-white shadow-sm overflow-hidden">
    <div class="border-b border-gray-100 p-5">
        <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-base font-semibold text-gray-950">Permintaan Reset Kata Sandi</h2>
                <p class="mt-1 text-sm text-gray-500">Permintaan dari halaman lupa sandi akan muncul di sini dan diproses oleh owner.</p>
            </div>
            <span class="inline-flex w-fit items-center rounded-full border border-gray-200 bg-gray-50 px-3 py-1 text-xs font-semibold text-gray-600">
                <?= count($resetRequests ?? []) ?> pending
            </span>
        </div>
    </div>

    <?php if (empty($resetRequests)): ?>
        <div class="p-6">
            <div class="rounded-xl border border-dashed border-gray-200 bg-gray-50 p-6 text-center">
                <i class="bx bx-check-shield text-3xl text-gray-300"></i>
                <p class="mt-2 text-sm font-semibold text-gray-700">Tidak ada permintaan reset kata sandi.</p>
                <p class="mt-1 text-xs text-gray-500">Permintaan baru dari staf akan ditampilkan pada panel ini.</p>
            </div>
        </div>
    <?php else: ?>
        <div class="divide-y divide-gray-100">
            <?php foreach ($resetRequests as $request): ?>
                <?php
                    $requestId = (int) $request['id'];
                    $isOpenRequest = (int) session()->getFlashdata('openResetRequest') === $requestId;
                    $resetValidation = $isOpenRequest ? session()->getFlashdata('resetValidation') : null;
                ?>
                <div class="grid gap-5 p-5 lg:grid-cols-[1fr_1.25fr]">
                    <div>
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-gray-100 text-sm font-bold text-gray-900">
                                <?= strtoupper(substr($request['nama'] ?: $request['username'], 0, 1)) ?>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-950"><?= esc($request['nama'] ?: 'Nama belum diisi') ?></p>
                                <p class="text-xs text-gray-500">@<?= esc($request['username']) ?></p>
                            </div>
                        </div>
                        <dl class="mt-4 grid gap-2 text-xs text-gray-500">
                            <div>
                                <dt class="font-semibold text-gray-700">Kontak</dt>
                                <dd><?= esc($request['kontak'] ?: '-') ?></dd>
                            </div>
                            <div>
                                <dt class="font-semibold text-gray-700">Alasan</dt>
                                <dd><?= esc($request['alasan'] ?: '-') ?></dd>
                            </div>
                            <div>
                                <dt class="font-semibold text-gray-700">Diajukan</dt>
                                <dd><?= date('d M Y, H:i', strtotime($request['requested_at'])) ?></dd>
                            </div>
                        </dl>
                    </div>

                    <?php if (empty($request['user_id'])): ?>
                        <form action="/pengaturan/reset-password-request/reject/<?= esc($requestId) ?>" method="post" class="rounded-xl border border-red-100 bg-red-50 p-4">
                            <?= csrf_field() ?>
                            <p class="text-sm font-semibold text-red-800">Username tidak ditemukan di data pengguna.</p>
                            <p class="mt-1 text-xs leading-5 text-red-700">Tolak permintaan ini atau buat akun baru secara manual jika memang staf belum terdaftar.</p>
                            <button type="submit" class="mt-4 inline-flex items-center justify-center rounded-lg bg-red-600 px-4 py-2 text-xs font-semibold text-white hover:bg-red-700">
                                Tolak Permintaan
                            </button>
                        </form>
                    <?php else: ?>
                        <form action="/pengaturan/reset-password-request/<?= esc($requestId) ?>" method="post" class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                            <?= csrf_field() ?>
                            <?php $defaultPassword = $request['username'] . '123'; ?>
                            <div class="mb-4 grid gap-2 md:grid-cols-2">
                                <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-gray-200 bg-white p-3 text-sm transition hover:bg-gray-50">
                                    <input type="radio" name="reset_mode" value="default" class="mt-1 border-gray-300 text-gray-950 focus:ring-gray-950" onchange="toggleResetMode(<?= esc($requestId) ?>)" checked>
                                    <span>
                                        <span class="block font-semibold text-gray-900">Gunakan password default</span>
                                        <span class="mt-0.5 block text-xs text-gray-500">Set ke <span class="font-mono font-semibold"><?= esc($defaultPassword) ?></span></span>
                                    </span>
                                </label>
                                <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-gray-200 bg-white p-3 text-sm transition hover:bg-gray-50">
                                    <input type="radio" name="reset_mode" value="manual" class="mt-1 border-gray-300 text-gray-950 focus:ring-gray-950" onchange="toggleResetMode(<?= esc($requestId) ?>)">
                                    <span>
                                        <span class="block font-semibold text-gray-900">Buat password baru</span>
                                        <span class="mt-0.5 block text-xs text-gray-500">Owner menentukan sandi manual.</span>
                                    </span>
                                </label>
                            </div>

                            <div id="manual-password-fields-<?= esc($requestId) ?>" class="grid hidden gap-4 md:grid-cols-2">
                                <div>
                                    <label class="mb-1.5 block text-xs font-semibold text-gray-700">Kata Sandi Baru <span class="text-red-600">*</span></label>
                                    <div class="relative">
                                        <input id="new-password-<?= esc($requestId) ?>" type="password" name="new_password" class="<?= $resetValidation && $resetValidation->hasError('new_password') ? 'border-red-500 focus:ring-red-500' : 'border-gray-200 focus:ring-gray-950' ?> w-full rounded-lg border bg-white px-3 py-2 pr-10 text-sm outline-none transition focus:ring-2" placeholder="Minimal 6 karakter">
                                        <button type="button" onclick="toggleResetPasswordVisibility('new-password-<?= esc($requestId) ?>', 'new-password-icon-<?= esc($requestId) ?>')" class="absolute right-2 top-1/2 -translate-y-1/2 rounded-md p-1.5 text-gray-400 hover:bg-gray-100 hover:text-gray-950">
                                            <i id="new-password-icon-<?= esc($requestId) ?>" class="bx bx-hide text-lg"></i>
                                        </button>
                                    </div>
                                    <?php if ($resetValidation && $resetValidation->hasError('new_password')): ?>
                                        <p class="mt-1 text-xs text-red-600"><?= esc($resetValidation->getError('new_password')) ?></p>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <label class="mb-1.5 block text-xs font-semibold text-gray-700">Konfirmasi <span class="text-red-600">*</span></label>
                                    <div class="relative">
                                        <input id="confirm-password-<?= esc($requestId) ?>" type="password" name="confirm_password" class="<?= $resetValidation && $resetValidation->hasError('confirm_password') ? 'border-red-500 focus:ring-red-500' : 'border-gray-200 focus:ring-gray-950' ?> w-full rounded-lg border bg-white px-3 py-2 pr-10 text-sm outline-none transition focus:ring-2" placeholder="Ulangi sandi baru">
                                        <button type="button" onclick="toggleResetPasswordVisibility('confirm-password-<?= esc($requestId) ?>', 'confirm-password-icon-<?= esc($requestId) ?>')" class="absolute right-2 top-1/2 -translate-y-1/2 rounded-md p-1.5 text-gray-400 hover:bg-gray-100 hover:text-gray-950">
                                            <i id="confirm-password-icon-<?= esc($requestId) ?>" class="bx bx-hide text-lg"></i>
                                        </button>
                                    </div>
                                    <?php if ($resetValidation && $resetValidation->hasError('confirm_password')): ?>
                                        <p class="mt-1 text-xs text-red-600"><?= esc($resetValidation->getError('confirm_password')) ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="mt-4">
                                <label class="mb-1.5 block text-xs font-semibold text-gray-700">Catatan Owner</label>
                                <input type="text" name="catatan" class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm outline-none transition focus:ring-2 focus:ring-gray-950" placeholder="Opsional, misalnya: diserahkan langsung saat shift pagi">
                            </div>
                            <div class="mt-4 flex justify-end">
                                <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-gray-950 px-4 py-2 text-xs font-semibold text-white hover:bg-gray-800">
                                    Reset Kata Sandi
                                </button>
                            </div>
                        </form>
                        <form action="/pengaturan/reset-password-request/reject/<?= esc($requestId) ?>" method="post" class="mt-2 flex justify-end">
                            <?= csrf_field() ?>
                            <button type="submit" class="inline-flex items-center justify-center rounded-lg border border-gray-200 bg-white px-4 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50">
                                Tolak Permintaan
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<section class="mt-6 rounded-xl border border-gray-200 bg-white shadow-sm overflow-hidden">
    <div class="border-b border-gray-100 p-5">
        <h2 class="text-base font-semibold text-gray-950">Riwayat Reset Kata Sandi Terbaru</h2>
        <p class="mt-1 text-sm text-gray-500">Status permintaan yang sudah diproses, ditolak, atau dibatalkan oleh pengguna.</p>
    </div>

    <?php if (empty($resetRequestHistory)): ?>
        <div class="p-6 text-sm text-gray-500">Belum ada riwayat reset kata sandi.</div>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left">
                <thead class="bg-gray-50/50">
                    <tr>
                        <th class="px-5 py-3 text-xs font-medium uppercase tracking-wider text-gray-500">Pengguna</th>
                        <th class="px-5 py-3 text-xs font-medium uppercase tracking-wider text-gray-500">Status</th>
                        <th class="px-5 py-3 text-xs font-medium uppercase tracking-wider text-gray-500">Selesai</th>
                        <th class="px-5 py-3 text-xs font-medium uppercase tracking-wider text-gray-500">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php foreach ($resetRequestHistory as $history): ?>
                        <?php
                            $statusMeta = [
                                'completed' => ['Selesai', 'border-green-200 bg-green-50 text-green-700'],
                                'rejected' => ['Ditolak', 'border-red-200 bg-red-50 text-red-700'],
                                'canceled' => ['Dibatalkan', 'border-yellow-200 bg-yellow-50 text-yellow-800'],
                            ][$history['status']] ?? [ucfirst($history['status']), 'border-gray-200 bg-gray-50 text-gray-700'];
                        ?>
                        <tr class="transition hover:bg-gray-50/50">
                            <td class="px-5 py-3">
                                <p class="text-sm font-semibold text-gray-950"><?= esc($history['nama'] ?: '-') ?></p>
                                <p class="text-xs text-gray-500">@<?= esc($history['username']) ?></p>
                            </td>
                            <td class="px-5 py-3">
                                <span class="inline-flex rounded-full border px-2.5 py-0.5 text-xs font-semibold <?= esc($statusMeta[1]) ?>">
                                    <?= esc($statusMeta[0]) ?>
                                </span>
                            </td>
                            <td class="px-5 py-3 text-xs text-gray-500">
                                <?= $history['completed_at'] ? date('d M Y, H:i', strtotime($history['completed_at'])) : '-' ?>
                            </td>
                            <td class="px-5 py-3 text-sm text-gray-600">
                                <?= esc($history['catatan'] ?: '-') ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<script>
function toggleResetMode(requestId) {
    const form = document.querySelector(`form[action="/pengaturan/reset-password-request/${requestId}"]`);
    const manualFields = document.getElementById(`manual-password-fields-${requestId}`);
    if (!form || !manualFields) return;

    const selectedMode = form.querySelector('input[name="reset_mode"]:checked')?.value || 'default';
    const isManual = selectedMode === 'manual';
    manualFields.classList.toggle('hidden', !isManual);

    manualFields.querySelectorAll('input[type="password"], input[type="text"]').forEach((input) => {
        if (input.name === 'new_password' || input.name === 'confirm_password') {
            input.required = isManual;
            if (!isManual) {
                input.value = '';
                input.type = 'password';
            }
        }
    });

    if (!isManual) {
        ['new-password-icon-', 'confirm-password-icon-'].forEach((prefix) => {
            const icon = document.getElementById(prefix + requestId);
            if (icon) {
                icon.classList.remove('bx-show');
                icon.classList.add('bx-hide');
            }
        });
    }
}

function toggleResetPasswordVisibility(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    if (!input || !icon) return;

    const isPassword = input.type === 'password';
    input.type = isPassword ? 'text' : 'password';
    icon.classList.toggle('bx-hide', !isPassword);
    icon.classList.toggle('bx-show', isPassword);
}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[id^="manual-password-fields-"]').forEach((fields) => {
        const requestId = fields.id.replace('manual-password-fields-', '');
        toggleResetMode(requestId);
    });
});
</script>
