<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPerformanceIndexes extends Migration
{
    public function up(): void
    {
        $indexes = [
            'idx_patients_status' => 'CREATE INDEX IF NOT EXISTS idx_patients_status ON patients (status)',
            'idx_patients_no_rm' => 'CREATE INDEX IF NOT EXISTS idx_patients_no_rm ON patients (no_rm)',
            'idx_doctors_status' => 'CREATE INDEX IF NOT EXISTS idx_doctors_status ON doctors (status)',
            'idx_doctors_user_id' => 'CREATE INDEX IF NOT EXISTS idx_doctors_user_id ON doctors (user_id)',
            'idx_medicines_stock' => 'CREATE INDEX IF NOT EXISTS idx_medicines_stock ON medicines (stok, stok_minimum)',
            'idx_visits_patient_id' => 'CREATE INDEX IF NOT EXISTS idx_visits_patient_id ON visits (patient_id)',
            'idx_visits_doctor_id' => 'CREATE INDEX IF NOT EXISTS idx_visits_doctor_id ON visits (doctor_id)',
            'idx_visits_status' => 'CREATE INDEX IF NOT EXISTS idx_visits_status ON visits (status)',
            'idx_visits_tgl_kunjungan' => 'CREATE INDEX IF NOT EXISTS idx_visits_tgl_kunjungan ON visits (tgl_kunjungan)',
            'idx_visits_daily_doctor_status' => 'CREATE INDEX IF NOT EXISTS idx_visits_daily_doctor_status ON visits (tgl_kunjungan, doctor_id, status)',
            'idx_queues_visit_id' => 'CREATE INDEX IF NOT EXISTS idx_queues_visit_id ON queues (visit_id)',
            'idx_queues_status' => 'CREATE INDEX IF NOT EXISTS idx_queues_status ON queues (status)',
            'idx_prescriptions_visit_id' => 'CREATE INDEX IF NOT EXISTS idx_prescriptions_visit_id ON prescriptions (visit_id)',
            'idx_prescriptions_status' => 'CREATE INDEX IF NOT EXISTS idx_prescriptions_status ON prescriptions (status)',
            'idx_prescription_items_prescription_id' => 'CREATE INDEX IF NOT EXISTS idx_prescription_items_prescription_id ON prescription_items (prescription_id)',
            'idx_payments_visit_id' => 'CREATE INDEX IF NOT EXISTS idx_payments_visit_id ON payments (visit_id)',
            'idx_payments_status' => 'CREATE INDEX IF NOT EXISTS idx_payments_status ON payments (status)',
            'idx_payments_created_at' => 'CREATE INDEX IF NOT EXISTS idx_payments_created_at ON payments (created_at)',
            'idx_payments_period_status_method' => 'CREATE INDEX IF NOT EXISTS idx_payments_period_status_method ON payments (created_at, status, metode_pembayaran)',
        ];

        foreach ($indexes as $query) {
            $this->db->query($query);
        }
    }

    public function down(): void
    {
        $indexes = [
            'idx_patients_status',
            'idx_patients_no_rm',
            'idx_doctors_status',
            'idx_doctors_user_id',
            'idx_medicines_stock',
            'idx_visits_patient_id',
            'idx_visits_doctor_id',
            'idx_visits_status',
            'idx_visits_tgl_kunjungan',
            'idx_visits_daily_doctor_status',
            'idx_queues_visit_id',
            'idx_queues_status',
            'idx_prescriptions_visit_id',
            'idx_prescriptions_status',
            'idx_prescription_items_prescription_id',
            'idx_payments_visit_id',
            'idx_payments_status',
            'idx_payments_created_at',
            'idx_payments_period_status_method',
        ];

        foreach ($indexes as $index) {
            $this->db->query("DROP INDEX IF EXISTS {$index}");
        }
    }
}
