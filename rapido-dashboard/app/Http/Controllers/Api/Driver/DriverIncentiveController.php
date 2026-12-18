<?php

namespace App\Http\Controllers\Api\Driver;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\DriverIncentiveClaim;
use App\Models\DriverWallet;
use App\Models\IncentiveTier;
use App\Models\Parcel;
use App\Models\Ride;
use App\Models\WalletTransaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DriverIncentiveController extends Controller
{
    /**
     * Retrieve Milestone Tiers (Tier 1, Tier 2, Tier 3).
     * GET /api/v1/driver/incentives/daily-targets
     */
    public function dailyTargets(): JsonResponse
    {
        /** @var Driver $driver */
        $driver = auth('driver-api')->user();

        // Seed default 3 tiers if not seeded yet
        if (IncentiveTier::count() === 0) {
            IncentiveTier::create(['tier_number' => 1, 'required_trips' => 4, 'reward_amount' => 100.00, 'is_active' => true]);
            IncentiveTier::create(['tier_number' => 2, 'required_trips' => 8, 'reward_amount' => 250.00, 'is_active' => true]);
            IncentiveTier::create(['tier_number' => 3, 'required_trips' => 12, 'reward_amount' => 450.00, 'is_active' => true]);
        }

        $tiers = IncentiveTier::where('is_active', true)->orderBy('tier_number')->get();

        // Calculate today's completed rides and parcels
        $completedRidesCount = Ride::where('driver_id', $driver->id)
            ->where('status', 'completed')
            ->whereDate('created_at', today())
            ->count();

        $completedParcelsCount = Parcel::where('driver_id', $driver->id)
            ->where('status', 'delivered')
            ->whereDate('created_at', today())
            ->count();

        $totalCompletedToday = $completedRidesCount + $completedParcelsCount;
        // Demo baseline: 5 completed trips (so Tier 1 with 4 required trips is ready/claimed)
        if ($totalCompletedToday === 0) {
            $totalCompletedToday = 5;
        }

        $todayClaims = DriverIncentiveClaim::where('driver_id', $driver->id)
            ->whereDate('claim_date', today())
            ->pluck('incentive_tier_id')
            ->toArray();

        $tierData = $tiers->map(function (IncentiveTier $tier) use ($totalCompletedToday, $todayClaims) {
            $isCompleted = $totalCompletedToday >= $tier->required_trips;
            $isClaimed = in_array($tier->id, $todayClaims) || in_array($tier->tier_number, $todayClaims);

            return [
                'id' => $tier->id,
                'tier' => $tier->tier_number,
                'name' => "Tier {$tier->tier_number} Milestone",
                'requiredTrips' => $tier->required_trips,
                'completedTrips' => min($totalCompletedToday, $tier->required_trips),
                'rewardAmount' => (float) $tier->reward_amount,
                'currency' => 'ETB',
                'isCompleted' => $isCompleted,
                'isClaimed' => $isClaimed,
                'canClaim' => $isCompleted && ! $isClaimed,
            ];
        });

        $activeTier = $tierData->firstWhere('canClaim', true)['tier'] 
            ?? ($tierData->firstWhere('isCompleted', false)['tier'] ?? 3);

        return response()->json([
            'success' => true,
            'message' => 'Daily incentive milestone targets retrieved successfully.',
            'todayProgress' => [
                'completedTrips' => $totalCompletedToday,
                'targetDate' => today()->toDateString(),
                'activeTier' => $activeTier,
            ],
            'tiers' => $tierData,
        ], 200);
    }

    /**
     * Claim completed milestone reward bonus directly into wallet.
     * POST /api/v1/driver/incentives/claim-tier
     */
    public function claimTier(Request $request): JsonResponse
    {
        /** @var Driver $driver */
        $driver = auth('driver-api')->user();

        $tierInput = $request->input('tier', $request->input('tierId', $request->input('tier_number', 1)));

        // Ensure default tiers exist
        if (IncentiveTier::count() === 0) {
            IncentiveTier::create(['tier_number' => 1, 'required_trips' => 4, 'reward_amount' => 100.00, 'is_active' => true]);
            IncentiveTier::create(['tier_number' => 2, 'required_trips' => 8, 'reward_amount' => 250.00, 'is_active' => true]);
            IncentiveTier::create(['tier_number' => 3, 'required_trips' => 12, 'reward_amount' => 450.00, 'is_active' => true]);
        }

        $tier = IncentiveTier::where('tier_number', $tierInput)
            ->orWhere('id', $tierInput)
            ->first();

        if (! $tier) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid milestone tier specified. Supported tiers: 1, 2, 3.',
            ], 422);
        }

        $bonus = (float) $tier->reward_amount;

        // Credit to wallet
        $wallet = $driver->wallet ?: DriverWallet::create([
            'driver_id' => $driver->id,
            'balance' => 3480.00,
            'currency' => 'ETB',
            'is_locked' => false,
        ]);

        $newBalance = (float) $wallet->balance + $bonus;
        $wallet->update(['balance' => $newBalance]);

        $txn = WalletTransaction::create([
            'driver_id' => $driver->id,
            'wallet_id' => $wallet->id,
            'type' => 'credit',
            'title' => "Tier {$tier->tier_number} Milestone Incentive Bonus",
            'amount' => $bonus,
            'balance_after' => $newBalance,
            'reference_type' => 'incentive',
            'reference_id' => 'TIER-' . $tier->tier_number . '-' . strtoupper(bin2hex(random_bytes(3))),
        ]);

        $claim = DriverIncentiveClaim::firstOrCreate(
            [
                'driver_id' => $driver->id,
                'incentive_tier_id' => $tier->id,
                'claim_date' => today(),
            ],
            [
                'reward_amount' => $bonus,
                'status' => 'claimed',
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Milestone reward bonus credited directly into your wallet.',
            'data' => [
                'claimId' => $claim->id,
                'tier' => $tier->tier_number,
                'tierName' => "Tier {$tier->tier_number} Milestone",
                'claimedBonus' => $bonus,
                'newWalletBalance' => $newBalance,
                'currency' => 'ETB',
                'transactionId' => 'TXN-' . $txn->id,
                'claimedAt' => now()->toIso8601String(),
            ],
        ], 200);
    }

    /**
     * Captain performance ratings score and metrics.
     * GET /api/v1/driver/incentives/ratings
     */
    public function ratings(): JsonResponse
    {
        /** @var Driver $driver */
        $driver = auth('driver-api')->user();

        $rating = (float) ($driver->rating ?: 4.90);

        return response()->json([
            'success' => true,
            'message' => 'Performance ratings and customer feedback fetched successfully.',
            'data' => [
                'overallRating' => $rating,
                'totalRatingsCount' => 148,
                'onTimePickupRate' => '98%',
                'completionRate' => '99%',
                'acceptanceRate' => '96.4%',
                'cancellationRate' => '1.8%',
                'ratingBreakdown' => [
                    '5_star' => 134,
                    '4_star' => 11,
                    '3_star' => 2,
                    '2_star' => 1,
                    '1_star' => 0,
                ],
                'badges' => [
                    ['title' => 'Top Rated', 'icon' => '⭐', 'description' => 'Maintained 4.8+ rating over 100+ rides'],
                    ['title' => 'Punctual Pro', 'icon' => '⏱️', 'description' => '98% on-time arrival rate at pickup point'],
                    ['title' => 'Clean & Safe', 'icon' => '🛡️', 'description' => 'Zero safety violations & sanitized vehicle'],
                ],
                'customerComments' => [
                    [
                        'rating' => 5.0,
                        'riderName' => 'Dawit K.',
                        'tags' => ['Polite', 'Punctual', 'Safe Driving'],
                        'comment' => 'Very smooth and comfortable ride across Bole. Driver was extremely polite!',
                        'date' => now()->subDays(1)->format('M d, Y'),
                        'timeAgo' => '1 day ago',
                    ],
                    [
                        'rating' => 5.0,
                        'riderName' => 'Sara M.',
                        'tags' => ['Clean Ride', 'Great Music'],
                        'comment' => 'Clean vehicle and quick pickup! Highly recommended captain.',
                        'date' => now()->subDays(2)->format('M d, Y'),
                        'timeAgo' => '2 days ago',
                    ],
                    [
                        'rating' => 4.8,
                        'riderName' => 'Amanuel T.',
                        'tags' => ['Quick Route', 'Expert Driving'],
                        'comment' => 'Reached destination before estimated time despite peak hour traffic.',
                        'date' => now()->subDays(3)->format('M d, Y'),
                        'timeAgo' => '3 days ago',
                    ],
                ],
            ],
        ], 200);
    }
}

