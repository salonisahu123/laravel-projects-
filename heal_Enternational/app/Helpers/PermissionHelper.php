<?php

namespace App\Helpers;

use App\Models\Permission;

class PermissionHelper
{
    /**
     * Check User Permission
     */
    public static function hasPermission($module, $action)
    {
        $user = auth()->user();

        // Not logged in
        if (!$user) {
            return false;
        }

        // Super Admin has all permissions
        if ($user->role_id == 1) {
            return true;
        }

        $permission = Permission::where('role_id', $user->role_id)
            ->where('module_name', $module)
            ->first();

        if (!$permission) {
            return false;
        }

        return in_array(
            $action,
            $permission->permissions ?? []
        );
    }

    /**
     * Access Denied Page
     */
    public static function deny()
    {
        return response()->view(
            'admin.errors.no-access',
            [],
            403
        );
    }

    public static function canView($module)
{
    if (self::hasPermission($module, 'view_all')) {
        return 'all';
    }

    if (self::hasPermission($module, 'view_own')) {
        return 'own';
    }

    return false;
}
}