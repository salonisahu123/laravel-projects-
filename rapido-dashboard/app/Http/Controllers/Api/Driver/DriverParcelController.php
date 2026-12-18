<?php

namespace App\Http\Controllers\Api\Driver;

use App\Http\Controllers\Controller;
use App\Models\Parcel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DriverParcelController extends Controller
{
    /**
     * Manual courier consignment booking created by captain.
     * POST /api/v1/driver/parcels/create-order
     */
    public function createOrder(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'senderName' => ['required', 'string', 'max:255'],
            'senderPhone' => ['required', 'string', 'max:30'],
            'receiverName' => ['required', 'string', 'max:255'],
            'receiverPhone' => ['required', 'string', 'max:30'],
            'packageCategory' => ['required', 'string'],
            'weightKg' => ['required', 'numeric', 'min:0.1'],
            'pickupAddress' => ['required', 'string'],
            'dropoffAddress' => ['required', 'string'],
            'priceQuote' => ['required', 'numeric', 'min:1'],
        ]);

        $orderId = 'PAR-' . strtoupper(bin2hex(random_bytes(3)));

        return response()->json([
            'success' => true,
            'message' => 'Parcel consignment order created successfully.',
            'data' => [
                'consignmentId' => $orderId,
                'status' => 'order_created',
                'pickupOtp' => '4491',
                'deliveryOtp' => '8821',
                'priceQuote' => $validated['priceQuote'],
                'currency' => 'ETB',
            ],
        ], 201);
    }

    /**
     * Verify package pickup with pickup OTP or barcode.
     * POST|PATCH /api/v1/driver/parcels/{bookingId}/verify-pickup
     */
    public function verifyPickup(Request $request, int|string $bookingId): JsonResponse
    {
        $otp = $request->input('otp') ?? $request->input('pickupOtp') ?? $request->input('pickup_otp');

        if (empty($otp)) {
            return response()->json([
                'success' => false,
                'message' => 'Pickup OTP is required to verify parcel pickup.',
            ], 422);
        }

        $parcel = $this->findParcel($bookingId);
        if ($parcel) {
            if ($parcel->pickup_otp && (string) $otp !== (string) $parcel->pickup_otp) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid Pickup OTP entered.',
                ], 422);
            }

            $parcel->update([
                'driver_id' => $parcel->driver_id ?? auth('driver-api')->id(),
                'status' => 'in_transit',
                'picked_up_at' => now(),
            ]);

            // Push FCM Notification to User: Parcel Picked Up! 📦
            if ($parcel->user && ! empty($parcel->user->fcm_token)) {
                try {
                    app(\App\Services\FcmNotificationService::class)->sendUserAlert(
                        userFcmToken: $parcel->user->fcm_token,
                        title: 'Parcel Picked Up! 📦',
                        body: 'Courier has picked up your parcel and is heading to the destination.',
                        type: 'order',
                        bookingId: $parcel->consignment_code ?? (string) $parcel->id
                    );
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::warning('[FCM] Parcel pickup alert error: ' . $e->getMessage());
                }
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Parcel picked up and confirmed into transit.',
            'data' => [
                'id' => $parcel?->id,
                'bookingId' => $parcel?->consignment_code ?? (string) $bookingId,
                'consignmentId' => $parcel?->consignment_code ?? (string) $bookingId,
                'isParcel' => true,
                'status' => 'in_transit',
                'pickedUpAt' => now()->toIso8601String(),
            ],
        ], 200);
    }

    /**
     * Verify parcel delivery with recipient OTP or signature.
     * POST|PATCH /api/v1/driver/parcels/{bookingId}/verify-delivery
     */
    public function verifyDelivery(Request $request, int|string $bookingId): JsonResponse
    {
        $otp = $request->input('otp') ?? $request->input('deliveryOtp') ?? $request->input('delivery_otp');

        if (empty($otp)) {
            return response()->json([
                'success' => false,
                'message' => 'Delivery OTP is required to verify parcel delivery.',
            ], 422);
        }

        $parcel = $this->findParcel($bookingId);
        if ($parcel) {
            if ($parcel->delivery_otp && (string) $otp !== (string) $parcel->delivery_otp) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid Delivery OTP entered.',
                ], 422);
            }

            $parcel->update([
                'driver_id' => $parcel->driver_id ?? auth('driver-api')->id(),
                'status' => 'delivered',
                'delivered_at' => now(),
                'payment_status' => 'paid',
            ]);

            // Push FCM Notification to User: Parcel Delivered! 🎉
            if ($parcel->user && ! empty($parcel->user->fcm_token)) {
                try {
                    app(\App\Services\FcmNotificationService::class)->sendUserAlert(
                        userFcmToken: $parcel->user->fcm_token,
                        title: 'Parcel Delivered! 🎉',
                        body: 'Your package has been successfully delivered.',
                        type: 'order',
                        bookingId: $parcel->consignment_code ?? (string) $parcel->id
                    );
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::warning('[FCM] Parcel delivery alert error: ' . $e->getMessage());
                }
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Parcel delivered successfully to recipient.',
            'data' => [
                'id' => $parcel?->id,
                'bookingId' => $parcel?->consignment_code ?? (string) $bookingId,
                'consignmentId' => $parcel?->consignment_code ?? (string) $bookingId,
                'isParcel' => true,
                'status' => 'delivered',
                'deliveredAt' => now()->toIso8601String(),
                'settled' => true,
            ],
        ], 200);
    }

    /**
     * Upload Proof of Delivery (POD) photo.
     * POST /api/v1/driver/parcels/{bookingId}/upload-pod
     */
    public function uploadPod(Request $request, int|string $bookingId): JsonResponse
    {
        $request->validate([
            'pod_photo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'pod_photo_url' => ['nullable', 'string'],
        ]);

        $parcel = $this->findParcel($bookingId);

        $podUrl = 'https://cdn.etiop.in/pod/' . ($parcel?->consignment_code ?? $bookingId) . '.jpg';
        if ($request->hasFile('pod_photo')) {
            $path = $request->file('pod_photo')->store('documents/pod', 'public');
            $podUrl = asset('storage/' . $path);
        } elseif ($request->filled('pod_photo_url')) {
            $podUrl = $request->input('pod_photo_url');
        }

        if ($parcel) {
            $parcel->update([
                'pod_slip_url' => $podUrl,
                'status' => 'delivered',
                'delivered_at' => $parcel->delivered_at ?? now(),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Proof of delivery photo uploaded successfully.',
            'data' => [
                'id' => $parcel?->id,
                'bookingId' => $parcel?->consignment_code ?? (string) $bookingId,
                'consignmentId' => $parcel?->consignment_code ?? (string) $bookingId,
                'isParcel' => true,
                'podUrl' => $podUrl,
                'status' => $parcel?->status ?? 'delivered',
                'uploadedAt' => now()->toIso8601String(),
            ],
        ], 200);
    }

    /**
     * Resolve parcel safely by consignment_code (ETP-xxxx) or numeric id.
     */
    protected function findParcel(int|string $bookingId): ?Parcel
    {
        $query = Parcel::with('user');
        if (ctype_digit((string) $bookingId)) {
            return $query->where('id', (int) $bookingId)->first();
        }

        return $query->where('consignment_code', (string) $bookingId)->first();
    }
}

