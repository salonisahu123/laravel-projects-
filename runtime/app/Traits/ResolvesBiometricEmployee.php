<?php

namespace App\Traits;

use App\Models\Employee;
use App\Models\EmployeeProfile;
use App\Models\BiometricDevice;
use App\Models\Business;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

trait ResolvesBiometricEmployee
{
    /**
     * Check if a Biometric Device exists by its Serial Number (sync_code).
     * If not found, automatically register/add the device in the database.
     * Updates device status to active and sets last_seen to now.
     */
    protected function getOrAddDevice(?string $sn, ?Request $request = null): ?BiometricDevice
    {
        if (empty($sn)) {
            return null;
        }

        $sn = trim($sn);

        try {
            $device = BiometricDevice::where('sync_code', $sn)->first();

            if ($device) {
                // Update device last seen, active status, and optional app_version
                $updateData = [
                    'last_seen' => now(),
                    'status' => 'active',
                ];

                $pushVer = $request ? ($request->query('pushver') ?? $request->input('pushver')) : null;
                if ($pushVer) {
                    $updateData['app_version'] = $pushVer;
                }
                if ($request && $request->ip()) {
                    $updateData['ip_address'] = $request->ip();
                }

                $device->update($updateData);
                Log::info("📡 [BIOMETRIC DEVICE FOUND] SN: '{$sn}', Name: '{$device->device_name}', Business ID: {$device->business_id}");
            } else {
                // Device does not exist in DB: Auto-enroll / add new machine!
                $business = Business::first();
                $businessId = $business ? $business->id : 1;
                $pushVer = $request ? ($request->query('pushver') ?? $request->input('pushver')) : null;

                $device = BiometricDevice::create([
                    'business_id' => $businessId,
                    'device_name' => 'Biometric Machine (' . $sn . ')',
                    'sync_code' => $sn,
                    'sync_pin' => '0000',
                    'ip_address' => $request ? $request->ip() : null,
                    'port' => 4370,
                    'timezone_offset' => '+05:30',
                    'last_seen' => now(),
                    'status' => 'active',
                    'app_version' => $pushVer ?? 'ADMS-Push',
                ]);

                Log::info("✨ [BIOMETRIC DEVICE AUTO-REGISTERED] Successfully created machine with SN: '{$sn}' for Business ID: {$businessId} (" . ($business ? $business->business_name : 'Default') . ")");
            }

            return $device;
        } catch (\Exception $e) {
            Log::error("❌ [BIOMETRIC DEVICE GET/ADD ERROR] SN '{$sn}': " . $e->getMessage());
            return BiometricDevice::where('sync_code', $sn)->first();
        }
    }

    /**
     * Safely log machine connection attempt without throwing any exceptions or breaking connectivity.
     */
    protected function safeLog(string $title, Request $request, ?string $sn = null, ?string $extra = null): void
    {
        try {
            $isSecure = $request->isSecure() ? 'HTTPS' : 'HTTP';
            $clientIp = $request->ip() ?? 'UNKNOWN_IP';
            $method = $request->method();
            $url = $request->fullUrl();

            // Sanitize raw body: UTF-8 conversion and truncate if too large
            $rawBody = '';
            try {
                $content = $request->getContent();
                if (empty($content)) {
                    $content = file_get_contents('php://input');
                }
                if (!empty($content)) {
                    if (strlen($content) > 4000) {
                        $rawBody = mb_convert_encoding(substr($content, 0, 4000), 'UTF-8', 'UTF-8') . "\n... [TRUNCATED " . strlen($content) . " bytes]";
                    } else {
                        $rawBody = mb_convert_encoding($content, 'UTF-8', 'UTF-8');
                    }
                } else {
                    $rawBody = '[EMPTY BODY]';
                }
            } catch (\Throwable $e) {
                $rawBody = '[CANNOT_READ_BODY: ' . $e->getMessage() . ']';
            }

            $query = [];
            try {
                $query = $request->query();
            } catch (\Throwable $e) {
                $query = ['error' => $e->getMessage()];
            }

            $headers = [];
            try {
                $headers = $request->headers->all();
            } catch (\Throwable $e) {
                $headers = ['error' => $e->getMessage()];
            }

            Log::info("================================================================================");
            Log::info("📡 [BIOMETRIC MACHINE CONNECTION ATTEMPT] {$title}");
            Log::info("Time: " . now()->toDateTimeString());
            Log::info("Client IP: {$clientIp}");
            Log::info("Protocol: {$method} via {$isSecure} (Port: " . $request->getPort() . ")");
            Log::info("Full URL: {$url}");
            Log::info("Machine Serial Number (SN): " . ($sn ?? 'NOT_PROVIDED'));
            if (!empty($query)) {
                Log::info("Query Parameters: " . json_encode($query, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT));
            }
            if (!empty($headers)) {
                Log::info("Headers: " . json_encode($headers, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT));
            }
            if ($extra) {
                Log::info("Details: {$extra}");
            }
            Log::info("Raw Body:\n{$rawBody}");
            Log::info("================================================================================");
        } catch (\Throwable $e) {
            // Absolute fail-safe: Even if logging fails completely, never crash the request
            @error_log("[BIOMETRIC MACHINE] Logging attempt failed: " . $e->getMessage());
        }
    }

    /**
     * Strictly & reliably find an Employee from a biometric machine input code.
     *
     * Rules:
     * 1. Matches strictly against EmployeeProfile.biometric_code.
     * 2. Scoped to the device's business_id first.
     * 3. Handles exact match, zero-padded/unpadded numeric variants (e.g., '101' <-> '0101'),
     *    and 'O' vs '0' character substitutions.
     * 4. Matches strictly by biometric_code ONLY. NEVER falls back to employee_code to prevent conflicts.
     * 5. NEVER performs loose substring/wildcard matches (e.g. LIKE '%num') or regex ends-with.
     * 6. NEVER automatically overwrites or corrupts an employee's biometric code in the database.
     */
    protected function findEmployeeByBiometricCode(string $rawCode, ?BiometricDevice $device = null): ?Employee
    {
        $code = trim($rawCode);
        if ($code === '') {
            return null;
        }

        $candidates = [$code];

        // 1. Substitution of letter 'O' with digit '0' and vice-versa (e.g. MSO243 <-> MS0243)
        $zeroVariant = preg_replace('/(?<=[a-zA-Z])O(?=\d)/i', '0', $code);
        if ($zeroVariant && !in_array($zeroVariant, $candidates, true)) {
            $candidates[] = $zeroVariant;
        }

        $oVariant = preg_replace('/(?<=[a-zA-Z])0(?=\d)/i', 'O', $code);
        if ($oVariant && !in_array($oVariant, $candidates, true)) {
            $candidates[] = $oVariant;
        }

        // 2. Pure numeric code variants (e.g. machine sends 101, DB has 0101 or vice versa)
        if (is_numeric($code)) {
            $unpadded = ltrim($code, '0');
            if ($unpadded === '') {
                $unpadded = '0';
            }
            $candidates[] = $unpadded;
            $candidates[] = str_pad($unpadded, 2, '0', STR_PAD_LEFT);
            $candidates[] = str_pad($unpadded, 3, '0', STR_PAD_LEFT);
            $candidates[] = str_pad($unpadded, 4, '0', STR_PAD_LEFT);
            $candidates[] = str_pad($unpadded, 5, '0', STR_PAD_LEFT);
            $candidates[] = str_pad($unpadded, 6, '0', STR_PAD_LEFT);
        }

        $candidates = array_values(array_unique(array_filter($candidates)));
        $businessId = $device?->business_id;

        // Step 1: When device belongs to a specific business, match STRICTLY by biometric_code within that business ONLY
        if ($businessId) {
            $profile = EmployeeProfile::with('employee')
                ->whereIn('biometric_code', $candidates)
                ->whereHas('employee', function ($q) use ($businessId) {
                    $q->where('business_id', $businessId);
                })
                ->first();

            if ($profile && $profile->employee) {
                Log::info("🎯 [BIOMETRIC MATCH] Employee matched strictly by Biometric Code '{$profile->biometric_code}' (Input: '{$rawCode}', Device Business: {$businessId}) -> {$profile->employee->first_name} {$profile->employee->last_name} (Code: {$profile->employee->employee_code})");
                return $profile->employee;
            }

            // DO NOT fallback to employee_code to prevent cross-employee collision!
            Log::warning("⚠️ [BIOMETRIC UNMATCHED] Biometric code '{$rawCode}' is not assigned to any employee profile in Business ID: {$businessId}. Skipping to prevent wrong attendance conflict.");
            return null;
        }

        // Step 2: Fallback for generic/unassigned devices (no business_id assigned) - STRICTLY by biometric_code ONLY
        $profile = EmployeeProfile::with('employee')
            ->whereIn('biometric_code', $candidates)
            ->first();

        if ($profile && $profile->employee) {
            Log::info("🎯 [BIOMETRIC MATCH GLOBAL] Employee matched strictly by Biometric Code '{$profile->biometric_code}' (Input: '{$rawCode}') -> {$profile->employee->first_name} {$profile->employee->last_name} (Code: {$profile->employee->employee_code})");
            return $profile->employee;
        }

        // NOT FOUND: Log warning and safely return null (PREVENTS WRONG ATTENDANCE!)
        Log::warning("⚠️ [BIOMETRIC UNMATCHED] No employee profile found with biometric_code: '{$rawCode}'. Attendance ignored to prevent wrong record.");

        return null;
    }
}
