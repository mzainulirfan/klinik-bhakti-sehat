<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset Kata Sandi - KlinikKu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#fafafa] text-gray-900 selection:bg-gray-900 selection:text-white">
    <div class="flex min-h-screen items-center justify-center p-6 md:p-12">
        <div class="relative w-full max-w-[520px]">
            <div class="absolute -top-24 -left-24 h-64 w-64 rounded-full bg-gray-200/30 blur-3xl"></div>
            <div class="absolute -bottom-24 -right-24 h-64 w-64 rounded-full bg-gray-200/30 blur-3xl"></div>

            <div class="relative overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-2xl shadow-gray-200/50">
                <div class="bg-gray-950 p-8 text-center text-white">
                    <div class="mx-auto mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-white/10 backdrop-blur-md ring-1 ring-white/20">
                        <i class="bx bx-key text-3xl"></i>
                    </div>
                    <h1 class="text-2xl font-extrabold tracking-tight">Reset Kata Sandi</h1>
                    <p class="mt-2 text-sm font-medium text-gray-400">Kirim permintaan reset kepada owner.</p>
                </div>

                <div class="p-8 md:p-10">
                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-sm font-medium leading-6 text-green-800">
                            <i class="bx bx-check-circle mr-1 text-lg align-middle"></i>
                            <?= esc(session()->getFlashdata('success')) ?>
                        </div>
                    <?php endif; ?>

                    <div class="mb-6 rounded-xl border border-gray-200 bg-gray-50 p-4 text-sm leading-7 text-gray-600">
                        Demi keamanan, kata sandi tidak diubah otomatis dari halaman publik. Permintaan Anda akan muncul di tab <strong class="text-gray-950">Reset Password</strong> pada menu Pengaturan dan diproses oleh owner.
                    </div>

                    <form action="/reset-password" method="post" class="space-y-5">
                        <?= csrf_field() ?>

                        <div>
                            <label class="mb-2 block text-sm font-bold tracking-tight text-gray-700">Nama Pengguna <span class="text-red-600">*</span></label>
                            <input type="text" name="username" required autofocus value="<?= old('username') ?>"
                                class="<?= isset($validation) && $validation->hasError('username') ? 'border-red-500 focus:ring-red-500' : 'border-gray-200 focus:ring-gray-950' ?> h-12 w-full rounded-xl border bg-white px-4 text-sm font-medium text-gray-950 outline-none transition-all focus:ring-4 focus:ring-gray-950/5"
                                placeholder="Contoh: dokter">
                            <?php if (isset($validation) && $validation->hasError('username')): ?>
                                <p class="mt-1.5 text-xs font-medium text-red-600"><?= esc($validation->getError('username')) ?></p>
                            <?php endif; ?>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-bold tracking-tight text-gray-700">Nama Lengkap</label>
                            <input type="text" name="nama" value="<?= old('nama') ?>"
                                class="h-12 w-full rounded-xl border border-gray-200 bg-white px-4 text-sm font-medium text-gray-950 outline-none transition-all focus:border-gray-950 focus:ring-4 focus:ring-gray-950/5"
                                placeholder="Isi jika berbeda dari data akun">
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-bold tracking-tight text-gray-700">Kontak yang Bisa Dihubungi</label>
                            <input type="text" name="kontak" value="<?= old('kontak') ?>"
                                class="h-12 w-full rounded-xl border border-gray-200 bg-white px-4 text-sm font-medium text-gray-950 outline-none transition-all focus:border-gray-950 focus:ring-4 focus:ring-gray-950/5"
                                placeholder="Nomor WhatsApp atau keterangan shift">
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-bold tracking-tight text-gray-700">Alasan / Catatan</label>
                            <textarea name="alasan" rows="3"
                                class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm font-medium text-gray-950 outline-none transition-all focus:border-gray-950 focus:ring-4 focus:ring-gray-950/5"
                                placeholder="Contoh: lupa kata sandi setelah ganti perangkat"><?= old('alasan') ?></textarea>
                        </div>

                        <button type="submit" class="group flex h-12 w-full items-center justify-center rounded-xl bg-gray-950 px-4 text-sm font-bold text-white shadow-lg shadow-gray-200 transition-all hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-950 focus:ring-offset-2 active:scale-[0.98]">
                            Kirim Permintaan Reset
                            <i class="bx bx-send ml-2 text-lg transition-transform group-hover:translate-x-1"></i>
                        </button>
                    </form>
                </div>
            </div>

            <div class="mt-8 flex flex-col items-center gap-4 text-center">
                <a href="/login" class="text-xs font-bold uppercase tracking-wider text-gray-500 underline decoration-gray-200 underline-offset-4 transition-colors hover:text-gray-950">
                    Kembali ke Login
                </a>
                <a href="/panduan-pengguna#akses-akun" class="text-xs font-medium text-gray-500 hover:text-gray-950">
                    Baca panduan akses akun
                </a>
            </div>
        </div>
    </div>
</body>
</html>
