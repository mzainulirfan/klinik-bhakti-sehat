<?php
$segment = service('uri')->getSegment(1) ?: 'dashboard';
$path = trim(uri_string(), '/') ?: 'dashboard';
$currentRoleRaw = session('user_role') ?: 'admin';
$userRoles = array_map('trim', explode(',', strtolower($currentRoleRaw)));
$userPermissions = session('user_permissions') ?: [];

$menuGroups = [
    'Ringkasan' => [
        ['label' => 'Dashboard', 'url' => '/dashboard', 'key' => 'dashboard', 'permission' => 'dashboard', 'icon' => 'bx-grid-alt'],
    ],
    'Pasien' => [
        ['label' => 'Pendaftaran', 'url' => '/pendaftaran', 'key' => 'pendaftaran', 'permission' => 'pendaftaran', 'icon' => 'bx-user-plus'],
        ['label' => 'Data Pasien', 'url' => '/pasien', 'key' => 'pasien', 'permission' => 'pasien', 'icon' => 'bx-id-card'],
    ],
    'Pelayanan' => [
        ['label' => 'Antrean', 'url' => '/antrean', 'key' => 'antrean', 'permission' => 'antrean', 'icon' => 'bx-list-ol'],
        ['label' => 'Pemeriksaan', 'url' => '/pemeriksaan', 'key' => 'pemeriksaan', 'permission' => 'pemeriksaan', 'icon' => 'bx-clipboard'],
    ],
    'Farmasi' => [
        ['label' => 'Apotek', 'url' => '/apotek', 'key' => 'apotek', 'permission' => 'apotek', 'icon' => 'bx-capsule'],
        ['label' => 'Data Obat', 'url' => '/obat', 'key' => 'obat', 'permission' => 'obat', 'icon' => 'bx-package'],
    ],
    'Transaksi' => [
        ['label' => 'Pembayaran', 'url' => '/pembayaran', 'key' => 'pembayaran', 'permission' => 'pembayaran', 'icon' => 'bx-wallet'],
        ['label' => 'Laporan', 'url' => '/laporan', 'key' => 'laporan', 'permission' => 'laporan', 'icon' => 'bx-bar-chart-alt-2'],
    ],
    'Sistem' => [
        ['label' => 'Data Dokter', 'url' => '/dokter', 'key' => 'dokter', 'permission' => 'dokter_master', 'icon' => 'bx-user-pin'],
        ['label' => 'Data Pengguna', 'url' => '/user', 'key' => 'user', 'permission' => 'user', 'icon' => 'bx-shield-quarter'],
        ['label' => 'Pengaturan', 'url' => '/pengaturan', 'key' => 'pengaturan', 'permission' => 'pengaturan', 'icon' => 'bx-cog'],
    ],
];

// Filter menus based on dynamic permissions
$filteredMenuGroups = [];
foreach ($menuGroups as $groupLabel => $menus) {
    $allowedMenus = array_filter($menus, function($menu) use ($userRoles, $userPermissions) {
        if (in_array('owner', $userRoles, true)) {
            return true;
        }
        
        return in_array($menu['permission'], $userPermissions, true);
    });

    if (!empty($allowedMenus)) {
        $filteredMenuGroups[$groupLabel] = $allowedMenus;
    }
}
?>
<aside class="fixed inset-y-0 left-0 z-40 hidden w-72 border-r border-gray-200 bg-white md:relative md:flex md:h-screen md:shrink-0 md:flex-col" data-sidebar>
    <div class="px-4 py-5">
        <a href="/dashboard" class="group flex items-center gap-3 rounded-xl px-2 py-1.5 transition hover:bg-gray-50">
            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-gray-950 text-white shadow-sm transition group-hover:bg-gray-800">
                <i class="bx bx-plus-medical text-2xl"></i>
            </span>
            <span class="min-w-0">
                <span class="block truncate text-base font-semibold leading-tight tracking-tight text-gray-950">KlinikKu</span>
                <span class="block truncate text-xs text-gray-500">Manajemen Klinik</span>
            </span>
        </a>
    </div>

    <nav class="flex-1 space-y-6 overflow-y-auto px-3 pb-4">
        <?php foreach ($filteredMenuGroups as $groupLabel => $menus): ?>
            <div>
                <p class="mb-2 px-3 text-[11px] font-semibold uppercase tracking-[0.16em] text-gray-400"><?= esc($groupLabel) ?></p>
                <div class="space-y-1.5">
                    <?php foreach ($menus as $menu): ?>
                        <?php
                            $menuPath = trim($menu['url'], '/');
                            $active = $path === $menuPath
                                || ($menu['key'] !== 'user' && $segment === $menu['key'] && ! str_contains($menu['key'], '/'))
                                || ($segment === '' && $menu['key'] === 'dashboard');
                        ?>
                        <a href="<?= esc($menu['url']) ?>" class="<?= $active ? 'bg-gray-950 text-white shadow-sm' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-950' ?> group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition focus:outline-none focus:ring-2 focus:ring-gray-950 focus:ring-offset-2">
                            <span class="<?= $active ? 'border-white/10 bg-white/10 text-white' : 'border-gray-200 bg-white text-gray-500 group-hover:text-gray-950' ?> flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border transition">
                                <i class="bx <?= esc($menu['icon']) ?> text-lg"></i>
                            </span>
                            <span class="min-w-0 flex-1">
                                <span class="block truncate"><?= esc($menu['label']) ?></span>
                            </span>
                            <?php if ($active): ?>
                                <span class="h-2 w-2 rounded-full bg-white"></span>
                            <?php endif; ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </nav>


</aside>
