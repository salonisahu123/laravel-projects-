<?php

namespace Tests\Feature;

use App\Http\Controllers\ClassController;
use App\Http\Controllers\RecordingPlaybackController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ZoomWebhookController;
use App\Models\Schedule;
use App\Models\User;
use App\Services\ZoomAttendanceMatcher;
use App\Services\ZoomService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Mockery;
use Tests\TestCase;

class RecordingPasscodeVisibilityTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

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

        Schema::create('coach_classes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('batch_id')->nullable();
            $table->string('class_name');
            $table->date('class_date')->nullable();
            $table->time('class_time')->nullable();
            $table->timestamps();
        });

        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('batch_id')->nullable();
            $table->string('status')->default('active');
            $table->date('date_of_joining')->nullable();
            $table->boolean('allow_past_recordings')->default(false);
            $table->text('allowed_recording_ids')->nullable();
            $table->timestamps();
        });

        Schema::create('student_batch_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('batch_id');
            $table->timestamp('assigned_at')->nullable();
            $table->timestamp('removed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('student_status_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->string('old_status')->nullable();
            $table->string('current_status')->nullable();
            $table->timestamps();
        });

        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('class_id')->nullable();
            $table->unsignedBigInteger('batch_id')->nullable();
            $table->string('batch_name')->nullable();
            $table->string('class_name')->nullable();
            $table->date('schedule_date');
            $table->time('schedule_time');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('standby_coach_id')->nullable();
            $table->string('status')->default('pending');
            $table->boolean('is_started')->default(false);
            $table->string('zoom_meeting_id')->nullable();
            $table->string('zoom_join_url')->nullable();
            $table->text('zoom_start_url')->nullable();
            $table->text('zoom_recording_url')->nullable();
            $table->string('zoom_recording_password')->nullable();
            $table->boolean('is_manual_recording_password')->default(false);
            $table->timestamp('zoom_recording_uploaded_at')->nullable();
            $table->timestamps();
        });
    }

    public function test_admin_uploaded_passcode_is_marked_manual_and_auto_generated_is_not(): void
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'user_type' => 'admin',
        ]);

        $batchId = DB::table('batches')->insertGetId([
            'batch_name' => 'Batch Y',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $manualSchedule = Schedule::create([
            'batch_id' => $batchId,
            'batch_name' => 'Batch Y',
            'class_name' => 'Class Manual',
            'schedule_date' => '2026-12-10',
            'schedule_time' => '15:00:00',
            'status' => 'completed',
        ]);

        $autoSchedule = Schedule::create([
            'batch_id' => $batchId,
            'batch_name' => 'Batch Y',
            'class_name' => 'Class Auto',
            'schedule_date' => '2026-12-11',
            'schedule_time' => '15:00:00',
            'status' => 'pending',
            'zoom_meeting_id' => '98765432100',
        ]);

        Auth::login($admin);

        // 1. Admin manually uploads recording URL + passcode
        $controller = app(ClassController::class);
        $request = Request::create('/admin/schedule/' . $manualSchedule->id . '/upload-recording', 'POST', [
            'zoom_recording_url' => 'https://us05web.zoom.us/rec/share/manual-link',
            'zoom_recording_password' => 'AdminPass@123',
        ]);
        $controller->uploadRecording($request, $manualSchedule->id);

        $manualSchedule->refresh();
        $this->assertSame('AdminPass@123', $manualSchedule->zoom_recording_password);
        $this->assertTrue($manualSchedule->is_manual_recording_password);

        // 2. Zoom webhook saves auto-generated passcode
        $zoomService = Mockery::mock(ZoomService::class);
        $zoomService->shouldReceive('downloadRecordingFile')->andReturn(false);

        $matcher = Mockery::mock(ZoomAttendanceMatcher::class);

        $webhookController = new ZoomWebhookController();
        $webhookRequest = Request::create('/zoom/webhook', 'POST', [
            'event' => 'recording.completed',
            'payload' => [
                'object' => [
                    'id' => '98765432100',
                    'topic' => 'Class Auto',
                    'share_url' => 'https://us05web.zoom.us/rec/share/auto-link',
                    'recording_play_passcode' => 'DNUBH_R6GSYXRZFW6AAAIAAAANE1QSC-AUTO',
                    'recording_files' => [],
                ],
            ],
        ]);
        $webhookController->handle($webhookRequest, $zoomService, $matcher);

        $autoSchedule->refresh();
        $this->assertSame('DNUBH_R6GSYXRZFW6AAAIAAAANE1QSC-AUTO', $autoSchedule->zoom_recording_password);
        $this->assertFalse($autoSchedule->is_manual_recording_password);

        // 3. Re-saving uploadRecording without modifying the auto-generated passcode keeps it non-manual
        $reuploadRequest = Request::create('/admin/schedule/' . $autoSchedule->id . '/upload-recording', 'POST', [
            'zoom_recording_url' => 'https://us05web.zoom.us/rec/share/updated-url',
            'zoom_recording_password' => 'DNUBH_R6GSYXRZFW6AAAIAAAANE1QSC-AUTO',
        ]);
        $controller->uploadRecording($reuploadRequest, $autoSchedule->id);

        $autoSchedule->refresh();
        $this->assertFalse($autoSchedule->is_manual_recording_password);
    }

    public function test_admin_complete_schedule_class_distinguishes_zoom_api_passcode_from_manual_passcode(): void
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin2@example.com',
            'user_type' => 'admin',
        ]);

        $batchId = DB::table('batches')->insertGetId([
            'batch_name' => 'Batch Z',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $apiSchedule = Schedule::create([
            'batch_id' => $batchId,
            'batch_name' => 'Batch Z',
            'class_name' => 'Class Zoom API',
            'schedule_date' => '2026-12-12',
            'schedule_time' => '16:00:00',
            'status' => 'pending',
            'zoom_meeting_id' => '12345678901',
        ]);

        $manualUrlSchedule = Schedule::create([
            'batch_id' => $batchId,
            'batch_name' => 'Batch Z',
            'class_name' => 'Class Manual Complete',
            'schedule_date' => '2026-12-12',
            'schedule_time' => '17:00:00',
            'status' => 'pending',
        ]);

        $zoomMock = Mockery::mock(ZoomService::class);
        $zoomMock->shouldReceive('getMeetingRecordings')
            ->once()
            ->with('12345678901')
            ->andReturn([
                'share_url' => 'https://us05web.zoom.us/rec/share/api-rec',
                'password' => 'ZoomApiAutoPass99',
                'recording_files' => [],
            ]);
        $this->instance(ZoomService::class, $zoomMock);

        Auth::login($admin);
        $controller = app(ClassController::class);

        $apiReq = Request::create('/admin/schedule/' . $apiSchedule->id . '/complete', 'POST', [
            'recording_url' => '12345678901',
        ]);
        $controller->adminCompleteScheduleClass($apiReq, $apiSchedule->id);

        $apiSchedule->refresh();
        $this->assertSame('ZoomApiAutoPass99', $apiSchedule->zoom_recording_password);
        $this->assertFalse($apiSchedule->is_manual_recording_password);

        $manualReq = Request::create('/admin/schedule/' . $manualUrlSchedule->id . '/complete', 'POST', [
            'recording_url' => 'https://us05web.zoom.us/rec/share/manual-rec',
            'recording_password' => 'ManualPass456',
        ]);
        $controller->adminCompleteScheduleClass($manualReq, $manualUrlSchedule->id);

        $manualUrlSchedule->refresh();
        $this->assertSame('ManualPass456', $manualUrlSchedule->zoom_recording_password);
        $this->assertTrue($manualUrlSchedule->is_manual_recording_password);
    }

    public function test_student_views_show_only_manual_passcodes_and_hide_auto_generated_passcodes(): void
    {
        $studentUser = User::create([
            'name' => 'AKD',
            'email' => 'akd@example.com',
            'user_type' => 'student',
        ]);

        $adminUser = User::create([
            'name' => 'Admin',
            'email' => 'admin3@example.com',
            'user_type' => 'admin',
        ]);

        $batchId = DB::table('batches')->insertGetId([
            'batch_name' => 'batch y',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $studentId = DB::table('students')->insertGetId([
            'user_id' => $studentUser->id,
            'batch_id' => $batchId,
            'status' => 'active',
            'date_of_joining' => '2026-12-01',
            'allow_past_recordings' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('student_batch_histories')->insert([
            'student_id' => $studentId,
            'batch_id' => $batchId,
            'assigned_at' => '2026-12-01 00:00:00',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $manualSchedule = Schedule::create([
            'batch_id' => $batchId,
            'batch_name' => 'batch y',
            'class_name' => 'batch y - Class Manual',
            'schedule_date' => '2026-12-12',
            'schedule_time' => '15:12:00',
            'status' => 'completed',
            'zoom_recording_url' => 'https://us05web.zoom.us/rec/share/manual',
            'zoom_recording_password' => 'ADMIN_PASS_777',
            'is_manual_recording_password' => true,
        ]);

        $autoSchedule = Schedule::create([
            'batch_id' => $batchId,
            'batch_name' => 'batch y',
            'class_name' => 'batch y - Class Auto',
            'schedule_date' => '2026-12-12',
            'schedule_time' => '14:30:00',
            'status' => 'completed',
            'zoom_recording_url' => 'https://us05web.zoom.us/rec/share/auto',
            'zoom_recording_password' => 'DNUBH_R6GSYXRZFW6AAAIAAAANE1QSC-NOSBPONV2',
            'is_manual_recording_password' => false,
        ]);

        $this->assertTrue($manualSchedule->shouldShowRecordingPasscodeTo('student'));
        $this->assertFalse($autoSchedule->shouldShowRecordingPasscodeTo('student'));
        $this->assertTrue($autoSchedule->shouldShowRecordingPasscodeTo('admin'));
        $this->assertTrue($autoSchedule->shouldShowRecordingPasscodeTo('coach'));

        Auth::login($studentUser);

        $studentController = new StudentController();
        $view = $studentController->completeScheduleClass();
        $viewData = $view->getData();

        // Render the table body logic of completed-class.blade.php directly without layout components
        $renderedTable = $this->blade(
            '@foreach($schedules as $schedule)
                <div class="row-item">
                    <span>{{ $schedule->class_name }}</span>
                    @if(!empty($schedule->zoom_recording_password) && !empty($schedule->is_manual_recording_password))
                        <span>Passcode: {{ $schedule->zoom_recording_password }}</span>
                    @endif
                </div>
            @endforeach',
            ['schedules' => $viewData['schedules']]
        );

        $renderedTable->assertSee('ADMIN_PASS_777');
        $renderedTable->assertDontSee('DNUBH_R6GSYXRZFW6AAAIAAAANE1QSC-NOSBPONV2');

        // Verify actual completed-class.blade.php template contains the guarded check
        $completedBlade = file_get_contents(resource_path('views/admin/student/student-dashboard/completed-class.blade.php'));
        $this->assertStringContainsString('!empty($schedule->is_manual_recording_password)', $completedBlade);

        // Verify playback view condition for student vs admin
        $playController = new RecordingPlaybackController();
        $studentPlayAuto = $playController->play($autoSchedule->id);
        $this->assertFalse(
            $studentPlayAuto->getData()['schedule']->shouldShowRecordingPasscodeTo(Auth::user()->user_type)
        );

        $studentPlayManual = $playController->play($manualSchedule->id);
        $this->assertTrue(
            $studentPlayManual->getData()['schedule']->shouldShowRecordingPasscodeTo(Auth::user()->user_type)
        );

        Auth::login($adminUser);
        $this->assertTrue($autoSchedule->shouldShowRecordingPasscodeTo(Auth::user()->user_type));
    }

    public function test_missing_column_fallback_hides_passcode_from_students_without_crashing(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            $table->dropColumn('is_manual_recording_password');
        });

        $this->assertFalse(Schedule::hasManualRecordingPasswordColumn());

        $schedule = Schedule::create([
            'batch_id' => 1,
            'batch_name' => 'batch y',
            'class_name' => 'Legacy Class',
            'schedule_date' => '2026-12-12',
            'schedule_time' => '13:00:00',
            'status' => 'completed',
            'zoom_recording_url' => 'https://us05web.zoom.us/rec/share/legacy',
            'zoom_recording_password' => 'LEGACY_AUTO_PASS',
        ]);

        $this->assertFalse($schedule->shouldShowRecordingPasscodeTo('student'));
        $this->assertTrue($schedule->shouldShowRecordingPasscodeTo('admin'));
    }
}
