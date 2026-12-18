<?php

namespace App\Imports;

use App\Models\Donor;
use App\Models\User;
use App\Models\DonorJourney;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Carbon\Carbon;
use DB;

class DonorImport implements ToCollection, WithHeadingRow
{
    protected $company;
    protected $user;
    protected $campId;
    protected $currentLastId = 0;
    protected $currentLastApheresisId = 0;
    protected $prefixNormal = 'PVB-';
    protected $prefixApheresis = 'PVB-A';

    public $preview = [];
    public $successCount = 0;
    public $errorCount = 0;

    // ================= BLOOD GROUP AUTO =================
    protected $bloodGroupData = [
        "A+" => ['anti_a'=>"+",'anti_b'=>"0",'anti_ab'=>"+",'anti_d1'=>"+",'anti_d2'=>"+",'anti_a1'=>"+",'anti_h'=>"NA",'a_cell'=>"0",'b_cell'=>"+",'o_cell'=>"0",'igg_m'=>"NA",'igg_m1'=>"NA",'igg_m2'=>"NA"],
        "A-" => ['anti_a'=>"+",'anti_b'=>"0",'anti_ab'=>"+",'anti_d1'=>"0",'anti_d2'=>"0",'anti_a1'=>"+",'anti_h'=>"NA",'a_cell'=>"0",'b_cell'=>"+",'o_cell'=>"0",'igg_m'=>"0",'igg_m1'=>"0",'igg_m2'=>"0"],
        "B+" => ['anti_a'=>"0",'anti_b'=>"+",'anti_ab'=>"+",'anti_d1'=>"+",'anti_d2'=>"+",'anti_a1'=>"NA",'anti_h'=>"NA",'a_cell'=>"+",'b_cell'=>"0",'o_cell'=>"0",'igg_m'=>"NA",'igg_m1'=>"NA",'igg_m2'=>"NA"],
        "B-" => ['anti_a'=>"0",'anti_b'=>"+",'anti_ab'=>"+",'anti_d1'=>"0",'anti_d2'=>"0",'anti_a1'=>"NA",'anti_h'=>"NA",'a_cell'=>"+",'b_cell'=>"0",'o_cell'=>"0",'igg_m'=>"0",'igg_m1'=>"0",'igg_m2'=>"0"],
        "AB+" => ['anti_a'=>"+",'anti_b'=>"+",'anti_ab'=>"+",'anti_d1'=>"+",'anti_d2'=>"+",'anti_a1'=>"+",'anti_h'=>"NA",'a_cell'=>"0",'b_cell'=>"0",'o_cell'=>"0",'igg_m'=>"NA",'igg_m1'=>"NA",'igg_m2'=>"NA"],
        "AB-" => ['anti_a'=>"+",'anti_b'=>"+",'anti_ab'=>"+",'anti_d1'=>"0",'anti_d2'=>"0",'anti_a1'=>"+",'anti_h'=>"NA",'a_cell'=>"0",'b_cell'=>"0",'o_cell'=>"0",'igg_m'=>"0",'igg_m1'=>"0",'igg_m2'=>"0"],
        "O+" => ['anti_a'=>"0",'anti_b'=>"0",'anti_ab'=>"0",'anti_d1'=>"+",'anti_d2'=>"+",'anti_a1'=>"NA",'anti_h'=>"+",'a_cell'=>"+",'b_cell'=>"+",'o_cell'=>"0",'igg_m'=>"NA",'igg_m1'=>"NA",'igg_m2'=>"NA"],
        "O-" => ['anti_a'=>"0",'anti_b'=>"0",'anti_ab'=>"0",'anti_d1'=>"0",'anti_d2'=>"0",'anti_a1'=>"NA",'anti_h'=>"+",'a_cell'=>"+",'b_cell'=>"+",'o_cell'=>"+",'igg_m'=>"0",'igg_m1'=>"0",'igg_m2'=>"0"],
    ];

    protected $bloodBank;
    protected $campExcelImportId;
    protected $insertData = true;

    public function __construct($company, $user, $campId = null, $insertData = true, $campExcelImportId = null)
    {
        $this->company = $company;
        $this->user = $user;
        $this->campId = $campId;
        $this->insertData = $insertData;
        $this->campExcelImportId = $campExcelImportId;

        // Fetch prefix once
        $bloodBank = User::whereRaw(
            "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
            [strtolower(str_replace(' ', '', $this->company))]
        )->first();
        $this->bloodBank = $bloodBank;
        
        $prefix = $bloodBank->donor_id_prefix ?? 'PVB';
        $year = now()->format('y');

        $this->prefixNormal = "{$prefix}{$year}-";
        $this->prefixApheresis = "{$prefix}{$year}-A";

        // Fetch last Normal ID once
        $lastDonor = DB::table('donors')
            ->whereRaw(
                "LOWER(REPLACE(blood_bank_name, ' ', '')) = ?",
                [strtolower(str_replace(' ', '', $this->company))]
            )
            ->where('unique_number', 'LIKE', $this->prefixNormal . '%')
            ->orderByRaw('CAST(RIGHT(unique_number, 5) AS UNSIGNED) DESC')
            ->lockForUpdate()
            ->first();

        if ($lastDonor && preg_match('/(\d{5})$/', $lastDonor->unique_number, $m)) {
            $this->currentLastId = (int)$m[1];
        }

        $start = max(1, (int) ($bloodBank->donor_start_number ?? 1));
        if ($this->currentLastId < $start - 1) {
            $this->currentLastId = $start - 1;
        }

        // Fetch last Apheresis ID once
        $lastApheresis = DB::table('donors')
            ->whereRaw(
                "LOWER(REPLACE(blood_bank_name, ' ', '')) = ?",
                [strtolower(str_replace(' ', '', $this->company))]
            )
            ->where('unique_number', 'LIKE', $this->prefixApheresis . '%')
            ->orderByRaw('CAST(RIGHT(unique_number, 5) AS UNSIGNED) DESC')
            ->lockForUpdate()
            ->first();

        if ($lastApheresis && preg_match('/(\d{5})$/', $lastApheresis->unique_number, $m)) {
            $this->currentLastApheresisId = (int)$m[1];
        }

        if ($this->currentLastApheresisId < $start - 1) {
            $this->currentLastApheresisId = $start - 1;
        }
    }

    protected function standardizeBloodGroup($bg) {
        if (empty($bg)) return null;
        $bg = strtoupper(str_replace(' ', '', $bg));
        $map = [
            'O+' => 'O+', 'OPOSITIVE' => 'O+', 'ORHPOSITIVE' => 'O+',
            'O-' => 'O-', 'ONEGATIVE' => 'O-', 'ORHNEGATIVE' => 'O-',
            'A+' => 'A+', 'APOSITIVE' => 'A+', 'ARHPOSITIVE' => 'A+',
            'A-' => 'A-', 'ANEGATIVE' => 'A-', 'ARHNEGATIVE' => 'A-',
            'B+' => 'B+', 'BPOSITIVE' => 'B+', 'BRHPOSITIVE' => 'B+',
            'B-' => 'B-', 'BNEGATIVE' => 'B-', 'BRHNEGATIVE' => 'B-',
            'AB+' => 'AB+', 'ABPOSITIVE' => 'AB+', 'ABRHPOSITIVE' => 'AB+',
            'AB-' => 'AB-', 'ABNEGATIVE' => 'AB-', 'ABRHNEGATIVE' => 'AB-',
        ];
        return $map[$bg] ?? $bg;
    }

    protected function getLongBloodGroup($shortBg) {
        $map = [
            'O+' => 'O Rh Positive',
            'O-' => 'O Rh Negative',
            'A+' => 'A Rh Positive',
            'A-' => 'A Rh Negative',
            'B+' => 'B Rh Positive',
            'B-' => 'B Rh Negative',
            'AB+' => 'AB Rh Positive',
            'AB-' => 'AB Rh Negative',
        ];
        return $map[$shortBg] ?? $shortBg;
    }

    private function parseDate($date)
    {
        if (empty($date)) return null;
        $date = trim($date);
        
        if (is_numeric($date)) {
            try {
                return \Carbon\Carbon::instance(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($date));
            } catch (\Exception $e) {}
        }

        $date = preg_replace('/\s+\d{1,2}:\d{2}(:\d{2})?/', '', $date);

        if (preg_match('/^(\d{4})[\/\-](\d{1,2})[\/\-](\d{1,2})$/', $date, $m)) {
            if ((int)$m[2] <= 12 && (int)$m[3] <= 31) {
                return Carbon::createFromDate($m[1], $m[2], $m[3]);
            }
        }
        foreach (['d/m/Y', 'd-m-Y', 'Y-m-d', 'm/d/Y', 'm-d-Y'] as $format) {
            try {
                return Carbon::createFromFormat($format, $date);
            } catch (\Exception $e) {}
        }
        return null;
    }

    public function collection(Collection $rows)
    {
        foreach ($rows as $index => $row) {

            $rowData = $row->toArray();
            $rowData['row_number'] = $index + 2;
            $rowData['errors'] = [];

            // ================= REQUIRED =================
            if (empty($row['prefix'])) $rowData['errors']['prefix'] = 'Required';
            if (empty($row['first_name'])) $rowData['errors']['first_name'] = 'Required';
            if (empty($row['mobile'])) $rowData['errors']['mobile'] = 'Required';
            if (empty($row['gender'])) $rowData['errors']['gender'] = 'Required';
            if (empty($row['state'])) $rowData['errors']['state'] = 'Required';
            if (empty($row['district'])) $rowData['errors']['district'] = 'Required';
            if (empty($row['blood_group'])) $rowData['errors']['blood_group'] = 'Required';
            if (empty($row['address'])) $rowData['errors']['address'] = 'Required';
            if (empty($row['donor_id_proof'])) $rowData['errors']['donor_id_proof'] = 'Required';
            
            $shortBg = $this->standardizeBloodGroup($row['blood_group'] ?? null);
            $rowData['blood_group'] = $shortBg; // Update in preview
            
            // ================= STATIC / AUTO-FILL FIELDS =================
            $donorType = !empty($row['donor_type']) ? strtoupper(trim($row['donor_type'])) : 'CAMP';
            $donorApprove = !empty($row['donor_approve']) ? strtoupper(trim($row['donor_approve'])) : 'FIT';
            $donorFor = !empty($row['donor_for']) ? strtoupper(trim($row['donor_for'])) : 'ALL';
            if ($donorFor === 'NO') $donorFor = 'No';

            $counsellingBy = !empty($row['counselling_by']) ? trim($row['counselling_by']) : ($this->user->name ?? 'Staff');
            $technicianName = !empty($row['technician_name']) ? trim($row['technician_name']) : ($this->user->name ?? 'Staff');
            $armsInspected = !empty($row['arms_inspected']) ? ucfirst(strtolower(trim($row['arms_inspected']))) : 'Yes';
            $veinOk = !empty($row['vein_ok']) ? ucfirst(strtolower(trim($row['vein_ok']))) : 'Yes';
            $preScreening = !empty($row['pre_screening']) ? ucfirst(strtolower(trim($row['pre_screening']))) : 'Yes';
            $postTips = !empty($row['post_tips']) ? ucfirst(strtolower(trim($row['post_tips']))) : 'Yes';
            $consentSms = !empty($row['consent_sms']) ? ucfirst(strtolower(trim($row['consent_sms']))) : 'Yes';
            $consentCall = !empty($row['consent_call']) ? ucfirst(strtolower(trim($row['consent_call']))) : 'Yes';
            $apheresisDonor = !empty($row['apheresis_donor']) ? ucfirst(strtolower(trim($row['apheresis_donor']))) : 'No';
            $medicalOfficer = !empty($row['medical_officer']) ? trim($row['medical_officer']) : ($this->bloodBank->medical_officer_incharge ?? $this->user->name ?? 'Medical Officer');

            $bagType = !empty($row['bag_type']) ? strtoupper(trim($row['bag_type'])) : 'DS_350';
            if (!empty($row['ml'])) {
                $ml = (int)$row['ml'];
            } elseif (str_contains($bagType, '450')) {
                $ml = 450;
            } elseif (str_contains($bagType, '250')) {
                $ml = 250;
            } else {
                $ml = 350;
            }

            $weight = (!empty($row['weight']) && (float)$row['weight'] > 0) ? (float)$row['weight'] : 60;
            $hb = !empty($row['hb']) ? trim($row['hb']) : '13.0';
            $bp = !empty($row['bp']) ? trim($row['bp']) : '120/80';
            $pulse = (!empty($row['pulse']) && (int)$row['pulse'] > 0) ? (int)$row['pulse'] : 84;
            $bodyTemp = (!empty($row['body_temp']) && (float)$row['body_temp'] > 0) ? (float)$row['body_temp'] : 37;

            // ================= DOB =================
            $dobFormatted = null;
            $dobObj = null;
            if (!empty($row['dob'])) {
                $dobObj = $this->parseDate($row['dob']);
                if ($dobObj) {
                    $dobFormatted = $dobObj->format('Y-m-d');
                } else {
                    $rowData['errors']['dob'] = 'Invalid date';
                }
            }

            // ================= AGE =================
            $age = null;
            $ageType = 'year';
            if ($dobObj) {
                if ($dobObj->diffInYears(now()) >= 1) {
                    $age = $dobObj->diffInYears(now());
                } elseif ($dobObj->diffInMonths(now()) >= 1) {
                    $age = $dobObj->diffInMonths(now());
                    $ageType = 'month';
                } else {
                    $age = $dobObj->diffInDays(now());
                    $ageType = 'day';
                }
            } elseif (!empty($row['age'])) {
                $age = (int) $row['age'];
                $ageType = 'year';
            }
            
            if ($age === null) {
                $rowData['errors']['age'] = 'Age or DOB is required';
            } elseif ($age < 18 || $age > 60) {
                $rowData['errors']['age'] = 'Age must be between 18 and 60';
            }

            // ================= LAST DONATED =================
            $lastDonatedFormatted = null;
            if (!empty($row['last_donated'])) {
                $last = $this->parseDate($row['last_donated']);
                if ($last) {
                    $lastDonatedFormatted = $last->format('Y-m-d');
                } else {
                    $rowData['errors']['last_donated'] = 'Invalid date';
                }
            }

            // ================= DONATION DATE / COLLECTION DATE =================
            $donationDateFormatted = null;
            $rawDate = $row['donation_date'] ?? $row['date_of_collection'] ?? $row['collection_date'] ?? null;
            if (!empty($rawDate)) {
                $don = $this->parseDate($rawDate);
                if ($don) {
                    $donationDateFormatted = $don->format('Y-m-d');
                } else {
                    $rowData['errors']['donation_date'] = 'Invalid date';
                }
            } else {
                // If donation_date not provided in Excel, fallback to camp date or today
                if ($this->campId) {
                    $camp = \App\Models\Camp::find($this->campId);
                    if ($camp && $camp->camp_date) {
                        try {
                            $donationDateFormatted = \Carbon\Carbon::parse($camp->camp_date)->format('Y-m-d');
                        } catch (\Exception $e) {}
                    }
                }
                if (!$donationDateFormatted) {
                    $donationDateFormatted = now()->format('Y-m-d');
                }
            }
            $rowData['donation_date'] = $donationDateFormatted;

            // ================= MOBILE UNIQUE CHECK (90 DAYS) =================
            if (!empty($row['mobile'])) {
                $recentDonor = DB::table('donors')
                    ->where('mobile', $row['mobile'])
                    ->whereRaw("LOWER(REPLACE(blood_bank_name, ' ', '')) = ?", [strtolower(str_replace(' ', '', $this->company))])
                    ->where('created_at', '>=', now()->subDays(90))
                    ->exists();
                if ($recentDonor) {
                    $rowData['errors']['mobile'] = 'Duplicate within 90 days in this Blood Bank';
                }
            }

            // ================= LAST DONATED GAP CHECK =================
            if ($lastDonatedFormatted) {
                $lastDonatedDate = Carbon::parse($lastDonatedFormatted);
                $donationDate = $donationDateFormatted ? Carbon::parse($donationDateFormatted) : now();
                
                // Check if the gap is strictly less than 90 days
                if ($lastDonatedDate->diffInDays($donationDate) < 90) {
                    $rowData['errors']['last_donated'] = 'Gap < 90 days';
                }
            }

            // ================= DONATION TIME PARSING =================
            $donationTimeFormatted = null;
            if (!empty($row['donation_time'])) {
                $rawTime = trim($row['donation_time']);
                if (is_numeric($rawTime)) {
                    try {
                        $donationTimeFormatted = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($rawTime)->format('H:i');
                    } catch (\Exception $e) {
                        $donationTimeFormatted = $rawTime;
                    }
                } else {
                    try {
                        $donationTimeFormatted = \Carbon\Carbon::parse($rawTime)->format('H:i');
                    } catch (\Exception $e) {
                        $donationTimeFormatted = $rawTime;
                    }
                }
            } else {
                $donationTimeFormatted = now()->format('H:i');
            }
            $rowData['donation_time'] = $donationTimeFormatted;

            // ================= CREATED_AT =================
            $createdAt = now();
            if ($donationDateFormatted) {
                try {
                    // Set to exactly 23:59:00 as requested by the user
                    $createdAt = Carbon::parse($donationDateFormatted . ' 23:59:00');
                } catch (\Exception $e) {}
            }

            // ================= UNIQUE NUMBER =================
            $isApheresis = strtolower($apheresisDonor) === 'yes';

            if ($isApheresis) {
                $this->currentLastApheresisId++;
                $uniqueNumber = $this->prefixApheresis . str_pad($this->currentLastApheresisId, 5, '0', STR_PAD_LEFT);
            } else {
                $this->currentLastId++;
                $uniqueNumber = $this->prefixNormal . str_pad($this->currentLastId, 5, '0', STR_PAD_LEFT);
            }

            // Put computed fields into preview
            $rowData['unique_number'] = $uniqueNumber;
            $rowData['donor_approve'] = $donorApprove;
            $rowData['donor_for'] = $donorFor;
            $rowData['donor_type'] = $donorType;
            $rowData['counselling_by'] = $counsellingBy;
            $rowData['technician_name'] = $technicianName;
            $rowData['weight'] = $weight;
            $rowData['hb'] = $hb;
            $rowData['bp'] = $bp;
            $rowData['pulse'] = $pulse;
            $rowData['bag_type'] = $bagType;
            $rowData['ml'] = $ml;
            $this->preview[] = $rowData;

            // ================= INSERT =================
            if (empty($rowData['errors'])) {
                if (!$this->insertData) {
                    $this->successCount++;
                    continue;
                }

                try {
                    DB::beginTransaction();

                        // Format prefix
                        $rawPrefix = !empty($row['prefix']) ? str_replace('.', '', trim($row['prefix'])) : '';
                        $cleanPrefix = $rawPrefix ? ucfirst(strtolower($rawPrefix)) : null;

                        $donor = Donor::create([
                            'prefix' => $cleanPrefix,
                            'first_name' => $row['first_name'],
                            'mobile' => (string)$row['mobile'],
                            'dob' => $dobFormatted,
                            'age' => $age,
                            'age_type' => $ageType,
                            'gender' => !empty($row['gender']) ? ucfirst(strtolower(trim($row['gender']))) : null,
                            'address' => $row['address'] ?? null,
                            'state' => !empty($row['state']) ? ucwords(strtolower(trim($row['state']))) : null,
                            'district' => !empty($row['district']) ? ucwords(strtolower(trim($row['district']))) : null,
                            'profession' => $row['profession'] ?? null,
                            'donor_id_proof' => $row['donor_id_proof'] ?? null,
                            'last_donated' => $lastDonatedFormatted,
                            'donor_for' => $donorFor,
                            'donor_approve' => $donorApprove,
                            'counselling_by' => $counsellingBy,
                            'camp_id' => $this->campId,
                            'camp_excel_import_id' => $this->campExcelImportId,
                            'donor_type' => $donorType,
                            'user_id' => $this->user->id,
                            'blood_bank_name' => $this->company,
                            'unique_number' => $uniqueNumber,

                            'blood_group' => $this->getLongBloodGroup($shortBg),
                            'weight' => $weight,
                            'hb' => $hb,
                            'technician_name' => $technicianName,
                            'bp' => $bp,
                            'pulse' => $pulse,
                            'body_temp' => $bodyTemp,
                            'height' => $row['height'] ?? null,
                            'arms_inspected' => $armsInspected,
                            'post_tips' => $postTips,
                            'medical_officer' => $medicalOfficer,
                            'apheresis_donor' => $apheresisDonor,
                            'vein_ok' => $veinOk,
                            'pre_screening' => $preScreening,

                            'donation_date' => $donationDateFormatted,
                            'donation_time' => $donationTimeFormatted,
                            'bag_type' => $bagType,
                            'manufacturer' => !empty($row['manufacturer']) ? trim($row['manufacturer']) : 'Polymed',
                            'batch_number' => $row['batch_number'] ?? null,
                            'segment' => $row['segment'] ?? null,
                            'ml' => $ml,
                            'print_barcode' => !empty($row['print_barcode']) ? ucfirst(strtolower(trim($row['print_barcode']))) : 'No',

                            'consent_sms' => $consentSms,
                            'consent_call'=> $consentCall,
                            'step' => 'completed',
                            'status' => 'active',

                            'created_at' => $createdAt,
                            'updated_at' => $createdAt,
                        ]);

                    // ================= DONOR JOURNEY =================
                    $auto = $this->bloodGroupData[$shortBg] ?? [];

                    DonorJourney::updateOrCreate(
                        ['donor_id' => $donor->id],
                        [
                            'method' => $row['method'] ?? 'Tube',
                            'blood_group' => $shortBg,

                            'anti_a' => $row['anti_a'] ?? $auto['anti_a'] ?? null,
                            'anti_b' => $row['anti_b'] ?? $auto['anti_b'] ?? null,
                            'anti_ab' => $row['anti_ab'] ?? $auto['anti_ab'] ?? null,
                            'anti_d1' => $row['anti_d1'] ?? $auto['anti_d1'] ?? null,
                            'anti_d2' => $row['anti_d2'] ?? $auto['anti_d2'] ?? null,
                            'anti_a1' => $row['anti_a1'] ?? $auto['anti_a1'] ?? null,
                            'anti_h' => $row['anti_h'] ?? $auto['anti_h'] ?? null,

                            'igg_m1' => $row['igg_m1'] ?? $auto['igg_m1'] ?? null,
                            'igg_m2' => $row['igg_m2'] ?? $auto['igg_m2'] ?? null,
                            'igg_m'  => $row['igg_m'] ?? $auto['igg_m'] ?? null,

                            'a_cell' => $row['a_cell'] ?? $auto['a_cell'] ?? null,
                            'b_cell' => $row['b_cell'] ?? $auto['b_cell'] ?? null,
                            'o_cell' => $row['o_cell'] ?? $auto['o_cell'] ?? null,

                            'validated_by' => $this->user->id,
                            'blood_group_test_by' => $this->user->id,
                            'blood_group_validated_by' => $this->user->id,
                            'ttd_test_by' => $this->user->id,
                            'ttd_validated_by' => $this->user->id,
                            'ttd_moved_by' => $this->user->id,

                            'blood_group_date' => $createdAt->toDateString(),
                            'blood_group_time' => $createdAt->toTimeString(),
                            'blood_group_validate_date' => $createdAt->toDateString(),
                            'blood_group_validate_time' => $createdAt->toTimeString(),

                            'created_at' => $createdAt,
                            'updated_at' => $createdAt,
                        ]
                    );

                    DB::commit();
                    $this->successCount++;

                } catch (\Exception $e) {

                    DB::rollBack();
                    $msg = $e->getMessage();
                    \Log::error("DonorImport DB Error: " . $msg);
                    $friendlyMsg = "Database error. Please check your data format.";

                    if (str_contains($msg, 'Data truncated for column')) {
                        preg_match("/column '(.*?)'/", $msg, $matches);
                        $col = $matches[1] ?? 'a field';
                        $friendlyMsg = "Invalid value or text too long for '" . ucfirst(str_replace('_', ' ', $col)) . "'.";
                    } elseif (str_contains($msg, "doesn't have a default value")) {
                        preg_match("/Field '(.*?)'/", $msg, $matches);
                        $col = $matches[1] ?? 'a field';
                        $friendlyMsg = "Missing required value for '" . ucfirst(str_replace('_', ' ', $col)) . "'.";
                    } elseif (str_contains($msg, 'Duplicate entry')) {
                        $friendlyMsg = "This record already exists in the system.";
                    } elseif (str_contains($msg, 'Incorrect date value') || str_contains($msg, 'Incorrect datetime value') || str_contains($msg, 'Incorrect integer value')) {
                        preg_match("/column '(.*?)'/", $msg, $matches);
                        $col = $matches[1] ?? 'a field';
                        $friendlyMsg = "Invalid data format provided for '" . ucfirst(str_replace('_', ' ', $col)) . "'.";
                    }

                    $rowData['errors']['System'] = $friendlyMsg;
                    $this->errorCount++;

                    $this->preview[count($this->preview) - 1] = $rowData;
                }

            } else {
                $this->errorCount++;
            }
        }
    }
}