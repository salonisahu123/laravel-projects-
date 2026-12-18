<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CollegeNotification;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;

class NotificationController extends Controller
{
    public function index(): JsonResponse
    {
        NotificationService::syncSystemAlerts();

        $notifications = CollegeNotification::latest('id')->take(20)->get();
        $unreadCount = CollegeNotification::unread()->count();
        $unreadItems = $notifications->whereNull('read_at');

        $counts = [
            'all' => $unreadItems->count(),
            'unread' => $unreadCount,
            'task' => $unreadItems->where('type', 'task')->count(),
            'lab' => $unreadItems->where('type', 'lab')->count(),
            'enquiry' => $unreadItems->whereIn('type', ['enquiry', 'contact'])->count(),
            'ticket' => $unreadItems->where('type', 'ticket')->count(),
        ];

        return response()->json([
            'unread_count' => $unreadCount,
            'counts' => $counts,
            'items' => $notifications->map(fn ($n) => [
                'id' => $n->id,
                'type' => $n->type === 'contact' ? 'enquiry' : $n->type,
                'title' => $n->title,
                'message' => $n->message,
                'severity' => $n->severity,
                'severity_label' => $n->severity_label,
                'url' => $n->url,
                'is_read' => $n->read_at !== null,
                'time_ago' => $n->created_at?->diffForHumans() ?? 'Just now',
            ])->values(),
        ]);
    }

    public function markRead(CollegeNotification $notification): JsonResponse
    {
        if ($notification->read_at === null) {
            $notification->update(['read_at' => now()]);
        }

        return response()->json([
            'success' => true,
            'unread_count' => CollegeNotification::unread()->count(),
        ]);
    }

    public function markAllRead(): JsonResponse
    {
        CollegeNotification::unread()->update(['read_at' => now()]);

        return response()->json([
            'success' => true,
            'unread_count' => 0,
        ]);
    }

    public function clearRead(): JsonResponse
    {
        CollegeNotification::whereNotNull('read_at')->delete();

        return response()->json([
            'success' => true,
            'unread_count' => CollegeNotification::unread()->count(),
        ]);
    }
}
