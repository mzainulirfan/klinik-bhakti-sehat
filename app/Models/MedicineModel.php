<?php

namespace App\Models;

use CodeIgniter\Model;

class MedicineModel extends Model
{
    protected $table = 'medicines';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama', 'satuan', 'harga', 'stok', 'stok_minimum', 'keterangan'];
    protected $useTimestamps = false;
}

