<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Models\StaffDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
{
    public function index()
    {
        $staffs = User::with(['role','staffDetail'])
            ->where('user_type', 'staff')
            ->latest()
            ->get();

        return view('admin.staff.index', compact('staffs'));
    }

    public function create()
    {
        $roles = Role::orderBy('name')->get();

        return view('admin.staff.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|max:100',
            'last_name' => 'required|max:100',
            'email' => 'required|email|unique:users,email',
            'mobile_no' => 'required|max:20',
            'role_id' => 'required|exists:roles,id',
            'password' => 'required|min:6',
            'mutual_condition' => 'nullable|string',
        ]);

        $user = User::create([
            'name' => $request->first_name.' '.$request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
           
            'user_type' => 'staff',
            'status' => 'active',
        ]);

        StaffDetail::create([
            'user_id' => $user->id,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'mobile_no' => $request->mobile_no,
            'gender' => $request->gender,
            'dob' => $request->dob,
            'role_id' => $request->role_id,
            'address' => $request->address,
            'city' => $request->city,
            'state' => $request->state,
            'country' => $request->country,
            'pincode' => $request->pincode,
            'joining_date' => $request->joining_date,
            'emergency_contact_name' => $request->emergency_contact_name,
            'emergency_contact_mobile' => $request->emergency_contact_mobile,
            'mutual_condition' => $request->mutual_condition,
        ]);

        return redirect()
            ->route('staff.index')
            ->with('success', 'Staff created successfully.');
    }

    public function edit($id)
    {
        $staff = User::with('staffDetail')->findOrFail($id);

        $roles = Role::orderBy('name')->get();

        return view(
            'admin.staff.edit',
            compact('staff', 'roles')
        );
    }

    public function update(Request $request, $id)
    {
        $staff = User::with('staffDetail')
            ->findOrFail($id);

        $request->validate([
            'first_name' => 'required|max:100',
            'last_name' => 'required|max:100',
            'email' => 'required|email|unique:users,email,'.$staff->id,
            'mobile_no' => 'required|max:20',
            'role_id' => 'required|exists:roles,id',
            'mutual_condition' => 'nullable|string',
        ]);

        $staff->update([
            'name' => $request->first_name.' '.$request->last_name,
            'email' => $request->email,
            
        ]);

        if ($request->filled('password')) {
            $staff->update([
                'password' => Hash::make($request->password)
            ]);
        }

        $staff->staffDetail()->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'role_id' => $request->role_id,
            'mobile_no' => $request->mobile_no,
            'gender' => $request->gender,
            'dob' => $request->dob,
            'address' => $request->address,
            'city' => $request->city,
            'state' => $request->state,
            'country' => $request->country,
            'pincode' => $request->pincode,
            'joining_date' => $request->joining_date,
            'emergency_contact_name' => $request->emergency_contact_name,
            'emergency_contact_mobile' => $request->emergency_contact_mobile,
            'mutual_condition' => $request->mutual_condition,
        ]);

        return redirect()
            ->route('staff.index')
            ->with('success', 'Staff updated successfully.');
    }

    public function destroy($id)
    {
        $staff = User::findOrFail($id);

        $staff->delete();

        return redirect()
            ->route('staff.index')
            ->with('success', 'Staff deleted successfully.');
    }

  public function changeStatus($id)
{
    $staff = User::with('staffDetail')
        ->findOrFail($id);

    $staffDetail = $staff->staffDetail;

    if (!$staffDetail) {
        return back()->with(
            'error',
            'Staff details not found.'
        );
    }

    $staffDetail->status =
        $staffDetail->status == 'active'
            ? 'inactive'
            : 'active';

    $staffDetail->save();

    return back()->with(
        'success',
        'Status updated successfully.'
    );
}

public function show($id)
{
    $staff = User::with([
        'role',
        'staffDetail'
    ])->findOrFail($id);

    return view(
        'admin.staff.show',
        compact('staff')
    );
}


}

