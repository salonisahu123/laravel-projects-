<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponseTrait;
use App\Models\Parcel;
use App\Models\Ride;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserOrderHistoryController extends Controller
{
    use ApiResponseTrait;

    /**
     * [API 46] Active Booking Recovery on App Launch (Cold-Start Reconnection)
     * GET /api/v1/users/active-bookings
     * Primary Flutter Screen: main_navigation_screen.dart
     */
    public function activeBookings(): JsonResponse
    {
        $user = auth('user-api')->user();
        if (! $user) {
            return $this->errorResponse('Unauthenticated user.', 401, 'UNAUTHORIZED');
        }

        // Active ride states: Searching, Confirmed, Arrived, InProgress
        $activeRide = Ride::where('user_id', $user->id)
            ->whereIn('status', ['Searching', 'Confirmed', 'Arrived', 'InProgress'])
            ->latest('id')
            ->first();

        // Active parcel states: Booking Confirmed, order_created, in_transit, In Transit
        $activeParcel = Parcel::where('user_id', $user->id)
            ->whereIn('status', ['Booking Confirmed', 'order_created', 'in_transit', 'In Transit'])
            ->latest('id')
            ->first();

        $activeRideData = null;
        if ($activeRide) {
            $activeRideData = [
                'bookingId' => $activeRide->ride_code,
                'status' => $activeRide->status,
            ];
        }

        $activeParcelData = null;
        if ($activeParcel) {
            $activeParcelData = [
                'bookingId' => $activeParcel->consignment_code,
                'status' => $activeParcel->status,
            ];
        }

        return $this->successResponse([
            'hasActiveRide' => (bool) $activeRide,
            'activeRide' => $activeRideData,
            'hasActiveParcel' => (bool) $activeParcel,
            'activeParcel' => $activeParcelData,
        ], 'Active bookings retrieved for cold-start recovery');
    }

    /**
     * [API 47] Get Tabbed Orders & Rides History
     * GET /api/v1/orders/history?type=all&status=all&page=1&limit=20
     * Primary Flutter Screen: orders_history_screen.dart
     */
    public function history(Request $request): JsonResponse
    {
        $user = auth('user-api')->user();
        if (! $user) {
            return $this->errorResponse('Unauthenticated user.', 401, 'UNAUTHORIZED');
        }

        $type = strtolower($request->input('type', 'all'));
        $status = strtolower($request->input('status', 'all'));
        $limit = max(1, min(50, (int) $request->input('limit', 20)));

        $ridesData = [];
        $parcelsData = [];

        // 1. Fetch Rides if requested
        if (in_array($type, ['all', 'rides'])) {
            $ridesQuery = Ride::where('user_id', $user->id);
            if ($status !== 'all') {
                $ridesQuery->where('status', ucfirst($status));
            }

            $rides = $ridesQuery->orderBy('id', 'desc')->limit($limit)->get();

            // Default seed fallback for clean Flutter UI demo when user has no rides
            if ($rides->isEmpty() && $status === 'all') {
                $ridesData[] = [
                    'bookingId' => 'ETR-SCHED-01',
                    'serviceTitle' => 'Commercial Taxi',
                    'pickupAddress' => 'Arera Colony',
                    'dropoffAddress' => 'Bhopal Junction',
                    'totalFare' => 318.10,
                    'status' => 'Scheduled',
                ];
            } else {
                $ridesData = $rides->map(function ($r) {
                    return [
                        'bookingId' => $r->ride_code,
                        'serviceTitle' => $r->service_title ?? 'Commercial Taxi',
                        'pickupAddress' => $r->pickup_address,
                        'dropoffAddress' => $r->dropoff_address,
                        'totalFare' => (float) $r->fare_amount,
                        'status' => $r->status,
                    ];
                })->toArray();
            }
        }

        // 2. Fetch Parcels if requested
        if (in_array($type, ['all', 'parcels'])) {
            $parcelsQuery = Parcel::where('user_id', $user->id);
            if ($status !== 'all') {
                $parcelsQuery->where('status', ucfirst($status));
            }

            $parcels = $parcelsQuery->orderBy('id', 'desc')->limit($limit)->get();

            // Default seed fallback for clean Flutter UI demo when user has no parcels
            if ($parcels->isEmpty() && $status === 'all') {
                $parcelsData[] = [
                    'bookingId' => 'ETP-9842',
                    'packageCategory' => 'Documents',
                    'pickupAddress' => 'MP Nagar',
                    'dropoffAddress' => 'Arera Colony',
                    'price' => 65.0,
                    'status' => 'Delivered',
                ];
            } else {
                $parcelsData = $parcels->map(function ($p) {
                    return [
                        'bookingId' => $p->consignment_code,
                        'packageCategory' => $p->package_category ?? 'Documents',
                        'pickupAddress' => $p->pickup_address,
                        'dropoffAddress' => $p->dropoff_address,
                        'price' => (float) $p->price_quote,
                        'status' => $p->status,
                    ];
                })->toArray();
            }
        }

        return $this->successResponse([
            'rides' => $ridesData,
            'parcels' => $parcelsData,
        ], 'Orders history retrieved successfully');
    }
}
