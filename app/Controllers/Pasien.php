<?php

namespace App\Controllers;

use App\Models\PatientModel;
use App\Models\VisitModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Pasien extends BaseController
{
    public function index(): string
    {
        helper('dummy_data');

        $patientModel = new PatientModel();
        $keyword = (string) $this->request->getGet('q');

        if ($keyword !== '') {
            $patientModel->groupStart()
                ->like('nama', $keyword)
                ->orLike('no_rm', $keyword)
                ->orLike('no_telp', $keyword)
                ->groupEnd();
        }

        $summaryModel = new PatientModel();
        $summary = [
            'total' => $summaryModel->countAllResults(),
            'active' => (new PatientModel())->whereIn('status', ['active', 'returning', 'new', 'baru'])->countAllResults(),
            'new' => (new PatientModel())->whereIn('status', ['new', 'baru'])->countAllResults(),
            'inactive' => (new PatientModel())->where('status', 'inactive')->countAllResults(),
        ];

        $patients = $patientModel
            ->select('id, no_rm, nama, tgl_lahir, jenis_kelamin, no_telp, status')
            ->orderBy('id', 'DESC')
            ->paginate(10, 'patients');

        return view('pasien/index', [
            'title' => 'Data Pasien',
            'patients' => $patients,
            'pager' => $patientModel->pager,
            'summary' => $summary,
            'keyword' => $keyword,
        ]);
    }

    public function detail(int $id): string
    {
        helper('dummy_data');

        $patientModel = new PatientModel();
        $visitModel = new VisitModel();

        $patient = $patientModel->find($id);

        if (!$patient) {
            throw PageNotFoundException::forPageNotFound('Pasien tidak ditemukan.');
        }

        // Fetch visits with doctor details
        $visits = $visitModel->select('visits.*, doctors.nama as doctor_name')
            ->join('doctors', 'doctors.id = visits.doctor_id')
            ->where('patient_id', $id)
            ->orderBy('tgl_kunjungan', 'DESC')
            ->findAll();

        // Format to match view expectation
        $formattedVisits = array_map(function ($visit) {
            $visit['doctor'] = ['nama' => $visit['doctor_name']];
            return $visit;
        }, $visits);

        return view('pasien/detail', [
            'title' => 'Detail Pasien',
            'patient' => $patient,
            'visits' => $formattedVisits,
        ]);
    }
}
