<?php

namespace Tests\Feature;

use App\Models\Driver;
use App\Models\DriverWallet;
use App\Models\Ride;
use App\Models\User;
use App\Services\FcmNotificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DriverOpsParityTest extends TestCase
{
    use RefreshDatabase;

    protected Driver $driver;
    protected string $driverToken;
    protected User $rider;
    protected Ride $ride;

    protected function setUp(): void
    {
        parent::setUp();

        auth()->shouldUse('driver-api');
        auth('driver-api')->forgetUser();

        $this->driver = Driver::create([
            'name' => 'Akash Yadav',
            'phone' => '+919810482918',
            'email' => 'akash.yadav@etiop.in',
            'city' => 'Bhopal',
            'vehicle_type' => 'Auto',
            'vehicle_number' => 'MP 04 RA 8841',
            'vehicle_model' => 'Bajaj Compact 4S',
            'license_number' => 'MP-04-2021-998841',
            'verification_status' => 'verified',
            'status' => 'active',
            'is_online' => true,
            'fcm_token' => 'fcm_token_akash_yadav_test_device',
            'destination_filters_remaining_today' => 2,
        ]);

        DriverWallet::create([
            'driver_id' => $this->driver->id,
            'balance' => 2500.00,
            'currency' => 'INR',
            'is_locked' => false,
        ]);

        $this->driverToken = auth('driver-api')->login($this->driver);

        $this->rider = User::create([
            'name' => 'Rahul Sharma',
            'phone' => '+919876501234',
            'email' => 'rahul.sharma@example.com',
            'password' => Hash::make('secret123'),
        ]);

        $this->ride = Ride::create([
            'ride_code' => 'ETR-TRIP-8841',
            'user_id' => $this->rider->id,
            'driver_id' => $this->driver->id,
            'pickup_address' => 'Arera Colony, Bhopal',
            'dropoff_address' => 'MP Nagar Zone 1, Bhopal',
            'pickup_lat' => 23.2185,
            'pickup_lng' => 77.4328,
            'dropoff_lat' => 23.2325,
            'dropoff_lng' => 77.4352,
            'fare_amount' => 85.00,
            'vehicle_type' => 'Auto',
            'status' => 'accepted',
            'start_otp' => '7194',
        ]);
    }

    protected function headers(): array
    {
        return [
            'Authorization' => 'Bearer ' . $this->driverToken,
            'Accept' => 'application/json',
        ];
    }

    // =========================================================================
    // PART A: FCM SPECIFICATION TESTS
    // =========================================================================

    public function test_fcm_service_incoming_ride_offer_schema(): void
    {
        $fcm = new FcmNotificationService();
        $result = $fcm->sendRideIncomingOffer('test_token_8841', [
            'bookingId' => 'ETR-TRIP-8841',
            'tripId' => 'ETR-TRIP-8841',
            'service_type' => 'AUTO',
            'passenger_name' => 'Rahul Sharma',
            'total_fare' => 85.00,
            'pickup_address_short' => 'Arera Colony',
            'dropoff_address_short' => 'MP Nagar',
        ]);

        $this->assertTrue($result['success']);
        $android = $result['payload']['message']['android'];
        $data = $result['payload']['message']['data'];

        $this->assertSame(FcmNotificationService::CHANNEL_DISPATCH, $android['notification']['channel_id']);
        $this->assertSame('HIGH', $android['priority']);
        $this->assertSame('25s', $android['ttl']);
        $this->assertSame('ride_incoming', $data['event']);
        $this->assertSame('ETR-TRIP-8841', $data['bookingId']);
        $this->assertSame('85.00', $data['total_fare']);
    }

    public function test_fcm_service_passenger_cancelled_schema(): void
    {
        $fcm = new FcmNotificationService();
        $result = $fcm->sendTripCancelledByUser('test_token_8841', [
            'tripId' => 'ETR-TRIP-8841',
            'cancellation_fee_credited' => 25.00,
            'reason' => 'PASSENGER_CHANGED_MIND',
        ]);

        $this->assertTrue($result['success']);
        $data = $result['payload']['message']['data'];
        $this->assertSame('trip_cancelled_by_user', $data['event']);
        $this->assertSame('25.00', $data['cancellation_fee_credited']);
    }

    public function test_fcm_service_destination_changed_schema(): void
    {
        $fcm = new FcmNotificationService();
        $result = $fcm->sendDestinationChanged('test_token_8841', [
            'tripId' => 'ETR-TRIP-8841',
            'new_dropoff_address' => 'Bansal One, Habibganj, Bhopal',
            'updated_fare' => 115.00,
        ]);

        $this->assertTrue($result['success']);
        $data = $result['payload']['message']['data'];
        $this->assertSame('destination_changed', $data['event']);
        $this->assertSame('115.00', $data['updated_fare']);
    }

    public function test_fcm_service_chat_and_payout_schemas(): void
    {
        $fcm = new FcmNotificationService();

        // Chat
        $chat = $fcm->sendChatMessage('token', [
            'tripId' => 'ETR-TRIP-8841',
            'message_text' => 'I am waiting near Gate 2.',
        ]);
        $this->assertTrue($chat['success']);
        $this->assertSame('chat_message', $chat['payload']['message']['data']['event']);

        // Payout Success
        $payoutSuccess = $fcm->sendPayoutSuccess('token', [
            'amount' => 500.00,
            'payout_id' => 'TRF-98124912',
            'utr' => 'UTR-98104829182',
        ]);
        $this->assertTrue($payoutSuccess['success']);
        $this->assertSame('payout_success', $payoutSuccess['payload']['message']['data']['event']);

        // Payout Failed
        $payoutFailed = $fcm->sendPayoutFailed('token', [
            'amount' => 500.00,
            'failure_reason' => 'INVALID_IFSC_CODE',
        ]);
        $this->assertTrue($payoutFailed['success']);
        $this->assertSame('payout_failed', $payoutFailed['payload']['message']['data']['event']);

        // KYC Status Update
        $kyc = $fcm->sendKycStatusUpdate('token', [
            'document_type' => 'DRIVING_LICENSE',
            'status' => 'VERIFIED',
        ]);
        $this->assertTrue($kyc['success']);
        $this->assertSame('kyc_status_update', $kyc['payload']['message']['data']['event']);

        // Surge Alert
        $surge = $fcm->sendSurgeAlert('token', [
            'zone_name' => 'MP Nagar Zone 1',
            'surge_multiplier' => '1.5',
        ]);
        $this->assertTrue($surge['success']);
        $this->assertSame('surge_alert', $surge['payload']['message']['data']['event']);
    }

    // =========================================================================
    // PART B: REALTIME DISPATCH EMISSIONS (HTTP FALLBACK PROTOCOL)
    // =========================================================================

    public function test_b1_telemetry_ping(): void
    {
        $response = $this->withHeaders($this->headers())->postJson('/api/v1/driver/realtime/telemetry-ping', [
            'latitude' => 23.2332,
            'longitude' => 77.4343,
            'heading' => 182.5,
            'speed_kmh' => 28.4,
            'accuracy' => 4.2,
            'is_duty_online' => true,
            'active_trip_id' => 'ETR-TRIP-8841',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'event' => 'driver:telemetry:ack',
            ])
            ->assertJsonStructure(['server_epoch_ms']);
    }

    public function test_b2_offer_respond(): void
    {
        $response = $this->withHeaders($this->headers())->postJson('/api/v1/driver/realtime/offer-respond', [
            'offer_id' => 'OFFER-991204',
            'trip_id' => 'ETR-TRIP-8841',
            'action' => 'ACCEPT',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'action' => 'ACCEPT',
                'trip_id' => 'ETR-TRIP-8841',
            ]);
    }

    public function test_b3_trip_status_update(): void
    {
        $response = $this->withHeaders($this->headers())->postJson('/api/v1/driver/realtime/trip-status-update', [
            'trip_id' => 'ETR-TRIP-8841',
            'status' => 'ARRIVED_AT_PICKUP',
            'current_latitude' => 23.2185,
            'current_longitude' => 77.4328,
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'trip_id' => 'ETR-TRIP-8841',
                'status' => 'ARRIVED_AT_PICKUP',
            ]);
    }

    // =========================================================================
    // PART C MODULE 1: TRIP OPERATIONS & NAVIGATION
    // =========================================================================

    public function test_1_1_get_pending_dispatch_offers(): void
    {
        Ride::create([
            'ride_code' => 'ETR-TRIP-9901',
            'user_id' => $this->rider->id,
            'pickup_address' => 'Arera Colony, Bhopal',
            'dropoff_address' => 'MP Nagar Zone 1, Bhopal',
            'fare_amount' => 85.00,
            'vehicle_type' => 'Auto',
            'status' => 'pending',
        ]);

        $response = $this->withHeaders($this->headers())->getJson('/api/v1/driver/trips/pending-offers');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'has_active_offer' => true,
            ])
            ->assertJsonStructure([
                'offer' => [
                    'offer_id',
                    'trip_id',
                    'service_type',
                    'remaining_seconds',
                    'pickup_address',
                    'dropoff_address',
                    'fare',
                ],
            ]);
    }

    public function test_1_2_verify_rider_start_otp(): void
    {
        $response = $this->withHeaders($this->headers())->postJson("/api/v1/driver/trips/{$this->ride->ride_code}/verify-start-otp", [
            'otp' => '7194',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'trip_status' => 'in_progress',
            ]);

        $this->ride->refresh();
        $this->assertSame('in_progress', $this->ride->status);
    }

    public function test_1_3_complete_trip_and_finalize_fare(): void
    {
        $response = $this->withHeaders($this->headers())->postJson("/api/v1/driver/trips/{$this->ride->ride_code}/complete-trip", [
            'final_odometer' => 12480,
            'drop_lat' => 23.2325,
            'drop_lng' => 77.4352,
            'toll_charges' => 45.00,
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'trip_status' => 'completed',
            ])
            ->assertJsonStructure([
                'invoice_id',
                'fare_summary' => [
                    'base_fare',
                    'distance_fare',
                    'surge_fare',
                    'platform_fee',
                    'driver_earnings',
                ],
            ]);

        $this->ride->refresh();
        $this->assertSame('completed', $this->ride->status);
    }

    public function test_1_4_add_highway_toll_and_parking(): void
    {
        $response = $this->withHeaders($this->headers())->postJson("/api/v1/driver/trips/{$this->ride->ride_code}/add-toll-parking", [
            'type' => 'TOLL',
            'amount' => 60.00,
            'receipt_image_url' => 'https://etiop-storage.s3.amazonaws.com/receipts/toll_9912.jpg',
            'location_note' => 'Bhopal Bypass Toll',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'toll_added' => 60.00,
                'updated_total_fare' => 145.00,
            ]);

        $this->ride->refresh();
        $this->assertEquals(60.00, $this->ride->toll_charges);
        $this->assertEquals(145.00, $this->ride->fare_amount);
    }

    public function test_1_5_claim_cancellation_fee(): void
    {
        $response = $this->withHeaders($this->headers())->postJson("/api/v1/driver/trips/{$this->ride->ride_code}/claim-cancellation-fee", [
            'reason' => 'RIDER_NO_SHOW',
            'driver_wait_time_minutes' => 6.5,
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'fee_credited' => 25.00,
            ]);

        $this->ride->refresh();
        $this->assertSame('cancelled', $this->ride->status);
        $this->assertEquals(25.00, $this->ride->cancellation_fee_credited);
    }

    public function test_1_6_polyline_proxy(): void
    {
        $response = $this->withHeaders($this->headers())->getJson('/api/v1/driver/routes/polyline?origin=23.2185,77.4328&destination=23.2325,77.4352');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ])
            ->assertJsonStructure([
                'encoded_polyline',
                'distance_meters',
                'duration_seconds',
                'steps',
            ]);
    }

    // =========================================================================
    // PART C MODULE 2: DRIVER TELEPHONY, MASKED CALLS & QUICK CHAT
    // =========================================================================

    public function test_2_1_call_mask(): void
    {
        $response = $this->withHeaders($this->headers())->postJson("/api/v1/driver/trips/{$this->ride->ride_code}/call-mask", [
            'caller' => 'DRIVER',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'virtual_number_to_dial' => '+911140928100',
            ])
            ->assertJsonStructure(['pin_extension', 'message']);
    }

    public function test_2_2_quick_reply_chat(): void
    {
        $response = $this->withHeaders($this->headers())->postJson("/api/v1/driver/trips/{$this->ride->ride_code}/chat/quick-reply", [
            'quick_message_code' => 'I_HAVE_ARRIVED',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'sent_text' => 'I have arrived at your pickup spot.',
                'delivered_via_fcm' => true,
            ]);
    }

    public function test_2_3_chat_history(): void
    {
        $response = $this->withHeaders($this->headers())->getJson("/api/v1/driver/trips/{$this->ride->ride_code}/chat/history");

        $response->assertStatus(200)
            ->assertJson(['success' => true])
            ->assertJsonStructure([
                'messages' => [
                    '*' => ['sender', 'text', 'sent_epoch'],
                ],
            ]);
    }

    // =========================================================================
    // PART C MODULE 3: DRIVER DUTY PREFERENCES & PAUSE
    // =========================================================================

    public function test_3_1_and_3_2_destination_filter(): void
    {
        // 3.1 Set Go-Home destination filter
        $postRes = $this->withHeaders($this->headers())->postJson('/api/v1/driver/duty/destination-filter', [
            'destination_address' => 'Kolar Road, Bhopal',
            'lat' => 23.1782,
            'lng' => 77.4192,
            'radius_km' => 3.0,
        ]);

        $postRes->assertStatus(200)
            ->assertJson([
                'success' => true,
                'filter_active' => true,
                'destination' => 'Kolar Road, Bhopal',
            ]);

        $this->driver->refresh();
        $this->assertSame('Kolar Road, Bhopal', $this->driver->destination_filter_address);

        // 3.2 Disable destination filter
        $delRes = $this->withHeaders($this->headers())->deleteJson('/api/v1/driver/duty/destination-filter');
        $delRes->assertStatus(200)
            ->assertJson([
                'success' => true,
                'filter_active' => false,
            ]);

        $this->driver->refresh();
        $this->assertNull($this->driver->destination_filter_address);
    }

    public function test_3_3_and_3_4_pause_and_resume_duty(): void
    {
        // 3.3 Pause Duty
        $pauseRes = $this->withHeaders($this->headers())->postJson('/api/v1/driver/duty/pause', [
            'pause_duration_minutes' => 15,
            'reason' => 'FUEL_OR_REST',
        ]);

        $pauseRes->assertStatus(200)
            ->assertJson([
                'success' => true,
                'duty_status' => 'PAUSED',
            ])
            ->assertJsonStructure(['resume_at', 'auto_resume_in_seconds']);

        $this->driver->refresh();
        $this->assertTrue((bool) $this->driver->is_duty_paused);

        // 3.4 Resume Duty
        $resumeRes = $this->withHeaders($this->headers())->postJson('/api/v1/driver/duty/resume');
        $resumeRes->assertStatus(200)
            ->assertJson([
                'success' => true,
                'duty_status' => 'ONLINE',
            ]);

        $this->driver->refresh();
        $this->assertFalse((bool) $this->driver->is_duty_paused);
        $this->assertTrue((bool) $this->driver->is_online);
    }

    // =========================================================================
    // PART C MODULE 4: DRIVER BANKING, PENNY DROP & INSTANT SETTLEMENT
    // =========================================================================

    public function test_4_1_penny_drop_verification(): void
    {
        $response = $this->withHeaders($this->headers())->postJson('/api/v1/driver/wallet/bank-accounts/penny-drop', [
            'account_number' => '100293847561',
            'ifsc_code' => 'SBIN0001234',
            'beneficiary_name' => 'Akash Yadav',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'verified' => true,
                'bank_registered_name' => 'AKASH YADAV',
                'status' => 'active_verified',
            ])
            ->assertJsonStructure(['account_id']);
    }

    public function test_4_2_and_4_3_instant_upi_payout_and_status(): void
    {
        $payoutRes = $this->withHeaders($this->headers())->postJson('/api/v1/driver/wallet/instant-upi-payout', [
            'amount' => 500.00,
            'payout_method' => 'UPI',
            'upi_id' => 'driver@oksbi',
            'account_id' => 'ACC-99214',
        ]);

        $payoutRes->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status' => 'PROCESSING',
                'debited_amount' => 500.00,
                'payout_fee' => 0.00,
            ])
            ->assertJsonStructure(['payout_id', 'utr_number']);

        $payoutId = $payoutRes->json('payout_id');

        $statusRes = $this->withHeaders($this->headers())->getJson("/api/v1/driver/wallet/payout-status/{$payoutId}");
        $statusRes->assertStatus(200)
            ->assertJson([
                'success' => true,
                'payout_id' => $payoutId,
                'status' => 'COMPLETED',
            ])
            ->assertJsonStructure(['utr_reference']);
    }

    public function test_4_4_fare_collection_qr_generation(): void
    {
        $response = $this->withHeaders($this->headers())->postJson("/api/v1/driver/trips/{$this->ride->ride_code}/collect-cash/qr-generate", [
            'amount' => 85.00,
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'amount' => 85.00,
                'status' => 'WAITING_FOR_PAYMENT',
            ])
            ->assertJsonStructure(['upi_intent_url', 'qr_code_base64']);
    }

    // =========================================================================
    // PART C MODULE 5: DRIVER SAFETY, COMPLIANCE & SOS
    // =========================================================================

    public function test_5_1_safety_check(): void
    {
        $response = $this->withHeaders($this->headers())->postJson('/api/v1/driver/duty/safety-check', [
            'helmet_selfie_url' => 'https://etiop-storage.s3.amazonaws.com/selfies/helmet_991.jpg',
            'mask_confirmed' => true,
            'vehicle_sanitized' => true,
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'duty_approved' => true,
            ]);

        $this->driver->refresh();
        $this->assertNotNull($this->driver->pre_duty_safety_approved_at);
    }

    public function test_5_2_and_5_3_trigger_and_cancel_sos(): void
    {
        // 5.2 Trigger SOS
        $triggerRes = $this->withHeaders($this->headers())->postJson('/api/v1/driver/safety/sos-trigger', [
            'latitude' => 23.2201,
            'longitude' => 77.4302,
            'trip_id' => 'ETR-TRIP-8841',
            'reason' => 'COLLISION',
        ]);

        $triggerRes->assertStatus(201)
            ->assertJson([
                'success' => true,
                'status' => 'DISPATCHED',
                'safety_agent_calling' => true,
            ])
            ->assertJsonStructure(['alert_id']);

        $alertId = $triggerRes->json('alert_id');

        // 5.3 Cancel SOS
        $cancelRes = $this->withHeaders($this->headers())->postJson('/api/v1/driver/safety/sos-cancel', [
            'alert_id' => $alertId,
            'resolution_reason' => 'TRIGGERED_BY_MISTAKE',
            'driver_pin' => '1234',
        ]);

        $cancelRes->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status' => 'DISARMED',
            ]);
    }

    public function test_5_4_incident_report(): void
    {
        $response = $this->withHeaders($this->headers())->postJson('/api/v1/driver/safety/incident-report', [
            'trip_id' => 'ETR-TRIP-8841',
            'incident_type' => 'PASSENGER_FARE_EVASION',
            'description' => 'Rider jumped out without paying cash',
            'claimed_unpaid_amount' => 85.00,
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status' => 'UNDER_INVESTIGATION',
            ])
            ->assertJsonStructure(['ticket_id']);
    }

    public function test_parcel_delivery_lifecycle_with_otp_and_pod_upload(): void
    {
        $parcel = \App\Models\Parcel::create([
            'consignment_code' => 'ETP-PAR-9921',
            'user_id' => $this->rider->id,
            'driver_id' => $this->driver->id,
            'sender_name' => 'Rahul Sharma',
            'sender_phone' => '+919876501234',
            'receiver_name' => 'Priya Patel',
            'receiver_phone' => '+919811122233',
            'package_category' => 'doc',
            'pickup_address' => 'Arera Colony, Bhopal',
            'dropoff_address' => 'MP Nagar Zone 1, Bhopal',
            'price_quote' => 120.00,
            'pickup_otp' => '4491',
            'delivery_otp' => '8821',
            'status' => 'order_created',
        ]);

        // 1. Verify Pickup with PATCH and OTP
        $pickupRes = $this->withHeaders($this->headers())->patchJson("/api/v1/driver/parcels/{$parcel->consignment_code}/verify-pickup", [
            'otp' => '4491',
        ]);
        $pickupRes->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Parcel picked up and confirmed into transit.',
            ])
            ->assertJsonPath('data.status', 'in_transit');

        $parcel->refresh();
        $this->assertEquals('in_transit', $parcel->status);

        // 2. Verify Delivery with PATCH and OTP
        $deliveryRes = $this->withHeaders($this->headers())->patchJson("/api/v1/driver/parcels/{$parcel->consignment_code}/verify-delivery", [
            'otp' => '8821',
        ]);
        $deliveryRes->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Parcel delivered successfully to recipient.',
            ])
            ->assertJsonPath('data.status', 'delivered');

        $parcel->refresh();
        $this->assertEquals('delivered', $parcel->status);

        // 3. Upload POD photo
        $podRes = $this->withHeaders($this->headers())->postJson("/api/v1/driver/parcels/{$parcel->consignment_code}/upload-pod", [
            'pod_photo_url' => 'https://cdn.etiop.in/pod/ETP-PAR-9921.jpg',
        ]);
        $podRes->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Proof of delivery photo uploaded successfully.',
            ])
            ->assertJsonPath('data.consignmentId', 'ETP-PAR-9921');

        $parcel->refresh();
        $this->assertNotNull($parcel->pod_slip_url);
    }

    public function test_standard_envelope_on_kyc_duty_wallet_profile(): void
    {
        // KYC Status
        $kycRes = $this->withHeaders($this->headers())->getJson('/api/v1/driver/kyc/status');
        $kycRes->assertStatus(200)
            ->assertJsonStructure(['success', 'message', 'data']);

        // Duty Summary
        $dutySummaryRes = $this->withHeaders($this->headers())->getJson('/api/v1/driver/duty/summary');
        $dutySummaryRes->assertStatus(200)
            ->assertJsonStructure(['success', 'message', 'data']);

        // Duty Telemetry
        $telemetryRes = $this->withHeaders($this->headers())->postJson('/api/v1/driver/duty/telemetry', [
            'latitude' => 23.2332,
            'longitude' => 77.4343,
        ]);
        $telemetryRes->assertStatus(200)
            ->assertJsonStructure(['success', 'message', 'data']);

        // Hotzones
        $hotzonesRes = $this->withHeaders($this->headers())->getJson('/api/v1/driver/hotzones/surge-zones');
        $hotzonesRes->assertStatus(200)
            ->assertJsonStructure(['success', 'message', 'data']);

        // Wallet Balance
        $balanceRes = $this->withHeaders($this->headers())->getJson('/api/v1/driver/wallet/balance');
        $balanceRes->assertStatus(200)
            ->assertJsonStructure(['success', 'message', 'data']);

        // Driver Profile
        $profileRes = $this->withHeaders($this->headers())->getJson('/api/v1/driver/profile');
        $profileRes->assertStatus(200)
            ->assertJsonStructure(['success', 'message', 'data']);

        // Driver Vehicles
        $vehiclesRes = $this->withHeaders($this->headers())->getJson('/api/v1/driver/vehicles');
        $vehiclesRes->assertStatus(200)
            ->assertJsonStructure(['success', 'message', 'data']);
    }
}
