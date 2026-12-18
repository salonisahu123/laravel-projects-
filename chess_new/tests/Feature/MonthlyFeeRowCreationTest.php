<?php

namespace Tests\Feature;

use App\Http\Controllers\FeeController;
use App\Models\Fee;
use App\Models\User;
use App\Services\FeeAutomationService;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class MonthlyFeeRowCreationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2027-01-12 09:00:00');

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
            $table->date('date_of_joining')->nullable();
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
            $table->dateTime('paid_at')->nullable();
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
            $table->dateTime('payment_date')->nullable();
            $table->text('remarks')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });
    }

    public function test_next_month_creates_new_fee_row_while_keeping_previous_month_row(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'user_type' => 'admin',
        ]);

        $studentUser = User::create([
            'name' => 'AKD',
            'email' => 'akd@example.com',
            'user_type' => 'student',
        ]);

        $batchId = DB::table('batches')->insertGetId([
            'batch_name' => 'Batch Y',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $studentId = DB::table('students')->insertGetId([
            'user_id' => $studentUser->id,
            'name' => 'AKD',
            'batch_id' => $batchId,
            'date_of_joining' => '2026-12-12',
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // December row (expired on 2027-01-11, unpaid 1500)
        $decFee = Fee::create([
            'serial_no' => 'FEE-DEC-1',
            'batch_id' => $batchId,
            'batch_name' => 'Batch Y',
            'student_id' => $studentId,
            'type' => 'group',
            'fee' => 1500,
            'amount_due' => 1500,
            'paid_amount' => 0,
            'advance_amount' => 0,
            'payment_status' => 'overdue',
            'start_date' => '2026-12-12',
            'end_date' => '2027-01-11',
            'due_date' => '2026-12-17',
        ]);

        $service = new FeeAutomationService();
        $result = $service->runDailyAutomation();

        $this->assertSame(1, $result['generated']);

        // Dec row must stay untouched with its original dates and due
        $decFee->refresh();
        $this->assertSame('2026-12-12', $decFee->start_date);
        $this->assertSame('2027-01-11', $decFee->end_date);
        $this->assertSame(1500.0, (float) $decFee->amount_due);

        // New Jan row should be created
        $allFees = Fee::where('student_id', $studentId)->orderBy('id', 'asc')->get();
        $this->assertCount(2, $allFees);

        $janFee = $allFees->last();
        $this->assertSame('2027-01-12', $janFee->start_date);
        $this->assertSame('2027-02-11', $janFee->end_date);
        $this->assertSame('2027-01-17', $janFee->due_date);
        $this->assertSame(1500.0, (float) $janFee->fee);
        $this->assertSame(1500.0, (float) $janFee->amount_due);

        // Running automation again on the same day must NOT create duplicate rows
        $secondRun = $service->runDailyAutomation();
        $this->assertSame(0, $secondRun['generated']);
        $this->assertCount(2, Fee::where('student_id', $studentId)->get());

        // FeeController::index must show BOTH monthly rows without double counting dues
        Auth::login($admin);
        $controller = new FeeController();
        $viewData = $controller->index($service)->getData();

        $this->assertCount(2, $viewData['fees']);
        $this->assertSame(1500.0, (float) $viewData['stats']['overdue_amount']);
    }

    public function test_advance_credit_transfers_to_new_month_row_without_double_counting(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin2@example.com',
            'user_type' => 'admin',
        ]);

        $studentUser = User::create([
            'name' => 'Shubhi',
            'email' => 'shubhi@example.com',
            'user_type' => 'student',
        ]);

        $batchId = DB::table('batches')->insertGetId([
            'batch_name' => 'Batch A',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $studentId = DB::table('students')->insertGetId([
            'user_id' => $studentUser->id,
            'name' => 'Shubhi',
            'batch_id' => $batchId,
            'date_of_joining' => '2026-12-12',
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Paid 2000 for Dec + 4000 advance credit (2 extra months)
        $decFee = Fee::create([
            'serial_no' => 'FEE-DEC-2',
            'batch_id' => $batchId,
            'batch_name' => 'Batch A',
            'student_id' => $studentId,
            'type' => 'group',
            'fee' => 2000,
            'amount_due' => 0,
            'paid_amount' => 6000,
            'advance_amount' => 4000,
            'payment_status' => 'paid',
            'start_date' => '2026-12-12',
            'end_date' => '2027-01-11',
            'due_date' => '2026-12-17',
        ]);

        Auth::login($admin);
        $controller = new FeeController();
        $viewData = $controller->index(new FeeAutomationService())->getData();

        $decFee->refresh();
        $this->assertSame(0.0, (float) $decFee->advance_amount);

        $rows = $viewData['fees'];
        $this->assertCount(2, $rows);

        $janFee = $rows->first();
        $this->assertSame('2027-01-12', $janFee->start_date);
        $this->assertSame(0.0, (float) $janFee->amount_due);
        $this->assertSame(2000.0, (float) $janFee->paid_amount);
        $this->assertSame(2000.0, (float) $janFee->advance_amount);
        $this->assertSame(2000.0, (float) $viewData['stats']['advance_total']);
    }
}
