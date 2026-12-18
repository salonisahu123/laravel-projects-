<?php

namespace App\Http\Controllers\Api\Driver;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\DriverVehicle;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DriverVehicleController extends Controller
{
    /**
     * List registered vehicles (Rapido rule: max 2 vehicles).
     * GET /api/v1/driver/vehicles
     */
    public function index(): JsonResponse
    {
        /** @var Driver $driver */
        $driver = auth('driver-api')->user();

        // Seed primary vehicle from driver profile if vehicle table is empty
        if ($driver->vehicles()->count() === 0 && ! empty($driver->vehicle_number)) {
            $driver->vehicles()->create([
                'category' => $driver->vehicle_type ?? 'Bike',
                'model' => $driver->vehicle_model ?? 'Standard Model',
                'plate_number' => $driver->vehicle_number,
                'is_active' => true,
                'is_verified' => $driver->verification_status === 'verified',
            ]);
        }

        $vehicles = $driver->vehicles()->orderBy('is_active', 'desc')->get();

        return response()->json([
            'success' => true,
            'message' => 'Registered vehicles retrieved successfully.',
            'maxVehiclesAllowed' => 2,
            'currentCount' => $vehicles->count(),
            'canAddSecondary' => $vehicles->count() < 2,
            'data' => $vehicles->map(fn (DriverVehicle $v) => [
                'id' => $v->id,
                'category' => $v->category,
                'model' => $v->model,
                'plateNumber' => $v->plate_number,
                'rcDocument' => $v->rc_document,
                'isActive' => (bool) $v->is_active,
                'isVerified' => (bool) $v->is_verified,
                'createdAt' => $v->created_at?->toIso8601String(),
            ]),
        ], 200);
    }

    /**
     * Register secondary vehicle (Category, Model, Plate Number).
     * Rapido Rule: Maximum 2 vehicles allowed per captain.
     * POST /api/v1/driver/vehicles
     */
    public function store(Request $request): JsonResponse
    {
        /** @var Driver $driver */
        $driver = auth('driver-api')->user();

        // Seed primary vehicle if table is empty
        if ($driver->vehicles()->count() === 0 && ! empty($driver->vehicle_number)) {
            $driver->vehicles()->create([
                'category' => $driver->vehicle_type ?? 'Bike',
                'model' => $driver->vehicle_model ?? 'Standard Model',
                'plate_number' => $driver->vehicle_number,
                'is_active' => true,
                'is_verified' => $driver->verification_status === 'verified',
            ]);
        }

        // Enforce Rapido Rule: max 2 vehicles
        if ($driver->vehicles()->count() >= 2) {
            return response()->json([
                'success' => false,
                'message' => 'Maximum 2 vehicles allowed per captain as per Etiop Rapido policy. Please remove an existing vehicle to register a new one.',
                'currentCount' => $driver->vehicles()->count(),
                'maxAllowed' => 2,
            ], 422);
        }

        $validated = $request->validate([
            'category' => ['nullable', 'string', 'in:Bike,Auto,Car,Taxi'],
            'vehicleType' => ['nullable', 'string', 'in:Bike,Auto,Car,Taxi'],
            'model' => ['required', 'string', 'max:255'],
            'plateNumber' => ['required', 'string', 'max:50'],
            'rcDocument' => ['nullable', 'string'],
            'rc_document' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ]);

        $category = $validated['category'] ?? $validated['vehicleType'] ?? 'Bike';
        $plateNumber = strtoupper(trim($validated['plateNumber']));

        // Handle RC file upload if provided
        $rcPath = null;
        if ($request->hasFile('rc_document')) {
            $rcPath = $request->file('rc_document')->store('documents/vehicles/rc', 'public');
        } elseif (! empty($validated['rcDocument'])) {
            $rcPath = $validated['rcDocument'];
        }

        $vehicle = $driver->vehicles()->create([
            'category' => $category,
            'model' => $validated['model'],
            'plate_number' => $plateNumber,
            'rc_document' => $rcPath,
            'is_active' => false,
            'is_verified' => false,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Secondary vehicle submitted for document verification.',
            'data' => [
                'id' => $vehicle->id,
                'category' => $vehicle->category,
                'model' => $vehicle->model,
                'plateNumber' => $vehicle->plate_number,
                'rcDocument' => $vehicle->rc_document,
                'isActive' => false,
                'isVerified' => false,
                'status' => 'pending_verification',
            ],
        ], 201);
    }

    /**
     * Switch active vehicle indicator.
     * PATCH /api/v1/driver/vehicles/{id}/set-active
     */
    public function setActive(string $id): JsonResponse
    {
        /** @var Driver $driver */
        $driver = auth('driver-api')->user();

        $vehicle = $driver->vehicles()->where('id', $id)->first();
        if (! $vehicle) {
            return response()->json([
                'success' => false,
                'message' => "Vehicle #{$id} not found in your registered fleet.",
            ], 404);
        }

        // Deactivate all vehicles for this captain
        $driver->vehicles()->update(['is_active' => false]);

        // Activate selected vehicle
        $vehicle->update(['is_active' => true]);

        // Sync driver profile active vehicle details
        $driver->update([
            'active_vehicle_id' => (string) $vehicle->id,
            'vehicle_type' => $vehicle->category,
            'vehicle_model' => $vehicle->model,
            'vehicle_number' => $vehicle->plate_number,
        ]);

        return response()->json([
            'success' => true,
            'message' => "Vehicle {$vehicle->model} ({$vehicle->plate_number}) is now set as your ACTIVE duty vehicle.",
            'data' => [
                'activeVehicleId' => $vehicle->id,
                'category' => $vehicle->category,
                'model' => $vehicle->model,
                'plateNumber' => $vehicle->plate_number,
                'isActive' => true,
            ],
        ], 200);
    }

    /**
     * Save vehicle details changes.
     * PUT|POST /api/v1/driver/vehicles/{id}
     */
    public function update(Request $request, string $id): JsonResponse
    {
        /** @var Driver $driver */
        $driver = auth('driver-api')->user();

        $vehicle = $driver->vehicles()->where('id', $id)->first();
        if (! $vehicle) {
            return response()->json([
                'success' => false,
                'message' => "Vehicle #{$id} not found in your fleet.",
            ], 404);
        }

        $validated = $request->validate([
            'category' => ['nullable', 'string', 'in:Bike,Auto,Car,Taxi'],
            'vehicleType' => ['nullable', 'string', 'in:Bike,Auto,Car,Taxi'],
            'model' => ['nullable', 'string', 'max:255'],
            'plateNumber' => ['nullable', 'string', 'max:50'],
        ]);

        $updates = [];
        if (! empty($validated['category']) || ! empty($validated['vehicleType'])) {
            $updates['category'] = $validated['category'] ?? $validated['vehicleType'];
        }
        if (! empty($validated['model'])) {
            $updates['model'] = $validated['model'];
        }
        if (! empty($validated['plateNumber'])) {
            $updates['plate_number'] = strtoupper(trim($validated['plateNumber']));
        }

        if (! empty($updates)) {
            $vehicle->update($updates);

            // If active, sync driver profile as well
            if ($vehicle->is_active) {
                $driverUpdates = [];
                if (isset($updates['category'])) {
                    $driverUpdates['vehicle_type'] = $updates['category'];
                }
                if (isset($updates['model'])) {
                    $driverUpdates['vehicle_model'] = $updates['model'];
                }
                if (isset($updates['plate_number'])) {
                    $driverUpdates['vehicle_number'] = $updates['plate_number'];
                }
                $driver->update($driverUpdates);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Vehicle details updated successfully.',
            'data' => [
                'id' => $vehicle->id,
                'category' => $vehicle->category,
                'model' => $vehicle->model,
                'plateNumber' => $vehicle->plate_number,
                'isActive' => (bool) $vehicle->is_active,
                'isVerified' => (bool) $vehicle->is_verified,
            ],
        ], 200);
    }

    /**
     * Remove secondary vehicle.
     * DELETE /api/v1/driver/vehicles/{id}
     */
    public function destroy(string $id): JsonResponse
    {
        /** @var Driver $driver */
        $driver = auth('driver-api')->user();

        $vehicle = $driver->vehicles()->where('id', $id)->first();
        if (! $vehicle) {
            return response()->json([
                'success' => false,
                'message' => "Vehicle #{$id} not found in your fleet.",
            ], 404);
        }

        // If the vehicle being removed is currently active, automatically fallback to the remaining vehicle
        if ($vehicle->is_active) {
            $otherVehicle = $driver->vehicles()->where('id', '!=', $vehicle->id)->first();
            if ($otherVehicle) {
                $otherVehicle->update(['is_active' => true]);
                $driver->update([
                    'active_vehicle_id' => (string) $otherVehicle->id,
                    'vehicle_type' => $otherVehicle->category,
                    'vehicle_model' => $otherVehicle->model,
                    'vehicle_number' => $otherVehicle->plate_number,
                ]);
            }
        }

        $vehicle->delete();

        return response()->json([
            'success' => true,
            'message' => 'Secondary vehicle removed from your fleet.',
            'remainingVehicles' => $driver->vehicles()->count(),
        ], 200);
    }
}
