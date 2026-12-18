<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\Fee;
use App\Models\FeeHistory;
use App\Models\Permission;
use App\Models\Student;
use App\Services\FeeAutomationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeeController extends Controller
{
    /**
     * Student view of their own fees & payment history.
     */
    public function studentView(FeeAutomationService $feeAutomation)
    {
        try {
            $feeAutomation->runDailyAutomation();
        } catch (\Throwable $e) {
            \Log::warning('Student fee view auto-sync warning: ' . $e->getMessage());
        }

        $student = Student::where('user_id', auth()->id())->first();

        $fees = $student
            ? Fee::with(['batch', 'histories'])
                ->where('student_id', $student->id)
                ->orderBy('id', 'DESC')
                ->get()
            : collect();

        return view('admin.manage-fees.student-view', compact('fees', 'student'));
    }

    /**
     * Admin / Staff Fees Dashboard:
     * - Automatically enrolls all active students (no manual Add needed).
     * - Shows 1 active master row per active student with inline Amount & Status controls.
     * - Automatically manages 1m/2m/3m overdue arrears, partial payments, and multi-month advance credit.
     */
    public function index(FeeAutomationService $feeAutomation)
    {
        try {
            $feeAutomation->runDailyAutomation();
        } catch (\Throwable $e) {
            \Log::warning('Fee index auto-sync warning: ' . $e->getMessage());
        }

        // Show monthly fee rows per active student (ordered by student name, newest month first)
        $query = Fee::with(['student', 'batch', 'histories.editor'])
            ->join('students', 'fees.student_id', '=', 'students.id')
            ->where(function ($q) {
                $q->where('students.status', 'active')
                  ->orWhereNull('students.status')
                  ->orWhere('students.status', '');
            })
            ->select('fees.*')
            ->orderBy('students.name', 'ASC')
            ->orderBy('fees.start_date', 'DESC')
            ->orderBy('fees.id', 'DESC');

        $user = Auth::user();

        if ($user->user_type === 'admin') {
            $fees = $query->get();
        } elseif ($user->user_type === 'student') {
            $fees = $query->where('students.user_id', $user->id)->get();
        } else {
            $roleId = $user->staffDetail?->role_id;
            $permission = $roleId ? Permission::where('role_id', $roleId)->first() : null;

            if ($permission && $permission->fee_view_all == 1) {
                $fees = $query->get();
            } elseif ($permission && $permission->fee_view == 1) {
                $fees = $query->where('students.auth_id', $user->id)->get();
            } else {
                $fees = collect();
            }
        }

        // Compute summary statistics for top highlight cards
        $stats = [
            'overdue_count'    => 0,
            'overdue_amount'   => 0.0,
            'due_today_count'  => 0,
            'due_today_amount' => 0.0,
            'upcoming_count'   => 0,
            'paid_count'       => 0,
            'advance_total'    => 0.0,
        ];

        foreach ($fees as $fee) {
            $state = $fee->computed_status;
            if ($state === 'overdue') {
                $stats['overdue_count']++;
                $stats['overdue_amount'] += (float) $fee->amount_due;
            } elseif ($state === 'due_today') {
                $stats['due_today_count']++;
                $stats['due_today_amount'] += (float) $fee->amount_due;
            } elseif ($state === 'upcoming_due') {
                $stats['upcoming_count']++;
            } elseif (in_array($state, ['paid', 'advance'])) {
                $stats['paid_count']++;
            }

            if ($fee->is_upcoming_cycle && $state !== 'upcoming_due') {
                $stats['upcoming_count']++;
            }

            $stats['advance_total'] += (float) ($fee->advance_amount ?? 0);
        }

        // Fetch recent fee payment & automation activity logs (hidden from students)
        $recentActivities = $user->user_type === 'student'
            ? collect()
            : FeeHistory::with(['student', 'fee', 'editor'])
                ->orderBy('id', 'desc')
                ->limit(40)
                ->get();

        return view('admin.manage-fees.index', compact('fees', 'stats', 'recentActivities'));
    }

    /**
     * Manually trigger the daily 12:00 AM automation check & active student sync from the UI.
     */
    public function runAutomationNow(FeeAutomationService $feeAutomation)
    {
        $res = $feeAutomation->runDailyAutomation();

        return redirect()
            ->route('fees.index')
            ->with(
                'success',
                "Auto-Sync & Check Complete! Active Students Synced: {$res['auto_synced']} | Cycles Renewed: {$res['generated']} | Advance Adjusted: {$res['advance_adjusted']} | Overdue Highlighted: {$res['marked_overdue']}"
            );
    }

    /**
     * Inline Row / Quick Modal update for Monthly Fee, Status (Paid / Pending / 2m-3m Due), and Paid/Advance Amount.
     */
    public function quickPaymentUpdate(Request $request, $id, FeeAutomationService $feeAutomation)
    {
        $request->validate([
            'monthly_fee'    => 'nullable|numeric|min:0',
            'payment_mode'   => 'required|in:paid,amount,pending,pending_1m,pending_2m,pending_3m,auto',
            'entered_amount' => 'nullable|numeric|min:0',
            'payment_date'   => 'nullable|date',
            'payment_note'   => 'nullable|string|max:255',
        ]);

        $fee = Fee::findOrFail($id);

        $enteredAmount = $request->filled('entered_amount') ? (float) $request->entered_amount : null;
        $monthlyFee    = $request->filled('monthly_fee') ? (float) $request->monthly_fee : null;

        $updatedFee = $feeAutomation->recordPaymentOrStatusChange(
            $fee,
            $request->payment_mode,
            $enteredAmount,
            $request->payment_date,
            $request->payment_note,
            $monthlyFee
        );

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success'            => true,
                'message'            => 'Row updated & activity logged!',
                'fee_id'             => $updatedFee->id,
                'fee'                => number_format((float) $updatedFee->fee, 2, '.', ''),
                'amount_due'         => number_format((float) $updatedFee->amount_due, 2, '.', ''),
                'paid_amount'        => number_format((float) $updatedFee->paid_amount, 2, '.', ''),
                'advance_amount'     => number_format((float) $updatedFee->advance_amount, 2, '.', ''),
                'computed_status'    => $updatedFee->computed_status,
                'unpaid_months'      => $updatedFee->unpaid_months_count,
                'advance_months'     => $updatedFee->advance_months_count,
                'system_explanation' => $updatedFee->system_explanation,
            ]);
        }

        return redirect()
            ->back()
            ->with('success', "Updated {$updatedFee->student?->name}'s fee & status! {$updatedFee->system_explanation}");
    }

    /**
     * Update student's billing cycle dates (e.g. after hold / break).
     * Past payments in fee_histories remain 100% untouched and preserved.
     */
    public function updateBillingCycle(Request $request, $id)
    {
        FeeAutomationService::ensureSchemaExists();

        $request->validate([
            'start_date'    => 'required|date',
            'end_date'      => 'required|date|after_or_equal:start_date',
            'due_date'      => 'required|date',
            'reset_arrears' => 'nullable',
            'remarks'       => 'nullable|string|max:255',
        ]);

        $fee = Fee::with('student')->findOrFail($id);

        $oldStart = !empty($fee->start_date) ? Carbon::parse($fee->start_date)->format('d M Y') : 'N/A';
        $oldEnd   = !empty($fee->end_date) ? Carbon::parse($fee->end_date)->format('d M Y') : 'N/A';
        $oldDue   = (float) $fee->amount_due;
        $monthlyFee = (float) $fee->fee;
        $advanceAmount = (float) ($fee->advance_amount ?? 0);

        $newStart = Carbon::parse($request->start_date)->format('Y-m-d');
        $newEnd   = Carbon::parse($request->end_date)->format('Y-m-d');
        $newDue   = Carbon::parse($request->due_date)->format('Y-m-d');

        $resetArrears = $request->has('reset_arrears') ? filter_var($request->input('reset_arrears'), FILTER_VALIDATE_BOOLEAN) : true;

        // Calculate new amount due and status
        if ($resetArrears) {
            // Fresh cycle without past accumulated arrears from hold period
            if ($monthlyFee > 0 && $advanceAmount >= $monthlyFee) {
                $newDueAmount = 0.0;
                $newStatus = 'paid';
            } elseif ($advanceAmount > 0) {
                $newDueAmount = max(0.0, $monthlyFee - $advanceAmount);
                $newStatus = Carbon::parse($newDue)->lt(Carbon::today()) ? 'overdue' : 'partial';
            } else {
                $newDueAmount = $monthlyFee;
                $newStatus = Carbon::parse($newDue)->lt(Carbon::today()) ? 'overdue' : 'pending';
            }
            $paidAmount = $newStatus === 'paid' ? $monthlyFee : ($advanceAmount > 0 ? $advanceAmount : 0.0);
        } else {
            $newDueAmount = $oldDue;
            $paidAmount = (float) ($fee->paid_amount ?? 0);
            $newStatus = $fee->payment_status;
        }

        $note = $request->filled('remarks') ? trim($request->remarks) : 'Billing cycle updated by Admin (Resumed)';

        $fee->update([
            'start_date'     => $newStart,
            'end_date'       => $newEnd,
            'due_date'       => $newDue,
            'amount_due'     => $newDueAmount,
            'paid_amount'    => $paidAmount,
            'payment_status' => $newStatus,
            'payment_note'   => $note,
        ]);

        // Log this adjustment cleanly in history without modifying any past entries
        $newStartFormatted = Carbon::parse($newStart)->format('d M Y');
        $newEndFormatted   = Carbon::parse($newEnd)->format('d M Y');
        $newDueFormatted   = Carbon::parse($newDue)->format('d M Y');

        $historyRemarks = "Billing Cycle Reset: Old ({$oldStart} → {$oldEnd}) ➔ New Cycle ({$newStartFormatted} → {$newEndFormatted}, Due: {$newDueFormatted})";
        if ($resetArrears) {
            $historyRemarks .= " | Hold period arrears cleared (Due set to ₹" . number_format($newDueAmount, 2) . ")";
        }
        if ($request->filled('remarks')) {
            $historyRemarks .= " | Reason: " . trim($request->remarks);
        }

        FeeHistory::create([
            'fee_id'         => $fee->id,
            'student_id'     => $fee->student_id,
            'action'         => 'Billing Cycle Updated (Resumed/Adjusted)',
            'amount_paid'    => 0.0,
            'old_due'        => $oldDue,
            'new_due'        => $newDueAmount,
            'advance_amount' => $advanceAmount,
            'status'         => $newStatus,
            'payment_date'   => now(),
            'remarks'        => $historyRemarks,
            'updated_by'     => Auth::id(),
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Billing cycle for {$fee->student?->name} successfully updated to {$newStartFormatted} - {$newEndFormatted}!",
                'fee'     => $fee,
            ]);
        }

        return redirect()->back()->with('success', "Billing cycle for {$fee->student?->name} successfully updated to {$newStartFormatted} - {$newEndFormatted}!");
    }

    /**
     * Return JSON activity history for a fee / student.
     */
    public function historyJson($id)
    {
        FeeAutomationService::ensureSchemaExists();

        $fee = Fee::with('student')->findOrFail($id);
        abort_unless(Auth::user()->user_type !== 'student', 403, 'Unauthorized Access');

        $rawHistories = FeeHistory::with('editor')
            ->where('student_id', $fee->student_id)
            ->orderBy('id', 'asc')
            ->get();

        $runningPaid = 0.0;
        $enriched = [];

        foreach ($rawHistories as $h) {
            if (str_contains(strtolower($h->action ?? ''), 'marked') && (float) $h->amount_paid <= 0 && (float) $h->new_due > 0) {
                $runningPaid = 0.0;
            } elseif (str_contains(strtolower($h->action ?? ''), 'renewal')) {
                $runningPaid = 0.0;
            }

            $paidBefore = $runningPaid;
            $paidNow = (float) $h->amount_paid;
            $runningPaid += $paidNow;

            $dueAfter = (float) $h->new_due;
            $advAfter = (float) $h->advance_amount;
            $paidTowardBill = max(0.0, $runningPaid - $advAfter);
            $totalToPay = max((float) $fee->fee, $paidTowardBill + $dueAfter, (float) $h->old_due + $paidBefore);

            $enriched[] = [
                'id'               => $h->id,
                'fee_id'           => $h->fee_id,
                'action'           => $h->action,
                'total_to_pay'     => number_format($totalToPay, 2),
                'paid_before'      => number_format($paidBefore, 2),
                'amount_paid'      => number_format($paidNow, 2),
                'total_paid_sofar' => number_format($runningPaid, 2),
                'old_due'          => number_format((float) $h->old_due, 2),
                'new_due'          => number_format($dueAfter, 2),
                'advance_amount'   => number_format($advAfter, 2),
                'status'           => ucfirst($h->status ?? 'updated'),
                'payment_date'     => $h->payment_date ? $h->payment_date->format('d M Y, h:i A') : $h->created_at?->format('d M Y, h:i A'),
                'remarks'          => $h->remarks ?? '',
                'updated_by'       => $h->editor?->name ?? 'System Automation (12:00 AM)',
            ];
        }

        $histories = array_reverse($enriched);

        return response()->json([
            'student_name' => $fee->student?->name ?? 'Student',
            'batch_name'   => $fee->batch_name ?? '—',
            'histories'    => $histories,
        ]);
    }

    /**
     * Show create form.
     */
    public function create()
    {
        FeeAutomationService::ensureSchemaExists();

        $batches = Batch::orderBy('batch_name')->get();
        $students = Student::orderBy('name')->get();
        $autoSerialNo = FeeAutomationService::generateSerialNo();

        return view('admin.manage-fees.create', compact('batches', 'students', 'autoSerialNo'));
    }

    /**
     * Store new fee with automated cycle dates, advance calculation, and activity logging.
     */
    public function store(Request $request, FeeAutomationService $feeAutomation)
    {
        FeeAutomationService::ensureSchemaExists();

        $request->validate([
            'serial_no'      => 'nullable|string|max:100',
            'batch_id'       => 'required|exists:batches,id',
            'student_id'     => 'required|exists:students,id',
            'type'           => 'required|in:group,individual',
            'fee'            => 'required|numeric|min:0',
            'amount_due'     => 'nullable|numeric|min:0',
            'paid_amount'    => 'nullable|numeric|min:0',
            'payment_status' => 'nullable|in:pending,paid,partial,overdue',
            'start_date'     => 'nullable|date',
            'end_date'       => 'nullable|date',
            'due_date'       => 'nullable|date',
            'payment_note'   => 'nullable|string|max:255',
        ]);

        $batch = Batch::findOrFail($request->batch_id);
        $student = Student::find($request->student_id);

        $startDate = $request->filled('start_date')
            ? Carbon::parse($request->start_date)
            : ($student && !empty($student->date_of_joining) ? Carbon::parse($student->date_of_joining) : Carbon::today());

        $endDate = $request->filled('end_date')
            ? Carbon::parse($request->end_date)
            : $startDate->copy()->addMonth()->subDay();

        $dueDate = $request->filled('due_date')
            ? Carbon::parse($request->due_date)
            : $startDate->copy()->addDays(5);

        $serialNo = $request->filled('serial_no')
            ? $request->serial_no
            : FeeAutomationService::generateSerialNo((int) $request->student_id);

        $monthlyFee = (float) $request->fee;
        $paidAmountInput = $request->filled('paid_amount') ? (float) $request->paid_amount : 0.0;
        $statusInput = $request->input('payment_status', 'pending');

        $amountDue = $request->filled('amount_due') ? (float) $request->amount_due : $monthlyFee;
        $paidAmount = 0.0;
        $advanceAmount = 0.0;
        $paidAt = null;

        if ($statusInput === 'paid' && $paidAmountInput <= 0) {
            $paidAmount = $monthlyFee;
            $amountDue = 0.0;
            $paidAt = now();
        } elseif ($paidAmountInput > 0) {
            $paidAmount = $paidAmountInput;
            if ($paidAmountInput >= $monthlyFee) {
                $amountDue = 0.0;
                $advanceAmount = $paidAmountInput - $monthlyFee;
                $statusInput = 'paid';
            } else {
                $amountDue = $monthlyFee - $paidAmountInput;
                $statusInput = 'partial';
            }
            $paidAt = now();
        } elseif ($amountDue <= 0 && $monthlyFee > 0) {
            $statusInput = 'paid';
            $paidAmount = $monthlyFee;
            $paidAt = now();
        } elseif ($dueDate->lt(Carbon::today())) {
            $statusInput = 'overdue';
        }

        $fee = Fee::create([
            'serial_no'      => $serialNo,
            'batch_id'       => $batch->id,
            'batch_name'     => $batch->batch_name,
            'student_id'     => $request->student_id,
            'type'           => $request->type,
            'fee'            => $monthlyFee,
            'amount_due'     => $amountDue,
            'paid_amount'    => $paidAmount,
            'advance_amount' => $advanceAmount,
            'payment_status' => $statusInput,
            'start_date'     => $startDate->format('Y-m-d'),
            'end_date'       => $endDate->format('Y-m-d'),
            'due_date'       => $dueDate->format('Y-m-d'),
            'paid_at'        => $paidAt,
            'payment_note'   => $request->payment_note,
        ]);

        // Log initial fee creation & payment activity
        $remarks = "Cycle: {$startDate->format('d M Y')} to {$endDate->format('d M Y')} | Monthly Fee: ₹" . number_format($monthlyFee, 2);
        if ($paidAmount > 0) {
            $remarks .= " | Submitted: ₹" . number_format($paidAmount, 2);
        }
        if ($advanceAmount > 0) {
            $remarks .= " | Advance Balance: ₹" . number_format($advanceAmount, 2);
        }
        if (!empty($request->payment_note)) {
            $remarks .= " | Note: " . trim($request->payment_note);
        }

        FeeHistory::create([
            'fee_id'         => $fee->id,
            'student_id'     => $fee->student_id,
            'action'         => $paidAmount > 0 ? 'Fee Created & Payment Submitted' : 'Monthly Fee Record Created',
            'amount_paid'    => $paidAmount,
            'old_due'        => $monthlyFee,
            'new_due'        => $amountDue,
            'advance_amount' => $advanceAmount,
            'status'         => $statusInput,
            'payment_date'   => $paidAt ?: now(),
            'remarks'        => $remarks,
            'updated_by'     => Auth::id(),
        ]);

        return redirect()
            ->route('fees.index')
            ->with('success', 'Fee added and automated schedule configured successfully.');
    }

    /**
     * Show edit form.
     */
    public function edit($id)
    {
        FeeAutomationService::ensureSchemaExists();

        $fee = Fee::with(['student', 'histories.editor'])->findOrFail($id);
        $batches = Batch::orderBy('batch_name')->get();
        $students = Student::orderBy('name')->get();

        return view('admin.manage-fees.edit', compact('fee', 'batches', 'students'));
    }

    /**
     * Update fee record and log any payment/due/advance changes.
     */
    public function update(Request $request, $id)
    {
        FeeAutomationService::ensureSchemaExists();

        $request->validate([
            'serial_no'      => 'required',
            'batch_id'       => 'required|exists:batches,id',
            'student_id'     => 'required|exists:students,id',
            'type'           => 'required|in:group,individual',
            'fee'            => 'required|numeric|min:0',
            'amount_due'     => 'required|numeric|min:0',
            'paid_amount'    => 'nullable|numeric|min:0',
            'advance_amount' => 'nullable|numeric|min:0',
            'start_date'     => 'required|date',
            'end_date'       => 'required|date|after_or_equal:start_date',
            'due_date'       => 'required|date|after_or_equal:start_date',
            'payment_note'   => 'nullable|string|max:255',
        ]);

        $batch = Batch::findOrFail($request->batch_id);
        $fee = Fee::findOrFail($id);

        $oldDue = (float) $fee->amount_due;
        $oldPaid = (float) ($fee->paid_amount ?? 0);
        $oldAdv = (float) ($fee->advance_amount ?? 0);

        $newDue = (float) $request->amount_due;
        $newPaid = $request->filled('paid_amount') ? (float) $request->paid_amount : ($newDue <= 0 ? (float) $request->fee : $oldPaid);
        $newAdv = $request->filled('advance_amount') ? (float) $request->advance_amount : $oldAdv;

        if ($newPaid > (float) $request->fee && $newAdv == $oldAdv) {
            $newAdv = $newPaid - (float) $request->fee;
            $newDue = 0.0;
        }

        if ($newDue <= 0 && (float) $request->fee > 0) {
            $newStatus = 'paid';
            $paidAt = $fee->paid_at ?: now();
        } elseif (Carbon::parse($request->due_date)->lt(Carbon::today()) && $newDue > 0) {
            $newStatus = 'overdue';
            $paidAt = $fee->paid_at;
        } elseif ($newPaid > 0 && $newDue > 0) {
            $newStatus = 'partial';
            $paidAt = $fee->paid_at ?: now();
        } else {
            $newStatus = 'pending';
            $paidAt = null;
        }

        $fee->update([
            'serial_no'      => $request->serial_no,
            'batch_id'       => $batch->id,
            'batch_name'     => $batch->batch_name,
            'student_id'     => $request->student_id,
            'type'           => $request->type,
            'fee'            => $request->fee,
            'amount_due'     => $newDue,
            'paid_amount'    => $newPaid,
            'advance_amount' => $newAdv,
            'payment_status' => $newStatus,
            'start_date'     => $request->start_date,
            'end_date'       => $request->end_date,
            'due_date'       => $request->due_date,
            'paid_at'        => $paidAt,
            'payment_note'   => $request->payment_note ?? $fee->payment_note,
        ]);

        $datesChanged = ($fee->getOriginal('start_date') != $request->start_date || $fee->getOriginal('end_date') != $request->end_date || $fee->getOriginal('due_date') != $request->due_date);

        // Log activity if financial values, status or dates changed
        if ($oldDue != $newDue || $oldPaid != $newPaid || $oldAdv != $newAdv || $datesChanged) {
            $paidDiff = max(0.0, $newPaid - $oldPaid);
            $remarks = "Due: ₹" . number_format($oldDue, 2) . " → ₹" . number_format($newDue, 2);
            if ($paidDiff > 0) {
                $remarks = "Submitted: ₹" . number_format($paidDiff, 2) . " | " . $remarks;
            }
            if ($newAdv > 0) {
                $remarks .= " | Advance Balance: ₹" . number_format($newAdv, 2);
            }
            if ($datesChanged) {
                $remarks .= " | Cycle Changed: " . Carbon::parse($request->start_date)->format('d M Y') . " to " . Carbon::parse($request->end_date)->format('d M Y') . " (Due: " . Carbon::parse($request->due_date)->format('d M Y') . ")";
            }
            if (!empty($request->payment_note)) {
                $remarks .= " | Note: " . trim($request->payment_note);
            }

            FeeHistory::create([
                'fee_id'         => $fee->id,
                'student_id'     => $fee->student_id,
                'action'         => $datesChanged ? 'Billing Cycle / Fee Updated' : ($newDue <= 0 ? 'Fee Updated (Paid)' : 'Fee Details Updated'),
                'amount_paid'    => $paidDiff,
                'old_due'        => $oldDue,
                'new_due'        => $newDue,
                'advance_amount' => $newAdv,
                'status'         => $newStatus,
                'payment_date'   => now(),
                'remarks'        => $remarks,
                'updated_by'     => Auth::id(),
            ]);
        }

        return redirect()
            ->route('fees.index')
            ->with('success', 'Fee updated & activity logged successfully.');
    }

    /**
     * Delete fee.
     */
    public function destroy($id)
    {
        $fee = Fee::findOrFail($id);
        $fee->delete();

        return redirect()->route('fees.index')
                         ->with('success', 'Fee deleted successfully.');
    }

    /**
     * View single fee record with complete student fee ledger & activity timeline.
     */
    public function show($id, FeeAutomationService $feeAutomation)
    {
        FeeAutomationService::ensureSchemaExists();

        $fee = Fee::with(['student', 'batch'])->findOrFail($id);
        $isStudent = Auth::user()->user_type === 'student';
        if ($isStudent) {
            abort_unless((int) $fee->student?->user_id === (int) Auth::id(), 403, 'Unauthorized Access');
            $studentHistories = collect();
            $allTimePaid = 0.0;
        } else {
            $studentHistories = FeeHistory::with('editor')
                ->where('student_id', $fee->student_id)
                ->orderBy('id', 'desc')
                ->get();

            $allTimePaid = (float) FeeHistory::where('student_id', $fee->student_id)->sum('amount_paid');
            if ($allTimePaid <= 0 && (float) ($fee->paid_amount ?? 0) > 0) {
                $allTimePaid = (float) $fee->paid_amount;
            }
        }

        return view('admin.manage-fees.show', compact('fee', 'studentHistories', 'allTimePaid'));
    }

    /**
     * Export all active students' fee records (with optional filters) to Excel (.xlsx).
     */
    public function exportExcel(Request $request, FeeAutomationService $feeAutomation)
    {
        try {
            $feeAutomation->runDailyAutomation();
        } catch (\Throwable $e) {
            \Log::warning('Fee export auto-sync warning: ' . $e->getMessage());
        }

        $query = Fee::with(['student', 'batch'])
            ->join('students', 'fees.student_id', '=', 'students.id')
            ->where(function ($q) {
                $q->where('students.status', 'active')
                  ->orWhereNull('students.status')
                  ->orWhere('students.status', '');
            })
            ->select('fees.*')
            ->orderBy('students.name', 'ASC')
            ->orderBy('fees.start_date', 'DESC')
            ->orderBy('fees.id', 'DESC');

        $user = Auth::user();
        if ($user->user_type === 'student') {
            $query->where('students.user_id', $user->id);
        } elseif ($user->user_type !== 'admin') {
            $roleId = $user->staffDetail?->role_id;
            $permission = $roleId ? Permission::where('role_id', $roleId)->first() : null;
            if ($permission && $permission->fee_view_all == 1) {
                // View all
            } elseif ($permission && $permission->fee_view == 1) {
                $query->where('students.auth_id', $user->id);
            } else {
                abort(403, 'Unauthorized Access');
            }
        }

        if ($request->filled('batch')) {
            $batchFilter = trim($request->batch);
            $query->where('fees.batch_name', $batchFilter);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('students.name', 'like', "%{$search}%")
                  ->orWhere('students.phone_no', 'like', "%{$search}%")
                  ->orWhere('fees.batch_name', 'like', "%{$search}%");
            });
        }

        $fees = $query->get();

        // Optional status tag filter matching the UI dropdown
        if ($request->filled('status')) {
            $statusFilter = strtoupper(trim($request->status));
            $fees = $fees->filter(function ($fee) use ($statusFilter) {
                $cStatus = $fee->computed_status;
                $isUpcoming = $fee->is_upcoming_cycle;
                $due = (float) $fee->amount_due;
                $adv = (float) ($fee->advance_amount ?? 0);

                return match ($statusFilter) {
                    'OVERDUE'   => $cStatus === 'overdue',
                    'DUE_TODAY' => $cStatus === 'due_today',
                    'UPCOMING'  => ($cStatus === 'upcoming_due' || $isUpcoming),
                    'DUE_ANY'   => $due > 0,
                    'PAID'      => ($fee->fee > 0 && $due <= 0),
                    'ADVANCE'   => $adv > 0,
                    'UNSET'     => $cStatus === 'unset',
                    default     => true,
                };
            })->values();
        }

        $columns = [
            'Sr No.',
            'Invoice Sl. No.',
            'Student Name',
            'Phone Number',
            'Batch Name',
            'Class Type',
            'Monthly Fee Plan (Rs.)',
            'Total Fee To Pay (Rs.)',
            'Total Amount Paid (Rs.)',
            'Remaining Balance Due (Rs.)',
            'Extra Advance Credit (Rs.)',
            'Fee Status',
            'Cycle Start Date',
            'Cycle End Date',
            'Monthly Due Date',
            'Effective Next Payable Date',
            'Last Paid Date',
            'Automated Status Summary',
        ];

        $columnWidths = [
            8,   // Sr No.
            18,  // Invoice Sl. No.
            24,  // Student Name
            16,  // Phone Number
            22,  // Batch Name
            14,  // Class Type
            20,  // Monthly Fee Plan
            20,  // Total Fee To Pay
            20,  // Total Amount Paid
            22,  // Remaining Balance Due
            22,  // Extra Advance Credit
            20,  // Fee Status
            16,  // Cycle Start Date
            16,  // Cycle End Date
            16,  // Monthly Due Date
            22,  // Effective Next Payable Date
            20,  // Last Paid Date
            55,  // Automated Status Summary
        ];

        $rows = [];
        $sumMonthly = 0.0;
        $sumToPay   = 0.0;
        $sumPaid    = 0.0;
        $sumDue     = 0.0;
        $sumAdvance = 0.0;

        foreach ($fees as $idx => $fee) {
            $monthlyFee = (float) $fee->fee;
            $toPay      = (float) $fee->total_cycle_payable;
            $paid       = (float) ($fee->paid_amount ?? 0);
            $due        = (float) $fee->amount_due;
            $adv        = (float) ($fee->advance_amount ?? 0);

            $sumMonthly += $monthlyFee;
            $sumToPay   += $toPay;
            $sumPaid    += $paid;
            $sumDue     += $due;
            $sumAdvance += $adv;

            $cStatus = $fee->computed_status;
            $statusLabel = match ($cStatus) {
                'overdue'      => 'Overdue (' . $fee->unpaid_months_count . 'm)',
                'due_today'    => 'Due Today',
                'upcoming_due' => 'Upcoming Due',
                'partial'      => 'Partially Paid',
                'advance'      => 'Paid + Advance (' . $fee->advance_months_count . 'm)',
                'paid'         => 'Fully Paid',
                'unset'        => 'Fee Not Set',
                default        => 'Pending',
            };

            $rows[] = [
                $idx + 1,
                $fee->serial_no ?? '—',
                $fee->student->name ?? '—',
                $fee->student->phone_no ?? '—',
                $fee->batch_name ?: ($fee->batch->batch_name ?? 'Unassigned'),
                ucfirst($fee->type ?? 'Group'),
                number_format($monthlyFee, 2, '.', ''),
                number_format($toPay, 2, '.', ''),
                number_format($paid, 2, '.', ''),
                number_format($due, 2, '.', ''),
                number_format($adv, 2, '.', ''),
                $statusLabel,
                !empty($fee->start_date) ? Carbon::parse($fee->start_date)->format('d M Y') : '—',
                !empty($fee->end_date) ? Carbon::parse($fee->end_date)->format('d M Y') : '—',
                !empty($fee->due_date) ? Carbon::parse($fee->due_date)->format('d M Y') : '—',
                !empty($fee->effective_next_payable_date) ? Carbon::parse($fee->effective_next_payable_date)->format('d M Y') : '—',
                $fee->paid_at ? $fee->paid_at->format('d M Y, h:i A') : '—',
                $fee->system_explanation,
            ];
        }

        // Append Totals Summary Row
        if (!empty($rows)) {
            $rows[] = [
                '',
                'TOTAL SUMMARY',
                count($fees) . ' Active Student(s)',
                '',
                '',
                '',
                number_format($sumMonthly, 2, '.', ''),
                number_format($sumToPay, 2, '.', ''),
                number_format($sumPaid, 2, '.', ''),
                number_format($sumDue, 2, '.', ''),
                number_format($sumAdvance, 2, '.', ''),
                '',
                '',
                '',
                '',
                '',
                '',
                '',
            ];
        }

        $filename = 'Student_Fees_Report_' . date('Y-m-d_His') . '.xlsx';

        return \App\Services\SimpleXlsxExporter::download(
            $filename,
            $columns,
            $columnWidths,
            $rows,
            'Student Fees Report'
        );
    }

    /**
     * Export a single student's complete fee statement & step-by-step passbook history to Excel (.xlsx).
     */
    public function exportSingleExcel($id)
    {
        FeeAutomationService::ensureSchemaExists();

        $fee = Fee::with(['student', 'batch'])->findOrFail($id);
        abort_unless(Auth::user()->user_type !== 'student', 403, 'Unauthorized Access');

        $chronological = FeeHistory::with('editor')
            ->where('student_id', $fee->student_id)
            ->orderBy('id', 'asc')
            ->get();

        $runningPaidInCycle = 0.0;
        $enriched = [];

        foreach ($chronological as $item) {
            if (str_contains(strtolower($item->action ?? ''), 'marked') && (float) $item->amount_paid <= 0 && (float) $item->new_due > 0) {
                $runningPaidInCycle = 0.0;
            } elseif (str_contains(strtolower($item->action ?? ''), 'renewal')) {
                $runningPaidInCycle = 0.0;
            }

            $paidBefore = $runningPaidInCycle;
            $paidNow = (float) $item->amount_paid;
            $runningPaidInCycle += $paidNow;

            $dueAfter = (float) $item->new_due;
            $advAfter = (float) $item->advance_amount;
            $paidTowardBill = max(0.0, $runningPaidInCycle - $advAfter);
            $totalBillAtEntry = max((float) $fee->fee, $paidTowardBill + $dueAfter, (float) $item->old_due + $paidBefore);

            $enriched[] = [
                'date'             => $item->payment_date ? $item->payment_date->format('d M Y, h:i A') : ($item->created_at?->format('d M Y, h:i A') ?? '—'),
                'action'           => $item->action ?? 'Updated',
                'status'           => strtoupper($item->status ?? 'UPDATED'),
                'total_to_pay'     => $totalBillAtEntry,
                'paid_before'      => $paidBefore,
                'paid_now'         => $paidNow,
                'total_paid_sofar' => $runningPaidInCycle,
                'remaining_due'    => $dueAfter,
                'advance_balance'  => $advAfter,
                'updated_by'       => $item->editor?->name ?? 'System Auto (12:00 AM)',
                'remarks'          => $item->remarks ?? '',
            ];
        }

        $entriesNewestFirst = array_reverse($enriched);

        $columns = [
            'Sr No.',
            'Date & Time',
            'Student Name',
            'Batch Name',
            'Event / Action',
            'Status',
            'Total Fee To Pay (Rs.)',
            'Previously Paid (Rs.)',
            'Amount Paid Now (Rs.)',
            'Total Paid So Far (Rs.)',
            'Remaining Balance Due (Rs.)',
            'Advance Credit (Rs.)',
            'Updated By',
            'Details / Remarks',
        ];

        $columnWidths = [
            8,   // Sr No.
            22,  // Date & Time
            22,  // Student Name
            20,  // Batch Name
            26,  // Event / Action
            14,  // Status
            20,  // Total Fee To Pay
            20,  // Previously Paid
            20,  // Amount Paid Now
            20,  // Total Paid So Far
            22,  // Remaining Balance Due
            20,  // Advance Credit
            22,  // Updated By
            55,  // Details / Remarks
        ];

        $studentName = $fee->student->name ?? 'Student';
        $batchName = $fee->batch_name ?: ($fee->batch->batch_name ?? 'Unassigned');

        $rows = [];
        foreach ($entriesNewestFirst as $idx => $entry) {
            $rows[] = [
                $idx + 1,
                $entry['date'],
                $studentName,
                $batchName,
                $entry['action'],
                $entry['status'],
                number_format($entry['total_to_pay'], 2, '.', ''),
                number_format($entry['paid_before'], 2, '.', ''),
                number_format($entry['paid_now'], 2, '.', ''),
                number_format($entry['total_paid_sofar'], 2, '.', ''),
                number_format($entry['remaining_due'], 2, '.', ''),
                number_format($entry['advance_balance'], 2, '.', ''),
                $entry['updated_by'],
                $entry['remarks'],
            ];
        }

        // Add Current Cycle Summary Footer Row
        $rows[] = [
            '',
            'CURRENT CYCLE SUMMARY',
            $studentName,
            $batchName,
            'Current Cycle Snapshot',
            strtoupper($fee->computed_status),
            number_format((float) $fee->total_cycle_payable, 2, '.', ''),
            '—',
            number_format((float) ($fee->paid_amount ?? 0), 2, '.', ''),
            number_format((float) ($fee->paid_amount ?? 0), 2, '.', ''),
            number_format((float) $fee->amount_due, 2, '.', ''),
            number_format((float) ($fee->advance_amount ?? 0), 2, '.', ''),
            '',
            $fee->system_explanation,
        ];

        $safeStudentSlug = preg_replace('/[^A-Za-z0-9_-]/', '_', $studentName);
        $filename = "Fee_Passbook_{$safeStudentSlug}_" . date('Y-m-d_His') . '.xlsx';

        return \App\Services\SimpleXlsxExporter::download(
            $filename,
            $columns,
            $columnWidths,
            $rows,
            'Student Fee Passbook'
        );
    }
}
