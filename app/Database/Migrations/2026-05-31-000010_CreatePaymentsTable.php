<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePaymentsTable extends Migration
{
    public function up(): void
    {
        $this->db->query(
            "CREATE TABLE IF NOT EXISTS payments (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                visit_id INTEGER NOT NULL,
                biaya_konsultasi INTEGER DEFAULT 0,
                biaya_tindakan INTEGER DEFAULT 0,
                biaya_obat INTEGER DEFAULT 0,
                diskon INTEGER DEFAULT 0,
                total_amount INTEGER NOT NULL,
                metode_pembayaran TEXT,
                status TEXT DEFAULT 'unpaid',
                paid_at DATETIME,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (visit_id) REFERENCES visits(id)
            )"
        );
    }

    public function down(): void
    {
        $this->forge->dropTable('payments', true);
    }
}
