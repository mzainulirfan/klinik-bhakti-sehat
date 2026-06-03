<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingModel extends Model
{
    protected $table = 'settings';
    protected $primaryKey = 'id';
    protected $allowedFields = ['key', 'value'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getByKey(string $key)
    {
        return $this->where('key', $key)->first();
    }

    public function updateByKey(string $key, string $value)
    {
        return $this->where('key', $key)->set(['value' => $value])->update();
    }
}
