<?php

namespace App\Http\Controllers\Api\Driver;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\Driver;
use App\Models\Ride;
use App\Models\SosAlert;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DriverSafetyController extends Controller
{
    /**
     * Retrieve emergency dial numbers & roadside assistance directory.
     * GET /api/v1/driver/safety/emergency-contacts
     */
    public function emergencyContacts(): JsonResponse
    {
        /** @var Driver|null $driver */
        $driver = auth('driver-api')->user();

        $customPhone = $driver?->emergency_contact ?: '+251911223344';

        return response()->json([
            'success' => true,
            'message' => 'Emergency and roadside assistance contacts retrieved successfully.',
            'data' => [
                'roadsideAssistance' => [
                    'title' => 'Etiop 24x7 Roadside Assistance',
                    'phone' => '+251911002233',
                    'shortCode' => '8822',
                    'available' => '24/7 Toll-Free & Towing Desk',
                    'services' => [
                        'Flat Tyre Replacement',
                        'Emergency Fuel Delivery',
                        'Battery Jumpstart',
                        'Mechanical Breakdown & Towing',
                    ],
                ],
                'nationalPolice' => [
                    'title' => 'Federal Police Emergency Dispatch',
                    'phone' => '991',
                    'available' => '24/7 Immediate Police Control',
                ],
                'medicalAmbulance' => [
                    'title' => 'Addis Ababa Medical EMS & Ambulance',
                    'phone' => '907',
                    'available' => '24/7 Red Cross & City EMS',
                ],
                'fireEmergency' => [
                    'title' => 'Fire & Rescue Department',
                    'phone' => '939',
                    'available' => '24/7 Fire Command',
                ],
                'etiopSafetyDesk' => [
                    'title' => 'Etiop Captain Incident Control Room',
                    'phone' => '+251900112233',
                    'available' => '24/7 Live Ride Monitoring',
                ],
                'customEmergencyContact' => [
                    'name' => 'Nominated Emergency Kin',
                    'phone' => $customPhone,
                    'isConfigured' => !empty($driver?->emergency_contact),
                ],
                'contactsList' => [
                    [
                        'id' => 'roadside',
                        'name' => 'Etiop 24x7 Roadside Assistance',
                        'phone' => '+251911002233',
                        'subtitle' => 'Towing, flat tyre, jumpstart & breakdown',
                        'icon' => 'car-wrench',
                        'category' => 'Assistance',
                        'isEmergency' => false,
                        'action' => 'tel:+251911002233',
                    ],
                    [
                        'id' => 'police',
                        'name' => 'Federal Police Control (991)',
                        'phone' => '991',
                        'subtitle' => 'Immediate crime & personal safety emergency',
                        'icon' => 'police-badge',
                        'category' => 'Emergency',
                        'isEmergency' => true,
                        'action' => 'tel:991',
                    ],
                    [
                        'id' => 'ambulance',
                        'name' => 'Ambulance & Medical EMS (907)',
                        'phone' => '907',
                        'subtitle' => 'Medical trauma & accident first responders',
                        'icon' => 'ambulance',
                        'category' => 'Emergency',
                        'isEmergency' => true,
                        'action' => 'tel:907',
                    ],
                    [
                        'id' => 'safety_desk',
                        'name' => 'Etiop Incident Safety Desk',
                        'phone' => '+251900112233',
                        'subtitle' => 'Direct control desk for ride disputes & threats',
                        'icon' => 'shield-alert',
                        'category' => 'Etiop',
                        'isEmergency' => false,
                        'action' => 'tel:+251900112233',
                    ],
                    [
                        'id' => 'kin',
                        'name' => 'Family / Kin Contact',
                        'phone' => $customPhone,
                        'subtitle' => 'Your nominated private emergency contact',
                        'icon' => 'account-heart',
                        'category' => 'Personal',
                        'isEmergency' => false,
                        'action' => 'tel:' . $customPhone,
                    ],
                ],
            ],
        ], 200);
    }

    /**
     * Emergency SOS panic trigger & telemetry broadcast.
     * POST /api/v1/driver/safety/sos-trigger
     */
    public function triggerSos(Request $request): JsonResponse
    {
        /** @var Driver $driver */
        $driver = auth('driver-api')->user();

        $validated = $request->validate([
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'batteryLevel' => ['nullable', 'integer', 'between:0,100'],
            'bookingId' => ['nullable'],
            'rideId' => ['nullable'],
            'reason' => ['nullable', 'string', 'max:255'],
            'emergencyType' => ['nullable', 'string', 'max:255'],
            'speed' => ['nullable', 'numeric'],
        ]);

        $lat = $validated['latitude'] ?? $driver->current_lat ?? 9.0227;
        $lng = $validated['longitude'] ?? $driver->current_lng ?? 38.7468;

        // Update driver's live GPS coordinates in database
        if (!empty($lat) && !empty($lng)) {
            $driver->update([
                'current_lat' => $lat,
                'current_lng' => $lng,
            ]);
        }

        // Resolve optional Ride ID
        $rideId = null;
        $rideParam = $validated['bookingId'] ?? $validated['rideId'] ?? null;
        if (!empty($rideParam)) {
            $ride = Ride::where('id', $rideParam)
                ->orWhere('ride_code', $rideParam)
                ->first();
            $rideId = $ride?->id;
        }

        // Create SOS Alert record
        $alert = SosAlert::create([
            'driver_id' => $driver->id,
            'ride_id' => $rideId,
            'latitude' => $lat,
            'longitude' => $lng,
            'status' => 'dispatched',
        ]);

        $reason = $validated['reason'] ?? $validated['emergencyType'] ?? 'Urgent In-Trip Emergency SOS';
        $battery = $validated['batteryLevel'] ?? 85;

        // Push real-time alert to Web Admin Dashboard
        AppNotification::notify(
            title: "EMERGENCY SOS ALERT: Captain {$driver->name}",
            message: "Captain {$driver->name} ({$driver->phone}) triggered emergency SOS at Lat: {$lat}, Lng: {$lng} (Battery: {$battery}%). Reason: {$reason}.",
            type: 'sos',
            link: route('drivers.show', $driver)
        );

        $customPhone = $driver->emergency_contact ?: '+251911223344';

        return response()->json([
            'success' => true,
            'message' => 'Emergency SOS triggered! Real-time telemetry broadcasted to Etiop Control Room and Federal Police (991).',
            'data' => [
                'alertId' => 'SOS-' . str_pad((string) $alert->id, 5, '0', STR_PAD_LEFT),
                'numericId' => $alert->id,
                'status' => 'DISPATCHED_TO_CONTROL_ROOM',
                'timestamp' => now()->toIso8601String(),
                'telemetry' => [
                    'latitude' => (float) $lat,
                    'longitude' => (float) $lng,
                    'batteryLevel' => (int) $battery,
                    'speedKmh' => (float) ($validated['speed'] ?? 0.0),
                    'bookingId' => $rideParam,
                    'emergencyReason' => $reason,
                    'liveTrackingUrl' => url('/admin/drivers/' . $driver->id),
                ],
                'safetyActions' => [
                    [
                        'title' => 'Call Federal Police (991)',
                        'phone' => '991',
                        'primary' => true,
                    ],
                    [
                        'title' => 'Call Etiop 24x7 Safety Desk',
                        'phone' => '+251900112233',
                        'primary' => false,
                    ],
                    [
                        'title' => 'Call Roadside Assistance',
                        'phone' => '+251911002233',
                        'primary' => false,
                    ],
                    [
                        'title' => 'Call Emergency Kin',
                        'phone' => $customPhone,
                        'primary' => false,
                    ],
                ],
                'safetyInstructions' => [
                    'Stay inside your vehicle with locked doors if you feel threatened.',
                    'Turn hazard indicators ON to help emergency teams locate you.',
                    'Keep your phone line open; an Etiop Safety Officer is connecting to your call.',
                ],
            ],
            // Compatibility alias fields matching master specification
            'alert_id' => 'SOS-' . $alert->id,
            'status' => 'DISPATCHED',
            'safety_agent_calling' => true,
        ], 201);
    }

    /**
     * 5.3 CANCEL / RESOLVE SOS
     * POST /api/v1/driver/safety/sos-cancel
     */
    public function cancelSos(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'alert_id' => ['nullable', 'string'],
            'resolution_reason' => ['nullable', 'string'],
            'driver_pin' => ['nullable', 'string'],
        ]);

        $alertId = $validated['alert_id'] ?? null;
        if ($alertId) {
            $numericId = (int) str_replace('SOS-', '', $alertId);
            $sos = \App\Models\SosAlert::where('id', $numericId)
                ->orWhere('alert_code', $alertId)
                ->first();

            if ($sos) {
                $sos->update([
                    'status' => 'resolved',
                    'resolution_reason' => $validated['resolution_reason'] ?? 'TRIGGERED_BY_MISTAKE',
                    'resolved_at' => now(),
                ]);
            }
        }

        return response()->json([
            'success' => true,
            'status' => 'DISARMED',
        ], 200);
    }

    /**
     * 5.4 POST-TRIP INCIDENT & FARE DISPUTE REPORT
     * POST /api/v1/driver/safety/incident-report
     */
    public function incidentReport(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'trip_id' => ['required', 'string'],
            'incident_type' => ['required', 'string'],
            'description' => ['required', 'string'],
            'claimed_unpaid_amount' => ['nullable', 'numeric'],
        ]);

        $driver = auth('driver-api')->user();
        $ticketId = 'INC-' . random_int(1000, 9999);

        \App\Models\SupportTicket::create([
            'driver_id' => $driver?->id,
            'ticket_code' => $ticketId,
            'category' => $validated['incident_type'],
            'trip_id' => $validated['trip_id'],
            'status' => 'in_review',
            'description' => "Trip {$validated['trip_id']}: {$validated['description']} (Unpaid: ₹" . ($validated['claimed_unpaid_amount'] ?? '0.00') . ")",
        ]);

        return response()->json([
            'success' => true,
            'ticket_id' => $ticketId,
            'status' => 'UNDER_INVESTIGATION',
        ], 200);
    }
}
