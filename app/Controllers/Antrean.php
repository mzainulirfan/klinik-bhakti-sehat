<?php

namespace App\Controllers;

use App\Models\VisitModel;
use App\Models\DoctorModel;
use App\Models\QueueModel;

class Antrean extends BaseController
{
    public function index(): string
    {
        helper('dummy_data');

        $visitModel = new VisitModel();
        $doctorModel = new DoctorModel();

        $activeStatuses = ['waiting_exam', 'called', 'in_examination'];
        
        $query = $visitModel->select('visits.*, patients.nama as patient_name, patients.no_rm, doctors.nama as doctor_name')
            ->join('patients', 'patients.id = visits.patient_id')
            ->join('doctors', 'doctors.id = visits.doctor_id')
            ->whereIn('visits.status', $activeStatuses);

        // Filter by doctor if role is dokter
        if (session('user_role') === 'dokter' && session('doctor_id')) {
            $query->where('visits.doctor_id', session('doctor_id'));
        }

        $visits = $query->findAll();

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
        }, $visits);

        return view('antrean/index', [
            'title' => 'Antrean Pemeriksaan',
            'visits' => $formattedVisits,
            'doctors' => $doctorModel->findAll(),
        ]);
    }

    public function panggil(int $id)
    {
        $visitModel = new VisitModel();
        $queueModel = new QueueModel();

        $visitModel->update($id, ['status' => 'called']);
        $queueModel->where('visit_id', $id)->update(null, [
            'status' => 'called',
            'called_at' => date('Y-m-d H:i:s')
        ]);

        return redirect()->to('/antrean')->with('success', 'Pasien ditandai sebagai dipanggil.');
    }

    public function mulaiPeriksa(int $id)
    {
        $visitModel = new VisitModel();
        $queueModel = new QueueModel();

        $visitModel->update($id, ['status' => 'in_examination']);
        $queueModel->where('visit_id', $id)->update(null, [
            'status' => 'in_examination',
            'started_at' => date('Y-m-d H:i:s')
        ]);

        return redirect()->to('/pemeriksaan/detail/' . $id)->with('success', 'Pemeriksaan dimulai.');
    }
}
