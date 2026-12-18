<?php

namespace App\Services;

use App\Models\Batch;
use App\Models\Fee;
use App\Models\FeeHistory;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class FeeAutomationService
{
    protected static bool $schemaVerified = false;

    /**
     * Ensure upgraded fee columns and fee_histories table exist automatically.
     */
    public static function ensureSchemaExists(): void
    {
        if (static::$schemaVerified) {
            return;
        }

        try {
            if (Schema::hasTable('fees')) {
                Schema::table('fees', function (Blueprint $table) {
                    if (!Schema::hasColumn('fees', 'paid_amount')) {
                        $table->decimal('paid_amount', 10, 2)->default(0)->after('amount_due');
                    }
                    if (!Schema::hasColumn('fees', 'advance_amount')) {
                        $table->decimal('advance_amount', 10, 2)->default(0)->after('paid_amount');
                    }
                    if (!Schema::hasColumn('fees', 'payment_status')) {
                        $table->string('payment_status', 30)->default('pending')->after('advance_amount');
                    }
                    if (!Schema::hasColumn('fees', 'paid_at')) {
                        $table->dateTime('paid_at')->nullable()->after('due_date');
                    }
                    if (!Schema::hasColumn('fees', 'payment_note')) {
                        $table->string('payment_note')->nullable()->after('paid_at');
                    }
                });

                try {
                    DB::statement('ALTER TABLE fees MODIFY batch_id BIGINT UNSIGNED NULL, MODIFY batch_name VARCHAR(255) NULL');
                } catch (\Throwable $ignore) {
                    // Ignore if already nullable
                }
            }

            if (!Schema::hasTable('fee_histories')) {
                Schema::create('fee_histories', function (Blueprint $table) {
                    $table->id();
                    $table->unsignedBigInteger('fee_id')->index();
                    $table->unsignedBigInteger('student_id')->index();
                    $table->string('action', 100);
                    $table->decimal('amount_paid', 10, 2)->default(0);
                    $table->decimal('old_due', 10, 2)->default(0);
                    $table->decimal('new_due', 10, 2)->default(0);
                    $table->decimal('advance_amount', 10, 2)->default(0);
                    $table->string('status', 30)->nullable();
                    $table->dateTime('payment_date')->nullable();
                    $table->text('remarks')->nullable();
                    $table->unsignedBigInteger('updated_by')->nullable();
                    $table->timestamps();
                });
            }

            static::$schemaVerified = true;
        } catch (\Throwable $e) {
            Log::warning('FeeAutomationService schema verification skipped: ' . $e->getMessage());
        }
    }

    /**
     * Generate a clean automatic Serial Number for a fee record.
     */
    public static function generateSerialNo(?int $studentId = null): string
    {
        $prefix = 'FEE-' . date('Ym') . '-';
        $count = Fee::count() + 1;
        $suffix = $studentId ? "S{$studentId}-{$count}" : str_pad((string) $count, 4, '0', STR_PAD_LEFT);
        return $prefix . $suffix;
    }

    /**
     * Calculate the current monthly billing cycle [start_date, end_date, due_date]
     * anchored to the student's date_of_joining (or created_at / today).
     */
    public static function computeCurrentCycleForStudent(Student $student): array
    {
        $today = Carbon::today();
        $anchor = !empty($student->date_of_joining)
            ? Carbon::parse($student->date_of_joining)->startOfDay()
            : ($student->created_at ? Carbon::parse($student->created_at)->startOfDay() : $today->copy());

        $startDate = $anchor->copy();
        $endDate   = $startDate->copy()->addMonth()->subDay();

        // Advance cycle windows until endDate >= today (so it lands on the current active month)
        $guard = 0;
        while ($endDate->lt($today) && $guard < 60) {
            $guard++;
            $startDate = $endDate->copy()->addDay();
            $endDate   = $startDate->copy()->addMonth()->subDay();
        }

        $dueDate = $startDate->copy()->addDays(5);

        return [
            'start_date' => $startDate->format('Y-m-d'),
            'end_date'   => $endDate->format('Y-m-d'),
            'due_date'   => $dueDate->format('Y-m-d'),
        ];
    }

    /**
     * Automatically ensure every active student has a Fee record so Admin never has to manually click "Add Fees".
     * Also syncs batch_id and batch_name if a student changed batches.
     */
    public function syncActiveStudents(?int $onlyStudentId = null): int
    {
        static::ensureSchemaExists();

        $batchesById = Batch::pluck('batch_name', 'id')->toArray();
        $fallbackBatchId = !empty($batchesById) ? (int) array_key_first($batchesById) : null;

        $query = Student::where(function ($q) {
            $q->where('status', 'active')
              ->orWhereNull('status')
              ->orWhere('status', '');
        });

        if ($onlyStudentId) {
            $query->where('id', $onlyStudentId);
        }

        $activeStudents = $query->get();
        if ($activeStudents->isEmpty()) {
            return 0;
        }

        $existingLatestFees = Fee::whereIn('id', function ($q) {
            $q->selectRaw('MAX(id)')
              ->from('fees')
              ->whereNotNull('student_id')
              ->groupBy('student_id');
        })->get()->keyBy('student_id');

        $autoCreated = 0;

        foreach ($activeStudents as $student) {
            $batchId   = $student->batch_id ?: $fallbackBatchId;
            $batchName = $student->batch_id && isset($batchesById[$student->batch_id])
                ? $batchesById[$student->batch_id]
                : ($batchId && isset($batchesById[$batchId]) ? $batchesById[$batchId] : 'Unassigned');

            if (isset($existingLatestFees[$student->id])) {
                $latestFee = $existingLatestFees[$student->id];
                // Keep student's current batch synced on their active fee row
                if ($student->batch_id && ($latestFee->batch_id != $student->batch_id || $latestFee->batch_name !== $batchName)) {
                    $latestFee->update([
                        'batch_id'   => $student->batch_id,
                        'batch_name' => $batchName,
                    ]);
                }
                continue;
            }

            $cycle = static::computeCurrentCycleForStudent($student);

            $newFee = Fee::create([
                'serial_no'      => static::generateSerialNo((int) $student->id),
                'batch_id'       => $batchId,
                'batch_name'     => $batchName,
                'student_id'     => $student->id,
                'type'           => 'group',
                'fee'            => 0,
                'amount_due'     => 0,
                'paid_amount'    => 0,
                'advance_amount' => 0,
                'payment_status' => 'pending',
                'start_date'     => $cycle['start_date'],
                'end_date'       => $cycle['end_date'],
                'due_date'       => $cycle['due_date'],
                'paid_at'        => null,
                'payment_note'   => 'Auto-enrolled active student',
            ]);

            FeeHistory::create([
                'fee_id'         => $newFee->id,
                'student_id'     => $student->id,
                'action'         => 'Active Student Auto-Listed',
                'amount_paid'    => 0,
                'old_due'        => 0,
                'new_due'        => 0,
                'advance_amount' => 0,
                'status'         => 'pending',
                'payment_date'   => now(),
                'remarks'        => "Cycle: {$cycle['start_date']} to {$cycle['end_date']} | Ready for monthly fee & status entry in row",
                'updated_by'     => Auth::id(),
            ]);

            $autoCreated++;
        }

        return $autoCreated;
    }

    /**
     * Daily Midnight (12:00 AM) & Real-Time Check:
     * 1. Auto-syncs all active students into `fees` so no manual addition is ever required.
     * 2. Rolls over any expired billing period (`end_date < today`) to the new month on the student's active row:
     *    - If previous month was unpaid, accumulates arrears (`amount_due += monthly_fee`, supporting 2, 3+ months due).
     *    - If student had `advance_amount > 0`, automatically deducts the new month's fee from `advance_amount`.
     * 3. Highlights overdue fees (`due_date < today` and `amount_due > 0`).
     */
    public function runDailyAutomation(): array
    {
        static::ensureSchemaExists();

        // Step 1: Auto-enroll all active students who don't have a fee row yet
        $autoSynced = $this->syncActiveStudents();

        $today = Carbon::today();
        $generatedCount = 0;
        $advanceAdjustedCount = 0;
        $markedOverdueCount = 0;

        // Step 2: Check the active (latest) fee row for each student
        $latestFees = Fee::with('student')
            ->whereIn('id', function ($query) {
                $query->selectRaw('MAX(id)')
                      ->from('fees')
                      ->whereNotNull('student_id')
                      ->groupBy('student_id');
            })
            ->get();

        foreach ($latestFees as $fee) {
            if (!$fee->student || in_array($fee->student->status, ['inactive', 'hold'])) {
                continue;
            }

            if (empty($fee->end_date)) {
                continue;
            }

            $currentFee = $fee;
            $safetyIterations = 0;

            // Create a separate new row for each elapsed monthly cycle up to today (up to 12 months catch-up)
            while (Carbon::parse($currentFee->end_date)->startOfDay()->lt($today) && $safetyIterations < 12) {
                $safetyIterations++;

                $endDate      = Carbon::parse($currentFee->end_date)->startOfDay();
                $newStartDate = $endDate->copy()->addDay();
                $newEndDate   = $newStartDate->copy()->addMonth()->subDay();
                $newDueDate   = $newStartDate->copy()->addDays(5);

                $monthlyBaseFee = (float) $currentFee->fee;
                $previousAdv    = max(0.0, (float) ($currentFee->advance_amount ?? 0));

                // Each monthly row tracks its own month's bill; unused advance credit carries forward to the new month row
                $newPaidThisCycle = 0.0;
                $newAdvanceAmount = 0.0;
                $newAmountDue     = $monthlyBaseFee;
                $newStatus        = 'pending';
                $paidAt           = null;
                $note             = "Monthly cycle {$newStartDate->format('d M Y')} - {$newEndDate->format('d M Y')}";

                if ($previousAdv > 0) {
                    if ($monthlyBaseFee > 0) {
                        if ($previousAdv >= $monthlyBaseFee) {
                            $newPaidThisCycle = $monthlyBaseFee;
                            $newAmountDue     = 0.0;
                            $newAdvanceAmount = $previousAdv - $monthlyBaseFee;
                            $newStatus        = 'paid';
                            $paidAt           = now();
                            $note             = "Auto-paid ₹" . number_format($monthlyBaseFee, 2) . " from Advance Credit";
                            $advanceAdjustedCount++;
                        } else {
                            $newPaidThisCycle = $previousAdv;
                            $newAmountDue     = $monthlyBaseFee - $previousAdv;
                            $newAdvanceAmount = 0.0;
                            $newStatus        = $newDueDate->lt($today) ? 'overdue' : 'partial';
                            $paidAt           = now();
                            $note             = "Auto-adjusted ₹" . number_format($previousAdv, 2) . " from Advance Credit";
                            $advanceAdjustedCount++;
                        }
                    } else {
                        $newAdvanceAmount = $previousAdv;
                        $note = 'Advance credit carried forward';
                    }

                    // Move remaining advance credit off the closed row so it is never double-counted
                    $currentFee->update(['advance_amount' => 0.0]);
                } elseif ($newDueDate->lt($today) && $newAmountDue > 0) {
                    $newStatus = 'overdue';
                }

                // Keep the previous month's row intact and create a new row for the new month
                $newFee = Fee::create([
                    'serial_no'      => static::generateSerialNo((int) $currentFee->student_id),
                    'batch_id'       => $currentFee->batch_id,
                    'batch_name'     => $currentFee->batch_name,
                    'student_id'     => $currentFee->student_id,
                    'type'           => $currentFee->type ?: 'group',
                    'fee'            => $monthlyBaseFee,
                    'amount_due'     => $newAmountDue,
                    'paid_amount'    => $newPaidThisCycle,
                    'advance_amount' => $newAdvanceAmount,
                    'payment_status' => $newStatus,
                    'start_date'     => $newStartDate->format('Y-m-d'),
                    'end_date'       => $newEndDate->format('Y-m-d'),
                    'due_date'       => $newDueDate->format('Y-m-d'),
                    'paid_at'        => $paidAt,
                    'payment_note'   => $note,
                ]);

                if ($monthlyBaseFee > 0 || $previousAdv > 0) {
                    $historyAction = $previousAdv > 0
                        ? 'Auto Monthly Renewal (Advance Applied)'
                        : 'New Monthly Fee Row Created';

                    $remarks = "New Cycle: {$newStartDate->format('d M Y')} → {$newEndDate->format('d M Y')} | Monthly Fee: ₹" . number_format($monthlyBaseFee, 2);
                    if ($previousAdv > 0) {
                        $remarks .= " | Advance Deducted: ₹" . number_format($newPaidThisCycle, 2) . " | Remaining Advance: ₹" . number_format($newAdvanceAmount, 2);
                    }

                    FeeHistory::create([
                        'fee_id'         => $newFee->id,
                        'student_id'     => $newFee->student_id,
                        'action'         => $historyAction,
                        'amount_paid'    => $newPaidThisCycle,
                        'old_due'        => 0.0,
                        'new_due'        => $newAmountDue,
                        'advance_amount' => $newAdvanceAmount,
                        'status'         => $newStatus,
                        'payment_date'   => $paidAt ?: now(),
                        'remarks'        => $remarks,
                        'updated_by'     => null,
                    ]);
                }

                $currentFee = $newFee;
                $generatedCount++;
            }
        }

        // Step 3: Mark any unpaid fees whose due_date has passed as 'overdue'
        $overdueFees = Fee::where('amount_due', '>', 0)
            ->whereDate('due_date', '<', $today->toDateString())
            ->where('payment_status', '!=', 'overdue')
            ->get();

        foreach ($overdueFees as $oFee) {
            $oFee->update(['payment_status' => 'overdue']);
            $markedOverdueCount++;
        }

        // Step 4: Ensure any fee with fee > 0 and amount_due <= 0 is marked 'paid'
        Fee::where('fee', '>', 0)
            ->where('amount_due', '<=', 0)
            ->where('payment_status', '!=', 'paid')
            ->update(['payment_status' => 'paid']);

        return [
            'auto_synced'      => $autoSynced,
            'generated'        => $generatedCount,
            'advance_adjusted' => $advanceAdjustedCount,
            'marked_overdue'   => $markedOverdueCount,
        ];
    }

    /**
     * Process an inline row or modal update from Admin:
     * Admin only changes Monthly Fee (`monthly_fee`), Status (`mode`), or Paid/Advance Amount (`entered_amount`).
     * Everything else (1-month/2-month/3-month due, partial due, advance months, dates, status, and history) is computed automatically.
     *
     * Supported $mode values:
     * - 'paid'       : Mark full current due (including any 2-3 month arrears) as Paid (or if entered_amount > due, save extra as Advance)
     * - 'amount'     : Process exact entered_amount (clears due/arrears first; any excess becomes Advance; any shortfall stays Partial Due)
     * - 'pending'    : 1 Month Pending / Unpaid (`amount_due = baseFee`)
     * - 'pending_2m' : 2 Months Pending / Overdue (`amount_due = baseFee * 2`)
     * - 'pending_3m' : 3 Months Pending / Overdue (`amount_due = baseFee * 3`)
     * - 'auto'       : Smart mode for inline row save (if entered_amount > 0 -> 'amount', else applies selected status)
     */
    public function recordPaymentOrStatusChange(
        Fee $fee,
        string $mode,
        ?float $enteredAmount = null,
        ?string $paymentDate = null,
        ?string $paymentNote = null,
        ?float $newMonthlyFee = null
    ): Fee {
        static::ensureSchemaExists();

        $oldBaseFee = (float) $fee->fee;
        $oldDue     = (float) $fee->amount_due;
        $oldPaid    = (float) ($fee->paid_amount ?? 0);
        $oldAdv     = (float) ($fee->advance_amount ?? 0);

        // Update monthly base fee if provided from inline row input
        $baseFee = ($newMonthlyFee !== null && $newMonthlyFee >= 0) ? $newMonthlyFee : $oldBaseFee;
        $feeChanged = abs($baseFee - $oldBaseFee) > 0.001;

        // If student had 0 fee previously (auto-enrolled) and Admin just entered their Monthly Fee
        if ($oldBaseFee <= 0 && $baseFee > 0 && $oldDue <= 0 && $oldPaid <= 0 && $oldAdv <= 0) {
            $oldDue = $baseFee;
        } elseif ($feeChanged && $oldDue == $oldBaseFee && $oldPaid <= 0) {
            // If 1 month was unpaid and admin adjusted the monthly fee amount
            $oldDue = $baseFee;
        }

        $effectiveDate = !empty($paymentDate) ? Carbon::parse($paymentDate) : now();
        $amountReceivedNow = 0.0;
        $newDue    = $oldDue;
        $newPaid   = $oldPaid;
        $newAdv    = $oldAdv;
        $newStatus = $fee->payment_status;
        $actionLabel = 'Fee Updated';

        // Smart resolution if admin typed an amount in the inline "Paid / Advance ₹" box
        if ($enteredAmount !== null && $enteredAmount > 0 && in_array($mode, ['auto', 'pending', 'pending_2m', 'pending_3m'])) {
            $mode = 'amount';
        }

        if ($mode === 'paid') {
            if ($enteredAmount !== null && $enteredAmount > 0) {
                $amountReceivedNow = $enteredAmount;
                $effectiveDueToClear = $oldDue > 0 ? $oldDue : $baseFee;

                if ($amountReceivedNow >= $effectiveDueToClear) {
                    $extraAdvance = $amountReceivedNow - $effectiveDueToClear;
                    $newDue    = 0.0;
                    $newPaid   = $oldPaid + $amountReceivedNow;
                    $newAdv    = $oldAdv + $extraAdvance;
                    $newStatus = 'paid';
                    $actionLabel = $extraAdvance > 0 ? 'Fee + Advance Paid' : 'Full Due Paid';
                } else {
                    $newDue    = $effectiveDueToClear - $amountReceivedNow;
                    $newPaid   = $oldPaid + $amountReceivedNow;
                    $newStatus = 'partial';
                    $actionLabel = 'Partial Fee Paid';
                }
            } else {
                // Clear whatever total due exists (1 month or 2-3 months overdue)
                $amountReceivedNow = $oldDue > 0 ? $oldDue : $baseFee;
                $newDue    = 0.0;
                $newPaid   = $oldPaid + $amountReceivedNow;
                $newStatus = 'paid';
                $actionLabel = $oldDue > $baseFee && $baseFee > 0
                    ? 'Multi-Month Due Cleared (Paid)'
                    : 'Monthly Fee Paid';
            }

            $fee->paid_at = $effectiveDate;
        } elseif ($mode === 'amount') {
            $amountReceivedNow = max(0.0, (float) $enteredAmount);

            // If student already paid this month (oldDue == 0 and oldPaid >= baseFee > 0), any new amount is pure Advance
            $alreadyPaidThisMonth = ($oldDue <= 0 && $oldPaid >= $baseFee && $baseFee > 0);
            $effectiveDueToClear  = $alreadyPaidThisMonth ? 0.0 : ($oldDue > 0 ? $oldDue : $baseFee);

            if ($amountReceivedNow > 0) {
                if ($amountReceivedNow >= $effectiveDueToClear) {
                    $extraAdvance = $amountReceivedNow - $effectiveDueToClear;
                    $newDue    = 0.0;
                    $newPaid   = $oldPaid + $amountReceivedNow;
                    $newAdv    = $oldAdv + $extraAdvance;
                    $newStatus = 'paid';
                    $actionLabel = $extraAdvance > 0
                        ? ($effectiveDueToClear > 0 ? 'Fee + Advance Paid' : 'Advance Payment Added')
                        : 'Full Due Paid';
                } else {
                    $newDue    = $effectiveDueToClear - $amountReceivedNow;
                    $newPaid   = $oldPaid + $amountReceivedNow;
                    $newStatus = (!empty($fee->due_date) && Carbon::parse($fee->due_date)->lt(Carbon::today()))
                        ? 'overdue'
                        : 'partial';
                    $actionLabel = 'Partial Payment Received';
                }
                $fee->paid_at = $effectiveDate;
            }
        } elseif (in_array($mode, ['pending', 'pending_1m', 'pending_2m', 'pending_3m'])) {
            $multiplier = 1;
            if ($mode === 'pending_2m') {
                $multiplier = 2;
            } elseif ($mode === 'pending_3m') {
                $multiplier = 3;
            }

            $newDue  = $baseFee * $multiplier;
            $newPaid = 0.0;
            $newAdv  = 0.0;
            $isPastDue = !empty($fee->due_date) && Carbon::parse($fee->due_date)->lt(Carbon::today());
            $newStatus = ($isPastDue || $multiplier > 1) ? 'overdue' : 'pending';
            $fee->paid_at = null;
            $actionLabel = $multiplier > 1
                ? "Marked {$multiplier} Months Due / Overdue"
                : ($feeChanged && $oldBaseFee <= 0 ? 'Monthly Fee Configured' : 'Marked Pending / Unpaid');
        }

        if ($paymentNote !== null && trim($paymentNote) !== '') {
            $fee->payment_note = trim($paymentNote);
        }

        $fee->fee            = $baseFee;
        $fee->amount_due     = $newDue;
        $fee->paid_amount    = $newPaid;
        $fee->advance_amount = $newAdv;
        $fee->payment_status = $newStatus;
        $fee->save();

        // Build crystal-clear activity remark showing Total Payable, Paid Before, Paid Now, Total Paid & Remaining Due
        $totalCycleBill = max($baseFee, max(0.0, $newPaid - $newAdv) + $newDue);
        $remarksParts = [];
        $remarksParts[] = "Total Payable: ₹" . number_format($totalCycleBill, 2);
        if ($oldPaid > 0 && $amountReceivedNow > 0) {
            $remarksParts[] = "Previously Paid: ₹" . number_format($oldPaid, 2);
        }
        if ($amountReceivedNow > 0) {
            $remarksParts[] = "Paid Now: ₹" . number_format($amountReceivedNow, 2);
            $remarksParts[] = "Total Paid: ₹" . number_format($newPaid, 2);
        }
        $remarksParts[] = "Remaining Due: ₹" . number_format($newDue, 2);
        if ($newAdv > 0) {
            $advMonths = $baseFee > 0 ? round($newAdv / $baseFee, 1) : 0;
            $remarksParts[] = "Advance Credit: ₹" . number_format($newAdv, 2) . ($advMonths > 0 ? " ({$advMonths} Month(s))" : "");
        }
        if (!empty($paymentNote)) {
            $remarksParts[] = "Note: " . trim($paymentNote);
        }

        FeeHistory::create([
            'fee_id'         => $fee->id,
            'student_id'     => $fee->student_id,
            'action'         => $actionLabel,
            'amount_paid'    => $amountReceivedNow,
            'old_due'        => $oldDue,
            'new_due'        => $newDue,
            'advance_amount' => $newAdv,
            'status'         => $newStatus,
            'payment_date'   => $effectiveDate,
            'remarks'        => implode(' | ', $remarksParts),
            'updated_by'     => Auth::id(),
        ]);

        return $fee->fresh(['student', 'batch']);
    }
}
