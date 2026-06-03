<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateQueuesTable extends Migration
{
    public function up(): void
    {
        $this->db->query(
            "CREATE TABLE IF NOT EXISTS queues (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                visit_id INTEGER NOT NULL,
                no_antrean TEXT NOT NULL,
                status TEXT DEFAULT 'waiting_exam',
                called_at DATETIME,
                started_at DATETIME,
                done_at DATETIME,
                FOREIGN KEY (visit_id) REFERENCES visits(id)
            )"
        );
    }

    public function down(): void
    {
        $this->forge->dropTable('queues', true);
    }
}
