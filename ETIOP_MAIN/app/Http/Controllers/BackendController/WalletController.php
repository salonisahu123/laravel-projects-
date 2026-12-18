<?php

namespace App\Http\Controllers\BackendController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Razorpay\Api\Api;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Validator;
use App\Models\Wallet;

class WalletController extends Controller
{
    /**
     * Send reward to UPI from Razorpay & store in wallet table
     */



public function store(Request $request)
{
    // ✅ Validate
    $validator = Validator::make($request->all(), [
        'user_id' => 'required|exists:users,id',
        'upi_id'  => 'required|string|max:100',
        'amount'  => 'required|numeric|min:1',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'errors' => $validator->errors()
        ], 422);
    }

    try {

        $user = User::findOrFail($request->user_id);

        $api = new Api(
            config('services.razorpay.key'),
            config('services.razorpay.secret')
        );

        /*
        ====================================
        STEP 1 — CREATE CONTACT (ONLY ONCE)
        ====================================
        */

        if (!$user->razorpay_contact_id) {

            $contact = $api->contact->create([
                'name' => $user->name ?? 'User '.$user->id,
                'email' => $user->email ?? 'user'.$user->id.'@example.com',
                'contact' => $user->phone ?? '9000000000',
                'type' => 'customer',
                'reference_id' => 'user_'.$user->id,
            ]);

            $user->razorpay_contact_id = $contact->id;
            $user->save();
        }

        /*
        ====================================
        STEP 2 — CREATE FUND ACCOUNT (ONLY ONCE)
        ====================================
        */

        if (!$user->razorpay_fund_account_id) {

            $fundAccount = $api->fundAccount->create([
                'contact_id' => $user->razorpay_contact_id,
                'account_type' => 'vpa',
                'vpa' => [
                    'address' => $request->upi_id
                ]
            ]);

            $user->razorpay_fund_account_id = $fundAccount->id;
            $user->save();
        }

        /*
        ====================================
        STEP 3 — SEND PAYOUT
        ====================================
        */

        $referenceId = 'reward_'.$user->id.'_'.time();

        $payout = $api->payout->create([
            "account_number" => env('RAZORPAYX_ACCOUNT_NUMBER'),
            "fund_account_id" => $user->razorpay_fund_account_id,
            "amount" => $request->amount * 100, // convert to paise
            "currency" => "INR",
            "mode" => "UPI",
            "purpose" => "cashback",
            "queue_if_low_balance" => true,
            "reference_id" => $referenceId,
            "narration" => "Reward Payment"
        ]);

        /*
        ====================================
        STEP 4 — STORE HISTORY
        ====================================
        */

        Wallet::create([
            'user_id' => $user->id,
            'upi_id' => $request->upi_id,
            'amount' => $request->amount,
            'payout_id' => $payout->id,
            'reference_id' => $referenceId,
            'status' => $payout->status
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Reward payout initiated',
            'payout_id' => $payout->id,
            'status' => $payout->status
        ]);

    } catch (\Exception $e) {

        return response()->json([
            'success' => false,
            'message' => 'Payout failed',
            'error' => $e->getMessage()
        ], 500);
    }
}



    /**
     * Store wallet
     */
    // public function store(Request $request)
    // {
    //     try {
    //         $validated = $request->validate([
    //             'upi_id' => 'required|string|max:100',
    //             'amount' => 'required|numeric|min:0',
    //             'user_id' => 'nullable|exists:users,id',
    //         ]);

    //         // If user_id not provided, use logged-in user
    //         $validated['user_id'] = $validated['user_id'] ?? Auth::id();

    //         $wallet = Wallet::create($validated);

    //         return response()->json([
    //             'success' => true,
    //             'data' => $wallet
    //         ], 201);

    //     } catch (QueryException $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Database error occurred',
    //             'error' => $e->getMessage()
    //         ], 500);

    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Unexpected error occurred',
    //             'error' => $e->getMessage()
    //         ], 500);
    //     }
    // }

    /**
     * Get all wallets
     */
    public function index()
    {
        $wallets = Wallet::with('user')->get();

        return response()->json([
            'success' => true,
            'data' => $wallets
        ]);
    }

    /**
     * Get wallet by user_id
     */
    public function getByUserId($user_id)
    {
        $wallet = Wallet::where('user_id', $user_id)->first();

        if (!$wallet) {
            return response()->json([
                'success' => false,
                'message' => 'Wallet not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $wallet
        ]);
    }
}
