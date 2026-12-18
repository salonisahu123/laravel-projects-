<?php

namespace App\Services;

use App\Models\Ticket;
use App\Models\Feedback;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class TicketMailService
{
    /**
     * Send immediate auto-acknowledgement email to client when a ticket is raised.
     */
    public static function sendTicketRaisedEmail(Ticket $ticket): bool
    {
        if (empty($ticket->email)) {
            return false;
        }

        try {
            $trackUrl = route('public.ticket.view', [
                'ticket_id' => $ticket->ticket_id,
                'token'     => $ticket->access_token
            ]);

            $data = [
                'ticket'   => $ticket,
                'trackUrl' => $trackUrl,
            ];

            $subject = "[Ticket #{$ticket->ticket_id}] Technical Query Received - ACT T CONNECT Support";

            Mail::send('Mail.ticket_raised_client', $data, function ($message) use ($ticket, $subject) {
                $message->to($ticket->email, $ticket->client_name ?? $ticket->name ?? 'Valued Client')
                        ->replyTo('tech@acttconnect.com', 'ACT T CONNECT Tech Support')
                        ->subject($subject);
            });

            Log::info("Ticket acknowledgement email sent to {$ticket->email} for Ticket #{$ticket->ticket_id}");
            return true;
        } catch (\Throwable $e) {
            Log::error("Failed to send ticket acknowledgement email: " . $e->getMessage(), [
                'ticket_id' => $ticket->ticket_id,
                'trace'     => $e->getTraceAsString(),
            ]);
            return false;
        }
    }

    /**
     * Send status update email to client.
     */
    public static function sendStatusUpdateEmail(Ticket $ticket, string $newStatus, ?string $remark = null): bool
    {
        if (empty($ticket->email)) {
            return false;
        }

        try {
            $trackUrl = route('public.ticket.view', [
                'ticket_id' => $ticket->ticket_id,
                'token'     => $ticket->access_token
            ]);

            $data = [
                'ticket'    => $ticket,
                'newStatus' => $newStatus,
                'remark'    => $remark,
                'trackUrl'  => $trackUrl,
            ];

            $statusText = ucfirst(str_replace('_', ' ', $newStatus));
            $subject = "[Ticket #{$ticket->ticket_id}] Status Update: {$statusText} - ACT T CONNECT";

            Mail::send('Mail.ticket_status_updated', $data, function ($message) use ($ticket, $subject) {
                $message->to($ticket->email, $ticket->client_name ?? $ticket->name ?? 'Valued Client')
                        ->replyTo('tech@acttconnect.com', 'ACT T CONNECT Tech Support')
                        ->subject($subject);
            });

            Log::info("Ticket status update email ({$newStatus}) sent to {$ticket->email} for Ticket #{$ticket->ticket_id}");
            return true;
        } catch (\Throwable $e) {
            Log::error("Failed to send ticket status email: " . $e->getMessage(), [
                'ticket_id' => $ticket->ticket_id,
            ]);
            return false;
        }
    }

    /**
     * Send staff email reply directly to the client.
     */
    public static function sendStaffReplyEmail(Ticket $ticket, string $replyMessage, ?string $subject = null, ?string $attachmentFileName = null, ?string $staffName = null): bool
    {
        if (empty($ticket->email)) {
            return false;
        }

        try {
            $trackUrl = route('public.ticket.view', [
                'ticket_id' => $ticket->ticket_id,
                'token'     => $ticket->access_token
            ]);

            $data = [
                'ticket'        => $ticket,
                'replyMessage'  => $replyMessage,
                'trackUrl'      => $trackUrl,
                'staffName'     => $staffName ?? auth()->user()->name ?? 'ACT T CONNECT Support Engineer',
                'hasAttachment' => !empty($attachmentFileName),
            ];

            $finalSubject = $subject ?: "[Ticket #{$ticket->ticket_id}] Re: {$ticket->subject}";

            Mail::send('Mail.ticket_reply_client', $data, function ($message) use ($ticket, $finalSubject, $attachmentFileName) {
                $message->to($ticket->email, $ticket->client_name ?? $ticket->name ?? 'Valued Client')
                        ->replyTo('tech@acttconnect.com', 'ACT T CONNECT Tech Support')
                        ->subject($finalSubject);

                if (!empty($attachmentFileName)) {
                    $filePath = public_path('uploads/tickets/' . $attachmentFileName);
                    if (file_exists($filePath)) {
                        $message->attach($filePath);
                    }
                }
            });

            Log::info("Staff email reply sent to client {$ticket->email} on Ticket #{$ticket->ticket_id}");
            return true;
        } catch (\Throwable $e) {
            Log::error("Failed to send staff email reply to client: " . $e->getMessage(), [
                'ticket_id' => $ticket->ticket_id,
                'trace'     => $e->getTraceAsString(),
            ]);
            return false;
        }
    }

    /**
     * Send assignment notification email to the assigned employee.
     */
    public static function sendTicketAssignedEmail(Ticket $ticket, \App\Models\User $staff, ?string $assignedByName = null): bool
    {
        if (empty($staff->email)) {
            return false;
        }

        try {
            $ticketUrl = route('ticket.show', $ticket->id);

            $data = [
                'ticket'     => $ticket,
                'staff'      => $staff,
                'ticketUrl'  => $ticketUrl,
                'assignedBy' => $assignedByName ?? (auth()->user()->name ?? 'Administrator'),
            ];

            $subject = "[New Ticket Assigned] #{$ticket->ticket_id} - {$ticket->subject}";

            Mail::send('Mail.ticket_assigned_employee', $data, function ($message) use ($staff, $subject) {
                $message->to($staff->email, $staff->name)
                        ->replyTo('tech@acttconnect.com', 'ACT T CONNECT Tech Support')
                        ->subject($subject);
            });

            Log::info("Ticket assignment email sent to employee {$staff->email} for Ticket #{$ticket->ticket_id}");
            return true;
        } catch (\Throwable $e) {
            Log::error("Failed to send ticket assignment email to employee: " . $e->getMessage(), [
                'ticket_id' => $ticket->ticket_id,
                'staff_id'  => $staff->id,
                'trace'     => $e->getTraceAsString(),
            ]);
            return false;
        }
    }
}
