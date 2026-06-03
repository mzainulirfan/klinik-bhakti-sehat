<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateExaminationsTable extends Migration
{
    public function up(): void
    {
        $this->db->query(
            "CREATE TABLE IF NOT EXISTS examinations (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                visit_id INTEGER NOT NULL,
                keluhan TEXT,
                tekanan_darah TEXT,
                suhu REAL,
                berat_badan REAL,
                tinggi_badan REAL,
                diagnosis TEXT,
                tindakan TEXT,
                catatan_dokter TEXT,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (visit_id) REFERENCES visits(id)
            )"
        );
    }

    public function down(): void
    {
        $this->forge->dropTable('examinations', true);
    }
}
