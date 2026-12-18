<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\Driver;
use App\Models\Parcel;
use App\Models\Ride;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    /**
     * Display notifications list or return JSON for dropdown.
     */
    public function index(Request $request): View|JsonResponse
    {
        $query = AppNotification::latest();
        $filter = $request->input('filter');

        if ($filter === 'unread') {
            $query->where('is_read', false);
        } elseif (in_array($filter, ['ride', 'parcel', 'driver', 'user', 'payment', 'broadcast', 'warning'], true)) {
            $query->where('type', $filter);
        }

        $notifications = $query->paginate(15)->withQueryString();
        $unreadCount = AppNotification::unread()->count();
        $totalCount = AppNotification::count();

        if ($request->ajax() || $request->wantsJson()) {
            $recent = AppNotification::latest()->take(15)->get();

            return response()->json([
                'unread_count' => $unreadCount,
                'total_count' => $totalCount,
                'notifications' => $recent->map(function ($n) {
                    return [
                        'id' => $n->id,
                        'type' => $n->type,
                        'title' => $n->title,
                        'message' => $n->message,
                        'icon' => $n->icon,
                        'icon_bg' => $n->icon_bg,
                        'icon_color' => $n->icon_color,
                        'link' => $n->link ?? '#',
                        'is_read' => (bool) $n->is_read,
                        'time_ago' => $n->created_at->diffForHumans(),
                    ];
                }),
            ]);
        }

        return view('notifications.index', compact('notifications', 'unreadCount', 'totalCount'));
    }

    /**
     * Mark a single notification as read.
     */
    public function markAsRead(int|string $id): JsonResponse|RedirectResponse
    {
        if (! is_numeric($id)) {
            return request()->ajax() || request()->wantsJson()
                ? response()->json(['success' => false, 'message' => 'Invalid notification ID.'], 400)
                : back()->with('error', 'Invalid notification ID.');
        }

        $notification = AppNotification::findOrFail((int) $id);
        $notification->markAsRead();

        $unreadCount = AppNotification::unread()->count();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'unread_count' => $unreadCount,
                'message' => 'Notification marked as read.',
            ]);
        }

        return back()->with('success', 'Notification marked as read.');
    }

    /**
     * Mark all notifications as read.
     */
    public function markAllRead(): JsonResponse|RedirectResponse
    {
        AppNotification::unread()->update([
            'is_read' => true,
            'read_at' => now(),
        ]);

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'unread_count' => 0,
                'message' => 'All notifications marked as read.',
            ]);
        }

        return back()->with('success', 'All notifications marked as read.');
    }

    /**
     * Delete a notification.
     */
    public function destroy(int|string $id): JsonResponse|RedirectResponse
    {
        if (! is_numeric($id)) {
            return request()->ajax() || request()->wantsJson()
                ? response()->json(['success' => false, 'message' => 'Invalid notification ID.'], 400)
                : back()->with('error', 'Invalid notification ID.');
        }

        $notification = AppNotification::findOrFail((int) $id);
        $notification->delete();

        $unreadCount = AppNotification::unread()->count();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'unread_count' => $unreadCount,
                'message' => 'Notification removed.',
            ]);
        }

        return back()->with('success', 'Notification removed.');
    }

    /**
     * Clear all notifications.
     */
    public function clearAll(): JsonResponse|RedirectResponse
    {
        AppNotification::truncate();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'unread_count' => 0,
                'message' => 'All notifications cleared.',
            ]);
        }

        return back()->with('success', 'All notifications cleared.');
    }

    /**
     * Broadcast a push notification to fleet / users.
     */
    public function broadcast(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'audience' => ['required', 'in:all,drivers,users'],
            'title' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $audienceLabel = match ($validated['audience']) {
            'drivers' => 'Captains / Fleet',
            'users' => 'Passengers / Customers',
            default => 'All Addis Ababa Fleet & Passengers',
        };

        $notification = AppNotification::create([
            'type' => 'broadcast',
            'title' => '📢 ' . $validated['title'],
            'message' => "[Target: {$audienceLabel}] " . $validated['message'],
            'icon' => 'fa-solid fa-bullhorn',
            'icon_bg' => '#fce7f3',
            'icon_color' => '#db2777',
            'link' => route('dashboard'),
            'is_read' => false,
        ]);

        $unreadCount = AppNotification::unread()->count();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Push notification successfully broadcasted to {$audienceLabel}!",
                'unread_count' => $unreadCount,
                'total_count' => AppNotification::count(),
                'notification' => [
                    'id' => $notification->id,
                    'type' => $notification->type,
                    'title' => $notification->title,
                    'message' => $notification->message,
                    'time_ago' => 'Just now',
                    'icon' => $notification->icon,
                    'icon_bg' => $notification->icon_bg,
                    'icon_color' => $notification->icon_color,
                    'link' => $notification->link,
                ],
            ]);
        }

        return back()->with('success', "Push notification successfully broadcasted to {$audienceLabel}!");
    }

    /**
     * Display a single notification's detail or return JSON for modal.
     */
    public function show(Request $request, int|string $id): View|JsonResponse|RedirectResponse
    {
        if ($id === 'list' || ! is_numeric($id)) {
            return $this->index($request);
        }

        $notification = AppNotification::findOrFail((int) $id);

        if (!$notification->is_read) {
            $notification->markAsRead();
        }

        $unreadCount = AppNotification::unread()->count();
        $action = $this->resolveActionTarget($notification);

        $categoryLabel = match ($notification->type) {
            'ride' => 'Trip & Ride Dispatch',
            'parcel' => 'Courier & Parcel Dispatch',
            'driver' => 'Captain & KYC Update',
            'user' => 'Passenger / User Activity',
            'payment' => 'Earnings & Cashout',
            'broadcast' => 'Fleet Broadcast Alert',
            'warning' => 'Important Account Notice',
            default => 'System Notification',
        };

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'unread_count' => $unreadCount,
                'notification' => [
                    'id' => $notification->id,
                    'type' => $notification->type,
                    'category_label' => $categoryLabel,
                    'title' => $notification->title,
                    'message' => $notification->message,
                    'icon' => $notification->icon ?? 'fa-solid fa-bell',
                    'icon_bg' => $notification->icon_bg ?? '#fee2e2',
                    'icon_color' => $notification->icon_color ?? '#dc2626',
                    'is_read' => (bool) $notification->is_read,
                    'time_ago' => $notification->created_at->diffForHumans(),
                    'created_at_formatted' => $notification->created_at->format('d M Y, h:i A'),
                    'action_url' => $action['url'],
                    'action_label' => $action['label'],
                    'action_icon' => $action['icon'],
                ],
            ]);
        }

        return view('notifications.show', compact('notification', 'unreadCount', 'action', 'categoryLabel'));
    }

    /**
     * Safely resolve destination URL without 404 broken links.
     */
    public function resolveActionTarget(AppNotification $notification): array
    {
        $link = (string) ($notification->link ?? '');
        $title = (string) ($notification->title ?? '');
        $message = (string) ($notification->message ?? '');
        $type = (string) ($notification->type ?? '');

        // 1. Bank Account / Cashout / Payout
        if (
            $type === 'payment' ||
            stripos($title, 'Cashout') !== false ||
            stripos($title, 'TRF-') !== false ||
            stripos($message, 'cashout') !== false
        ) {
            return [
                'url' => route('admin.bank-accounts.index'),
                'label' => 'View Bank Accounts & Payouts',
                'icon' => 'fa-solid fa-money-check-dollar',
            ];
        }

        // 2. Driver / Captain / KYC / Account Deletion
        if (
            $type === 'driver' ||
            $type === 'warning' ||
            stripos($title, 'Captain') !== false ||
            stripos($title, 'Driver') !== false ||
            stripos($title, 'ACCOUNT DELETION') !== false ||
            stripos($message, 'Captain') !== false
        ) {
            if ($link && preg_match('#/drivers/(\d+)#', $link, $matches)) {
                $driverId = (int) $matches[1];
                if (Driver::where('id', $driverId)->exists()) {
                    return [
                        'url' => route('drivers.show', $driverId),
                        'label' => "View Captain Profile #{$driverId}",
                        'icon' => 'fa-solid fa-id-badge',
                    ];
                }
            }
            if (stripos($title, 'KYC') !== false || stripos($message, 'KYC') !== false) {
                return [
                    'url' => route('drivers.kyc-approvals'),
                    'label' => 'View KYC Approvals',
                    'icon' => 'fa-solid fa-user-check',
                ];
            }
            return [
                'url' => route('drivers.index'),
                'label' => 'View Fleet Captains',
                'icon' => 'fa-solid fa-motorcycle',
            ];
        }

        // 3A. Parcels / Consignments (e.g. ETP-FKE71X, /parcels/14)
        if (
            $type === 'parcel' ||
            stripos($title, 'Parcel') !== false ||
            stripos($title, 'ETP-') !== false ||
            stripos($message, 'Courier dispatch') !== false
        ) {
            if (preg_match('/(ETP-[A-Z0-9]+)/i', $title . ' ' . $message, $matches)) {
                $consignmentCode = strtoupper($matches[1]);
                $parcel = Parcel::where('consignment_code', $consignmentCode)->first();
                if ($parcel) {
                    return [
                        'url' => route('parcels.show', $parcel->id),
                        'label' => "View Parcel {$consignmentCode}",
                        'icon' => 'fa-solid fa-box',
                    ];
                }
            }
            if ($link && preg_match('#/parcels/(\d+)#', $link, $matches)) {
                $parcelId = (int) $matches[1];
                if (Parcel::where('id', $parcelId)->exists()) {
                    return [
                        'url' => route('parcels.show', $parcelId),
                        'label' => "View Parcel #{$parcelId}",
                        'icon' => 'fa-solid fa-box',
                    ];
                }
            }
            return [
                'url' => route('parcels.index'),
                'label' => 'View Parcel Deliveries',
                'icon' => 'fa-solid fa-box',
            ];
        }

        // 3B. Rides / Trips / Booking (e.g. RAP-8GQ4TV, ETR-1954, /driver/scheduled, /driver/trips/9)
        if (
            $type === 'ride' ||
            stripos($title, 'TRIP') !== false ||
            stripos($title, 'RIDE') !== false ||
            stripos($title, 'RAP-') !== false ||
            stripos($title, 'ETR-') !== false ||
            stripos($message, 'ride') !== false ||
            stripos($message, 'trip') !== false
        ) {
            if (preg_match('/((?:RAP|ETR)-[A-Z0-9]+)/i', $title . ' ' . $message, $matches)) {
                $bookingId = strtoupper($matches[1]);
                $ride = Ride::where('ride_code', $bookingId)->first();
                if ($ride) {
                    return [
                        'url' => route('rides.show', $ride->id),
                        'label' => "View Trip {$bookingId}",
                        'icon' => 'fa-solid fa-route',
                    ];
                }
            }
            if ($link && preg_match('#/trips/(\d+)#', $link, $matches)) {
                $tripId = (int) $matches[1];
                if (Ride::where('id', $tripId)->exists()) {
                    return [
                        'url' => route('rides.show', $tripId),
                        'label' => "View Trip #{$tripId}",
                        'icon' => 'fa-solid fa-route',
                    ];
                }
            }
            return [
                'url' => route('rides.index'),
                'label' => 'View Ride Bookings',
                'icon' => 'fa-solid fa-route',
            ];
        }

        // 4. User / Passenger
        if ($type === 'user' || stripos($title, 'User') !== false || stripos($message, 'passenger') !== false) {
            return [
                'url' => route('users.index'),
                'label' => 'View Passengers List',
                'icon' => 'fa-solid fa-users',
            ];
        }

        // 5. Push Broadcast
        if ($type === 'broadcast') {
            return [
                'url' => route('notifications.index'),
                'label' => 'View Notification Center',
                'icon' => 'fa-solid fa-bullhorn',
            ];
        }

        // Default fallback to Dashboard
        return [
            'url' => route('dashboard'),
            'label' => 'Go to Dashboard',
            'icon' => 'fa-solid fa-gauge',
        ];
    }
}
