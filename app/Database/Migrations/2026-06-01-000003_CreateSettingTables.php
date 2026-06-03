<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSettingTables extends Migration
{
    public function up(): void
    {
        $this->db->query(
            "CREATE TABLE IF NOT EXISTS doctor_specialties (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                nama TEXT NOT NULL UNIQUE,
                status TEXT DEFAULT 'aktif',
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )"
        );

        $this->db->query(
            "CREATE TABLE IF NOT EXISTS practice_schedules (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                label TEXT NOT NULL UNIQUE,
                hari TEXT NOT NULL,
                jam_mulai TEXT NOT NULL,
                jam_selesai TEXT NOT NULL,
                status TEXT DEFAULT 'aktif',
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )"
        );

        foreach (['Umum', 'Gigi', 'Anak', 'Kandungan'] as $specialty) {
            $this->db->query(
                'INSERT OR IGNORE INTO doctor_specialties (nama, status) VALUES (?, ?)',
                [$specialty, 'aktif']
            );
        }

        $schedules = [
            ['Senin-Jumat 08:00-14:00', 'Senin-Jumat', '08:00', '14:00'],
            ['Selasa-Sabtu 09:00-15:00', 'Selasa-Sabtu', '09:00', '15:00'],
            ['Senin, Rabu, Jumat 15:00-20:00', 'Senin, Rabu, Jumat', '15:00', '20:00'],
        ];

        foreach ($schedules as $schedule) {
            $this->db->query(
                'INSERT OR IGNORE INTO practice_schedules (label, hari, jam_mulai, jam_selesai, status) VALUES (?, ?, ?, ?, ?)',
                [$schedule[0], $schedule[1], $schedule[2], $schedule[3], 'aktif']
            );
        }
    }

    public function down(): void
    {
        $this->forge->dropTable('practice_schedules', true);
        $this->forge->dropTable('doctor_specialties', true);
    }
}
