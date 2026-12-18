<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket Status Updated - ACT T CONNECT</title>
    <style>
        body { margin: 0; padding: 0; background-color: #f4f6f9; font-family: 'Helvetica Neue', Arial, sans-serif; color: #333333; }
        .wrapper { width: 100%; table-layout: fixed; background-color: #f4f6f9; padding: 30px 0; }
        .main-card { background-color: #ffffff; margin: 0 auto; width: 600px; max-width: 92%; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.06); }
        .header { background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%); padding: 32px 30px; text-align: center; color: #ffffff; }
        .header h1 { margin: 0; font-size: 22px; font-weight: 700; }
        .content { padding: 30px 32px; line-height: 1.6; }
        .greeting { font-size: 16px; font-weight: 600; color: #1e293b; margin-bottom: 12px; }
        .status-pill { display: inline-block; padding: 8px 18px; border-radius: 30px; font-weight: 700; font-size: 14px; text-transform: uppercase; margin: 10px 0 20px; }
        .status-in_progress { background: #dbeafe; color: #1e40af; }
        .status-resolved { background: #dcfce7; color: #166534; }
        .status-closed { background: #f1f5f9; color: #475569; }
        .status-reopened { background: #fee2e2; color: #991b1b; }
        .remark-box { background: #fffbeb; border-left: 4px solid #f59e0b; padding: 14px 18px; border-radius: 6px; margin: 18px 0; font-size: 14px; color: #92400e; }
        .meta-table { width: 100%; border-collapse: collapse; margin: 20px 0; background: #f8fafc; border-radius: 8px; overflow: hidden; border: 1px solid #e2e8f0; font-size: 13.5px; }
        .meta-table th, .meta-table td { padding: 10px 14px; text-align: left; border-bottom: 1px solid #e2e8f0; }
        .meta-table th { background: #f1f5f9; color: #475569; width: 35%; font-weight: 600; }
        .btn-container { text-align: center; margin: 28px 0 16px; }
        .btn { display: inline-block; background: #2563eb; color: #ffffff !important; text-decoration: none; padding: 12px 28px; border-radius: 6px; font-weight: 600; font-size: 14px; }
        .footer { background: #f8fafc; padding: 20px 30px; text-align: center; font-size: 12px; color: #64748b; border-top: 1px solid #e2e8f0; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="main-card">
            <div class="header">
                <h1>ACT T CONNECT Technical Support</h1>
                <p>Status Update for Ticket #{{ $ticket->ticket_id }}</p>
            </div>

            <div class="content">
                <div class="greeting">Hello {{ $ticket->client_name ?? $ticket->name ?? 'Valued Client' }},</div>

                <p>The status of your support ticket has been updated by our engineering desk:</p>

                <div style="text-align: center;">
                    <span class="status-pill status-{{ strtolower($newStatus) }}">
                        Status: {{ ucfirst(str_replace('_', ' ', $newStatus)) }}
                    </span>
                </div>

                @if(!empty($remark))
                <div class="remark-box">
                    <strong>Technical Team Update Note:</strong><br>
                    {{ $remark }}
                </div>
                @endif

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
                        <th>Updated At</th>
                        <td>{{ now()->format('d M, Y h:i A') }}</td>
                    </tr>
                </table>

                <div class="btn-container">
                    <a href="{{ $trackUrl }}" class="btn" target="_blank">
                        View Ticket &amp; Revert Online
                    </a>
                </div>

                <p style="font-size: 12px; color: #64748b; text-align: center; margin-top: 15px;">
                    If you have further questions or if your query is not yet resolved, you can reopen or reply anytime by replying to this email or clicking the tracking link above.
                </p>
            </div>

            <div class="footer">
                &copy; {{ date('Y') }} ACT T CONNECT Tech Support &bull; <a href="mailto:tech@acttconnect.com" style="color: #2563eb; text-decoration: none;">tech@acttconnect.com</a>
            </div>
        </div>
    </div>
</body>
</html>
