<?php

namespace App\Models;

use CodeIgniter\Model;

class PatientModel extends Model
{
    protected $table = 'patients';
    protected $primaryKey = 'id';
    protected $allowedFields = ['no_rm', 'nama', 'tgl_lahir', 'jenis_kelamin', 'no_telp', 'alamat', 'gol_darah', 'alergi', 'status'];
    protected $useTimestamps = false;
}

