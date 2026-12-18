<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\Ride;
use App\Services\FcmNotificationService;
use App\Services\TripStateMachine;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class UserTripController extends Controller
{
    protected FcmNotificationService $fcmService;

    public function __construct(FcmNotificationService $fcmService)
    {
        $this->fcmService = $fcmService;
    }

    /**
     * 1. FARE ESTIMATE & VEHICLE MATRIX
     * POST /api/v1/user/trips/estimate-fare
     */
    public function estimateFare(Request $request): JsonResponse
    {
        $pickup = $request->input('pickup', []);
        $dropoff = $request->input('dropoff', []);

        $pickupLat = (float) ($pickup['lat'] ?? $request->input('pickup_lat', $request->input('pickupLat', 23.2185)));
        $pickupLng = (float) ($pickup['lng'] ?? $request->input('pickup_lng', $request->input('pickupLng', 77.4328)));
        $dropLat = (float) ($dropoff['lat'] ?? $request->input('dropoff_lat', $request->input('dropLat', 23.2325)));
        $dropLng = (float) ($dropoff['lng'] ?? $request->input('dropoff_lng', $request->input('dropLng', 77.4352)));

        // Haversine distance
        $rad = M_PI / 180;
        $dLat = ($dropLat - $pickupLat) * $rad;
        $dLng = ($dropLng - $pickupLng) * $rad;
        $a = sin($dLat / 2) ** 2 + cos($pickupLat * $rad) * cos($dropLat * $rad) * sin($dLng / 2) ** 2;
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        $straightKm = 6371 * $c;

        // Apply road network factor (1.35x)
        $distanceKm = round(max(1.2, $straightKm * 1.35), 1);
        $durationMinutes = max(6, (int) round(($distanceKm / 22) * 60) + 3);
        $surgeMultiplier = 1.0;

        $tiers = [
            [
                'service_type' => 'BIKE',
                'name' => 'Bike Taxi (Solo)',
                'eta_minutes' => 2,
                'fare' => round((25.00 + ($distanceKm * 5.00)) * $surgeMultiplier, 2),
                'base_fare' => 25.00,
                'surge_multiplier' => $surgeMultiplier,
                'capacity' => 1,
                'description' => 'Fast, affordable solo rides dodging city traffic',
            ],
            [
                'service_type' => 'AUTO',
                'name' => 'Auto Rickshaw',
                'eta_minutes' => 3,
                'fare' => round((35.00 + ($distanceKm * 7.50)) * $surgeMultiplier, 2),
                'base_fare' => 35.00,
                'surge_multiplier' => $surgeMultiplier,
                'capacity' => 3,
                'description' => 'Reliable & spacious 3-wheeler rides at door-step',
            ],
            [
                'service_type' => 'SEDAN',
                'name' => 'Comfort Sedan AC',
                'eta_minutes' => 5,
                'fare' => round((70.00 + ($distanceKm * 13.00)) * $surgeMultiplier, 2),
                'base_fare' => 70.00,
                'surge_multiplier' => $surgeMultiplier,
                'capacity' => 4,
                'description' => 'Air-conditioned 4-seater comfortable rides',
            ],
            [
                'service_type' => 'CARGO',
                'name' => 'Etiop Cargo Logistics',
                'eta_minutes' => 8,
                'fare' => round((90.00 + ($distanceKm * 16.00)) * $surgeMultiplier, 2),
                'base_fare' => 90.00,
                'surge_multiplier' => $surgeMultiplier,
                'capacity' => 500, // kg
                'description' => 'Parcel & cargo mini goods transport carrier',
            ],
        ];

        return response()->json([
            'success' => true,
            'distance_km' => $distanceKm,
            'duration_minutes' => $durationMinutes,
            'surge_multiplier' => $surgeMultiplier,
            'tiers' => $tiers,
        ], 200);
    }

    /**
     * 2. CREATE BOOKING
     * POST /api/v1/user/trips/book
     */
    public function book(Request $request): JsonResponse
    {
        $rawService = strtolower(trim((string) ($request->input('service_type') ?? $request->input('serviceType') ?? $request->input('vehicleType') ?? $request->input('vehicle_type') ?? '')));
        $rawOrderType = strtolower(trim((string) ($request->input('orderType') ?? $request->input('order_type') ?? '')));

        if (
            $request->boolean('isParcel') ||
            $request->boolean('is_parcel') ||
            $rawOrderType === 'parcel' ||
            in_array($rawService, ['parcel', 'courier', '2_wheeler', '3_wheeler_cargo', '2_wheeler_scooter'], true)
        ) {
            return app(UserParcelController::class)->bookOrder($request);
        }

        $mergedService = $request->input('service_type')
            ?? $request->input('serviceType')
            ?? $request->input('vehicleType')
            ?? $request->input('vehicle_type');

        if (! $mergedService) {
            $request->validate([
                'service_type' => ['required', 'string'],
            ]);
        }

        $validated = $request->validate([
            'pickup' => ['nullable', 'array'],
            'dropoff' => ['nullable', 'array'],
            'payment_method' => ['nullable', 'string'],
            'promo_code' => ['nullable', 'string'],
        ]);

        try {
            $user = auth('user-api')->user();
        } catch (\Throwable) {
            $user = null;
        }

        $pickup = $request->input('pickup', []);
        $dropoff = $request->input('dropoff', []);

        $pickupLat = (float) ($pickup['lat'] ?? $request->input('pickup_lat', $request->input('pickupLat', 23.2185)));
        $pickupLng = (float) ($pickup['lng'] ?? $request->input('pickup_lng', $request->input('pickupLng', 77.4328)));
        $dropLat = (float) ($dropoff['lat'] ?? $request->input('dropoff_lat', $request->input('dropLat', 23.2325)));
        $dropLng = (float) ($dropoff['lng'] ?? $request->input('dropoff_lng', $request->input('dropLng', 77.4352)));

        $pickupAddress = $pickup['address'] ?? $request->input('pickup_address', $request->input('pickupAddress', 'Pickup Location'));
        $dropoffAddress = $dropoff['address'] ?? $request->input('dropoff_address', $request->input('dropoffAddress', 'Dropoff Location'));

        $serviceType = strtoupper((string) $mergedService);
        $tripCode = 'ETR-TRIP-' . random_int(1000, 9999);
        $startOtp = str_pad((string) random_int(1000, 9999), 4, '0', STR_PAD_LEFT);

        // Distance & Base Fare
        $distanceKm = 4.5;
        $fare = (float) ($request->input('totalFare') ?? $request->input('fare') ?? match ($serviceType) {
            'BIKE', 'BIKE_TAXI' => 45.00,
            'AUTO', 'AUTO_RICKSHAW' => 85.00,
            'SEDAN', 'CAR', 'CAB_COMFORT', 'TAXI' => 135.00,
            'CARGO' => 180.00,
            default => 85.00,
        });

        // Find nearest online candidate driver globally by GPS
        $onlinePool = Driver::where('is_online', true)->limit(50)->get();
        $driver = Driver::prioritizeNearest($onlinePool, $pickupLat, $pickupLng, 15.0, 1)->first();

        $ride = Ride::create([
            'ride_code' => $tripCode,
            'user_id' => $user?->id ?? 1,
            'driver_id' => $driver?->id,
            'service_type' => $serviceType,
            'vehicle_type' => ucfirst(strtolower($serviceType)),
            'pickup_address' => $pickupAddress,
            'pickup_lat' => $pickupLat,
            'pickup_lng' => $pickupLng,
            'dropoff_address' => $dropoffAddress,
            'dropoff_lat' => $dropLat,
            'dropoff_lng' => $dropLng,
            'distance_km' => $distanceKm,
            'duration_mins' => 15,
            'fare_amount' => $fare,
            'base_fare' => 35.00,
            'distance_fare' => max(0, $fare - 35.00),
            'payment_method' => strtoupper((string) ($validated['payment_method'] ?? $request->input('paymentMode', 'CASH'))),
            'payment_status' => 'pending',
            'promo_code' => $validated['promo_code'] ?? $request->input('promoCode'),
            'status' => 'pending',
            'fsm_state' => TripStateMachine::STATE_PENDING_OFFER,
            'start_otp' => $startOtp,
        ]);

        // Push FCM High-Priority Notification to nearest candidate driver device
        if ($driver && $driver->fcm_token) {
            $this->fcmService->sendRideIncomingOffer($driver->fcm_token, [
                'bookingId' => $tripCode,
                'tripId' => $tripCode,
                'service_type' => $serviceType,
                'passenger_name' => $user?->name ?? 'Rahul Sharma',
                'passenger_rating' => '4.8',
                'pickup_address' => $pickupAddress,
                'pickup_address_short' => 'Arera Colony',
                'pickup_lat' => $pickupLat,
                'pickup_lng' => $pickupLng,
                'dropoff_address' => $dropoffAddress,
                'dropoff_address_short' => 'MP Nagar',
                'dropoff_lat' => $dropLat,
                'dropoff_lng' => $dropLng,
                'total_fare' => $fare,
                'payment_method' => $ride->payment_method,
            ]);
        }

        return response()->json([
            'success' => true,
            'trip_id' => $tripCode,
            'status' => 'SEARCHING_DRIVERS',
            'fsm_state' => TripStateMachine::STATE_PENDING_OFFER,
            'start_otp' => $startOtp,
            'fare' => $fare,
            'service_type' => $serviceType,
            'remaining_seconds' => 60,
        ], 201);
    }

    /**
     * 3. LIVE TRACKING & START OTP
     * GET /api/v1/user/trips/:tripId/live-tracking
     */
    public function liveTracking(string $tripId): JsonResponse
    {
        $ride = Ride::where('ride_code', $tripId)->orWhere('id', $tripId)->first();

        if (! $ride) {
            return response()->json([
                'success' => false,
                'message' => "Trip {$tripId} not found.",
            ], 404);
        }

        $driver = $ride->driver ?: Driver::first();

        $driverLat = (float) ($driver?->current_lat ?? 23.2201);
        $driverLng = (float) ($driver?->current_lng ?? 77.4312);
        $bearing = (float) ($driver?->current_bearing ?? 182.5);
        $speed = (float) ($driver?->current_speed ?? 28.4);

        $fsmState = TripStateMachine::normalizeState($ride->fsm_state ?: $ride->status);

        return response()->json([
            'success' => true,
            'trip_id' => $ride->ride_code ?: 'ETR-TRIP-' . $ride->id,
            'status' => $fsmState,
            'fsm_state' => $fsmState,
            'start_ride_otp' => $ride->start_otp ?: '7194',
            'start_otp' => $ride->start_otp ?: '7194',
            'driver' => [
                'id' => $driver?->id ?? 1,
                'name' => $driver?->name ?? 'Akash Yadav',
                'phone' => $driver?->phone ?? '+919810482918',
                'rating' => (float) ($driver?->rating ?? 4.8),
                'coordinates' => [
                    'latitude' => $driverLat,
                    'longitude' => $driverLng,
                ],
                'bearing' => $bearing,
                'speed_kmh' => $speed,
                'eta_minutes' => 3,
                'vehicle' => [
                    'type' => $driver?->vehicle_type ?? 'Auto',
                    'model' => $driver?->vehicle_model ?? 'Bajaj Compact 4S',
                    'number' => $driver?->vehicle_number ?? 'MP 04 RA 8841',
                ],
            ],
            'pickup' => [
                'address' => $ride->pickup_address,
                'latitude' => (float) $ride->pickup_lat,
                'longitude' => (float) $ride->pickup_lng,
            ],
            'dropoff' => [
                'address' => $ride->dropoff_address,
                'latitude' => (float) $ride->dropoff_lat,
                'longitude' => (float) $ride->dropoff_lng,
            ],
        ], 200);
    }

    /**
     * 4. PASSENGER CANCEL RIDE
     * POST /api/v1/user/trips/:tripId/cancel
     */
    public function cancel(Request $request, string $tripId): JsonResponse
    {
        $validated = $request->validate([
            'reason' => ['nullable', 'string'],
        ]);

        $reason = $validated['reason'] ?? 'DRIVER_NOT_MOVING';

        $ride = Ride::where('ride_code', $tripId)->orWhere('id', $tripId)->first();

        if (! $ride) {
            return response()->json([
                'success' => false,
                'message' => "Trip {$tripId} not found.",
            ], 404);
        }

        // Apply FSM transition to CANCELLED_BY_USER
        TripStateMachine::transition($ride, TripStateMachine::STATE_CANCELLED_BY_USER, [
            'reason' => $reason,
            'cancellation_fee' => 25.00,
        ]);

        $feeCredited = (float) ($ride->cancellation_fee_credited ?? 0.00);

        // Notify driver via FCM if driver assigned
        if ($ride->driver && $ride->driver->fcm_token) {
            $this->fcmService->sendTripCancelledByUser($ride->driver->fcm_token, [
                'tripId' => $ride->ride_code,
                'cancellation_fee_credited' => $feeCredited,
                'reason' => $reason,
            ]);
        }

        return response()->json([
            'success' => true,
            'trip_id' => $ride->ride_code,
            'status' => 'CANCELLED_BY_USER',
            'fsm_state' => TripStateMachine::STATE_CANCELLED_BY_USER,
            'cancellation_fee' => $feeCredited,
            'fee_applied' => $feeCredited > 0,
            'message' => 'Ride cancelled by passenger.',
        ], 200);
    }

    /**
     * 5. RATE & TIP DRIVER
     * POST /api/v1/user/trips/:tripId/rate-and-tip
     */
    public function rateAndTip(Request $request, string $tripId): JsonResponse
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'tip_amount' => ['nullable', 'numeric', 'min:0'],
            'review' => ['nullable', 'string', 'max:500'],
            'feedback' => ['nullable', 'string', 'max:500'],
        ]);

        $ride = Ride::where('ride_code', $tripId)->orWhere('id', $tripId)->first();

        if (! $ride) {
            return response()->json([
                'success' => false,
                'message' => "Trip {$tripId} not found.",
            ], 404);
        }

        $rating = (int) $validated['rating'];
        $tip = (float) ($validated['tip_amount'] ?? 0.00);
        $review = $validated['review'] ?? $validated['feedback'] ?? null;

        $ride->update([
            'rider_rating' => $rating,
            'tip_amount' => $tip,
            'rider_feedback' => $review,
        ]);

        // Credit driver's wallet if tip added
        if ($tip > 0 && $ride->driver_id) {
            $driver = Driver::find($ride->driver_id);
            if ($driver && $driver->wallet) {
                $driver->wallet->increment('balance', $tip);
            }
        }

        return response()->json([
            'success' => true,
            'trip_id' => $ride->ride_code,
            'rating' => $rating,
            'tip_amount' => $tip,
            'review' => $review,
            'message' => 'Rating and tip submitted successfully.',
        ], 200);
    }
}
