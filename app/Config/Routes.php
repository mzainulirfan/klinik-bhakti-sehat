<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Landing::index');
$routes->get('panduan-pengguna', 'Landing::guide');
$routes->get('dashboard', 'Dashboard::index');

// Authentication
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->get('reset-password', 'Auth::forgotPassword');
$routes->post('reset-password', 'Auth::submitResetRequest');
$routes->get('logout', 'Auth::logout');
$routes->get('notifications', 'Notifications::index');

// Role Switcher (Keep for demo, but protected by Auth)
$routes->post('switch-role', 'Home::switchRole');

// Pelayanan Pasien
$routes->group('', ['filter' => 'role:pendaftaran,pasien'], function($routes) {
    $routes->get('pendaftaran', 'Pendaftaran::index');
    $routes->get('pendaftaran/create', 'Pendaftaran::create');
    $routes->post('pendaftaran/store', 'Pendaftaran::store');
    $routes->get('pendaftaran/search', 'Pendaftaran::search');
    $routes->get('pendaftaran/cetak/(:num)', 'Pendaftaran::cetak/$1');
    
    $routes->get('pasien', 'Pasien::index');
    $routes->get('pasien/detail/(:num)', 'Pasien::detail/$1');

    $routes->get('dokter', 'Dokter::index');
    $routes->post('dokter/store', 'Dokter::store');
    $routes->post('dokter/update/(:num)', 'Dokter::update/$1');
    $routes->post('dokter/toggle/(:num)', 'Dokter::toggleStatus/$1');
});

// Antrean shared
$routes->group('', ['filter' => 'role:antrean'], function($routes) {
    $routes->get('antrean', 'Antrean::index');
    $routes->post('antrean/panggil/(:num)', 'Antrean::panggil/$1');
});

// Dokter ONLY Workflow (Pemeriksaan)
$routes->group('', ['filter' => 'role:pemeriksaan'], function($routes) {
    $routes->post('antrean/mulai/(:num)', 'Antrean::mulaiPeriksa/$1');
    $routes->get('pemeriksaan', 'Pemeriksaan::index');
    $routes->get('pemeriksaan/detail/(:num)', 'Pemeriksaan::detail/$1');
    $routes->post('pemeriksaan/simpan/(:num)', 'Pemeriksaan::simpan/$1');
});

// Apotek Workflow
$routes->group('', ['filter' => 'role:apotek'], function($routes) {
    $routes->get('apotek', 'Apotek::index');
    $routes->get('apotek/detail/(:num)', 'Apotek::detail/$1');
    $routes->post('apotek/siapkan/(:num)', 'Apotek::siapkan/$1');
    $routes->post('apotek/selesai/(:num)', 'Apotek::selesai/$1');
    $routes->get('apotek/cetak/(:num)', 'Apotek::cetak/$1');

    $routes->get('obat', 'Obat::index');
    $routes->post('obat/store', 'Obat::store');
    $routes->post('obat/update/(:num)', 'Obat::update/$1');
    $routes->post('obat/delete/(:num)', 'Obat::delete/$1');
});

// Kasir Workflow
$routes->group('', ['filter' => 'role:pembayaran'], function($routes) {
    $routes->get('pembayaran', 'Pembayaran::index');
    $routes->get('pembayaran/detail/(:num)', 'Pembayaran::detail/$1');
    $routes->post('pembayaran/konfirmasi/(:num)', 'Pembayaran::konfirmasi/$1');
    $routes->get('pembayaran/cetak/(:num)', 'Pembayaran::cetak/$1');
    $routes->get('apotek/cetak/(:num)', 'Apotek::cetak/$1'); // Allow kasir to print prescription too
});

// Owner Workflow (Laporan & User Management)
$routes->group('', ['filter' => 'role:laporan,user,pengaturan'], function($routes) {
    $routes->get('laporan', 'Laporan::index');
    $routes->get('user', 'User::index');
    $routes->post('user/store', 'User::store');
    $routes->post('user/update/(:num)', 'User::update/$1');
    $routes->post('user/toggle/(:num)', 'User::toggleStatus/$1');
    $routes->post('user/delete/(:num)', 'User::delete/$1');

    $routes->get('pengaturan', 'Pengaturan::index');
    $routes->post('pengaturan/reset-password-request/(:num)', 'Pengaturan::completeResetRequest/$1');
    $routes->post('pengaturan/reset-password-request/reject/(:num)', 'Pengaturan::rejectResetRequest/$1');
    $routes->post('pengaturan/identitas/update', 'Pengaturan::updateIdentity');
    $routes->post('pengaturan/spesialisasi/store', 'Pengaturan::storeSpecialty');
    $routes->post('pengaturan/spesialisasi/update/(:num)', 'Pengaturan::updateSpecialty/$1');
    $routes->post('pengaturan/spesialisasi/toggle/(:num)', 'Pengaturan::toggleSpecialty/$1');
    $routes->post('pengaturan/jadwal/store', 'Pengaturan::storeSchedule');
    $routes->post('pengaturan/jadwal/update/(:num)', 'Pengaturan::updateSchedule/$1');
    $routes->post('pengaturan/jadwal/toggle/(:num)', 'Pengaturan::toggleSchedule/$1');
    $routes->post('pengaturan/role/update-permissions', 'Pengaturan::updatePermissions');
});

// Profil Akun (All roles)
$routes->get('profil', 'Profil::index');
$routes->post('profil/update', 'Profil::update');
$routes->post('profil/password', 'Profil::changePassword');
$routes->post('profil/reset-password/cancel', 'Profil::cancelResetRequest');
