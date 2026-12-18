<?php

namespace App\Http\Controllers\Api\Driver;

use App\Events\RideIncomingEvent;
use App\Events\ScheduledDepartureAlertEvent;
use App\Events\ScheduledRescheduledEvent;
use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\Driver;
use App\Models\Ride;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DriverRealtimeEventController extends Controller
{
    /**
     * Specification & Schema Documentation for Real-Time Socket / Push Events.
     * GET /api/v1/driver/realtime/events
     */
    public function specification(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'title' => 'Etiop Captain Mobile App - Real-Time Socket / Push Events Specification',
            'protocol' => 'WebSockets / Pusher Protocol & Server-Sent Events (SSE)',
            'channels' => [
                'privateDriverChannel' => 'private-driver.{driverId}',
                'radarChannel' => 'driver.radar',
                'scheduledChannel' => 'driver.scheduled',
            ],
            'events' => [
                [
                    'event' => 'ride.incoming',
                    'trigger' => 'Dispatched when new on-demand ride request matches captain in proximity',
                    'description' => '15s Radar popup alert with countdown timer, fare, distance, and instant Accept/Reject actions',
                    'samplePayload' => [
                        'event' => 'ride.incoming',
                        'data' => [
                            'rideId' => 10492,
                            'rideCode' => 'RAP-10492',
                            'customer' => [
                                'name' => 'Almaz Ayana',
                                'phone' => '+251913456789',
                                'rating' => 4.90,
                            ],
                            'pickupAddress' => 'Bole Medhanialem, Addis Ababa',
                            'dropoffAddress' => 'Kazanchis, Addis Ababa',
                            'distanceKm' => 4.8,
                            'estimatedFare' => 320.0,
                            'currency' => 'ETB',
                            'vehicleType' => 'Bike',
                            'paymentMethod' => 'CASH',
                            'expiresInSeconds' => 15,
                            'acceptEndpoint' => '/api/v1/driver/trips/RAP-10492/accept',
                            'rejectEndpoint' => '/api/v1/driver/trips/RAP-10492/reject',
                            'timestamp' => '2026-11-13T06:45:00Z',
                        ],
                    ],
                ],
                [
                    'event' => 'scheduled.rescheduled',
                    'trigger' => 'Dispatched when passenger or dispatcher shifts scheduled trip pickup time',
                    'description' => 'Real-time pickup reschedule sync on driver Scheduled tab',
                    'samplePayload' => [
                        'event' => 'scheduled.rescheduled',
                        'data' => [
                            'rideId' => 10490,
                            'rideCode' => 'RAP-10490',
                            'customerName' => 'Halle Gebrselassie',
                            'previousPickupTime' => '2026-11-13T14:00:00Z',
                            'updatedPickupTime' => '2026-11-13T15:30:00Z',
                            'pickupAddress' => 'Bole Terminal 2, Addis Ababa',
                            'dropoffAddress' => 'Hilton Hotel, Addis Ababa',
                            'rescheduledBy' => 'Passenger',
                            'reason' => 'Customer requested timing shift via mobile app',
                            'timestamp' => '2026-11-13T06:45:00Z',
                        ],
                    ],
                ],
                [
                    'event' => 'scheduled.departure_alert',
                    'trigger' => 'Dispatched 30 to 45 minutes prior to scheduled pickup time',
                    'description' => '30-45m advance departure alert push notification & sound alarm to begin transit',
                    'samplePayload' => [
                        'event' => 'scheduled.departure_alert',
                        'data' => [
                            'rideId' => 10490,
                            'rideCode' => 'RAP-10490',
                            'alertTitle' => 'Upcoming Scheduled Ride: Departure Alert',
                            'alertMessage' => 'Pickup scheduled in 35 minutes at Bole Terminal 2. Please start heading towards pickup location.',
                            'minutesUntilPickup' => 35,
                            'scheduledPickupTime' => '2026-11-13T15:30:00Z',
                            'pickupAddress' => 'Bole Terminal 2, Addis Ababa',
                            'customerName' => 'Halle Gebrselassie',
                            'customerPhone' => '+251914567890',
                            'action' => 'NAVIGATE_TO_PICKUP',
                            'timestamp' => '2026-11-13T06:45:00Z',
                        ],
                    ],
                ],
            ],
        ], 200);
    }

    /**
     * Development simulator secret key for local/testing authorization.
     */
    protected function getSimulatorKey(): string
    {
        return (string) (config('services.simulator.key') ?: env('DEV_SIMULATOR_KEY', 'rapido-dev-sim-secret-2026'));
    }

    /**
     * Verify whether the current request is authorized to invoke event simulation.
     */
    protected function authorizeSimulation(Request $request): ?JsonResponse
    {
        // 1. Strict Production Guard: Completely disabled in production
        if (app()->environment('production') || app()->isProduction()) {
            return response()->json([
                'success' => false,
                'message' => 'Real-time event simulation is strictly disabled in production environments.',
            ], 403);
        }

        // 2. Strict Environment Whitelist: Only local or testing environments permitted
        if (! app()->environment(['local', 'testing'])) {
            return response()->json([
                'success' => false,
                'message' => 'Real-time event simulation is only permitted in local or testing environments.',
            ], 403);
        }

        // 3. Strict Development Authorization Guard:
        // Ordinary mobile drivers MUST NOT have access to simulation.
        // Requires a dedicated development secret key in header or input.
        $configuredKey = $this->getSimulatorKey();
        $providedKey = (string) ($request->header('X-Dev-Simulator-Key') ?: $request->input('dev_simulator_key', ''));

        if (empty($providedKey) || ! hash_equals($configuredKey, $providedKey)) {
            return response()->json([
                'success' => false,
                'message' => 'Access denied. Ordinary driver accounts cannot invoke event simulations. A valid development simulator key is required.',
            ], 403);
        }

        return null;
    }

    /**
     * Simulate and Broadcast Real-Time Socket Event.
     * POST /api/v1/driver/realtime/simulate
     */
    public function simulate(Request $request): JsonResponse
    {
        // Enforce strict production & development authorization guard
        if ($authError = $this->authorizeSimulation($request)) {
            return $authError;
        }

        /** @var Driver $driver */
        $driver = auth('driver-api')->user();

        $validated = $request->validate([
            'event' => ['required', 'string', 'in:ride.incoming,scheduled.rescheduled,scheduled.departure_alert'],
            'rideId' => ['nullable'],
            'minutesUntilPickup' => ['nullable', 'integer'],
            'newPickupTime' => ['nullable', 'string'],
        ]);

        $ride = null;
        if (!empty($validated['rideId'])) {
            $ride = Ride::with('user')->where('id', $validated['rideId'])->orWhere('ride_code', $validated['rideId'])->first();
        }

        if (!$ride) {
            $ride = Ride::with('user')->latest()->first() ?? new Ride([
                'id' => 10492,
                'ride_code' => 'RAP-10492',
                'pickup_address' => 'Bole Medhanialem, Addis Ababa',
                'dropoff_address' => 'Kazanchis, Addis Ababa',
                'distance_km' => 4.8,
                'fare_amount' => 320.0,
                'vehicle_type' => 'Bike',
                'payment_method' => 'CASH',
                'status' => 'pending',
            ]);
        }

        $eventName = $validated['event'];
        $broadcastPayload = [];

        switch ($eventName) {
            case 'ride.incoming':
                $eventInstance = new RideIncomingEvent($driver, $ride);
                $broadcastPayload = $eventInstance->broadcastWith();

                // Save to Notification feed
                AppNotification::create([
                    'title' => "INCOMING RIDE: {$ride->ride_code} ({$ride->vehicle_type})",
                    'message' => "New ride from {$ride->pickup_address} to {$ride->dropoff_address}. Est: {$ride->fare_amount} ETB.",
                    'type' => 'ride',
                    'link' => '/driver/trips/' . $ride->id,
                    'is_read' => false,
                ]);
                break;

            case 'scheduled.rescheduled':
                $oldTime = now()->addHours(2)->toIso8601String();
                $newTime = $validated['newPickupTime'] ?? now()->addHours(3)->addMinutes(30)->toIso8601String();
                $eventInstance = new ScheduledRescheduledEvent($driver, $ride, $oldTime, $newTime);
                $broadcastPayload = $eventInstance->broadcastWith();

                AppNotification::create([
                    'title' => "TRIP RESCHEDULED: {$ride->ride_code}",
                    'message' => "Pickup timing updated to {$newTime}. Check scheduled tab.",
                    'type' => 'ride',
                    'link' => '/driver/scheduled',
                    'is_read' => false,
                ]);
                break;

            case 'scheduled.departure_alert':
                $mins = $validated['minutesUntilPickup'] ?? 35;
                $eventInstance = new ScheduledDepartureAlertEvent($driver, $ride, $mins);
                $broadcastPayload = $eventInstance->broadcastWith();

                AppNotification::create([
                    'title' => "DEPARTURE ALERT: {$ride->ride_code}",
                    'message' => "Scheduled pickup in {$mins} minutes at {$ride->pickup_address}. Start heading now.",
                    'type' => 'ride',
                    'link' => '/driver/scheduled',
                    'is_read' => false,
                ]);
                break;
        }

        return response()->json([
            'success' => true,
            'message' => "Real-Time Socket Event [{$eventName}] dispatched successfully to channel [private-driver.{$driver->id}].",
            'dispatchedEvent' => $eventName,
            'channel' => 'private-driver.' . $driver->id,
            'payload' => $broadcastPayload,
        ], 200);
    }

    /**
     * Real-Time Server-Sent Events (SSE) Stream.
     * GET /api/v1/driver/realtime/stream
     */
    public function stream(Request $request): StreamedResponse
    {
        /** @var Driver $driver */
        $driver = auth('driver-api')->user();

        return new StreamedResponse(function () use ($driver) {
            echo "event: connected\n";
            echo 'data: ' . json_encode([
                'status' => 'connected',
                'driverId' => $driver->id,
                'channel' => 'private-driver.' . $driver->id,
                'timestamp' => now()->toIso8601String(),
            ]) . "\n\n";
            ob_flush();
            flush();
        }, 200, [
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'no-cache',
            'Connection' => 'keep-alive',
            'X-Accel-Buffering' => 'no',
        ]);
    }

    /**
     * B.1.1 driver:telemetry:ping
     * POST /api/v1/driver/realtime/telemetry-ping
     */
    public function telemetryPing(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'heading' => ['nullable', 'numeric'],
            'speed_kmh' => ['nullable', 'numeric'],
            'accuracy' => ['nullable', 'numeric'],
            'is_duty_online' => ['nullable', 'boolean'],
            'active_trip_id' => ['nullable', 'string'],
        ]);

        $driver = auth('driver-api')->user();
        if ($driver) {
            $driver->update([
                'current_lat' => $validated['latitude'] ?? $driver->current_lat,
                'current_lng' => $validated['longitude'] ?? $driver->current_lng,
                'current_bearing' => $validated['heading'] ?? $driver->current_bearing,
                'current_speed' => $validated['speed_kmh'] ?? $driver->current_speed,
                'is_online' => $validated['is_duty_online'] ?? $driver->is_online,
            ]);
        }

        return response()->json([
            'success' => true,
            'event' => 'driver:telemetry:ack',
            'server_epoch_ms' => (int) (microtime(true) * 1000),
        ], 200);
    }

    /**
     * B.1.2 ride:offer:respond
     * POST /api/v1/driver/realtime/offer-respond
     */
    public function offerRespond(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'offer_id' => ['required', 'string'],
            'trip_id' => ['required', 'string'],
            'action' => ['required', 'in:ACCEPT,REJECT,TIMEOUT'],
        ]);

        $action = $validated['action'];
        $tripId = $validated['trip_id'];
        $driver = auth('driver-api')->user();

        if ($action === 'ACCEPT') {
            $ride = Ride::where('ride_code', $tripId)->orWhere('id', $tripId)->first();
            if ($ride) {
                $ride->update([
                    'driver_id' => $driver->id,
                    'status' => 'accepted',
                    'fsm_state' => \App\Services\TripStateMachine::STATE_ACCEPTED,
                    'accepted_at' => now(),
                ]);
            }
        }

        return response()->json([
            'success' => true,
            'action' => $action,
            'trip_id' => $tripId,
        ], 200);
    }

    /**
     * B.1.3 trip:status:update
     * POST /api/v1/driver/realtime/trip-status-update
     */
    public function tripStatusUpdate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'trip_id' => ['required', 'string'],
            'status' => ['required', 'string'], // ARRIVED_AT_PICKUP, IN_PROGRESS, ARRIVED_AT_DROPOFF
            'current_latitude' => ['nullable', 'numeric'],
            'current_longitude' => ['nullable', 'numeric'],
        ]);

        $tripId = $validated['trip_id'];
        $status = $validated['status'];

        $ride = Ride::where('ride_code', $tripId)->orWhere('id', $tripId)->first();
        if ($ride) {
            $updates = [];
            if ($status === 'ARRIVED_AT_PICKUP') {
                $updates['arrived_at'] = now();
                $updates['status'] = 'arrived';
                $updates['fsm_state'] = \App\Services\TripStateMachine::STATE_ARRIVED_PICKUP;
                $updates['driver_lat_at_pickup'] = $validated['current_latitude'] ?? null;
                $updates['driver_lng_at_pickup'] = $validated['current_longitude'] ?? null;
            } elseif ($status === 'IN_PROGRESS') {
                $updates['status'] = 'in_progress';
                $updates['fsm_state'] = \App\Services\TripStateMachine::STATE_IN_PROGRESS;
                $updates['started_at'] = now();
            } elseif ($status === 'ARRIVED_AT_DROPOFF') {
                $updates['fsm_state'] = \App\Services\TripStateMachine::STATE_ARRIVED_DROPOFF;
                $updates['arrived_dropoff_at'] = now();
            } elseif ($status === 'PAYMENT_PENDING') {
                $updates['fsm_state'] = \App\Services\TripStateMachine::STATE_PAYMENT_PENDING;
            } elseif ($status === 'COMPLETED') {
                $updates['status'] = 'completed';
                $updates['fsm_state'] = \App\Services\TripStateMachine::STATE_COMPLETED;
                $updates['completed_at'] = now();
            }
            if (!empty($updates)) {
                $ride->update($updates);
            }
        }

        return response()->json([
            'success' => true,
            'trip_id' => $tripId,
            'status' => $status,
        ], 200);
    }
}

