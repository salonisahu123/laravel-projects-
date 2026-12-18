<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ComponentTestingPrice;
use App\Models\WhatsappRecharge;
use Illuminate\Http\Request;
  use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use App\Helpers\PermissionHelper;
use App\Helpers\WhatsAppHelper;
use App\Models\Donor;
use Carbon\Carbon;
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

public function updateProfileSettings(Request $request, $company)
{
    $user = Auth::user();
    if (strtolower($user->is_admin) === 'blood_bank') {
        $user->share_donor_thankyou = $request->has('share_donor_thankyou') ? 1 : 0;
        $user->save();
        return back()->with('success', 'Settings updated successfully.');
    }
    return back()->with('error', 'Unauthorized.');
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
            'current_password' => ['required', 'current_password'],
            'new_password'     => ['required', 'min:8', 'confirmed'],
        ]);

        $user = Auth::user();

        // Update password securely
        $user->password = Hash::make($request->new_password);
        if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'password_show')) {
            $user->password_show = null;
        }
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

    $canViewOwn  = PermissionHelper::check('component_view_own') ||
                   strtolower($user->is_admin) === 'blood_bank';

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

    $canAddAll  = PermissionHelper::check('component_add') ||
                   strtolower($user->is_admin) === 'admin';

    $canAddOwn = PermissionHelper::check('component_add') ||
                 strtolower($user->is_admin) === 'blood_bank';

    $query = DB::table('users')->where('is_admin', 'Blood_Bank');

    if ($canAddAll) {
        $bloodBanks = $query->get();
    } elseif ($canAddOwn) {
        // If they have component_add or are blood_bank, they can only add for their own bank
        $bloodBanks = $query
            ->whereRaw(
                "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
                [$userBank]
            )
            ->get();
    } else {
        abort(403, 'You do not have permission to add component pricing.');
    }

    $masterComponents = \App\Models\ComponentTestingMaster::where('type', 'component')->orderBy('name')->get();
    $masterTestings = \App\Models\ComponentTestingMaster::where('type', 'testing')->orderBy('name')->get();

    return view(
        'admin-settings.component-testing-pricing.create',
        compact('bloodBanks', 'company', 'masterComponents', 'masterTestings')
    );
}





public function storePricing(Request $request, $company)
{
    $user = Auth::user();
    if (!PermissionHelper::check('component_add') && strtolower($user->is_admin) !== 'admin' && strtolower($user->is_admin) !== 'blood_bank') {
        abort(403, 'You do not have permission to add component pricing.');
    }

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
        $user = Auth::user();
        if (!PermissionHelper::check('component_edit') && strtolower($user->is_admin) !== 'admin' && strtolower($user->is_admin) !== 'blood_bank') {
            abort(403, 'You do not have permission to edit component pricing.');
        }

        $query = DB::table('users')->where('is_admin', 'Blood_Bank');
        if (strtolower($user->is_admin) === 'admin' || PermissionHelper::check('component_edit')) {
            $bloodBanks = $query->get();
        } else {
            $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name));
            $bloodBanks = $query->whereRaw("LOWER(REPLACE(blood_bank_name,' ','')) = ?", [$userBank])->get();
        }
        
        $pricing = ComponentTestingPrice::findOrFail($id);
        return view('admin-settings.component-testing-pricing.edit', compact('pricing', 'company','bloodBanks'));
    }

   
    public function updatePricing(Request $request, $company, $id)
    {
        $user = Auth::user();
        if (!PermissionHelper::check('component_edit') && strtolower($user->is_admin) !== 'admin' && strtolower($user->is_admin) !== 'blood_bank') {
            abort(403, 'You do not have permission to edit component pricing.');
        }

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
        $user = Auth::user();
        if (!PermissionHelper::check('component_delete') && strtolower($user->is_admin) !== 'admin' && strtolower($user->is_admin) !== 'blood_bank') {
            abort(403, 'You do not have permission to delete component pricing.');
        }

        $price = ComponentTestingPrice::findOrFail($id);
        $price->delete();

        return redirect()->route('pricing.indexPricing', ['company' => $company])
                         ->with('success', 'Price deleted successfully!');
    }
    
    
    public function showWhatsupPage($company)
    {
        $user = Auth::user();
        $isAdmin = strtolower($user->is_admin) === 'admin';
        
        $bloodBankUser = WhatsAppHelper::resolveBloodBankUser($user);
        $quota = WhatsAppHelper::getQuota($user);

        if (!$isAdmin && (!$bloodBankUser || !$bloodBankUser->is_whatsapp_allowed)) {
            abort(403, 'Unauthorized access to WhatsApp messaging.');
        }

        $normalizedCompany = strtolower(str_replace(' ', '', $company));

        $query = Donor::where('donors.donor_type', 'VOLUNTARY')
            ->where('donors.status', '!=', 'inactive')
            ->leftJoin('users', 'donors.user_id', '=', 'users.id')
            ->leftJoin('donor_journeys', 'donors.id', '=', 'donor_journeys.donor_id')
            ->select(
                'donors.id',
                'donors.unique_number',
                'donors.mobile',
                'donors.blood_group',
                'donors.gender',
                'donors.dob',
                'donors.donation_date',
                'donors.last_donated',
                'donors.created_at',
                'donors.step',
                'donors.status',
                'donors.blood_bank_name',
                DB::raw("MAX(donor_journeys.blood_group_validate_date) as bg_validated_date"),
                DB::raw("MAX(donor_journeys.ttd_validation_date) as ttd_validated_date"),
                DB::raw("
                    TRIM(
                        CONCAT(
                            COALESCE(donors.prefix, ''), ' ',
                            COALESCE(donors.first_name, ''), ' ',
                            COALESCE(donors.middle_name, ''), ' ',
                            COALESCE(donors.last_name, '')
                        )
                    ) as name
                ")
            )
            ->groupBy(
                'donors.id',
                'donors.unique_number',
                'donors.mobile',
                'donors.blood_group',
                'donors.gender',
                'donors.dob',
                'donors.donation_date',
                'donors.last_donated',
                'donors.created_at',
                'donors.step',
                'donors.status',
                'donors.blood_bank_name',
                'donors.prefix',
                'donors.first_name',
                'donors.middle_name',
                'donors.last_name'
            );

        if (!$isAdmin) {
            $query->where(function($q) use ($normalizedCompany, $user) {
                $q->whereRaw("LOWER(REPLACE(donors.blood_bank_name, ' ', '')) = ?", [$normalizedCompany])
                  ->orWhere('donors.user_id', $user->id);
            });
        }

        $donors = $query->get()->map(function ($donor) {
            $lastDonatedDate = $donor->donation_date ?: ($donor->last_donated ?: $donor->created_at);
            $daysSinceDonation = 90;
            if ($lastDonatedDate) {
                try {
                    $daysSinceDonation = Carbon::parse($lastDonatedDate)->diffInDays(now());
                } catch (\Exception $e) {
                    $daysSinceDonation = 90;
                }
            }

            $donor->days_since_donation = $daysSinceDonation;
            $donor->is_eligible = $daysSinceDonation >= 90;
            
            $isBirthdayToday = false;
            $isBirthdayMonth = false;
            if ($donor->dob) {
                try {
                    $dobCarbon = Carbon::parse($donor->dob);
                    $isBirthdayToday = $dobCarbon->format('m-d') === now()->format('m-d');
                    $isBirthdayMonth = $dobCarbon->format('m') === now()->format('m');
                } catch (\Exception $e) {}
            }
            $donor->is_birthday_today = $isBirthdayToday;
            $donor->is_birthday_month = $isBirthdayMonth;

            $donor->has_test_reports = (!empty($donor->bg_validated_date) && !empty($donor->ttd_validated_date));
            $donor->has_certificate = (!empty($donor->donation_date) || $donor->step === 'completed' || $donor->step === 'step3_done');

            return $donor;
        });

        $templates = WhatsAppHelper::getTemplates($bloodBankUser->blood_bank_name ?? $company);

        return view('admin-settings.whatsup.create', compact('company', 'donors', 'quota', 'bloodBankUser', 'templates'));
    }

    public function MessageSend(Request $request, $company)
    {
        $request->validate([
            'mobiles'       => 'required',
            'message'       => 'required|string',
            'campaign_type' => 'nullable|string',
            'image'         => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        $mobiles = json_decode($request->mobiles, true);
        $messageTemplate = $request->message;

        if (!is_array($mobiles) || count($mobiles) === 0) {
            return back()->with('error', 'No donors selected.');
        }

        $invalidMobiles = [];
        $cleanMobiles = [];
        foreach ($mobiles as $mobile) {
            $clean = preg_replace('/\D/', '', $mobile);
            if (strlen($clean) > 10) {
                $clean = substr($clean, -10);
            }
            if (strlen($clean) !== 10) {
                $invalidMobiles[] = $mobile;
            } else {
                $cleanMobiles[] = $clean;
            }
        }

        if (count($invalidMobiles) > 0) {
            return back()->with('error', count($invalidMobiles) . ' selected donor(s) have invalid mobile numbers (must be exactly 10 digits). Invalid numbers: ' . implode(', ', array_slice($invalidMobiles, 0, 5)) . (count($invalidMobiles) > 5 ? '...' : '') . '. Please deselect them.');
        }

        $user = Auth::user();
        $isAdmin = strtolower($user->is_admin) === 'admin';
        $bloodBankUser = WhatsAppHelper::resolveBloodBankUser($user);
        $bankName = $bloodBankUser ? ($bloodBankUser->blood_bank_name ?: $company) : $company;
        $requiredQuota = count($cleanMobiles);

        if (!$isAdmin) {
            if (!$bloodBankUser || !$bloodBankUser->is_whatsapp_allowed) {
                return back()->with('error', "WhatsApp messaging is not authorized for your blood bank.");
            }
            $availableQuota = (int) ($bloodBankUser->whatsapp_quota ?? 0);
            if ($availableQuota < $requiredQuota) {
                return back()->with('error', "Insufficient WhatsApp quota. You need {$requiredQuota} credits but have {$availableQuota}. Please request a recharge.");
            }
        }
        
        // Handle Image Upload
        $imageUrl = null;
        if ($request->hasFile('image')) {
            $imageName = time().'_whatsapp.'.$request->image->extension();  
            $request->image->move(public_path('whatsapp_images'), $imageName);
            $imageUrl = asset('whatsapp_images/' . $imageName);
        }

        // Fetch donor records to personalize dynamic templates
        $donors = Donor::whereIn('mobile', $cleanMobiles)
            ->get()
            ->keyBy(function ($d) {
                $clean = preg_replace('/\D/', '', $d->mobile);
                return strlen($clean) > 10 ? substr($clean, -10) : $clean;
            });

        $sentCount = 0;
        $failedCount = 0;

        foreach ($cleanMobiles as $mobile) {
            $donor = $donors->get($mobile);
            $personalizedMessage = $messageTemplate;

            if ($donor) {
                $personalizedMessage = WhatsAppHelper::formatDonorMessage($messageTemplate, $donor, $bankName);
            } else {
                $personalizedMessage = str_replace(
                    ['<Donor Name>', '{{Donor Name}}', '{Donor Name}', '{{1}}', '<Blood bank name>', '<Blood Bank Name>', 'Blood bank Name', 'Blood Bank Name'],
                    ['Valued Donor', 'Valued Donor', 'Valued Donor', 'Valued Donor', $bankName, $bankName, $bankName, $bankName],
                    $messageTemplate
                );
            }

            $donorImageUrl = $imageUrl;

            $result = WhatsAppHelper::send($mobile, $personalizedMessage, $donorImageUrl, $bloodBankUser);
            if ($result['success']) {
                $sentCount++;
            } else {
                $failedCount++;
            }
        }

        if ($sentCount > 0) {
            return back()->with('success', "{$sentCount} WhatsApp message(s) sent successfully." . ($failedCount > 0 ? " ({$failedCount} failed to deliver)" : ""));
        }

        return back()->with('error', 'Failed to send WhatsApp messages. Please check gateway connection or recharge quota.');
    }


    // WhatsApp Recharge Logic
    public function requestRecharge(Request $request, $company)
    {
        $request->validate([
            'requested_quota' => 'required|integer|min:1|max:100000',
        ]);

        WhatsappRecharge::create([
            'user_id' => Auth::id(),
            'requested_quota' => $request->requested_quota,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Recharge request submitted to Super Admin.');
    }

    public function viewRecharges($company)
    {
        $user = Auth::user();
        if (strtolower($user->is_admin) !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $recharges = WhatsappRecharge::with('user', 'approver')->orderBy('created_at', 'desc')->get();
        $bloodBanks = User::where('is_admin', 'Blood_Bank')->get();
        return view('admin-settings.whatsup.recharges', compact('recharges', 'company', 'bloodBanks'));
    }

    public function approveRecharge(Request $request, $company, $id)
    {
        $user = Auth::user();
        if (strtolower($user->is_admin) !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $recharge = WhatsappRecharge::findOrFail($id);
        if ($recharge->status === 'pending') {
            $recharge->status = 'approved';
            $recharge->approved_by = Auth::id();
            $recharge->save();

            $bloodBank = User::find($recharge->user_id);
            if ($bloodBank) {
                $bloodBank->whatsapp_quota += $recharge->requested_quota;
                $bloodBank->save();
            }
            return back()->with('success', 'Recharge approved successfully.');
        }

        return back()->with('error', 'Request is not pending.');
    }

    public function rejectRecharge(Request $request, $company, $id)
    {
        $user = Auth::user();
        if (strtolower($user->is_admin) !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $recharge = WhatsappRecharge::findOrFail($id);
        if ($recharge->status === 'pending') {
            $recharge->status = 'rejected';
            $recharge->approved_by = Auth::id();
            $recharge->save();
            return back()->with('success', 'Recharge rejected.');
        }

        return back()->with('error', 'Request is not pending.');
    }

    public function manualRecharge(Request $request, $company)
    {
        $user = Auth::user();
        if (strtolower($user->is_admin) !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'blood_bank_id' => 'required|exists:users,id',
            'requested_quota' => 'required|integer|min:1|max:1000000',
        ]);

        WhatsappRecharge::create([
            'user_id' => $request->blood_bank_id,
            'requested_quota' => $request->requested_quota,
            'status' => 'approved',
            'approved_by' => Auth::id(),
        ]);

        $bloodBank = User::find($request->blood_bank_id);
        if ($bloodBank) {
            $bloodBank->whatsapp_quota += $request->requested_quota;
            $bloodBank->save();
        }

        return back()->with('success', 'Manual recharge applied successfully.');
    }

    public function toggleWhatsappAccess(Request $request, $company, $id)
    {
        $user = Auth::user();
        if (strtolower($user->is_admin) !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $bloodBank = User::findOrFail($id);
        
        $bloodBank->wa_custom_msg = $request->has('wa_custom_msg');
        $bloodBank->wa_thankyou_msg = $request->has('wa_thankyou_msg');
        $bloodBank->wa_thankyou_test_cert_msg = $request->has('wa_thankyou_test_cert_msg');
        $bloodBank->wa_validate_msg = $request->has('wa_validate_msg');
        $bloodBank->wa_birthday_msg = $request->has('wa_birthday_msg');
        $bloodBank->wa_eligible_donor_msg = $request->has('wa_eligible_donor_msg');
        $bloodBank->wa_donor_registration_msg = $request->has('wa_donor_registration_msg');

        $bloodBank->wa_patient_invoice_msg = $request->has('wa_patient_invoice_msg');
        $bloodBank->wa_bgv_msg = $request->has('wa_bgv_msg');
        $bloodBank->wa_blood_issue_msg = $request->has('wa_blood_issue_msg');
        $bloodBank->wa_patient_registration_msg = $request->has('wa_patient_registration_msg');

        // Check if ANY permission is granted. If so, global access is true.
        $hasAnyAccess = $bloodBank->wa_custom_msg || 
                        $bloodBank->wa_thankyou_msg || 
                        $bloodBank->wa_thankyou_test_cert_msg || 
                        $bloodBank->wa_validate_msg || 
                        $bloodBank->wa_birthday_msg || 
                        $bloodBank->wa_eligible_donor_msg || 
                        $bloodBank->wa_donor_registration_msg || 
                        $bloodBank->wa_patient_invoice_msg || 
                        $bloodBank->wa_bgv_msg || 
                        $bloodBank->wa_blood_issue_msg || 
                        $bloodBank->wa_patient_registration_msg;

        $bloodBank->is_whatsapp_allowed = $hasAnyAccess;
        $bloodBank->save();

        return back()->with('success', 'WhatsApp permissions for ' . $bloodBank->blood_bank_name . ' have been updated.');
    }

    public function manualBarcodeView($company)
    {
        return view('admin-settings.barcode-manual', compact('company'));
    }

    public function manualBarcodePrint(Request $request, $company)
    {
        $request->validate([
            'barcode_id' => 'required|string|max:50',
            'copies'     => 'required|numeric|min:1|max:10',
            'type'       => 'required|in:donor,patient,camp,other'
        ]);

        $barcodeId = $request->barcode_id;
        $copies    = (int) $request->copies;
        $type      = $request->type;

        // Audit Log
        \DB::table('audit_logs')->insert([
            'user_name'      => auth()->user()->name ?? 'System',
            'blood_bank_name'=> $company,
            'action'         => 'Manual Barcode Print (' . $type . '): ' . $barcodeId . ' x' . $copies,
            'created_at'     => now()
        ]);

        return view('admin-settings.barcode-manual-print', compact('barcodeId', 'copies', 'company', 'type'));
    }
}
