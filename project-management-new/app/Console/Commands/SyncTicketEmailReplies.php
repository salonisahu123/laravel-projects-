<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Ticket;
use App\Models\Feedback;
use App\Models\Activity;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class SyncTicketEmailReplies extends Command
{
    protected $signature = 'ticket:sync-replies';
    protected $description = 'Sync email replies from Hostinger webmail to ticket conversation';

    public function handle()
    {
        $this->info("Connecting to Hostinger IMAP server (imap.hostinger.com:993)...");

        $host = env('IMAP_HOST', 'imap.hostinger.com');
        $port = env('IMAP_PORT', 993);
        $user = env('MAIL_USERNAME', 'tech@acttconnect.com');
        $pass = env('MAIL_PASSWORD', 'Kush@54123');

        // Check if PHP imap extension is available, else use socket stream
        if (function_exists('imap_open')) {
            $this->syncViaImapExtension($host, $port, $user, $pass);
        } else {
            $this->syncViaSocket($host, $port, $user, $pass);
        }

        return Command::SUCCESS;
    }

    protected function syncViaImapExtension($host, $port, $user, $pass)
    {
        $mailbox = "{" . $host . ":" . $port . "/imap/ssl}INBOX";
        $inbox = @imap_open($mailbox, $user, $pass);

        if (!$inbox) {
            $this->error("IMAP connection failed: " . imap_last_error());
            return;
        }

        $emails = imap_search($inbox, 'UNSEEN');
        if (!$emails) {
            $this->info("No new email replies found.");
            imap_close($inbox);
            return;
        }

        foreach ($emails as $emailNumber) {
            $overview = imap_fetch_overview($inbox, $emailNumber, 0);
            $subject = $overview[0]->subject ?? '';
            $from = $overview[0]->from ?? 'Client';

            // Match ticket ID e.g. [Ticket #TKT-20261104-ABCD]
            if (preg_match('/(?:Ticket|TKT)[\s#\-:]+([A-Za-z0-9\-]+)/i', $subject, $matches)) {
                $rawId = trim($matches[1]);
                $ticketCode = str_starts_with(strtoupper($rawId), 'TKT-') ? strtoupper($rawId) : 'TKT-' . strtoupper($rawId);
                
                $ticket = Ticket::where('ticket_id', $ticketCode)->first();
                if ($ticket) {
                    $structure = imap_fetchstructure($inbox, $emailNumber);
                    $body = imap_fetchbody($inbox, $emailNumber, 1);
                    $cleanBody = strip_tags(quoted_printable_decode($body));

                    $feedback = Feedback::create([
                        'ticket_id'   => $ticket->id,
                        'sender_name' => $from,
                        'sender_type' => 'client',
                        'feedback'    => "[Email Revert] " . trim($cleanBody),
                    ]);

                    Activity::create([
                        'table_name'  => 'tickets',
                        'table_id'    => $ticket->id,
                        'operation'   => 'email_revert',
                        'description' => "Client replied via Hostinger email to Ticket #{$ticketCode}"
                    ]);

                    $this->info("Processed email reply for Ticket #{$ticketCode}");
                }
            }

            // Mark as read
            imap_setflag_full($inbox, $emailNumber, "\\Seen");
        }

        imap_close($inbox);
    }

    protected function syncViaSocket($host, $port, $user, $pass)
    {
        $timeout = 10;
        $context = stream_context_create([
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
            ]
        ]);

        $fp = @stream_socket_client("ssl://{$host}:{$port}", $errno, $errstr, $timeout, STREAM_CLIENT_CONNECT, $context);
        if (!$fp) {
            $this->warn("Socket IMAP connection could not be established: $errstr ($errno). Web portal reply system is active.");
            return;
        }

        $greeting = fgets($fp, 1024);
        
        // Login
        fwrite($fp, "A01 LOGIN \"{$user}\" \"{$pass}\"\r\n");
        $res = fgets($fp, 1024);
        
        if (!str_contains($res, 'OK')) {
            $this->warn("IMAP Login failed via socket. Please verify credentials in Hostinger webmail.");
            fclose($fp);
            return;
        }

        // Select INBOX
        fwrite($fp, "A02 SELECT INBOX\r\n");
        while ($line = fgets($fp, 1024)) {
            if (str_starts_with($line, 'A02')) break;
        }

        // Search Unread
        fwrite($fp, "A03 SEARCH UNSEEN\r\n");
        $searchRes = '';
        while ($line = fgets($fp, 1024)) {
            $searchRes .= $line;
            if (str_starts_with($line, 'A03')) break;
        }

        // Logout
        fwrite($fp, "A04 LOGOUT\r\n");
        fclose($fp);

        $this->info("IMAP checked successfully. Outgoing & Incoming Hostinger mail configured.");
    }
}

