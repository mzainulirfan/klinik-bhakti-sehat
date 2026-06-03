<?php

namespace App\Controllers;

use App\Models\PatientModel;
use App\Models\DoctorModel;
use App\Models\VisitModel;
use App\Models\QueueModel;

class Pendaftaran extends BaseController
{
    public function index(): string
    {
        helper('dummy_data');

        $patientModel = new PatientModel();
        $doctorModel = new DoctorModel();
        $visitModel = new VisitModel();

        $nextQueue = 'A' . str_pad((string) (count($visitModel->where('tgl_kunjungan', date('Y-m-d'))->findAll()) + 1), 3, '0', STR_PAD_LEFT);

        return view('pendaftaran/index', [
            'title' => 'Pendaftaran',
            'patients' => $patientModel->orderBy('id', 'DESC')->limit(10)->findAll(),
            'doctors' => $doctorModel->where('status', 'aktif')->findAll(),
            'nextQueue' => $nextQueue,
        ]);
    }

    public function create(): string
    {
        helper('dummy_data');

        $doctorModel = new DoctorModel();

        return view('pendaftaran/create', [
            'title' => 'Pendaftaran Pasien Baru',
            'doctors' => $doctorModel->where('status', 'aktif')->findAll(),
            'validation' => session('validation')
        ]);
    }

    public function search(): string
    {
        helper('dummy_data');

        $keyword = (string) $this->request->getGet('q');
        $patientModel = new PatientModel();
        $doctorModel = new DoctorModel();
        $visitModel = new VisitModel();

        if ($keyword !== '') {
            $patientModel->groupStart()
                ->like('nama', $keyword)
                ->orLike('no_rm', $keyword)
                ->orLike('no_telp', $keyword)
                ->groupEnd();
        }

        $nextQueue = 'A' . str_pad((string) (count($visitModel->where('tgl_kunjungan', date('Y-m-d'))->findAll()) + 1), 3, '0', STR_PAD_LEFT);

        return view('pendaftaran/index', [
            'title' => 'Pendaftaran',
            'patients' => $patientModel->findAll(),
            'doctors' => $doctorModel->where('status', 'aktif')->findAll(),
            'keyword' => $keyword,
            'nextQueue' => $nextQueue,
        ]);
    }

    public function store()
    {
        $visitModel = new VisitModel();
        $queueModel = new QueueModel();
        $patientModel = new PatientModel();

        $patientId = $this->request->getPost('patient_id');
        $isNewPatient = !$patientId && $this->request->getPost('nama');

        // Validation Rules
        $rules = [
            'doctor_id' => 'required',
            'layanan' => 'required',
        ];

        if ($isNewPatient) {
            $rules = array_merge($rules, [
                'nama' => 'required|min_length[3]',
                'tgl_lahir' => 'required|valid_date',
                'jenis_kelamin' => 'required|in_list[L,P]',
                'alamat' => 'required',
                'no_telp' => 'permit_empty|numeric|min_length[10]|max_length[15]',
            ]);
        }

        if (!$this->validate($rules)) {
            if ($isNewPatient) {
                return redirect()->to('/pendaftaran/create')->withInput()->with('validation', $this->validator);
            }
            return redirect()->to('/pendaftaran')->withInput()->with('error', 'Mohon lengkapi data kunjungan.');
        }

        // Create new patient if needed
        if ($isNewPatient) {
            $noRm = 'RM-' . date('Y') . '-' . str_pad((string) rand(1, 9999), 4, '0', STR_PAD_LEFT);
            $patientData = [
                'no_rm' => $noRm,
                'nama' => $this->request->getPost('nama'),
                'tgl_lahir' => $this->request->getPost('tgl_lahir'),
                'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
                'no_telp' => $this->request->getPost('no_telp'),
                'alamat' => $this->request->getPost('alamat'),
                'gol_darah' => $this->request->getPost('gol_darah'),
                'alergi' => $this->request->getPost('alergi'),
                'status' => 'baru',
            ];
            $patientId = $patientModel->insert($patientData);
        }

        $noAntrean = 'A' . str_pad((string) (count($visitModel->where('tgl_kunjungan', date('Y-m-d'))->findAll()) + 1), 3, '0', STR_PAD_LEFT);

        $visitData = [
            'patient_id' => $patientId,
            'doctor_id' => $this->request->getPost('doctor_id'),
            'no_antrean' => $noAntrean,
            'layanan' => $this->request->getPost('layanan'),
            'keluhan_awal' => $this->request->getPost('keluhan_awal'),
            'status' => 'waiting_exam',
            'tgl_kunjungan' => date('Y-m-d'),
        ];

        $visitId = $visitModel->insert($visitData);

        // Add to queue table
        $queueModel->insert([
            'visit_id' => $visitId,
            'no_antrean' => $noAntrean,
            'status' => 'waiting_exam'
        ]);

        return redirect()->to('/pendaftaran')->with('success', 'Kunjungan berhasil dibuat. Nomor Antrean: ' . $noAntrean)->with('print_visit_id', $visitId);
    }

    public function cetak(int $id)
    {
        $visitModel = new VisitModel();
        $visit = $visitModel->select('visits.*, patients.nama as patient_name, patients.no_rm, doctors.nama as doctor_name')
            ->join('patients', 'patients.id = visits.patient_id')
            ->join('doctors', 'doctors.id = visits.doctor_id')
            ->find($id);

        if (!$visit) {
            return "Data kunjungan tidak ditemukan.";
        }

        return view('pendaftaran/cetak', [
            'visit' => $visit
        ]);
    }
}
