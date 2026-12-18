<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Hospital;
use App\Models\PatientComponent;
use App\Models\PatientDiseaseRegistration;
use App\Models\Coupon;
use Carbon\Carbon;
use DB;
use App\Helpers\PermissionHelper;
   use Illuminate\Validation\Rule;
class PatientController extends Controller
{
    // List all patients for a company
// public function index($company)
// {
//     $user = auth()->user();

//     $userBank = strtolower(str_replace(' ', '', $user->blood_bank_name));
//     $companyNorm = strtolower(str_replace(' ', '', $company));

//     // SUPER ADMIN → view all
//     if (strtolower($user->is_admin) === 'admin') {
//         $patients = Patient::where('status','active')->orderBy('id','desc')->get();
//         return view('patient.index', compact('patients','company'));
//     }

//     // BLOOD BANK ADMIN
//     if (strtolower($user->is_admin)==='blood_bank' && strtolower($user->role_id)==='admin') {
//         $patients = Patient::where('status','active')
//             ->whereRaw("LOWER(REPLACE(blood_bank_name,' ','')) = ?", [$userBank])
//             ->orderBy('id','desc')->get();
//         return view('patient.index', compact('patients','company'));
//     }

//     // STAFF but no permission row → block
//     if (!$user->permission) {
//         return view('patient.index', ['patients' => collect(), 'company' => $company]);
//     }

//     // STAFF → VIEW ALL
//     if (PermissionHelper::check('patient_view_all')) {
//         $patients = Patient::where('status','active')->orderBy('id','desc')->get();
//         return view('patient.index', compact('patients','company'));
//     }

//     // STAFF → VIEW BANK
//     if (PermissionHelper::check('patient_view_bank')) {
//         $patients = Patient::where('status','active')
//             ->whereRaw("LOWER(REPLACE(blood_bank_name,' ','')) = ?", [$userBank])
//             ->orderBy('id','desc')->get();

//         return view('patient.index', compact('patients','company'));
//     }

//     // STAFF → VIEW OWN (only patients he created)
//     if (PermissionHelper::check('patient_view_own')) {
//         $patients = Patient::where('status','active')
//             ->where('user_id',$user->id)
//             ->orderBy('id','desc')->get();

//         return view('patient.index', compact('patients','company'));
//     }

//     // NO ACCESS
//     return view('patient.index', ['patients'=>collect(),'company'=>$company]);
// }

public function index($company)
{
    $user = auth()->user();

    $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name ?? ''));
    $company  = strtolower(preg_replace('/\s+/', '', $company));

    $isSuperAdmin = strtolower($user->is_admin) === 'admin';
    $isRoleAdmin  = strtolower($user->role_id) === 'admin';

    /**
     * -------------------------------------------------
     * 🔐 SCOPE RESOLUTION
     * -------------------------------------------------
     */
    if ($isSuperAdmin) {
        $scope = 'all';

    } elseif ($isRoleAdmin) {
        // Blood bank admin
        $scope = 'bank';

    } elseif (PermissionHelper::check('patient_view_all')) {
        $scope = 'all';

    } elseif (PermissionHelper::check('patient_view_bank')) {
        $scope = 'bank';

    } elseif (PermissionHelper::check('patient_view_own')) {
        $scope = 'own';

    } else {
        $scope = 'none';
    }

    /**
     * -------------------------------------------------
     * 📋 PATIENT QUERY
     * -------------------------------------------------
     */
    $patients = Patient::where('status', 'active')
        ->when($scope === 'bank', fn($q) =>
            $q->whereRaw(
                "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
                [$userBank]
            )
        )
        ->when($scope === 'own', fn($q) =>
            $q->where('user_id', $user->id)
        )
        ->when($scope === 'none', fn($q) =>
            $q->whereRaw('1 = 0') // return empty
        )
        ->orderBy('id', 'desc')
        ->get();

    /**
     * -------------------------------------------------
     * VIEW
     * -------------------------------------------------
     */
    return view('patient.index', compact('patients', 'company'));
}


    // Show create patient form
 // Show create patient form
public function create($company)
{
    $year = Carbon::now()->format('y'); // e.g. 25 for 2025

    // Get blood bank prefix
    $getBloodBank = User::whereRaw("
        LOWER(REPLACE(blood_bank_name, ' ', '')) = ?
    ", [ strtolower(str_replace(' ', '', $company)) ])
    ->select('patient_id_prefix')
    ->first();

    $prefix = $getBloodBank->patient_id_prefix ?? 'PVB';

    // Find last unique no for THIS blood bank + THIS year
    $last = DB::table('patients')
        ->where('blood_bank_name', $company)      // ← IMPORTANT
        ->whereYear('created_at', Carbon::now()->year)
        ->orderByDesc('id')
        ->first();

    if ($last) {
        $lastNumber = (int) substr($last->unique_no, -4);
        $nextNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
    } else {
        $nextNumber = '0001'; // reset for new blood bank
    }

    $uniqueNo = "{$prefix}{$year}-R{$nextNumber}";

    // Other data
    $hospitals = Hospital::where('blood_bank_name',$company)->get();
    $patientDiseases = PatientDiseaseRegistration::all(); 
    // $componentPrices = DB::table('component_testing_prices')->where('type','Component')->pluck('price', 'name');
    // $testingPrices = DB::table('component_testing_prices')->where('type','Testing')->pluck('price', 'name');

     $priceQuery = DB::table('component_testing_prices')
        ->whereRaw(
            "LOWER(REPLACE(blood_bank_name, ' ', '')) = ?",
            [$company]
        );

    $componentPrices = (clone $priceQuery)
        ->whereRaw("LOWER(type) = 'component'")
        ->pluck('price', 'name');

    $testingPrices = (clone $priceQuery)
        ->whereRaw("LOWER(type) = 'testing'")
        ->pluck('price', 'name');

    return view('patient.create', compact(
        'uniqueNo', 'company', 'hospitals', 'patientDiseases', 
        'componentPrices', 'testingPrices'
    ));
}

    // Store new patient
 public function store(Request $request, $company)
{
 $validated = $request->validate([
    'unique_no' => 'required|unique:patients,unique_no',
    'request_type' => 'required',
    'prefix' => 'required',
    'first_name' => ['required', 'regex:/^[A-Za-z\s]+$/'],
    'surname' => ['nullable', 'regex:/^[A-Za-z\s]+$/'],
    'hospital' => 'required',
    'age' => 'required',
    'gender' => 'required',
    'donor_type' => 'nullable',
    'referred_by' => 'nullable',
    'coupon_code' => 'nullable',
    'age_unit' => 'required',
    'transfusion_indication' => 'required',
    'mobile_number' => 'required|digits:10',

    // Components Items
    'components' => 'required|array|min:1',
    'components.*.component' => 'required|string',
    'components.*.quantity' => 'required|integer',
    'components.*.testing' => 'required|string',

], [

    // OPTIONAL: Custom messages
    'components.*.component.required' => 'Please select a component.',
    'components.*.quantity.required'  => 'Please enter quantity.',
    'components.*.testing.required'   => 'Please select testing type.',

], [

    // CUSTOM ATTRIBUTE NAMES (HUMAN READABLE)
    'unique_no' => 'Unique Number',
    'request_type' => 'Request Type',
    'prefix' => 'Prefix',
    'first_name' => 'First Name',
    'surname' => 'Surname',
    'hospital' => 'Hospital Name',
    'age' => 'Age',
    'gender' => 'Gender',
    'donor_type' => 'Donor Type',
    'referred_by' => 'Referred By',
    'age_unit' => 'Age Unit',
    'transfusion_indication' => 'Transfusion Indication',
    'mobile_number' => 'Mobile Number',

    // Components readable names
    'components' => 'Components List',
    'components.*.component' => 'Component Name',
    'components.*.quantity' => 'Quantity',
    'components.*.testing' => 'Testing Type',
]);



/* =====================================================
 | COUPON SERVER-SIDE VALIDATION
 ===================================================== */
$validatedCoupon = null;

if ($request->filled('coupon_code')) {

    $userBank = strtolower(str_replace(' ', '', auth()->user()->blood_bank_name));

    $validatedCoupon = Coupon::where('coupon_code', $request->coupon_code)
        ->where('status', 'valid')
        ->whereDate('start_date', '<=', now())
        ->whereDate('expiry_date', '>=', now())
        ->whereRaw(
            "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
            [$userBank]
        )
        ->with('camp')
        ->first();

    if (!$validatedCoupon) {
        return back()
            ->withErrors([
                'coupon_code' => 'Invalid or expired coupon code'
            ])
            ->withInput();
    }
}



    // ✅ Store patient
    $patient = Patient::create([
        'unique_no' => $request->unique_no,
        'blood_bank_name' => $company,
        'user_id' => auth()->user()->id,
        'request_type' => $request->request_type,
         'coupon_code' => $request->coupon_code,
         'disease_patient_id' => $request->patient_id,
        'mother_name' => $request->mother_name,
        'prefix' => $request->prefix,
        'first_name' => $request->first_name,
        'middle_name' => $request->middle_name,
        'surname' => $request->surname,
        'gender' => $request->gender,
        'age' => $request->age,
        'donor_type' => $request->donor_type,
        'referred_by' => $request->referred_by,
        'age_unit' => $request->age_unit,
        'hospital' => $request->hospital,
        'transfusion_indication' => $request->transfusion_indication,
        'mobile_number' => $request->mobile_number,
        'payment_mode' => $request->payment_mode,
        'total_amount' => $request->total_amount ?? 0,
         'discount' => $request->discount ?? 0,
        'component_amount' => $request->component_amount ?? 0,
        'testing_amount' => $request->testing_amount ?? 0,
    ]);

    // ✅ Store dynamic components
    foreach ($request->components as $component) {
        \App\Models\PatientComponent::create([
            'patient_id' => $patient->id,
            'component' => $component['component'],
            'quantity'  => $component['quantity'],
            'volume'    => $component['volume'] ?? null,
            'testing'   => $component['testing'],
           'component_price' => $component['component_price'] ?? 0,
        'testing_price'   => $component['testing_price'] ?? 0,
        ]);
    }
    
    if ($validatedCoupon) {
            $validatedCoupon->update([
                'status' => 'used',
                'used_at' => now(),
                'used_patient_id' => $patient->id,
            ]);
        }
    
                   \DB::table('audit_logs')->insert([
        'user_name'      => auth()->user()->name ?? 'System',
        'blood_bank_name'=> $company,
        'action'         => 'New Patient Create',
        'created_at'     => now()
    ]);


return redirect()
    ->route('patient.index', ['company' => $company])
  ->with('success', 'Patient create successfully!')
    ->with('new_patient_id', $patient->id);

}


    // Show edit patient form
    public function edit($company, $id) 
    {
        $patient = Patient::findOrFail($id);
        $hospitals = Hospital::where('blood_bank_name',$company)->get();
    //   $componentPrices = DB::table('component_testing_prices')->where('type','Component')->pluck('price', 'name');
    //       $testingPrices = DB::table('component_testing_prices')->where('type','Testing')->pluck('price', 'name');
        
         $priceQuery = DB::table('component_testing_prices')
        ->whereRaw(
            "LOWER(REPLACE(blood_bank_name, ' ', '')) = ?",
            [$company]
        );

    $componentPrices = (clone $priceQuery)
        ->whereRaw("LOWER(type) = 'component'")
        ->pluck('price', 'name');

    $testingPrices = (clone $priceQuery)
        ->whereRaw("LOWER(type) = 'testing'")
        ->pluck('price', 'name');
        return view('patient.edit', compact('patient', 'company','hospitals','componentPrices', 'testingPrices'));
    }

public function print($company, $id)
{
    $patient = Patient::findOrFail($id);
    $patientComponent = PatientComponent::where('patient_id', $patient->id)->get();

    // Normalize company (lowercase + remove spaces)
    $normalizedCompany = strtolower(preg_replace('/\s+/', '', $company));

    // Correct Blood Bank Matching
    $getBloodBank = User::whereRaw("
        LOWER(REPLACE(blood_bank_name, ' ', '')) = ?
    ", [$normalizedCompany])->first();

    // Generate unique receipt number
    $receiptNo = 'RCPT-' . str_pad($id, 4, '0', STR_PAD_LEFT);

    return view('patient.print', compact(
        'patient',
        'company',
        'getBloodBank',
        'patientComponent',
        'receiptNo'
    ));
}



    // Update patient
   public function update(Request $request, $company, $id)
{
  
    $patient = Patient::findOrFail($id);

$validated = $request->validate([

    // Main fields
    'unique_no'              => 'required|unique:patients,unique_no,' . $id,
    'request_type'           => 'required',
    'prefix'                 => 'required',
    'first_name'             => ['required', 'regex:/^[A-Za-z\s]+$/'],
    'surname'                => ['nullable', 'regex:/^[A-Za-z\s]+$/'], 
    'hospital'               => 'required',
    'transfusion_indication' => 'required',
    'age'                    => 'required',
    'age_unit'               => 'required',
    'donor_type'             => 'nullable',
    'referred_by'            => 'nullable',
    'mobile_number'          => 'required|digits:10',
    'payment_mode'           => 'required',
    'component_amount'       => 'required',
    'testing_amount'         => 'required',

    // Components (array)
    'components'             => 'required|array|min:1',
    'components.*.component' => 'required|string',
    'components.*.quantity'  => 'required|integer|min:1',
    'components.*.volume'    => 'nullable|string',
    'components.*.testing'   => 'required|string',

], [

    // Custom readable validation messages for component rows
    'components.*.component.required' => 'Please select a component.',
    'components.*.quantity.required'  => 'Quantity is required.',
    'components.*.quantity.min'       => 'Quantity must be at least 1.',
    'components.*.testing.required'   => 'Please select a testing type.',

], [

    // Human-Readable Field Names
    'unique_no'              => 'Unique Number',
    'request_type'           => 'Request Type',
    'prefix'                 => 'Prefix',
    'first_name'             => 'First Name',
    'surname'                => 'Surname',
    'hospital'               => 'Hospital',
    'transfusion_indication' => 'Transfusion Indication',
    'age'                    => 'Age',
    'age_unit'               => 'Age Unit',
    'donor_type'             => 'Donor Type',
    'referred_by'            => 'Referred By',
    'mobile_number'          => 'Mobile Number',
    'payment_mode'           => 'Payment Mode',
    'component_amount'       => 'Component Amount',
    'testing_amount'         => 'Testing Amount',

    // Components readable labels
    'components'             => 'Component List',
    'components.*.component' => 'Component Name',
    'components.*.quantity'  => 'Quantity',
    'components.*.volume'    => 'Volume',
    'components.*.testing'   => 'Testing Type',

]);


    // ✅ Update main patient fields
   // ✅ Update main patient fields including disease_patient_id
 $patient->update($request->only([
    'unique_no', 'request_type', 'prefix', 'first_name', 
    'middle_name', 'surname', 'hospital', 'transfusion_indication','discount',
    'mobile_number', 'payment_mode','disease_patient_id','component_amount',
    'testing_amount','donor_type',

    // ➕ Added missing fields
    'gender', 'age', 'age_unit', 
    'mother_name', 'referred_by', 'total_amount'
]));


    // ✅ Handle components
    // If you have a related table like patient_components
    // Remove old components
    $patient->components()->delete();

    // Add new components
    foreach ($request->components as $comp) {
        $patient->components()->create([
            'component' => $comp['component'],
            'quantity'  => $comp['quantity'],
            'volume'    => $comp['volume'] ?? null,
            'testing'   => $comp['testing'],
             'component_price' => $comp['component_price'] ?? 0,
        'testing_price'   => $comp['testing_price'] ?? 0,
        ]);
    }
    
         \DB::table('audit_logs')->insert([
        'user_name'      => auth()->user()->name ?? 'System',
        'blood_bank_name'=> $company,
        'action'         => 'Patient Update',
        'created_at'     => now()
    ]);



return redirect()
    ->route('patient.index', ['company' => $company])
      ->with('success', 'Patient update successfully!')
    ->with('new_patient_id', $patient->id);
}


    // Show single patient
    public function show($company, $id)
    {
            $patient = Patient::findOrFail($id);
             $getPatientDisease   =      PatientDiseaseRegistration::where('id',$patient->disease_patient_id)
                                        ->select('first_name','middle_name','last_name')->first();
        return view('patient.show', compact('patient', 'company','getPatientDisease'));
    }

    // Delete patient
    // public function destroy($company, $id)
    // {
    //     $patient = Patient::findOrFail($id);
    //     $patient->delete();
    //           \DB::table('audit_logs')->insert([
    //     'user_name'      => auth()->user()->name ?? 'System',
    //     'blood_bank_name'=> $company,
    //     'action'         => 'Patient Delete',
    //     'created_at'     => now()
    // ]);

    //     return redirect()->route('patient.index', ['company' => $company])
    //                      ->with('success', 'Patient Deleted Successfully!');
    // }

// public function destroy($company, $id)
// {
//     $patient = Patient::findOrFail($id);

//     // Delete related child records first
    
//     $patient->bagSubComponents()->delete();
//     $patient->allocations()->delete();
//     $patient->components()->delete();
//     $patient->journeys()->delete();
//     $patient->journeyAllocations()->delete();

//     // Then delete patient
    
//     $patient->delete();

//     \DB::table('audit_logs')->insert([
//         'user_name'      => auth()->user()->name ?? 'System',
//         'blood_bank_name'=> $company,
//         'action'         => 'Patient Delete',
//         'created_at'     => now()
//     ]);

//     return redirect()->route('patient.index', ['company' => $company])
//                      ->with('success', 'Patient Deleted Successfully!');
// }

public function destroy($company, $id)
{
    $patient = Patient::findOrFail($id);

    // Change status only — do not delete anything
    $patient->status = 'inactive';
    $patient->save();

    \DB::table('audit_logs')->insert([
        'user_name'      => auth()->user()->name ?? 'System',
        'blood_bank_name'=> $company,
        'action'         => 'Patient marked inactive',
        'created_at'     => now()
    ]);

    return redirect()->route('patient.index', ['company' => $company])
                     ->with('success', 'Patient delete successfully!');
}


    // ------------------ Hospital Methods ------------------ //

    // Store hospital
 

public function storeHospital(Request $request, $company)
{
    $request->validate([
        'name' => [
            'required',
            'string',
            'max:255',
            Rule::unique('hospitals')
                ->where(function ($query) use ($company) {
                    return $query->where('blood_bank_name', $company);
                }),
        ],
        'mobile'  => 'required|string|max:15',
        'address' => 'required|string|max:500',
    ], [
        'name.unique' => 'Hospital name already exists for this blood bank.',
    ]);

    $hospital = Hospital::create([
        'name'            => $request->name,
        'mobile'          => $request->mobile,
        'address'         => $request->address,
        'blood_bank_name' => $company,
        'user_id'         => auth()->user()->id,
    ]);

    DB::table('audit_logs')->insert([
        'user_name'       => auth()->user()->name ?? 'System',
        'blood_bank_name' => $company,
        'action'          => 'New Hospital Create',
        'created_at'      => now(),
    ]);

    return response()->json([
        'success'  => true,
        'hospital' => $hospital,
    ]);
}

//  public function storeHospital(Request $request, $company)
// {
//     $request->validate([
//         'name'    => 'required|string|max:255',
//         'mobile'  => 'required|string|max:15',
//         'address' => 'required|string|max:500',
//     ]);

//     $hospital = Hospital::create([
//         'name'            => $request->name,
//         'mobile'          => $request->mobile,
//         'address'         => $request->address,
//         'blood_bank_name' => $company,
//         'user_id'         => auth()->user()->id,
//     ]);
    
//                   \DB::table('audit_logs')->insert([
//         'user_name'      => auth()->user()->name ?? 'System',
//         'blood_bank_name'=> $company,
//         'action'         => 'New Hospital Create',
//         'created_at'     => now()
//     ]);


//     return response()->json([
//         'success'  => true,
//         'hospital' => $hospital
//     ]);
// }


    // List hospitals for company
    public function listHospital($company)
    {
        $hospitals = Hospital::where('blood_bank_name', $company)->get();
        return response()->json($hospitals);
    }
}
