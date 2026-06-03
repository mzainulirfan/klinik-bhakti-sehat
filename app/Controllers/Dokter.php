<?php

namespace App\Controllers;

use App\Models\DoctorModel;
use App\Models\DoctorSpecialtyModel;
use App\Models\PracticeScheduleModel;

class Dokter extends BaseController
{
    public function index(): string
    {
        helper('dummy_data');

        $doctorModel = new DoctorModel();
        
        $specialtySummary = (new DoctorModel())
            ->select('COUNT(DISTINCT spesialisasi) as total', false)
            ->first();

        $summary = [
            'total' => (new DoctorModel())->countAllResults(),
            'active' => (new DoctorModel())->whereIn('status', ['active', 'aktif'])->countAllResults(),
            'specialties' => (int) ($specialtySummary['total'] ?? 0),
        ];

        return view('dokter/index', [
            'title' => 'Manajemen Dokter',
            'doctors' => $doctorModel->orderBy('id', 'DESC')->paginate(10, 'doctors'),
            'specialties' => (new DoctorSpecialtyModel())->where('status', 'aktif')->orderBy('nama', 'ASC')->findAll(),
            'schedules' => (new PracticeScheduleModel())->where('status', 'aktif')->orderBy('id', 'DESC')->findAll(),
            'pager' => $doctorModel->pager,
            'summary' => $summary,
            'validation' => \Config\Services::validation()
        ]);
    }

    public function store()
    {
        $doctorModel = new DoctorModel();
        $userModel = new \App\Models\UserModel();

        $rules = [
            'username' => 'required|min_length[4]|is_unique[users.username]',
            'password' => 'required|min_length[6]',
            'nama' => 'required|min_length[3]',
            'spesialisasi' => 'required',
            'no_telp' => 'permit_empty|numeric|min_length[10]|max_length[15]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('openModal', true);
        }

        // 1. Create User
        $userData = [
            'username' => $this->request->getPost('username'),
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'nama'     => $this->request->getPost('nama'),
            'role'     => 'dokter',
            'status'   => 'aktif',
        ];
        $userId = $userModel->insert($userData);

        // 2. Create Doctor linked to User
        $data = [
            'user_id' => $userId,
            'nama' => $this->request->getPost('nama'),
            'spesialisasi' => $this->request->getPost('spesialisasi'),
            'no_telp' => $this->request->getPost('no_telp'),
            'jadwal' => $this->request->getPost('jadwal'),
            'status' => 'aktif',
        ];

        $doctorModel->insert($data);

        return redirect()->to('/dokter')->with('success', 'Dokter dan akun login berhasil ditambahkan.');
    }

    public function update(int $id)
    {
        $doctorModel = new DoctorModel();
        $userModel = new \App\Models\UserModel();

        $doctor = $doctorModel->find($id);
        if (!$doctor) {
            return redirect()->to('/dokter')->with('error', 'Dokter tidak ditemukan.');
        }

        $rules = [
            'nama' => 'required|min_length[3]',
            'spesialisasi' => 'required',
            'no_telp' => 'permit_empty|numeric|min_length[10]|max_length[15]',
        ];

        $newPassword = (string) $this->request->getPost('password');
        if ($newPassword !== '') {
            $rules['password'] = 'min_length[6]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('openModal', $id);
        }

        // Update Doctor Profile
        $data = [
            'nama' => $this->request->getPost('nama'),
            'spesialisasi' => $this->request->getPost('spesialisasi'),
            'no_telp' => $this->request->getPost('no_telp'),
            'jadwal' => $this->request->getPost('jadwal'),
        ];
        $doctorModel->update($id, $data);

        // Update linked User if exists
        if ($doctor['user_id']) {
            $userData = ['nama' => $data['nama']];
            if ($newPassword !== '') {
                $userData['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
            }
            $userModel->update($doctor['user_id'], $userData);
        }

        return redirect()->to('/dokter')->with('success', 'Data dokter dan akun login berhasil diperbarui.');
    }

    public function toggleStatus(int $id)
    {
        $doctorModel = new DoctorModel();
        $userModel = new \App\Models\UserModel();
        $doctor = $doctorModel->find($id);

        if ($doctor) {
            $newStatus = ($doctor['status'] === 'aktif' || $doctor['status'] === 'active') ? 'nonaktif' : 'aktif';
            $doctorModel->update($id, ['status' => $newStatus]);

            // Sync with User status if exists
            if ($doctor['user_id']) {
                $userModel->update($doctor['user_id'], ['status' => $newStatus]);
            }

            return redirect()->to('/dokter')->with('success', 'Status dokter dan akun login berhasil diubah.');
        }

        return redirect()->to('/dokter')->with('error', 'Dokter tidak ditemukan.');
    }
}
