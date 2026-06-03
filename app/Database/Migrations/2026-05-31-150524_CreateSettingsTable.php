<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSettingsTable extends Migration
{
    public function up(): void
    {
        $this->db->query(
            "CREATE TABLE IF NOT EXISTS settings (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                key TEXT NOT NULL UNIQUE,
                value TEXT,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )"
        );

        $defaultSettings = [
            ['nama_klinik', 'KlinikKu'],
            ['alamat_klinik', 'Jl. Raya No. 123, Kota'],
            ['telepon_klinik', '021-1234567'],
            ['email_klinik', 'info@klinikku.com'],
            ['pesan_struk', 'Semoga Cepat Sembuh'],
        ];

        foreach ($defaultSettings as $setting) {
            $this->db->query(
                'INSERT OR IGNORE INTO settings (key, value) VALUES (?, ?)',
                [$setting[0], $setting[1]]
            );
        }
    }

    public function down(): void
    {
        $this->forge->dropTable('settings', true);
    }
}
