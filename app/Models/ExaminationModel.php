<?php

namespace App\Models;

use CodeIgniter\Model;

class ExaminationModel extends Model
{
    protected $table = 'examinations';
    protected $primaryKey = 'id';
    protected $allowedFields = ['visit_id', 'keluhan', 'tekanan_darah', 'suhu', 'berat_badan', 'tinggi_badan', 'diagnosis', 'tindakan', 'catatan_dokter'];
    protected $useTimestamps = false;
}

