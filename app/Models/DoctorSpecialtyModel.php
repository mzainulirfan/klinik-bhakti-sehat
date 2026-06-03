<?php

namespace App\Models;

use CodeIgniter\Model;

class DoctorSpecialtyModel extends Model
{
    protected $table = 'doctor_specialties';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama', 'status'];
    protected $useTimestamps = false;
}
