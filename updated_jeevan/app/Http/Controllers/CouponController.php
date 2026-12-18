<?php
namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Camp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CouponController extends Controller
{
  
  public function check(Request $request, $company)
{
    $code = $request->coupon_code;

    $userBank = strtolower(
        preg_replace('/[\s_]+/', '', Auth::user()->blood_bank_name)
    );

    // 1️⃣ Find coupon by code only
    $coupon = Coupon::with('camp')
        ->where('coupon_code', $code)
        ->first();

    // ❌ Coupon code does not exist
    if (!$coupon) {
        return response()->json([
            'valid' => false,
            'reason' => 'invalid',
            'message' => 'Coupon code does not exist'
        ]);
    }

    // 2️⃣ Check blood bank
    $couponBank = strtolower(
        preg_replace('/[\s_]+/', '', $coupon->blood_bank_name)
    );

    if ($couponBank !== $userBank) {
        return response()->json([
            'valid' => false,
            'reason' => 'wrong_bank',
            'message' => 'This coupon does not belong to your blood bank'
        ]);
    }

    // 3️⃣ Check if already used
    if ($coupon->status === 'used' || $coupon->used_at !== null) {
        return response()->json([
            'valid' => false,
            'reason' => 'used',
            'message' => 'This coupon has already been used'
        ]);
    }

    // 4️⃣ Check expiry date
    if (now()->gt($coupon->expiry_date)) {
        return response()->json([
            'valid' => false,
            'reason' => 'expired',
            'message' => 'This coupon has expired'
        ]);
    }

    // 5️⃣ Check start date (not active yet)
    if (now()->lt($coupon->start_date)) {
        return response()->json([
            'valid' => false,
            'reason' => 'not_started',
            'message' => 'This coupon is not active yet'
        ]);
    }

    // 6️⃣ Check status
    if ($coupon->status !== 'valid') {
        return response()->json([
            'valid' => false,
            'reason' => 'inactive',
            'message' => 'This coupon is not active'
        ]);
    }

    // ✅ Coupon is valid
    return response()->json([
        'valid' => true,
        'camp_name' => $coupon->camp->camp_name ?? 'N/A',
        'message' => 'Coupon is valid'
    ]);
}
  
    //  public function check(Request $request,$company)
    // {
    //     $code = $request->coupon_code;

    //     $userBank = strtolower(
    //         preg_replace('/[\s_]+/', '', Auth::user()->blood_bank_name)
    //     );

    //     $coupon = Coupon::with('camp')
    //         ->where('coupon_code', $code)
    //         ->where('status', 'valid')
    //         ->get()
    //         ->first(function ($c) use ($userBank) {
    //             return strtolower(
    //                 preg_replace('/[\s_]+/', '', $c->blood_bank_name)
    //             ) === $userBank;
    //         });

    //     if (!$coupon) {
    //         return response()->json([
    //             'valid' => false,
    //             'message' => 'Invalid or expired coupon'
    //         ]);
    //     }

    //     return response()->json([
    //         'valid' => true,
    //         'camp_name' => $coupon->camp->camp_name ?? 'N/A'
    //     ]);
    // }
    /* ================= INDEX ================= */
    public function index($company)
{
    $user = Auth::user();

    $normalized = strtolower(
        preg_replace('/[\s_]+/', '', $user->blood_bank_name)
    );

    $camps = Camp::whereRaw(
        "LOWER(REPLACE(REPLACE(blood_bank_name,' ',''),'_','')) = ?",
        [$normalized]
    )->get();

    $couponGroups = Coupon::with('camp')
        ->where('user_id', $user->id)
        ->select(
            'camp_id',
            'start_date',
            DB::raw('COUNT(*) as total')
        )
        ->groupBy('camp_id','start_date')
        ->oldest('start_date')
        ->get();

    return view('camp-management.bulk_coupon_code',
        compact('company','camps','couponGroups'));
}


    /* ================= STORE BULK ================= */
    public function storeBulk(Request $request)
    {
        $request->validate([
            'camp_id'     => 'required|exists:camps,id',
            'no_of_code'  => 'required|integer|min:1|max:1000',
            'start_date'  => 'required|date',
            'expiry_date' => 'required|date|after_or_equal:start_date',
        ]);

        $user = Auth::user();

        $prefix = strtoupper(substr(
            preg_replace('/[\s_]+/', '', $user->blood_bank_name),
            0,
            3
        ));

        DB::transaction(function () use ($request, $user, $prefix) {

            $last = Coupon::where('user_id', $user->id)
                ->latest('id')
                ->first();

            $startSeq = 0;
            if ($last) {
                preg_match('/#(\d+)/', $last->coupon_code, $m);
                $startSeq = $m[1] ?? 0;
            }

            $rows = [];

            for ($i = 1; $i <= $request->no_of_code; $i++) {
                $rows[] = [
                    'camp_id'         => $request->camp_id,
                    'user_id'         => $user->id,
                    'blood_bank_name' => $user->blood_bank_name,
                    'coupon_code'     => $prefix . '#' . str_pad($startSeq + $i, 4, '0', STR_PAD_LEFT),
                    'start_date'      => $request->start_date,
                    'expiry_date'     => $request->expiry_date,
                    'status'          => 'valid',
                    'created_at'      => now(),
                    'updated_at'      => now(),
                ];
            }

            Coupon::insert($rows);
        });

        return back()->with('success', 'Bulk coupons generated successfully');
    }

    /* ================= DOWNLOAD CSV ================= */
    public function downloadExcel($company, $campId, $date)
    {
        $coupons = Coupon::where('camp_id', $campId)
            ->where('start_date', $date)
            ->where('user_id', Auth::id())
            ->get();

        $filename = "coupons_{$campId}_{$date}.csv";

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=$filename",
        ];

        $callback = function () use ($coupons) {
            $file = fopen('php://output', 'w');
            fputcsv($file, [
                'Coupon Code', 'Camp ID', 'Start Date', 'Expiry Date', 'Status'
            ]);

            foreach ($coupons as $c) {
                fputcsv($file, [
                    $c->coupon_code,
                    $c->camp_id,
                    $c->start_date,
                    $c->expiry_date,
                    $c->status
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}

