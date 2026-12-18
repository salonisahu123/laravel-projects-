<?php

use App\Models\Permission;
use Illuminate\Support\Facades\Auth;

function hasPermission($key)
{
    $user = Auth::user();

    // Admin → full access
    if ($user->is_admin == 'ADM') {
        return true;
    }

    // Get permission
    $permission = Permission::where('role_id', $user->role_id)->first();

    // Safe check
    return $permission && (int)$permission->$key === 2;
}