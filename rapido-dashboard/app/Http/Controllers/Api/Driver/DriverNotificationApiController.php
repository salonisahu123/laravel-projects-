<?php

namespace App\Http\Controllers\Api\Driver;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use Illuminate\Http\JsonResponse;

class DriverNotificationApiController extends Controller
{
    /**
     * Get Driver Notifications Feed.
     * GET /api/v1/driver/notifications
     */
    public function index(): JsonResponse
    {
        $notifications = AppNotification::whereIn('type', ['driver', 'ride', 'broadcast', 'system'])
            ->latest()
            ->paginate(20);

        return response()->json([
            'success' => true,
            'unreadCount' => AppNotification::unread()->count(),
            'data' => $notifications->items(),
            'meta' => [
                'currentPage' => $notifications->currentPage(),
                'lastPage' => $notifications->lastPage(),
                'total' => $notifications->total(),
            ],
        ], 200);
    }

    /**
     * Mark All Driver Notifications As Read.
     * PATCH /api/v1/driver/notifications/mark-read
     */
    public function markRead(): JsonResponse
    {
        AppNotification::unread()->update([
            'is_read' => true,
            'read_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'All notifications marked as read.',
            'unreadCount' => 0,
        ], 200);
    }
}

