<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\TeamMember;
use App\Models\User;
use App\Models\Activity;
use App\Services\TenantManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeamController extends Controller
{
    // ==========================================
    // INDEX (PERMISSION ADDED & TENANT SCOPED)
    // ==========================================
    public function index()
    {
        $authUser = Auth::user();

        $permission = \DB::table('permissions')
            ->where('role_id', $authUser->role_id)
            ->first();

        $activeCompanyId = TenantManager::getActiveCompanyId();
        $isGlobal = TenantManager::isGlobalView();

        $query = Team::with('employees')->latest();

        if ($authUser->is_admin == 'ADM') {
            if ($activeCompanyId) {
                $query->where('company_id', $activeCompanyId);
            } elseif (!$isGlobal) {
                $query->where('company_id', 102);
            }
            $teams = $query->get();
        } elseif ($authUser->is_admin == 'COM') {
            $teams = $query->where('company_id', $authUser->id)->get();
        } elseif ($permission && $permission->all_team_view == 2) {
            $companyId = $authUser->company_id ?: 102;
            $teams = $query->where('company_id', $companyId)->get();
        } elseif ($permission && $permission->team_show == 2) {
            $companyId = $authUser->company_id ?: 102;
            $teams = $query->where('company_id', $companyId)->get();
        } else {
            $teams = collect();
        }

        return view('teams.index', compact('teams'));
    }

    // ==========================================
    // CREATE (PERMISSION ADDED & TENANT SCOPED)
    // ==========================================
    public function create()
    {
        $authUser = Auth::user();

        $permission = \DB::table('permissions')
            ->where('role_id', $authUser->role_id)
            ->first();

        if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($permission && $permission->team_add == 2))) {
            return back()->with('error', 'You do not have permission to create team');
        }

        $targetCompanyId = TenantManager::getActiveCompanyId() ?: 102;

        $employees = User::where('is_admin', 'EMP')
            ->where(function ($q) use ($targetCompanyId) {
                $q->where('company_id', $targetCompanyId);
                if ($targetCompanyId == 102) {
                    $q->orWhereNull('company_id');
                }
            })
            ->get();

        return view('teams.create', compact('employees'));
    }

    // ==========================================
    // STORE (PERMISSION ADDED & TENANT SCOPED)
    // ==========================================
    public function store(Request $request)
    {
        $authUser = Auth::user();

        $permission = \DB::table('permissions')
            ->where('role_id', $authUser->role_id)
            ->first();

        if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($permission && $permission->team_add == 2))) {
            return back()->with('error', 'No permission');
        }

        $request->validate([
            'team_name' => 'required|max:255',
            'employees' => 'required|array',
        ]);

        $targetCompanyId = TenantManager::getActiveCompanyId() ?: 102;

        $team = Team::create([
            'auth_id'    => $authUser->id,
            'company_id' => $targetCompanyId,
            'team_name'  => $request->team_name,
        ]);

        foreach ($request->employees as $employeeId) {
            TeamMember::create([
                'team_id'     => $team->id,
                'employee_id' => $employeeId,
            ]);
        }

        Activity::create([
            'company_id'  => $targetCompanyId,
            'auth_id'     => $authUser->id,
            'table_name'  => 'teams',
            'table_id'    => $team->id,
            'operation'   => 'create',
            'description' => 'Created team: ' . $team->team_name,
        ]);

        return redirect()->route('teams.index')
            ->with('success', 'Team created successfully');
    }

    // ==========================================
    // SHOW (PERMISSION ADDED & TENANT SCOPED)
    // ==========================================
    public function show($id)
    {
        $authUser = Auth::user();

        $permission = \DB::table('permissions')
            ->where('role_id', $authUser->role_id)
            ->first();

        if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($permission && $permission->team_show == 2))) {
            return back()->with('error', 'No permission');
        }

        $targetCompanyId = TenantManager::getActiveCompanyId();
        $isGlobal = TenantManager::isGlobalView();

        $query = Team::with('employees.role');

        if ($authUser->is_admin == 'ADM') {
            if ($targetCompanyId) {
                $query->where('company_id', $targetCompanyId);
            }
        } elseif ($authUser->is_admin == 'COM') {
            $query->where('company_id', $authUser->id);
        } else {
            $query->where('company_id', $authUser->company_id ?: 102);
        }

        $team = $query->findOrFail($id);

        return view('teams.show', compact('team'));
    }

    // ==========================================
    // EDIT (PERMISSION ADDED & TENANT SCOPED)
    // ==========================================
    public function edit($id)
    {
        $authUser = Auth::user();

        $permission = \DB::table('permissions')
            ->where('role_id', $authUser->role_id)
            ->first();

        if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($permission && $permission->team_edit == 2))) {
            return back()->with('error', 'No permission');
        }

        $targetCompanyId = TenantManager::getActiveCompanyId();
        $isGlobal = TenantManager::isGlobalView();

        $query = Team::query();

        if ($authUser->is_admin == 'ADM') {
            if ($targetCompanyId) {
                $query->where('company_id', $targetCompanyId);
            }
        } elseif ($authUser->is_admin == 'COM') {
            $query->where('company_id', $authUser->id);
        } else {
            $query->where('company_id', $authUser->company_id ?: 102);
        }

        $team = $query->findOrFail($id);

        $teamCompanyId = $team->company_id ?: ($targetCompanyId ?: 102);

        $employees = User::where('is_admin', 'EMP')
            ->where(function ($q) use ($teamCompanyId) {
                $q->where('company_id', $teamCompanyId);
                if ($teamCompanyId == 102) {
                    $q->orWhereNull('company_id');
                }
            })
            ->get();

        $selectedEmployees = TeamMember::where('team_id', $id)
            ->pluck('employee_id')
            ->toArray();

        return view('teams.edit', compact(
            'team',
            'employees',
            'selectedEmployees'
        ));
    }

    // ==========================================
    // UPDATE (PERMISSION ADDED & TENANT SCOPED)
    // ==========================================
    public function update(Request $request, $id)
    {
        $authUser = Auth::user();

        $permission = \DB::table('permissions')
            ->where('role_id', $authUser->role_id)
            ->first();

        if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($permission && $permission->team_edit == 2))) {
            return back()->with('error', 'No permission');
        }

        $request->validate([
            'team_name' => 'required|max:255',
            'employees' => 'required|array',
        ]);

        $targetCompanyId = TenantManager::getActiveCompanyId();

        $query = Team::query();

        if ($authUser->is_admin == 'ADM') {
            if ($targetCompanyId) {
                $query->where('company_id', $targetCompanyId);
            }
        } elseif ($authUser->is_admin == 'COM') {
            $query->where('company_id', $authUser->id);
        } else {
            $query->where('company_id', $authUser->company_id ?: 102);
        }

        $team = $query->findOrFail($id);

        $team->update([
            'team_name' => $request->team_name,
        ]);

        TeamMember::where('team_id', $id)->delete();

        foreach ($request->employees as $employeeId) {
            TeamMember::create([
                'team_id'     => $id,
                'employee_id' => $employeeId,
            ]);
        }

        Activity::create([
            'company_id'  => $team->company_id ?: ($targetCompanyId ?: 102),
            'auth_id'     => $authUser->id,
            'table_name'  => 'teams',
            'table_id'    => $team->id,
            'operation'   => 'update',
            'description' => 'Updated team: ' . $team->team_name,
        ]);

        return redirect()->route('teams.index')
            ->with('success', 'Team updated successfully');
    }

    // ==========================================
    // DELETE (PERMISSION ADDED & TENANT SCOPED)
    // ==========================================
    public function destroy($id)
    {
        $authUser = Auth::user();

        $permission = \DB::table('permissions')
            ->where('role_id', $authUser->role_id)
            ->first();

        if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($permission && $permission->team_delete == 2))) {
            return back()->with('error', 'No permission');
        }

        $targetCompanyId = TenantManager::getActiveCompanyId();

        $query = Team::query();

        if ($authUser->is_admin == 'ADM') {
            if ($targetCompanyId) {
                $query->where('company_id', $targetCompanyId);
            }
        } elseif ($authUser->is_admin == 'COM') {
            $query->where('company_id', $authUser->id);
        } else {
            $query->where('company_id', $authUser->company_id ?: 102);
        }

        $team = $query->findOrFail($id);

        $teamName = $team->team_name;
        $teamId = $team->id;
        $companyId = $team->company_id ?: ($targetCompanyId ?: 102);

        $team->delete();

        Activity::create([
            'company_id'  => $companyId,
            'auth_id'     => $authUser->id,
            'table_name'  => 'teams',
            'table_id'    => $teamId,
            'operation'   => 'delete',
            'description' => 'Deleted team: ' . $teamName,
        ]);

        return redirect()->route('teams.index')
            ->with('success', 'Team deleted successfully');
    }
}
