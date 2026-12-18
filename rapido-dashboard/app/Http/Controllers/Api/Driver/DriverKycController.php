<?php

namespace App\Http\Controllers\Api\Driver;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DriverKycController extends Controller
{
    /**
     * Check KYC verification status.
     * GET /api/v1/driver/kyc/status
     */
    public function status(): JsonResponse
    {
        /** @var Driver $driver */
        $driver = auth('driver-api')->user();

        return response()->json([
            'success' => true,
            'message' => 'KYC status retrieved successfully.',
            'data' => [
                'status' => $driver->verification_status, // pending, under_review, verified, rejected
                'progress' => ($driver->kyc_step ?? 0) . '/4',
                'rejectionReason' => $driver->rejection_reason ?? null,
                'documents' => [
                    'aadharCard' => (bool) $driver->aadhar_card,
                    'drivingLicense' => (bool) ($driver->driving_license ?? $driver->license_document),
                    'vehicleRc' => (bool) ($driver->vehicle_rc ?? $driver->vehicle_document),
                    'driverSelfie' => (bool) $driver->driver_selfie,
                ],
            ],
        ], 200);
    }

    /**
     * Upload mandatory KYC documents.
     * POST /api/v1/driver/kyc/upload
     */
    public function upload(Request $request): JsonResponse
    {
        /** @var Driver $driver */
        $driver = auth('driver-api')->user();

        $request->validate([
            'aadhar_card' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'driving_license' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'vehicle_rc' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'driver_selfie' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:5120'],
        ]);

        $updates = [];
        $count = $driver->kyc_step ?? 0;

        if ($request->hasFile('aadhar_card')) {
            $updates['aadhar_card'] = $request->file('aadhar_card')->store('documents/kyc/aadhar', 'public');
            $count++;
        }
        if ($request->hasFile('driving_license')) {
            $path = $request->file('driving_license')->store('documents/kyc/license', 'public');
            $updates['driving_license'] = $path;
            $updates['license_document'] = $path;
            $count++;
        }
        if ($request->hasFile('vehicle_rc')) {
            $path = $request->file('vehicle_rc')->store('documents/kyc/rc', 'public');
            $updates['vehicle_rc'] = $path;
            $updates['vehicle_document'] = $path;
            $count++;
        }
        if ($request->hasFile('driver_selfie')) {
            $updates['driver_selfie'] = $request->file('driver_selfie')->store('documents/kyc/selfie', 'public');
            $count++;
        }

        $updates['kyc_step'] = min(4, $count);
        $updates['verification_status'] = 'under_review';

        $driver->update($updates);

        return response()->json([
            'success' => true,
            'message' => 'KYC documents uploaded successfully. Status moved to under review.',
            'data' => [
                'status' => 'under_review',
                'progress' => $updates['kyc_step'] . '/4',
            ],
        ], 200);
    }
}

