<?php

namespace App\Controllers;

class Landing extends BaseController
{
    public function index()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }

        return view('landing_page', [
            'title' => 'Solusi Manajemen Klinik Modern'
        ]);
    }

    public function guide()
    {
        return view('panduan_pengguna', [
            'title' => 'Panduan Pengguna'
        ]);
    }
}
