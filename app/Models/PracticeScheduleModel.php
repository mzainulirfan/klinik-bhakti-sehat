<?php

namespace App\Models;

use CodeIgniter\Model;

class PracticeScheduleModel extends Model
{
    protected $table = 'practice_schedules';
    protected $primaryKey = 'id';
    protected $allowedFields = ['label', 'hari', 'jam_mulai', 'jam_selesai', 'status'];
    protected $useTimestamps = false;
}
