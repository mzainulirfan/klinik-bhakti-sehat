<header class="flex-none border-b border-gray-200 bg-white/95 backdrop-blur">
    <div class="flex h-16 items-center justify-between gap-4 px-4 md:px-6">
        <div class="flex min-w-0 items-center gap-3">
            <button type="button" class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-md border border-gray-300 bg-white text-gray-900 shadow-sm hover:bg-gray-50 md:hidden" data-sidebar-toggle>
                <span class="sr-only">Buka menu</span>
                <i class="bx bx-menu text-2xl"></i>
            </button>

            <div class="min-w-0">
                <div class="flex items-center gap-2 text-xs text-gray-500">
                    <a href="/dashboard" class="hidden hover:text-gray-900 sm:inline">KlinikKu</a>
                    <i class="bx bx-chevron-right hidden text-base sm:inline"></i>
                    <span class="truncate">Dashboard operasional</span>
                </div>
                <h1 class="mt-0.5 truncate text-base font-semibold tracking-tight text-gray-950"><?= esc($title ?? 'KlinikKu') ?></h1>
            </div>
        </div>

        <div class="flex shrink-0 items-center gap-2">
            <?php if (session('user_role') === 'admin' || session('user_role') === 'owner'): ?>
                <a href="/pendaftaran" class="hidden h-9 items-center gap-2 rounded-md border border-gray-300 bg-white px-3 text-sm font-medium text-gray-900 shadow-sm hover:bg-gray-50 lg:inline-flex">
                    <i class="bx bx-plus text-lg"></i>
                    Kunjungan
                </a>
            <?php endif; ?>

            <div class="relative hidden sm:block" data-notification-menu>
                <button type="button" class="relative inline-flex h-9 w-9 items-center justify-center rounded-md border border-gray-300 bg-white text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-950" data-notification-toggle aria-expanded="false">
                    <span class="sr-only">Notifikasi</span>
                    <i class="bx bx-bell text-xl"></i>
                    <span class="absolute -right-1 -top-1 hidden min-w-5 rounded-full bg-red-600 px-1.5 py-0.5 text-[10px] font-bold leading-none text-white ring-2 ring-white" data-notification-badge>0</span>
                </button>

                <div class="absolute right-0 z-50 mt-2 hidden w-80 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-lg" data-notification-dropdown>
                    <div class="flex items-center justify-between border-b border-gray-100 px-4 py-3">
                        <div>
                            <p class="text-sm font-semibold text-gray-950">Notifikasi</p>
                            <p class="text-xs text-gray-500" data-notification-summary>Tidak ada notifikasi baru.</p>
                        </div>
                        <a href="/pengaturan?tab=reset-password" class="hidden text-xs font-semibold text-gray-500 hover:text-gray-950" data-notification-action>Lihat</a>
                    </div>
                    <div class="max-h-80 overflow-y-auto" data-notification-list>
                        <div class="px-4 py-8 text-center text-sm text-gray-500">
                            <i class="bx bx-bell-off mb-2 block text-2xl text-gray-300"></i>
                            Belum ada notifikasi.
                        </div>
                    </div>
                </div>
            </div>

            <div class="relative" data-account-menu>
                <button type="button" class="flex h-9 items-center gap-2 rounded-md border border-gray-300 bg-white pl-1.5 pr-2.5 text-sm font-medium text-gray-900 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-950" data-account-toggle aria-expanded="false">
                    <span class="flex h-6 w-6 items-center justify-center rounded-md bg-gray-950 text-xs font-semibold text-white">
                        <?= strtoupper(substr(session('nama') ?? 'U', 0, 1)) ?>
                    </span>
                    <span class="hidden sm:inline"><?= esc(session('nama') ?? 'Pengguna') ?></span>
                    <i class="bx bx-chevron-down text-lg text-gray-500"></i>
                </button>

                <div class="absolute right-0 z-50 mt-2 hidden w-64 rounded-lg border border-gray-200 bg-white py-2 shadow-lg" data-account-dropdown>
                    <div class="border-b border-gray-100 px-4 py-3">
                        <p class="text-sm font-semibold text-gray-950"><?= esc(session('nama') ?? 'Pengguna') ?></p>
                        <p class="mt-0.5 text-xs text-gray-500"><?= esc(ucfirst(session('user_role') ?? '')) ?></p>
                    </div>
                    <a href="/profil" class="flex items-center gap-3 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                        <i class="bx bx-user-circle text-lg text-gray-500"></i>
                        Profil Akun
                    </a>
                    <a href="/logout" class="flex w-full items-center gap-3 px-4 py-2 text-left text-sm text-red-600 hover:bg-red-50">
                        <i class="bx bx-log-out text-lg text-red-500"></i>
                        Keluar
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>
