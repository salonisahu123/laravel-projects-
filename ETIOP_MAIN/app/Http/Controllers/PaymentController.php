<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WalletTransaction;
use App\Models\User;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

use Illuminate\Support\Facades\DB;
use App\Models\PaymentDetail;

class PaymentController extends Controller
{
  
    
     public function getWalletHistory(Request $request, $user_id)
    {
        $user = User::find($user_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found'
            ], 404);
        }

        $query = WalletTransaction::where('user_id', $user_id);


        // 📄 Pagination
        $transactions = $query
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status' => true,
            'user_id' => $user->id,
            'wallet_balance' => $user->wallet,
            'transactions' => $transactions
        ]);
    }


public function purchasePackage(Request $request)
{
    $user = User::find($request->user_id);

    if (!$user) {
        return response()->json(['error' => 'User not found'], 400);
    }

    // ========================
    // EXPIRY DATE
    // ========================
    $expiryDate = Carbon::now();

    if ($request->duration_type === 'annual') {
        $expiryDate->addYear();
    } elseif ($request->duration_type === 'monthly') {
        $expiryDate->addMonth();
    }

    // ========================
    // PAYMENT ENTRY
    // ========================
    $payment = Payment::create([
        'user_id' => $user->id,
        'amount' => $request->amount,
        'duration_type' => $request->duration_type,
        'order_id' => $request->order_id,
        'trasaction_id' => $request->transaction_id,
        'payment_date' => now(),
        'status' => 'success'
    ]);

    User::where('id', $user->id)->update([
        'payment_status' => 'active',
        'expiry_date' => $expiryDate
    ]);

    // ========================
    // WALLET CREDIT (₹10)
    // ========================
    $user->increment('wallet', 10);

    WalletTransaction::create([
        'user_id' => $user->id,
        'type' => 'credit',
        'amount' => 10,
        'source' => 'package_purchase',
        'reference_id' => $request->order_id
    ]);

    // ========================
    // COINS DEBIT
    // ========================
    if ($request->filled('coins') && $request->coins > 0) {
        $user->decrement('coins', $request->coins);

        WalletTransaction::create([
            'user_id' => $user->id,
            'type' => 'debit',
            'amount' => $request->coins,
            'source' => 'coins_used',
            'reference_id' => $request->order_id
        ]);
    }

    // ========================
    // WALLET DEBIT
    // ========================
    if ($request->filled('wallet') && $request->wallet > 0) {
        $user->decrement('wallet', $request->wallet);

        WalletTransaction::create([
            'user_id' => $user->id,
            'type' => 'debit',
            'amount' => $request->wallet,
            'source' => 'wallet_used',
            'reference_id' => $request->order_id
        ]);
    }

    // ========================
    // REFERRER CREDIT
    // ========================
    if ($request->referral_code) {
        $referrer = User::where('referral_code', $request->referral_code)->first();

        if ($referrer) {
            $referrer->increment('wallet', 10);

            WalletTransaction::create([
                'user_id' => $referrer->id,
                'type' => 'credit',
                'amount' => 10,
                'source' => 'referral_bonus',
                'reference_id' => $request->order_id
            ]);
        }
    }

    return response()->json([
        'status' => true,
        'message' => 'Package purchased successfully',
        'payment' => $payment,
        'wallet_balance' => $user->fresh()->wallet
    ]);
}



public function getPaymentHistory(Request $request)
{
    // Fetch the user
    $user = User::find($request->user_id);

    if (!$user) {
        return response()->json(['error' => 'User not found'], 400);
    }

    // Fetch payment history for the user
    $payments = Payment::where('user_id', $request->user_id)
                ->orderBy('payment_date', 'desc')
                ->get();

    return response()->json([
        'message' => 'Payment history retrieved successfully',
        'payments' => $payments
    ]);
}

// public function createOrder(Request $request)
//     {
//         $request->validate([
//             'user_id' => 'required|exists:users,id',
//             'amount' => 'required|numeric|min:1'
//         ]);

//         $response = Http::withBasicAuth(
//                 env('RAZORPAY_KEY'),
//                 env('RAZORPAY_SECRET')
//             )
//             ->post('https://api.razorpay.com/v1/orders', [
//                 'amount' => $request->amount * 100, // convert to paisa
//                 'currency' => 'INR',
//                 'receipt' => 'receipt_' . time()
//             ]);

//         if (!$response->successful()) {
//             return response()->json([
//                 'status' => false,
//                 'message' => 'Failed to create Razorpay order'
//             ], 500);
//         }

//         $orderData = $response->json();

//         // Save order in DB
//         PaymentDetail::create([
//             'user_id' => $request->user_id,
//             'razorpay_order_id' => $orderData['id'],
//             'amount' => $request->amount,
//             'payment_status' => 'created'
//         ]);

//         return response()->json([
//             'status' => true,
//             'order_id' => $orderData['id'],
//             'amount' => $request->amount,
//             'currency' => 'INR',
//             'key' => env('RAZORPAY_KEY')
//         ]);
//     }

//     /**
//      * Verify Razorpay Payment Signature (Manual)
//      */
//     public function verifyPayment(Request $request)
//     {
//         $request->validate([
//             'razorpay_order_id' => 'required',
//             'razorpay_payment_id' => 'required',
//             'razorpay_signature' => 'required'
//         ]);

//         $generated_signature = hash_hmac(
//             'sha256',
//             $request->razorpay_order_id . "|" . $request->razorpay_payment_id,
//             env('RAZORPAY_SECRET')
//         );

//         if ($generated_signature == $request->razorpay_signature) {

//             $payment = PaymentDetail::where('razorpay_order_id', $request->razorpay_order_id)->first();

//             if (!$payment) {
//                 return response()->json([
//                     'status' => false,
//                     'message' => 'Payment record not found'
//                 ]);
//             }

//             $payment->update([
//                 'razorpay_payment_id' => $request->razorpay_payment_id,
//                 'razorpay_signature' => $request->razorpay_signature,
//                 'payment_status' => 'paid'
//             ]);

//             return response()->json([
//                 'status' => true,
//                 'message' => 'Payment verified successfully'
//             ]);

//         } else {

//             return response()->json([
//                 'status' => false,
//                 'message' => 'Invalid payment signature'
//             ]);
//         }
//     }

// public function createOrder(Request $request)
// {
//     $request->validate([
//         'user_id' => 'required|exists:users,id',
//         'amount' => 'required|numeric|min:1'
//     ]);

//     $userId = $request->user_id;
//     $planAmount = $request->amount;

//     $wallet = \App\Models\UserWallet::where('user_id', $userId)->first();
//     $walletBalance = $wallet->balance ?? 0;

//     // ✅ CASE 1: FULL WALLET
//     if ($walletBalance >= $planAmount) {

//         DB::transaction(function() use ($wallet, $userId, $planAmount) {

//             $wallet->balance -= $planAmount;
//             $wallet->save();

//             \App\Models\UserWalletTransaction::create([
//                 'user_id' => $userId,
//                 'type' => 'subscription_paid_wallet',
//                 'amount' => $planAmount,
//                 'description' => 'Full wallet payment'
//             ]);

//             \App\Models\PaymentDetail::create([
//                 'user_id' => $userId,
//                 'amount' => $planAmount,
//                 'wallet_used' => $planAmount,
//                 'razorpay_amount' => 0,
//                 'payment_status' => 'paid'
//             ]);
//         });

//         return response()->json([
//             'status' => true,
//             'message' => 'Paid fully from wallet'
//         ]);
//     }

//     // ✅ CASE 2: PARTIAL WALLET + RAZORPAY

//     $walletUsed = min($walletBalance, $planAmount);
//     $razorpayAmount = $planAmount - $walletUsed;

//     $response = Http::withBasicAuth(
//         env('RAZORPAY_KEY'),
//         env('RAZORPAY_SECRET')
//     )->post('https://api.razorpay.com/v1/orders', [
//         'amount' => $razorpayAmount * 100,
//         'currency' => 'INR',
//         'receipt' => 'receipt_' . time()
//     ]);

//     if (!$response->successful()) {
//         return response()->json([
//             'status' => false,
//             'message' => 'Failed to create Razorpay order'
//         ]);
//     }

//     $orderData = $response->json();

//     \App\Models\PaymentDetail::create([
//         'user_id' => $userId,
//         'razorpay_order_id' => $orderData['id'],
//         'amount' => $planAmount,
//         'wallet_used' => $walletUsed, // 🔹 NOT deducted yet
//         'razorpay_amount' => $razorpayAmount,
//         'payment_status' => 'created'
//     ]);

//     return response()->json([
//         'status' => true,
//         'order_id' => $orderData['id'],
//         'wallet_used' => $walletUsed,
//         'payable_online' => $razorpayAmount,
//         'key' => env('RAZORPAY_KEY')
//     ]);
// }
public function createOrder(Request $request)
{
    $request->validate([

        'user_id' => 'required|exists:users,id',

        'amount' => 'required|numeric|min:1',

        'plan_name' => 'required',

        'plan_duration' => 'required|integer',

        'plan_duration_type' => 'required|in:day,month,year',

        'features' => 'nullable|array',

        'use_wallet' => 'required|boolean'
    ]);

    $userId = $request->user_id;

    $planAmount = $request->amount;

    $useWallet = $request->use_wallet;

    $wallet = \App\Models\UserWallet::firstOrCreate(
        ['user_id' => $userId],
        ['balance' => 0]
    );

    $walletBalance = $wallet->balance ?? 0;

    /*
    |--------------------------------------------------------------------------
    | DIRECT ONLINE PAYMENT
    |--------------------------------------------------------------------------
    */

    if (!$useWallet) {

        $walletUsed = 0;

        $razorpayAmount = $planAmount;

    } else {

        /*
        |--------------------------------------------------------------------------
        | FULL WALLET PAYMENT
        |--------------------------------------------------------------------------
        */

        if ($walletBalance >= $planAmount) {

            DB::transaction(function () use (
                $wallet,
                $request,
                $userId,
                $planAmount
            ) {

                $wallet->decrement('balance', $planAmount);

                \App\Models\UserWalletTransaction::create([

                    'user_id' => $userId,

                    'type' => 'subscription_paid_wallet',

                    'amount' => $planAmount,

                    'description' => 'Subscription paid fully from wallet'
                ]);

                $payment = PaymentDetail::create([

                    'user_id' => $userId,

                    'amount' => $planAmount,

                    'wallet_used' => $planAmount,

                    'razorpay_amount' => 0,

                    'payment_status' => 'paid',

                    'payment_type' => 'subscription',

                    'plan_name' => $request->plan_name,

                    'plan_duration' => $request->plan_duration,

                    'plan_duration_type' => $request->plan_duration_type,

                    'features' => json_encode($request->features)
                ]);

                /*
                |--------------------------------------------------------------------------
                | ACTIVATE SUBSCRIPTION
                |--------------------------------------------------------------------------
                */

                \App\Http\Controllers\SubscriptionController::activatePlan($payment);
            });

            return response()->json([

                'status' => true,

                'payment_type' => 'wallet',

                'message' => 'Subscription activated successfully'
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | PARTIAL WALLET
        |--------------------------------------------------------------------------
        */

        $walletUsed = min($walletBalance, $planAmount);

        $razorpayAmount = $planAmount - $walletUsed;
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE RAZORPAY ORDER
    |--------------------------------------------------------------------------
    */

    $response = Http::withBasicAuth(
        env('RAZORPAY_KEY'),
        env('RAZORPAY_SECRET')
    )->post('https://api.razorpay.com/v1/orders', [

        'amount' => $razorpayAmount * 100,

        'currency' => 'INR',

        'receipt' => 'receipt_' . time()
    ]);

    if (!$response->successful()) {

        return response()->json([

            'status' => false,

            'message' => 'Failed to create Razorpay order'
        ]);
    }

    $orderData = $response->json();

    /*
    |--------------------------------------------------------------------------
    | SAVE PAYMENT ENTRY
    |--------------------------------------------------------------------------
    */

    PaymentDetail::create([

        'user_id' => $userId,

        'razorpay_order_id' => $orderData['id'],

        'amount' => $planAmount,

        'wallet_used' => $walletUsed,

        'razorpay_amount' => $razorpayAmount,

        'payment_status' => 'created',

        'payment_type' => 'subscription',

        'plan_name' => $request->plan_name,

        'plan_duration' => $request->plan_duration,

        'plan_duration_type' => $request->plan_duration_type,

        'features' => json_encode($request->features)
    ]);

    return response()->json([

        'status' => true,

        'order_id' => $orderData['id'],

        'wallet_used' => $walletUsed,

        'payable_online' => $razorpayAmount,

        'key' => env('RAZORPAY_KEY')
    ]);
}
// public function verifyPayment(Request $request)
// {
//     $request->validate([
//         'razorpay_order_id' => 'required',
//         'razorpay_payment_id' => 'required',
//         'razorpay_signature' => 'required'
//     ]);

//     $generated_signature = hash_hmac(
//         'sha256',
//         $request->razorpay_order_id . "|" . $request->razorpay_payment_id,
//         env('RAZORPAY_SECRET')
//     );

//     if ($generated_signature != $request->razorpay_signature) {
//         return response()->json([
//             'status' => false,
//             'message' => 'Invalid signature'
//         ]);
//     }

//     DB::transaction(function() use ($request) {

//         $payment = \App\Models\PaymentDetail::where(
//             'razorpay_order_id',
//             $request->razorpay_order_id
//         )->firstOrFail();

//         $payment->update([
//             'razorpay_payment_id' => $request->razorpay_payment_id,
//             'razorpay_signature' => $request->razorpay_signature,
//             'payment_status' => 'paid'
//         ]);

//         // 🔹 NOW deduct wallet safely
//         if ($payment->wallet_used > 0) {

//             $wallet = \App\Models\UserWallet::where(
//                 'user_id',
//                 $payment->user_id
//             )->first();

//             if ($wallet && $wallet->balance >= $payment->wallet_used) {

//                 $wallet->balance -= $payment->wallet_used;
//                 $wallet->save();

//                 \App\Models\UserWalletTransaction::create([
//                     'user_id' => $payment->user_id,
//                     'type' => 'subscription_wallet_deducted',
//                     'amount' => $payment->wallet_used,
//                     'description' => 'Wallet deducted after Razorpay success'
//                 ]);
//             }
//         }

//         // 🔹 Activate subscription here
//     });

//     return response()->json([
//         'status' => true,
//         'message' => 'Payment verified & wallet deducted'
//     ]);
// }
public function createWalletOrder(Request $request)
{
    $request->validate([
        'user_id' => 'required|exists:users,id',
        'amount' => 'required|numeric|min:1'
    ]);

    $userId = $request->user_id;
    $amount = $request->amount;

    $response = Http::withBasicAuth(
        env('RAZORPAY_KEY'),
        env('RAZORPAY_SECRET')
    )->post('https://api.razorpay.com/v1/orders', [
        'amount' => $amount * 100,
        'currency' => 'INR',
        'receipt' => 'wallet_' . time()
    ]);

    if (!$response->successful()) {
        return response()->json([
            'status' => false,
            'message' => 'Failed to create Razorpay order'
        ]);
    }

    $orderData = $response->json();

    \App\Models\PaymentDetail::create([
        'user_id' => $userId,
        'razorpay_order_id' => $orderData['id'],
        'amount' => $amount,
        'wallet_used' => 0,
        'razorpay_amount' => $amount,
        'payment_type' => 'wallet_recharge',
        'payment_status' => 'created'
    ]);

    return response()->json([
        'status' => true,
        'order_id' => $orderData['id'],
        'amount' => $amount,
        'key' => env('RAZORPAY_KEY')
    ]);
}
// public function verifyPayment(Request $request)
// {
//     $request->validate([
//         'razorpay_order_id' => 'required',
//         'razorpay_payment_id' => 'required',
//         'razorpay_signature' => 'required'
//     ]);

//     $generated_signature = hash_hmac(
//         'sha256',
//         $request->razorpay_order_id . "|" . $request->razorpay_payment_id,
//         env('RAZORPAY_SECRET')
//     );

//     if ($generated_signature != $request->razorpay_signature) {
//         return response()->json([
//             'status' => false,
//             'message' => 'Invalid signature'
//         ]);
//     }

//     DB::transaction(function() use ($request) {

//         $payment = \App\Models\PaymentDetail::where(
//             'razorpay_order_id',
//             $request->razorpay_order_id
//         )->firstOrFail();

//         $payment->update([
//             'razorpay_payment_id' => $request->razorpay_payment_id,
//             'razorpay_signature' => $request->razorpay_signature,
//             'payment_status' => 'paid'
//         ]);

//         // 🔥 CASE 1: Wallet Recharge
//         if ($payment->payment_type == 'wallet_recharge') {

//             $wallet = \App\Models\UserWallet::firstOrCreate(
//                 ['user_id' => $payment->user_id],
//                 ['balance' => 0]
//             );

//             $wallet->balance += $payment->amount;
//             $wallet->save();

//             \App\Models\UserWalletTransaction::create([
//                 'user_id' => $payment->user_id,
//                 'type' => 'wallet_recharge',
//                 'amount' => $payment->amount,
//                 'description' => 'Wallet recharge via Razorpay'
//             ]);

//             return;
//         }

//         // 🔥 CASE 2: Subscription Payment (Partial Wallet Case)
//         if ($payment->wallet_used > 0) {

//             $wallet = \App\Models\UserWallet::where(
//                 'user_id',
//                 $payment->user_id
//             )->first();

//             if ($wallet && $wallet->balance >= $payment->wallet_used) {

//                 $wallet->balance -= $payment->wallet_used;
//                 $wallet->save();

//                 \App\Models\UserWalletTransaction::create([
//                     'user_id' => $payment->user_id,
//                     'type' => 'subscription_wallet_deducted',
//                     'amount' => $payment->wallet_used,
//                     'description' => 'Wallet deducted after Razorpay success'
//                 ]);
//             }
//         }

//         // Activate subscription here
//     });

//     return response()->json([
//         'status' => true,
//         'message' => 'Payment verified successfully'
//     ]);
// }
// public function verifyPayment(Request $request)
// {
//     $request->validate([
//         'razorpay_order_id' => 'required',
//         'razorpay_payment_id' => 'required',
//         'razorpay_signature' => 'required'
//     ]);

//     $generated_signature = hash_hmac(
//         'sha256',
//         $request->razorpay_order_id . "|" . $request->razorpay_payment_id,
//         env('RAZORPAY_SECRET')
//     );

//     // if ($generated_signature != $request->razorpay_signature) {
//     //     return response()->json([
//     //         'status' => false,
//     //         'message' => 'Invalid signature'
//     //     ]);
//     // }

//     DB::transaction(function() use ($request) {

//         $payment = \App\Models\PaymentDetail::where(
//             'razorpay_order_id',
//             $request->razorpay_order_id
//         )->firstOrFail();

//         // 🚨 Prevent duplicate processing
//         if ($payment->payment_status === 'paid') {
//             return;
//         }

//         $payment->update([
//             'razorpay_payment_id' => $request->razorpay_payment_id,
//             'razorpay_signature' => $request->razorpay_signature,
//             'payment_status' => 'paid'
//         ]);

//         // =============================
//         // CASE 1: Wallet Recharge
//         // =============================
//         if ($payment->payment_type == 'wallet_recharge') {

//             $wallet = \App\Models\UserWallet::firstOrCreate(
//                 ['user_id' => $payment->user_id],
//                 ['balance' => 0]
//             );

//             $wallet->increment('balance', $payment->amount);

//             \App\Models\UserWalletTransaction::create([
//                 'user_id' => $payment->user_id,
//                 'type' => 'wallet_recharge',
//                 'amount' => $payment->amount,
//                 'description' => 'Wallet recharge via Razorpay'
//             ]);

//             return;
//         }

//         // =============================
//         // CASE 2: Partial Wallet Payment
//         // =============================
//         if ($payment->wallet_used > 0) {

//             $wallet = \App\Models\UserWallet::where(
//                 'user_id',
//                 $payment->user_id
//             )->first();

//             if ($wallet && $wallet->balance >= $payment->wallet_used) {

//                 $wallet->decrement('balance', $payment->wallet_used);

//                 \App\Models\UserWalletTransaction::create([
//                     'user_id' => $payment->user_id,
//                     'type' => 'subscription_wallet_deducted',
//                     'amount' => $payment->wallet_used,
//                     'description' => 'Wallet deducted after Razorpay success'
//                 ]);
//             }
//         }

//         // 👉 Activate subscription here
//     });

//     return response()->json([
//         'status' => true,
//         'message' => 'Payment verified successfully'
//     ]);
// }
public function verifyPayment(Request $request)
{
    $request->validate([

        'razorpay_order_id' => 'required',

        'razorpay_payment_id' => 'required',

        'razorpay_signature' => 'required'
    ]);

    $generated_signature = hash_hmac(
        'sha256',
        $request->razorpay_order_id . "|" . $request->razorpay_payment_id,
        env('RAZORPAY_SECRET')
    );

    if ($generated_signature != $request->razorpay_signature) {

        return response()->json([

            'status' => false,

            'message' => 'Invalid signature'
        ]);
    }

    DB::transaction(function () use ($request) {

        $payment = PaymentDetail::where(
            'razorpay_order_id',
            $request->razorpay_order_id
        )->firstOrFail();

        /*
        |--------------------------------------------------------------------------
        | PREVENT DUPLICATE
        |--------------------------------------------------------------------------
        */

        if ($payment->payment_status === 'paid') {
            return;
        }

        /*
        |--------------------------------------------------------------------------
        | UPDATE PAYMENT
        |--------------------------------------------------------------------------
        */

        $payment->update([

            'razorpay_payment_id' => $request->razorpay_payment_id,

            'razorpay_signature' => $request->razorpay_signature,

            'payment_status' => 'paid'
        ]);

        /*
        |--------------------------------------------------------------------------
        | WALLET RECHARGE
        |--------------------------------------------------------------------------
        */

        if ($payment->payment_type == 'wallet_recharge') {

            $wallet = \App\Models\UserWallet::firstOrCreate(
                ['user_id' => $payment->user_id],
                ['balance' => 0]
            );

            $wallet->increment('balance', $payment->amount);

            \App\Models\UserWalletTransaction::create([

                'user_id' => $payment->user_id,

                'type' => 'wallet_recharge',

                'amount' => $payment->amount,

                'description' => 'Wallet recharge via Razorpay'
            ]);

            return;
        }

        /*
        |--------------------------------------------------------------------------
        | PARTIAL WALLET DEDUCT
        |--------------------------------------------------------------------------
        */

        if ($payment->wallet_used > 0) {

            $wallet = \App\Models\UserWallet::where(
                'user_id',
                $payment->user_id
            )->first();

            if ($wallet && $wallet->balance >= $payment->wallet_used) {

                $wallet->decrement(
                    'balance',
                    $payment->wallet_used
                );

                \App\Models\UserWalletTransaction::create([

                    'user_id' => $payment->user_id,

                    'type' => 'subscription_wallet_deducted',

                    'amount' => $payment->wallet_used,

                    'description' => 'Wallet deducted after payment success'
                ]);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | ACTIVATE SUBSCRIPTION
        |--------------------------------------------------------------------------
        */

        \App\Http\Controllers\SubscriptionController::activatePlan($payment);
    });

    return response()->json([

        'status' => true,

        'message' => 'Payment verified successfully'
    ]);
}
}
