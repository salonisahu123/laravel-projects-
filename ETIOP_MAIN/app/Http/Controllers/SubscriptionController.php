<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionDetail;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Razorpay\Api\Api;
use App\Models\RazorpaySubscription;
use App\Models\UserWalletTransaction;
use Illuminate\Support\Facades\DB;
use App\Models\PaymentDetail;
 use App\Models\UserWallet;
use App\Models\WalletWithdraw;
use App\Models\Shop;
use App\Models\User;
use App\Models\AppSetting;

class SubscriptionController extends Controller
{
    

public function withdraw(Request $request)
{
    $request->validate([
        'user_id' => 'required|exists:users,id',
        'upi_id' => 'required',
        'amount' => 'required|numeric|min:1'
    ]);

    try {

        DB::beginTransaction();

        $wallet = UserWallet::where('user_id', $request->user_id)
            ->lockForUpdate()
            ->first();

        if (!$wallet) {

            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => 'Wallet not found'
            ]);
        }

        if ($wallet->balance < $request->amount) {

            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => 'Insufficient balance'
            ]);
        }

        /*
        =====================================
        Razorpay payout code goes here
        =====================================
        */

        // Deduct amount from wallet
        $wallet->decrement('balance', $request->amount);

        // Save withdrawal history
      
UserWalletTransaction::create([
    'user_id' => $request->user_id,
    'type' => 'withdraw',
    'amount' => $request->amount,
    'coins' => 0,
    'reference_id' => null,
    'description' => 'Withdraw ₹'.$request->amount.' to UPI ID '.$request->upi_id,
]);



        DB::commit();

        return response()->json([
            'status' => true,
            'message' => 'Amount transferred successfully'
        ]);

    } catch (\Exception $e) {

        DB::rollBack();

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ]);
    }
}



public function webhook(Request $request)
{
    $signature = $request->header('X-Razorpay-Signature');

    $payload = $request->getContent();

    $generatedSignature = hash_hmac(
        'sha256',
        $payload,
        env('RAZORPAY_WEBHOOK_SECRET')
    );

    if (!hash_equals($generatedSignature, $signature)) {

        return response()->json([
            'success' => false,
            'message' => 'Invalid webhook signature'
        ], 400);
    }

    $event = $request['event'];

    switch ($event) {

        /*
        |--------------------------------------------------------------------------
        | SUBSCRIPTION AUTHENTICATED
        |--------------------------------------------------------------------------
        */

       case 'subscription.authenticated':

    $subscriptionId = $request['payload']['subscription']['entity']['id'];

    $subscription = RazorpaySubscription::where(
        'razorpay_subscription_id',
        $subscriptionId
    )->first();

    if (!$subscription) {
        break;
    }

    // Prevent duplicate first activation
    $alreadyExists = PaymentDetail::where(
        'razorpay_subscription_id',
        $subscriptionId
    )
    ->whereNull('razorpay_payment_id')
    ->exists();

    if ($alreadyExists) {
        break;
    }

    DB::transaction(function () use ($subscription, $subscriptionId) {

        $payment = PaymentDetail::create([

            'user_id' => $subscription->user_id,

            'subscription_id' => null,

            'razorpay_subscription_id' => $subscriptionId,

            'razorpay_payment_id' => null,

            'amount' => 1,

            'wallet_used' => 0,

            'razorpay_amount' => 1,

            'currency' => 'INR',

            'payment_status' => 'paid',

            'payment_type' => 'subscription',

            'plan_name' => $subscription->plan_name,

            'plan_duration' => 1,

            'plan_duration_type' => 'month'
        ]);

        // Activate 30-day subscription immediately
        self::activateSubscriptionPlan($payment);

        $subscription->update([

            'status' => 'authenticated',

            'authenticated_at' => now(),

            'started_at' => now()
        ]);
    });

    break;

        /*
        |--------------------------------------------------------------------------
        | SUBSCRIPTION ACTIVATED
        |--------------------------------------------------------------------------
        */

       case 'subscription.activated':

    $subscriptionId = $request['payload']['subscription']['entity']['id'];

    RazorpaySubscription::where(
        'razorpay_subscription_id',
        $subscriptionId
    )->update([
        'status' => 'active'
    ]);

    break;

        /*
        |--------------------------------------------------------------------------
        | SUBSCRIPTION CHARGED (MONTHLY RENEWAL)
        |--------------------------------------------------------------------------
        */

        case 'subscription.charged':

            $subscriptionId =
                $request['payload']['subscription']['entity']['id'];

            $paymentId =
                $request['payload']['payment']['entity']['id'];

            $subscription = RazorpaySubscription::where(
                'razorpay_subscription_id',
                $subscriptionId
            )->first();

            if (!$subscription) {
                break;
            }

            $alreadyExists = PaymentDetail::where(
                'razorpay_payment_id',
                $paymentId
            )->exists();

            if ($alreadyExists) {
                break;
            }

            $amount =
                $request['payload']['payment']['entity']['amount'] / 100;

            $currency =
                $request['payload']['payment']['entity']['currency'];

            DB::transaction(function () use (
                $subscription,
                $subscriptionId,
                $paymentId,
                $amount,
                $currency
            ) {

                $payment = PaymentDetail::create([

                    'user_id' => $subscription->user_id,

                    'subscription_id' => null,

                    'razorpay_subscription_id' => $subscriptionId,

                    'razorpay_payment_id' => $paymentId,

                    'amount' => $amount,

                    'wallet_used' => 0,

                    'razorpay_amount' => $amount,

                    'currency' => $currency,

                    'payment_status' => 'paid',

                    'payment_type' => 'subscription',

                    'plan_name' => $subscription->plan_name,

                    'plan_duration' => 1,

                    'plan_duration_type' => 'month'
                ]);

                self::activateSubscriptionPlan($payment);

                $subscription->update([
                    'status' => 'active',
                    'started_at' => $subscription->started_at ?? now()
                ]);
            });

            break;


        /*
        |--------------------------------------------------------------------------
        | SUBSCRIPTION HALTED
        |--------------------------------------------------------------------------
        */

       case 'subscription.halted':

    $subscriptionId = $request['payload']['subscription']['entity']['id'];

    $subscription = RazorpaySubscription::where(
        'razorpay_subscription_id',
        $subscriptionId
    )->first();

    if ($subscription) {

        SubscriptionDetail::where('user_id', $subscription->user_id)
            ->where('status', 'active')
            ->update([
                'status' => 'halted'
            ]);

        Shop::where('shop_owner_id', $subscription->user_id)
            ->update([
                'payment_status' => 'inactive'
            ]);

        $subscription->update([
            'status' => 'halted'
        ]);
    }

    break;


        /*
        |--------------------------------------------------------------------------
        | SUBSCRIPTION CANCELLED
        |--------------------------------------------------------------------------
        */

       case 'subscription.cancelled':

    $subscriptionId = $request['payload']['subscription']['entity']['id'];

    $subscription = RazorpaySubscription::where(
        'razorpay_subscription_id',
        $subscriptionId
    )->first();

    if ($subscription) {

        SubscriptionDetail::where('user_id', $subscription->user_id)
            ->where('status', 'active')
            ->update([
                'status' => 'expired'
            ]);

        Shop::where('shop_owner_id', $subscription->user_id)
            ->update([
                'payment_status' => 'inactive'
            ]);

        $subscription->update([
            'status' => 'cancelled'
        ]);
    }

    break;


        /*
        |--------------------------------------------------------------------------
        | SUBSCRIPTION COMPLETED
        |--------------------------------------------------------------------------
        */

        case 'subscription.completed':

    $subscriptionId = $request['payload']['subscription']['entity']['id'];

    $subscription = RazorpaySubscription::where(
        'razorpay_subscription_id',
        $subscriptionId
    )->first();

    if ($subscription) {

        SubscriptionDetail::where('user_id', $subscription->user_id)
            ->where('status', 'active')
            ->update([
                'status' => 'expired'
            ]);

        Shop::where('shop_owner_id', $subscription->user_id)
            ->update([
                'payment_status' => 'inactive'
            ]);

        $subscription->update([
            'status' => 'completed'
        ]);
    }

    break;


        /*
        |--------------------------------------------------------------------------
        | PAYMENT FAILED
        |--------------------------------------------------------------------------
        */

        case 'payment.failed':

            $paymentId =
                $request['payload']['payment']['entity']['id'];

            PaymentDetail::where(
                'razorpay_payment_id',
                $paymentId
            )->update([
                'payment_status' => 'failed'
            ]);

            break;

        default:
            break;
    }

    return response()->json([
        'success' => true
    ]);
}
public function createSubscription(Request $request)
{
$request->validate([
'user_id' => 'required|exists:users,id',
'plan_name' => 'required'
]);


$planId = 'plan_T6FKTaPEGaCUmF';

switch ($request->plan_name) {

    case 'Professional':
     $planId = 'plan_T6FKTaPEGaCUmF';
        break;

    default:
        return response()->json([
            'status' => false,
            'message' => 'Invalid plan'
        ]);
}

$existing = RazorpaySubscription::where(
    'user_id',
    $request->user_id
)
->whereIn('status', [
    'created',
    'authenticated',
    'active'
])
->first();

if ($existing) {

    return response()->json([
        'status' => true,
        'subscription_id' =>
            $existing->razorpay_subscription_id,
        'key' => env('RAZORPAY_KEY')
    ]);
}

$api = new Api(
    env('RAZORPAY_KEY'),
    env('RAZORPAY_SECRET')
);

// $subscription = $api->subscription->create([

//     'plan_id' => $planId,

//     'customer_notify' => 1,

//     'total_count' => 100
// ]);

$subscription = $api->subscription->create([
    'plan_id'         => $planId,
    'customer_notify' => 1,
    'total_count'     => 100,
    'start_at'        => now()->addDays(30)->timestamp
]);
RazorpaySubscription::create([

    'user_id' => $request->user_id,

    'razorpay_subscription_id' => $subscription['id'],

    'razorpay_plan_id' => $planId,

    'plan_name' => $request->plan_name,

    'status' => 'created'
]);

return response()->json([

    'status' => true,

    'subscription_id' => $subscription['id'],

    'key' => env('RAZORPAY_KEY')
]);


}


// public function verifySubscription(Request $request)
// {
//     $request->validate([
//         'razorpay_subscription_id' => 'required|string',
//         'razorpay_payment_id'      => 'required|string',
//         'razorpay_signature'       => 'required|string',
//     ]);

//     // Verify Razorpay Signature
//     $generatedSignature = hash_hmac(
//         'sha256',
//         $request->razorpay_payment_id . '|' . $request->razorpay_subscription_id,
//         env('RAZORPAY_SECRET')
//     );

//     if (!hash_equals($generatedSignature, $request->razorpay_signature)) {
//         return response()->json([
//             'status'  => false,
//             'message' => 'Invalid Razorpay signature.'
//         ], 400);
//     }

//     // Find Subscription
//     $subscription = RazorpaySubscription::where(
//         'razorpay_subscription_id',
//         $request->razorpay_subscription_id
//     )->first();

//     if (!$subscription) {
//         return response()->json([
//             'status'  => false,
//             'message' => 'Subscription not found.'
//         ], 404);
//     }

//     // Prevent duplicate verification
//     if ($subscription->status === 'active' || $subscription->status === 'authenticated') {
//         return response()->json([
//             'status'  => true,
//             'message' => 'Subscription already verified.'
//         ]);
//     }

//     // Only update status
//     $subscription->update([
//         'status'            => 'authenticated',
//         'authenticated_at'  => now(),
        
//     ]);

//     return response()->json([
//         'status'  => true,
//         'message' => 'Subscription verified successfully.'
//     ]);
// }

public static function activateSubscriptionPlan($payment)
{
    DB::transaction(function () use ($payment) {

        $subscription = SubscriptionDetail::where('user_id', $payment->user_id)
            ->where('status', 'active')
            ->latest()
            ->first();

        if (!$subscription) {

            // First activation (₹1)

            $startDate = now();

            switch ($payment->plan_duration_type) {

                case 'day':
                    $expiry = $startDate->copy()->addDays($payment->plan_duration);
                    break;

                case 'month':
                    $expiry = $startDate->copy()->addMonths($payment->plan_duration);
                    break;

                case 'year':
                    $expiry = $startDate->copy()->addYears($payment->plan_duration);
                    break;

                default:
                    $expiry = $startDate->copy()->addMonth();
            }

            $subscription = SubscriptionDetail::create([

                'user_id' => $payment->user_id,

                'plan_name' => $payment->plan_name,

                'plan_price' => $payment->amount,

                'plan_duration' => $payment->plan_duration,

                'plan_duration_type' => $payment->plan_duration_type,

                'plan_start_from' => $startDate,

                'plan_expiry_date' => $expiry,

                'features' => $payment->features
                    ? json_decode($payment->features, true)
                    : null,

                'status' => 'active'
            ]);

        } else {

            // Monthly auto renewal

            $startDate = Carbon::parse($subscription->plan_expiry_date);

            if ($startDate->lt(now())) {
                $startDate = now();
            }

            switch ($payment->plan_duration_type) {

                case 'day':
                    $expiry = $startDate->copy()->addDays($payment->plan_duration);
                    break;

                case 'month':
                    $expiry = $startDate->copy()->addMonths($payment->plan_duration);
                    break;

                case 'year':
                    $expiry = $startDate->copy()->addYears($payment->plan_duration);
                    break;

                default:
                    $expiry = $startDate->copy()->addMonth();
            }

            $subscription->update([

                'plan_price' => $payment->amount,

                'plan_start_from' => now(),

                'plan_expiry_date' => $expiry,

                'features' => $payment->features
                    ? json_decode($payment->features, true)
                    : $subscription->features,

                'status' => 'active'
            ]);
        }

        $payment->update([

            'subscription_id' => $subscription->id
        ]);

        Shop::where('shop_owner_id', $payment->user_id)
            ->update([
                'payment_status' => 'active'
            ]);
    });
}
    public static function activatePlan($payment)
    {
        /*
        |--------------------------------------------------------------------------
        | EXPIRE OLD ACTIVE SUBSCRIPTIONS
        |--------------------------------------------------------------------------
        */

        SubscriptionDetail::where('user_id', $payment->user_id)
            ->where('status', 'active')
            ->update([
                'status' => 'expired'
            ]);

        $startDate = Carbon::today();

        /*
        |--------------------------------------------------------------------------
        | CALCULATE EXPIRY DATE
        |--------------------------------------------------------------------------
        */

        if ($payment->plan_duration_type == 'day') {

            $expiry = $startDate->copy()
                ->addDays($payment->plan_duration);

        } elseif ($payment->plan_duration_type == 'month') {

            $expiry = $startDate->copy()
                ->addMonths($payment->plan_duration);

        } else {

            $expiry = $startDate->copy()
                ->addYears($payment->plan_duration);
        }

        /*
        |--------------------------------------------------------------------------
        | CREATE SUBSCRIPTION
        |--------------------------------------------------------------------------
        */

        $subscription = SubscriptionDetail::create([

            'user_id' => $payment->user_id,

            'plan_name' => $payment->plan_name,

            'plan_price' => $payment->amount,

            'plan_duration' => $payment->plan_duration,

            'plan_duration_type' => $payment->plan_duration_type,

            'plan_start_from' => $startDate,

            'plan_expiry_date' => $expiry,

            'features' => $payment->features
                ? json_decode($payment->features, true)
                : null,

            'status' => 'active'
        ]);

        /*
        |--------------------------------------------------------------------------
        | UPDATE PAYMENT DETAILS
        |--------------------------------------------------------------------------
        */

        $payment->update([
            'subscription_id' => $subscription->id
        ]);

        return $subscription;
    }

    /**
     * API 4: Active User Subscription Details API
     * GET /api/user-active-subscription/{user_id}
     */
    public function userActiveSubscription($userId)
    {
        $user = User::find($userId);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found'
            ], 404);
        }

        // 1. Fetch user's latest active subscription
        $subscription = SubscriptionDetail::where('user_id', $userId)
            ->where('status', 'active')
            ->whereDate('plan_expiry_date', '>=', Carbon::today())
            ->latest()
            ->first();

        // 2. Count existing shops owned by this user (excluding rejected)
        $usedShops = Shop::where('shop_owner_id', $userId)
            ->where('shop_status', '!=', 'rejected')
            ->count();

        // 3. Fallback / Default pricing config from admin settings
        $appConfig = AppSetting::getAppConfig();
        $maxFreeQuota = (int) ($appConfig['max_free_shops_per_user'] ?? 1);

        // ==========================================
        // CASE A: User has an Active Paid/Trial Plan
        // ==========================================
        if ($subscription) {
            $features = is_array($subscription->features)
                ? $subscription->features
                : json_decode($subscription->features ?? '[]', true);

            $allowedShops = $features['allowed_shops'] ?? match (strtolower($subscription->plan_name)) {
                'basic', 'starter'       => 1,
                'standard', 'silver'     => 3,
                'premium', 'gold', 'pro' => 5,
                default                  => 5,
            };

            $allowedCategoryTypes = $features['allowed_category_types'] ?? [
                'private',
                'public',
                'government'
            ];

            $remainingShops = max(0, $allowedShops - $usedShops);

            return response()->json([
                'success' => true,
                'data'    => [
                    'user_id'                => (int) $userId,
                    'subscription_status'    => 'active',
                    'plan_name'              => $subscription->plan_name,
                    'start_date'             => $subscription->plan_start_from ? Carbon::parse($subscription->plan_start_from)->format('Y-m-d') : null,
                    'expiry_date'            => $subscription->plan_expiry_date ? Carbon::parse($subscription->plan_expiry_date)->format('Y-m-d') : null,
                    'allowed_shops'          => (int) $allowedShops,
                    'used_shops'             => (int) $usedShops,
                    'remaining_shops'        => (int) $remainingShops,
                    'allowed_category_types' => $allowedCategoryTypes,
                ]
            ], 200);
        }

        // ==========================================
        // CASE B: Inactive or Expired Subscription
        // ==========================================
        $expiredSub = SubscriptionDetail::where('user_id', $userId)
            ->where(function ($q) {
                $q->where('status', 'expired')
                  ->orWhereDate('plan_expiry_date', '<', Carbon::today());
            })
            ->latest()
            ->first();

        $status = $expiredSub ? 'expired' : 'inactive';
        $remainingShops = max(0, $maxFreeQuota - $usedShops);

        return response()->json([
            'success' => true,
            'data'    => [
                'user_id'                => (int) $userId,
                'subscription_status'    => $status,
                'plan_name'              => $expiredSub ? ($expiredSub->plan_name . ' (Expired)') : 'Free Access',
                'start_date'             => $expiredSub && $expiredSub->plan_start_from ? Carbon::parse($expiredSub->plan_start_from)->format('Y-m-d') : null,
                'expiry_date'            => $expiredSub && $expiredSub->plan_expiry_date ? Carbon::parse($expiredSub->plan_expiry_date)->format('Y-m-d') : null,
                'allowed_shops'          => (int) $maxFreeQuota,
                'used_shops'             => (int) $usedShops,
                'remaining_shops'        => (int) $remainingShops,
                'allowed_category_types' => ['public', 'government'],
            ]
        ], 200);
    }

    /**
     * Check Subscription Status (Supports GET and POST)
     * GET/POST /api/check-subscription-status
     */
    public function checkSubscriptionStatus(Request $request)
    {
        $userId = $request->input('user_id', $request->query('user_id'));

        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => 'user_id is required'
            ], 422);
        }

        $user = User::find($userId);
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found'
            ], 404);
        }

        $activeSub = SubscriptionDetail::where('user_id', $userId)
            ->where('status', 'active')
            ->whereDate('plan_expiry_date', '>=', Carbon::today())
            ->latest()
            ->first();

        $hasActiveSubscription = (bool) $activeSub;

        // Check Free Access eligibility
        $appConfig = AppSetting::getAppConfig();
        $shopsCount = Shop::where('shop_owner_id', $userId)
            ->where('shop_status', '!=', 'rejected')
            ->count();
        $maxFreeQuota = (int) ($appConfig['max_free_shops_per_user'] ?? 1);

        $hasFreeAccess = ($appConfig['free_trial_enabled'] && $shopsCount < $maxFreeQuota) || ($shopsCount === 0);
        $canAddShop = ($hasActiveSubscription || $hasFreeAccess);

        return response()->json([
            'success' => true,
            'data'    => [
                'user_id'                 => (int) $userId,
                'has_active_subscription' => $hasActiveSubscription,
                'has_free_access'         => $hasFreeAccess,
                'can_add_shop'            => $canAddShop,
                'redirect_target'         => $canAddShop ? 'add_shop' : 'subscription_plans',
                'active_subscription'     => $activeSub ? [
                    'id'               => $activeSub->id,
                    'plan_name'        => $activeSub->plan_name,
                    'plan_start_from'  => $activeSub->plan_start_from ? Carbon::parse($activeSub->plan_start_from)->format('Y-m-d') : null,
                    'plan_expiry_date' => $activeSub->plan_expiry_date ? Carbon::parse($activeSub->plan_expiry_date)->format('Y-m-d') : null,
                ] : null,
                'shops_count'             => $shopsCount,
                'max_free_shops'          => $maxFreeQuota,
            ]
        ], 200);
    }
}