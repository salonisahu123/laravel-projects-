<?php

namespace Tests\Feature;

use App\Http\Controllers\StudentController;
use App\Http\Controllers\ZoomWebhookController;
use App\Models\Attendance;
use App\Models\Schedule;
use App\Models\Student;
use App\Models\User;
use App\Services\ZoomAttendanceMatcher;
use App\Services\ZoomService;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Mockery;
use Tests\TestCase;

class StudentJoinClassAttendanceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2026-12-12 16:35:00');

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('user_type')->nullable();
            $table->string('status')->nullable();
            $table->timestamps();
        });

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

        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('student_id')->nullable();
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone_no')->nullable();
            $table->unsignedBigInteger('batch_id')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('class_id')->nullable();
            $table->unsignedBigInteger('batch_id');
            $table->string('batch_name')->nullable();
            $table->string('class_name')->nullable();
            $table->date('schedule_date');
            $table->time('schedule_time');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('status')->default('pending');
            $table->boolean('is_started')->default(false);
            $table->timestamp('started_at')->nullable();
            $table->string('zoom_meeting_id')->nullable();
            $table->text('zoom_join_url')->nullable();
            $table->timestamps();
        });

        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('schedule_id');
            $table->unsignedBigInteger('student_id');
            $table->boolean('is_present')->default(false);
            $table->unsignedInteger('duration_seconds')->default(0);
            $table->unsignedInteger('duration_minutes')->default(0);
            $table->decimal('attendance_percentage', 5, 2)->default(0);
            $table->string('matched_by', 50)->nullable();
            $table->timestamp('join_time')->nullable();
            $table->timestamp('leave_time')->nullable();
            $table->timestamps();
        });

        Schema::create('attendance_alerts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('batch_id')->nullable();
            $table->integer('absent_count')->default(0);
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });
    }

    public function test_student_join_button_appends_unique_code_uname_and_marks_attendance(): void
    {
        $user = User::create([
            'name' => 'AKD',
            'email' => 'akd@example.com',
            'user_type' => 'student',
        ]);

        $batchId = DB::table('batches')->insertGetId([
            'batch_name' => 'Batch Y',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $student = Student::create([
            'user_id' => $user->id,
            'student_id' => 'VCA0001',
            'name' => 'AKD',
            'email' => 'akd@example.com',
            'batch_id' => $batchId,
            'status' => 'active',
        ]);

        DB::table('attendance_alerts')->insert([
            'student_id' => $student->id,
            'batch_id' => $batchId,
            'absent_count' => 2,
            'is_read' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $schedule = Schedule::create([
            'batch_id' => $batchId,
            'batch_name' => 'Batch Y',
            'class_name' => 'Batch Y - Class 5',
            'schedule_date' => '2026-12-12',
            'schedule_time' => '16:30:00',
            'status' => 'pending',
            'is_started' => true,
            'zoom_meeting_id' => '88877766655',
            'zoom_join_url' => 'https://us05web.zoom.us/j/88877766655?pwd=secret123',
        ]);

        Auth::login($user);

        $controller = new StudentController();

        $statusResponse = $controller->scheduleStatus($schedule->id)->getData(true);
        $this->assertSame(route('student.schedule.join', $schedule->id), $statusResponse['join_url']);

        $response = $this->get(route('student.schedule.join', $schedule->id));
        $response->assertRedirect(
            'https://us05web.zoom.us/j/88877766655?pwd=secret123&uname=VCA0001%20-%20AKD'
        );

        $attendance = Attendance::where('schedule_id', $schedule->id)
            ->where('student_id', $student->id)
            ->first();

        $this->assertNotNull($attendance);
        $this->assertTrue($attendance->is_present);
        $this->assertSame('portal_join', $attendance->matched_by);
        $this->assertNotNull($attendance->join_time);

        $alertRead = DB::table('attendance_alerts')
            ->where('student_id', $student->id)
            ->value('is_read');
        $this->assertSame(1, (int) $alertRead);
    }

    public function test_zoom_webhook_preserves_portal_join_attendance_when_student_uses_different_zoom_account(): void
    {
        $user1 = User::create(['name' => 'AKD', 'email' => 'akd@example.com', 'user_type' => 'student']);
        $user2 = User::create(['name' => 'Ayansh', 'email' => 'ayansh@example.com', 'user_type' => 'student']);

        $batchId = DB::table('batches')->insertGetId([
            'batch_name' => 'Batch Y',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $akd = Student::create([
            'user_id' => $user1->id,
            'student_id' => 'VCA0001',
            'name' => 'AKD',
            'email' => 'akd@example.com',
            'batch_id' => $batchId,
            'status' => 'active',
        ]);

        $ayansh = Student::create([
            'user_id' => $user2->id,
            'student_id' => 'VCA0002',
            'name' => 'Ayansh',
            'email' => 'ayansh@example.com',
            'batch_id' => $batchId,
            'status' => 'active',
        ]);

        $schedule = Schedule::create([
            'batch_id' => $batchId,
            'batch_name' => 'Batch Y',
            'class_name' => 'Batch Y - Class 6',
            'schedule_date' => '2026-12-12',
            'schedule_time' => '16:00:00',
            'status' => 'pending',
            'is_started' => true,
            'zoom_meeting_id' => '99988877766',
            'zoom_join_url' => 'https://us05web.zoom.us/j/99988877766?pwd=xyz',
        ]);

        // AKD joins via portal button, then enters Zoom with an unrelated Google/Zoom profile
        Auth::login($user1);
        $this->get(route('student.schedule.join', $schedule->id))->assertRedirect();

        $zoomMock = Mockery::mock(ZoomService::class);
        $zoomMock->shouldReceive('getMeetingParticipants')
            ->once()
            ->with('99988877766')
            ->andReturn([
                'participants' => [
                    [
                        'name' => 'Parent Google Account',
                        'user_email' => 'unrelated.parent@gmail.com',
                        'duration' => 3000,
                        'join_time' => '2026-12-12T10:30:00Z',
                        'leave_time' => '2026-12-12T11:20:00Z',
                    ],
                ],
            ]);

        $webhookController = new ZoomWebhookController();
        $webhookRequest = Request::create('/zoom/webhook', 'POST', [
            'event' => 'meeting.ended',
            'payload' => [
                'object' => [
                    'id' => '99988877766',
                ],
            ],
        ]);

        $webhookController->handle($webhookRequest, $zoomMock, new ZoomAttendanceMatcher());

        $akdAttendance = Attendance::where('schedule_id', $schedule->id)
            ->where('student_id', $akd->id)
            ->first();
        $ayanshAttendance = Attendance::where('schedule_id', $schedule->id)
            ->where('student_id', $ayansh->id)
            ->first();

        $this->assertTrue($akdAttendance->is_present);
        $this->assertSame('portal_join', $akdAttendance->matched_by);
        $this->assertFalse($ayanshAttendance->is_present);
    }

    public function test_student_cannot_join_class_before_it_starts(): void
    {
        $user = User::create([
            'name' => 'AKD',
            'email' => 'akd2@example.com',
            'user_type' => 'student',
        ]);

        $batchId = DB::table('batches')->insertGetId([
            'batch_name' => 'Batch Y',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $student = Student::create([
            'user_id' => $user->id,
            'student_id' => 'VCA0003',
            'name' => 'AKD',
            'batch_id' => $batchId,
            'status' => 'active',
        ]);

        $schedule = Schedule::create([
            'batch_id' => $batchId,
            'batch_name' => 'Batch Y',
            'class_name' => 'Future Class',
            'schedule_date' => '2026-12-12',
            'schedule_time' => '18:00:00',
            'status' => 'pending',
            'is_started' => false,
            'zoom_join_url' => 'https://us05web.zoom.us/j/11122233344',
        ]);

        Auth::login($user);

        $this->get(route('student.schedule.join', $schedule->id))
            ->assertRedirect(route('student.scheduleClass'));

        $this->assertDatabaseMissing('attendances', [
            'schedule_id' => $schedule->id,
            'student_id' => $student->id,
        ]);
    }
}
