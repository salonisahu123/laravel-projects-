<?php

namespace App\Http\Controllers;
use App\Models\LoanMaster;
use App\Models\ReceivedRequest;
use Illuminate\Support\Facades\Auth;
use App\Models\AllocateForFractionation;
use App\Models\AllocateForFractionationBag;
use Illuminate\Http\Request;
use App\Helpers\PermissionHelper;

class LoanController extends Controller
{
       public function loanIndexView()
    {
        return view('loan.index-view');
    }
    
       public function loanDetailsIndex($company)
{
    $user = Auth::user();
    $company = strtolower(preg_replace('/\s+/', '', $company));

    // Permissions
    $canViewAll  = PermissionHelper::check('loan_master_view_all') ||
                   strtolower($user->is_admin) === 'admin' ;

    $canViewBank = PermissionHelper::check('loan_master_view_bank') ||
                   strtolower($user->role_id) === 'admin';

    $canViewOwn  = PermissionHelper::check('loan_master_view_own') ;

    // Determine which loans to return
    if ($canViewAll) {

        // SUPER ADMIN / FULL PERMISSION → VIEW ALL LOANS
        $loans = LoanMaster::orderBy('id', 'desc')->get();

    } elseif ($canViewBank) {

        // VIEW ONLY LOANS OF USER'S OWN BANK
        $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name));
        $loans = LoanMaster::whereRaw("LOWER(REPLACE(blood_bank_name,' ','')) = ?", [$userBank])
                            ->orderBy('id', 'desc')
                            ->get();

    } elseif ($canViewOwn) {

        // VIEW ONLY LOANS CREATED BY LOGGED-IN USER
        $loans = LoanMaster::where('user_id', $user->id)
                            ->orderBy('id', 'desc')
                            ->get();

    } else {

        // ❌ NO PERMISSION
        $loans = collect();
    }

    return view('loan.index', compact('loans', 'company'));
}

    
    // receive request
    
    // public function receiveRequestIndex()
    // {
    //      // Fetch all received requests (latest first)
    // $requests = ReceivedRequest::orderBy('id', 'desc')->get();
    
    //     return view('loan.receive-request.index', compact('requests'));
    // }
    public function receiveRequestIndex()
{
    $user = Auth::user();
    $company = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name ?? ''));

    // ---------------------------
    // Permissions
    // ---------------------------
    $canViewAll = PermissionHelper::check('received_outward_view_all') ||
                  strtolower($user->is_admin) === 'admin' ;

    $canViewBank = PermissionHelper::check('received_outward_view_bank')||
                  strtolower($user->role_id) === 'admin';

    $canViewOwn = PermissionHelper::check('received_outward_view_own');

    // ---------------------------
    // Base query
    // ---------------------------
    $query = ReceivedRequest::orderBy('id', 'desc');

    // ---------------------------
    // Apply permission filters
    // ---------------------------
    if ($canViewAll) {

        // ADMIN / VIEW ALL
        $requests = $query->get();

    } elseif ($canViewBank) {

        // VIEW ONLY SAME BLOOD BANK
        $requests = $query
            ->whereRaw("LOWER(REPLACE(loan_bank,' ','')) = ?", [$company])
            ->get();

    } elseif ($canViewOwn) {

        // VIEW ONLY RECORDS CREATED BY USER
        $requests = $query
            ->where('user_id', $user->id)
            ->get();

    } else {

        // NO PERMISSION
        $requests = collect();
    }

    return view('loan.receive-request.index', compact('requests'));
}

     public function receiveRequestCreate($company)
    {
        return view('loan.receive-request.create',compact('company'));
    }
    
      public function receiveRequestStore(Request $request,$company)
    {
$validated = $request->validate([
        'loan_bank' => 'required|string|max:255',
        'request_by' => 'required|string|max:255',
        'request_to' => 'required|string|max:255',
        'request_date' => 'required|date',
        'request_time' => 'required',
        'supply_date' => 'required|date',
        'bag_stock' => 'required|string',
        'tti_status' => 'required|string',
        'nat_status' => 'required|string',
        'request_details' => 'required|string',
        'components' => 'required|array|min:1',
        'components.*.component' => 'required|string',
        'components.*.blood_group' => 'required|string',
        'components.*.quantity' => 'required|numeric|min:1',
    ]);

    // Store main request
    $receivedRequest = \App\Models\ReceivedRequest::create($validated);

    // Store components
    foreach ($request->components as $component) {
        $receivedRequest->components()->create($component);
    }

    return redirect()->route('receiveRequest.receiveRequestIndex', ['company' => $company])->with('success', 'Request saved successfully!');
    }


public function receiveRequestDestroy($company,$id)
{
    // Find the request by ID
    $request = ReceivedRequest::findOrFail($id);

    // Delete the request (related components are deleted automatically if using cascade or model relationship)
    $request->delete();

    // Redirect back to the index page for the company with a success message
    return redirect()->route('receiveRequest.receiveRequestIndex', ['company' => $company])
                     ->with('success', 'Request deleted successfully.');
}

public function receiveRequestShow($company,$id)
{
    // Fetch the received request with related components (bags)
    $allocate = ReceivedRequest::with('components')->findOrFail($id);

    // Pass the data to the view
    return view('loan.receive-request.view', compact('allocate','company'));
}

        // Loan Outward
    
    public function loanOutwardIndex()
    {
        return view('loan.loan-outward.index');
    }
     public function loanOutwardCreate()
    {
        return view('loan.loan-outward.create');
    }

    public function loanDetailsCreate()
    {
        return view('loan.create');
    }
    
     public function storeLoanMaster(Request $request,$company)
    {
          $request->validate([
        'loan_bank_name'   => 'required|string|max:255',
        'loan_type'        => 'required|string|max:255',
        'address'          => 'nullable|string|max:255',
        'contact_name'     => 'required|string|max:255',
        'contact_number'   => 'required|string|max:20',
        'license_no'       => 'required|string|max:100',
        'license_validity' => 'required|date',
        'sbtc_certified'   => 'required|string|in:Yes,No',
    ]);

    \App\Models\LoanMaster::create([
        'blood_bank_name'  => $company,
        'user_id'      => auth()->user()->id,
        'loan_bank_name'   => $request->loan_bank_name,
        'loan_type'        => $request->loan_type,
        'address'          => $request->address,
        'contact_name'     => $request->contact_name,
        'contact_number'   => $request->contact_number,
        'license_no'       => $request->license_no,
        'license_validity' => $request->license_validity,
        'sbtc_certified'   => $request->sbtc_certified,
    ]);
          \DB::table('audit_logs')->insert([
        'user_name'      => auth()->user()->name ?? 'System',
        'blood_bank_name'=> $company,
        'action'         => 'Loan Master Created',
        'created_at'     => now()
    ]);

        return redirect()->route('loan.loanDetailsIndex', ['company' => $company])->with('success', 'Loan Master saved successfully!');
    
    }

   // Edit record form
    public function editLoanMaster($company, $id)
    {
        $loan = LoanMaster::where('blood_bank_name', $company)->findOrFail($id);
        return view('loan.edit', compact('loan', 'company'));
    }
    
    // Update loan record
    public function updateLoanMaster(Request $request, $company, $id)
    {
        $validated = $request->validate([
            'loan_bank_name' => 'required|string|max:255',
            'loan_type' => 'required|string|max:255',
            'address' => 'nullable|string',
            'contact_name' => 'nullable|string|max:255',
            'contact_number' => 'nullable|string|max:20',
            'license_no' => 'nullable|string|max:100',
            'license_validity' => 'nullable|date',
            'sbtc_certified' => 'nullable|string|max:10',
        ]);

        $loan = LoanMaster::where('blood_bank_name', $company)->findOrFail($id);
        $loan->update($validated);

        return redirect()->route('loan.loanDetailsIndex', ['company' => $company])
                         ->with('success', 'Loan record updated successfully.');
    }


    // Show a single record
    public function showLoanMaster($company, $id)
    {
        $loanBank = LoanMaster::where('blood_bank_name', $company)->findOrFail($id);
        return view('loan.view', compact('loanBank', 'company'));
    }
    
     // Delete record
    public function destroyLoanMaster($company, $id)
    {
        $loan = LoanMaster::where('blood_bank_name', $company)->findOrFail($id);
        $loan->delete();

        return redirect()->route('loan.loanDetailsIndex', ['company' => $company])
                         ->with('success', 'Loan record deleted successfully.');
    }

// =================== INDEX ===================
// public function allocateForFractionationIndex($company)
// {
//     // Load allocate_for_fractionations with related loan_masters data
//     $allocateForFractionations = AllocateForFractionation::select(
//         'allocate_for_fractionations.*',
//         'loan_masters.loan_bank_name'
//     )
//     ->join('loan_masters', 'allocate_for_fractionations.outward_for', '=', 'loan_masters.id')
//     ->with('bags')
//     ->where('allocate_for_fractionations.blood_bank_name', $company)
//     ->get();

//     return view('loan.allocate-for-fractionation.index', compact('allocateForFractionations', 'company'));
// }
public function allocateForFractionationIndex($company)
{
    $user = Auth::user();
    $company = strtolower(preg_replace('/\s+/', '', $company));

    // ---------------------------
    // Permissions
    // ---------------------------
    $canViewAll = PermissionHelper::check('allocate_fraction_view_all') ||
                  strtolower($user->is_admin) === 'admin' ;

    $canViewBank = PermissionHelper::check('allocate_fraction_view_bank')||
                  strtolower($user->role_id) === 'admin';

    $canViewOwn  = PermissionHelper::check('allocate_fraction_view_own');

    // ---------------------------
    // Base Query
    // ---------------------------
    $query = AllocateForFractionation::select(
                'allocate_for_fractionations.*',
                'loan_masters.loan_bank_name'
            )
            ->join('loan_masters', 'allocate_for_fractionations.outward_for', '=', 'loan_masters.id')
            ->with('bags');

    // ---------------------------
    // Apply Permission Conditions
    // ---------------------------
    if ($canViewAll) {

        // Admin / View All = return everything
        $allocateForFractionations = $query
            ->orderBy('allocate_for_fractionations.id', 'desc')
            ->get();

    } elseif ($canViewBank) {

        // Only same blood bank
        $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name));

        $allocateForFractionations = $query
            ->whereRaw("LOWER(REPLACE(allocate_for_fractionations.blood_bank_name,' ','')) = ?", [$userBank])
            ->orderBy('allocate_for_fractionations.id', 'desc')
            ->get();

    } elseif ($canViewOwn) {

        // Only user-created records
        $allocateForFractionations = $query
            ->where('allocate_for_fractionations.user_id', $user->id)
            ->orderBy('allocate_for_fractionations.id', 'desc')
            ->get();

    } else {

        // No Permission
        $allocateForFractionations = collect();
    }

    return view('loan.allocate-for-fractionation.index', compact('allocateForFractionations', 'company'));
}


// =================== CREATE ===================
public function allocateForFractionationCreate($company)
{
    $loanMasters = LoanMaster::where('blood_bank_name', $company)->get();
    return view('loan.allocate-for-fractionation.create', compact('company', 'loanMasters'));
}

// =================== STORE ===================
public function allocateForFractionationStore(Request $request, $company)
{
    $request->validate([
        'outward_for' => 'required|exists:loan_masters,id',
        'bag_count'   => 'required|integer|min:1',
        'date_time'   => 'required|date',
        'bags.*.bag_id'    => 'required|string|max:255',
        'bags.*.component' => 'required|string|max:255',
    ]);

    $allocate = AllocateForFractionation::create([
        'blood_bank_name' => $company,
        'user_id'         => auth()->user()->id,
        'outward_for'     => $request->outward_for,
        'bag_count'       => $request->bag_count,
        'date_time'       => $request->date_time,
    ]);

    // Save bags
    foreach ($request->bags as $bag) {
        $allocate->bags()->create([
            'bag_id'    => $bag['bag_id'],
            'component' => $bag['component'],
        ]);
    }

    return redirect()->route('allocateForFractionation.allocateForFractionationIndex', ['company' => $company])
                     ->with('success', 'Allocate Fractionation saved successfully!');
}

// =================== EDIT ===================
public function allocateForFractionationEdit($company, $id)
{
    $allocate = AllocateForFractionation::with('bags')->findOrFail($id);
    $loanMasters = LoanMaster::where('blood_bank_name', $company)->get();

    return view('loan.allocate-for-fractionation.edit', compact('allocate', 'company', 'loanMasters'));
}

// =================== UPDATE ===================
public function allocateForFractionationUpdate(Request $request, $company, $id)
{
    $allocate = AllocateForFractionation::with('bags')->findOrFail($id);

    $request->validate([
        'outward_for' => 'required|exists:loan_masters,id',
        'bag_count'   => 'required|integer|min:1',
        'date_time'   => 'required|date',
        'bags.*.bag_id'    => 'required|string|max:255',
        'bags.*.component' => 'required|string|max:255',
    ]);

    // Update main record
    $allocate->update([
        'outward_for' => $request->outward_for,
        'bag_count'   => $request->bag_count,
        'date_time'   => $request->date_time,
    ]);

    $existingBagIds = $allocate->bags->pluck('id')->toArray();
    $newBagIds = [];

    foreach ($request->bags as $bagData) {
        if (isset($bagData['id'])) {
            $bag = AllocateForFractionationBag::find($bagData['id']);
            if ($bag) {
                $bag->update([
                    'bag_id'    => $bagData['bag_id'],
                    'component' => $bagData['component'],
                ]);
                $newBagIds[] = $bag->id;
            }
        } else {
            $bag = $allocate->bags()->create([
                'bag_id'    => $bagData['bag_id'],
                'component' => $bagData['component'],
            ]);
            $newBagIds[] = $bag->id;
        }
    }

    // Delete removed bags
    $bagsToDelete = array_diff($existingBagIds, $newBagIds);
    AllocateForFractionationBag::destroy($bagsToDelete);

    return redirect()->route('allocateForFractionation.allocateForFractionationIndex', ['company' => $company])
                     ->with('success', 'Allocate fractionation updated successfully!');
}

// =================== SHOW ===================
public function allocateForFractionationShow($company, $id)
{
    $allocate = AllocateForFractionation::select(
            'allocate_for_fractionations.*',
            'loan_masters.loan_bank_name'
        )
        ->join('loan_masters', 'allocate_for_fractionations.outward_for', '=', 'loan_masters.id')
        ->where('allocate_for_fractionations.id', $id)
        ->where('allocate_for_fractionations.blood_bank_name', $company)
        ->with('bags')
        ->firstOrFail();

    return view('loan.allocate-for-fractionation.view', compact('allocate', 'company'));
}

// =================== DESTROY ===================
public function allocateForFractionationDestroy($company, $id)
{
    $allocate = AllocateForFractionation::where('blood_bank_name', $company)->findOrFail($id);
    $allocate->delete();

    return redirect()->route('allocateForFractionation.allocateForFractionationIndex', ['company' => $company])
                     ->with('success', 'Allocate for fractionation deleted successfully.');
}


    
    
     // Send for fractionation 
       public function sendForFractionationIndex()
    {
        return view('loan.send-for-fractionation.index');
    }

    // public function sendForFractionationCreate($company)
    // {
    //     $loanOutwards = AllocateForFractionation::select(
    //     'allocate_for_fractionations.*',
    //     'loan_masters.loan_bank_name'
    // )
    // ->join('loan_masters', 'allocate_for_fractionations.outward_for', '=', 'loan_masters.id')
    // ->where('allocate_for_fractionations.blood_bank_name', $company) // optional filter
    // ->with('bags') // eager load bags
    // ->get();

    //     return view('loan.send-for-fractionation.create',compact('loanOutwards'));
    // }
    
 

public function sendForFractionationCreate($company)
{
    $user = Auth::user();

    $company = strtolower(preg_replace('/\s+/', '', $company));

    // Permissions
    $canViewAll  = PermissionHelper::check('send_fraction_view_all') ||
                   strtolower($user->is_admin) === 'admin';

    $canViewBank = PermissionHelper::check('send_fraction_view_bank') ||
                   strtolower($user->role_id) === 'admin';

    $canViewOwn  = PermissionHelper::check('send_fraction_view_own');

    // Base query
    $query = AllocateForFractionation::select(
                'allocate_for_fractionations.*',
                'loan_masters.loan_bank_name'
            )
            ->join('loan_masters', 'allocate_for_fractionations.outward_for', '=', 'loan_masters.id')
            ->with('bags')
            ->orderBy('allocate_for_fractionations.id', 'desc');

    // Apply conditions
    if ($canViewAll) {

        // ✅ SUPER ADMIN → VIEW ALL
        $loanOutwards = $query->get();

    } elseif ($canViewBank) {

        // ✅ ADMIN ROLE → VIEW ONLY SAME BANK
        $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name));

        $loanOutwards = $query
            ->whereRaw(
                "LOWER(REPLACE(allocate_for_fractionations.blood_bank_name,' ','')) = ?",
                [$userBank]
            )
            ->get();

    } elseif ($canViewOwn) {

        // ✅ VIEW ONLY CREATED BY USER
        $loanOutwards = $query
            ->where('allocate_for_fractionations.user_id', $user->id)
            ->get();

    } else {

        // ❌ NO PERMISSION
        $loanOutwards = collect();
    }

    return view('loan.send-for-fractionation.create', compact('loanOutwards', 'company'));
}


    public function sendForFractionationEdit()
    {
        return view('loan.send-for-fractionation.edit');
    }

    public function sendForFractionationShow()
    {
        return view('loan.send-for-fractionation.view');
    }
}
