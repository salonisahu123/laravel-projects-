<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AppNotification;
use App\Models\Employee;

class NotificationApiController extends Controller
{
    public function index(Request $request, $user_id = null)
    {
        $id = $user_id ?: ($request->user_id ?: ($request->employee_id ?: $request->emp_id));
        $employee = Employee::resolveForApi($id, $request->business_id);

        if (!$employee) {
            return response()->json([
                'status' => false,
                'message' => 'Employee not found',
            ], 404);
        }

        // Get notifications for this employee strictly by their user_id
        $notifications = AppNotification::where('user_id', $employee->user_id)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($notif) {
                return [
                    'id' => $notif->id,
                    'title' => $notif->title,
                    'message' => $notif->message,
                    'type' => $notif->type ?? 'general',
                    'is_read' => (bool)$notif->is_read,
                    'created_at' => $notif->created_at ? $notif->created_at->format('Y-m-d H:i:s') : null,
                    'time_ago' => $notif->created_at ? $notif->created_at->diffForHumans() : '',
                ];
            });

        return response()->json([
            'status' => true,
            'message' => 'Notifications fetched successfully',
            'data' => $notifications
        ]);
    }

    public function markAsRead(Request $request)
    {
        $request->validate([
            'notification_id' => 'required|exists:app_notifications,id',
        ]);

        $notification = AppNotification::find($request->notification_id);
        $notification->update(['is_read' => 1]);

        return response()->json([
            'status' => true,
            'message' => 'Notification marked as read',
        ]);
    }
}
