<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('welcome_message');
    }

    public function switchRole()
    {
        $role = $this->request->getPost('role');
        $session = session();
        
        if (in_array($role, ['admin', 'dokter', 'apotek', 'kasir', 'owner'], true)) {
            $session->set('user_role', $role);
            
            // Update permissions for the switched role
            $userModel = new \App\Models\UserModel();
            $perms = $userModel->getPermissions($role);
            $session->set('user_permissions', array_column($perms, 'key'));

            return redirect()->to('/dashboard')->with('success', 'Peran berhasil diubah menjadi ' . ucfirst($role));
        }

        return redirect()->back()->with('error', 'Peran tidak valid.');
    }
}
