<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FcmNotificationService
{
    /**
     * Standard FCM Android Notification Channels.
     */
    public const CHANNEL_DISPATCH = 'etiop_dispatch_channel';
    public const CHANNEL_DUTY = 'etiop_duty_channel';
    public const CHANNEL_UPDATES = 'etiop_updates_channel';

    /**
     * Send Raw FCM v1 Notification Message.
     */
    public function send(string $targetToken, array $androidConfig, array $dataPayload): array
    {
        $payload = [
            'message' => [
                'token' => $targetToken,
                'android' => $androidConfig,
                'data' => array_map(fn ($val) => (string) $val, $dataPayload),
            ],
        ];

        // If in testing or local environment without google-services credentials, log and return simulated 200 OK
        $fcmProjectId = config('services.fcm.project_id', 'etiop-app-production');
        $fcmServerKey = config('services.fcm.server_key');

        if (! $fcmServerKey || app()->environment('testing', 'local')) {
            Log::info('[FCM Service] Simulated dispatch to ' . substr($targetToken, 0, 15) . '...', $payload);

            return [
                'success' => true,
                'messageId' => 'projects/' . $fcmProjectId . '/messages/' . bin2hex(random_bytes(12)),
                'simulated' => true,
                'payload' => $payload,
            ];
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->getAccessToken(),
                'Content-Type' => 'application/json; UTF-8',
            ])->post("https://fcm.googleapis.com/v1/projects/{$fcmProjectId}/messages:send", $payload);

            return [
                'success' => $response->successful(),
                'statusCode' => $response->status(),
                'response' => $response->json(),
                'payload' => $payload,
            ];
        } catch (\Throwable $e) {
            Log::error('[FCM Service] Exception sending push: ' . $e->getMessage(), ['exception' => $e]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
                'payload' => $payload,
            ];
        }
    }

    /**
     * Event 1: INCOMING RIDE REQUEST (Heads-up Call Popup, 25s TTL)
     */
    public function sendRideIncomingOffer(string $driverToken, array $params): array
    {
        $fare = number_format((float) ($params['total_fare'] ?? 85.00), 2, '.', '');
        $payment = strtoupper($params['payment_method'] ?? 'CASH');

        $android = [
            'priority' => 'HIGH',
            'ttl' => '25s',
            'notification' => [
                'channel_id' => self::CHANNEL_DISPATCH,
                'title' => "🔔 NEW RIDE OFFER (₹{$fare} {$payment})",
                'body' => "📍 Pickup: " . ($params['pickup_address_short'] ?? 'Nearby') . " (" . ($params['pickup_distance_km'] ?? '1.2') . " km)\n🏁 Drop: " . ($params['dropoff_address_short'] ?? 'Destination') . " (" . ($params['trip_distance_km'] ?? '4.5') . " km)",
                'sound' => 'default',
                'click_action' => 'FLUTTER_NOTIFICATION_CLICK',
            ],
        ];

        $data = [
            'event' => 'ride_incoming',
            'type' => 'ride_incoming',
            'bookingId' => (string) ($params['bookingId'] ?? $params['tripId'] ?? 'ETR-TRIP-8841'),
            'tripId' => (string) ($params['tripId'] ?? $params['bookingId'] ?? 'ETR-TRIP-8841'),
            'service_type' => (string) ($params['service_type'] ?? 'AUTO'),
            'passenger_name' => (string) ($params['passenger_name'] ?? 'Rider'),
            'passenger_rating' => (string) ($params['passenger_rating'] ?? '4.8'),
            'pickup_address' => (string) ($params['pickup_address'] ?? 'Pickup Location'),
            'pickup_lat' => (string) ($params['pickup_lat'] ?? '23.2185'),
            'pickup_lng' => (string) ($params['pickup_lng'] ?? '77.4328'),
            'dropoff_address' => (string) ($params['dropoff_address'] ?? 'Dropoff Location'),
            'dropoff_lat' => (string) ($params['dropoff_lat'] ?? '23.2325'),
            'dropoff_lng' => (string) ($params['dropoff_lng'] ?? '77.4352'),
            'total_fare' => $fare,
            'estimated_earnings' => (string) ($params['estimated_earnings'] ?? '75.00'),
            'pickup_distance_km' => (string) ($params['pickup_distance_km'] ?? '1.2'),
            'trip_distance_km' => (string) ($params['trip_distance_km'] ?? '4.5'),
            'payment_method' => $payment,
            'surge_multiplier' => (string) ($params['surge_multiplier'] ?? '1.0'),
            'expires_in_seconds' => (string) ($params['expires_in_seconds'] ?? '20'),
            'force' => 'true',
        ];

        return $this->send($driverToken, $android, $data);
    }

    /**
     * Event 1B: INCOMING PARCEL DELIVERY OFFER (Heads-up Popup, 25s TTL)
     */
    public function sendParcelIncomingOffer(string $driverToken, array $params): array
    {
        $fare = number_format((float) ($params['totalFare'] ?? $params['total_fare'] ?? 65.00), 2, '.', '');
        $payment = strtoupper($params['paymentMethod'] ?? $params['payment_method'] ?? 'CASH');
        $bookingId = (string) ($params['bookingId'] ?? 'ETP-0000');

        $android = [
            'priority' => 'HIGH',
            'ttl' => '25s',
            'notification' => [
                'channel_id' => self::CHANNEL_DISPATCH,
                'title' => "📦 NEW PARCEL DELIVERY (₹{$fare} {$payment})",
                'body' => "📍 Pickup: " . ($params['pickupAddress'] ?? 'Pickup') . "\n🏁 Drop: " . ($params['dropoffAddress'] ?? 'Dropoff'),
                'sound' => 'default',
                'click_action' => 'FLUTTER_NOTIFICATION_CLICK',
            ],
        ];

        $data = [
            'event' => 'parcel_incoming',
            'type' => 'parcel',
            'orderType' => 'parcel',
            'serviceType' => 'parcel',
            'isParcel' => 'true',
            'bookingId' => $bookingId,
            'tripId' => $bookingId,
            'id' => (string) ($params['id'] ?? ''),
            'vehicleType' => (string) ($params['vehicleType'] ?? '2_wheeler'),
            'packageCategory' => (string) ($params['packageCategory'] ?? 'Documents'),
            'weightLabel' => (string) ($params['weightLabel'] ?? '1-5 kg'),
            'pickupAddress' => (string) ($params['pickupAddress'] ?? ''),
            'pickup_address' => (string) ($params['pickupAddress'] ?? ''),
            'pickupLat' => (string) ($params['pickupLat'] ?? '23.2332'),
            'pickupLng' => (string) ($params['pickupLng'] ?? '77.4343'),
            'dropoffAddress' => (string) ($params['dropoffAddress'] ?? ''),
            'dropoff_address' => (string) ($params['dropoffAddress'] ?? ''),
            'dropLat' => (string) ($params['dropLat'] ?? '23.2156'),
            'dropLng' => (string) ($params['dropLng'] ?? '77.4412'),
            'totalFare' => $fare,
            'total_fare' => $fare,
            'pickupOtp' => (string) ($params['pickupOtp'] ?? ''),
            'deliveryOtp' => (string) ($params['deliveryOtp'] ?? ''),
            'senderName' => (string) ($params['senderName'] ?? 'Sender'),
            'receiverName' => (string) ($params['receiverName'] ?? 'Receiver'),
            'paymentMethod' => $payment,
            'expires_in_seconds' => '25',
            'force' => 'true',
        ];

        return $this->send($driverToken, $android, $data);
    }

    /**
     * Event 2: PASSENGER CANCELLED RIDE
     */
    public function sendTripCancelledByUser(string $driverToken, array $params): array
    {
        $tripId = $params['tripId'] ?? 'TRIP';
        $fee = number_format((float) ($params['cancellation_fee_credited'] ?? 0.0), 2, '.', '');

        $android = [
            'priority' => 'HIGH',
            'notification' => [
                'channel_id' => self::CHANNEL_UPDATES,
                'title' => '❌ Ride Cancelled by Passenger',
                'body' => "Passenger cancelled {$tripId}. ₹{$fee} fee credited to wallet.",
            ],
        ];

        $data = [
            'event' => 'trip_cancelled_by_user',
            'tripId' => (string) $tripId,
            'cancellation_fee_credited' => $fee,
            'reason' => (string) ($params['reason'] ?? 'PASSENGER_CHANGED_MIND'),
        ];

        return $this->send($driverToken, $android, $data);
    }

    /**
     * Event 3: DESTINATION CHANGED BY PASSENGER MID-TRIP
     */
    public function sendDestinationChanged(string $driverToken, array $params): array
    {
        $tripId = $params['tripId'] ?? 'TRIP';
        $fare = number_format((float) ($params['updated_fare'] ?? 100.0), 2, '.', '');
        $drop = $params['new_dropoff_address'] ?? 'Updated Destination';

        $android = [
            'priority' => 'HIGH',
            'notification' => [
                'channel_id' => self::CHANNEL_UPDATES,
                'title' => '🔄 Destination Updated',
                'body' => "New Drop: {$drop}. Fare updated to ₹{$fare}.",
            ],
        ];

        $data = [
            'event' => 'destination_changed',
            'tripId' => (string) $tripId,
            'new_dropoff_address' => (string) $drop,
            'new_dropoff_lat' => (string) ($params['new_dropoff_lat'] ?? '0.0'),
            'new_dropoff_lng' => (string) ($params['new_dropoff_lng'] ?? '0.0'),
            'updated_fare' => $fare,
        ];

        return $this->send($driverToken, $android, $data);
    }

    /**
     * Event 4: IN-APP PASSENGER CHAT MESSAGE
     */
    public function sendChatMessage(string $driverToken, array $params): array
    {
        $sender = $params['sender_name'] ?? 'Passenger';
        $text = $params['message_text'] ?? 'New message';

        $android = [
            'priority' => 'HIGH',
            'notification' => [
                'channel_id' => self::CHANNEL_UPDATES,
                'title' => "💬 Message from {$sender}",
                'body' => $text,
            ],
        ];

        $data = [
            'event' => 'chat_message',
            'tripId' => (string) ($params['tripId'] ?? ''),
            'sender' => (string) ($params['sender'] ?? 'passenger'),
            'message_text' => (string) $text,
        ];

        return $this->send($driverToken, $android, $data);
    }

    /**
     * Event 5: INSTANT CASHOUT SUCCESS
     */
    public function sendPayoutSuccess(string $driverToken, array $params): array
    {
        $amount = number_format((float) ($params['amount'] ?? 500.00), 2, '.', '');

        $android = [
            'priority' => 'NORMAL',
            'notification' => [
                'channel_id' => self::CHANNEL_UPDATES,
                'title' => '💰 Instant Cashout Successful!',
                'body' => "₹{$amount} transferred to your bank account successfully.",
            ],
        ];

        $data = [
            'event' => 'payout_success',
            'payout_id' => (string) ($params['payout_id'] ?? 'TRF-' . strtoupper(bin2hex(random_bytes(4)))),
            'amount' => $amount,
            'utr' => (string) ($params['utr'] ?? 'UTR-' . random_int(100000000, 999999999)),
        ];

        return $this->send($driverToken, $android, $data);
    }

    /**
     * Event 6: CASHOUT FAILED NOTIFICATION
     */
    public function sendPayoutFailed(string $driverToken, array $params): array
    {
        $amount = number_format((float) ($params['amount'] ?? 500.00), 2, '.', '');

        $android = [
            'priority' => 'HIGH',
            'notification' => [
                'channel_id' => self::CHANNEL_UPDATES,
                'title' => '⚠️ Cashout Transfer Failed',
                'body' => "Bank rejected payout of ₹{$amount}. Amount refunded to wallet.",
            ],
        ];

        $data = [
            'event' => 'payout_failed',
            'payout_id' => (string) ($params['payout_id'] ?? 'TRF-FAILED'),
            'amount' => $amount,
            'failure_reason' => (string) ($params['failure_reason'] ?? 'INVALID_ACCOUNT_OR_IFSC'),
        ];

        return $this->send($driverToken, $android, $data);
    }

    /**
     * Event 7: KYC DOCUMENT VERIFICATION STATUS
     */
    public function sendKycStatusUpdate(string $driverToken, array $params): array
    {
        $doc = $params['document_type'] ?? 'DRIVING_LICENSE';
        $status = strtoupper($params['status'] ?? 'VERIFIED');
        $docLabel = ucwords(str_replace('_', ' ', strtolower($doc)));

        $isApproved = ($status === 'VERIFIED' || $status === 'APPROVED');
        $title = $isApproved ? "✅ {$docLabel} Approved" : "❌ {$docLabel} Verification Failed";
        $body = $isApproved
            ? "Your documents are verified. You can now toggle Duty Online."
            : ($params['reason'] ?? "Document could not be verified. Please re-upload clear photo.");

        $android = [
            'priority' => 'HIGH',
            'notification' => [
                'channel_id' => self::CHANNEL_UPDATES,
                'title' => $title,
                'body' => $body,
            ],
        ];

        $data = [
            'event' => 'kyc_status_update',
            'document_type' => (string) $doc,
            'status' => (string) $status,
        ];

        return $this->send($driverToken, $android, $data);
    }

    /**
     * Event 8: NEARBY HIGH DEMAND / SURGE ALERT
     */
    public function sendSurgeAlert(string $driverToken, array $params): array
    {
        $zone = $params['zone_name'] ?? 'City Center';
        $surge = (string) ($params['surge_multiplier'] ?? '1.4');

        $android = [
            'priority' => 'NORMAL',
            'notification' => [
                'channel_id' => self::CHANNEL_UPDATES,
                'title' => '⚡ High Demand Area Alert!',
                'body' => "Demand is surging at {$zone} ({$surge}x). Head there now!",
            ],
        ];

        $data = [
            'event' => 'surge_alert',
            'zone_name' => (string) $zone,
            'surge_multiplier' => $surge,
        ];

        return $this->send($driverToken, $android, $data);
    }

    /**
     * Send User Live Alert Notification (Driver Assigned / Arrived / Parcel).
     * Exact HTTP v1 payload format required by Etiop User Mobile Flutter App.
     */
    public function sendUserAlert(string $userFcmToken, string $title, string $body, string $type, string $bookingId): array
    {
        $payload = [
            'message' => [
                'token' => $userFcmToken,
                'notification' => [
                    'title' => $title,
                    'body' => $body,
                ],
                'data' => [
                    'type' => (string) $type,
                    'action' => (string) $type,
                    'bookingId' => (string) $bookingId,
                ],
                'android' => [
                    'priority' => 'HIGH',
                    'notification' => [
                        'channel_id' => self::CHANNEL_UPDATES,
                        'sound' => 'default',
                        'click_action' => 'FLUTTER_NOTIFICATION_CLICK',
                    ],
                ],
            ],
        ];

        $fcmProjectId = config('services.fcm.project_id', 'etiop-app-production');
        $fcmServerKey = config('services.fcm.server_key');

        if (! $fcmServerKey || app()->environment('testing', 'local')) {
            Log::info('[FCM Service] User alert sent to ' . substr($userFcmToken, 0, 15) . '...', $payload);

            return [
                'success' => true,
                'messageId' => 'projects/' . $fcmProjectId . '/messages/' . bin2hex(random_bytes(12)),
                'simulated' => true,
                'payload' => $payload,
            ];
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->getAccessToken(),
                'Content-Type' => 'application/json; UTF-8',
            ])->post("https://fcm.googleapis.com/v1/projects/{$fcmProjectId}/messages:send", $payload);

            return [
                'success' => $response->successful(),
                'statusCode' => $response->status(),
                'response' => $response->json(),
                'payload' => $payload,
            ];
        } catch (\Throwable $e) {
            Log::error('[FCM Service] Exception sending user alert push: ' . $e->getMessage(), ['exception' => $e]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
                'payload' => $payload,
            ];
        }
    }

    /**
     * Dummy OAuth2 access token for FCM HTTP v1 API.
     */
    protected function getAccessToken(): string
    {
        return 'mock_fcm_oauth_token';
    }
}
