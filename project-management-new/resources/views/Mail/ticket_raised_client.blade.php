<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Support Ticket Acknowledged - ACT T CONNECT</title>
    <style>
        body { margin: 0; padding: 0; background-color: #f4f6f9; font-family: 'Helvetica Neue', Arial, sans-serif; color: #333333; }
        .wrapper { width: 100%; table-layout: fixed; background-color: #f4f6f9; padding: 30px 0; }
        .main-card { background-color: #ffffff; margin: 0 auto; width: 600px; max-width: 92%; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.06); }
        .header { background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%); padding: 32px 30px; text-align: center; color: #ffffff; }
        .header h1 { margin: 0; font-size: 24px; font-weight: 700; letter-spacing: 0.5px; }
        .header p { margin: 6px 0 0 0; font-size: 14px; opacity: 0.9; }
        .content { padding: 30px 32px; line-height: 1.6; }
        .greeting { font-size: 17px; font-weight: 600; color: #1e293b; margin-bottom: 12px; }
        .notice-box { background: #eff6ff; border-left: 4px solid #2563eb; padding: 18px 20px; border-radius: 6px; margin: 20px 0; font-size: 14.5px; color: #1e3a8a; line-height: 1.6; }
        .ticket-details { width: 100%; border-collapse: collapse; margin: 24px 0; background: #f8fafc; border-radius: 8px; overflow: hidden; border: 1px solid #e2e8f0; }
        .ticket-details th, .ticket-details td { padding: 12px 16px; text-align: left; font-size: 14px; border-bottom: 1px solid #e2e8f0; }
        .ticket-details th { background: #f1f5f9; color: #475569; width: 35%; font-weight: 600; }
        .ticket-details td { color: #0f172a; font-weight: 500; }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; text-transform: uppercase; }
        .badge-pending { background: #fef3c7; color: #92400e; }
        .badge-high { background: #fee2e2; color: #991b1b; }
        .badge-average { background: #fef3c7; color: #92400e; }
        .badge-low { background: #e0f2fe; color: #0369a1; }
        .btn-container { text-align: center; margin: 30px 0 20px; }
        .btn { display: inline-block; background: #2563eb; color: #ffffff !important; text-decoration: none; padding: 14px 32px; border-radius: 8px; font-weight: 600; font-size: 15px; box-shadow: 0 4px 10px rgba(37, 99, 235, 0.3); }
        .footer { background: #f8fafc; padding: 22px 30px; text-align: center; font-size: 13px; color: #64748b; border-top: 1px solid #e2e8f0; }
        .footer a { color: #2563eb; text-decoration: none; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="main-card">
            <!-- Header -->
            <div class="header">
                <h1>ACT T CONNECT</h1>
                <p>Technical Support &amp; Engineering Operations Desk</p>
            </div>

            <!-- Content -->
            <div class="content">
                <div class="greeting">Hello {{ $ticket->client_name ?? $ticket->name ?? 'Valued Client' }},</div>

                <p>Thank you for reaching out to <strong>ACT T CONNECT Technical Support</strong>. We have successfully registered your support query into our system.</p>

                <!-- Official Notice requested by user -->
                <div class="notice-box">
                    <strong>📢 Technical Operations Notice:</strong><br>
                    Our technical team is actively reviewing your query to resolve it promptly and will soon assign a dedicated specialist who will investigate and assist you in resolving the entire ticket.
                </div>

                <p>Below is the complete summary of your registered ticket:</p>

                <!-- Details Table -->
                <table class="ticket-details">
                    <tr>
                        <th>Ticket ID</th>
                        <td><strong style="color: #2563eb; font-size: 15px;">#{{ $ticket->ticket_id }}</strong></td>
                    </tr>
                    <tr>
                        <th>Subject</th>
                        <td>{{ $ticket->subject }}</td>
                    </tr>
                    <tr>
                        <th>Project</th>
                        <td>{{ $ticket->project_name ?? ($ticket->project->project_name ?? 'General Support') }}</td>
                    </tr>
                    <tr>
                        <th>Priority</th>
                        <td>
                            <span class="badge badge-{{ strtolower($ticket->priority) }}">
                                {{ ucfirst($ticket->priority) }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Current Status</th>
                        <td><span class="badge badge-pending">Pending Review</span></td>
                    </tr>
                    <tr>
                        <th>Created At</th>
                        <td>{{ $ticket->created_at ? $ticket->created_at->format('d M, Y h:i A') : now()->format('d M, Y h:i A') }}</td>
                    </tr>
                </table>

                <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px 16px; margin: 18px 0;">
                    <div style="font-weight: 600; color: #475569; font-size: 13px; text-transform: uppercase; margin-bottom: 6px;">Ticket Description:</div>
                    <div style="color: #334155; font-size: 14px; white-space: pre-line;">{{ $ticket->description }}</div>
                </div>

                <!-- CTA Button -->
                <div class="btn-container">
                    <a href="{{ $trackUrl }}" class="btn" target="_blank">
                        🔍 Track Live Ticket Status
                    </a>
                </div>

                <p style="font-size: 13px; color: #64748b; text-align: center; margin-top: 15px;">
                    You can track progress, send messages, or upload additional files anytime using the tracking button above, or by replying directly to this email.
                </p>
            </div>

            <!-- Footer -->
            <div class="footer">
                &copy; {{ date('Y') }} ACT T CONNECT Tech Support &bull; <a href="mailto:tech@acttconnect.com">tech@acttconnect.com</a><br>
                For urgent escalations, reach out to our official desk at <a href="mailto:tech@acttconnect.com">tech@acttconnect.com</a>.
            </div>
        </div>
    </div>
</body>
</html>
