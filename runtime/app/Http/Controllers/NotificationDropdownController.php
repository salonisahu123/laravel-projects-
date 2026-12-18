<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationDropdownController extends Controller
{
    public function fetch(Request $request)
    {
        $businessId = session('active_business_id', Auth::user()->active_business_id ?? null);
        $data = NotificationService::getNotifications($businessId);

        return response()->json([
            'status' => 'success',
            'unread_count' => $data->unread_count,
            'all_count' => $data->all_count,
            'messages_count' => $data->messages_count,
            'alerts_count' => $data->alerts_count,
            'all' => $data->all,
            'messages' => $data->messages,
            'alerts' => $data->alerts,
        ]);
    }

    public function markAsRead(Request $request)
    {
        $id = $request->input('id');

        if ($id) {
            if (str_starts_with($id, 'app_')) {
                $dbId = (int)str_replace('app_', '', $id);
                AppNotification::where('id', $dbId)->update(['is_read' => 1, 'read_at' => now()]);
            }
        } else {
            // Mark all as read
            $businessId = session('active_business_id', Auth::user()->active_business_id ?? null);
            $query = AppNotification::query();
            if ($businessId) {
                $query->where('business_id', $businessId);
            }
            $query->update(['is_read' => 1, 'read_at' => now()]);
        }

        return response()->json(['status' => 'success']);
    }

    public function remove(Request $request)
    {
        $id = $request->input('id');

        if ($id && str_starts_with($id, 'app_')) {
            $dbId = (int)str_replace('app_', '', $id);
            AppNotification::where('id', $dbId)->delete();
        }

        return response()->json(['status' => 'success']);
    }
}
