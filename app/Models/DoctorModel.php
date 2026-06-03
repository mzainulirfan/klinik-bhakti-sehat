<?php

namespace App\Models;

use CodeIgniter\Model;

class DoctorModel extends Model
{
    protected $table = 'doctors';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'nama', 'spesialisasi', 'no_telp', 'jadwal', 'status'];
    protected $useTimestamps = false;
}

