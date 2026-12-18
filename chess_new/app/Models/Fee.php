<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Fee extends Model
{
    protected $fillable = [
        'serial_no',
        'batch_id',
        'batch_name',
        'student_id',
        'type',
        'fee',
        'amount_due',
        'paid_amount',
        'advance_amount',
        'payment_status',
        'start_date',
        'end_date',
        'due_date',
        'paid_at',
        'payment_note',
    ];

    protected $casts = [
        'paid_at'        => 'datetime',
        'fee'            => 'float',
        'amount_due'     => 'float',
        'paid_amount'    => 'float',
        'advance_amount' => 'float',
    ];

    public function batch()
    {
        return $this->belongsTo(Batch::class, 'batch_id');
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function histories()
    {
        return $this->hasMany(FeeHistory::class, 'fee_id')->orderBy('id', 'desc');
    }

    /**
     * Total payable bill for the current cycle (includes monthly fee + any carried-over arrears).
     */
    public function getTotalCyclePayableAttribute(): float
    {
        $base = (float) $this->fee;
        $due  = (float) $this->amount_due;
        $paid = (float) ($this->paid_amount ?? 0);
        $adv  = (float) ($this->advance_amount ?? 0);

        if ($base <= 0 && $due <= 0 && $paid <= 0) {
            return 0.0;
        }

        $paidTowardBill = max(0.0, $paid - $adv);
        return max($base, $paidTowardBill + $due);
    }

    /**
     * Amount paid specifically toward the current cycle's bill (excluding extra advance saved for future months).
     */
    public function getPaidTowardCycleAttribute(): float
    {
        $paid = (float) ($this->paid_amount ?? 0);
        $adv  = (float) ($this->advance_amount ?? 0);

        return max(0.0, $paid - $adv);
    }

    /**
     * Number of unpaid months represented by amount_due (e.g. 1, 2, 3 months).
     */
    public function getUnpaidMonthsCountAttribute(): float
    {
        $base = (float) $this->fee;
        $due  = (float) $this->amount_due;
        if ($base <= 0 || $due <= 0) {
            return 0.0;
        }

        return round($due / $base, 1);
    }

    /**
     * Number of upcoming months covered by advance_amount (e.g. 1, 2, 3 months).
     */
    public function getAdvanceMonthsCountAttribute(): float
    {
        $base = (float) $this->fee;
        $adv  = (float) ($this->advance_amount ?? 0);
        if ($base <= 0 || $adv <= 0) {
            return 0.0;
        }

        return round($adv / $base, 1);
    }

    /**
     * Determine real-time fee status category for UI highlighting & filters.
     */
    public function getComputedStatusAttribute(): string
    {
        $today = Carbon::today();
        $base = (float) $this->fee;
        $due  = (float) $this->amount_due;
        $adv  = (float) ($this->advance_amount ?? 0);

        if ($base <= 0 && $due <= 0 && (float) ($this->paid_amount ?? 0) <= 0 && $adv <= 0) {
            return 'unset';
        }

        if ($due <= 0) {
            return $adv > 0 ? 'advance' : 'paid';
        }

        if (!empty($this->due_date)) {
            $dueDate = Carbon::parse($this->due_date)->startOfDay();
            if ($dueDate->lt($today)) {
                return 'overdue';
            }
            if ($dueDate->equalTo($today)) {
                return 'due_today';
            }
            if ($dueDate->lte($today->copy()->addDays(7))) {
                return 'upcoming_due';
            }
        }

        if ((float) ($this->paid_amount ?? 0) > 0) {
            return 'partial';
        }

        return 'pending';
    }

    /**
     * Check if the next monthly fee cycle date (end_date + 1 day) is within the next 7 days.
     */
    public function getIsUpcomingCycleAttribute(): bool
    {
        if (empty($this->end_date)) {
            return false;
        }

        $today = Carbon::today();
        $endDate = Carbon::parse($this->end_date)->startOfDay();

        return $endDate->gte($today) && $endDate->lte($today->copy()->addDays(7));
    }

    /**
     * Next monthly fee start date (1 day after current end_date).
     */
    public function getNextFeeDateAttribute(): ?string
    {
        if (empty($this->end_date)) {
            return null;
        }

        return Carbon::parse($this->end_date)->addDay()->format('Y-m-d');
    }

    /**
     * Effective date when student will next need to pay (accounts for full months of advance credit).
     */
    public function getEffectiveNextPayableDateAttribute(): ?string
    {
        if (empty($this->end_date)) {
            return null;
        }

        $nextCycleStart = Carbon::parse($this->end_date)->addDay();
        $fullAdvanceMonths = (int) floor($this->advance_months_count);

        if ($fullAdvanceMonths > 0) {
            $nextCycleStart->addMonths($fullAdvanceMonths);
        }

        return $nextCycleStart->format('Y-m-d');
    }

    /**
     * Human-readable automated explanation for this student's fee record.
     */
    public function getSystemExplanationAttribute(): string
    {
        $today = Carbon::today();
        $base  = (float) $this->fee;
        $totalPayable = $this->total_cycle_payable;
        $due   = (float) $this->amount_due;
        $paid  = (float) ($this->paid_amount ?? 0);
        $adv   = (float) ($this->advance_amount ?? 0);

        if ($base <= 0 && $due <= 0 && $paid <= 0 && $adv <= 0) {
            return 'Active student auto-listed. Enter Monthly Fee (₹) in the row to start tracking.';
        }

        $dueDateStr = !empty($this->due_date) ? Carbon::parse($this->due_date)->format('d M Y') : '—';
        $nextFeeStr = !empty($this->next_fee_date) ? Carbon::parse($this->next_fee_date)->format('d M Y') : '—';
        $effectiveNextStr = !empty($this->effective_next_payable_date)
            ? Carbon::parse($this->effective_next_payable_date)->format('d M Y')
            : $nextFeeStr;

        $unpaidMonths = $this->unpaid_months_count;
        $advMonths    = $this->advance_months_count;

        // Case 1: Fully paid + Advance balance
        if ($due <= 0 && $adv > 0) {
            $monthsText = $advMonths >= 1
                ? "Covers next {$advMonths} month(s) until {$effectiveNextStr}"
                : "Will auto-deduct on {$nextFeeStr}";
            return "Total Payable ₹" . number_format($totalPayable, 2) . " is Paid + ₹" . number_format($adv, 2) . " Advance Credit ({$monthsText}).";
        }

        // Case 2: Fully paid (no advance)
        if ($due <= 0) {
            $paidOn = $this->paid_at ? $this->paid_at->format('d M Y') : 'this cycle';
            return "Total Payable ₹" . number_format($totalPayable, 2) . " is fully Paid (on {$paidOn}). Remaining Due: ₹0.00. Next cycle starts {$nextFeeStr}.";
        }

        // Case 3: Unpaid / Due exists
        $monthsBadge = $unpaidMonths > 1.05
            ? "{$unpaidMonths} Months Bill"
            : "1 Month Bill";

        $status = $this->computed_status;

        if ($status === 'overdue') {
            $daysLate = !empty($this->due_date)
                ? Carbon::parse($this->due_date)->startOfDay()->diffInDays($today)
                : 0;
            return "Total To Pay: ₹" . number_format($totalPayable, 2) . " ({$monthsBadge}) | Paid So Far: ₹" . number_format($paid, 2) . " | Remaining Overdue: ₹" . number_format($due, 2) . " ({$daysLate} day(s) past {$dueDateStr}).";
        }

        if ($status === 'due_today') {
            return "Due Today ({$dueDateStr})! Total To Pay: ₹" . number_format($totalPayable, 2) . " | Paid So Far: ₹" . number_format($paid, 2) . " | Remaining Due: ₹" . number_format($due, 2) . ".";
        }

        if ($status === 'partial') {
            return "Total To Pay: ₹" . number_format($totalPayable, 2) . " | Paid So Far: ₹" . number_format($paid, 2) . " | Remaining Balance Due: ₹" . number_format($due, 2) . " (Due by {$dueDateStr}).";
        }

        return "Total To Pay: ₹" . number_format($totalPayable, 2) . " ({$monthsBadge}) | Paid: ₹" . number_format($paid, 2) . " | Remaining Due: ₹" . number_format($due, 2) . " (Due Date: {$dueDateStr}).";
    }
}
