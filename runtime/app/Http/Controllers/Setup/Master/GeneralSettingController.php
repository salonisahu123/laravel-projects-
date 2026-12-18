<?php

namespace App\Http\Controllers\Setup\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\GeneralSetting;

class GeneralSettingController extends Controller
{
    public function index()
    {
        $business_id = Auth::user()->active_business_id;
        $setting = GeneralSetting::where('business_id', $business_id)->first();
        $letterTemplates = \App\Models\LetterTemplate::where('business_id', $business_id)->where('is_active', 1)->get();
        
        return view('admin.setup.General_settings.index', compact('setting', 'letterTemplates'));
    }

    public function store(Request $request)
    {
        $business_id = Auth::user()->active_business_id;
        
        // Ensure the record exists
        $setting = GeneralSetting::firstOrCreate(['business_id' => $business_id]);

        if ($request->has('section')) {
            $section = $request->section;

            if ($section === 'bank_details') {
                $setting->update($request->only([
                    'bank_name', 'bank_branch', 'bank_ifsc', 'bank_account_no', 'corporate_id'
                ]));
            } elseif ($section === 'statutory_info') {
                $setting->update($request->only([
                    'pan', 'tan', 'gstin', 'esi_registration', 'pf_registration', 'shop_act_registration', 'labour_act_registration'
                ]));
            } elseif ($section === 'lifecycle_options') {
                $setting->update([
                    'default_probation_period' => $request->default_probation_period ?? 90,
                    'default_notice_period' => $request->default_notice_period ?? 30,
                    'auto_confirm' => $request->has('auto_confirm') ? 1 : 0,
                    'notify_employee' => $request->has('notify_employee') ? 1 : 0,
                    'notify_manager' => $request->has('notify_manager') ? 1 : 0,
                    'confirmation_letter_template' => $request->confirmation_letter_template,
                ]);
            } elseif ($section === 'additional_info') {
                $additionalInfo = [];
                for ($i = 1; $i <= 10; $i++) {
                    $fieldName = $request->input("custom_field_{$i}_name");
                    $fieldLabel = $request->input("custom_field_{$i}_label");
                    
                    // We need to keep the structure consistent, even if it's empty, 
                    // or just save the filled ones. 
                    // To map correctly to Field 1, Field 2 etc. in the UI loop, we should probably store them with fixed indices or just keep the ones that are filled.
                    // The previous code just appended them. Let's keep it simple.
                    $additionalInfo[] = [
                        'name' => $fieldName ?? '',
                        'label' => $fieldLabel ?? ''
                    ];
                }
                $setting->update(['additional_info_fields' => $additionalInfo]);
            }
        }

        return redirect()->back()->with('success', 'Section updated successfully.');
    }
}
