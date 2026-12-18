<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DriverController extends Controller
{
    /**
     * Display dedicated Captain KYC Approvals & Verification Desk.
     */
    public function kycApprovals(Request $request): View
    {
        $query = Driver::whereIn('verification_status', ['pending', 'under_review']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('vehicle_number', 'like', "%{$search}%")
                  ->orWhere('license_number', 'like', "%{$search}%");
            });
        }

        $drivers = $query->latest()->paginate(10)->withQueryString();

        return view('drivers.kyc_approvals', compact('drivers'));
    }

    /**
     * Display a listing of the drivers.
     */
    public function index(Request $request): View
    {
        $query = Driver::query();

        // Search by keyword
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('vehicle_number', 'like', "%{$search}%")
                  ->orWhere('license_number', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($status = $request->input('status')) {
            if (in_array($status, ['active', 'inactive'])) {
                $query->where('status', $status);
            }
        }

        // Filter by verification status
        if ($verification = $request->input('verification_status')) {
            if (in_array($verification, ['verified', 'pending', 'rejected'])) {
                $query->where('verification_status', $verification);
            }
        }

        // Filter by vehicle type
        if ($vehicleType = $request->input('vehicle_type')) {
            if (in_array($vehicleType, ['Bike', 'Auto', 'Car', 'Taxi'])) {
                $query->where('vehicle_type', $vehicleType);
            }
        }

        $drivers = $query->latest()->paginate(10)->withQueryString();

        return view('drivers.index', compact('drivers'));
    }

    /**
     * Show the form for creating a new driver.
     */
    public function create(): View
    {
        return view('drivers.create');
    }

    /**
     * Store a newly created driver in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:drivers,email'],
            'phone' => ['required', 'string', 'max:30'],
            'vehicle_type' => ['required', 'in:Bike,Auto,Car,Taxi'],
            'vehicle_model' => ['nullable', 'string', 'max:255'],
            'vehicle_number' => ['required', 'string', 'max:50'],
            'license_number' => ['required', 'string', 'max:50'],
            'status' => ['required', 'in:active,inactive'],
            'verification_status' => ['required', 'in:verified,pending,under_review,rejected'],
            'rating' => ['nullable', 'numeric', 'min:1', 'max:5'],
            'address' => ['nullable', 'string', 'max:500'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'aadhar_card' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'driving_license' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'license_document' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'vehicle_rc' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'vehicle_document' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'driver_selfie' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:5120'],
        ]);

        if (empty($validated['rating'])) {
            $validated['rating'] = 5.00;
        }

        if ($request->hasFile('avatar')) {
            $validated['avatar'] = $request->file('avatar')->store('documents/avatars', 'public');
        }

        if ($request->hasFile('aadhar_card')) {
            $validated['aadhar_card'] = $request->file('aadhar_card')->store('documents/kyc/aadhar', 'public');
        }

        if ($request->hasFile('driving_license')) {
            $path = $request->file('driving_license')->store('documents/kyc/license', 'public');
            $validated['driving_license'] = $path;
            $validated['license_document'] = $path;
        } elseif ($request->hasFile('license_document')) {
            $path = $request->file('license_document')->store('documents/licenses', 'public');
            $validated['license_document'] = $path;
            $validated['driving_license'] = $path;
        }

        if ($request->hasFile('vehicle_rc')) {
            $path = $request->file('vehicle_rc')->store('documents/kyc/rc', 'public');
            $validated['vehicle_rc'] = $path;
            $validated['vehicle_document'] = $path;
        } elseif ($request->hasFile('vehicle_document')) {
            $path = $request->file('vehicle_document')->store('documents/vehicles', 'public');
            $validated['vehicle_document'] = $path;
            $validated['vehicle_rc'] = $path;
        }

        if ($request->hasFile('driver_selfie')) {
            $validated['driver_selfie'] = $request->file('driver_selfie')->store('documents/kyc/selfie', 'public');
        }

        $step = 0;
        if (! empty($validated['aadhar_card'])) $step++;
        if (! empty($validated['driving_license']) || ! empty($validated['license_document'])) $step++;
        if (! empty($validated['vehicle_rc']) || ! empty($validated['vehicle_document'])) $step++;
        if (! empty($validated['driver_selfie'])) $step++;
        $validated['kyc_step'] = $step;

        $driver = Driver::create($validated);

        \App\Models\AppNotification::notify(
            title: "New Captain Onboarded",
            message: "Captain {$driver->name} registered with {$driver->vehicle_type} ({$driver->vehicle_number}).",
            type: 'driver',
            link: route('drivers.show', $driver)
        );

        return redirect()->route('drivers.index')
            ->with('success', 'Driver registered successfully.');
    }

    /**
     * Display a driver's uploaded KYC document securely inline in browser.
     * Bypasses shared-hosting symlink 403 restrictions on /storage/*.
     */
    public function viewDocument(Driver $driver, string $type): BinaryFileResponse|RedirectResponse
    {
        $rawPath = match ($type) {
            'avatar' => $driver->avatar ?: $driver->driver_selfie,
            'aadhar' => $driver->aadhar_card,
            'license' => $driver->driving_license ?: $driver->license_document,
            'rc' => $driver->vehicle_rc ?: $driver->vehicle_document,
            'selfie' => $driver->driver_selfie,
            default => null,
        };

        if (empty($rawPath)) {
            abort(404, 'Document not uploaded.');
        }

        if (str_starts_with($rawPath, 'http://') || str_starts_with($rawPath, 'https://')) {
            return redirect()->away($rawPath);
        }

        $normalized = ltrim(str_replace(['\\', "\0"], ['/', ''], $rawPath), '/');
        $normalized = preg_replace('#^(storage/|public/)#', '', $normalized);

        if ($normalized === '' || str_contains($normalized, '..')) {
            abort(404, 'Invalid document path.');
        }

        $fullPath = null;
        if (Storage::disk('public')->exists($normalized)) {
            $fullPath = Storage::disk('public')->path($normalized);
        } elseif (Storage::disk('local')->exists($normalized)) {
            $fullPath = Storage::disk('local')->path($normalized);
        } elseif (is_file(public_path('storage/' . $normalized))) {
            $fullPath = public_path('storage/' . $normalized);
        } elseif (is_file(public_path($normalized))) {
            $fullPath = public_path($normalized);
        }

        if (! $fullPath || ! is_file($fullPath)) {
            abort(404, 'Document file missing from storage.');
        }

        return response()->file($fullPath, [
            'Content-Disposition' => 'inline; filename="' . basename($fullPath) . '"',
            'Cache-Control' => 'private, max-age=3600',
        ]);
    }

    /**
     * Display the specified driver.
     */
    public function show(Driver $driver): View
    {
        $driver->load(['rides' => fn ($q) => $q->latest()->take(5), 'vehicles']);

        return view('drivers.show', compact('driver'));
    }

    /**
     * Show the form for editing the specified driver.
     */
    public function edit(Driver $driver): View
    {
        return view('drivers.edit', compact('driver'));
    }

    /**
     * Update the specified driver in storage.
     */
    public function update(Request $request, Driver $driver): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:drivers,email,' . $driver->id],
            'phone' => ['required', 'string', 'max:30'],
            'vehicle_type' => ['required', 'in:Bike,Auto,Car,Taxi'],
            'vehicle_model' => ['nullable', 'string', 'max:255'],
            'vehicle_number' => ['required', 'string', 'max:50'],
            'license_number' => ['required', 'string', 'max:50'],
            'status' => ['required', 'in:active,inactive'],
            'verification_status' => ['required', 'in:verified,pending,under_review,rejected'],
            'rating' => ['nullable', 'numeric', 'min:1', 'max:5'],
            'address' => ['nullable', 'string', 'max:500'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_avatar' => ['nullable', 'boolean'],
            'aadhar_card' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'driving_license' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'license_document' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'vehicle_rc' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'vehicle_document' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'driver_selfie' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:5120'],
        ]);

        if ($request->boolean('remove_avatar') && ! $request->hasFile('avatar')) {
            if ($driver->avatar && ! str_starts_with($driver->avatar, 'http')) {
                Storage::disk('public')->delete(ltrim(preg_replace('#^(storage/|public/)#', '', $driver->avatar), '/'));
            }
            $validated['avatar'] = null;
        }

        if ($request->hasFile('avatar')) {
            if ($driver->avatar && ! str_starts_with($driver->avatar, 'http')) {
                Storage::disk('public')->delete(ltrim(preg_replace('#^(storage/|public/)#', '', $driver->avatar), '/'));
            }
            $validated['avatar'] = $request->file('avatar')->store('documents/avatars', 'public');
        }

        if ($request->hasFile('aadhar_card')) {
            if ($driver->aadhar_card) {
                Storage::disk('public')->delete($driver->aadhar_card);
            }
            $validated['aadhar_card'] = $request->file('aadhar_card')->store('documents/kyc/aadhar', 'public');
        }

        if ($request->hasFile('driving_license')) {
            if ($driver->driving_license) {
                Storage::disk('public')->delete($driver->driving_license);
            }
            $path = $request->file('driving_license')->store('documents/kyc/license', 'public');
            $validated['driving_license'] = $path;
            $validated['license_document'] = $path;
        } elseif ($request->hasFile('license_document')) {
            if ($driver->license_document) {
                Storage::disk('public')->delete($driver->license_document);
            }
            $path = $request->file('license_document')->store('documents/licenses', 'public');
            $validated['license_document'] = $path;
            $validated['driving_license'] = $path;
        }

        if ($request->hasFile('vehicle_rc')) {
            if ($driver->vehicle_rc) {
                Storage::disk('public')->delete($driver->vehicle_rc);
            }
            $path = $request->file('vehicle_rc')->store('documents/kyc/rc', 'public');
            $validated['vehicle_rc'] = $path;
            $validated['vehicle_document'] = $path;
        } elseif ($request->hasFile('vehicle_document')) {
            if ($driver->vehicle_document) {
                Storage::disk('public')->delete($driver->vehicle_document);
            }
            $path = $request->file('vehicle_document')->store('documents/vehicles', 'public');
            $validated['vehicle_document'] = $path;
            $validated['vehicle_rc'] = $path;
        }

        if ($request->hasFile('driver_selfie')) {
            if ($driver->driver_selfie) {
                Storage::disk('public')->delete($driver->driver_selfie);
            }
            $validated['driver_selfie'] = $request->file('driver_selfie')->store('documents/kyc/selfie', 'public');
        }

        // Recompute KYC progress step
        $checkAadhar = $validated['aadhar_card'] ?? $driver->aadhar_card;
        $checkLicense = $validated['driving_license'] ?? $validated['license_document'] ?? $driver->driving_license ?? $driver->license_document;
        $checkRc = $validated['vehicle_rc'] ?? $validated['vehicle_document'] ?? $driver->vehicle_rc ?? $driver->vehicle_document;
        $checkSelfie = $validated['driver_selfie'] ?? $driver->driver_selfie;

        $step = 0;
        if (! empty($checkAadhar)) $step++;
        if (! empty($checkLicense)) $step++;
        if (! empty($checkRc)) $step++;
        if (! empty($checkSelfie)) $step++;
        $validated['kyc_step'] = $step;

        $driver->update($validated);

        return redirect()->route('drivers.kyc-approvals')
            ->with('success', "Captain {$driver->name} documents & KYC details updated successfully.");
    }

    /**
     * Remove the specified driver from storage.
     */
    public function destroy(Driver $driver): RedirectResponse
    {
        foreach ([$driver->avatar, $driver->license_document, $driver->vehicle_document, $driver->aadhar_card, $driver->driving_license, $driver->vehicle_rc, $driver->driver_selfie] as $file) {
            if ($file && ! str_starts_with($file, 'http')) {
                Storage::disk('public')->delete(ltrim(preg_replace('#^(storage/|public/)#', '', $file), '/'));
            }
        }

        $driver->delete();

        return redirect()->route('drivers.index')
            ->with('success', 'Driver removed successfully.');
    }

    /**
     * Toggle driver status (active/inactive).
     */
    public function toggleStatus(Driver $driver): RedirectResponse
    {
        $newStatus = $driver->status === 'active' ? 'inactive' : 'active';
        $driver->update(['status' => $newStatus]);

        return back()->with('success', "Driver status changed to {$newStatus}.");
    }

    /**
     * Update driver verification status.
     */
    public function updateVerification(Request $request, Driver $driver): RedirectResponse
    {
        $validated = $request->validate([
            'verification_status' => ['required', 'in:verified,pending,under_review,rejected'],
            'rejection_reason' => ['nullable', 'string', 'max:255'],
        ]);

        $driver->update($validated);

        \App\Models\AppNotification::notify(
            title: "Captain {$driver->name} " . ucfirst($driver->verification_status),
            message: "Driver documents and license verification updated to " . ucfirst($driver->verification_status) . ".",
            type: 'driver',
            link: route('drivers.show', $driver)
        );

        return back()->with('success', "Driver verification status updated to {$driver->verification_status}.");
    }

    /**
     * Export all drivers to CSV.
     */
    public function exportCsv(): StreamedResponse
    {
        $fileName = 'etiop_rapido_drivers_' . date('Y-m-d_His') . '.csv';
        $drivers = Driver::latest()->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ];

        $callback = function () use ($drivers) {
            $file = fopen('php://output', 'w');
            fputcsv($file, [
                'Driver ID',
                'Name',
                'Email',
                'Phone',
                'Vehicle Type',
                'Vehicle Model',
                'Plate Number',
                'License Number',
                'Rating',
                'Status',
                'Verification Status',
                'Registered Date',
            ], ',', '"', '\\');

            foreach ($drivers as $driver) {
                fputcsv($file, [
                    $driver->id,
                    $driver->name,
                    $driver->email,
                    $driver->phone,
                    $driver->vehicle_type,
                    $driver->vehicle_model ?? 'Standard',
                    $driver->vehicle_number,
                    $driver->license_number,
                    $driver->rating,
                    ucfirst($driver->status),
                    ucfirst($driver->verification_status),
                    $driver->created_at ? $driver->created_at->format('Y-m-d H:i:s') : '',
                ], ',', '"', '\\');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
