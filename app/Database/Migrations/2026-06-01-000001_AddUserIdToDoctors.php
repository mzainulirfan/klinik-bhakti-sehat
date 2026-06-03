<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddUserIdToDoctors extends Migration
{
    public function up(): void
    {
        $this->db->query("ALTER TABLE doctors ADD COLUMN user_id INTEGER REFERENCES users(id) ON DELETE SET NULL");
    }

    public function down(): void
    {
        // SQLite doesn't support DROP COLUMN easily in older versions, 
        // but for migration 'down' we usually recreate or just leave it if MVP.
        // However, for correctness:
        $this->db->query("ALTER TABLE doctors DROP COLUMN user_id");
    }
}
