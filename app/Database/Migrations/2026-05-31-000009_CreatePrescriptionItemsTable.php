<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePrescriptionItemsTable extends Migration
{
    public function up(): void
    {
        $this->db->query(
            "CREATE TABLE IF NOT EXISTS prescription_items (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                prescription_id INTEGER NOT NULL,
                medicine_id INTEGER,
                nama_obat TEXT NOT NULL,
                dosis TEXT,
                aturan_pakai TEXT,
                jumlah INTEGER,
                harga_satuan INTEGER,
                FOREIGN KEY (prescription_id) REFERENCES prescriptions(id),
                FOREIGN KEY (medicine_id) REFERENCES medicines(id)
            )"
        );
    }

    public function down(): void
    {
        $this->forge->dropTable('prescription_items', true);
    }
}
