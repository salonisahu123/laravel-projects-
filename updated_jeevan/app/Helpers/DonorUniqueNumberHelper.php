<?php

namespace App\Helpers;

use App\Models\Donor;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DonorUniqueNumberHelper
{
    /**
     * Generate a unique donor number based on blood bank settings and donor type.
     *
     * @param  User   $bloodBank  The authenticated blood bank user (owner of the donor).
     * @param  string $donorType The donor_type field value (e.g., 'INHOUSE', 'CAMP', 'APHERESIS', 'IMPORT')
     * @return string
     */
    public static function generate(User $bloodBank, string $donorType): string
    {
        $basePrefix = $bloodBank->donor_id_prefix ?? 'PVB';
        $year = now()->format('y'); // e.g. 26
        $upperType = strtoupper(trim($donorType));

        // Determine donor type prefix
        $typePrefix = '';
        $useIndependent = false;

        switch ($upperType) {
            case 'CAMP':
                $typePrefix = $bloodBank->camp_prefix ?? 'C';
                break;
            case 'APHERESIS':
                $typePrefix = $bloodBank->apheresis_prefix ?? 'A';
                $useIndependent = (bool) ($bloodBank->apheresis_independent_sequence ?? false);
                break;
            case 'IMPORT':
            case 'IMPORT DATA':
            case 'BLOOD UPLOAD':
                $typePrefix = $bloodBank->import_prefix ?? 'L';
                break;
            case 'INHOUSE':
            case 'IN-HOUSE':
            case 'VOLUNTARY':
            case 'WALK-IN':
            case 'REPLACEMENT':
            default:
                $typePrefix = $bloodBank->inhouse_prefix ?? 'I';
                break;
        }

        return DB::transaction(function () use ($bloodBank, $basePrefix, $year, $typePrefix, $useIndependent, $upperType) {
            $normalizedCompany = strtolower(str_replace(' ', '', $bloodBank->blood_bank_name));

            if ($upperType === 'IMPORT' || $upperType === 'IMPORT DATA' || $upperType === 'BLOOD UPLOAD') {
                // Blood Upload / Import format: {basePrefix}{year}-{typePrefix}{00001} (e.g. ABC26-L00001)
                $dashPrefix = $basePrefix . $year . '-';
                $importPrefix = $dashPrefix . ($typePrefix ?: 'L');
                $lastRecord = DB::table('donors')
                    ->whereRaw("LOWER(REPLACE(blood_bank_name,' ','')) = ?", [$normalizedCompany])
                    ->where('unique_number', 'LIKE', $importPrefix . '%')
                    ->orderByRaw('CAST(SUBSTRING(unique_number, ' . (strlen($importPrefix) + 1) . ') AS UNSIGNED) DESC')
                    ->lockForUpdate()
                    ->first();

                $lastNumber = 0;
                if ($lastRecord && preg_match('/(\d+)$/', $lastRecord->unique_number, $m)) {
                    $lastNumber = (int) $m[1];
                }

                $nextNumber = $lastNumber + 1;
                $unique = $importPrefix . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);

                while (Donor::where('unique_number', $unique)->exists()) {
                    $nextNumber++;
                    $unique = $importPrefix . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
                }

                Log::info('Generated blood upload unique number', ['unique' => $unique, 'blood_bank' => $bloodBank->blood_bank_name]);
                return $unique;
            }

            // For Standard In-House, Camp, and Apheresis:
            // Format: {basePrefix}{year}-{typePrefix}{00001} (e.g. ABC26-RBC-I00001 or PVB26-C00003 or PVB26-00001)
            $dashPrefix = $basePrefix . $year . '-';

            if ($useIndependent && $upperType === 'APHERESIS') {
                // Apheresis has independent serial counter
                $aphPattern = $dashPrefix . $typePrefix . '%';
                $lastRecord = DB::table('donors')
                    ->whereRaw("LOWER(REPLACE(blood_bank_name,' ','')) = ?", [$normalizedCompany])
                    ->where('unique_number', 'LIKE', $aphPattern)
                    ->orderByRaw('CAST(RIGHT(unique_number, 5) AS UNSIGNED) DESC')
                    ->lockForUpdate()
                    ->first();

                $start = max(1, (int) ($bloodBank->apheresis_start_number ?? 1));
                $lastNumber = $start - 1;
                if ($lastRecord && preg_match('/(\d{5})$/', $lastRecord->unique_number, $m)) {
                    $lastNumber = max($lastNumber, (int) $m[1]);
                }
            } else {
                // Continuous Shared Sequence across In-House, Camp (and Apheresis if not independent)
                // Search for any donor unique number matching the blood bank and year
                $sharedPattern = $dashPrefix . '%';
                $query = DB::table('donors')
                    ->whereRaw("LOWER(REPLACE(blood_bank_name,' ','')) = ?", [$normalizedCompany])
                    ->where('unique_number', 'LIKE', $sharedPattern);

                // If apheresis is independent, exclude apheresis records from shared counter
                if ((bool) ($bloodBank->apheresis_independent_sequence ?? false)) {
                    $aphPrefix = $bloodBank->apheresis_prefix ?? 'A';
                    $query->where('unique_number', 'NOT LIKE', $dashPrefix . $aphPrefix . '%');
                }

                $lastRecord = $query->orderByRaw('CAST(RIGHT(unique_number, 5) AS UNSIGNED) DESC')
                    ->lockForUpdate()
                    ->first();

                $start = max(1, (int) ($bloodBank->donor_start_number ?? 1));
                $lastNumber = $start - 1;
                if ($lastRecord && preg_match('/(\d{5})$/', $lastRecord->unique_number, $m)) {
                    $lastNumber = max($lastNumber, (int) $m[1]);
                }
            }

            $nextNumber = $lastNumber + 1;
            $unique = $dashPrefix . $typePrefix . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);

            while (Donor::where('unique_number', $unique)->exists()) {
                $nextNumber++;
                $unique = $dashPrefix . $typePrefix . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
            }

            Log::info('Generated donor unique number', ['unique' => $unique, 'type' => $upperType, 'blood_bank' => $bloodBank->blood_bank_name]);
            return $unique;
        });
    }

    /**
     * Validate a manually entered unique number.
     */
    public static function isUnique(string $uniqueNumber): bool
    {
        return !Donor::where('unique_number', $uniqueNumber)->exists();
    }
}
?>
