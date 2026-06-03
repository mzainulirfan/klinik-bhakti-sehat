<?php

namespace App\Models;

use CodeIgniter\Model;

class RoleModel extends Model
{
    protected $table = 'roles';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'label'];
    protected $useTimestamps = false;

    public function getPermissions(int $roleId)
    {
        return $this->db->table('role_permissions')
            ->select('permissions.key')
            ->join('permissions', 'permissions.id = role_permissions.permission_id')
            ->where('role_id', $roleId)
            ->get()
            ->getResultArray();
    }
}
