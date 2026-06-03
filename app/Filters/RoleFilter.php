<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        // Owner has absolute access
        $rawRole = $session->get('user_role') ?: 'admin';
        $userRoles = array_map('trim', explode(',', strtolower($rawRole)));
        if (in_array('owner', $userRoles, true)) {
            return;
        }

        if ($arguments === null || empty($arguments)) {
            return;
        }

        // Get user permissions from session
        $userPermissions = $session->get('user_permissions') ?: [];

        // Check if ANY of the user's permissions OR roles match the required arguments
        $hasAccess = false;
        foreach ($arguments as $required) {
            // Check if user has the required permission
            if (in_array($required, $userPermissions, true)) {
                $hasAccess = true;
                break;
            }
            // Fallback: Check if user has the required role name (backward compatibility)
            if (in_array($required, $userRoles, true)) {
                $hasAccess = true;
                break;
            }
        }

        if (!$hasAccess) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak. Anda tidak memiliki izin untuk membuka halaman ini.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        //
    }
}
