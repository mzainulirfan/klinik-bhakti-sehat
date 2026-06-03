<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MainSeeder extends Seeder
{
    public function run()
    {
        helper('dummy_data');

        // Users
        $users = [
            [
                'username' => 'admin',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'nama'     => 'Admin Klinik',
                'role'     => 'admin',
                'status'   => 'aktif'
            ],
            [
                'username' => 'dokter',
                'password' => password_hash('dokter123', PASSWORD_DEFAULT),
                'nama'     => 'Dr. Ahmad',
                'role'     => 'dokter',
                'status'   => 'aktif'
            ],
            [
                'username' => 'apotek',
                'password' => password_hash('apotek123', PASSWORD_DEFAULT),
                'nama'     => 'Petugas Apotek',
                'role'     => 'apotek',
                'status'   => 'aktif'
            ],
            [
                'username' => 'kasir',
                'password' => password_hash('kasir123', PASSWORD_DEFAULT),
                'nama'     => 'Kasir Klinik',
                'role'     => 'kasir',
                'status'   => 'aktif'
            ],
            [
                'username' => 'owner',
                'password' => password_hash('owner123', PASSWORD_DEFAULT),
                'nama'     => 'Owner Klinik',
                'role'     => 'owner',
                'status'   => 'aktif'
            ],
            [
                'username' => 'stafumun',
                'password' => password_hash('staf123', PASSWORD_DEFAULT),
                'nama'     => 'Staf Apotek & Kasir',
                'role'     => 'apotek,kasir',
                'status'   => 'aktif'
            ],
        ];
        $this->db->table('users')->insertBatch($users);

        // Patients
        $patients = dummy_patients();
        foreach ($patients as &$patient) unset($patient['id']);
        $this->db->table('patients')->insertBatch($patients);

        // Doctors
        $doctors = dummy_doctors();
        $dbUsers = $this->db->table('users')->get()->getResultArray();
        
        $insertDoctors = [];
        foreach ($doctors as $doctor) {
            $userId = null;
            // Link to user account if matching name
            foreach ($dbUsers as $user) {
                if ($user['nama'] === $doctor['nama'] || ($user['username'] === 'dokter' && $doctor['nama'] === 'dr. Ahmad Fauzi')) {
                    $userId = $user['id'];
                    break;
                }
            }
            
            $insertDoctors[] = [
                'user_id'      => $userId,
                'nama'         => $doctor['nama'],
                'spesialisasi' => $doctor['spesialisasi'],
                'no_telp'      => $doctor['no_telp'],
                'jadwal'       => $doctor['jadwal'],
                'status'       => $doctor['status'],
            ];
        }
        $this->db->table('doctors')->insertBatch($insertDoctors);

        // Medicines
        $medicines = dummy_medicines();
        foreach ($medicines as &$medicine) unset($medicine['id']);
        $this->db->table('medicines')->insertBatch($medicines);

        // Visits
        $visits = dummy_visits();
        foreach ($visits as &$visit) unset($visit['id'], $visit['patient'], $visit['doctor']);
        $this->db->table('visits')->insertBatch($visits);

        // Queues (created from visits)
        $dbVisits = $this->db->table('visits')->get()->getResultArray();
        $queues = [];
        foreach ($dbVisits as $visit) {
            if (in_array($visit['status'], ['waiting_exam', 'called', 'in_examination'], true)) {
                $queues[] = [
                    'visit_id'   => $visit['id'],
                    'no_antrean' => $visit['no_antrean'],
                    'status'     => $visit['status'],
                ];
            }
        }
        if (!empty($queues)) {
            $this->db->table('queues')->insertBatch($queues);
        }

        // Examinations
        $examinations = dummy_examinations();
        foreach ($examinations as &$exam) unset($exam['id']);
        $this->db->table('examinations')->insertBatch($examinations);

        // Prescriptions
        $prescriptions = dummy_prescriptions();
        foreach ($prescriptions as &$presc) unset($presc['id']);
        $this->db->table('prescriptions')->insertBatch($prescriptions);

        // Prescription Items
        $prescriptionItems = dummy_prescription_items();
        foreach ($prescriptionItems as &$item) unset($item['id']);
        $this->db->table('prescription_items')->insertBatch($prescriptionItems);

        // Payments
        $payments = dummy_payments();
        foreach ($payments as &$payment) unset($payment['id']);
        $this->db->table('payments')->insertBatch($payments);
    }
}
