<?php

namespace App\Models;

use CodeIgniter\Model;

class VisitModel extends Model
{
    protected $table = 'visits';
    protected $primaryKey = 'id';
    protected $allowedFields = ['patient_id', 'doctor_id', 'no_antrean', 'layanan', 'keluhan_awal', 'status', 'tgl_kunjungan'];
    protected $useTimestamps = false;
}

