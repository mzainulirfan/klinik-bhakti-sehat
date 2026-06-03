<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\PasswordResetRequestModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/login', ['title' => 'Masuk']);
    }

    public function forgotPassword()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/profil');
        }

        return view('auth/reset_password', [
            'title' => 'Reset Kata Sandi',
            'validation' => session('validation')
        ]);
    }

    public function submitResetRequest()
    {
        $rules = [
            'username' => 'required|min_length[3]|max_length[50]',
            'nama'     => 'permit_empty|max_length[100]',
            'kontak'   => 'permit_empty|max_length[100]',
            'alasan'   => 'permit_empty|max_length[255]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/reset-password')->withInput()->with('validation', $this->validator);
        }

        $username = trim((string) $this->request->getPost('username'));
        $user = (new UserModel())->where('username', $username)->first();

        $resetRequestModel = new PasswordResetRequestModel();
        if (!empty($user['id'])) {
            $existingRequest = $resetRequestModel
                ->where('user_id', $user['id'])
                ->where('status', 'pending')
                ->first();

            if ($existingRequest) {
                return redirect()->to('/reset-password')->with(
                    'success',
                    'Permintaan reset kata sandi Anda masih menunggu diproses. Jika Anda sudah bisa masuk, buka Profil untuk membatalkannya.'
                );
            }
        }

        $resetRequestModel->insert([
            'user_id'  => $user['id'] ?? null,
            'username' => $username,
            'nama'     => trim((string) $this->request->getPost('nama')) ?: ($user['nama'] ?? null),
            'kontak'   => trim((string) $this->request->getPost('kontak')) ?: null,
            'alasan'   => trim((string) $this->request->getPost('alasan')) ?: null,
            'status'   => 'pending',
        ]);

        return redirect()->to('/reset-password')->with(
            'success',
            'Permintaan reset kata sandi sudah dikirim. Silakan hubungi owner atau petugas yang berwenang untuk menerima kata sandi baru.'
        );
    }

    public function attemptLogin()
    {
        $userModel = new UserModel();
        $username = $this->request->getPost('username');
        $password = (string) $this->request->getPost('password');

        $user = $userModel->where('username', $username)->first();

        if ($user && password_verify($password, $user['password'])) {
            if ($user['status'] !== 'aktif') {
                return redirect()->back()->with('error', 'Akun Anda dinonaktifkan.');
            }

            $sessionData = [
                'user_id'    => $user['id'],
                'username'   => $user['username'],
                'nama'       => $user['nama'],
                'user_role'  => $user['role'],
                'isLoggedIn' => true,
            ];

            // Load permissions
            $perms = $userModel->getPermissions($user['role']);
            $sessionData['user_permissions'] = array_column($perms, 'key');

            // If user is a doctor, link to doctor_id
            if (str_contains($user['role'], 'dokter')) {
                $doctorModel = new \App\Models\DoctorModel();
                $doctor = $doctorModel->where('user_id', $user['id'])->first();
                if ($doctor) {
                    $sessionData['doctor_id'] = $doctor['id'];
                }
            }

            session()->set($sessionData);
            return redirect()->to('/dashboard')->with('success', 'Selamat datang kembali, ' . $user['nama']);
        }

        return redirect()->back()->with('error', 'Nama pengguna atau kata sandi salah.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
