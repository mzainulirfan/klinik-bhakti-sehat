<?php

namespace App\Models;

use CodeIgniter\Model;

class QueueModel extends Model
{
    protected $table = 'queues';
    protected $primaryKey = 'id';
    protected $allowedFields = ['visit_id', 'no_antrean', 'status', 'called_at', 'started_at', 'done_at'];
    protected $useTimestamps = false;
}

