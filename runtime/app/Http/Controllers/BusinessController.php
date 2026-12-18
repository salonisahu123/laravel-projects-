<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Business;
use App\Models\UserBusinessSession;
use App\Models\MaternityLeavePolicy;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class BusinessController extends Controller
{
    // Dashboard Page
public function index()
{
    $user = Auth::user();

    if ($user->hasRole('Admin') || $user->hasRole('Super Admin')) {
        $businesses = Business::latest()->get();
    } else {
        $businesses = collect();
        if ($user->employee && $user->employee->business_id) {
            $empBusiness = Business::find($user->employee->business_id);
            if ($empBusiness) {
                $businesses->push($empBusiness);
            }
        }

        // Add any businesses assigned via the pivot table
        $assignedBusinesses = $user->accessibleBusinesses;
        if ($assignedBusinesses) {
            foreach ($assignedBusinesses as $b) {
                if (!$businesses->contains('id', $b->id)) {
                    $businesses->push($b);
                }
            }
        }

        // Fallback for normal creators
        if ($businesses->isEmpty()) {
            $businesses = Business::where('user_id', $user->id)->latest()->get();
        }
    }

    return view('business_dashboard.index', compact('businesses'));
}

    // Add Main Page
  

    // Add Business Page
public function create()
{
    $json = file_get_contents(
        public_path('assets/admin/json/states-and-districts.json')
    );

    $statesData = json_decode($json, true);

    return view(
        'business_dashboard.add',
        compact('statesData')
    );
}

    // Store Data
    /**

* Store Data
  */
  public function store(Request $request)
  {
  $request->validate([
  'business_name' => 'required|string|max:255',
  'pan_number' => 'nullable|string|max:10',
  'address' => 'nullable|string',
  'city' => 'nullable|string|max:255',
  'pincode' => 'nullable|string|max:10',
  'state' => 'nullable|string|max:255',
  'district' => 'required|string|max:255',
  'business_constitution' => 'nullable|string|max:255',
  'smtp_email' => 'nullable|email|max:255',
  'smtp_password' => 'nullable|string|max:255',
  'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
  ]);

  $logoPath = null;
  if ($request->hasFile('logo')) {
      $logoPath = $request->file('logo')->store('business_logos', 'public');
  }

  $business=Business::create([
  'user_id' => Auth::id(),
  'business_name' => $request->business_name,
  'pan_number' => $request->pan_number,
  'address' => $request->address,
  'city' => $request->city,
  'pincode' => $request->pincode,
  'state' => $request->state,
   'district' => $request->district,
  'business_constitution' => $request->business_constitution,
  'current_step' => 1,
  'is_completed' => 0,
  'status' => 'draft',
  'smtp_email' => $request->smtp_email,
  'smtp_password' => $request->smtp_password,
  'logo' => $logoPath,
  ]);

  // Seed default maternity leave policies
  $childTypes = array_keys(MaternityLeavePolicy::CHILD_TYPES);
  foreach ($childTypes as $type) {
      MaternityLeavePolicy::create([
          'business_id' => $business->id,
          'user_id'     => Auth::id(),
          'child_type'  => $type,
          'created_by'  => Auth::id(),
      ]);
  }

  return redirect()
  ->route('business.dashboard')
  ->with('success', 'Business Added Successfully');
  }

/**

* Update Data
  */
 


    // Edit Page
  public function edit($id)
{
    $user = Auth::user();
    if ($user->hasRole('Admin') || $user->hasRole('Super Admin')) {
        $business = Business::findOrFail($id);
    } else {
        $business = Business::where('user_id', $user->id)->findOrFail($id);
    }

    $json = file_get_contents(
        public_path('assets/admin/json/states-and-districts.json')
    );

    $statesData = json_decode($json, true);

    return view(
        'business_dashboard.edit',
        compact('business', 'statesData')
    );
}



public function show($id)
{
    $user = Auth::user();
    if ($user->hasRole('Admin') || $user->hasRole('Super Admin')) {
        $business = Business::findOrFail($id);
    } else {
        $allowedBusinessIds = [];
        if ($user->employee && $user->employee->business_id) {
            $allowedBusinessIds[] = $user->employee->business_id;
        }
        $allowedBusinessIds = array_merge($allowedBusinessIds, $user->accessibleBusinesses->pluck('id')->toArray());

        if (in_array($id, $allowedBusinessIds)) {
            $business = Business::findOrFail($id);
        } else {
            $business = Business::where('user_id', $user->id)->findOrFail($id);
        }
    }

    $userId = Auth::id();

    // Expire previous active business session
    UserBusinessSession::where('user_id', $userId)
        ->where('status', 'ACTIVE')
        ->update([
            'status' => 'EXPIRED'
        ]);

    // Create new active session
    UserBusinessSession::create([
        'user_id'     => $userId,
        'business_id' => $business->id,
        'status'      => 'ACTIVE',
      'ip_address'  => request()->ip(),
    'user_agent'  => request()->userAgent(),
    ]);

    // Store active business in users table (recommended)
    Auth::user()->update([
        'active_business_id' => $business->id
    ]);
    session(['active_business_id' => $business->id]);

    return redirect()->route('root');
}

/**
 * Switch active business instantly from topbar or UI and redirect back
 */
public function switchBusiness($id)
{
    $user = Auth::user();
    if ($user->hasRole('Admin') || $user->hasRole('Super Admin') || $user->id == 1) {
        $business = Business::findOrFail($id);
    } else {
        $allowedBusinessIds = [];
        if ($user->employee && $user->employee->business_id) {
            $allowedBusinessIds[] = $user->employee->business_id;
        }
        $allowedBusinessIds = array_merge($allowedBusinessIds, $user->accessibleBusinesses->pluck('id')->toArray());

        if (in_array($id, $allowedBusinessIds)) {
            $business = Business::findOrFail($id);
        } else {
            $business = Business::where('user_id', $user->id)->findOrFail($id);
        }
    }

    $userId = Auth::id();

    // Expire previous active business session
    UserBusinessSession::where('user_id', $userId)
        ->where('status', 'ACTIVE')
        ->update([
            'status' => 'EXPIRED'
        ]);

    // Create new active session
    UserBusinessSession::create([
        'user_id'     => $userId,
        'business_id' => $business->id,
        'status'      => 'ACTIVE',
        'ip_address'  => request()->ip(),
        'user_agent'  => request()->userAgent(),
    ]);

    // Update user and session
    $user->update([
        'active_business_id' => $business->id
    ]);
    session(['active_business_id' => $business->id]);

    return redirect()->back()->with('success', 'Active business switched to ' . $business->business_name);
}
    // Update Data
  public function update(Request $request, $id)
  {
  $request->validate([
  'business_name' => 'required|string|max:255',
  'pan_number' => 'nullable|string|max:10',
  'address' => 'nullable|string',
  'city' => 'nullable|string|max:255',
  'pincode' => 'nullable|string|max:10',
  'state' => 'nullable|string|max:255',
   'district' => 'required|string|max:255',
  'business_constitution' => 'nullable|string|max:255',
  'smtp_email' => 'nullable|email|max:255',
  'smtp_password' => 'nullable|string|max:255',
  'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
  ]);

  $user = Auth::user();
  if ($user->hasRole('Admin') || $user->hasRole('Super Admin')) {
      $business = Business::findOrFail($id);
  } else {
      $business = Business::where('user_id', $user->id)->findOrFail($id);
  }

  $updateData = [
  'business_name' => $request->business_name,
  'pan_number' => $request->pan_number,
  'address' => $request->address,
  'city' => $request->city,
  'pincode' => $request->pincode,
  'state' => $request->state,
    'district' => $request->district,
  'business_constitution' => $request->business_constitution,
  'smtp_email' => $request->smtp_email,
  'smtp_password' => $request->smtp_password,
  ];

  if ($request->hasFile('logo')) {
      $updateData['logo'] = $request->file('logo')->store('business_logos', 'public');
  }

  $business->update($updateData);

  return redirect()
  ->route('business.dashboard')
  ->with('success', 'Business Updated Successfully');
  }

    // Delete Data
    public function destroy($id)
    {
        $user = Auth::user();
        if ($user->hasRole('Admin') || $user->hasRole('Super Admin')) {
            $business = Business::findOrFail($id);
        } else {
            $business = Business::where('user_id', $user->id)->findOrFail($id);
        }

        try {
            DB::beginTransaction();

            $isActiveForCurrentUser = ($user->active_business_id == $business->id || session('active_business_id') == $business->id);

            // 1. Reset active_business_id for any users who have this business active
            User::where('active_business_id', $business->id)->update(['active_business_id' => null]);

            // 2. Clear all active business sessions for this business
            UserBusinessSession::where('business_id', $business->id)->delete();

            // 3. Remove logo file if stored locally
            if ($business->logo && Storage::disk('public')->exists($business->logo)) {
                try {
                    Storage::disk('public')->delete($business->logo);
                } catch (\Exception $e) {}
            }

            // 4. Delete the business
            $business->delete();

            DB::commit();

            // 5. If this was the active business for the current user, reassign or clear
            if ($isActiveForCurrentUser) {
                session()->forget('active_business_id');

                // Try to find the next available business for this user
                $nextBusiness = null;
                if ($user->hasRole('Admin') || $user->hasRole('Super Admin') || $user->id == 1) {
                    $nextBusiness = Business::first();
                } else {
                    $nextBusiness = $user->accessibleBusinesses()->first()
                        ?: ($user->employee && $user->employee->business_id ? Business::find($user->employee->business_id) : null)
                        ?: Business::where('user_id', $user->id)->first();
                }

                if ($nextBusiness) {
                    $user->update(['active_business_id' => $nextBusiness->id]);
                    session(['active_business_id' => $nextBusiness->id]);

                    try {
                        UserBusinessSession::create([
                            'user_id'     => $user->id,
                            'business_id' => $nextBusiness->id,
                            'status'      => 'ACTIVE',
                            'ip_address'  => request()->ip(),
                            'user_agent'  => request()->userAgent(),
                        ]);
                    } catch (\Exception $e) {}

                    return redirect()
                        ->route('business.dashboard')
                        ->with('success', "Business '{$business->business_name}' deleted successfully. Active business switched to '{$nextBusiness->business_name}'.");
                } else {
                    $user->update(['active_business_id' => null]);
                    session()->forget('active_business_id');

                    return redirect()
                        ->route('business.dashboard')
                        ->with('success', "Business '{$business->business_name}' deleted successfully. No other business found.");
                }
            }

            return redirect()
                ->route('business.dashboard')
                ->with('success', "Business '{$business->business_name}' deleted successfully.");

        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            return redirect()
                ->route('business.dashboard')
                ->with('error', 'Cannot delete this business because other records (such as employees, attendance, or financial records) are linked to it.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()
                ->route('business.dashboard')
                ->with('error', 'Failed to delete business: ' . $e->getMessage());
        }
    }
}