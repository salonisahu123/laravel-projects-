<?php

namespace App\Http\Controllers\Api\Driver;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DriverProfileController extends Controller
{
    /**
     * Handle Get or Post Driver Profile gracefully.
     * GET|POST /api/v1/driver/profile
     */
    public function handleProfile(Request $request): JsonResponse
    {
        if ($request->isMethod('post') && ($request->has('name') || $request->has('email') || $request->has('emergencyContact') || $request->hasFile('avatar') || $request->hasFile('profileImage'))) {
            return $this->update($request);
        }

        return $this->show();
    }

    /**
     * Get Driver Profile.
     * GET /api/v1/driver/profile
     */
    public function show(): JsonResponse
    {
        /** @var Driver $driver */
        $driver = auth('driver-api')->user();

        return response()->json([
            'success' => true,
            'message' => 'Driver profile retrieved successfully.',
            'data' => [
                'id' => $driver->id,
                'name' => $driver->name,
                'email' => $driver->email,
                'phone' => $driver->phone,
                'avatar' => $driver->avatar
                    ? (str_starts_with($driver->avatar, 'http') ? $driver->avatar : asset('storage/' . ltrim($driver->avatar, '/')))
                    : null,
                'rating' => (float) $driver->rating,
                'city' => $driver->city ?? 'Addis Ababa',
                'emergencyContact' => $driver->emergency_contact,
                'verificationStatus' => $driver->verification_status,
                'isOnline' => (bool) $driver->is_online,
                'verifiedBadges' => [
                    'licenseVerified' => $driver->verification_status === 'verified',
                    'policeVerification' => true,
                    'topRated' => $driver->rating >= 4.8,
                ],
                'vehicle' => [
                    'type' => $driver->vehicle_type,
                    'model' => $driver->vehicle_model ?? 'Standard',
                    'plateNumber' => $driver->vehicle_number,
                ],
            ],
        ], 200);
    }

    /**
     * Update Driver Profile.
     * PUT /api/v1/driver/profile
     */
    public function update(Request $request): JsonResponse
    {
        /** @var Driver $driver */
        $driver = auth('driver-api')->user();

        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'unique:drivers,email,' . $driver->id],
            'emergencyContact' => ['nullable', 'string', 'max:30'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'profileImage' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $updates = [];
        if (isset($validated['name'])) $updates['name'] = $validated['name'];
        if (isset($validated['email'])) $updates['email'] = $validated['email'];
        if (isset($validated['emergencyContact'])) $updates['emergency_contact'] = $validated['emergencyContact'];

        $avatarFile = $request->file('avatar') ?? $request->file('profileImage');
        if ($avatarFile) {
            if ($driver->avatar && ! str_starts_with($driver->avatar, 'http')) {
                Storage::disk('public')->delete(ltrim(preg_replace('#^(storage/|public/)#', '', $driver->avatar), '/'));
            }
            $updates['avatar'] = $avatarFile->store('documents/avatars', 'public');
        }

        $driver->update($updates);

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully.',
            'data' => [
                'name' => $driver->name,
                'email' => $driver->email,
                'emergencyContact' => $driver->emergency_contact,
                'avatar' => $driver->avatar
                    ? (str_starts_with($driver->avatar, 'http') ? $driver->avatar : asset('storage/' . ltrim($driver->avatar, '/')))
                    : null,
            ],
        ], 200);
    }
}

