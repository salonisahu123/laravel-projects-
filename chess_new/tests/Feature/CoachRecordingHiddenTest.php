<?php

namespace Tests\Feature;

use App\Http\Controllers\RecordingPlaybackController;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class CoachRecordingHiddenTest extends TestCase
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
            $table->string('status')->default('completed');
            $table->boolean('is_started')->default(true);
            $table->text('zoom_recording_url')->nullable();
            $table->string('zoom_recording_password')->nullable();
            $table->boolean('is_manual_recording_password')->default(false);
            $table->timestamps();
        });
    }

    public function test_coach_schedule_and_completed_views_hide_recording_ui_while_admin_keeps_it(): void
    {
        $scheduleBlade = file_get_contents(resource_path('views/admin/coach-classes/schedule-class.blade.php'));
        $this->assertStringContainsString('@if(!$isCoach && !empty($schedule->zoom_recording_url))', $scheduleBlade);
        $this->assertStringContainsString("{{ \$isCoach ? 'Complete Class' : 'Manually Complete Class & Attach Recording' }}", $scheduleBlade);

        $completeBlade = file_get_contents(resource_path('views/admin/coach-classes/complete-class.blade.php'));
        $this->assertStringContainsString("\$isCoach = (Auth::user()->user_type ?? '') === 'coach';", $completeBlade);
        $this->assertStringContainsString('@if(!$isCoach)', $completeBlade);

        // Render the status cell fragment for coach vs admin
        $schedule = Schedule::create([
            'batch_name' => 'batch y',
            'class_name' => 'batch y - Class 1',
            'schedule_date' => '2026-12-12',
            'schedule_time' => '13:19:00',
            'status' => 'completed',
            'zoom_recording_url' => 'https://us05web.zoom.us/rec/share/sample',
            'zoom_recording_password' => 'DP7KSECRET',
        ]);

        $fragment = '
            @if($schedule->status == "completed")
                <span>Completed</span>
                @if(!$isCoach && !empty($schedule->zoom_recording_url))
                    <a href="{{ $schedule->zoom_recording_url }}">Recording</a>
                    @if(!empty($schedule->zoom_recording_password))
                        <span>{{ $schedule->zoom_recording_password }}</span>
                    @endif
                @endif
            @endif
        ';

        $coachRendered = $this->blade($fragment, ['schedule' => $schedule, 'isCoach' => true]);
        $coachRendered->assertSee('Completed');
        $coachRendered->assertDontSee('Recording');
        $coachRendered->assertDontSee('DP7KSECRET');

        $adminRendered = $this->blade($fragment, ['schedule' => $schedule, 'isCoach' => false]);
        $adminRendered->assertSee('Completed');
        $adminRendered->assertSee('Recording');
        $adminRendered->assertSee('DP7KSECRET');
    }

    public function test_coach_cannot_access_recording_playback_route(): void
    {
        $coach = User::create([
            'name' => 'Soham',
            'email' => 'soham@example.com',
            'user_type' => 'coach',
        ]);

        $schedule = Schedule::create([
            'batch_name' => 'batch y',
            'class_name' => 'batch y - Class 1',
            'schedule_date' => '2026-12-12',
            'schedule_time' => '13:19:00',
            'status' => 'completed',
            'zoom_recording_url' => 'https://us05web.zoom.us/rec/share/sample',
        ]);

        Auth::login($coach);

        $controller = new RecordingPlaybackController();

        $this->expectException(HttpException::class);
        try {
            $controller->play($schedule->id);
        } catch (HttpException $e) {
            $this->assertSame(403, $e->getStatusCode());
            throw $e;
        }
    }
}
