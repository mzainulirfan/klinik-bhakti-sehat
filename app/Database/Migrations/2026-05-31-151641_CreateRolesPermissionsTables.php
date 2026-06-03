<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRolesPermissionsTables extends Migration
{
    public function up(): void
    {
        // 1. Roles table
        $this->db->query(
            "CREATE TABLE IF NOT EXISTS roles (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL UNIQUE,
                label TEXT NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )"
        );

        // 2. Permissions table
        $this->db->query(
            "CREATE TABLE IF NOT EXISTS permissions (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                key TEXT NOT NULL UNIQUE,
                label TEXT NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )"
        );

        // 3. Role-Permissions Pivot table
        $this->db->query(
            "CREATE TABLE IF NOT EXISTS role_permissions (
                role_id INTEGER NOT NULL,
                permission_id INTEGER NOT NULL,
                PRIMARY KEY (role_id, permission_id),
                FOREIGN KEY (role_id) REFERENCES roles (id) ON DELETE CASCADE,
                FOREIGN KEY (permission_id) REFERENCES permissions (id) ON DELETE CASCADE
            )"
        );

        // Seed initial data directly in migration for convenience
        $this->seedInitialData();
    }

    private function seedInitialData(): void
    {
        // Initial roles
        $roles = [
            ['name' => 'admin', 'label' => 'Administrator / Resepsionis'],
            ['name' => 'dokter', 'label' => 'Dokter'],
            ['name' => 'apotek', 'label' => 'Petugas Farmasi / Apotek'],
            ['name' => 'kasir', 'label' => 'Kasir / Petugas Pembayaran'],
            ['name' => 'owner', 'label' => 'Pemilik / Owner'],
        ];

        foreach ($roles as $role) {
            $this->db->query("INSERT OR IGNORE INTO roles (name, label) VALUES (?, ?)", [$role['name'], $role['label']]);
        }

        // Initial permissions
        $permissions = [
            ['key' => 'dashboard', 'label' => 'Akses Dashboard'],
            ['key' => 'pendaftaran', 'label' => 'Kelola Pendaftaran'],
            ['key' => 'pasien', 'label' => 'Kelola Data Pasien'],
            ['key' => 'antrean', 'label' => 'Kelola Antrean'],
            ['key' => 'pemeriksaan', 'label' => 'Kelola Pemeriksaan'],
            ['key' => 'apotek', 'label' => 'Kelola Apotek / Farmasi'],
            ['key' => 'obat', 'label' => 'Kelola Master Obat'],
            ['key' => 'pembayaran', 'label' => 'Kelola Pembayaran / Kasir'],
            ['key' => 'laporan', 'label' => 'Akses Laporan'],
            ['key' => 'user', 'label' => 'Kelola Pengguna'],
            ['key' => 'pengaturan', 'label' => 'Kelola Pengaturan Sistem'],
            ['key' => 'dokter_master', 'label' => 'Kelola Master Dokter'],
        ];

        foreach ($permissions as $perm) {
            $this->db->query("INSERT OR IGNORE INTO permissions (key, label) VALUES (?, ?)", [$perm['key'], $perm['label']]);
        }

        // Mapping Role to Permissions
        $mapping = [
            'admin' => ['dashboard', 'pendaftaran', 'pasien', 'antrean', 'dokter_master'],
            'dokter' => ['dashboard', 'antrean', 'pemeriksaan'],
            'apotek' => ['dashboard', 'apotek', 'obat'],
            'kasir' => ['dashboard', 'pembayaran'],
            'owner' => ['dashboard', 'pendaftaran', 'pasien', 'antrean', 'pemeriksaan', 'apotek', 'pembayaran', 'laporan', 'user', 'pengaturan', 'dokter_master', 'obat'],
        ];

        foreach ($mapping as $roleName => $perms) {
            $roleId = $this->db->query("SELECT id FROM roles WHERE name = ?", [$roleName])->getRow()->id;
            foreach ($perms as $permKey) {
                $permId = $this->db->query("SELECT id FROM permissions WHERE key = ?", [$permKey])->getRow()->id;
                $this->db->query("INSERT OR IGNORE INTO role_permissions (role_id, permission_id) VALUES (?, ?)", [$roleId, $permId]);
            }
        }
    }

    public function down(): void
    {
        $this->forge->dropTable('role_permissions', true);
        $this->forge->dropTable('permissions', true);
        $this->forge->dropTable('roles', true);
    }
}
