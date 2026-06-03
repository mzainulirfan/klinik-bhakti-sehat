<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMedicinesTable extends Migration
{
    public function up(): void
    {
        $this->db->query(
            "CREATE TABLE IF NOT EXISTS medicines (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                nama TEXT NOT NULL,
                satuan TEXT NOT NULL,
                harga INTEGER NOT NULL,
                stok INTEGER DEFAULT 0,
                stok_minimum INTEGER DEFAULT 10,
                keterangan TEXT,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )"
        );
    }

    public function down(): void
    {
        $this->forge->dropTable('medicines', true);
    }
}
