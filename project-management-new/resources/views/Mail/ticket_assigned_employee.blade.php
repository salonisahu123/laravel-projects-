<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket Assigned - ACT T CONNECT</title>
    <style>
        body { margin: 0; padding: 0; background-color: #f4f6f9; font-family: 'Helvetica Neue', Arial, sans-serif; color: #333333; }
        .wrapper { width: 100%; table-layout: fixed; background-color: #f4f6f9; padding: 30px 0; }
        .main-card { background-color: #ffffff; margin: 0 auto; width: 620px; max-width: 92%; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.06); }
        .header { background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%); padding: 28px 30px; text-align: center; color: #ffffff; }
        .header h1 { margin: 0; font-size: 22px; font-weight: 700; letter-spacing: 0.5px; }
        .header p { margin: 6px 0 0 0; font-size: 13px; opacity: 0.9; }
        .content { padding: 30px 32px; line-height: 1.6; }
        .greeting { font-size: 17px; font-weight: 600; color: #1e293b; margin-bottom: 12px; }
        .assignment-box { background: #eff6ff; border-left: 4px solid #3b82f6; padding: 16px 18px; border-radius: 6px; margin: 18px 0; font-size: 14.5px; color: #1e40af; }
        .ticket-details { width: 100%; border-collapse: collapse; margin: 20px 0; background: #f8fafc; border-radius: 8px; overflow: hidden; border: 1px solid #e2e8f0; font-size: 13.5px; }
        .ticket-details th, .ticket-details td { padding: 11px 15px; text-align: left; border-bottom: 1px solid #e2e8f0; }
        .ticket-details th { background: #f1f5f9; color: #475569; width: 35%; font-weight: 600; }
        .ticket-details td { color: #0f172a; }
        .badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; text-transform: uppercase; }
        .badge-high { background: #fee2e2; color: #991b1b; }
        .badge-average { background: #fef3c7; color: #92400e; }
        .badge-low { background: #e0f2fe; color: #0369a1; }
        .btn-container { text-align: center; margin: 26px 0 16px; }
        .btn { display: inline-block; background: #2563eb; color: #ffffff !important; text-decoration: none; padding: 13px 30px; border-radius: 6px; font-weight: 600; font-size: 14.5px; box-shadow: 0 4px 10px rgba(37, 99, 235, 0.25); }
        .footer { background: #f8fafc; padding: 20px 30px; text-align: center; font-size: 12px; color: #64748b; border-top: 1px solid #e2e8f0; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="main-card">
            <div class="header">
                <h1>ACT T CONNECT</h1>
                <p>Internal Operations &amp; Engineering Desk</p>
            </div>

            <div class="content">
                <div class="greeting">Hello {{ $staff->name }},</div>

                <div class="assignment-box">
                    <strong>📌 New Ticket Assignment:</strong><br>
                    You have been assigned to handle support ticket <strong>#{{ $ticket->ticket_id }}</strong> by <strong>{{ $assignedBy ?? 'Management' }}</strong>. Please review the details below and proceed with investigation.
                </div>

                <table class="ticket-details">
                    <tr>
                        <th>Ticket ID</th>
                        <td><strong style="color: #2563eb; font-size: 14.5px;">#{{ $ticket->ticket_id }}</strong></td>
                    </tr>
                    <tr>
                        <th>Subject</th>
                        <td><strong>{{ $ticket->subject }}</strong></td>
                    </tr>
                    <tr>
                        <th>Project</th>
                        <td>{{ $ticket->project_name ?? ($ticket->project?->project_name ?? 'General Support') }}</td>
                    </tr>
                    <tr>
                        <th>Priority</th>
                        <td>
                            <span class="badge badge-{{ strtolower($ticket->priority ?? 'average') }}">
                                {{ ucfirst($ticket->priority ?? 'Normal') }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Client Reference</th>
                        <td>Enterprise Client (Confidential)</td>
                    </tr>
                    <tr>
                        <th>Assigned On</th>
                        <td>{{ now()->format('d M, Y h:i A') }}</td>
                    </tr>
                </table>

                <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px 16px; margin: 18px 0;">
                    <div style="font-weight: 600; color: #475569; font-size: 12px; text-transform: uppercase; margin-bottom: 6px;">Query Description:</div>
                    <div style="color: #334155; font-size: 13.5px; white-space: pre-line;">{{ $ticket->description }}</div>
                </div>

                @if($ticket->file)
                <div style="background: #f1f5f9; padding: 10px 14px; border-radius: 6px; font-size: 13px; color: #334155; margin-bottom: 16px;">
                    📎 <strong>Client Attachment:</strong> {{ $ticket->file }}
                </div>
                @endif

                <div class="btn-container">
                    <a href="{{ $ticketUrl }}" class="btn" target="_blank">
                        🚀 Open Ticket &amp; Start Working
                    </a>
                </div>

                <p style="font-size: 12.5px; color: #64748b; text-align: center; margin-top: 15px;">
                    Use the staff portal to start timers, collaborate with colleagues in the internal WhatsApp chat, or dispatch email responses directly to the client.
                </p>
            </div>

            <div class="footer">
                &copy; {{ date('Y') }} ACT T CONNECT &bull; Technical Support &amp; Engineering Operations<br>
                Official desk: <a href="mailto:tech@acttconnect.com" style="color: #2563eb; text-decoration: none;">tech@acttconnect.com</a>
            </div>
        </div>
    </div>
</body>
</html>

