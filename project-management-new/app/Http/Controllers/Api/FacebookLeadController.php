<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Models\Lead;
use App\Models\AppSetting;


class FacebookLeadController extends Controller
{
    public function fetchLeads(Request $request)
    {

        // Webhook verification
        if (
            $request->get('hub_mode') === 'subscribe' &&
            $request->get('hub_verify_token') === '123456'
        ) {
            return response($request->get('hub_challenge'), 200);
        }

        $data = $request->all();
        Log::info('Webhook Hit', $data);

        $leadId = $data['entry'][0]['changes'][0]['value']['leadgen_id'] ?? null;

        if (!$leadId) {
            return response()->json(['success' => false], 200);
        }

        // Duplicate lead check
        if (Lead::where('fb_lead_id', $leadId)->exists()) {
            Log::info('Duplicate Lead Skipped: ' . $leadId);
            return response()->json(['success' => true], 200);
        }

        // $pageToken = env('FB_PAGE_TOKEN');
        $pageToken = AppSetting::where('key','FB_PAGE_TOKEN')->value('value');

        // STEP 1: Fetch Lead Data
        $response = Http::get("https://graph.facebook.com/v25.0/{$leadId}?fields=ad_id,form_id,field_data&access_token={$pageToken}");
        $leadData = $response->json();

        Log::info('Lead Data:', $leadData);

        // STEP 2: Detect Platform (Facebook / Instagram)
        $platform = 'facebook';

        if (isset($leadData['ad_id'])) {

            $adId = $leadData['ad_id'];

            $adResponse = Http::get("https://graph.facebook.com/v25.0/{$adId}?fields=adset{targeting{publisher_platforms}}&access_token={$pageToken}");

            $adData = $adResponse->json();

            Log::info('Ad Data:', $adData);

            if (isset($adData['adset']['targeting']['publisher_platforms'])) {

                $platforms = $adData['adset']['targeting']['publisher_platforms'];

                if (in_array('instagram', $platforms)) {
                    $platform = 'instagram';
                }
            }
        }

        Log::info('Platform Detected: ' . $platform);

        // STEP 3: Get lead_source_id dynamically
        $leadSource = DB::table('lead_sources')
            ->whereRaw('LOWER(source_name) = ?', [strtolower($platform)])
            ->first();

        $lead_source_id = $leadSource->id ?? null;

        // STEP 4: Extract fields
        $fields = collect($leadData['field_data'] ?? [])->mapWithKeys(function ($item) {
            return [$item['name'] => $item['values'][0] ?? null];
        });

        Log::info('Lead Fields:', $fields->toArray());

        // STEP 5: Save Lead
        Lead::create([
            'fb_lead_id' => $leadId,
            'name' => $fields['full_name'] ?? null,
            'phone' => $fields['phone_number'] ?? null,
            'email' => $fields['email'] ?? null,
            'company_name' => $fields['business_name'] ?? null,
            'city' => $fields['city'] ?? null,
            'description' => $fields['what_do_you_need_help_with?'] ?? null,

            'lead_source_id' => $lead_source_id,
            'lead_status_id' => 15,
            'country' => 'India',
            'owner_id' => 1,
        ]);

        return response()->json(['success' => true], 200);
    }
}