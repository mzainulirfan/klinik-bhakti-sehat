<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePasswordResetRequestsTable extends Migration
{
    public function up(): void
    {
        $this->db->query(
            "CREATE TABLE IF NOT EXISTS password_reset_requests (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER,
                username TEXT NOT NULL,
                nama TEXT,
                kontak TEXT,
                alasan TEXT,
                status TEXT DEFAULT 'pending',
                requested_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                completed_at DATETIME,
                completed_by INTEGER,
                catatan TEXT,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
                FOREIGN KEY (completed_by) REFERENCES users(id) ON DELETE SET NULL
            )"
        );

        $this->db->query("CREATE INDEX IF NOT EXISTS idx_password_reset_requests_status ON password_reset_requests(status)");
        $this->db->query("CREATE INDEX IF NOT EXISTS idx_password_reset_requests_user_id ON password_reset_requests(user_id)");
        $this->db->query("CREATE INDEX IF NOT EXISTS idx_password_reset_requests_requested_at ON password_reset_requests(requested_at)");
    }

    public function down(): void
    {
        $this->forge->dropTable('password_reset_requests', true);
    }
}
