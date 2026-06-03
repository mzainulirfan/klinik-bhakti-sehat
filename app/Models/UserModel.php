<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = ['username', 'password', 'nama', 'role', 'status'];
    protected $useTimestamps = false;

    public function getPermissions(string $rawRoles)
    {
        $roleNames = array_map('trim', explode(',', strtolower($rawRoles)));
        
        if (in_array('owner', $roleNames, true)) {
            return $this->db->table('permissions')->select('key')->get()->getResultArray();
        }

        return $this->db->table('role_permissions')
            ->select('permissions.key')
            ->join('permissions', 'permissions.id = role_permissions.permission_id')
            ->join('roles', 'roles.id = role_permissions.role_id')
            ->whereIn('roles.name', $roleNames)
            ->distinct()
            ->get()
            ->getResultArray();
    }
}
