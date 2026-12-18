<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Support Ticket Update - ACT T CONNECT</title>
    <style>
        body { margin: 0; padding: 0; background-color: #f4f6f9; font-family: 'Helvetica Neue', Arial, sans-serif; color: #333333; }
        .wrapper { width: 100%; table-layout: fixed; background-color: #f4f6f9; padding: 30px 0; }
        .main-card { background-color: #ffffff; margin: 0 auto; width: 620px; max-width: 92%; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.06); }
        .header { background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%); padding: 28px 30px; text-align: center; color: #ffffff; }
        .header h1 { margin: 0; font-size: 22px; font-weight: 700; letter-spacing: 0.5px; }
        .header p { margin: 5px 0 0 0; font-size: 13px; opacity: 0.9; }
        .content { padding: 30px 32px; line-height: 1.6; }
        .greeting { font-size: 16px; font-weight: 600; color: #1e293b; margin-bottom: 12px; }
        .reply-box { background: #f8fafc; border: 1px solid #e2e8f0; border-left: 4px solid #2563eb; padding: 18px 20px; border-radius: 8px; margin: 20px 0; font-size: 15px; color: #1e293b; line-height: 1.6; }
        .meta-table { width: 100%; border-collapse: collapse; margin: 20px 0; background: #f8fafc; border-radius: 8px; overflow: hidden; border: 1px solid #e2e8f0; font-size: 13px; }
        .meta-table th, .meta-table td { padding: 10px 14px; text-align: left; border-bottom: 1px solid #e2e8f0; }
        .meta-table th { background: #f1f5f9; color: #475569; width: 32%; font-weight: 600; }
        .meta-table td { color: #0f172a; }
        .btn-container { text-align: center; margin: 26px 0 16px; }
        .btn { display: inline-block; background: #2563eb; color: #ffffff !important; text-decoration: none; padding: 12px 28px; border-radius: 6px; font-weight: 600; font-size: 14px; box-shadow: 0 3px 8px rgba(37, 99, 235, 0.25); }
        .footer { background: #f8fafc; padding: 20px 30px; text-align: center; font-size: 12px; color: #64748b; border-top: 1px solid #e2e8f0; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="main-card">
            <div class="header">
                <h1>ACT T CONNECT Technical Support</h1>
                <p>Support Ticket #{{ $ticket->ticket_id }}</p>
            </div>

            <div class="content">
                <div class="greeting">Dear {{ $ticket->client_name ?? $ticket->name ?? 'Valued Client' }},</div>

                <p>You have received a new response regarding your support ticket from <strong>{{ $staffName ?? 'ACT T CONNECT Technical Support Desk' }}</strong>:</p>

                <!-- Reply Body -->
                <div class="reply-box">
                    <div style="font-weight: 700; color: #2563eb; font-size: 13px; margin-bottom: 8px; text-transform: uppercase;">
                        Message from Support Engineer:
                    </div>
                    <div style="white-space: pre-line;">{!! nl2br(e($replyMessage)) !!}</div>
                </div>

                @if(!empty($hasAttachment))
                <div style="background: #eff6ff; border: 1px dashed #3b82f6; border-radius: 6px; padding: 10px 14px; font-size: 13px; color: #1e40af; margin-bottom: 18px;">
                    📎 <strong>Attachment:</strong> A file has been attached with this update. You can also view and download it directly from the support portal.
                </div>
                @endif

                <!-- Ticket Reference Table -->
                <table class="meta-table">
                    <tr>
                        <th>Ticket ID</th>
                        <td><strong>#{{ $ticket->ticket_id }}</strong></td>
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
                        <th>Status</th>
                        <td><span style="display: inline-block; padding: 2px 8px; border-radius: 12px; font-size: 11px; font-weight: bold; background: #e0f2fe; color: #0284c7;">{{ ucfirst(str_replace('_', ' ', $ticket->status)) }}</span></td>
                    </tr>
                </table>

                <div class="btn-container">
                    <a href="{{ $trackUrl }}" class="btn" target="_blank">
                        View Ticket &amp; Revert Online
                    </a>
                </div>

                <p style="font-size: 12px; color: #64748b; text-align: center; margin-top: 15px;">
                    You can reply directly to this email or click the button above to upload files and track live updates.
                </p>
            </div>

            <div class="footer">
                &copy; {{ date('Y') }} ACT T CONNECT Tech Support &bull; <a href="mailto:tech@acttconnect.com" style="color: #2563eb; text-decoration: none;">tech@acttconnect.com</a><br>
                This is an automated support communication regarding your technical query.
            </div>
        </div>
    </div>
</body>
</html>
