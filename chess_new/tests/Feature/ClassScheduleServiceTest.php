<?php

namespace Tests\Feature;

use App\Http\Controllers\ClassController;
use App\Models\User;
use App\Services\ClassScheduleService;
use App\Services\ZoomService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Mockery;
use Tests\TestCase;

class ClassScheduleServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2026-12-07 10:00:00');

        Schema::create('batches', function (Blueprint $table) {
            $table->id();
            $table->string('batch_name');
            $table->timestamps();
        });

        Schema::create('batch_schedules', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('batch_id');
            $table->string('day');
            $table->time('start_time');
            $table->time('end_time');
            $table->timestamps();
        });

        Schema::create('coach_batches', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('coach_id');
            $table->unsignedBigInteger('batch_id');
        });

        Schema::create('coaches', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('full_name')->nullable();
            $table->boolean('is_active')->default(true);
            $table->string('status');
        });

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('user_type')->nullable();
            $table->string('email')->nullable();
            $table->string('status')->nullable();
        });

        Schema::create('coach_availabilities', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('coach_id');
            $table->date('date');
            $table->time('start_time');
            $table->time('end_time');
            $table->unsignedBigInteger('assigned_to_coach_id')->nullable();
        });

        Schema::create('coach_classes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('batch_id');
            $table->string('class_name');
            $table->date('class_date');
            $table->time('class_time');
            $table->timestamps();
        });

        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('class_id')->nullable();
            $table->unsignedBigInteger('batch_id');
            $table->string('batch_name');
            $table->string('class_name');
            $table->date('schedule_date');
            $table->time('schedule_time');
            $table->date('manual_rescheduled_from')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('standby_coach_id')->nullable();
            $table->string('status')->default('pending');
            $table->boolean('is_started')->default(false);
            $table->string('zoom_meeting_id')->nullable();
            $table->string('zoom_join_url')->nullable();
            $table->string('zoom_start_url')->nullable();
            $table->timestamps();
        });
    }

    protected function tearDown(): void
    {
        Auth::logout();
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_sync_preserves_manually_rescheduled_occurrences_and_does_not_recreate_the_original_slot(): void
    {
        DB::table('batches')->insert([
            'id' => 1,
            'batch_name' => 'Batch A',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('batch_schedules')->insert([
            'batch_id' => 1,
            'day' => 'Sun',
            'start_time' => '20:00:00',
            'end_time' => '21:00:00',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('users')->insert([
            ['id' => 1, 'email' => 'coach@example.com', 'status' => 'active'],
            ['id' => 2, 'email' => 'substitute@example.com', 'status' => 'active'],
        ]);
        DB::table('coaches')->insert([
            'id' => 1,
            'user_id' => 1,
            'status' => 'Approved',
        ]);
        DB::table('coach_batches')->insert([
            'coach_id' => 1,
            'batch_id' => 1,
        ]);
        DB::table('schedules')->insert([
            'id' => 1,
            'batch_id' => 1,
            'batch_name' => 'Batch A',
            'class_name' => 'Batch A - Class 6',
            'schedule_date' => '2026-12-07',
            'schedule_time' => '20:00:00',
            'manual_rescheduled_from' => '2026-12-13',
            'user_id' => 2,
            'status' => 'pending',
            'is_started' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $zoom = Mockery::mock(ZoomService::class);
        $zoom->shouldReceive('createMeeting')->times(3)->andReturn([
            'id' => 'generated-meeting',
            'join_url' => 'https://example.test/join',
            'start_url' => 'https://example.test/start',
        ]);

        $result = (new ClassScheduleService($zoom))->syncBatch(1);

        $this->assertSame(3, $result['generated']);
        $this->assertDatabaseHas('schedules', [
            'id' => 1,
            'schedule_date' => '2026-12-07',
            'user_id' => 2,
            'manual_rescheduled_from' => '2026-12-13',
        ]);
        $this->assertDatabaseMissing('schedules', [
            'batch_id' => 1,
            'schedule_date' => '2026-12-13',
        ]);
    }

    public function test_coach_schedule_list_excludes_other_coaches_classes_from_the_same_batch(): void
    {
        DB::table('batches')->insert([
            'id' => 1,
            'batch_name' => 'Batch A',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('users')->insert([
            ['id' => 2, 'name' => 'Aditya', 'user_type' => 'coach'],
            ['id' => 3, 'name' => 'Prakash', 'user_type' => 'coach'],
        ]);
        DB::table('coaches')->insert([
            'id' => 1,
            'user_id' => 2,
            'full_name' => 'Aditya',
            'status' => 'Approved',
        ]);
        DB::table('coach_batches')->insert([
            'coach_id' => 1,
            'batch_id' => 1,
        ]);
        DB::table('schedules')->insert([
            [
                'id' => 1,
                'batch_id' => 1,
                'batch_name' => 'Batch A',
                'class_name' => 'Assigned to Prakash',
                'schedule_date' => '2026-12-13',
                'schedule_time' => '20:00:00',
                'user_id' => 3,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'batch_id' => 1,
                'batch_name' => 'Batch A',
                'class_name' => 'Assigned to Aditya',
                'schedule_date' => '2026-12-14',
                'schedule_time' => '20:00:00',
                'user_id' => 2,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        Auth::login(User::findOrFail(2));

        $view = app(ClassController::class)->indexScheduleClass(
            Request::create('/schedule-class?timeframe=lineup', 'GET', ['timeframe' => 'lineup'])
        );
        $visibleScheduleIds = $view->getData()['schedules']
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->sort()
            ->values()
            ->all();

        $this->assertSame([2], $visibleScheduleIds);
    }
}