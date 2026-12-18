<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Message;
use App\Models\AuditLog;
use App\Models\Notification;
use App\Helpers\PermissionHelper;
use App\Models\Project;

class MessageController extends Controller
{
    public function store(Request $request)
{
       $request->validate([
        'project_id' => 'required|exists:projects,id',
        'message_text' => 'required|string',
        'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120',
    ]);

    $project = Project::findOrFail($request->project_id);
    
    if (
        PermissionHelper::hasPermission('Projects', 'view_own') &&
        !PermissionHelper::hasPermission('Projects', 'view_all')
    ) {
    
        $user = auth()->user();
    
        $staffIds = $project->assigned_staff_ids ?? [];
    
        if (is_string($staffIds)) {
            $staffIds = json_decode($staffIds, true);
        }
    
        // Client
        if ($user->role_id == 4 && $project->client_id != $user->id) {
            return PermissionHelper::deny();
        }
    
        // Staff
        if (
            $user->role_id != 4 &&
            !in_array((string)$user->id, array_map('strval', $staffIds))
        ) {
            return PermissionHelper::deny();
        }
    }

    $attachmentUrl = null;
    $attachmentName = null;

    if ($request->hasFile('attachment')) {

        $file = $request->file('attachment');
        $fileName = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());

        $uploadPath = public_path('admin/uploads/messages');

        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0775, true);
        }

        $file->move($uploadPath, $fileName);

        $attachmentUrl = 'admin/uploads/messages/' . $fileName;
        $attachmentName = $file->getClientOriginalName();
    }
    
    if (!\Illuminate\Support\Facades\Auth::check()) {
    return back()->with('error', 'Login session expired. Please login again.');
}

    $message = Message::create([
        'project_id' => $request->project_id,
        'sender_user_id' => \Illuminate\Support\Facades\Auth::id(),
        'message_text' => $request->message_text,
        'attachment_url' => $attachmentUrl,
        'attachment_name' => $attachmentName,
        'is_read_by_client' => 0,
        'is_read_by_staff' => 1,
        'message_type' => 'user',
    ]);
    
    $message->load('project');
    
    AuditLog::create([
    'user_id'     => Auth::id(),
    'project_id'  => $message->project_id,
    'action'      => 'message_sent',
    'entity_type' => 'message',
    'entity_id'   => $message->id,

    'old_value' => null,

    'new_value' => [
        'message_text' => $message->message_text,
        'attachment_name' => $message->attachment_name,
        'attachment_url' => $message->attachment_url,
        'sender_user_id' => $message->sender_user_id,
        'message_type' => $message->message_type,
    ],

    'ip_address' => request()->ip(),
    'user_agent' => request()->userAgent(),
]);

    Notification::create([
        'user_id' => $message->project->client_id,
        'project_id' => $message->project_id,
        'type' => 'message',
        'title' => 'New Project Message',
        'body' => 'New message received for project: ' . $message->project->project_name,
        'is_read' => 0,
        'sent_via_sms' => 0,
        'sent_via_email' => 0,
    ]);

    return back()->with('success', 'Message sent successfully.');
}

}