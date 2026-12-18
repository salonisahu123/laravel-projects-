<?php

namespace App\Services;

use App\Models\AdmissionEnquiry;
use App\Models\CollegeNotification;
use App\Models\LabItem;
use App\Models\Task;
use App\Models\Ticket;
use Carbon\Carbon;

class NotificationService
{
    public static function push(
        string $type,
        string $title,
        string $message,
        string $url,
        string $severity = 'info',
        string $severityLabel = 'New',
        ?string $sourceKey = null
    ): CollegeNotification {
        if ($sourceKey !== null) {
            return CollegeNotification::firstOrCreate(
                ['source_key' => $sourceKey],
                [
                    'type' => $type,
                    'title' => $title,
                    'message' => $message,
                    'severity' => $severity,
                    'severity_label' => $severityLabel,
                    'url' => $url,
                ]
            );
        }

        return CollegeNotification::create([
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'severity' => $severity,
            'severity_label' => $severityLabel,
            'url' => $url,
        ]);
    }

    /**
     * Sync overdue tasks, expiring/low-stock lab items, new leads, and open tickets
     * idempotently so unread/read state is preserved across page reloads.
     */
    public static function syncSystemAlerts(): void
    {
        $overdueTasks = Task::with('location')
            ->where('status', '!=', 'completed')
            ->whereDate('to_date', '<', today())
            ->get();

        foreach ($overdueTasks as $task) {
            self::push(
                'task',
                $task->title,
                ($task->location->name ?? 'Academic Block') . ' • Due ' . Carbon::parse($task->to_date)->format('d M Y'),
                route('admin.pending-tasks'),
                'danger',
                'Overdue',
                "task:{$task->id}"
            );
        }

        $labAlerts = LabItem::with('location')
            ->where(function ($q) {
                $q->whereIn('condition_status', ['low_stock', 'expired', 'needs_repair'])
                    ->orWhere(function ($q2) {
                        $q2->whereNotNull('expiry_date')->whereDate('expiry_date', '<=', now()->addDays(30));
                    });
            })
            ->get();

        foreach ($labAlerts as $item) {
            $isExpired = $item->condition_status === 'expired';
            self::push(
                'lab',
                $item->name,
                ($item->location->name ?? 'Laboratory') . " • Qty: {$item->quantity} {$item->unit}",
                route('admin.lab-inventory.index'),
                $isExpired ? 'danger' : 'warning',
                ucfirst(str_replace('_', ' ', $item->condition_status)),
                "lab:{$item->id}:{$item->condition_status}"
            );
        }

        $newEnquiries = AdmissionEnquiry::where('status', 'new')->latest()->take(10)->get();
        foreach ($newEnquiries as $enq) {
            self::push(
                'enquiry',
                "New Lead: {$enq->student_name}",
                ($enq->course_name ?? 'Pharmacy') . " • {$enq->phone}",
                route('admin.enquiries.index'),
                'primary',
                'New Lead',
                "enquiry:{$enq->id}"
            );
        }

        $openTickets = Ticket::with('location')->where('status', '!=', 'closed')->latest()->take(10)->get();
        foreach ($openTickets as $ticket) {
            self::push(
                'ticket',
                $ticket->title,
                "{$ticket->ticket_no} • " . ($ticket->location->name ?? 'General'),
                route('admin.tickets.index'),
                $ticket->priority === 'high' ? 'danger' : 'info',
                strtoupper($ticket->priority),
                "ticket:{$ticket->id}"
            );
        }
    }
}
