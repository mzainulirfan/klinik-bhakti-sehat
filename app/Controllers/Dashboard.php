<?php

namespace App\Controllers;

use App\Models\VisitModel;
use App\Models\PaymentModel;

class Dashboard extends BaseController
{
    public function index(): string
    {
        helper('dummy_data');

        $paymentModel = new PaymentModel();

        $today = date('Y-m-d');
        $doctorId = session('user_role') === 'dokter' ? session('doctor_id') : null;

        // Fetch today's visits with patient and doctor details
        $visitModel = new VisitModel();
        $query = $visitModel->select('visits.id, visits.no_antrean, visits.status, visits.layanan, visits.created_at, patients.nama as patient_name, patients.no_rm, doctors.nama as doctor_name')
            ->join('patients', 'patients.id = visits.patient_id')
            ->join('doctors', 'doctors.id = visits.doctor_id')
            ->where('tgl_kunjungan', $today);

        if ($doctorId) {
            $query->where('visits.doctor_id', $doctorId);
        }

        $todayVisits = $query->orderBy('visits.id', 'DESC')->limit(6)->findAll();

        // Remap to match view expectations
        $formattedVisits = array_map(function ($visit) {
            return [
                'id' => $visit['id'],
                'no_antrean' => $visit['no_antrean'],
                'status' => $visit['status'],
                'layanan' => $visit['layanan'],
                'created_at' => $visit['created_at'],
                'patient' => [
                    'nama' => $visit['patient_name'],
                    'no_rm' => $visit['no_rm']
                ],
                'doctor' => [
                    'nama' => $visit['doctor_name']
                ]
            ];
        }, $todayVisits);

        $todayPatientsQuery = (new VisitModel())->where('tgl_kunjungan', $today);
        $activeQueueQuery = (new VisitModel())->where('tgl_kunjungan', $today)->whereNotIn('status', ['completed', 'cancelled']);
        $completedExamQuery = (new VisitModel())->where('tgl_kunjungan', $today)->where('status', 'completed');

        if ($doctorId) {
            $todayPatientsQuery->where('doctor_id', $doctorId);
            $activeQueueQuery->where('doctor_id', $doctorId);
            $completedExamQuery->where('doctor_id', $doctorId);
        }

        $todayRevenue = $paymentModel->selectSum('total_amount')
            ->join('visits', 'visits.id = payments.visit_id')
            ->where('payments.status', 'paid')
            ->where('payments.created_at >=', $today . ' 00:00:00')
            ->where('payments.created_at <=', $today . ' 23:59:59');

        if ($doctorId) {
            $todayRevenue->where('visits.doctor_id', $doctorId);
        }

        $todayRevenue = $todayRevenue
            ->first();

        return view('dashboard/index', [
            'title' => 'Dashboard',
            'visits' => $formattedVisits,
            'stats' => [
                'today_patients' => $todayPatientsQuery->countAllResults(),
                'active_queue' => $activeQueueQuery->countAllResults(),
                'completed_exam' => $completedExamQuery->countAllResults(),
                'today_revenue' => (int) ($todayRevenue['total_amount'] ?? 0),
            ],
        ]);
    }
}
