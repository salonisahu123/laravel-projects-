<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Helpers\DonorUniqueNumberHelper;
use App\Models\{
    Donor,
    DonorBloodStock,
    DonorJourney,
    DonorJourneyComponent,
    DonorJourneyComponentsData,
    DonorJourneyTtdTest,
    DonorBloodGroupStockDetail
};

class DonorBulkStockController extends Controller
{
    /* ================= DEFAULT TTD ================= */
    private array $defaultTtdTests = [
        ['type' => 'HIV', 'method' => 'Rapid', 'result' => 'Non-Reactive'],
        ['type' => 'HCV', 'method' => 'Rapid', 'result' => 'Non-Reactive'],
        ['type' => 'HBSAG', 'method' => 'Rapid', 'result' => 'Non-Reactive'],
        ['type' => 'VDRL', 'method' => 'Rapid', 'result' => 'Non-Reactive'],
        ['type' => 'MP', 'method' => 'Rapid', 'result' => 'Negative'],
    ];

    /* ================= BLOOD GROUP ================= */
    private array $bloodGroupLabels = [
        'A+' => 'A Rh Positive', 'A-' => 'A Rh Negative',
        'B+' => 'B Rh Positive', 'B-' => 'B Rh Negative',
        'AB+' => 'AB Rh Positive', 'AB-' => 'AB Rh Negative',
        'O+' => 'O Rh Positive', 'O-' => 'O Rh Negative',
    ];

    private function donorBloodGroupLabel(string $code): string
    {
        return $this->bloodGroupLabels[$code] ?? $code;
    }

   
private function normalizeDate(?string $date, bool $required = false): ?string
{
    if (!$date) {
        return $required ? now()->toDateString() : null;
    }

    $date = trim($date);

    // Remove time part if exists
    $date = preg_replace('/\s+\d{1,2}:\d{2}(:\d{2})?/', '', $date);

    // Handle Google Sheets format: YYYY/MM/DD
    if (preg_match('/^(\d{4})[\/\-](\d{1,2})[\/\-](\d{1,2})$/', $date, $m)) {
        if ((int)$m[2] <= 12 && (int)$m[3] <= 31) {
            return Carbon::createFromDate($m[1], $m[2], $m[3])->format('Y-m-d');
        }
    }

    // Convert 2-digit year (e.g. 2/15/26 → 2026)
    $date = preg_replace_callback(
        '/(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{2})$/',
        fn($m) => "{$m[1]}/{$m[2]}/" . ((int)$m[3] + 2000),
        $date
    );

    foreach ([
        'd/m/Y',
        'd-m-Y',
        'Y-m-d',
        'm/d/Y',
        'm-d-Y',
    ] as $format) {
        try {
            return Carbon::createFromFormat($format, $date)->format('Y-m-d');
        } catch (\Exception $e) {}
    }

    throw new \Exception("Invalid date format: {$date}");
}



    private function normalizeGender(?string $gender): string
    {
        return match (strtoupper(trim($gender ?? ''))) {
            'MALE','M' => 'Male',
            'FEMALE','F' => 'Female',
            default => 'NA'
        };
    }

    public function create($company)
    {
        $user = auth()->user();
        $historyQuery = \App\Models\BulkUploadHistory::with('user')->orderBy('id', 'desc');
        
        if (strtolower($user->is_admin) !== 'admin') {
            $bankName = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name));
            $historyQuery->where('blood_bank_name', $bankName);
        }

        $uploadHistories = $historyQuery->get();

        return view('bulk', compact('company', 'uploadHistories'));
    }

    /* =========================================================
       STEP 1: UPLOAD + VALIDATE + PREVIEW (NO DB INSERT)
    ========================================================= */
    public function store($company, Request $request)
    {
        $request->validate(['file' => 'required|mimes:csv,txt,xlsx,xls']);

        // Save file physically for history
        $uploadedFile = $request->file('file');
        $fileName = $uploadedFile->getClientOriginalName();
        $filePath = $uploadedFile->store('bulk_uploads', 'public');

        $file = fopen($uploadedFile->getRealPath(), 'r');
        fgetcsv($file); // skip header

        $rows = [];
        $previewRows = [];
        $hasErrors = false;
        $rowNo = 1;

        while (($row = fgetcsv($file)) !== false) {
            $rowNo++;

            [
                $uniqueNumber,
                $firstName,
                $lastName,
                $gender,
                $bloodGroup,
                $bagbarcode,
                $componentName,
                $bagType,
                $donationDate,
                $segment,
                $mbVol,
                $expiredDate
            ] = array_pad($row, 12, null);

            $errors = [];

            $uniqueNumber = trim($uniqueNumber ?? '');
            if ($uniqueNumber !== '') {
                if (Donor::where('unique_number', $uniqueNumber)->exists()) {
                    $errors[] = "Unique number '{$uniqueNumber}' already exists in Donor Register (Duplicate registration is prevented)";
                }
            } else {
                $user = auth()->user();
                $bloodBank = ($user->is_admin === 'Blood_Bank') ? $user : User::where('blood_bank_name', $user->blood_bank_name)->where('is_admin', 'Blood_Bank')->first() ?? $user;
                try {
                    $uniqueNumber = DonorUniqueNumberHelper::generate($bloodBank, 'IMPORT');
                } catch (\Exception $e) {
                    $errors[] = 'Failed to generate unique number: ' . $e->getMessage();
                }
            }
            if (!$firstName) $errors[] = 'First name missing';
            if (!$bloodGroup) $errors[] = 'Blood group missing';
            if (!$bagbarcode) $errors[] = 'Bag barcode missing';
            if (!is_numeric($mbVol)) $errors[] = 'Invalid volume';

            $donationDate = $this->normalizeDate($donationDate);
            $expiredDate  = $this->normalizeDate($expiredDate);

            if (!$donationDate) $errors[] = 'Invalid donation date';
            if (!$expiredDate)  $errors[] = 'Invalid expiry date';

            if ($bagbarcode && DonorJourneyComponentsData::where('bagbarcode', $bagbarcode)->exists()) {
                $errors[] = 'Duplicate bag barcode';
            }

            $previewRows[] = [
                'row' => $rowNo,
                'uniqueNumber' => $uniqueNumber,
                'firstName' => $firstName,
                'bloodGroup' => $bloodGroup,
                'bagbarcode' => $bagbarcode,
                'errors' => $errors
            ];

            if ($errors) {
                $hasErrors = true;
            } else {
                $rows[] = [
                    'uniqueNumber' => $uniqueNumber,
                    'firstName' => $firstName,
                    'lastName' => $lastName,
                    'gender' => $this->normalizeGender($gender),
                    'bloodGroup' => $bloodGroup,
                    'bagbarcode' => $bagbarcode,
                    'componentName' => $componentName,
                    'bagType' => $bagType,
                    'donationDate' => $donationDate,
                    'expiredDate' => $expiredDate,
                    'segment' => $segment,
                    'mbVol' => (int)$mbVol,
                ];
            }
        }

        fclose($file);

        session([
            'bulk_rows' => $rows,
            'previewRows' => $previewRows,
            'bulk_file_name' => $fileName,
            'bulk_file_path' => $filePath
        ]);

        return back()->with([
            'previewRows' => $previewRows,
            'hasErrors' => $hasErrors
        ]);
    }

    /* =========================================================
       STEP 2: CONFIRM & INSERT (DB TRANSACTION)
    ========================================================= */
    public function confirm($company)
    {
        $rows = session('bulk_rows');
        if (!$rows) {
            return back()->with('error', 'No validated data found.');
        }

        $user = Auth::user();
        $companyname = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name));

       
         DB::transaction(function () use ($rows, $user, $companyname) {

            foreach ($rows as $row) {
                 $donationDateTime = Carbon::parse(
            $this->normalizeDate($row['donationDate'], true)
        )->setTime(23, 59, 0);

                /* ================= DONOR ================= */
                $donor = Donor::firstOrCreate(
                    ['unique_number' => $row['uniqueNumber']],
                    [
                        'first_name' => $row['firstName'],
                        'last_name' => $row['lastName'],
                        'gender' => $row['gender'],
                        'blood_group' => $this->donorBloodGroupLabel($row['bloodGroup'], true),
                        'donor_approve' => 'FIT',
                        'user_id' => $user->id,
                        'donor_type' => 'IMPORT DATA',
                        'blood_bank_name' => $companyname,
                        'donation_date' => $this->normalizeDate($row['donationDate'], true),
                        'donation_time' => '11:59:00',
                        'bag_type' => $row['bagType'],
                        'segment' => $row['segment'],
                        'ml' => $row['mbVol'],
                        'status' => 'active',
                         'created_at' => $donationDateTime,
        'updated_at' => $donationDateTime
                    ]
                );

                /* ================= JOURNEY ================= */
                $journey = DonorJourney::create([
                     'created_at' => $donationDateTime,
        'updated_at' => $donationDateTime,
                    'donor_id' => $donor->id,
                    'validated_by' => $user->id,
                    'method' => 'AUTO',
                    'blood_group_test_by' => $user->id,
                    'blood_group' => $row['bloodGroup'],
                    'ttd_test_by' => $user->id,
                    'ttd_validated_by' => $user->id,
                    'component_type' => $row['componentName'],
                   
                'blood_group_validate_date' => $this->normalizeDate($row['donationDate'], true),
                'blood_group_validate_time' => '11:59:00',
                'blood_group_validated_by'=>$user->id,
                 
                
                    'ttd_processing_date' => now()->toDateString(),
                    'ttd_processing_time' => now()->format('H:i:s'),
                    
                     'blood_group_date'=>$this->normalizeDate($row['donationDate'], true),
        'blood_group_time'=>'11:59:00',
        'blood_group_remark'=>'NA',
     
        'component_subtype'=>'NA',
        'component_bag_count'=>1,
       
        'blood_group_date'=> $this->normalizeDate($row['donationDate'], true),
        'blood_group_validate_date'=> $this->normalizeDate($row['donationDate'], true),
        'blood_group_validate_time'=>'11:59:00',
        'component_processing_date'=> $this->normalizeDate($row['donationDate'], true),
        'component_processing_time'=>'11:59:00',
        'ttd_processing_date'=> $this->normalizeDate($row['donationDate'], true),
        'ttd_processing_time'=>'11:59:00',
        'ttd_validation_date'=> $this->normalizeDate($row['donationDate'], true),
        'ttd_validation_time'=>'11:59:00',
    'blood_group_validated_by'=>$user->id,
    'ttd_test_by'=>$user->id,
    'ttd_validated_by'=>$user->id,
    'ttd_moved_by'=>$user->id,
    'ttd_bm_validate_date'=>$user->id,
    'ttd_bm_validate_time'=>$user->id,
    'component_plt'=>0,
    'component_hb'=>0,
                ]);

                /* ================= COMPONENT ================= */
                $component = DonorJourneyComponent::create([
                    'donor_journey_id' => $journey->id,
                    'donor_id' => $donor->id,
                    'component_technician' => $user->id,
                    'component_type' => $row['componentName'],
                    'bag_count' => 1,
                    'component_bag_type' => $row['bagType'],
                    'component_date' => $this->normalizeDate($row['donationDate'], true),
                    'component_time' => '11:59:00',
                    'status' => 'complete',
                     'component_max_process_hrs' => 6,
                     'component_machine' => 'NA',
                      'component_technician' => $user->id,
                       'created_at' => $donationDateTime,
        'updated_at' => $donationDateTime
                ]);

                /* ================= COMPONENT DATA ================= */
                $componentData = DonorJourneyComponentsData::create([
                    'component_id' => $component->id,
                    'donor_journey_id' => $journey->id,
                    'donor_id' => $donor->id,
                    'component' => $row['componentName'],
                    'bag_count' => 1,
                    'component_max_process_hrs' => 6,
                    'component_bag_type' => 'NA',
                    'component_machine' => 'NA',
                    
                    'collection_time' => '11:59:00',
                    'gender' => 'NA',
                    'segment_tube_no' => $row['segment'],
                       'mb_vol' => $row['mbVol'],
                    'available_vol' => $row['mbVol'],
                    'bagbarcode' => $row['bagbarcode'],
                    'result' => 'yes',
                    'component_technician' => $user->id,
                    'collection_date' => $this->normalizeDate($row['donationDate'], true),

                    'collection_time' => '11:59:00',
                     'expired_date' => Carbon::parse(
    $this->normalizeDate($row['expiredDate'], true)
)->format('Y-m-d 23:59:00'),

                     'validated_by' => $user->id,
                        'validated_date' => now()->toDateString(),
                        'validated_time' => now()->format('H:i:s'),
                     'valid_or_invalid' => 'moved',
                    'stock_wait' => 'moved',
                     'created_at' => $donationDateTime,
        'updated_at' => $donationDateTime,
                ]);

                /* ================= TTD TESTS ================= */
                foreach ($this->defaultTtdTests as $test) {
                    DonorJourneyTtdTest::create([
                        'donor_journey_id' => $journey->id,
                        'donor_journey_data_id' => $componentData->id,
                        'test_type' => $test['type'],
                        'method' => $test['method'],
                        'test_result' => $test['result'],
                         'ttd_validation_date' => now()->toDateString(),
                         'ttd_validation_time' => now()->format('H:i:s'),
                         'ttd_validated_by'=>$user->id, 
                        'validated_by' => $user->id,
                        'validated_date' => now()->toDateString(),
                        'validated_time' => now()->format('H:i:s'),
                         'created_at' => $donationDateTime,
        'updated_at' => $donationDateTime,
                    ]);
                }

                /* ================= BLOOD STOCK ================= */
                $stock = DonorBloodStock::firstOrCreate(
                    ['blood_group_name' => $row['bloodGroup']],
                    ['stock_count' => 0, 'stock_bagbarcode' => []]
                );

                $bags = array_unique(array_merge(
                    $stock->stock_bagbarcode ?? [],
                    [$row['bagbarcode']]
                ));

                $stock->update([
                    'stock_bagbarcode' => $bags,
                    'stock_count' => count($bags)
                ]);

                /* ================= STOCK DETAIL ================= */
                DonorBloodGroupStockDetail::create([
                    'blood_stock_id' => $stock->id,
                    'donor_id' => $donor->id,
                    'donor_journey_id' => $journey->id,
                    'bagbarcode' => $row['bagbarcode'],
                    'component_id' => $component->id,
                    'component_data_id' => $componentData->id,
                    'status' => 'available',
                     'created_at' => $donationDateTime,
        'updated_at' => $donationDateTime,
                ]);
            }
        });

        // Save history record after transaction succeeds
        if (session()->has('bulk_file_path')) {
            \App\Models\BulkUploadHistory::create([
                'user_id' => $user->id,
                'blood_bank_name' => $companyname,
                'file_name' => session('bulk_file_name'),
                'file_path' => session('bulk_file_path'),
                'total_records' => count($rows),
            ]);
        }

        session()->forget(['bulk_rows', 'previewRows', 'bulk_file_name', 'bulk_file_path']);

        return redirect()->route('donor.bulk.create', ['company' => $company])
            ->with('success', 'Bulk stock imported successfully!');
    }

    public function downloadHistory($company, $id)
    {
        $history = \App\Models\BulkUploadHistory::findOrFail($id);
        $user = auth()->user();
        
        if (strtolower($user->is_admin) !== 'admin') {
            $bankName = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name));
            if ($history->blood_bank_name !== $bankName) {
                abort(403, 'Unauthorized access to this file.');
            }
        }

        $path = storage_path('app/public/' . $history->file_path);
        
        if (!file_exists($path)) {
            abort(404, 'File not found on server.');
        }

        return response()->download($path, $history->file_name);
    }
}
