<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ComponentTestingPrice;
use Illuminate\Http\Request;
  use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use App\Helpers\PermissionHelper;
class AdminController extends Controller
{

public function profile($company)
{
    $user = Auth::user();

    // Load counts using relations
    $user->loadCount([
        'donors',
        'patients',
        'donorJourneysValidated',
        'bloodGroupTestedJourneys',
        'bloodGroupValidatedJourneys',
        'ttdTestedJourneys',
        'ttdValidatedJourneys',
        'ttdMovedJourneys',
        'patientJourneysValidated',
        'patientJourneysAllocated',
        'patientJourneysIssued',
        'patientJourneysBloodIssued',
        'patientJourneysCrossMatched',
    ]);

    return view('auth.profile', compact('user','company'));
}


    
     public function showChangePasswordForm($company)
    {
        return view('auth.change-password', compact('company'));
    }

    /* ================================
     | Update Password
     ================================ */
    public function updatePassword(Request $request, $company)
    {
        $request->validate([
            
            'new_password'     => ['required', 'min:8', 'confirmed'],
        ]);

        $user = Auth::user();

    
        // Update password
        $user->password = Hash::make($request->new_password);
           $user->password_show = $request->new_password;
        $user->save();

        return redirect()
            ->route('password.change', ['company' => $company])
            ->with('success', 'Password changed successfully');
    }
    public function index($company)
    {
        return view('admin-settings.index');
    }

    //   public function indexPricing($company)
    // {
    //     $bloodBanksPricing = DB::table('component_testing_prices')->where('blood_bank_name',$company)->get();
    //     return view('admin-settings.component-testing-pricing.index',compact('bloodBanksPricing'));
    // }
  

public function indexPricing($company)
{
    $user = Auth::user();

    // Normalize names
    $company = strtolower(preg_replace('/\s+/', '', $company));
    $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name));

    // 🔐 Permissions (Component-based)
    $canViewAll  = PermissionHelper::check('component_view_all') ||
                   strtolower($user->is_admin) === 'admin';

    $canViewBank = PermissionHelper::check('component_view_bank') ||
                   strtolower($user->role_id) === 'admin';

    $canViewOwn  = PermissionHelper::check('component_view_own');

    // Base query
    $query = DB::table('component_testing_prices');

    /**
     * 🔐 APPLY FILTERS
     */
    if ($canViewAll) {

        // ✅ SUPER ADMIN → ALL
        $bloodBanksPricing = $query->get();

    } elseif ($canViewBank || $canViewOwn) {

        // ✅ BANK / OWN → ONLY SAME BLOOD BANK
        $bloodBanksPricing = $query
            ->whereRaw(
                "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
                [$userBank]
            )
            ->get();

    } else {

        // ❌ NO PERMISSION
        abort(403, 'You do not have permission to view component pricing.');
    }

    return view(
        'admin-settings.component-testing-pricing.index',
        compact('bloodBanksPricing', 'company')
    );
}
 //     public function createPricing($company)
    // {
    //     $bloodBanks = DB::table('users')->where('is_admin','Blood_Bank')->get(); // Assuming blood_banks table exists
    //     return view('admin-settings.component-testing-pricing.create', compact('bloodBanks', 'company'));
    // }
    
//     public function createPricing($company)
// {
//     $user = Auth::user();

//     // Normalize
//     $company  = strtolower(preg_replace('/\s+/', '', $company));
//     $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name));

//     // 🔐 Permissions (Component)
//     $canViewAll  = PermissionHelper::check('blood_bank_m_view_all') ||
//                   strtolower($user->is_admin) === 'admin';

//     $canViewBank = PermissionHelper::check('blood_bank_m_view_bank') ||
//                   strtolower($user->role_id) === 'admin';

//     $canViewOwn  = PermissionHelper::check('blood_bank_m_view_own');

//     // Base query → Blood banks
//     $query = DB::table('users')
//         ->where('is_admin', 'Blood_Bank');

//     /**
//      * 🔐 APPLY FILTERS
//      */
//     if ($canViewAll) {

//         // ✅ SUPER ADMIN → ALL BLOOD BANKS
//         $bloodBanks = $query->get();

//     } elseif ($canViewBank || $canViewOwn) {

//         // ✅ BANK / OWN → ONLY USER'S BLOOD BANK
//         $bloodBanks = $query
//             ->whereRaw(
//                 "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
//                 [$userBank]
//             )
//             ->get();

//     } else {

//         // ❌ NO PERMISSION
//         abort(403, 'You do not have permission to create component pricing.');
//     }

//     return view(
//         'admin-settings.component-testing-pricing.create',
//         compact('bloodBanks', 'company')
//     );
// }
    
public function createPricing($company)
{
    $user = Auth::user();

    $company  = strtolower(preg_replace('/\s+/', '', $company));
    $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name));

    $canViewAll  = PermissionHelper::check('blood_bank_m_view_all') ||
                   strtolower($user->is_admin) === 'admin';

    $canViewBank = PermissionHelper::check('blood_bank_m_view_bank') ||
                   strtolower($user->role_id) === 'admin';

    $canViewOwn  = PermissionHelper::check('blood_bank_m_view_own');

    $query = DB::table('users')->where('is_admin', 'Blood_Bank');

    if ($canViewAll) {
        $bloodBanks = $query->get();
    } elseif ($canViewBank || $canViewOwn) {
        $bloodBanks = $query
            ->whereRaw(
                "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
                [$userBank]
            )
            ->get();
    } else {
        abort(403);
    }

    return view(
        'admin-settings.component-testing-pricing.create',
        compact('bloodBanks', 'company')
    );
}





public function storePricing(Request $request, $company)
{
    $request->validate([
        'blood_bank_name' => 'required',
        'type' => 'required|in:component,testing',
        'name' => 'required|string|max:255',
        'price' => 'required|numeric|min:0',
    ]);

    DB::table('component_testing_prices')->updateOrInsert(
        [
            'blood_bank_name' => $request->blood_bank_name,
            'type'            => $request->type,
            'name'            => $request->name,
        ],
        [
            'price'      => $request->price,
            'updated_at' => now(),
            'created_at' => now(),
        ]
    );

    return redirect()
        ->route('pricing.indexPricing', ['company' => $company])
        ->with('success', 'Pricing saved successfully!');
}


public function getExistingNames(Request $request)
{
    $bank = strtolower(preg_replace('/\s+/', '', $request->blood_bank_name));
    $type = strtolower($request->type);

    $names = DB::table('component_testing_prices')
        ->whereRaw(
            "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
            [$bank]
        )
        ->whereRaw('LOWER(type) = ?', [$type])
        ->pluck('name')
        ->toArray();

    return response()->json($names);
}




  /**
     * Show a single price record.
     */
    public function showPricing($company, $id)
    {
        $pricing = ComponentTestingPrice::findOrFail($id);
        return view('admin-settings.component-testing-pricing.show', compact('pricing', 'company'));
    }

    /**
     * Show edit form.
     */
    public function editPricing($company, $id)
    {
        $bloodBanks = DB::table('users')->where('is_admin','Blood_Bank')->get(); // 
        $pricing = ComponentTestingPrice::findOrFail($id);
        return view('admin-settings.component-testing-pricing.edit', compact('pricing', 'company','bloodBanks'));
    }

   
    public function updatePricing(Request $request, $company, $id)
    {
        $price = ComponentTestingPrice::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'type' => 'required|string|max:100',
        ]);

        $price->update($validated);

        return redirect()->route('pricing.indexPricing', ['company' => $company])
                         ->with('success', 'Price updated successfully!');
    }

    /**
     * Delete record.
     */
    public function destroyPricing($company, $id)
    {
        $price = ComponentTestingPrice::findOrFail($id);
        $price->delete();

        return redirect()->route('pricing.indexPricing', ['company' => $company])
                         ->with('success', 'Price deleted successfully!');
    }
    
    
     public function showWhatsupPage($company)
{
    $donors = \App\Models\Donor::where('donor_type', 'VOLUNTARY')
        ->select(
            'id',
            'mobile',
            DB::raw("
                TRIM(
                    CONCAT(
                        COALESCE(prefix, ''), ' ',
                        COALESCE(first_name, ''), ' ',
                        COALESCE(middle_name, ''), ' ',
                        COALESCE(last_name, '')
                    )
                ) as name
            ")
        )
        ->get();

    return view('admin-settings.whatsup.create', compact('company', 'donors'));
}

public function MessageSend(Request $request, $company)
{
    $request->validate([
        'mobiles' => 'required',
        'message' => 'required|string',
    ]);

    $mobiles = json_decode($request->mobiles, true);
    $message = $request->message;

    if (!is_array($mobiles) || count($mobiles) === 0) {
        return back()->with('error', 'No donors selected.');
    }

    $apiKey = '132906ec45da4aadb896c2e2698fa3e2';

    foreach ($mobiles as $mobile) {

        $url = "http://web.cloudwhatsapp.com/wapp/api/send";

        Http::get($url, [
            'apikey' => $apiKey,
            'mobile' => $mobile,
            'msg'    => $message,
        ]);
    }

    return back()->with('success', 'WhatsApp message sent successfully.');
}


}
