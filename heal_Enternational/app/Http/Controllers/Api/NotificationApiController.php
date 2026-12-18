<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notification; // Make sure your Notification model is imported

class NotificationApiController extends Controller
{
    // 1. Get notifications API for logged-in Client
    public function getNotifications()
    {
        try {
            $client = auth()->user();

            // Client ki saari notifications fetch karega (Latest first)
            $notifications = Notification::where('user_id', $client->id)
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'status' => true,
                'message' => 'Notifications retrieved successfully',
                'data' => $notifications
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // 2. Mark notification read API
    public function markAsRead($id)
    {
        try {
            $client = auth()->user();

            // Pehle check karega ki notification isi user ki hai ya nahi
            $notification = Notification::where('id', $id)
                ->where('user_id', $client->id)
                ->first();

            if (!$notification) {
                return response()->json([
                    'status' => false,
                    'message' => 'Notification not found'
                ], 404);
            }

            // Custom table column 'is_read' ko 1 (True) set karega
            $notification->is_read = 1;
            $notification->save();

            return response()->json([
                'status' => true,
                'message' => 'Notification marked as read successfully',
                'data' => $notification
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}