<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationCenterController extends Controller
{
    /**
     * Get the active business id
     */
    protected function getActiveBusinessId()
    {
        return session('active_business_id') 
            ?: (Auth::check() ? (Auth::user()->active_business_id ?? Auth::user()->business_id) : 7);
    }

    /**
     * Helper to format relative time matching Runtime HRMS screenshot:
     * Examples: "2 d 1 h", "3 d", "5 d 21 h", "4 h 15 m", "10 m", "Just now"
     */
    public static function formatTimeAgo($datetime)
    {
        if (!$datetime) return '';
        $created = Carbon::parse($datetime);
        $now = Carbon::now();

        $diffMinutes = (int) $created->diffInMinutes($now);
        if ($diffMinutes < 1) {
            return 'Just now';
        }
        if ($diffMinutes < 60) {
            return $diffMinutes . ' m';
        }

        $diffHours = (int) $created->diffInHours($now);
        if ($diffHours < 24) {
            $remMinutes = $diffMinutes % 60;
            return $remMinutes > 0 ? "{$diffHours} h {$remMinutes} m" : "{$diffHours} h";
        }

        $diffDays = (int) $created->diffInDays($now);
        $remHours = $diffHours % 24;
        return $remHours > 0 ? "{$diffDays} d {$remHours} h" : "{$diffDays} d";
    }

    /**
     * Notification Center main view
     */
    public function index(Request $request)
    {
        $businessId = $this->getActiveBusinessId();

        $query = AppNotification::where(function ($q) use ($businessId) {
            $q->where('business_id', $businessId)->orWhereNull('business_id');
        });

        // Filter: Tab / Type
        $filterType = $request->input('type', 'all');
        if ($filterType === 'unread') {
            $query->where('is_read', 0);
        } elseif ($filterType === 'alert') {
            $query->where('type', 'alert');
        } elseif ($filterType === 'message') {
            $query->where('type', 'message');
        }

        // Filter: Search Keyword
        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('title', 'like', "%{$s}%")
                  ->orWhere('message', 'like', "%{$s}%");
            });
        }

        // Selected notification (if passed or if query has id)
        $selectedNotification = null;
        if ($request->filled('id')) {
            $cleanId = (int) str_replace('app_', '', $request->id);
            $selectedNotification = AppNotification::find($cleanId);
            if ($selectedNotification) {
                $selectedNotification->time_ago = self::formatTimeAgo($selectedNotification->created_at);
                if (!$selectedNotification->is_read) {
                    $selectedNotification->update(['is_read' => 1, 'read_at' => now()]);
                }

                // If user didn't specify page, calculate the exact page for this notification
                if ($request->missing('page')) {
                    $posQuery = clone $query;
                    $position = $posQuery->where('created_at', '>', $selectedNotification->created_at)->count();
                    $targetPage = (int) floor($position / 10) + 1;
                    if ($targetPage > 1) {
                        $request->merge(['page' => $targetPage]);
                    }
                }
            }
        }

        // 10 items per page to match Runtime HRMS screenshot layout
        $notifications = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        // Attach formatted relative time to each notification
        foreach ($notifications as $noti) {
            $noti->time_ago = self::formatTimeAgo($noti->created_at);
        }

        // Total Counts for Badges
        $baseQuery = AppNotification::where(function ($q) use ($businessId) {
            $q->where('business_id', $businessId)->orWhereNull('business_id');
        });
        $totalCount = (clone $baseQuery)->count();
        $unreadCount = (clone $baseQuery)->where('is_read', 0)->count();
        $alertsCount = (clone $baseQuery)->where('type', 'alert')->count();
        $messagesCount = (clone $baseQuery)->where('type', 'message')->count();

        return view('notifications.index', compact(
            'notifications',
            'unreadCount',
            'totalCount',
            'alertsCount',
            'messagesCount',
            'filterType',
            'selectedNotification'
        ));
    }

    /**
     * Get single notification detail via AJAX
     */
    public function getDetail($id)
    {
        $businessId = $this->getActiveBusinessId();

        $noti = AppNotification::where('id', $id)
            ->where(function ($q) use ($businessId) {
                $q->where('business_id', $businessId)->orWhereNull('business_id');
            })
            ->first();

        if (!$noti) {
            return response()->json(['status' => 'error', 'message' => 'Notification not found'], 404);
        }

        // Mark as read automatically when viewed
        if (!$noti->is_read) {
            $noti->update(['is_read' => 1, 'read_at' => now()]);
        }

        // Extract employee name if present in title (e.g. "from RITIKA SHUKLA")
        $employeeName = null;
        if (preg_match('/from\s+([A-Z\s]+(?:\([0-9]+\))?)/i', $noti->title, $matches)) {
            $employeeName = trim($matches[1]);
        }

        return response()->json([
            'status' => 'success',
            'notification' => [
                'id' => $noti->id,
                'title' => $noti->title,
                'message' => $noti->message,
                'type' => $noti->type,
                'icon' => $noti->icon ?? 'ri-chat-3-fill',
                'action_url' => $noti->action_url ?: url('/dashboards'),
                'is_read' => $noti->is_read,
                'time_ago' => self::formatTimeAgo($noti->created_at),
                'created_at_formatted' => Carbon::parse($noti->created_at)->format('d-M-Y h:i A'),
                'employee_name' => $employeeName,
            ]
        ]);
    }

    /**
     * Toggle read status of a notification
     */
    public function toggleRead(Request $request)
    {
        $id = $request->input('id');
        $noti = AppNotification::findOrFail($id);

        $newStatus = $noti->is_read ? 0 : 1;
        $noti->update([
            'is_read' => $newStatus,
            'read_at' => $newStatus ? now() : null,
        ]);

        return response()->json([
            'status' => 'success',
            'is_read' => $newStatus,
            'message' => $newStatus ? 'Marked as read' : 'Marked as unread'
        ]);
    }

    /**
     * Mark all notifications as read
     */
    public function markAllRead(Request $request)
    {
        $businessId = $this->getActiveBusinessId();

        AppNotification::where(function ($q) use ($businessId) {
            $q->where('business_id', $businessId)->orWhereNull('business_id');
        })->where('is_read', 0)->update([
            'is_read' => 1,
            'read_at' => now(),
        ]);

        if ($request->ajax()) {
            return response()->json(['status' => 'success', 'message' => 'All notifications marked as read']);
        }

        return redirect()->back()->with('success', 'All notifications marked as read');
    }

    /**
     * Delete a notification
     */
    public function destroy($id)
    {
        $businessId = $this->getActiveBusinessId();

        $noti = AppNotification::where('id', $id)
            ->where(function ($q) use ($businessId) {
                $q->where('business_id', $businessId)->orWhereNull('business_id');
            })
            ->first();

        if ($noti) {
            $noti->delete();
            return response()->json(['status' => 'success', 'message' => 'Notification deleted successfully']);
        }

        return response()->json(['status' => 'error', 'message' => 'Notification not found'], 404);
    }
}
