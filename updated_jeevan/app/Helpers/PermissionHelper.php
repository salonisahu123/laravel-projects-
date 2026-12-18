<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Auth;

class PermissionHelper
{
    public static function check($key)
    {
        $user = Auth::user();

        if (!$user) {
            return false;
        }

        // SUPER ADMIN MAY HAVE NO DB PERMISSION ENTRY
        if (strtolower($user->is_admin) === 'admin') {
            return true;
        }

        // GET permission row if exists
        $permission = $user->permission; // relation: hasOne

        // If no entry → return false
        if (!$permission) {
            return false;
        }

        // Use model's has() logic
        return $permission->has($key);
    }
}
