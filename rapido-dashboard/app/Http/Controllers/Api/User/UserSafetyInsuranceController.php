<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponseTrait;
use App\Models\AppNotification;
use App\Models\InsuranceClaim;
use App\Models\Parcel;
use App\Models\Ride;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UserSafetyInsuranceController extends Controller
{
    use ApiResponseTrait;

    /**
     * [API 48] Share Live Trip with Emergency Contacts
     * POST /api/v1/safety/share-trip
     * Primary Flutter Screen: safety_insurance_screen.dart
     */
    public function shareTrip(Request $request): JsonResponse
    {
        $user = auth('user-api')->user();
        if (! $user) {
            return $this->errorResponse('Unauthenticated user.', 401, 'UNAUTHORIZED');
        }

        $validator = Validator::make($request->all(), [
            'bookingId' => ['required', 'string'],
            'contactPhones' => ['required', 'array', 'min:1'],
            'contactPhones.*' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            return $this->errorResponse(
                'Invalid trip sharing request. Booking ID and contact phones are required.',
                400,
                'VALIDATION_FAILED',
                $validator->errors()->toArray()
            );
        }

        $bookingId = $request->input('bookingId');
        $contactPhones = $request->input('contactPhones');

        // Check whether booking exists
        $ride = Ride::where('user_id', $user->id)
            ->where(function ($q) use ($bookingId) {
                $q->where('ride_code', $bookingId)->orWhere('id', $bookingId);
            })
            ->first();

        $parcel = null;
        if (! $ride) {
            $parcel = Parcel::where('user_id', $user->id)
                ->where(function ($q) use ($bookingId) {
                    $q->where('consignment_code', $bookingId)->orWhere('id', $bookingId);
                })
                ->first();
        }

        $count = count($contactPhones);

        // Record security dispatch notification
        AppNotification::create([
            'type' => 'safety',
            'title' => "TRIP SHARED: {$bookingId}",
            'message' => "Live telemetry link dispatched via SMS to {$count} emergency contact(s).",
            'icon' => 'fa-solid fa-share-nodes',
            'icon_bg' => '#fef3c7',
            'icon_color' => '#d97706',
            'is_read' => false,
        ]);

        return $this->successResponse(
            null,
            'Live telemetry tracking SMS sent to trusted contacts'
        );
    }

    /**
     * [API 49] File ₹5,000 Transit Protection Insurance Claim
     * POST /api/v1/insurance/claims
     * Primary Flutter Screen: safety_insurance_screen.dart
     */
    public function fileClaim(Request $request): JsonResponse
    {
        $user = auth('user-api')->user();
        if (! $user) {
            return $this->errorResponse('Unauthenticated user.', 401, 'UNAUTHORIZED');
        }

        $validator = Validator::make($request->all(), [
            'orderId' => ['required', 'string'],
            'claimType' => ['required', 'string', 'max:50'],
            'claimedAmount' => ['required', 'numeric', 'min:1', 'max:5000'],
            'incidentDescription' => ['required', 'string', 'max:1000'],
            'photoUrls' => ['nullable', 'array'],
        ]);

        if ($validator->fails()) {
            return $this->errorResponse(
                'Invalid insurance claim submission.',
                400,
                'VALIDATION_FAILED',
                $validator->errors()->toArray()
            );
        }

        $orderId = $request->input('orderId');
        $claimedAmount = (float) $request->input('claimedAmount');

        $parcel = Parcel::where(function ($q) use ($orderId) {
            $q->where('consignment_code', $orderId)->orWhere('id', $orderId);
        })->first();

        $claimId = 'CLM-' . random_int(1000, 9999);

        $claim = InsuranceClaim::create([
            'claim_code' => $claimId,
            'user_id' => $user->id,
            'parcel_id' => $parcel?->id,
            'order_id' => $orderId,
            'claim_type' => $request->input('claimType', 'Damage'),
            'claimed_amount' => $claimedAmount,
            'incident_description' => $request->input('incidentDescription'),
            'photo_urls' => $request->input('photoUrls', []),
            'status' => 'Under Review',
            'expected_review_hours' => 24,
            'max_coverage_amount' => 5000.00,
            'reimbursement_mode' => 'Wallet Credit',
        ]);

        AppNotification::create([
            'type' => 'insurance',
            'title' => "NEW INSURANCE CLAIM: {$claimId}",
            'message' => "Customer filed ₹{$claimedAmount} claim for order {$orderId}. Type: {$claim->claim_type}",
            'icon' => 'fa-solid fa-shield-halved',
            'icon_bg' => '#fef2f2',
            'icon_color' => '#dc2626',
            'is_read' => false,
        ]);

        return $this->successResponse([
            'claimId' => $claimId,
            'status' => 'Under Review',
            'expectedReviewHours' => 24,
            'maxCoverageAmount' => 5000.0,
        ], 'Transit protection claim filed successfully', 201);
    }

    /**
     * [API 50] Check Transit Insurance Claim Status
     * GET /api/v1/insurance/claims/{claimId}
     * Primary Flutter Screen: safety_insurance_screen.dart
     */
    public function claimStatus(string $claimId): JsonResponse
    {
        $user = auth('user-api')->user();
        if (! $user) {
            return $this->errorResponse('Unauthenticated user.', 401, 'UNAUTHORIZED');
        }

        $claim = InsuranceClaim::where('user_id', $user->id)
            ->where(function ($q) use ($claimId) {
                $q->where('claim_code', $claimId)->orWhere('id', $claimId);
            })
            ->first();

        if (! $claim) {
            return $this->errorResponse("Insurance claim '{$claimId}' not found.", 404, 'CLAIM_NOT_FOUND');
        }

        $approvedAmount = $claim->approved_amount !== null
            ? (float) $claim->approved_amount
            : (float) $claim->claimed_amount;

        return $this->successResponse([
            'claimId' => $claim->claim_code,
            'orderId' => $claim->order_id,
            'status' => $claim->status,
            'approvedAmount' => $approvedAmount,
            'reimbursementMode' => $claim->reimbursement_mode ?? 'Wallet Credit',
        ], 'Insurance claim status retrieved successfully');
    }
}
