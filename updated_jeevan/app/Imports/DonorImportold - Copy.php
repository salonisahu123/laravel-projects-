<?php

namespace App\Imports;

use App\Models\Donor;
use App\Models\User;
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

    public $preview = [];
    public $successCount = 0;
    public $errorCount = 0;

    public function __construct($company, $user, $campId = null)
    {
        $this->company = $company;
        $this->user = $user;
        $this->campId = $campId;
    }

    public function collection(Collection $rows)
    {
        foreach ($rows as $index => $row) {

            $rowNumber = $index + 2;

            $rowData = $row->toArray();
            $rowData['row_number'] = $rowNumber;
            $rowData['errors'] = [];

            // =========================
            // REQUIRED VALIDATION
            // =========================
            if (empty($row['prefix'])) $rowData['errors']['prefix'] = 'Required';
            if (empty($row['first_name'])) $rowData['errors']['first_name'] = 'Required';
            if (empty($row['mobile'])) $rowData['errors']['mobile'] = 'Required';
            if (empty($row['gender'])) $rowData['errors']['gender'] = 'Required';
            if (empty($row['state'])) $rowData['errors']['state'] = 'Required';
            if (empty($row['district'])) $rowData['errors']['district'] = 'Required';
            if (empty($row['blood_group'])) $rowData['errors']['blood_group'] = 'Required';

            // =========================
            // DOB PARSE (FIXED)
            // =========================
            $dobObj = null;
            $dobFormatted = null;

            if (!empty($row['dob'])) {
                try {
                    $dobObj = Carbon::createFromFormat('d-m-Y', $row['dob']);
                } catch (\Exception $e) {
                    try {
                        $dobObj = Carbon::parse($row['dob']);
                    } catch (\Exception $e) {
                        $rowData['errors']['dob'] = 'Invalid date format';
                    }
                }

                if ($dobObj) {
                    $dobFormatted = $dobObj->format('Y-m-d');
                }
            }

            // =========================
            // AGE CALCULATION
            // =========================
            $age = null;
            $ageType = 'year';

            if ($dobObj) {
                $years  = $dobObj->diffInYears(now());
                $months = $dobObj->diffInMonths(now());
                $days   = $dobObj->diffInDays(now());

                if ($years >= 1) {
                    $age = $years;
                    $ageType = 'year';
                } elseif ($months >= 1) {
                    $age = $months;
                    $ageType = 'month';
                } else {
                    $age = $days;
                    $ageType = 'day';
                }
            }

            // =========================
            // LAST DONATED FIX
            // =========================
            $donationDateObj = null;
$donationDateFormatted = null;

if (!empty($row['donation_date'])) {
    try {
        $donationDateObj = Carbon::createFromFormat('d-m-Y', $row['donation_date']);
    } catch (\Exception $e) {
        try {
            $donationDateObj = Carbon::parse($row['donation_date']);
        } catch (\Exception $e) {
            $rowData['errors']['donation_date'] = 'Invalid date';
        }
    }

    if ($donationDateObj) {
        $donationDateFormatted = $donationDateObj->format('Y-m-d');
    }
}
            
            $lastDonatedObj = null;
            $lastDonatedFormatted = null;

            if (!empty($row['last_donated'])) {
                try {
                    $lastDonatedObj = Carbon::createFromFormat('d-m-Y', $row['last_donated']);
                } catch (\Exception $e) {
                    try {
                        $lastDonatedObj = Carbon::parse($row['last_donated']);
                    } catch (\Exception $e) {
                        $rowData['errors']['last_donated'] = 'Invalid date';
                    }
                }

                if ($lastDonatedObj) {
                    $lastDonatedFormatted = $lastDonatedObj->format('Y-m-d');

                    // 90 DAY RULE
                    if ($lastDonatedObj->diffInDays(now()) < 90) {
                        $rowData['errors']['last_donated'] = 'Minimum 90 days required';
                    }
                }
            }

            // =========================
            // DUPLICATE CHECK
            // =========================
            $existing = Donor::where('mobile', $row['mobile'])
                ->where('blood_bank_name', $this->company)
                ->latest()
                ->first();

            if ($existing && $existing->created_at->diffInDays(now()) < 90) {
                $rowData['errors']['mobile'] = 'Duplicate within 90 days';
            }

            // =========================
            // UNIQUE NUMBER
            // =========================
            $normalizedCompany = strtolower(str_replace(' ', '', $this->company));

            $bloodBank = User::whereRaw(
                "LOWER(REPLACE(blood_bank_name, ' ', '')) = ?",
                [$normalizedCompany]
            )->first();

            $year   = Carbon::now()->format('y');
            $prefix = $bloodBank->donor_id_prefix ?? 'PVB';

            $searchPrefix = "{$prefix}{$year}-";

            $lastDonor = DB::table('donors')
                ->where('blood_bank_name', $this->company)
                ->orderByDesc('id')
                ->first();

            $last = 0;

            if ($lastDonor && preg_match('/(\d{5})$/', $lastDonor->unique_number, $m)) {
                $last = (int) $m[1];
            }

            $uniqueNumber = $searchPrefix . str_pad($last + 1, 5, '0', STR_PAD_LEFT);

            // =========================
            // SAVE PREVIEW
            // =========================
            $this->preview[] = $rowData;

            // =========================
            // INSERT IF VALID
            // =========================
            if (empty($rowData['errors'])) {

                DB::beginTransaction();

                Donor::create([

                    // BASIC
                    'prefix' => $row['prefix'],
                    'first_name' => $row['first_name'],
                    'mobile' => $row['mobile'],
                    'dob' => $dobFormatted,
                    'age' => $age,
                    'age_type' => $ageType,
                    'gender' => $row['gender'],
                    'address' => $row['address'],
                    'state' => $row['state'],
                    'district' => $row['district'],
                    'profession' => $row['profession'],
                    'last_donated' => $lastDonatedFormatted,
                    'donor_for' => $row['donor_for'],
                    'donor_approve' => $row['donor_approve'],
                    'counselling_by' => $this->user->id,
                    'camp_id' => $this->campId,

                    // SYSTEM
                    'donor_type' => 'CAMP',
                    'user_id' => $this->user->id,
                    'blood_bank_name' => $this->company,
                    'unique_number' => $uniqueNumber,

                    // MEDICAL
                    'blood_group' => $row['blood_group'],
                    'weight' => $row['weight'],
                    'hb' => $row['hb'],
                    'technician_name' => $row['technician_name'],
                    'bp' => $row['bp'],
                    'pulse' => $row['pulse'],
                    'body_temp' => $row['body_temp'],
                    'height' => $row['height'],
                    'arms_inspected' => $row['arms_inspected'],
                    'post_tips' => $row['post_tips'],
                    'medical_officer' => $row['medical_officer'],
                    'apheresis_donor' => $row['apheresis_donor'],
                    'vein_ok' => $row['vein_ok'],
                    'pre_screening' => $row['pre_screening'],

                    // BAG
                    'donation_date' => $donationDateFormatted,
                    // 'donation_date' => $row['donation_date'],
                    'donation_time' => $row['donation_time'],
                    'bag_type' => $row['bag_type'],
                    'manufacturer' => $row['manufacturer'],
                    'batch_number' => $row['batch_number'],
                    'segment' => $row['segment'],
                    'ml' => $row['ml'],

                    // DEFAULT
                    'consent_sms' => $row['consent_sms'] ?? 'Yes',
                    'consent_call'=> $row['consent_call'] ?? 'Yes',
                    'step' => 'completed',
                    'status' => 'active',
                ]);

                DB::commit();
                $this->successCount++;
            } else {
                $this->errorCount++;
            }
        }
    }
}