<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePatientsTable extends Migration
{
    public function up(): void
    {
        $this->db->query(
            "CREATE TABLE IF NOT EXISTS patients (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                no_rm TEXT UNIQUE NOT NULL,
                nama TEXT NOT NULL,
                tgl_lahir DATE NOT NULL,
                jenis_kelamin TEXT NOT NULL,
                no_telp TEXT,
                alamat TEXT,
                gol_darah TEXT,
                alergi TEXT,
                status TEXT DEFAULT 'baru',
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )"
        );
    }

    public function down(): void
    {
        $this->forge->dropTable('patients', true);
    }
}
