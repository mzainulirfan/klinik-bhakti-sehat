<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\PasswordResetRequestModel;

class Profil extends BaseController
{
    public function index(): string
    {
        $userModel = new UserModel();
        $user = $userModel->find(session('user_id'));
        $pendingResetRequest = (new PasswordResetRequestModel())
            ->where('user_id', session('user_id'))
            ->where('status', 'pending')
            ->orderBy('requested_at', 'DESC')
            ->first();

        return view('profil/index', [
            'title' => 'Profil Akun',
            'user' => $user,
            'pendingResetRequest' => $pendingResetRequest,
            'validation' => session('validation')
        ]);
    }

    public function update()
    {
        $userModel = new UserModel();
        $userId = session('user_id');

        $rules = [
            'nama' => 'required|min_length[3]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/profil')->withInput()->with('validation', $this->validator);
        }

        $userModel->update($userId, [
            'nama' => $this->request->getPost('nama')
        ]);

        // Update session name
        session()->set('nama', $this->request->getPost('nama'));

        return redirect()->to('/profil')->with('success', 'Profil berhasil diperbarui.');
    }

    public function changePassword()
    {
        $userModel = new UserModel();
        $userId = session('user_id');
        $user = $userModel->find($userId);

        $rules = [
            'current_password' => 'required',
            'new_password'     => 'required|min_length[6]',
            'confirm_password' => 'required|matches[new_password]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/profil')->withInput()->with('validation', $this->validator);
        }

        $currentPassword = (string) $this->request->getPost('current_password');

        if (!password_verify($currentPassword, $user['password'])) {
            return redirect()->to('/profil')->with('error', 'Kata sandi saat ini salah.');
        }

        $userModel->update($userId, [
            'password' => password_hash((string) $this->request->getPost('new_password'), PASSWORD_DEFAULT)
        ]);

        return redirect()->to('/profil')->with('success', 'Kata sandi berhasil diubah.');
    }

    public function cancelResetRequest()
    {
        $resetRequestModel = new PasswordResetRequestModel();
        $request = $resetRequestModel
            ->where('user_id', session('user_id'))
            ->where('status', 'pending')
            ->orderBy('requested_at', 'DESC')
            ->first();

        if (!$request) {
            return redirect()->to('/profil')->with('error', 'Tidak ada permintaan reset kata sandi yang aktif.');
        }

        $resetRequestModel->update($request['id'], [
            'status'       => 'canceled',
            'completed_at' => date('Y-m-d H:i:s'),
            'completed_by' => session('user_id'),
            'catatan'      => 'Dibatalkan oleh pengguna karena sudah berhasil masuk.',
        ]);

        return redirect()->to('/profil')->with('success', 'Permintaan reset kata sandi berhasil dibatalkan.');
    }
}
