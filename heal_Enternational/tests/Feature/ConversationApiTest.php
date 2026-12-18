<?php

use App\Models\User;
use App\Models\Company;
use App\Models\Project;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\MessageReadReceipt;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

beforeEach(function () {
    if (DB::getDriverName() === 'sqlite') {
        DB::statement('PRAGMA foreign_keys = OFF;');
    }

    $this->user = User::create([
        'name' => 'Alice Client',
        'email' => 'alice@test.com',
        'mobile' => '9876543210',
        'password_hash' => bcrypt('password'),
        'role_id' => 4,
        'is_active' => true,
    ]);

    $this->staff = User::create([
        'name' => 'Bob Staff',
        'email' => 'bob@test.com',
        'mobile' => '9876543211',
        'password_hash' => bcrypt('password'),
        'role_id' => 1, // Super Admin
        'is_active' => true,
    ]);

    $this->company = Company::create([
        'client_user_id' => $this->user->id,
        'name' => 'Acme Corp',
    ]);

    $this->project = Project::create([
        'company_id' => $this->company->id,
        'project_type' => 'EC',
        'project_name' => 'Test Project Alpha',
        'stage' => '1',
    ]);

    $this->conversation = Conversation::resolve($this->project->id);

    $this->message1 = Message::create([
        'conversation_id' => $this->conversation->id,
        'project_id' => $this->project->id,
        'sender_user_id' => $this->staff->id,
        'message_text' => 'Hello Alice, welcome to the project.',
        'message_type' => 'user',
    ]);

    $this->message2 = Message::create([
        'conversation_id' => $this->conversation->id,
        'project_id' => $this->project->id,
        'sender_user_id' => $this->staff->id,
        'message_text' => 'Here is the project update.',
        'message_type' => 'user',
    ]);
});

test('PATCH /api/messages/:messageId/read requires authentication', function () {
    $response = $this->patchJson("/api/messages/{$this->message1->id}/read");
    $response->assertStatus(401);
});

test('PATCH /api/messages/:messageId/read marks message as read for logged in user', function () {
    $response = $this->actingAs($this->user, 'api')
        ->patchJson("/api/messages/{$this->message1->id}/read");

    $response->assertStatus(200)
        ->assertJson([
            'status' => true,
            'message' => 'Message marked as read',
            'data' => [
                'message_id' => $this->message1->id,
                'user_id' => $this->user->id,
                'is_read' => true,
            ],
        ]);

    $this->assertDatabaseHas('message_read_receipts', [
        'message_id' => $this->message1->id,
        'user_id' => $this->user->id,
    ]);
});

test('PATCH /api/conversations/:conversationId/read marks all unread messages as read', function () {
    $response = $this->actingAs($this->user, 'api')
        ->patchJson("/api/conversations/{$this->conversation->id}/read");

    $response->assertStatus(200)
        ->assertJson([
            'status' => true,
            'message' => 'All unread messages marked as read',
            'data' => [
                'conversation_id' => $this->conversation->id,
                'marked_count' => 2,
            ],
        ]);

    $this->assertDatabaseHas('message_read_receipts', [
        'message_id' => $this->message1->id,
        'user_id' => $this->user->id,
    ]);

    $this->assertDatabaseHas('message_read_receipts', [
        'message_id' => $this->message2->id,
        'user_id' => $this->user->id,
    ]);
});

test('GET /api/conversations/:conversationId/messages fetches messages with sent/seen status', function () {
    // Alice reads message1
    MessageReadReceipt::create([
        'message_id' => $this->message1->id,
        'user_id' => $this->user->id,
        'read_at' => now(),
    ]);

    // Bob (the sender) checks messages
    $response = $this->actingAs($this->staff, 'api')
        ->getJson("/api/conversations/{$this->conversation->id}/messages");

    $response->assertStatus(200)
        ->assertJson([
            'status' => true,
            'message' => 'Messages fetched successfully',
            'data' => [
                'conversation' => [
                    'id' => $this->conversation->id,
                    'title' => 'Test Project Alpha',
                ],
                'total' => 2,
            ],
        ]);

    $data = $response->json('data.messages');
    expect($data)->toHaveCount(2);

    // Message 1 was read by Alice -> seen
    expect($data[0]['status'])->toBe('seen');
    expect($data[0]['is_seen'])->toBeTrue();
    expect($data[0]['read_receipts'])->toHaveCount(1);
    expect($data[0]['read_receipts'][0]['user_id'])->toBe($this->user->id);

    // Message 2 has not been read by Alice -> sent
    expect($data[1]['status'])->toBe('sent');
    expect($data[1]['is_seen'])->toBeFalse();
});

test('GET /api/conversations/:conversationId/read-receipts gets who has seen messages and when', function () {
    MessageReadReceipt::create([
        'message_id' => $this->message1->id,
        'user_id' => $this->user->id,
        'read_at' => now(),
    ]);

    $response = $this->actingAs($this->staff, 'api')
        ->getJson("/api/conversations/{$this->conversation->id}/read-receipts");

    $response->assertStatus(200)
        ->assertJson([
            'status' => true,
            'message' => 'Read receipts fetched successfully',
            'data' => [
                'conversation_id' => $this->conversation->id,
                'total_messages' => 2,
            ],
        ]);

    $participants = $response->json('data.participants_summary');
    expect($participants)->not->toBeEmpty();

    $receipts = $response->json('data.message_receipts');
    expect($receipts)->toHaveCount(2);
});

test('Endpoints resolve seamlessly when conversationId is passed as Project ID', function () {
    $response = $this->actingAs($this->user, 'api')
        ->getJson("/api/conversations/{$this->project->id}/messages");

    $response->assertStatus(200)
        ->assertJson([
            'status' => true,
            'data' => [
                'conversation' => [
                    'id' => $this->conversation->id,
                    'project_id' => $this->project->id,
                ]
            ]
        ]);
});

test('v1 prefix alias endpoints work identically', function () {
    $response = $this->actingAs($this->user, 'api')
        ->patchJson("/api/v1/messages/{$this->message1->id}/read");

    $response->assertStatus(200)
        ->assertJson(['status' => true]);

    $response2 = $this->actingAs($this->user, 'api')
        ->getJson("/api/v1/conversations/{$this->conversation->id}/messages");

    $response2->assertStatus(200)
        ->assertJson(['status' => true]);
});

test('Unauthorized user is forbidden from accessing conversation', function () {
    $otherUser = User::create([
        'name' => 'Eve Intruder',
        'email' => 'eve@test.com',
        'mobile' => '9876543299',
        'password_hash' => bcrypt('password'),
        'role_id' => 4, // Client
        'is_active' => true,
    ]);

    $response = $this->actingAs($otherUser, 'api')
        ->getJson("/api/conversations/{$this->conversation->id}/messages");

    $response->assertStatus(403)
        ->assertJson([
            'status' => false,
            'message' => 'Unauthorized to access this conversation'
        ]);
});
