<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Auth;

class PermissionHelper
{
    /**
     * Check a single permission
     */
    public static function check($key)
    {
        $user = Auth::user();
        if (!$user) return false;

        $isAdmin = strtolower($user->is_admin);

        // ----------------------------
        // 1️⃣ SUPER ADMIN → always allow
        // ----------------------------
        if ($isAdmin === 'admin') {
            return true;
        }

        // ----------------------------
        // 2️⃣ BLOOD BANK ADMIN → allow view_bank + actions
        // ----------------------------
        if ($isAdmin === 'blood_bank' && strtolower($user->role_id) === 'admin') {
            if (
                str_contains($key, '_bank') ||
                str_contains($key, '_add') ||
                str_contains($key, '_edit') ||
                str_contains($key, '_delete') ||
                str_contains($key, '_print')
            ) {
                return true;
            }
        }

        // ----------------------------
        // 3️⃣ Get DB permission record
        // ----------------------------
        $permission = $user->permission;
        if (!$permission) {
            return false;
        }

        return $permission->has($key);
    }


    /**
     * Check ANY permission from array
     */
    public static function any(array $keys)
    {
        foreach ($keys as $key) {
            if (self::check($key)) {
                return true;
            }
        }
        return false;
    }


    /**
     * Staff helper shortcut
     * Example: staffPermission("view_own")
     */
    public static function staffPermission($type)
    {
        return self::check("blood_bank_staff_" . $type);
    }
}
