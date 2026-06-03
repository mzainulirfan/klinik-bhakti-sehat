<?php

namespace App\Models;

use CodeIgniter\Model;

class PrescriptionItemModel extends Model
{
    protected $table = 'prescription_items';
    protected $primaryKey = 'id';
    protected $allowedFields = ['prescription_id', 'medicine_id', 'nama_obat', 'dosis', 'aturan_pakai', 'jumlah', 'harga_satuan'];
    protected $useTimestamps = false;
}
