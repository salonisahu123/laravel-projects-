<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponseTrait;
use App\Models\AppNotification;
use App\Models\SupportFaq;
use App\Models\UserNotification;
use App\Models\UserSupportTicket;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class UserSupportNotificationController extends Controller
{
    use ApiResponseTrait;

    /**
     * [API 51b / Ext] Notification Unread Count Badge
     * GET /api/v1/notifications/unread-count
     * Headers: Authorization: Bearer <accessToken>
     */
    public function unreadCount(Request $request): JsonResponse
    {
        $user = auth('user-api')->user();
        if (! $user) {
            return $this->errorResponse('Unauthenticated user.', 401, 'UNAUTHORIZED');
        }

        $unreadCount = UserNotification::where(function ($q) use ($user) {
            $q->where('user_id', $user->id)->orWhereNull('user_id');
        })
            ->where(function ($q) {
                $q->where('is_read', false)->orWhereNull('is_read');
            })
            ->count();

        return response()->json([
            'success' => true,
            'statusCode' => 200,
            'message' => 'Unread notifications count fetched successfully',
            'data' => [
                'unreadCount' => $unreadCount,
            ],
        ], 200);
    }

    /**
     * [API 51] Get User Notifications & Promotions
     * GET /api/v1/notifications
     * Primary Flutter Screen: notifications_screen.dart
     */
    public function getNotifications(Request $request): JsonResponse
    {
        $user = auth('user-api')->user();
        if (! $user) {
            return $this->errorResponse('Unauthenticated user.', 401, 'UNAUTHORIZED');
        }

        $notifications = UserNotification::where(function ($q) use ($user) {
            $q->where('user_id', $user->id)->orWhereNull('user_id');
        })
            ->orderBy('id', 'desc')
            ->get();

        if ($notifications->isEmpty()) {
            // Seed default notification according to Master Specification (Page 40)
            $defaultNotif = UserNotification::create([
                'notif_code' => 'notif_01',
                'user_id' => $user->id,
                'title' => 'Flat 30% OFF on Cabs',
                'body' => 'Use code ETIOPRIDE to save ₹30 on airport rides.',
                'type' => 'PROMO',
                'is_read' => false,
            ]);

            $notifications = collect([$defaultNotif]);
        }

        $data = $notifications->map(function ($n) {
            return [
                'id' => $n->notif_code ?? ('notif_' . str_pad($n->id, 2, '0', STR_PAD_LEFT)),
                'title' => $n->title,
                'body' => $n->body,
                'isRead' => (bool) $n->is_read,
                'type' => $n->type,
            ];
        })->values()->all();

        return $this->successResponse(
            $data,
            'User notifications retrieved successfully'
        );
    }

    /**
     * [API 52b / Ext] Mark All Notifications as Read
     * PATCH /api/v1/notifications/read-all
     * Headers: Authorization: Bearer <accessToken>
     */
    public function markAllAsRead(Request $request): JsonResponse
    {
        $user = auth('user-api')->user();
        if (! $user) {
            return $this->errorResponse('Unauthenticated user.', 401, 'UNAUTHORIZED');
        }

        UserNotification::where(function ($q) use ($user) {
            $q->where('user_id', $user->id)->orWhereNull('user_id');
        })
            ->where(function ($q) {
                $q->where('is_read', false)->orWhereNull('is_read');
            })
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        return response()->json([
            'success' => true,
            'statusCode' => 200,
            'message' => 'All notifications marked as read',
        ], 200);
    }

    /**
     * [API 52] Mark Notification as Read
     * PATCH /api/v1/notifications/{id}/read
     * Primary Flutter Screen: notifications_screen.dart
     */
    public function markNotificationAsRead(Request $request, string $id): JsonResponse
    {
        $user = auth('user-api')->user();
        if (! $user) {
            return $this->errorResponse('Unauthenticated user.', 401, 'UNAUTHORIZED');
        }

        $notif = UserNotification::where(function ($q) use ($user) {
            $q->where('user_id', $user->id)->orWhereNull('user_id');
        })
            ->where(function ($q) use ($id) {
                $q->where('notif_code', $id)->orWhere('id', $id);
            })
            ->first();

        if (! $notif) {
            return $this->errorResponse("Notification '{$id}' not found.", 404, 'NOTIFICATION_NOT_FOUND');
        }

        $notif->update([
            'is_read' => true,
            'read_at' => now(),
        ]);

        return $this->successResponse(
            null,
            'Notification marked as read'
        );
    }

    /**
     * [API 52c / Ext] Delete Single Notification
     * DELETE /api/v1/notifications/{id}
     * Headers: Authorization: Bearer <accessToken>
     */
    public function destroy(Request $request, string $id): JsonResponse
    {
        $user = auth('user-api')->user();
        if (! $user) {
            return $this->errorResponse('Unauthenticated user.', 401, 'UNAUTHORIZED');
        }

        $notif = UserNotification::where(function ($q) use ($user) {
            $q->where('user_id', $user->id)->orWhereNull('user_id');
        })
            ->where(function ($q) use ($id) {
                $q->where('notif_code', $id)->orWhere('id', $id);
            })
            ->first();

        if (! $notif) {
            return $this->errorResponse("Notification '{$id}' not found.", 404, 'NOTIFICATION_NOT_FOUND');
        }

        $notif->delete();

        return response()->json([
            'success' => true,
            'statusCode' => 200,
            'message' => 'Notification deleted successfully',
        ], 200);
    }

    /**
     * [API 52d / Ext] Clear All Notifications
     * DELETE /api/v1/notifications
     * Headers: Authorization: Bearer <accessToken>
     */
    public function clearAll(Request $request): JsonResponse
    {
        $user = auth('user-api')->user();
        if (! $user) {
            return $this->errorResponse('Unauthenticated user.', 401, 'UNAUTHORIZED');
        }

        UserNotification::where(function ($q) use ($user) {
            $q->where('user_id', $user->id)->orWhereNull('user_id');
        })->delete();

        return response()->json([
            'success' => true,
            'statusCode' => 200,
            'message' => 'All notifications cleared',
        ], 200);
    }

    /**
     * [API 53] Get Categorized Support FAQs
     * GET /api/v1/support/faqs
     * Primary Flutter Screen: customer_support_screen.dart
     */
    public function getFaqs(Request $request): JsonResponse
    {
        $user = auth('user-api')->user();
        if (! $user) {
            return $this->errorResponse('Unauthenticated user.', 401, 'UNAUTHORIZED');
        }

        $dbFaqs = SupportFaq::where('is_active', true)
            ->where(function ($q) {
                $q->where('category', 'like', '%passenger%')
                    ->orWhere('category', 'like', '%user%')
                    ->orWhere('category', 'like', '%customer%')
                    ->orWhere('category', 'like', '%parcel%');
            })
            ->orderBy('order', 'asc')
            ->get();

        if ($dbFaqs->isEmpty()) {
            // Standard Master Contract FAQs for User Mobile Screen
            $faqs = [
                [
                    'question' => 'How long does it take for a delivery partner to arrive?',
                    'answer' => 'On average, Etiop express couriers reach within 10-15 minutes across Bhopal and Indore.',
                ],
                [
                    'question' => 'How does ₹5,000 Transit Protection work?',
                    'answer' => 'Every verified parcel is automatically insured up to ₹5,000 against loss or damage.',
                ],
                [
                    'question' => 'How are ride cancellation fees calculated?',
                    'answer' => 'Cancellations made within 3 minutes of driver allocation incur zero penalty. Post arrival, standard platform fee applies.',
                ],
                [
                    'question' => 'How do I top-up my in-app Etiop wallet?',
                    'answer' => 'Go to Profile > Wallet > Top Up to add money instantly via UPI, Debit/Credit Card or Net Banking.',
                ],
            ];
        } else {
            $faqs = $dbFaqs->map(function ($f) {
                return [
                    'question' => $f->question,
                    'answer' => $f->answer,
                ];
            })->values()->all();
        }

        return $this->successResponse(
            $faqs,
            'Categorized support FAQs retrieved successfully'
        );
    }

    /**
     * [API 54] Submit Customer Support Ticket
     * POST /api/v1/support/tickets
     * Primary Flutter Screen: customer_support_screen.dart
     */
    public function createTicket(Request $request): JsonResponse
    {
        $user = auth('user-api')->user();
        if (! $user) {
            return $this->errorResponse('Unauthenticated user.', 401, 'UNAUTHORIZED');
        }

        $validator = Validator::make($request->all(), [
            'orderId' => ['nullable', 'string', 'max:50'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:2000'],
            'evidenceUrl' => ['nullable', 'string'],
        ]);

        if ($validator->fails()) {
            return $this->errorResponse(
                'Invalid support ticket submission.',
                400,
                'VALIDATION_FAILED',
                $validator->errors()->toArray()
            );
        }

        $ticketCode = 'TCK-' . random_int(1000, 9999);
        $orderId = $request->input('orderId');
        $category = $request->input('category');

        $ticket = UserSupportTicket::create([
            'ticket_code' => $ticketCode,
            'user_id' => $user->id,
            'order_id' => $orderId,
            'category' => $category,
            'description' => $request->input('description'),
            'evidence_url' => $request->input('evidenceUrl'),
            'status' => 'Open',
        ]);

        // Dispatch admin bell notification
        AppNotification::create([
            'type' => 'support',
            'title' => "NEW SUPPORT TICKET: {$ticketCode}",
            'message' => "Customer {$user->name} raised a {$category} ticket for order {$orderId}.",
            'icon' => 'fa-solid fa-headset',
            'icon_bg' => '#eff6ff',
            'icon_color' => '#2563eb',
            'is_read' => false,
        ]);

        return $this->successResponse([
            'ticketId' => $ticketCode,
            'status' => 'Open',
            'message' => 'Ticket created. An agent will respond shortly.',
        ], 'Customer support ticket created successfully', 201);
    }

    /**
     * [API 55] Upload Support Evidence / Damage Photo
     * POST /api/v1/support/upload-evidence
     * Primary Flutter Screen: customer_support_screen.dart
     */
    public function uploadEvidence(Request $request): JsonResponse
    {
        $user = auth('user-api')->user();
        if (! $user) {
            return $this->errorResponse('Unauthenticated user.', 401, 'UNAUTHORIZED');
        }

        $validator = Validator::make($request->all(), [
            'file' => ['required', 'file', 'max:10240', 'mimes:jpeg,jpg,png,webp,pdf'],
        ]);

        if ($validator->fails()) {
            return $this->errorResponse(
                'Invalid evidence file. Please provide an image (JPEG, PNG, WEBP) or PDF up to 10MB.',
                400,
                'VALIDATION_FAILED',
                $validator->errors()->toArray()
            );
        }

        $file = $request->file('file');
        $extension = $file->getClientOriginalExtension() ?: 'jpg';
        $filename = 'evid_' . random_int(10000, 99999) . '.' . $extension;

        $targetDir = public_path('uploads/evidence');
        if (! File::isDirectory($targetDir)) {
            File::makeDirectory($targetDir, 0755, true, true);
        }

        $file->move($targetDir, $filename);

        $fileUrl = asset('uploads/evidence/' . $filename);

        return $this->successResponse([
            'fileUrl' => $fileUrl,
        ], 'Support evidence uploaded successfully');
    }
}
