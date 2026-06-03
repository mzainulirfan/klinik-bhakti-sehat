<?php

namespace App\Models;

use CodeIgniter\Model;

class PrescriptionModel extends Model
{
    protected $table = 'prescriptions';
    protected $primaryKey = 'id';
    protected $allowedFields = ['visit_id', 'status'];
    protected $useTimestamps = false;
}

