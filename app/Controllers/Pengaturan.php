<?php

namespace App\Controllers;

use App\Models\DoctorSpecialtyModel;
use App\Models\PracticeScheduleModel;
use App\Models\SettingModel;
use App\Models\RoleModel;
use App\Models\PermissionModel;
use App\Models\PasswordResetRequestModel;
use App\Models\UserModel;

class Pengaturan extends BaseController
{
    public function index(): string
    {
        helper('dummy_data');

        $specialtyModel = new DoctorSpecialtyModel();
        $scheduleModel = new PracticeScheduleModel();
        $settingModel = new SettingModel();
        $roleModel = new RoleModel();
        $permissionModel = new PermissionModel();
        $resetRequestModel = new PasswordResetRequestModel();

        $settings = [];
        foreach ($settingModel->findAll() as $s) {
            $settings[$s['key']] = $s['value'];
        }

        // Fetch roles with their permissions
        $roles = $roleModel->orderBy('id', 'ASC')->findAll();
        foreach ($roles as &$role) {
            $role['permissions'] = array_column($roleModel->getPermissions($role['id']), 'key');
        }

        return view('pengaturan/index', [
            'title' => 'Pengaturan',
            'specialties' => $specialtyModel->orderBy('nama', 'ASC')->findAll(),
            'schedules' => $scheduleModel->orderBy('id', 'DESC')->findAll(),
            'settings' => $settings,
            'roles' => $roles,
            'allPermissions' => $permissionModel->orderBy('id', 'ASC')->findAll(),
            'resetRequests' => $resetRequestModel
                ->where('status', 'pending')
                ->orderBy('requested_at', 'DESC')
                ->findAll(),
            'resetRequestHistory' => (new PasswordResetRequestModel())
                ->whereIn('status', ['completed', 'rejected', 'canceled'])
                ->orderBy('completed_at', 'DESC')
                ->limit(8)
                ->findAll(),
            'validation' => session('validation'),
        ]);
    }

    public function updateIdentity()
    {
        $rules = [
            'nama_klinik' => 'required|min_length[3]',
            'alamat_klinik' => 'required',
            'telepon_klinik' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/pengaturan')->withInput()->with('validation', $this->validator);
        }

        $settingModel = new SettingModel();
        
        $keys = ['nama_klinik', 'alamat_klinik', 'telepon_klinik', 'email_klinik', 'pesan_struk'];
        foreach ($keys as $key) {
            $value = $this->request->getPost($key);
            if ($value !== null) {
                $settingModel->updateByKey($key, trim((string) $value));
            }
        }

        return redirect()->to('/pengaturan')->with('success', 'Identitas klinik berhasil diperbarui.');
    }

    public function storeSpecialty()
    {
        $rules = [
            'nama' => 'required|min_length[2]|is_unique[doctor_specialties.nama]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/pengaturan')->withInput()->with('validation', $this->validator);
        }

        (new DoctorSpecialtyModel())->insert([
            'nama' => trim((string) $this->request->getPost('nama')),
            'status' => 'aktif',
        ]);

        return redirect()->to('/pengaturan')->with('success', 'Spesialisasi berhasil ditambahkan.');
    }

    public function updateSpecialty(int $id)
    {
        $specialtyModel = new DoctorSpecialtyModel();
        $specialty = $specialtyModel->find($id);

        if (!$specialty) {
            return redirect()->to('/pengaturan')->with('error', 'Spesialisasi tidak ditemukan.');
        }

        $rules = [
            'nama' => 'required|min_length[2]|is_unique[doctor_specialties.nama,id,' . $id . ']',
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/pengaturan')->withInput()->with('validation', $this->validator);
        }

        $specialtyModel->update($id, [
            'nama' => trim((string) $this->request->getPost('nama')),
        ]);

        return redirect()->to('/pengaturan')->with('success', 'Spesialisasi berhasil diperbarui.');
    }

    public function toggleSpecialty(int $id)
    {
        $specialtyModel = new DoctorSpecialtyModel();
        $specialty = $specialtyModel->find($id);

        if (!$specialty) {
            return redirect()->to('/pengaturan')->with('error', 'Spesialisasi tidak ditemukan.');
        }

        $specialtyModel->update($id, [
            'status' => $specialty['status'] === 'aktif' ? 'nonaktif' : 'aktif',
        ]);

        return redirect()->to('/pengaturan')->with('success', 'Status spesialisasi berhasil diubah.');
    }

    public function storeSchedule()
    {
        $rules = [
            'hari' => 'required|min_length[3]',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/pengaturan')->withInput()->with('validation', $this->validator);
        }

        $hari = trim((string) $this->request->getPost('hari'));
        $jamMulai = (string) $this->request->getPost('jam_mulai');
        $jamSelesai = (string) $this->request->getPost('jam_selesai');
        $label = $this->buildScheduleLabel($hari, $jamMulai, $jamSelesai);

        if ((new PracticeScheduleModel())->where('label', $label)->first()) {
            return redirect()->to('/pengaturan')->withInput()->with('error', 'Template jadwal praktik sudah ada.');
        }

        (new PracticeScheduleModel())->insert([
            'label' => $label,
            'hari' => $hari,
            'jam_mulai' => $jamMulai,
            'jam_selesai' => $jamSelesai,
            'status' => 'aktif',
        ]);

        return redirect()->to('/pengaturan')->with('success', 'Jadwal praktik berhasil ditambahkan.');
    }

    public function updateSchedule(int $id)
    {
        $scheduleModel = new PracticeScheduleModel();
        $schedule = $scheduleModel->find($id);

        if (!$schedule) {
            return redirect()->to('/pengaturan')->with('error', 'Jadwal praktik tidak ditemukan.');
        }

        $rules = [
            'hari' => 'required|min_length[3]',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/pengaturan')->withInput()->with('validation', $this->validator);
        }

        $hari = trim((string) $this->request->getPost('hari'));
        $jamMulai = (string) $this->request->getPost('jam_mulai');
        $jamSelesai = (string) $this->request->getPost('jam_selesai');
        $label = $this->buildScheduleLabel($hari, $jamMulai, $jamSelesai);
        $duplicate = (new PracticeScheduleModel())->where('label', $label)->where('id !=', $id)->first();

        if ($duplicate) {
            return redirect()->to('/pengaturan')->withInput()->with('error', 'Template jadwal praktik sudah ada.');
        }

        $scheduleModel->update($id, [
            'label' => $label,
            'hari' => $hari,
            'jam_mulai' => $jamMulai,
            'jam_selesai' => $jamSelesai,
        ]);

        return redirect()->to('/pengaturan')->with('success', 'Jadwal praktik berhasil diperbarui.');
    }

    public function toggleSchedule(int $id)
    {
        $scheduleModel = new PracticeScheduleModel();
        $schedule = $scheduleModel->find($id);

        if (!$schedule) {
            return redirect()->to('/pengaturan')->with('error', 'Jadwal praktik tidak ditemukan.');
        }

        $scheduleModel->update($id, [
            'status' => $schedule['status'] === 'aktif' ? 'nonaktif' : 'aktif',
        ]);

        return redirect()->to('/pengaturan')->with('success', 'Status jadwal praktik berhasil diubah.');
    }

    public function updatePermissions()
    {
        $roleId = $this->request->getPost('role_id');
        $permissionIds = $this->request->getPost('permissions') ?: [];

        if (!$roleId) {
            return redirect()->to('/pengaturan')->with('error', 'Peran tidak ditemukan.');
        }

        // Owner permissions cannot be changed (always full)
        $roleModel = new RoleModel();
        $role = $roleModel->find($roleId);
        if ($role && $role['name'] === 'owner') {
            return redirect()->to('/pengaturan')->with('error', 'Izin untuk Owner tidak dapat diubah.');
        }

        // Sync permissions
        $db = \Config\Database::connect();
        $db->table('role_permissions')->where('role_id', $roleId)->delete();
        
        foreach ($permissionIds as $permId) {
            $db->table('role_permissions')->insert([
                'role_id' => $roleId,
                'permission_id' => $permId
            ]);
        }

        return redirect()->to('/pengaturan')->with('success', 'Izin akses peran ' . $role['label'] . ' berhasil diperbarui.');
    }

    public function completeResetRequest(int $id)
    {
        $resetRequestModel = new PasswordResetRequestModel();
        $request = $resetRequestModel->find($id);

        if (!$request || $request['status'] !== 'pending') {
            return $this->redirectToResetTab()->with('error', 'Permintaan reset tidak ditemukan atau sudah diproses.');
        }

        if (empty($request['user_id'])) {
            return $this->redirectToResetTab()->with('error', 'Username pada permintaan ini tidak terhubung ke akun aktif.');
        }

        $resetMode = (string) $this->request->getPost('reset_mode') ?: 'manual';
        $rules = [];

        if ($resetMode === 'manual') {
            $rules = [
                'new_password'     => 'required|min_length[6]',
                'confirm_password' => 'required|matches[new_password]',
            ];
        }

        if (!empty($rules) && !$this->validate($rules)) {
            return $this->redirectToResetTab()
                ->withInput()
                ->with('resetValidation', $this->validator)
                ->with('openResetRequest', $id);
        }

        $newPassword = $resetMode === 'default'
            ? $request['username'] . '123'
            : (string) $this->request->getPost('new_password');

        (new UserModel())->update((int) $request['user_id'], [
            'password' => password_hash($newPassword, PASSWORD_DEFAULT),
        ]);

        $resetRequestModel->update($id, [
            'status'       => 'completed',
            'completed_at' => date('Y-m-d H:i:s'),
            'completed_by' => session('user_id'),
            'catatan'      => trim((string) $this->request->getPost('catatan')) ?: ($resetMode === 'default' ? 'Reset ke password default.' : null),
        ]);

        $message = $resetMode === 'default'
            ? 'Kata sandi pengguna berhasil direset ke password default: ' . $newPassword
            : 'Kata sandi pengguna berhasil direset. Berikan kata sandi baru kepada staf secara langsung.';

        return $this->redirectToResetTab()->with('success', $message);
    }

    public function rejectResetRequest(int $id)
    {
        $resetRequestModel = new PasswordResetRequestModel();
        $request = $resetRequestModel->find($id);

        if (!$request || $request['status'] !== 'pending') {
            return $this->redirectToResetTab()->with('error', 'Permintaan reset tidak ditemukan atau sudah diproses.');
        }

        $resetRequestModel->update($id, [
            'status'       => 'rejected',
            'completed_at' => date('Y-m-d H:i:s'),
            'completed_by' => session('user_id'),
            'catatan'      => trim((string) $this->request->getPost('catatan')) ?: 'Ditolak oleh owner.',
        ]);

        return $this->redirectToResetTab()->with('success', 'Permintaan reset kata sandi ditolak.');
    }

    private function buildScheduleLabel(string $hari, string $jamMulai, string $jamSelesai): string
    {
        return $hari . ' ' . $jamMulai . '-' . $jamSelesai;
    }

    private function redirectToResetTab()
    {
        return redirect()->to('/pengaturan?tab=reset-password');
    }
}
