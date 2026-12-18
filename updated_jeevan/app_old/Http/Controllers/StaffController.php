<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Helpers\PermissionHelper;

class StaffController extends Controller
{
    // List all staff
public function index()
{
    $user = auth()->user();
    $company = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name));

    // SUPER ADMIN → all staff
    if (strtolower($user->is_admin) === 'admin') {
        $staffs = User::where('is_admin', 'Staff')->get();
        return view('admin-settings.staff.index', compact('staffs'));
    }

    // BLOOD BANK ADMIN → see only their blood bank
    if (strtolower($user->is_admin) === 'blood_bank' && strtolower($user->role_id) === 'admin') {
        $staffs = User::where('is_admin', 'Staff')
            ->whereRaw("LOWER(REPLACE(blood_bank_name,' ','')) = ?", [$company])
            ->get();
        return view('admin-settings.staff.index', compact('staffs'));
    }

    // STAFF with no DB permission → block
    if (!$user->permission) {
        return view('admin-settings.staff.index', ['staffs' => collect()]);
    }

    // view_all
    if (PermissionHelper::check('blood_bank_staff_view_all')) {
        $staffs = User::where('is_admin','Staff')->get();
        return view('admin-settings.staff.index', compact('staffs'));
    }

    // view_bank
    if (PermissionHelper::check('blood_bank_staff_view_bank')) {
        $staffs = User::where('is_admin','Staff')
            ->whereRaw("LOWER(REPLACE(blood_bank_name,' ','')) = ?", [$company])
            ->get();
        return view('admin-settings.staff.index', compact('staffs'));
    }

    // view_own
    if (PermissionHelper::check('blood_bank_staff_view_own')) {
        $staffs = User::where('id',$user->id)->get();
        return view('admin-settings.staff.index', compact('staffs'));
    }

    return view('admin-settings.staff.index', ['staffs'=>collect()]);
}




    // Show create form

public function create($company)
{
    $user = auth()->user();
    $company = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name));

    // SUPER ADMIN
    if (strtolower($user->is_admin) === 'admin') {
        $roles = Role::with('user')->get();
        return view('admin-settings.staff.create', compact('roles'));
    }

    // BLOOD BANK ADMIN → same bank roles
    if (strtolower($user->is_admin) === 'blood_bank' && strtolower($user->role_id) === 'admin') {
        $roles = Role::with('user')->get()->filter(fn($r)=>
            strtolower(preg_replace('/\s+/', '', $r->user->blood_bank_name ?? '')) === $company
        );
        return view('admin-settings.staff.create', compact('roles'));
    }

    // STAFF — NO DB permission → NO ACCESS
    if (!$user->permission) {
        return view('admin-settings.staff.create', ['roles'=> collect()]);
    }

    // view_all
    if (PermissionHelper::check('blood_bank_staff_view_all')) {
        $roles = Role::with('user')->get();
        return view('admin-settings.staff.create', compact('roles'));
    }

    // view_bank
    if (PermissionHelper::check('blood_bank_staff_view_bank')) {
        $roles = Role::with('user')->get()->filter(fn($r)=>
            strtolower(preg_replace('/\s+/', '', $r->user->blood_bank_name ?? '')) === $company
        );
        return view('admin-settings.staff.create', compact('roles'));
    }

    // view_own
    if (PermissionHelper::check('blood_bank_staff_view_own')) {
        $roles = Role::with('user')->where('user_id',$user->id)->get();
        return view('admin-settings.staff.create', compact('roles'));
    }

    return view('admin-settings.staff.create', ['roles'=>collect()]);
}




    // Store new staff
    public function store(Request $request, $company)
    {
        $request->validate([
            'prefix' => 'required|string',
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'mobile' => 'required|string|max:15',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|confirmed|min:6',
            'role' => 'required|string',
            'profile_pic' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
        ]);

        $user = new User();
        $user->created_by = Auth::id(); // store creator id
        $user->prefix = $request->prefix;
        $user->blood_bank_name = $company;
        $user->name = $request->first_name . ' ' . $request->middle_name . ' ' . $request->last_name;
        $user->mobile = $request->mobile;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->role_id = $request->role;
        $user->is_admin = "Staff";
        
        if ($request->hasFile('profile_pic')) {
            $user->logo = $request->file('profile_pic')->store('profile_pics', 'public');
        }

        $user->save();
        
       \DB::table('audit_logs')->insert([
        'user_name'      => auth()->user()->name ?? 'System',
        'blood_bank_name'=> $company,
        'action'         => 'New Staff Create',
        'created_at'     => now()
    ]);

        return redirect()->route('staff.index', ['company' => $company])->with('success', 'Staff registered successfully!');
    }

    // Show single staff (read-only)
public function show($company,$id) {
    $staff = User::findOrFail($id); 
    return view('admin-settings.staff.show', compact('staff','company'));
    }


public function edit($company, $id)
{
    $user = auth()->user();
    $staff = User::findOrFail($id);

    $companyName = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name));
    $staffBank = strtolower(preg_replace('/\s+/', '', $staff->blood_bank_name));

    // SUPER ADMIN
    if (strtolower($user->is_admin) === 'admin') {
        $roles = Role::with('user')->get();
        return view('admin-settings.staff.edit', compact('staff','company','roles'));
    }

    // BLOOD BANK ADMIN
    if (strtolower($user->is_admin) === 'blood_bank' && strtolower($user->role_id)==='admin') {
        if ($companyName !== $staffBank) abort(403);

        $roles = Role::with('user')->get()->filter(fn($r)=>
            strtolower(preg_replace('/\s+/', '', $r->user->blood_bank_name ?? '')) === $companyName
        );

        return view('admin-settings.staff.edit', compact('staff','company','roles'));
    }

    // STAFF without permission entry
    if (!$user->permission) abort(403);

    // edit_own OR view_own
    if (PermissionHelper::check('blood_bank_staff_edit_own') ||
        PermissionHelper::check('blood_bank_staff_view_own'))
    {
        if ($staff->id != $user->id) abort(403);

        $roles = Role::with('user')->where('user_id',$user->id)->get();
        return view('admin-settings.staff.edit', compact('staff','company','roles'));
    }

    // edit_bank OR view_bank
    if (PermissionHelper::check('blood_bank_staff_edit_bank') ||
        PermissionHelper::check('blood_bank_staff_view_bank'))
    {
        if ($companyName !== $staffBank) abort(403);

        $roles = Role::with('user')->get()->filter(fn($r)=>
            strtolower(preg_replace('/\s+/', '', $r->user->blood_bank_name ?? '')) === $companyName
        );

        return view('admin-settings.staff.edit', compact('staff','company','roles'));
    }

    // edit_all OR view_all
    if (PermissionHelper::check('blood_bank_staff_edit_all') ||
        PermissionHelper::check('blood_bank_staff_view_all'))
    {
        $roles = Role::with('user')->get();
        return view('admin-settings.staff.edit', compact('staff','company','roles'));
    }

    abort(403);
}




    // Update staff
    public function update( $company ,Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'prefix' => 'required|string',
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'mobile' => 'required|string|max:15',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|confirmed|min:6',
            'role' => 'required|string',
            'profile_pic' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
        ]);

        $user->prefix = $request->prefix;
        $user->created_by = Auth::id();
        $user->blood_bank_name = $company;
        $user->name = $request->first_name . ' ' . $request->middle_name . ' ' . $request->last_name;
        $user->mobile = $request->mobile;
        $user->email = $request->email;
        $user->role_id = $request->role;
        $user->is_admin = "Staff";
        if ($request->password) {
            $user->password = Hash::make($request->password);
        }

        if ($request->hasFile('profile_pic')) {
            $user->logo = $request->file('profile_pic')->store('profile_pics', 'public');
        }

        $user->save();
        
               \DB::table('audit_logs')->insert([
        'user_name'      => auth()->user()->name ?? 'System',
        'blood_bank_name'=> $company,
        'action'         => 'Staff Update',
        'created_at'     => now()
    ]);


        return redirect()->route('staff.index', ['company' => $company])->with('success', 'Staff updated successfully!');
    }

    // Delete staff
    public function destroy($company,$id)
    {
        $user = User::findOrFail($id);
        $user->delete();
               \DB::table('audit_logs')->insert([
        'user_name'      => auth()->user()->name ?? 'System',
        'blood_bank_name'=> $company,
        'action'         => ' Staff Delete',
        'created_at'     => now()
    ]);


        return redirect()->route('staff.index', ['company' => $company])->with('success', 'Staff deleted successfully!');
    }
}
