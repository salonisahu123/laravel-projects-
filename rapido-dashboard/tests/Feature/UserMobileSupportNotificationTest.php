<?php

namespace Tests\Feature;

use App\Models\AppNotification;
use App\Models\Driver;
use App\Models\SupportFaq;
use App\Models\User;
use App\Models\UserNotification;
use App\Models\UserSupportTicket;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserMobileSupportNotificationTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected string $userToken;

    protected function setUp(): void
    {
        parent::setUp();

        auth()->shouldUse('user-api');
        auth('user-api')->forgetUser();
        auth('driver-api')->forgetUser();

        $this->user = User::create([
            'name' => 'Meera Joshi',
            'email' => 'meera.joshi@example.com',
            'phone' => '+91 98260 98765',
            'city' => 'Bhopal',
            'wallet_balance' => 350.00,
            'role' => 'user',
            'status' => 'active',
            'password' => Hash::make('password123'),
        ]);

        $this->userToken = $this->user->createUserToken();

        auth('user-api')->forgetUser();
        auth('driver-api')->forgetUser();
    }

    public function test_unauthenticated_requests_are_blocked_on_module_9(): void
    {
        $endpoints = [
            ['method' => 'get', 'url' => '/api/v1/notifications/unread-count'],
            ['method' => 'patch', 'url' => '/api/v1/notifications/read-all'],
            ['method' => 'get', 'url' => '/api/v1/notifications'],
            ['method' => 'patch', 'url' => '/api/v1/notifications/notif_01/read'],
            ['method' => 'delete', 'url' => '/api/v1/notifications/notif_01'],
            ['method' => 'delete', 'url' => '/api/v1/notifications'],
            ['method' => 'get', 'url' => '/api/v1/support/faqs'],
            ['method' => 'post', 'url' => '/api/v1/support/tickets'],
            ['method' => 'post', 'url' => '/api/v1/support/upload-evidence'],
        ];

        foreach ($endpoints as $ep) {
            $response = match ($ep['method']) {
                'get' => $this->getJson($ep['url']),
                'patch' => $this->patchJson($ep['url']),
                'post' => $this->postJson($ep['url']),
                'delete' => $this->deleteJson($ep['url']),
            };

            $response->assertStatus(401);
        }
    }

    public function test_driver_token_cannot_access_module_9_endpoints(): void
    {
        $driver = Driver::create([
            'name' => 'Ravi Shakya',
            'phone' => '+919826445566',
            'email' => 'ravi.shakya@etiop.in',
            'city' => 'Bhopal',
            'vehicle_type' => 'Auto',
            'vehicle_number' => 'MP 04 RA 2026',
            'vehicle_model' => 'Bajaj Compact',
            'license_number' => 'DL-2026-RA',
            'verification_status' => 'verified',
            'status' => 'active',
            'is_online' => true,
        ]);

        $driverToken = auth('driver-api')->login($driver);
        auth('driver-api')->forgetUser();
        auth('user-api')->forgetUser();

        $response = $this->withHeader('Authorization', "Bearer {$driverToken}")
            ->getJson('/api/v1/notifications');

        $response->assertStatus(401);

        auth()->shouldUse('user-api');
        auth('driver-api')->forgetUser();
        auth('user-api')->forgetUser();
    }

    public function test_api_51_get_notifications_returns_list_with_expected_structure(): void
    {
        $notif = UserNotification::create([
            'notif_code' => 'notif_01',
            'user_id' => $this->user->id,
            'title' => 'Flat 30% OFF on Cabs',
            'body' => 'Use code ETIOPRIDE to save ₹30 on airport rides.',
            'type' => 'PROMO',
            'is_read' => false,
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->getJson('/api/v1/notifications');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('statusCode', 200)
            ->assertJsonStructure([
                'success',
                'statusCode',
                'data' => [
                    '*' => [
                        'id',
                        'title',
                        'body',
                        'isRead',
                        'type',
                    ],
                ],
                'metadata' => [
                    'serverEpochMs',
                ],
            ]);

        $this->assertEquals('notif_01', $response->json('data.0.id'));
        $this->assertEquals('Flat 30% OFF on Cabs', $response->json('data.0.title'));
        $this->assertFalse($response->json('data.0.isRead'));
    }

    public function test_api_unread_count_badge_returns_accurate_count(): void
    {
        UserNotification::create([
            'notif_code' => 'notif_01',
            'user_id' => $this->user->id,
            'title' => 'Offer 1',
            'body' => 'Discount 10%',
            'type' => 'PROMO',
            'is_read' => false,
        ]);

        UserNotification::create([
            'notif_code' => 'notif_02',
            'user_id' => $this->user->id,
            'title' => 'Offer 2',
            'body' => 'Discount 20%',
            'type' => 'PROMO',
            'is_read' => true,
        ]);

        UserNotification::create([
            'notif_code' => 'notif_03',
            'user_id' => $this->user->id,
            'title' => 'Offer 3',
            'body' => 'Discount 30%',
            'type' => 'PROMO',
            'is_read' => false,
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->getJson('/api/v1/notifications/unread-count');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('statusCode', 200)
            ->assertJsonPath('data.unreadCount', 2);
    }

    public function test_api_52_mark_notification_as_read_updates_status(): void
    {
        $notif = UserNotification::create([
            'notif_code' => 'notif_99',
            'user_id' => $this->user->id,
            'title' => 'Trip Completed',
            'body' => 'Your ride RD-8812 was completed successfully.',
            'type' => 'ORDER',
            'is_read' => false,
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->patchJson("/api/v1/notifications/{$notif->notif_code}/read");

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('statusCode', 200)
            ->assertJsonPath('message', 'Notification marked as read');

        $this->assertDatabaseHas('user_notifications', [
            'id' => $notif->id,
            'is_read' => true,
        ]);
    }

    public function test_api_52_mark_unknown_notification_returns_404(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->patchJson('/api/v1/notifications/non_existent_id/read');

        $response->assertStatus(404)
            ->assertJsonPath('success', false)
            ->assertJsonPath('statusCode', 404)
            ->assertJsonPath('error', 'NOTIFICATION_NOT_FOUND');
    }

    public function test_api_mark_all_notifications_as_read(): void
    {
        $notif1 = UserNotification::create([
            'notif_code' => 'notif_101',
            'user_id' => $this->user->id,
            'title' => 'Trip Offer',
            'body' => 'Get 50% discount on next ride.',
            'type' => 'PROMO',
            'is_read' => false,
        ]);

        $notif2 = UserNotification::create([
            'notif_code' => 'notif_102',
            'user_id' => $this->user->id,
            'title' => 'Security Update',
            'body' => 'Your password was updated.',
            'type' => 'SECURITY',
            'is_read' => false,
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->patchJson('/api/v1/notifications/read-all');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('statusCode', 200)
            ->assertJsonPath('message', 'All notifications marked as read');

        $this->assertDatabaseHas('user_notifications', [
            'id' => $notif1->id,
            'is_read' => true,
        ]);

        $this->assertDatabaseHas('user_notifications', [
            'id' => $notif2->id,
            'is_read' => true,
        ]);
    }

    public function test_api_delete_single_notification_success(): void
    {
        $notif = UserNotification::create([
            'notif_code' => 'notif_201',
            'user_id' => $this->user->id,
            'title' => 'Swipe to Delete Item',
            'body' => 'Testing swipe dismissal.',
            'type' => 'INFO',
            'is_read' => false,
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->deleteJson("/api/v1/notifications/{$notif->notif_code}");

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('statusCode', 200)
            ->assertJsonPath('message', 'Notification deleted successfully');

        $this->assertDatabaseMissing('user_notifications', [
            'id' => $notif->id,
        ]);
    }

    public function test_api_delete_unknown_notification_returns_404(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->deleteJson('/api/v1/notifications/notif_missing_999');

        $response->assertStatus(404)
            ->assertJsonPath('success', false)
            ->assertJsonPath('statusCode', 404)
            ->assertJsonPath('error', 'NOTIFICATION_NOT_FOUND');
    }

    public function test_api_clear_all_notifications_success(): void
    {
        UserNotification::create([
            'notif_code' => 'notif_clr_1',
            'user_id' => $this->user->id,
            'title' => 'Promo 1',
            'body' => 'Notice body 1',
            'type' => 'PROMO',
            'is_read' => true,
        ]);

        UserNotification::create([
            'notif_code' => 'notif_clr_2',
            'user_id' => $this->user->id,
            'title' => 'Promo 2',
            'body' => 'Notice body 2',
            'type' => 'PROMO',
            'is_read' => false,
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->deleteJson('/api/v1/notifications');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('statusCode', 200)
            ->assertJsonPath('message', 'All notifications cleared');

        $this->assertEquals(0, UserNotification::where('user_id', $this->user->id)->count());
    }

    public function test_api_53_get_support_faqs_returns_categorized_faqs(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->getJson('/api/v1/support/faqs');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('statusCode', 200)
            ->assertJsonStructure([
                'success',
                'statusCode',
                'data' => [
                    '*' => [
                        'question',
                        'answer',
                    ],
                ],
                'metadata' => [
                    'serverEpochMs',
                ],
            ]);

        $this->assertNotEmpty($response->json('data'));
        $firstFaq = $response->json('data.0');
        $this->assertArrayHasKey('question', $firstFaq);
        $this->assertArrayHasKey('answer', $firstFaq);
    }

    public function test_api_54_create_support_ticket_success(): void
    {
        $payload = [
            'orderId' => 'ETP-9842',
            'category' => 'Delayed Delivery',
            'description' => 'Courier arrived 20 minutes late.',
        ];

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson('/api/v1/support/tickets', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('statusCode', 201)
            ->assertJsonPath('data.status', 'Open')
            ->assertJsonPath('data.message', 'Ticket created. An agent will respond shortly.');

        $ticketId = $response->json('data.ticketId');
        $this->assertNotNull($ticketId);
        $this->assertStringStartsWith('TCK-', $ticketId);

        $this->assertDatabaseHas('user_support_tickets', [
            'ticket_code' => $ticketId,
            'user_id' => $this->user->id,
            'order_id' => 'ETP-9842',
            'category' => 'Delayed Delivery',
            'status' => 'Open',
        ]);

        $this->assertDatabaseHas('app_notifications', [
            'type' => 'support',
            'title' => "NEW SUPPORT TICKET: {$ticketId}",
        ]);
    }

    public function test_api_54_create_support_ticket_validation_error(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson('/api/v1/support/tickets', []);

        $response->assertStatus(400)
            ->assertJsonPath('success', false)
            ->assertJsonPath('statusCode', 400)
            ->assertJsonPath('error', 'VALIDATION_FAILED');
    }

    public function test_api_55_upload_evidence_photo_success(): void
    {
        $file = UploadedFile::fake()->image('damage_proof.jpg', 600, 600);

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->post('/api/v1/support/upload-evidence', [
                'file' => $file,
            ], [
                'Accept' => 'application/json',
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('statusCode', 200)
            ->assertJsonPath('message', 'Support evidence uploaded successfully');

        $fileUrl = $response->json('data.fileUrl');
        $this->assertNotNull($fileUrl);
        $this->assertStringContainsString('evid_', $fileUrl);
    }

    public function test_api_55_upload_evidence_fails_on_missing_file(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson('/api/v1/support/upload-evidence', []);

        $response->assertStatus(400)
            ->assertJsonPath('success', false)
            ->assertJsonPath('statusCode', 400)
            ->assertJsonPath('error', 'VALIDATION_FAILED');
    }
}
