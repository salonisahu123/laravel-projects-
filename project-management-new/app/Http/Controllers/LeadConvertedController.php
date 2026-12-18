<?php

namespace App\Http\Controllers;

use App\Models\LeadConverted;
use App\Models\LeadQuotation;
use App\Models\Lead;
use App\Models\Activity;
use App\Models\User;
use App\Models\Label;
use App\Models\Permission;
use App\Services\TenantManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeadConvertedController extends Controller
{
    public function index()
    {
        $authUser = Auth::user();
        $activeCompanyId = TenantManager::getActiveCompanyId();
        $isGlobal = TenantManager::isGlobalView();

        $query = LeadConverted::with('lead', 'user')->latest();

        if ($authUser->is_admin == 'ADM') {
            if ($activeCompanyId) {
                $query->whereHas('lead', function ($q) use ($activeCompanyId) {
                    $q->where('company_id', $activeCompanyId);
                    if ($activeCompanyId == 102) {
                        $q->orWhereNull('company_id');
                    }
                });
            } elseif (!$isGlobal) {
                $query->whereHas('lead', function ($q) {
                    $q->where('company_id', 102)->orWhereNull('company_id');
                });
            }
            $conversions = $query->get();
        } elseif ($authUser->is_admin == 'COM') {
            $conversions = $query->whereHas('lead', function ($q) use ($authUser) {
                $q->where('company_id', $authUser->id);
            })->get();
        } else {
            $permission = Permission::where('role_id', $authUser->role_id)->first();
            $targetCompanyId = $authUser->company_id ?: 102;

            if ($permission && $permission->all_opportunity_view == 2) {
                $conversions = $query->whereHas('lead', function ($q) use ($targetCompanyId) {
                    $q->where('company_id', $targetCompanyId);
                })->get();
            } elseif ($permission && $permission->opportunity_show == 2) {
                $conversions = $query->whereHas('lead', function ($q) use ($targetCompanyId) {
                    $q->where('company_id', $targetCompanyId);
                })->where('auth_id', $authUser->id)->get();
            } else {
                $conversions = collect();
            }
        }

        return view('lead.lead_converteds.index', compact('conversions'));
    }

    /* ================= SHOW ================= */
    public function show($id)
    {
        $authUser = Auth::user();
        $permission = Permission::where('role_id', $authUser->role_id)->first();

        $activeCompanyId = TenantManager::getActiveCompanyId();
        $isGlobal = TenantManager::isGlobalView();

        $query = LeadConverted::with([
            'lead.status',
            'lead.source',
            'lead.label',
            'lead.quotation',
            'user',
            'auth'
        ]);

        if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($permission && $permission->opportunity_show == 2))) {
            abort(403);
        }

        if ($authUser->is_admin == 'ADM') {
            if ($activeCompanyId) {
                $query->whereHas('lead', function ($q) use ($activeCompanyId) {
                    $q->where('company_id', $activeCompanyId);
                    if ($activeCompanyId == 102) {
                        $q->orWhereNull('company_id');
                    }
                });
            }
        } elseif ($authUser->is_admin == 'COM') {
            $query->whereHas('lead', function ($q) use ($authUser) {
                $q->where('company_id', $authUser->id);
            });
        } else {
            $targetCompanyId = $authUser->company_id ?: 102;
            $query->whereHas('lead', function ($q) use ($targetCompanyId) {
                $q->where('company_id', $targetCompanyId);
            });
        }

        $leadConverted = $query->findOrFail($id);

        $today = now()->startOfDay();
        $week = now()->subDays(7);
        $month = now()->subDays(30);

        $activity = Activity::with('company')
            ->where('table_name', 'lead_converteds')
            ->where('table_id', $id)
            ->latest()
            ->get();

        $leadCompanyId = optional($leadConverted->lead)->company_id ?: ($activeCompanyId ?: 102);

        $users = User::where('is_admin', 'EMP')
            ->where(function ($q) use ($leadCompanyId) {
                $q->where('company_id', $leadCompanyId);
                if ($leadCompanyId == 102) {
                    $q->orWhereNull('company_id');
                }
            })
            ->get();

        $labels = Label::where('table_name', 'tasks')->get();

        return view('lead.lead_converteds.show', compact(
            'leadConverted',
            'activity',
            'today',
            'week',
            'month',
            'users',
            'labels'
        ));
    }
}
