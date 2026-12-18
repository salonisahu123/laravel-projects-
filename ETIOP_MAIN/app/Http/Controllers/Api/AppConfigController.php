<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AppSetting;
use App\Models\Shop;
use Illuminate\Support\Facades\Validator;

class AppConfigController extends Controller
{
    /**
     * API 1. Dynamic Admin Pricing & Configuration API
     * GET /api/app-config
     */
    public function getAppConfig()
    {
        $config = AppSetting::getAppConfig();

        return response()->json([
            'success' => true,
            'data'    => $config
        ], 200);
    }

    /**
     * API 2. Category-Wise Registration Fee Verification API
     * GET /api/check-category-fee?category_id={id}&type={private|public|government}&user_id={optional_id}
     */
    public function checkCategoryFee(Request $request)
    {
        $type = strtolower(trim($request->query('type', $request->query('category_type', 'private'))));
        $categoryId = $request->query('category_id');
        $userId = $request->query('user_id');

        $config = AppSetting::getAppConfig();
        $rules = $config['shop_pricing_rules'];

        // Retrieve rule for selected type
        $rule = $rules[$type] ?? [
            'is_free' => false,
            'fee' => 999,
            'subscription_required' => true,
        ];

        // 1. Check if configured as Free
        if (!empty($rule['is_free']) || (int) $rule['fee'] === 0) {
            $formattedType = match ($type) {
                'government' => 'Government office',
                'public'     => 'Public spot',
                default      => ucfirst($type) . ' listing',
            };

            return response()->json([
                'success'          => true,
                'requires_payment' => false,
                'amount'           => 0,
                'message'          => "{$formattedType} registration is free"
            ], 200);
        }

        // 2. Check if user qualifies for Free Trial / Introductory quota
        if ($userId) {
            $userShopsCount = Shop::where('shop_owner_id', $userId)
                ->where('shop_status', '!=', 'rejected')
                ->count();
                
            $maxFreeShops = (int) $config['max_free_shops_per_user'];

            if ($config['free_trial_enabled'] && $userShopsCount < $maxFreeShops) {
                return response()->json([
                    'success'          => true,
                    'requires_payment' => false,
                    'amount'           => 0,
                    'message'          => 'Free registration applied under introductory quota'
                ], 200);
            }
        }

        // 3. Paid Registration Required
        $fee = (int) $rule['fee'];
        return response()->json([
            'success'          => true,
            'requires_payment' => true,
            'amount'           => $fee,
            'message'          => 'Payment is required for this registration'
        ], 200);
    }

    /**
     * Admin Endpoint: Update Pricing & Rules
     * POST /api/admin/update-app-config or web admin form
     */
    public function updateAppConfig(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'shop_pricing_rules'      => 'required|array',
            'free_trial_enabled'      => 'required',
            'max_free_shops_per_user' => 'required|integer|min:0'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors()
            ], 422);
        }

        AppSetting::set('shop_pricing_rules', $request->shop_pricing_rules);
        AppSetting::set('free_trial_enabled', filter_var($request->free_trial_enabled, FILTER_VALIDATE_BOOLEAN) ? 'true' : 'false');
        AppSetting::set('max_free_shops_per_user', (string) $request->max_free_shops_per_user);

        return response()->json([
            'success' => true,
            'message' => 'Configuration updated successfully',
            'data'    => AppSetting::getAppConfig()
        ], 200);
    }

    /**
     * Admin Blade Web View: Pricing & Registration Settings
     * GET /admin/pricing-settings
     */
    public function adminPricingView()
    {
        $config = AppSetting::getAppConfig();
        return view('backend.settings.pricing', compact('config'));
    }

    /**
     * Admin Blade Web Save: Pricing & Registration Settings
     * POST /admin/pricing-settings
     */
    public function adminPricingSave(Request $request)
    {
        $rules = [
            'private' => [
                'is_free'               => $request->input('private_is_free') === '1',
                'fee'                   => (int) $request->input('private_fee', 0),
                'subscription_required' => $request->input('private_subscription_required') === '1',
            ],
            'public' => [
                'is_free'               => $request->input('public_is_free') === '1',
                'fee'                   => (int) $request->input('public_fee', 0),
                'subscription_required' => $request->input('public_subscription_required') === '1',
            ],
            'government' => [
                'is_free'               => $request->input('government_is_free') === '1',
                'fee'                   => (int) $request->input('government_fee', 0),
                'subscription_required' => $request->input('government_subscription_required') === '1',
            ],
        ];

        AppSetting::set('shop_pricing_rules', $rules);
        AppSetting::set('free_trial_enabled', $request->input('free_trial_enabled') === '1' ? 'true' : 'false');
        AppSetting::set('max_free_shops_per_user', (string) $request->input('max_free_shops_per_user', 1));

        return redirect()->back()->with('success', 'Pricing and registration configuration updated successfully.');
    }
}
