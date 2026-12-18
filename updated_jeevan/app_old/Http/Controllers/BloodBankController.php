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
        'donor_id_prefix'          => ['required', 'regex:/^[A-Za-z]+$/', 'max:10'],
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
        'patient_id_prefix' => $request->patient_id_prefix,
        'donor_id_prefix'   => $request->donor_id_prefix,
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

    $request->validate([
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
        'patient_id_prefix' => ['required', 'regex:/^[A-Za-z]+$/', 'max:10'],
        'donor_id_prefix'   => ['required', 'regex:/^[A-Za-z]+$/', 'max:10'],
    ]);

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
        'patient_id_prefix' => $request->patient_id_prefix,
        'donor_id_prefix'   => $request->donor_id_prefix,
    ];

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
        $bloodBank->delete();
        
            \DB::table('audit_logs')->insert([
        'user_name'      => auth()->user()->name ?? 'System',
        'blood_bank_name'=> $company,
        'action'         => 'Blood Bank Deleted',
        'created_at'     => now()
    ]);


        return redirect()
            ->route('blood-banks.index', ['company' => $company])
            ->with('success', 'Blood Bank Deleted Successfully!');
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

            /* ================= USERS ================= */
            $userIds = in_array('users', $hasBBName)
                ? DB::table('users')->whereRaw(
                    "REPLACE(REPLACE(LOWER(blood_bank_name),' ',''),'_','') = ?",
                    [$bbName]
                  )->pluck('id')->toArray()
                : [];

            foreach (['roles','staff_documents','new_qc_reports'] as $t) {
                if ($userIds && in_array($t, $hasUserId)) {
                    DB::table($t)->whereIn('user_id', $userIds)->delete();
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
                'component_testing_prices',
                'consumables_stocks',
                'consumable_issues',
                'coupons',
                'products',
                'permissions',
                'organisers',
                'hospitals',
                'loan_masters',
                'qc_reports',
                'blood_bank_tests',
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
            
        });

        return back()->with('success', 'Blood bank data cleaned successfully');
    }

    private function normalize(string $v): string
    {
        return strtolower(str_replace([' ', '_'], '', $v));
    }

}
