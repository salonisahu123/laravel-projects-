<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ !empty($isUpdate) ? 'Meeting Rescheduled' : 'Meeting Scheduled' }} — ACT T CONNECT</title>
</head>
<body style="margin:0; padding:24px 12px; background-color:#f3f6fb; font-family: Arial, Helvetica, sans-serif; color:#1f2937;">
  <table width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width:600px; margin:0 auto; background:#ffffff; border-radius:12px; overflow:hidden; box-shadow:0 6px 20px rgba(15,23,42,0.08); border:1px solid #e5e7eb;">
    <tr>
      <td style="background:linear-gradient(135deg,#1e3a8a,#4338ca); padding:24px 28px; color:#ffffff;">
        <div style="font-size:12px; text-transform:uppercase; letter-spacing:1px; opacity:0.85; font-weight:700;">ACT T CONNECT • Calendar &amp; Meetings</div>
        <h2 style="margin:6px 0 0; font-size:20px; font-weight:700; color:#ffffff;">
          @if(!empty($isReminder))
            ⏰ Meeting Reminder{{ !empty($whenLabel) ? ' — ' . $whenLabel : '' }}
          @elseif(!empty($isUpdate))
            📅 Meeting Updated / Rescheduled
          @else
            📅 New Meeting Scheduled
          @endif
        </h2>
      </td>
    </tr>

    <tr>
      <td style="padding:26px 28px; font-size:14px; line-height:1.65; color:#374151;">
        <p style="margin:0 0 14px;">Hi <strong>{{ $name ?? 'Team Member' }}</strong>,</p>
        <p style="margin:0 0 18px;">
          {{ !empty($isUpdate) ? 'A scheduled meeting has been updated with the following details:' : 'A meeting has been scheduled for you. Please review the details below:' }}
        </p>

        <table width="100%" cellpadding="8" cellspacing="0" border="0" style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; margin-bottom:18px; font-size:13.5px;">
          <tr>
            <td style="width:150px; font-weight:700; color:#1e293b; border-bottom:1px solid #e2e8f0;">Meeting Agenda</td>
            <td style="color:#111827; font-weight:600; border-bottom:1px solid #e2e8f0;">{{ $title ?? '-' }}</td>
          </tr>
          @if(!empty($projectName))
          <tr>
            <td style="font-weight:700; color:#1e293b; border-bottom:1px solid #e2e8f0;">Project</td>
            <td style="color:#1d4ed8; font-weight:600; border-bottom:1px solid #e2e8f0;">{{ $projectName }}</td>
          </tr>
          @endif
          @if(!empty($discussionTypeLabel))
          <tr>
            <td style="font-weight:700; color:#1e293b; border-bottom:1px solid #e2e8f0;">Discussion Type</td>
            <td style="color:#374151; border-bottom:1px solid #e2e8f0;">{{ $discussionTypeLabel }}</td>
          </tr>
          @endif
          <tr>
            <td style="font-weight:700; color:#1e293b; border-bottom:1px solid #e2e8f0;">Date</td>
            <td style="color:#111827; border-bottom:1px solid #e2e8f0;">{{ $date ?? '-' }}</td>
          </tr>
          <tr>
            <td style="font-weight:700; color:#1e293b; border-bottom:1px solid #e2e8f0;">Time</td>
            <td style="color:#111827; border-bottom:1px solid #e2e8f0;">{{ $time ?? '-' }}</td>
          </tr>
          @if(!empty($location))
          <tr>
            <td style="font-weight:700; color:#1e293b; border-bottom:1px solid #e2e8f0;">Location / Link</td>
            <td style="color:#111827; border-bottom:1px solid #e2e8f0;">
              @if(preg_match('/^https?:\/\//i', $location))
                <a href="{{ $location }}" style="color:#2563eb; text-decoration:underline;">{{ $location }}</a>
              @else
                {{ $location }}
              @endif
            </td>
          </tr>
          @endif
          @if(!empty($scheduledBy))
          <tr>
            <td style="font-weight:700; color:#1e293b; border-bottom:1px solid #e2e8f0;">Scheduled By</td>
            <td style="color:#374151; border-bottom:1px solid #e2e8f0;">{{ $scheduledBy }}</td>
          </tr>
          @endif
          @if(!empty($participantsList))
          <tr>
            <td style="font-weight:700; color:#1e293b;">Participants</td>
            <td style="color:#374151;">{{ $participantsList }}</td>
          </tr>
          @endif
        </table>

        @if(!empty($description))
        <div style="background:#fffbeb; border-left:4px solid #f59e0b; padding:12px 14px; border-radius:6px; margin-bottom:18px;">
          <div style="font-weight:700; font-size:12.5px; color:#92400e; margin-bottom:4px;">Notes / Details:</div>
          <div style="font-size:13px; color:#374151; white-space:pre-line;">{{ $description }}</div>
        </div>
        @endif

        <p style="margin:0 0 18px; color:#4b5563;">
          You will also receive an automatic reminder notification in the software before the meeting begins.
        </p>

        <p style="margin:0; font-weight:600; color:#111827;">
          Best regards,<br>
          ACT T CONNECT<br>
          <span style="font-weight:400; font-size:12.5px; color:#6b7280;">Desk Hours: 10:00 AM - 5:00 PM IST</span>
        </p>
      </td>
    </tr>
  </table>
</body>
</html>
