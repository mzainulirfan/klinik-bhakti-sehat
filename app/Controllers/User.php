<?php

namespace App\Controllers;

use App\Models\UserModel;

class User extends BaseController
{
    public function index(): string
    {
        helper('dummy_data');
        $userModel = new UserModel();
        $roleModel = new \App\Models\RoleModel();
        
        return view('user/index', [
            'title' => 'Manajemen Pengguna',
            'users' => $userModel->orderBy('id', 'DESC')->findAll(),
            'roles' => $roleModel->orderBy('id', 'ASC')->findAll(),
            'validation' => \Config\Services::validation()
        ]);
    }

    public function store()
    {
        $userModel = new UserModel();

        $rules = [
            'username' => 'required|min_length[4]|is_unique[users.username]',
            'password' => 'required|min_length[6]',
            'nama'     => 'required|min_length[3]',
            'roles'    => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('openModal', true);
        }

        $data = [
            'username' => $this->request->getPost('username'),
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'nama'     => $this->request->getPost('nama'),
            'role'     => implode(',', $this->request->getPost('roles')),
            'status'   => 'aktif',
        ];

        $userId = $userModel->insert($data);

        // Sync with doctors table if role contains 'dokter'
        if (in_array('dokter', $this->request->getPost('roles'))) {
            $doctorModel = new \App\Models\DoctorModel();
            $doctorModel->insert([
                'user_id' => $userId,
                'nama' => $data['nama'],
                'spesialisasi' => 'Umum', // Default for new account
                'status' => 'aktif'
            ]);
        }

        return redirect()->to('/user')->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function update(int $id)
    {
        $userModel = new UserModel();

        $rules = [
            'nama'  => 'required|min_length[3]',
            'roles' => 'required',
        ];

        // Only validate password if filled
        $newPassword = (string) $this->request->getPost('password');
        if ($newPassword !== '') {
            $rules['password'] = 'min_length[6]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('openModal', $id);
        }

        $roles = $this->request->getPost('roles');
        $data = [
            'nama' => $this->request->getPost('nama'),
            'role' => implode(',', $roles),
        ];

        if ($newPassword !== '') {
            $data['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
        }

        $userModel->update($id, $data);

        // Sync with doctors table
        $doctorModel = new \App\Models\DoctorModel();
        $existingDoctor = $doctorModel->where('user_id', $id)->first();

        if (in_array('dokter', $roles)) {
            if ($existingDoctor) {
                $doctorModel->update($existingDoctor['id'], [
                    'nama' => $data['nama'],
                    'status' => 'aktif'
                ]);
            } else {
                $doctorModel->insert([
                    'user_id' => $id,
                    'nama' => $data['nama'],
                    'spesialisasi' => 'Umum',
                    'status' => 'aktif'
                ]);
            }
        } elseif ($existingDoctor) {
            // Role dokter removed, deactivate doctor profile
            $doctorModel->update($existingDoctor['id'], ['status' => 'nonaktif']);
        }

        return redirect()->to('/user')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function toggleStatus(int $id)
    {
        // Prevent disabling self
        if ($id == session('user_id')) {
            return redirect()->to('/user')->with('error', 'Anda tidak dapat menonaktifkan akun sendiri.');
        }

        $userModel = new UserModel();
        $user = $userModel->find($id);

        if ($user) {
            $newStatus = ($user['status'] === 'aktif') ? 'nonaktif' : 'aktif';
            $userModel->update($id, ['status' => $newStatus]);

            // Sync with associated doctor if any
            $doctorModel = new \App\Models\DoctorModel();
            $doctor = $doctorModel->where('user_id', $id)->first();
            if ($doctor) {
                $doctorModel->update($doctor['id'], ['status' => $newStatus]);
            }

            return redirect()->to('/user')->with('success', 'Status pengguna dan profil terkait berhasil diubah.');
        }

        return redirect()->to('/user')->with('error', 'Pengguna tidak ditemukan.');
    }

    public function delete(int $id)
    {
        // Prevent deleting self
        if ($id == session('user_id')) {
            return redirect()->to('/user')->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        $userModel = new UserModel();
        
        // Deactivate associated doctor if any
        $doctorModel = new \App\Models\DoctorModel();
        $doctor = $doctorModel->where('user_id', $id)->first();
        if ($doctor) {
            $doctorModel->update($doctor['id'], ['status' => 'nonaktif']);
        }

        $userModel->delete($id);

        return redirect()->to('/user')->with('success', 'Pengguna berhasil dihapus.');
    }

}
