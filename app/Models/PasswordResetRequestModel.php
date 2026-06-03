<?php

namespace App\Models;

use CodeIgniter\Model;

class PasswordResetRequestModel extends Model
{
    protected $table = 'password_reset_requests';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'user_id',
        'username',
        'nama',
        'kontak',
        'alasan',
        'status',
        'requested_at',
        'completed_at',
        'completed_by',
        'catatan',
    ];
    protected $useTimestamps = false;
}
