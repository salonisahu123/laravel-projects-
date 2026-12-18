<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Feedback;
use App\Models\Project;
use App\Models\Ticket;
use App\Services\TicketMailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PublicTicketController extends Controller
{
    /**
     * Display the official Acttconnect public landing page.
     */
    public function landing()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        $projects = Project::select('id', 'project_name')
            ->whereNotNull('project_name')
            ->orderBy('project_name')
            ->get();

        return view('landing', compact('projects'));
    }

    /**
     * Submit ticket from landing page without client login.
     */
    public function submitTicket(Request $request)
    {
        $request->validate([
            'client_name'  => 'required|string|max:150',
            'email'        => 'required|email|max:190',
            'mobile_no'    => 'required|string|max:25',
            'project_name' => 'required|string|max:190',
            'priority'     => 'required|in:low,average,high,Low,Average,High,normal,Normal',
            'subject'      => 'required|string|max:255',
            'description'  => 'required|string',
            'file'         => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx,zip|max:10240',
        ]);

        $ticketCode = 'TKT-' . date('Ymd') . '-' . strtoupper(Str::random(5));
        $accessToken = Str::random(32);

        $ticket = new Ticket();
        $ticket->ticket_id = $ticketCode;
        $ticket->subject = $request->subject;
        $ticket->description = $request->description;
        $ticket->email = $request->email;
        $ticket->mobile_no = $request->mobile_no;
        $ticket->priority = strtolower($request->priority);
        $ticket->status = 'pending';

        if (Schema::hasColumn('tickets', 'client_name')) {
            $ticket->client_name = $request->client_name;
        }
        if (Schema::hasColumn('tickets', 'project_name')) {
            $ticket->project_name = $request->project_name;
        }
        if (Schema::hasColumn('tickets', 'access_token')) {
            $ticket->access_token = $accessToken;
        }

        // Match existing project if exists
        $matchedProject = Project::where('project_name', 'like', '%' . trim($request->project_name) . '%')->first();
        if ($matchedProject) {
            $ticket->project_id = $matchedProject->id;
        }

        // Defensive creator columns
        if (Schema::hasColumn('tickets', 'ticket_creater_id')) {
            $ticket->ticket_creater_id = null;
        }
        if (Schema::hasColumn('tickets', 'ticket_creator_id')) {
            $ticket->ticket_creator_id = null;
        }
        if (Schema::hasColumn('tickets', 'auth_id')) {
            $ticket->auth_id = null;
        }

        // File upload
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $uploadDir = public_path('uploads/tickets');
            if (!File::exists($uploadDir)) {
                File::makeDirectory($uploadDir, 0755, true);
            }
            $fileName = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $fileName);
            $ticket->file = $fileName;
        }

        $ticket->save();

        // Initial feedback log (channel: email)
        $fbData = [
            'ticket_id' => $ticket->id,
            'feedback'  => $ticket->description,
        ];
        if (Schema::hasColumn('ticket_feedbacks', 'sender_name')) {
            $fbData['sender_name'] = $request->client_name;
        }
        if (Schema::hasColumn('ticket_feedbacks', 'sender_type')) {
            $fbData['sender_type'] = 'client';
        }
        if (Schema::hasColumn('ticket_feedbacks', 'channel')) {
            $fbData['channel'] = 'email';
        }
        if ($ticket->file && Schema::hasColumn('ticket_feedbacks', 'attachment')) {
            $fbData['attachment'] = $ticket->file;
        }
        Feedback::create($fbData);

        // Audit Activity
        Activity::create([
            'table_name'  => 'tickets',
            'table_id'    => $ticket->id,
            'operation'   => 'create',
            'description' => "Public ticket raised by client: {$request->client_name} ({$ticket->email}) for project {$request->project_name}",
        ]);

        // Send Auto-Generated Acknowledgement Email to Client via Hostinger SMTP
        TicketMailService::sendTicketRaisedEmail($ticket);

        if ($request->ajax()) {
            return response()->json([
                'success'   => true,
                'ticket_id' => $ticketCode,
                'track_url' => route('public.ticket.view', ['ticket_id' => $ticketCode, 'token' => $accessToken]),
                'message'   => 'Your support ticket has been submitted successfully! A confirmation email has been dispatched.'
            ]);
        }

        return redirect()->route('public.ticket.view', [
            'ticket_id' => $ticketCode,
            'token'     => $accessToken
        ])->with('success', 'Your support ticket has been submitted successfully! A confirmation email has been dispatched to your email.');
    }

    /**
     * Search ticket from landing page by Ticket ID & Email.
     */
    public function searchTicket(Request $request)
    {
        $request->validate([
            'ticket_id' => 'required|string',
            'email'     => 'required|email',
        ]);

        $ticketId = trim(strtoupper($request->ticket_id));
        if (!str_starts_with($ticketId, 'TKT-')) {
            $ticketId = 'TKT-' . $ticketId;
        }

        $ticket = Ticket::where('ticket_id', $ticketId)
            ->where('email', trim($request->email))
            ->first();

        if (!$ticket) {
            return back()->withErrors([
                'search_error' => 'No support ticket found matching the provided Ticket ID and Email. Please check your credentials.'
            ])->withInput();
        }

        return redirect()->route('public.ticket.view', [
            'ticket_id' => $ticket->ticket_id,
            'token'     => $ticket->access_token
        ]);
    }

    /**
     * Public page to view ticket status, live timeline, and client email conversation.
     * Note: Internal employee WhatsApp chats are excluded from here.
     */
    public function trackTicket(Request $request, $ticket_id)
    {
        $ticket = Ticket::where('ticket_id', $ticket_id)->firstOrFail();

        // Verify access: either token matches, or email matches, or user is authenticated
        $token = $request->query('token');
        $email = $request->query('email');

        if (!auth()->check()) {
            if ($ticket->access_token && $token !== $ticket->access_token && strtolower((string)$email) !== strtolower((string)$ticket->email)) {
                abort(403, 'Unauthorized access to this ticket. Please check your verification link or email.');
            }
        }

        // STRICT PRIVACY: Only show 'email' channel messages or legacy messages to the client. Never 'internal'.
        $feedbacks = Feedback::where('ticket_id', $ticket->id)
            ->where(function ($q) {
                $q->where('channel', 'email')
                  ->orWhereNull('channel');
            })
            ->with('auth')
            ->oldest()
            ->get();

        return view('ticket.public_view', compact('ticket', 'feedbacks', 'token'));
    }

    /**
     * Client reply / file upload on public ticket view.
     */
    public function replyTicket(Request $request, $ticket_id)
    {
        $ticket = Ticket::where('ticket_id', $ticket_id)->firstOrFail();

        // Security check
        $token = $request->input('token') ?? $request->query('token');
        if (!auth()->check() && $ticket->access_token && $token !== $ticket->access_token) {
            abort(403, 'Unauthorized.');
        }

        $request->validate([
            'feedback'   => 'required|string',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx,zip|max:10240',
        ]);

        $fileName = null;
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $uploadDir = public_path('uploads/tickets');
            if (!File::exists($uploadDir)) {
                File::makeDirectory($uploadDir, 0755, true);
            }
            $fileName = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $fileName);
        }

        $fbData = [
            'ticket_id' => $ticket->id,
            'feedback'  => $request->feedback,
        ];
        if (Schema::hasColumn('ticket_feedbacks', 'sender_name')) {
            $fbData['sender_name'] = $ticket->client_name ?? $ticket->email;
        }
        if (Schema::hasColumn('ticket_feedbacks', 'sender_type')) {
            $fbData['sender_type'] = 'client';
        }
        if (Schema::hasColumn('ticket_feedbacks', 'channel')) {
            $fbData['channel'] = 'email';
        }
        if ($fileName && Schema::hasColumn('ticket_feedbacks', 'attachment')) {
            $fbData['attachment'] = $fileName;
        }

        Feedback::create($fbData);

        Activity::create([
            'table_name'  => 'tickets',
            'table_id'    => $ticket->id,
            'operation'   => 'client_reply',
            'description' => "Client reply received from {$ticket->email}" . ($fileName ? " with attachment ({$fileName})" : ""),
        ]);

        return back()->with('success', 'Your message and attachment have been shared successfully with the technical team.');
    }
}
