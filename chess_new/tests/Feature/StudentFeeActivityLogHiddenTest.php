<?php

namespace Tests\Feature;

use App\Http\Controllers\FeeController;
use App\Models\Fee;
use App\Models\FeeHistory;
use App\Models\User;
use App\Services\FeeAutomationService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Mockery;
use Tests\TestCase;

class StudentFeeActivityLogHiddenTest extends TestCase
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

        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('auth_id')->nullable();
            $table->string('name')->nullable();
            $table->unsignedBigInteger('batch_id')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::create('fees', function (Blueprint $table) {
            $table->id();
            $table->string('serial_no')->nullable();
            $table->unsignedBigInteger('batch_id')->nullable();
            $table->string('batch_name')->nullable();
            $table->unsignedBigInteger('student_id')->nullable();
            $table->string('type')->nullable();
            $table->decimal('fee', 10, 2)->default(0);
            $table->decimal('amount_due', 10, 2)->default(0);
            $table->decimal('paid_amount', 10, 2)->default(0);
            $table->decimal('advance_amount', 10, 2)->default(0);
            $table->string('payment_status')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->date('due_date')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->string('payment_note')->nullable();
            $table->timestamps();
        });

        Schema::create('fee_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('fee_id')->nullable();
            $table->unsignedBigInteger('student_id')->nullable();
            $table->string('action')->nullable();
            $table->decimal('amount_paid', 10, 2)->default(0);
            $table->decimal('old_due', 10, 2)->default(0);
            $table->decimal('new_due', 10, 2)->default(0);
            $table->decimal('advance_amount', 10, 2)->default(0);
            $table->string('status')->nullable();
            $table->timestamp('payment_date')->nullable();
            $table->text('remarks')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });
    }

    public function test_activity_log_button_and_modal_are_hidden_for_students_but_kept_for_admin(): void
    {
        $studentUser = User::create([
            'name' => 'AKD',
            'email' => 'akd@example.com',
            'user_type' => 'student',
        ]);

        $adminUser = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'user_type' => 'admin',
        ]);

        $studentId = DB::table('students')->insertGetId([
            'user_id' => $studentUser->id,
            'name' => 'AKD',
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $fee = Fee::create([
            'student_id' => $studentId,
            'batch_name' => 'Batch Y',
            'fee' => 1000,
            'amount_due' => 1000,
            'start_date' => '2026-12-12',
            'end_date' => '2027-01-11',
            'due_date' => '2026-12-17',
        ]);

        FeeHistory::create([
            'fee_id' => $fee->id,
            'student_id' => $studentId,
            'action' => 'Payment Recorded',
            'remarks' => 'Secret admin fee log',
            'updated_by' => $adminUser->id,
        ]);

        $automationMock = Mockery::mock(FeeAutomationService::class);
        $automationMock->shouldReceive('runDailyAutomation')->andReturn([
            'auto_synced' => 0,
            'generated' => 0,
            'advance_adjusted' => 0,
            'marked_overdue' => 0,
        ]);

        $controller = new FeeController();

        Auth::login($studentUser);
        $studentView = $controller->index($automationMock);
        $this->assertCount(0, $studentView->getData()['recentActivities']);

        Auth::login($adminUser);
        $adminView = $controller->index($automationMock);
        $this->assertCount(1, $adminView->getData()['recentActivities']);

        $indexBlade = file_get_contents(resource_path('views/admin/manage-fees/index.blade.php'));
        $this->assertStringContainsString("@if(!\$isStudent)\n                  <button type=\"button\" class=\"btn btn-sm btn-activity-log\" data-toggle=\"modal\" data-target=\"#recentActivityModal\"", str_replace("\r\n", "\n", $indexBlade));

        $fragment = '
            @if(!$isStudent)
                <button type="button" data-target="#recentActivityModal">Activity Log</button>
            @endif
            @if(!$isStudent)
                <div id="recentActivityModal">Recent Fee Submissions</div>
            @endif
        ';

        $studentRendered = $this->blade($fragment, ['isStudent' => true]);
        $studentRendered->assertDontSee('Activity Log');
        $studentRendered->assertDontSee('recentActivityModal');

        $adminRendered = $this->blade($fragment, ['isStudent' => false]);
        $adminRendered->assertSee('Activity Log');
        $adminRendered->assertSee('recentActivityModal');

        $showBlade = file_get_contents(resource_path('views/admin/manage-fees/show.blade.php'));
        $this->assertStringContainsString("{{ \$isStudent ? route('fees.studentView') : route('fees.index') }}", $showBlade);

        $backFragment = '<a href="{{ $isStudent ? route(\'fees.studentView\') : route(\'fees.index\') }}">Back to Fees List</a>';
        $this->blade($backFragment, ['isStudent' => true])->assertSee(route('fees.studentView'));
        $this->blade($backFragment, ['isStudent' => false])->assertSee(route('fees.index'));
    }
}
