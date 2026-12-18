<?php
namespace App\Http\Controllers;
use App\Models\Organiser;
use App\Models\Camp;
use App\Models\CampChecklist;
use App\Models\CampDuty;
use App\Models\CampDutyPerson;
use Illuminate\Support\Facades\Auth;
use App\Helpers\PermissionHelper;
use Illuminate\Http\Request;

class CampController extends Controller
{
    public function index($company)
    {
        return view('admin-settings.index');
    }

    // ---------------- Camp Management ----------------
    public function campManagement()
    {
        
        return view('camp-management.index');
    }

    public function campRegistration($company)
    {
        $organisers = Organiser::where('blood_bank_name',$company)->get();
        return view('camp-management.camp-registration',compact('organisers'));
    }
    
    
    public function store(Request $request, $company)
{
   
    $validated = $request->validate([
        'organiser_id'   => 'required',
        'organiser_type'   => 'required',
        'organiser_address'=> 'required',
        'organiser_mobile' => 'required|digits:10',
        'camp_date'        => 'required|date',
        'start_time'       => 'required',
        'end_time'         => 'required',
         'state'         => 'required',
        // 'district'         => 'required',
        'pincode'         => 'required',
        'city'         => 'required',
        'camp_name'        => 'required',
        'camp_type'        => 'required',
'expected_donor' => 'required|integer|digits_between:1,11',

        'camp_address'     => 'required',
    ]);

    // ✅ Save Camp with organiser details
    Camp::create([
        'blood_bank_name' => $company,
        'user_id'         => auth()->user()->id,
        'organiser_id'     => $request->organiser_id, // dropdown selected id
        'organiser_name'   => optional(Organiser::find($request->organiser_id))->name ?? $request->organiser_name,
        'organiser_type'   => $request->organiser_type,
        'organiser_address'=> $request->organiser_address,
        'organiser_mobile' => $request->organiser_mobile,
        'organiser_email'  => $request->organiser_email,
        'camp_date'        => $request->camp_date,
        'start_time'       => $request->start_time,
        'end_time'         => $request->end_time,
        'camp_name'        => $request->camp_name,
        'camp_type'        => $request->camp_type,
        'expected_donor'   => $request->expected_donor,
        'state'            => $request->state,
        // 'district'         => $request->district,
        'city'          => $request->city,
          'pincode'          => $request->pincode,
        'camp_address'     => $request->camp_address,
        'material_qty'     => $request->material_qty,
        'special_instructions' => $request->special_instructions,
    ]);
    
        \DB::table('audit_logs')->insert([
        'user_name'      => auth()->user()->name ?? 'System',
        'blood_bank_name'=> $company,
        'action'         => 'New Camp Register',
        'created_at'     => now()
    ]);


    return redirect()->route('camp.index', ['company' => $company])->with('success', 'Camp Registration Successful');
}

public function show($company, $id)
{
    $camp = Camp::where('blood_bank_name', $company)->findOrFail($id);
    return view('camp-management.camp-view', compact('camp', 'company'));
}

public function edit($company, $id)
{
    $camp = Camp::where('blood_bank_name', $company)->findOrFail($id);
    $organisers = Organiser::where('blood_bank_name', $company)->get();

    // Load states and districts from JSON file
    $jsonPath = public_path('assets/india-states-districts.json');
    $indiaData = json_decode(file_get_contents($jsonPath), true);

    // Get all states
    $states = array_column($indiaData['states'], 'state');

    // Get districts for the selected camp state
    $districts = [];
    foreach ($indiaData['states'] as $state) {
        if ($state['state'] === $camp->state) {
            $districts = $state['districts'];
            break;
        }
    }
 
    return view('camp-management.camp-edit', compact('camp', 'company', 'organisers', 'states', 'districts'));
}


public function update(Request $request, $company, $id)
{
 
    // ✅ Validate incoming request
    $validated = $request->validate([
        'organiser_id'   => 'required',
        'organiser_type'   => 'required',
        'organiser_address'=> 'required',
        'organiser_mobile' => 'required',
        'camp_date'        => 'required|date',
        'start_time'       => 'required',
        'end_time'         => 'required',
        'state'         => 'required',
        // 'district'         => 'required',
        'pincode'         => 'required',
        'city'         => 'required',
        'camp_name'        => 'required',
        'camp_type'        => 'required',
      'expected_donor' => 'required|integer|digits_between:1,11',

        'camp_address'     => 'required',
    ]);

    // ✅ Find the existing camp
    $camp = Camp::findOrFail($id);

    // ✅ Update camp details
    $camp->update([
        'blood_bank_name'   => $company,
        'user_id'           => auth()->user()->id,
        'organiser_id'      => $request->organiser_id, // dropdown selected id
        'organiser_name'    => optional(Organiser::find($request->organiser_id))->name ?? $request->organiser_name,
        'organiser_type'    => $request->organiser_type,
        'organiser_address' => $request->organiser_address,
        'organiser_mobile'  => $request->organiser_mobile,
        'organiser_email'   => $request->organiser_email,
        'camp_date'         => $request->camp_date,
        'start_time'        => $request->start_time,
        'end_time'          => $request->end_time,
        'camp_name'         => $request->camp_name,
        'camp_type'         => $request->camp_type,
        'expected_donor'    => $request->expected_donor,
        'state'             => $request->state,
        // 'district'          => $request->district,
         'city'          => $request->city,
          'pincode'          => $request->pincode,
        'camp_address'      => $request->camp_address,
        'material_qty'      => $request->material_qty,
        'special_instructions' => $request->special_instructions,
    ]);
    
       
            \DB::table('audit_logs')->insert([
        'user_name'      => auth()->user()->name ?? 'System',
        'blood_bank_name'=> $company,
        'action'         => 'Camp Update',
        'created_at'     => now()
    ]);


    return redirect()->route('camp.index', ['company' => $company])->with('success', 'Camp Registration Update Successful.!');
}


public function destroy($company, $id)
{
    $camp = Camp::where('blood_bank_name', $company)->findOrFail($id);
    $camp->delete();
       
            \DB::table('audit_logs')->insert([
        'user_name'      => auth()->user()->name ?? 'System',
        'blood_bank_name'=> $company,
        'action'         => 'Camp Delete',
        'created_at'     => now()
    ]);

    return redirect()->route('camp.index', $company)->with('success', 'Camp deleted successfully!');
}


// Camp checklist section

    // public function campChecklistView($company)
    // {
    //      $campChecklists = CampChecklist::where('blood_bank_name',$company)->orderBy('id','desc')->get();
    //     return view('camp-management.camp-checkpoint.camp-checklist-view',compact('company','campChecklists'));
    // }
    
    public function campChecklistView($company)
{
    $user = Auth::user();
    $company = strtolower(preg_replace('/\s+/', '', $company));

    // Permissions
    $canViewAll  = PermissionHelper::check('camp_checklist_view_all') ||
                   strtolower($user->is_admin) === 'admin';

    $canViewBank = PermissionHelper::check('camp_checklist_view_bank') ||
                   strtolower($user->role_id) === 'admin';

    $canViewOwn  = PermissionHelper::check('camp_checklist_view_own');

    // Determine which checklists to return
    if ($canViewAll) {

        // ✅ VIEW ALL CHECKLISTS
        $campChecklists = CampChecklist::orderBy('id', 'desc')->get();

    } elseif ($canViewBank) {

        // ✅ VIEW CHECKLISTS OF USER'S BLOOD BANK
        $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name));

        $campChecklists = CampChecklist::whereRaw(
                                "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
                                [$userBank]
                            )
                            ->orderBy('id', 'desc')
                            ->get();

    } elseif ($canViewOwn) {

        // ✅ VIEW ONLY CHECKLISTS CREATED BY LOGGED-IN USER
        $campChecklists = CampChecklist::where('user_id', $user->id)
                            ->orderBy('id', 'desc')
                            ->get();

    } else {

        // ❌ NO VIEW PERMISSION
        $campChecklists = collect();
    }

    return view(
        'camp-management.camp-checkpoint.camp-checklist-view',
        compact('company', 'campChecklists')
    );
}


    public function campChecklist($company)
    {
        $camps = Camp::where('blood_bank_name', $company)->orderBy('id','desc')->get();
        return view('camp-management.camp-checkpoint.camp-checklist',compact('camps','company'));
    }
    
      public function storeChecklist(Request $request, $company)
    {
        // ✅ Validate form data
        $request->validate([
            'camp_name' => 'required|string|max:255',
            'facility' => 'array', // facilities come as array
        ]);

        // Prepare data for insertion
        $data = [
            'user_id' => Auth::id(),
            'camp_name' => $request->camp_name,
             'organiser_name' => $request->organiser_name,
            'blood_bank_name' =>$company,
        ];

        // Loop through all 16 facilities and set 0 if not checked
        for ($i = 1; $i <= 16; $i++) {
            $data['facility_' . $i] = isset($request->facility[$i]) ? 1 : 0;
        }

        // Store in database
        CampChecklist::create($data);
        
           
            \DB::table('audit_logs')->insert([
        'user_name'      => auth()->user()->name ?? 'System',
        'blood_bank_name'=> $company,
        'action'         => 'New Checkpoint Create',
        'created_at'     => now()
    ]);


        // Redirect back with success message
        return redirect()->route('camp.checklist.view', ['company' => $company])->with('success', 'Camp checklist submitted successfully.');
    }
    
public function editChecklist($company, $id)
{
    // Get the checklist record
    $checklist = CampChecklist::findOrFail($id);

    // Get all camps for the dropdown based on the blood bank/company
    $camps = Camp::where('blood_bank_name', $company)->orderBy('id', 'desc')->get();

    // Pass checklist, camps, and company to the view
    return view('camp-management.camp-checkpoint.edit-camp-checklist', compact('checklist', 'camps', 'company'));
}

public function showChecklist($company, $id)
{
    // ✅ Retrieve the checklist for the given company and ID
    $checklist = CampChecklist::where('blood_bank_name', $company)
                               ->where('id', $id)
                               ->firstOrFail();

    // ✅ Return the show view with checklist and company data
    return view('camp-management.camp-checkpoint.show-camp-checklist', compact('checklist', 'company'));
}

    public function updateChecklist(Request $request, $company, $id)
{
    // Find the existing checklist
    $checklist = CampChecklist::findOrFail($id);

    // Validate form data
    $request->validate([
        'camp_name' => 'required|string|max:255',
        'facility' => 'array', // facilities come as array
    ]);

    // Prepare data for update
    $data = [
         'user_id' => Auth::id(),
        'camp_name' => $request->camp_name,
        'organiser_name' => $request->organiser_name,
        'blood_bank_name' => $company,
    ];

    // Loop through all 16 facilities and set 0 if not checked
    for ($i = 1; $i <= 16; $i++) {
        $data['facility_' . $i] = isset($request->facility[$i]) ? 1 : 0;
    }

    // Update the record
    $checklist->update($data);

           \DB::table('audit_logs')->insert([
        'user_name'      => auth()->user()->name ?? 'System',
        'blood_bank_name'=> $company,
        'action'         => ' Checkpoint Update',
        'created_at'     => now()
    ]);


    // Redirect back with success message
    return redirect()->route('camp.checklist.view', ['company' => $company])
                     ->with('success', 'Camp checklist updated successfully.');
}

public function destroyChecklist($company, $id)
{
    $camp = CampChecklist::where('blood_bank_name', $company)->findOrFail($id);
    $camp->delete();
    return redirect()->route('camp.checklist.view', ['company' => $company])->with('success', 'Camp deleted successfully!');
}


// comp duty section

    // public function campDutyView($company) 
    // {
    //         $campDuties = CampDuty::where('blood_bank_name', $company)->orderBy('id','desc')->get();
    //     return view('camp-management.camp-duty.camp-duty-view',compact('company','campDuties'));
    // }
    
//     public function campDutyView($company)
// {
//     $user = Auth::user();
//     $company = strtolower(preg_replace('/\s+/', '', $company));

//     // Permissions
//     $canViewAll  = PermissionHelper::check('camp_duty_view_all') ||
//                   strtolower($user->is_admin) === 'admin' ;

//     $canViewBank = PermissionHelper::check('camp_duty_view_bank')||
//                   strtolower($user->role_id) === 'admin';

//     $canViewOwn  = PermissionHelper::check('camp_duty_view_own');

//     // Determine which camp duties to return
//     if ($canViewAll) {

//         // ✅ VIEW ALL CAMP DUTIES
//         $campDuties = CampDuty::orderBy('id', 'desc')->get();

//     } elseif ($canViewBank) {

//         // ✅ VIEW DUTIES OF USER'S BLOOD BANK
//         $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name));

//         $campDuties = CampDuty::whereRaw(
//                             "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
//                             [$userBank]
//                         )
//                         ->orderBy('id', 'desc')
//                         ->get();

//     } elseif ($canViewOwn) {

//         // ✅ VIEW ONLY DUTIES CREATED BY LOGGED-IN USER
//         $campDuties = CampDuty::where('user_id', $user->id)
//                         ->orderBy('id', 'desc')
//                         ->get();

//     } else {

//         // ❌ NO VIEW PERMISSION
//         $campDuties = collect();
//     }

//     return view(
//         'camp-management.camp-duty.camp-duty-view',
//         compact('company', 'campDuties')
//     );
// }

public function campDutyView($company)
{
    $user = Auth::user();
    $company = strtolower(preg_replace('/\s+/', '', $company));

    // Permissions
    $canViewAll  = PermissionHelper::check('camp_duty_view_all') ||
                   strtolower($user->is_admin) === 'admin';

    $canViewBank = PermissionHelper::check('camp_duty_view_bank') ||
                   strtolower($user->role_id) === 'admin';

    $canViewOwn  = PermissionHelper::check('camp_duty_view_own');

    // 🔹 Base query with LEFT JOIN (only organiser_name from camps)
    $query = CampDuty::leftJoin('camps', 'camp_duties.camp_id', '=', 'camps.id')
        ->select(
            'camp_duties.*',          // ✅ all fields from camp_duties
            'camps.camp_name as camp_og_name'    // ✅ only organiser_name from camps
        )
        ->orderBy('camp_duties.id', 'desc');

    if ($canViewAll) {

        // ✅ VIEW ALL CAMP DUTIES
        $campDuties = $query->get();

    } elseif ($canViewBank) {

        // ✅ VIEW DUTIES OF USER'S BLOOD BANK
        $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name));

        $campDuties = $query
            ->whereRaw(
                "LOWER(REPLACE(camp_duties.blood_bank_name,' ','')) = ?",
                [$userBank]
            )
            ->get();

    } elseif ($canViewOwn) {

        // ✅ VIEW ONLY DUTIES CREATED BY LOGGED-IN USER
        $campDuties = $query
            ->where('camp_duties.user_id', $user->id)
            ->get();

    } else {

        // ❌ NO VIEW PERMISSION
        $campDuties = collect();
    }

    return view(
        'camp-management.camp-duty.camp-duty-view',
        compact('company', 'campDuties')
    );
}

    public function campDutyCreate($company)
    {
            $camps = Camp::where('blood_bank_name', $company)->orderBy('id', 'desc')->get();
        return view('camp-management.camp-duty.camp-duty', compact('camps', 'company'));
    }
 public function storeDuty(Request $request, $company)
{
    
    $request->validate([
        'camp_name' => 'required|string',
        'organiser_name' => 'required|string',
        'duty_first_name.*' => 'required|string',
        'duty_middle_name.*' => 'nullable|string',
        'duty_last_name.*' => 'required|string',
        'duty_mobile.*' => 'required|digits:10',
    ]);

    // Save camp duty
    $campDuty = CampDuty::create([
        'user_id' => auth()->user()->id,
        'blood_bank_name' => $company,
        'camp_name' => $request->camp_name,
         'camp_id' => $request->camp_id,
        'organiser_name' => $request->organiser_name,
    ]);

    // Save duty persons dynamically
    foreach ($request->duty_first_name as $key => $firstName) {
        CampDutyPerson::create([
            'camp_duty_id' => $campDuty->id,
            'first_name'   => $firstName,
            'middle_name'  => $request->duty_middle_name[$key] ?? null,
            'last_name'    => $request->duty_last_name[$key],
            'mobile'       => $request->duty_mobile[$key],
        ]);
    }
               \DB::table('audit_logs')->insert([
        'user_name'      => auth()->user()->name ?? 'System',
        'blood_bank_name'=> $company,
        'action'         => 'New Camp Duty Create',
        'created_at'     => now()
    ]);


    return redirect()
        ->route('camp.duty.view', $company)
        ->with('success', 'Camp duty saved successfully!');
}

public function editDuty($company, $id)
{
    // Get the camp duty record with related duty persons
    $campDuty = CampDuty::with('persons')->findOrFail($id);

    // Get all camps for the dropdown based on the blood bank/company
    $camps = Camp::where('blood_bank_name', $company)
        ->orderBy('id', 'desc')
        ->get();

    // Pass duty, camps, and company to the view
    return view('camp-management.camp-duty.edit-camp-duty', compact('campDuty', 'camps', 'company'));
}


public function showDuty($company, $id)
{
    // ✅ Retrieve the camp duty with related persons
    $campDuty = CampDuty::with('persons')
                ->where('blood_bank_name', $company)
                ->where('id', $id)
                ->firstOrFail();

    // ✅ Return the show view with campDuty and company data
    return view('camp-management.camp-duty.show-camp-duty', compact('campDuty', 'company'));
}

public function updateDuty(Request $request, $company, $id)
{
    $request->validate([
        'camp_name'        => 'required|string',
        'organiser_name'   => 'required|string',
        'duty_first_name.*'  => 'required|string',
        'duty_middle_name.*' => 'nullable|string',
        'duty_last_name.*'   => 'required|string',
        'duty_mobile.*'      => 'required|digits:10',
    ]);

    // Update camp duty
    $campDuty = CampDuty::findOrFail($id);
    $campDuty->update([
        'user_id'         => auth()->user()->id,
        'blood_bank_name' => $company,
        'camp_name'       => $request->camp_name,
        'organiser_name'  => $request->organiser_name,
    ]);

    // Remove old persons
    $campDuty->persons()->delete();

    // Re-insert new persons
    foreach ($request->duty_first_name as $key => $firstName) {
        $campDuty->persons()->create([
            'first_name'  => $firstName,
            'middle_name' => $request->duty_middle_name[$key] ?? null,
            'last_name'   => $request->duty_last_name[$key],
            'mobile'      => $request->duty_mobile[$key],
        ]);
    }

               \DB::table('audit_logs')->insert([
        'user_name'      => auth()->user()->name ?? 'System',
        'blood_bank_name'=> $company,
        'action'         => 'Camp Duty Update',
        'created_at'     => now()
    ]);

    return redirect()
        ->route('camp.duty.view', $company)
        ->with('success','Camp duty updated successfully!');
}




public function destroyDuty($company, $id)
{
    // ✅ Get CampDuty by company and ID
    $campDuty = CampDuty::where('blood_bank_name', $company)->findOrFail($id);

    // ✅ Delete related duty persons first (if exists)
    $campDuty->persons()->delete();

    // ✅ Delete the main CampDuty record
    $campDuty->delete();
    
                   \DB::table('audit_logs')->insert([
        'user_name'      => auth()->user()->name ?? 'System',
        'blood_bank_name'=> $company,
        'action'         => ' Camp Duty Delete',
        'created_at'     => now()
    ]);


    return redirect()
        ->route('camp.duty.view', ['company' => $company])
        ->with('success', 'Camp duty deleted successfully!');
}

    // public function campIndex($company)
    // {
    //     $camps = Camp::where('blood_bank_name',$company)->orderBy('id','desc')->get(); 
    //     return view('camp-management.camp-index',compact('camps'));
    // }
    
    public function campIndex($company)
{
    $user = Auth::user();
    $company = strtolower(preg_replace('/\s+/', '', $company));

    // Permissions
    $canViewAll  = PermissionHelper::check('camp_registration_view_all') ||
                   strtolower($user->is_admin) === 'admin' ;

    $canViewBank = PermissionHelper::check('camp_registration_view_bank')||
                   strtolower($user->role_id) === 'admin';

    $canViewOwn  = PermissionHelper::check('camp_registration_view_own');

    // Determine which camps to return
    if ($canViewAll) {

        // SUPER ADMIN / FULL PERMISSION → VIEW ALL CAMPS
        $camps = Camp::orderBy('id', 'desc')->get();

    } elseif ($canViewBank) {

        // VIEW ONLY CAMPS OF USER'S OWN BLOOD BANK
        $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name));

        $camps = Camp::whereRaw(
                    "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
                    [$userBank]
                )
                ->orderBy('id', 'desc')
                ->get();

    } elseif ($canViewOwn) {

        // VIEW ONLY CAMPS CREATED BY LOGGED-IN USER
        $camps = Camp::where('user_id', $user->id)
                    ->orderBy('id', 'desc')
                    ->get();

    } else {

        // ❌ NO PERMISSION
        $camps = collect();
    }

    return view('camp-management.camp-index', compact('camps', 'company'));
}


    public function viewCamp()
    {
        return view('camp-management.view');
    }
    
    // organiser store
    public function storeOrganizer(Request $request,$company)
{
    $request->validate([
        'name'   => 'required|string|max:255',
        'type'   => 'required|string|max:255',
        'address'=> 'required|string',
        'mobile' => 'required|string|max:15',
        'email'  => 'nullable|email|unique:organisers,email',
    ]);

    $organiser = Organiser::create([
        'name'    => $request->name,
        'blood_bank_name'    => $company,
        'user_id'    => auth()->user()->id,
        'type'    => $request->type,
        'address' => $request->address,
        'mobile'  => $request->mobile,
        'email'   => $request->email,
    ]);
    
                   \DB::table('audit_logs')->insert([
        'user_name'      => auth()->user()->name ?? 'System',
        'blood_bank_name'=> $company,
        'action'         => 'New Organiser Create',
        'created_at'     => now()
    ]);


    return response()->json($organiser);
}

public function storeUnit(Request $request)
{
    $camp = Camp::find($request->id);
    $camp->unit_collected = $request->unit;
    $camp->save();

    return response()->json(['success' => true]);
}


}
