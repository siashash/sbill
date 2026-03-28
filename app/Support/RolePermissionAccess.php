<?php

namespace App\Support;

class RolePermissionAccess
{
    public function allows(string $module): bool
    {
        return $this->menuAllows($module);
    }

    public function menuAllows(string $module): bool
    {
        $role = strtolower((string) session('managed_user_role_name', ''));

        // Admin can see everything. Non-admin sees only basics for now.
        if ($role === 'admin') {
            return true;
        }

        return false;
    }
}
