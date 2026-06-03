<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table = 'payments';
    protected $primaryKey = 'id';
    protected $allowedFields = ['visit_id', 'biaya_konsultasi', 'biaya_tindakan', 'biaya_obat', 'diskon', 'total_amount', 'metode_pembayaran', 'status', 'paid_at'];
    protected $useTimestamps = false;
}

