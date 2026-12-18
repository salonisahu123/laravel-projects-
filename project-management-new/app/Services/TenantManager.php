<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Models\User;

class TenantManager
{
    /**
     * Get the active company ID for the current session/request.
     * Returns:
     * - int: When scoped to a specific company (either company user, employee, client, or Super Admin who selected a company).
     * - null: Only when Super Admin is viewing "All Companies" (Global Master View).
     */
    public static function getActiveCompanyId(): ?int
    {
        $user = Auth::user();
        if (!$user) {
            return null;
        }

        // 1. Company Tenant Admin (is_admin == 'COM')
        // Their own ID is the tenant company ID
        if ($user->is_admin === 'COM') {
            return (int)$user->id;
        }

        // 2. Company Staff / Clients (is_admin == 'EMP' or 'CLI' / 'CLT')
        // Scoped strictly to their parent company
        if (in_array($user->is_admin, ['EMP', 'CLI', 'CLT'], true)) {
            return $user->company_id ? (int)$user->company_id : 102;
        }

        // 3. Super Admin (is_admin == 'ADM')
        if ($user->is_admin === 'ADM') {
            if (Session::has('active_company_id')) {
                $sess = Session::get('active_company_id');
                if ($sess === 'all' || empty($sess)) {
                    return null; // Global view across all companies
                }
                return (int)$sess;
            }
            // By default for Super Admin, global view
            return null;
        }

        return $user->company_id ? (int)$user->company_id : null;
    }

    /**
     * Is the current user viewing global data across all companies?
     */
    public static function isGlobalView(): bool
    {
        $user = Auth::user();
        if (!$user || $user->is_admin !== 'ADM') {
            return false;
        }
        return self::getActiveCompanyId() === null;
    }

    /**
     * Get all active companies (for dropdowns / company switcher).
     */
    public static function getAllCompanies()
    {
        return User::where('is_admin', 'COM')
            ->orderBy('name')
            ->get();
    }

    /**
     * Get currently selected company model.
     */
    public static function getActiveCompany(): ?User
    {
        $id = self::getActiveCompanyId();
        if (!$id) {
            return null;
        }
        return User::where('is_admin', 'COM')->find($id);
    }

    /**
     * Set active company in session (Super Admin only).
     */
    public static function setActiveCompany($companyId): void
    {
        $user = Auth::user();
        if ($user && $user->is_admin === 'ADM') {
            if ($companyId === 'all' || empty($companyId)) {
                Session::put('active_company_id', 'all');
            } else {
                Session::put('active_company_id', (int)$companyId);
            }
        }
    }
}
