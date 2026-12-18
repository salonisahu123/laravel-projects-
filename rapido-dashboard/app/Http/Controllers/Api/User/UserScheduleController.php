<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponseTrait;
use App\Models\AppNotification;
use App\Models\Ride;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class UserScheduleController extends Controller
{
    use ApiResponseTrait;

    /**
     * [API 24] Create Advance Scheduled Booking
     * POST /api/v1/rides/schedule-reservation
     * Primary Flutter Screen: scheduled_reservation_screen.dart
     */
    public function scheduleReservation(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'serviceType' => ['required', 'string', 'max:50'],
            'serviceTitle' => ['nullable', 'string', 'max:255'],
            'pickupAddress' => ['required', 'string', 'max:255'],
            'dropoffAddress' => ['required', 'string', 'max:255'],
            'pickupLat' => ['required', 'numeric', 'between:-90,90'],
            'pickupLng' => ['required', 'numeric', 'between:-180,180'],
            'dropLat' => ['required', 'numeric', 'between:-90,90'],
            'dropLng' => ['required', 'numeric', 'between:-180,180'],
            'scheduledDateTime' => ['required', 'string'],
            'scheduledDateLabel' => ['nullable', 'string', 'max:100'],
            'scheduledTimeSlot' => ['nullable', 'string', 'max:50'],
            'advanceGuarantee' => ['nullable', 'boolean'],
            'paymentMode' => ['nullable', 'string', 'max:50'],
            'totalFare' => ['required', 'numeric', 'min:0'],
        ]);

        if ($validator->fails()) {
            return $this->errorResponse(
                $validator->errors()->first(),
                400,
                'VALIDATION_FAILED',
                collect($validator->errors())->map(fn ($msgs, $field) => [
                    'field' => $field,
                    'issue' => $msgs[0],
                ])->values()->all()
            );
        }

        $user = auth('user-api')->user();
        if (! $user) {
            return $this->errorResponse('Unauthenticated user.', 401, 'UNAUTHORIZED');
        }

        // Parse scheduled datetime
        try {
            $scheduledAt = Carbon::parse($request->input('scheduledDateTime'));
        } catch (\Exception $e) {
            $scheduledAt = now()->addDay()->setTime(8, 30);
        }

        // Determine human-friendly service title if not passed
        $serviceType = strtolower(trim($request->input('serviceType')));
        $serviceTitle = $request->input('serviceTitle');
        if (empty($serviceTitle)) {
            $serviceTitle = match ($serviceType) {
                'commercial_taxi', 'taxi' => 'Commercial Taxi (Yellow Plate)',
                'cab_comfort', 'cab' => 'Cab Comfort AC (4-Wheeler)',
                'auto' => 'Auto Rickshaw',
                'bike_taxi', 'bike' => 'Bike Taxi (Solo)',
                default => 'Commercial Taxi (Yellow Plate)',
            };
        }

        $vehicleType = match ($serviceType) {
            'bike_taxi', 'bike' => 'bike',
            'auto' => 'auto',
            'cab_comfort', 'cab' => 'cab',
            'commercial_taxi', 'taxi' => 'taxi',
            default => 'taxi',
        };

        // Generate unique bookingId starting with ETR-SCHED-
        $randomSuffix = strtoupper(Str::random(4));
        $bookingId = 'ETR-SCHED-' . $randomSuffix;

        // Ensure uniqueness
        while (Ride::where('ride_code', $bookingId)->exists()) {
            $bookingId = 'ETR-SCHED-' . strtoupper(Str::random(5));
        }

        // 4-digit start OTP
        $startOtp = (string) random_int(1000, 9999);

        // Distance & duration calculations
        $straightDist = $this->calculateDistanceKm(
            (float) $request->input('pickupLat'),
            (float) $request->input('pickupLng'),
            (float) $request->input('dropLat'),
            (float) $request->input('dropLng')
        );
        $distanceKm = round(max(2.0, $straightDist * 1.35), 1);
        $durationMins = max(15, (int) round(($distanceKm / 20) * 60) + 4);

        $totalFare = (float) $request->input('totalFare');
        $scheduledDateLabel = $request->input('scheduledDateLabel', 'Tomorrow');
        $scheduledTimeSlot = $request->input('scheduledTimeSlot', $scheduledAt->format('h:i A'));
        $advanceGuarantee = $request->boolean('advanceGuarantee', true);

        $ride = Ride::create([
            'ride_code' => $bookingId,
            'user_id' => $user->id,
            'pickup_address' => $request->input('pickupAddress'),
            'pickup_lat' => $request->input('pickupLat'),
            'pickup_lng' => $request->input('pickupLng'),
            'dropoff_address' => $request->input('dropoffAddress'),
            'dropoff_lat' => $request->input('dropLat'),
            'dropoff_lng' => $request->input('dropLng'),
            'vehicle_type' => $vehicleType,
            'service_type' => $serviceType,
            'service_title' => $serviceTitle,
            'distance_km' => $distanceKm,
            'duration_mins' => $durationMins,
            'fare_amount' => $totalFare,
            'base_fare' => 80.00,
            'distance_fare' => round($totalFare * 0.75, 2),
            'tax_amount' => round($totalFare * 0.05, 2),
            'platform_fee' => round($totalFare * 0.10, 2),
            'captain_earnings' => round($totalFare * 0.85, 2),
            'status' => 'Scheduled',
            'start_otp' => $startOtp,
            'payment_method' => $request->input('paymentMode', 'Cash'),
            'payment_status' => 'pending',
            'is_scheduled' => true,
            'scheduled_at' => $scheduledAt,
            'scheduled_date_label' => $scheduledDateLabel,
            'scheduled_time_slot' => $scheduledTimeSlot,
            'advance_guarantee' => $advanceGuarantee,
            'driver_dispatch_minutes_before' => 30,
        ]);

        // Operations notification
        AppNotification::create([
            'type' => 'ride',
            'title' => "NEW SCHEDULED RIDE: {$bookingId}",
            'message' => "Advance scheduled ride booked for {$scheduledDateLabel} at {$scheduledTimeSlot} from {$ride->pickup_address}.",
            'icon' => 'fa-solid fa-calendar-check',
            'icon_bg' => '#dbeafe',
            'icon_color' => '#2563eb',
            'link' => route('rides.show', $ride->id),
            'is_read' => false,
        ]);

        return $this->successResponse([
            'bookingId' => $ride->ride_code,
            'status' => 'Scheduled',
            'advanceGuarantee' => (bool) $ride->advance_guarantee,
            'driverDispatchMinutesBefore' => (int) $ride->driver_dispatch_minutes_before,
        ], 'Operation completed successfully', 201);
    }

    /**
     * [API 25] Get Scheduled Reservations Queue List
     * GET /api/v1/rides/scheduled-list
     * Primary Flutter Screen: scheduled_rides_screen.dart
     */
    public function scheduledList(Request $request): JsonResponse
    {
        $user = auth('user-api')->user();
        if (! $user) {
            return $this->errorResponse('Unauthenticated user.', 401, 'UNAUTHORIZED');
        }

        $rides = Ride::where('user_id', $user->id)
            ->where('is_scheduled', true)
            ->whereIn('status', ['Scheduled', 'Confirmed', 'Searching', 'scheduled'])
            ->orderBy('scheduled_at', 'asc')
            ->get();

        $data = $rides->map(function (Ride $ride) {
            return [
                'bookingId' => $ride->ride_code,
                'serviceType' => $ride->service_type ?? 'commercial_taxi',
                'serviceTitle' => $ride->service_title ?? 'Commercial Taxi (Yellow Plate)',
                'pickupAddress' => $ride->pickup_address,
                'dropoffAddress' => $ride->dropoff_address,
                'scheduledDateTime' => $ride->scheduled_at ? $ride->scheduled_at->toIso8601String() : now()->addDay()->toIso8601String(),
                'scheduledDateLabel' => $ride->scheduled_date_label ?? 'Tomorrow',
                'scheduledTimeSlot' => $ride->scheduled_time_slot ?? '08:30 AM',
                'startOtp' => (string) ($ride->start_otp ?? '7194'),
                'totalFare' => (float) $ride->fare_amount,
                'status' => $ride->status,
                'advanceGuarantee' => (bool) ($ride->advance_guarantee ?? true),
            ];
        });

        return $this->successResponse($data);
    }

    /**
     * [API 26] Reschedule Pickup Date & Exact Clock Time
     * PATCH /api/v1/rides/{bookingId}/reschedule
     * Primary Flutter Screen: scheduled_rides_screen.dart
     */
    public function reschedule(Request $request, string $bookingId): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'newScheduledDateTime' => ['required', 'string'],
            'newScheduledDateLabel' => ['nullable', 'string', 'max:100'],
            'newScheduledTimeSlot' => ['required', 'string', 'max:50'],
        ]);

        if ($validator->fails()) {
            return $this->errorResponse(
                $validator->errors()->first(),
                400,
                'VALIDATION_FAILED',
                collect($validator->errors())->map(fn ($msgs, $field) => [
                    'field' => $field,
                    'issue' => $msgs[0],
                ])->values()->all()
            );
        }

        $user = auth('user-api')->user();
        if (! $user) {
            return $this->errorResponse('Unauthenticated user.', 401, 'UNAUTHORIZED');
        }

        $ride = Ride::where(function ($query) use ($bookingId) {
            $query->where('ride_code', $bookingId)
                ->orWhere('id', $bookingId);
        })
            ->where('user_id', $user->id)
            ->first();

        if (! $ride) {
            return $this->errorResponse("Scheduled booking '{$bookingId}' not found.", 404, 'BOOKING_NOT_FOUND');
        }

        if (in_array(strtolower($ride->status), ['completed', 'cancelled'])) {
            return $this->errorResponse("Cannot reschedule a ride that is already {$ride->status}.", 400, 'INVALID_RIDE_STATE');
        }

        try {
            $newDateTime = Carbon::parse($request->input('newScheduledDateTime'));
        } catch (\Exception $e) {
            $newDateTime = now()->addDays(2)->setTime(9, 30);
        }

        $timeSlot = $request->input('newScheduledTimeSlot');
        $dateLabel = $request->input('newScheduledDateLabel', $ride->scheduled_date_label ?? 'Day After');

        $ride->update([
            'scheduled_at' => $newDateTime,
            'scheduled_date_label' => $dateLabel,
            'scheduled_time_slot' => $timeSlot,
            'status' => 'Scheduled',
            'is_scheduled' => true,
        ]);

        // Push alert to driver / operations
        AppNotification::create([
            'type' => 'ride',
            'title' => "TRIP RESCHEDULED: {$ride->ride_code}",
            'message' => "Pickup timing updated to {$newDateTime->toIso8601String()}. Check scheduled tab.",
            'icon' => 'fa-solid fa-clock-rotate-left',
            'icon_bg' => '#fef3c7',
            'icon_color' => '#d97706',
            'link' => route('rides.show', $ride->id),
            'is_read' => false,
        ]);

        return $this->successResponse([
            'bookingId' => $ride->ride_code,
            'status' => 'Scheduled',
            'scheduledDateTime' => $newDateTime->toIso8601String(),
            'scheduledTimeSlot' => $timeSlot,
        ], "Trip successfully rescheduled to {$timeSlot}");
    }

    /**
     * [API 27 / 15c] Cancel Ride (Active / After Captain Assignment or Scheduled)
     * POST /api/v1/rides/{bookingId}/cancel
     * Primary Flutter Screen: cancel_ride_bottom_sheet.dart / scheduled_rides_screen.dart
     */
    public function cancelScheduled(Request $request, string $bookingId): JsonResponse
    {
        $user = auth('user-api')->user();
        if (! $user) {
            return $this->errorResponse('Unauthenticated user.', 401, 'UNAUTHORIZED');
        }

        $ride = Ride::where(function ($query) use ($bookingId) {
            $query->where('ride_code', $bookingId)
                ->orWhere('id', $bookingId);
        })
            ->where('user_id', $user->id)
            ->first();

        if (! $ride) {
            return $this->errorResponse("Ride booking '{$bookingId}' not found.", 404, 'BOOKING_NOT_FOUND');
        }

        if (strtolower($ride->status) === 'completed') {
            return $this->errorResponse('A completed ride cannot be cancelled.', 400, 'INVALID_RIDE_STATE');
        }

        $reasonId = $request->input('reasonId');
        $reason = $request->input('reason') ?? $reasonId ?? 'Change of plans';

        if (strtolower($ride->status) === 'cancelled') {
            if ($ride->is_scheduled && empty($reasonId)) {
                return $this->successResponse(null, 'Scheduled booking cancelled without penalty');
            }

            return response()->json([
                'success' => true,
                'statusCode' => 200,
                'message' => 'Ride cancelled successfully',
                'data' => [
                    'cancellationFee' => 0.0,
                    'feeWaived' => true,
                ],
            ], 200);
        }

        $ride->update([
            'status' => 'Cancelled',
            'cancellation_reason' => $reason,
            'cancelled_at' => now(),
        ]);

        if ($ride->driver_id) {
            \App\Models\Driver::where('id', $ride->driver_id)->update(['is_online' => true]);
        }

        // Log notification
        AppNotification::create([
            'type' => 'ride',
            'title' => "RIDE CANCELLED: {$ride->ride_code}",
            'message' => "Ride cancelled by customer. Reason: {$reason}",
            'icon' => 'fa-solid fa-ban',
            'icon_bg' => '#fee2e2',
            'icon_color' => '#dc2626',
            'link' => route('rides.show', $ride->id),
            'is_read' => false,
        ]);

        if ($ride->is_scheduled && empty($reasonId)) {
            return $this->successResponse(null, 'Scheduled booking cancelled without penalty');
        }

        return response()->json([
            'success' => true,
            'statusCode' => 200,
            'message' => 'Ride cancelled successfully',
            'data' => [
                'cancellationFee' => 0.0,
                'feeWaived' => true,
            ],
        ], 200);
    }

    /**
     * Haversine distance calculator in KM.
     */
    protected function calculateDistanceKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadius = 6371; // KM
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLng / 2) * sin($dLng / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return round($earthRadius * $c, 2);
    }
}
