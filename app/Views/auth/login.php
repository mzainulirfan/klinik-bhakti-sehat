<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - KlinikKu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-gray-50 text-gray-950 selection:bg-gray-950 selection:text-white">
    <main class="grid min-h-screen lg:grid-cols-[1.08fr_0.92fr]">
        <section class="relative hidden overflow-hidden bg-gray-950 text-white lg:flex lg:flex-col lg:justify-between">
            <div class="absolute inset-0 opacity-20">
                <div class="h-full w-full bg-[linear-gradient(135deg,rgba(255,255,255,0.28)_0%,transparent_34%),linear-gradient(45deg,rgba(255,255,255,0.14)_0%,transparent_30%)]"></div>
            </div>

            <div class="relative z-10 flex items-center px-12 pt-10">
                <a href="/" class="flex items-center gap-3 rounded-2xl px-2 py-1.5 transition hover:bg-white/5">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white text-gray-950 shadow-sm">
                        <i class="bx bx-plus-medical text-2xl"></i>
                    </span>
                    <span>
                        <span class="block text-base font-extrabold tracking-tight">KlinikKu</span>
                        <span class="block text-xs font-medium text-gray-400">Manajemen Klinik</span>
                    </span>
                </a>
            </div>

            <div class="relative z-10 px-12">
                <div class="max-w-2xl">
                    <div class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs font-semibold text-gray-200">
                        <span class="h-2 w-2 rounded-full bg-white"></span>
                        Akses staf klinik
                    </div>
                    <h1 class="mt-6 text-5xl font-extrabold tracking-tight text-white xl:text-6xl">
                        Kelola pelayanan harian dari satu dashboard.
                    </h1>
                    <p class="mt-5 max-w-xl text-base leading-8 text-gray-300">
                        Masuk untuk menangani pendaftaran, antrean, pemeriksaan, resep, pembayaran, laporan, dan pengaturan akses pengguna.
                    </p>
                </div>
            </div>

            <div class="relative z-10 px-12 pb-10">
                <div class="max-w-2xl rounded-2xl border border-white/10 bg-white/[0.06] p-5">
                    <div class="flex items-start gap-4">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white/10 text-white ring-1 ring-white/10">
                            <i class="bx bx-shield-quarter text-2xl"></i>
                        </span>
                        <div>
                            <p class="text-sm font-bold text-white">Akses aman sesuai peran</p>
                            <p class="mt-1 text-sm leading-6 text-gray-400">Setiap akun hanya melihat menu dan pekerjaan yang sesuai dengan permission-nya.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="flex min-h-screen items-center justify-center px-5 py-8 sm:px-8">
            <div class="w-full max-w-md">
                <div class="mb-8 flex items-center lg:hidden">
                    <a href="/" class="flex items-center gap-3">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-gray-950 text-white shadow-sm">
                            <i class="bx bx-plus-medical text-2xl"></i>
                        </span>
                        <span>
                            <span class="block text-base font-extrabold tracking-tight">KlinikKu</span>
                            <span class="block text-xs font-medium text-gray-500">Manajemen Klinik</span>
                        </span>
                    </a>
                </div>

                <div class="rounded-3xl border border-gray-200 bg-white p-6 shadow-xl shadow-gray-200/60 sm:p-8">
                    <div>
                        <div class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-gray-100 text-gray-950 ring-1 ring-gray-200">
                            <i class="bx bx-lock-open-alt text-2xl"></i>
                        </div>
                        <h2 class="mt-6 text-2xl font-extrabold tracking-tight text-gray-950">Masuk ke akun Anda</h2>
                        <p class="mt-2 text-sm leading-6 text-gray-500">Gunakan username dan kata sandi yang diberikan owner atau admin sistem.</p>
                    </div>

                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="mt-6 flex items-start gap-3 rounded-2xl border border-gray-200 bg-gray-50 p-4 text-sm text-gray-900">
                            <i class="bx bx-error-circle mt-0.5 text-xl"></i>
                            <p class="font-semibold leading-6"><?= esc(session()->getFlashdata('error')) ?></p>
                        </div>
                    <?php endif; ?>

                    <form action="/login" method="post" class="mt-7 space-y-5">
                        <?= csrf_field() ?>

                        <div>
                            <label for="username" class="mb-2 block text-sm font-bold text-gray-800">Nama Pengguna</label>
                            <div class="group relative">
                                <i class="bx bx-user absolute left-4 top-1/2 -translate-y-1/2 text-xl text-gray-400 transition-colors group-focus-within:text-gray-950"></i>
                                <input type="text" id="username" name="username" required autofocus
                                    class="h-12 w-full rounded-2xl border border-gray-200 bg-gray-50 pl-12 pr-4 text-sm font-semibold text-gray-950 outline-none transition-all placeholder:text-gray-400 focus:border-gray-950 focus:bg-white focus:ring-4 focus:ring-gray-950/10"
                                    placeholder="Contoh: owner">
                            </div>
                        </div>

                        <div>
                            <div class="mb-2 flex items-center justify-between gap-3">
                                <label for="password" class="block text-sm font-bold text-gray-800">Kata Sandi</label>
                                <a href="/reset-password" class="text-xs font-bold text-gray-500 transition hover:text-gray-950">
                                    Lupa sandi?
                                </a>
                            </div>
                            <div class="group relative">
                                <i class="bx bx-lock-alt absolute left-4 top-1/2 -translate-y-1/2 text-xl text-gray-400 transition-colors group-focus-within:text-gray-950"></i>
                                <input type="password" id="password" name="password" required
                                    class="h-12 w-full rounded-2xl border border-gray-200 bg-gray-50 pl-12 pr-12 text-sm font-semibold text-gray-950 outline-none transition-all placeholder:text-gray-400 focus:border-gray-950 focus:bg-white focus:ring-4 focus:ring-gray-950/10"
                                    placeholder="Masukkan kata sandi">
                                <button type="button" onclick="togglePassword()" class="absolute right-3 top-1/2 -translate-y-1/2 rounded-xl p-1.5 text-gray-400 transition hover:bg-gray-100 hover:text-gray-950" aria-label="Tampilkan atau sembunyikan kata sandi">
                                    <i id="toggleIcon" class="bx bx-hide text-xl"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="group inline-flex h-12 w-full items-center justify-center gap-2 rounded-2xl bg-gray-950 px-4 text-sm font-extrabold text-white shadow-lg shadow-gray-200 transition hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-950 focus:ring-offset-2 active:scale-[0.99]">
                            Masuk
                            <i class="bx bx-right-arrow-alt text-xl transition-transform group-hover:translate-x-1"></i>
                        </button>
                    </form>

                    <div class="mt-6 text-center">
                        <a href="/panduan-pengguna" class="text-xs font-bold uppercase tracking-[0.16em] text-gray-500 transition hover:text-gray-950">
                            Panduan Pengguna
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <script>
        function togglePassword() {
            const pwd = document.getElementById('password');
            const icon = document.getElementById('toggleIcon');
            const isHidden = pwd.type === 'password';

            pwd.type = isHidden ? 'text' : 'password';
            icon.classList.toggle('bx-hide', !isHidden);
            icon.classList.toggle('bx-show', isHidden);
        }
    </script>
</body>
</html>
