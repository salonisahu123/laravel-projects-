<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Helpers\PermissionHelper;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class BloodBankController extends Controller
{
    // public function index($company)
    // {
    //     $bloodBanks = User::orderBy('id','desc')
    //         ->where('is_admin','Blood_Bank')
    //         ->paginate(10);

    //     return view('admin-settings.administrator.index', compact('bloodBanks', 'company'));
    // } 
    public function index($company)
{
    $user = Auth::user();

    // ---------------------------------------------
    // PERMISSION RESOLUTION
    // ---------------------------------------------

    $scope = PermissionHelper::check('blood_bank_m_view_all') ? 'all'
        : (PermissionHelper::check('blood_bank_m_view_bank') ? 'bank'
        : (PermissionHelper::check('blood_bank_m_view_own') ? 'own' : 'none'));

    $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name));

    // ---------------------------------------------
    // QUERY (OLD LOGIC PRESERVED)
    // ---------------------------------------------

    $bloodBanks = User::where('is_admin', 'Blood_Bank')
        ->when($scope === 'bank', function ($q) use ($userBank) {
            $q->whereRaw(
                "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
                [$userBank]
            );
        })
        ->when($scope === 'own', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })
        ->when($scope === 'none', function ($q) {
            $q->whereRaw('1 = 0'); // ❌ No permission → no data
        })
        ->orderBy('id', 'desc')
        ->paginate(10);

    return view('admin-settings.administrator.index', compact('bloodBanks', 'company'));
}


    public function create($company)
    {
        return view('admin-settings.administrator.create', compact('company'));
    }

    // public function store(Request $request, $company)
    // {
    //                   $request->validate([
    //                 'blood_bank_name'          => 'required|string|max:255',
    //                 'authorize_person'         => 'required|string|max:255',
    //                 'mobile'                   => 'required|digits:10',
    //                 'email'                    => 'required|email|unique:users,email',
    //                 'licence_no'               => 'required|string|max:255|unique:users,licence_no',
    //                 'licence_expiry'           => 'required|date',
    //                 'role'                     => 'required|string',
    //                 'password'                 => 'required|string|min:6|confirmed',
    //                 'logo'                     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    //                 'prefix'                   => 'nullable|string|max:10',
    //                 'medical_officer_incharge' => 'required|string|max:255',
    //                 'patient_id_prefix'        => ['required', 'regex:/^[A-Za-z]+$/', 'max:10'],
    //                 'donor_id_prefix'          => ['required', 'regex:/^[A-Za-z]+$/', 'max:10'],
    //             ]);


    //     $logoPath = null;
    //     if ($request->hasFile('logo')) {
    //         $logoPath = $request->file('logo')->store('profile_pics', 'public');
    //     }

    //     User::create([
    //         'name'             => $request->blood_bank_name,
    //         'blood_bank_name'  => $request->blood_bank_name,
    //         'prefix'           => $request->prefix,
    //         'authorize_person' => $request->authorize_person,
    //         'mobile'           => $request->mobile,
    //         'email'            => $request->email,
    //         'licence_no'       => $request->licence_no,
    //         'licence_expiry'   => $request->licence_expiry,
    //         'address'   => $request->address,
    //         'role_id'          => $request->role,
    //         'is_admin'         => "Blood_Bank",
    //         'logo'             => $logoPath,
    //         'password'         => Hash::make($request->password),
    //          'medical_officer_incharge'       => $request->medical_officer_incharge,
    //         'patient_id_prefix'   => $request->patient_id_prefix,
    //         'donor_id_prefix'          => $request->donor_id_prefix,
    //     ]);

    // \DB::table('audit_logs')->insert([
    //     'user_name'      => auth()->user()->name ?? 'System',
    //     'blood_bank_name'=> $company,
    //     'action'         => 'Blood Bank Created',
    //     'created_at'     => now()
    // ]);

    //     return redirect()
    //         ->route('blood-banks.index', ['company' => $company])
    //         ->with('success', 'Blood Bank Registered Successfully!');
    // }
    public function store(Request $request, $company)
{
    $request->validate([
        'blood_bank_name'          => 'required|string|max:255',
        'authorize_person'         => 'required|string|max:255',
        'mobile'                   => 'required|digits:10',
        'email'                    => 'required|email|unique:users,email',
        'licence_no'               => 'required|string|max:255|unique:users,licence_no',
        'licence_expiry'           => 'required|date',
        'role'                     => 'required|string',
        'password'                 => 'required|string|min:6|confirmed',
        'logo'                     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'prefix'                   => 'nullable|string|max:10',
        'medical_officer_incharge' => 'required|string|max:255',
        'patient_id_prefix'        => ['required', 'regex:/^[A-Za-z]+$/', 'max:10'],
        'patient_start_number'     => 'nullable|integer|min:1',
        'donor_id_prefix'          => ['required', 'regex:/^[A-Za-z]+$/', 'max:10'],
        'donor_start_number'       => 'nullable|integer|min:1',
        'inhouse_prefix'           => 'nullable|string|max:5',
        'camp_prefix'              => 'nullable|string|max:5',
        'apheresis_prefix'         => 'nullable|string|max:5',
        'import_prefix'            => 'nullable|string|max:5',
        'apheresis_independent_sequence' => 'nullable|in:0,1',
        'apheresis_start_number'   => 'nullable|integer|min:1',
    ]);

    $logoPath = null;

    if ($request->hasFile('logo')) {
        $file = $request->file('logo');
        $fileName = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
        $file->move(public_path('profile_pics'), $fileName);
        $logoPath = 'profile_pics/'.$fileName;
    }

    User::create([
        'name'             => $request->blood_bank_name,
        'blood_bank_name'  => $request->blood_bank_name,
        'prefix'           => $request->prefix,
        'authorize_person' => $request->authorize_person,
        'mobile'           => $request->mobile,
        'email'            => $request->email,
        'licence_no'       => $request->licence_no,
        'licence_expiry'   => $request->licence_expiry,
        'address'          => $request->address,
        'role_id'          => $request->role,
        'is_admin'         => 'Blood_Bank',
        'logo'             => $logoPath,
        'password'         => Hash::make($request->password),
        'medical_officer_incharge' => $request->medical_officer_incharge,
        'patient_id_prefix'    => strtoupper(trim($request->patient_id_prefix)),
        'patient_start_number' => $request->filled('patient_start_number') ? (int) $request->patient_start_number : 1,
        'donor_id_prefix'      => strtoupper(trim($request->donor_id_prefix)),
        'donor_start_number'   => $request->filled('donor_start_number') ? (int) $request->donor_start_number : 1,
        'inhouse_prefix'       => $request->filled('inhouse_prefix') ? strtoupper(trim($request->inhouse_prefix)) : null,
        'camp_prefix'          => $request->filled('camp_prefix') ? strtoupper(trim($request->camp_prefix)) : 'C',
        'apheresis_prefix'     => $request->filled('apheresis_prefix') ? strtoupper(trim($request->apheresis_prefix)) : 'A',
        'import_prefix'        => $request->filled('import_prefix') ? strtoupper(trim($request->import_prefix)) : 'L',
        'apheresis_independent_sequence' => $request->has('apheresis_independent_sequence') ? (int) $request->apheresis_independent_sequence : 0,
        'apheresis_start_number' => $request->filled('apheresis_start_number') ? (int) $request->apheresis_start_number : 1,
    ]);

    return redirect()
        ->route('blood-banks.index', ['company' => $company])
        ->with('success', 'Blood Bank Registered Successfully!');
}


    public function show($company, $id)
    {
        $bloodBank = User::findOrFail($id);
        return view('admin-settings.administrator.show', compact('bloodBank', 'company'));
    }

    public function edit($company, $id)
    {
        $bloodBank = User::findOrFail($id);
        return view('admin-settings.administrator.edit', compact('bloodBank','company'));
    }

//     public function update(Request $request, $company, $id)

//     {
      
//         $bloodBank = User::findOrFail($id);

//         $request->validate([
//             'blood_bank_name'   => 'required|string|max:255',
//             'authorize_person'  => 'required|string|max:255',
//             'mobile'            => 'required|digits:10',
//             'email'             => 'required|email|unique:users,email,' . $bloodBank->id,
//             'licence_no'        => 'required|string|max:255|unique:users,licence_no,' . $bloodBank->id,
//             'licence_expiry'    => 'required|date',
//             'role'              => 'required|string',
//             'logo'              => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
//             'prefix'            => 'nullable',
//             'medical_officer_incharge' => 'required|string|max:255',
//             'patient_id_prefix'        => ['required', 'regex:/^[A-Za-z]+$/', 'max:10'],
//             'donor_id_prefix'          => ['required', 'regex:/^[A-Za-z]+$/', 'max:10'],
//         ]);

// $logoPath = $bloodBank->logo;

// if ($request->hasFile('logo')) {
//     $logoPath = $request->file('logo')->store('profile_pics', 'public');
// }


//         $updateData =[
//             'name'             => $request->blood_bank_name,
//             'blood_bank_name'  => $request->blood_bank_name,
//             'prefix'           => $request->prefix,
//             'authorize_person' => $request->authorize_person,
//             'mobile'           => $request->mobile,
//              'address'   => $request->address,
//             'email'            => $request->email,
//             'licence_no'       => $request->licence_no,
//             'licence_expiry'   => $request->licence_expiry,
//             'role_id'          => $request->role,
//             'is_admin'         => "Blood_Bank",
//             'logo'             => $logoPath,
//             'medical_officer_incharge'       => $request->medical_officer_incharge,
//             'patient_id_prefix'   => $request->patient_id_prefix,
//             'donor_id_prefix'          => $request->donor_id_prefix,
              
//         ];
        
//          if ($request->filled('password')) {
//         $updateData['password'] = Hash::make($request->password);
//     }
//      /* ---------------- Save ---------------- */
//     $bloodBank->update($updateData);
        
//             \DB::table('audit_logs')->insert([
//         'user_name'      => auth()->user()->name ?? 'System',
//         'blood_bank_name'=> $company,
//         'action'         => 'Blood Bank Updated',
//         'created_at'     => now()
//     ]);


//         return redirect()
//             ->route('blood-banks.index', ['company' => $company])
//             ->with('success', 'Blood Bank Updated Successfully!');
//     }
public function update(Request $request, $company, $id)
{
    $bloodBank = User::findOrFail($id);

    $hasPatientPrefix = !empty($bloodBank->patient_id_prefix);
    $hasDonorPrefix   = !empty($bloodBank->donor_id_prefix);

    $validationRules = [
        'blood_bank_name'   => 'required|string|max:255',
        'authorize_person'  => 'required|string|max:255',
        'mobile'            => 'required|digits:10',
        'email'             => 'required|email|unique:users,email,' . $bloodBank->id,
        'licence_no'        => 'required|string|max:255|unique:users,licence_no,' . $bloodBank->id,
        'licence_expiry'    => 'required|date',
        'role'              => 'required|string',
        'logo'              => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'prefix'            => 'nullable',
        'medical_officer_incharge' => 'required|string|max:255',
        'inhouse_prefix'           => 'nullable|string|max:5',
        'camp_prefix'              => 'nullable|string|max:5',
        'apheresis_prefix'         => 'nullable|string|max:5',
        'import_prefix'            => 'nullable|string|max:5',
        'apheresis_independent_sequence' => 'nullable|in:0,1',
        'apheresis_start_number'   => 'nullable|integer|min:1',
    ];

    if (!$hasPatientPrefix) {
        $validationRules['patient_id_prefix']    = ['required', 'regex:/^[A-Za-z]+$/', 'max:10'];
        $validationRules['patient_start_number'] = 'nullable|integer|min:1';
    }

    if (!$hasDonorPrefix) {
        $validationRules['donor_id_prefix']    = ['required', 'regex:/^[A-Za-z]+$/', 'max:10'];
        $validationRules['donor_start_number'] = 'nullable|integer|min:1';
    }

    $request->validate($validationRules);

    $logoPath = $bloodBank->logo;

    if ($request->hasFile('logo')) {

        // 🔥 delete old logo
        if ($logoPath && file_exists(public_path($logoPath))) {
            unlink(public_path($logoPath));
        }

        $file = $request->file('logo');
        $fileName = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
        $file->move(public_path('profile_pics'), $fileName);
        $logoPath = 'profile_pics/'.$fileName;
    }

    $updateData = [
        'name'             => $request->blood_bank_name,
        'blood_bank_name'  => $request->blood_bank_name,
        'prefix'           => $request->prefix,
        'authorize_person' => $request->authorize_person,
        'mobile'           => $request->mobile,
        'address'          => $request->address,
        'email'            => $request->email,
        'licence_no'       => $request->licence_no,
        'licence_expiry'   => $request->licence_expiry,
        'role_id'          => $request->role,
        'is_admin'         => 'Blood_Bank',
        'logo'             => $logoPath,
        'medical_officer_incharge' => $request->medical_officer_incharge,
        'inhouse_prefix'           => $request->filled('inhouse_prefix') ? strtoupper(trim($request->inhouse_prefix)) : null,
        'camp_prefix'              => $request->filled('camp_prefix') ? strtoupper(trim($request->camp_prefix)) : 'C',
        'apheresis_prefix'         => $request->filled('apheresis_prefix') ? strtoupper(trim($request->apheresis_prefix)) : 'A',
        'import_prefix'            => $request->filled('import_prefix') ? strtoupper(trim($request->import_prefix)) : 'L',
        'apheresis_independent_sequence' => $request->has('apheresis_independent_sequence') ? (int) $request->apheresis_independent_sequence : 0,
        'apheresis_start_number'   => $request->filled('apheresis_start_number') ? (int) $request->apheresis_start_number : 1,
    ];

    // Prefix and start serial number can only be set ONCE. If already set, do not allow edits.
    if (!$hasPatientPrefix && $request->filled('patient_id_prefix')) {
        $updateData['patient_id_prefix']    = strtoupper(trim($request->patient_id_prefix));
        $updateData['patient_start_number'] = $request->filled('patient_start_number') ? (int) $request->patient_start_number : 1;
    }

    if (!$hasDonorPrefix && $request->filled('donor_id_prefix')) {
        $updateData['donor_id_prefix']    = strtoupper(trim($request->donor_id_prefix));
        $updateData['donor_start_number'] = $request->filled('donor_start_number') ? (int) $request->donor_start_number : 1;
    }

    if ($request->filled('password')) {
        $updateData['password'] = Hash::make($request->password);
    }

    $bloodBank->update($updateData);

    return redirect()
        ->route('blood-banks.index', ['company' => $company])
        ->with('success', 'Blood Bank Updated Successfully!');
}


    public function destroy($company, $id)
    {
        $bloodBank = User::findOrFail($id);
        
        $bbId   = $bloodBank->id;
        $bbName = $this->normalize($bloodBank->blood_bank_name ?? $company);
        $db     = DB::getDatabaseName();

        DB::transaction(function () use ($bbId, $bbName, $db, $bloodBank, $company) {
            Schema::disableForeignKeyConstraints();
            try {
                // Helper: Get all tables containing a specific column
            $tablesWith = fn ($col) =>
                DB::table('information_schema.columns')
                  ->where('table_schema', $db)
                  ->where('column_name', $col)
                  ->pluck('table_name')
                  ->toArray();

            $hasBBName = $tablesWith('blood_bank_name');
            $hasBBId   = $tablesWith('blood_bank_id');
            $hasUserId = $tablesWith('user_id');
            $hasDonorId = $tablesWith('donor_id');
            $hasPatientId = $tablesWith('patient_id');
            $hasCampId = $tablesWith('camp_id');
            $hasCampDutyId = $tablesWith('camp_duty_id');
            $hasFractionationId = $tablesWith('fractionation_id');
            
            // 1. Gather all core entity IDs related to this Blood Bank
            $userIds = in_array('users', $hasBBName) ? DB::table('users')->whereRaw("REPLACE(REPLACE(LOWER(blood_bank_name),' ',''),'_','') = ?", [$bbName])->pluck('id')->toArray() : [];
            $donorIds = in_array('donors', $hasBBName) ? DB::table('donors')->whereRaw("REPLACE(REPLACE(LOWER(blood_bank_name),' ',''),'_','') = ?", [$bbName])->pluck('id')->toArray() : [];
            $patientIds = in_array('patients', $hasBBName) ? DB::table('patients')->whereRaw("REPLACE(REPLACE(LOWER(blood_bank_name),' ',''),'_','') = ?", [$bbName])->pluck('id')->toArray() : [];
            $campIds = in_array('camps', $hasBBName) ? DB::table('camps')->whereRaw("REPLACE(REPLACE(LOWER(blood_bank_name),' ',''),'_','') = ?", [$bbName])->pluck('id')->toArray() : [];
            $fractionationIds = in_array('allocate_for_fractionations', $hasBBName) ? DB::table('allocate_for_fractionations')->whereRaw("REPLACE(REPLACE(LOWER(blood_bank_name),' ',''),'_','') = ?", [$bbName])->pluck('id')->toArray() : [];
            
            $campDutyIds = [];
            if (!empty($campIds) && in_array('camp_duties', $hasCampId)) {
                $campDutyIds = DB::table('camp_duties')->whereIn('camp_id', $campIds)->pluck('id')->toArray();
            }

            // 2. Cascading Deletion (Deepest Child Entities First)
            
            // Delete records by camp_duty_id
            if (!empty($campDutyIds)) {
                foreach ($hasCampDutyId as $t) {
                    DB::table($t)->whereIn('camp_duty_id', $campDutyIds)->delete();
                }
            }
            
            // Delete records by camp_id
            if (!empty($campIds)) {
                foreach ($hasCampId as $t) {
                    if ($t !== 'camps') {
                        DB::table($t)->whereIn('camp_id', $campIds)->delete();
                    }
                }
            }
            
            // Delete records by fractionation_id
            if (!empty($fractionationIds)) {
                foreach ($hasFractionationId as $t) {
                    DB::table($t)->whereIn('fractionation_id', $fractionationIds)->delete();
                }
            }
            
            // Delete records by donor_id
            if (!empty($donorIds)) {
                foreach ($hasDonorId as $t) {
                    if ($t !== 'donors') {
                        DB::table($t)->whereIn('donor_id', $donorIds)->delete();
                    }
                }
            }
            
            // Delete records by patient_id
            if (!empty($patientIds)) {
                foreach ($hasPatientId as $t) {
                    if ($t !== 'patients') {
                        DB::table($t)->whereIn('patient_id', $patientIds)->delete();
                    }
                }
            }
            
            // Delete records by user_id (Staff Data)
            if (!empty($userIds)) {
                foreach ($hasUserId as $t) {
                    if ($t !== 'users') { // Prevent deleting users directly here
                        DB::table($t)->whereIn('user_id', $userIds)->delete();
                    }
                }
            }
            
            // Delete records by blood_bank_id
            foreach ($hasBBId as $t) {
                DB::table($t)->where('blood_bank_id', $bbId)->delete();
            }
            
            // Delete records by blood_bank_name
            foreach ($hasBBName as $t) {
                if (!in_array($t, ['users', 'donors', 'patients', 'camps', 'allocate_for_fractionations'])) { 
                    // These core tables are deleted specifically at the end
                    DB::table($t)->whereRaw("REPLACE(REPLACE(LOWER(blood_bank_name),' ',''),'_','') = ?", [$bbName])->delete();
                }
            }
            
            // 3. Delete Main Core Entities
            if (!empty($campIds)) DB::table('camps')->whereIn('id', $campIds)->delete();
            if (!empty($fractionationIds)) DB::table('allocate_for_fractionations')->whereIn('id', $fractionationIds)->delete();
            if (!empty($donorIds)) DB::table('donors')->whereIn('id', $donorIds)->delete();
            if (!empty($patientIds)) DB::table('patients')->whereIn('id', $patientIds)->delete();
            
            // Finally delete Staff and Blood Bank User
            if (!empty($userIds)) {
                DB::table('users')->whereIn('id', $userIds)->delete();
            } else {
                $bloodBank->delete();
            }

            // Insert new audit log (since old ones were deleted dynamically)
            DB::table('audit_logs')->insert([
                'user_name'      => auth()->check() ? auth()->user()->name : 'System',
                'blood_bank_name'=> $company,
                'action'         => 'Blood Bank Deleted & Data Cleaned (Fully Dynamic)',
                'created_at'     => now()
            ]);
            } finally {
                Schema::enableForeignKeyConstraints();
            }
        });

        return redirect()
            ->route('blood-banks.index', ['company' => $company])
            ->with('success', 'Blood Bank & Related Data Deleted Successfully!');
    }
    
  public function cleanup(Request $request,$company)
    {
        $request->validate([
            'blood_bank_id'   => 'required|integer',
            'blood_bank_name' => 'required|string',
        ]);

        $bbId   = $request->blood_bank_id;
        $bbName = $this->normalize($request->blood_bank_name);
        $db     = DB::getDatabaseName();

        DB::transaction(function () use ($bbId, $bbName, $db) {
            Schema::disableForeignKeyConstraints();
            try {
                // Helper: tables having column
            $tablesWith = fn ($col) =>
                DB::table('information_schema.columns')
                  ->where('table_schema', $db)
                  ->where('column_name', $col)
                  ->pluck('table_name')
                  ->toArray();

            $hasBBName = $tablesWith('blood_bank_name');
            $hasBBId   = $tablesWith('blood_bank_id');
            $hasUserId = $tablesWith('user_id');

            /* ================= USERS & ROLES ================= */
            $userIds = in_array('users', $hasBBName)
                ? DB::table('users')->whereRaw(
                    "REPLACE(REPLACE(LOWER(blood_bank_name),' ',''),'_','') = ?",
                    [$bbName]
                  )->pluck('id')->toArray()
                : [];

            if (!empty($userIds)) {
                // Keep staff documents, roles, permissions, and users intact.
                // We only delete specific non-admin data if necessary, but as per request,
                // admin setting modules data (staff, roles, permissions) should NOT be removed.
                
                if (in_array('new_qc_reports', $hasUserId)) {
                    DB::table('new_qc_reports')->whereIn('user_id', $userIds)->delete();
                }
            }

            /* ================= AUDIT LOGS ================= */
            if (in_array('audit_logs', $hasBBName)) {
                DB::table('audit_logs')->whereRaw(
                    "REPLACE(REPLACE(LOWER(blood_bank_name),' ',''),'_','') = ?",
                    [$bbName]
                )->delete();
            }

            /* ================= FRACTIONATION ================= */
            if (in_array('allocate_for_fractionations', $hasBBName)) {
                $ids = DB::table('allocate_for_fractionations')->whereRaw(
                    "REPLACE(REPLACE(LOWER(blood_bank_name),' ',''),'_','') = ?",
                    [$bbName]
                )->pluck('id')->toArray();

                DB::table('allocate_for_fractionation_bags')->whereIn('fractionation_id', $ids)->delete();
                DB::table('allocate_for_fractionations')->whereIn('id', $ids)->delete();
            }

            /* ================= CAMPS ================= */
            if (in_array('camps', $hasBBName)) {
                $campIds = DB::table('camps')->whereRaw(
                    "REPLACE(REPLACE(LOWER(blood_bank_name),' ',''),'_','') = ?",
                    [$bbName]
                )->pluck('id')->toArray();

                DB::table('camp_duty_persons')->whereIn('camp_duty_id',
                    DB::table('camp_duties')->whereIn('camp_id', $campIds)->pluck('id')
                )->delete();

                DB::table('camp_duties')->whereIn('camp_id', $campIds)->delete();
                DB::table('camp_checklists')
    ->whereRaw(
        "REPLACE(REPLACE(LOWER(blood_bank_name),' ',''),'_','') = ?",
        [$bbName]
    )
    ->delete();

                DB::table('camps')->whereIn('id', $campIds)->delete();
            }

            /* ================= DONORS ================= */
            if (in_array('donors', $hasBBName)) {
                $donorIds = DB::table('donors')->whereRaw(
                    "REPLACE(REPLACE(LOWER(blood_bank_name),' ',''),'_','') = ?",
                    [$bbName]
                )->pluck('id')->toArray();

                foreach ([
                 
                    'donor_journeys'
                   
                ] as $t) {
                    DB::table($t)->whereIn('donor_id', $donorIds)->delete();
                }

                DB::table('donors')->whereIn('id', $donorIds)->delete();
            }

            /* ================= PATIENTS ================= */
            if (in_array('patients', $hasBBName)) {
                $patientIds = DB::table('patients')->whereRaw(
                    "REPLACE(REPLACE(LOWER(blood_bank_name),' ',''),'_','') = ?",
                    [$bbName]
                )->pluck('id')->toArray();

                foreach ([
                    'patient_journeys'
                ] as $t) {
                    DB::table($t)->whereIn('patient_id', $patientIds)->delete();
                }

                DB::table('patients')->whereIn('id', $patientIds)->delete();
            }

            /* ================= BY blood_bank_name ================= */
            foreach ([
                'component_discard_registers',
                'consumables_stocks',
                'consumable_issues',
                'coupons',
                'products',
                'organisers',
                'hospitals',
                'loan_masters',
                'qc_reports',
                'blood_group_results',
                'blood_group_bag_sub_components'
            ] as $t) {
                if (in_array($t, $hasBBName)) {
                    DB::table($t)->whereRaw(
                        "REPLACE(REPLACE(LOWER(blood_bank_name),' ',''),'_','') = ?",
                        [$bbName]
                    )->delete();
                }
            }

            /* ================= BY blood_bank_id ================= */
            foreach (['calibrations','government_approvals'] as $t) {
                if (in_array($t, $hasBBId)) {
                    DB::table($t)->where('blood_bank_id', $bbId)->delete();
                }
            }

            /* ================= FINAL USERS ================= */
            
            } finally {
                Schema::enableForeignKeyConstraints();
            }
        });

        return back()->with('success', 'Blood bank data cleaned successfully');
    }

    private function normalize(string $v): string
    {
        return strtolower(str_replace([' ', '_'], '', $v));
    }

}
