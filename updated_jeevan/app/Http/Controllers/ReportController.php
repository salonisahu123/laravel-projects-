<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\PatientJourneysAllocation;
use App\Models\DonorJourneyComponentsData;
use App\Models\DonorJourney;
use App\Models\Patient;
use App\Models\Donor;
use Illuminate\Http\Request;
use App\Models\ComponentDiscardRegister;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Helpers\PermissionHelper;

class ReportController extends Controller
{
    public function reportIndex($company)
    {
        return view('report-analytics.reportIndex');
    }
    
        public function patientReportIndex($company)
    {
        return view('report-analytics.patient-report.view-all-report');
    }
        

 public function patientReportFilter(Request $request)
{
    $user = auth()->user();

    $reportType = $request->report_type;
    $fromDate   = $request->from_date;
    $toDate     = $request->to_date;

    $data = collect();
    $reportName = '';
$totalBags = 0;
$bloodGroupSummary = [];
    /* =====================================================
     | 🔐 SCOPE RESOLUTION (SAME AS patient.index)
     ===================================================== */
    $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name ?? ''));

    $isSuperAdmin = strtolower($user->is_admin) === 'admin';
    $isRoleAdmin  = strtolower($user->role_id) === 'admin';

    if ($isSuperAdmin) {
        $scope = 'all';
    } elseif ($isRoleAdmin) {
        $scope = 'bank';
    } elseif (PermissionHelper::check('patient_view_all')) {
        $scope = 'all';
    } elseif (PermissionHelper::check('patient_view_bank')) {
        $scope = 'bank';
    } elseif (PermissionHelper::check('patient_view_own')) {
        $scope = 'own';
    } else {
        $scope = 'none';
    }

    /* =====================================================
     | 🔐 REUSABLE PATIENT PERMISSION SCOPE
     ===================================================== */
    $patientPermissionScope = function ($q) use ($scope, $user, $userBank) {

        if ($scope === 'bank') {
            $q->whereRaw(
                "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
                [$userBank]
            );
        }

        if ($scope === 'own') {
            $q->where('user_id', $user->id);
        }

        if ($scope === 'none') {
            $q->whereRaw('1 = 0');
        }
    };

    /* =====================================================
     | REPORT SWITCH
     ===================================================== */
    if ($reportType) {

        switch ($reportType) {

            /* -----------------------------------------
             | 1. PATIENT DU TEST REGISTER
             ----------------------------------------- */
          case 'patient_du_test_register':

    $reportName = 'PATIENT DU TEST REGISTER';

    $data = \DB::table('patient_journeys')
        ->join('patients', 'patient_journeys.patient_id', '=', 'patients.id')
        ->leftJoin('users', 'patient_journeys.validated_by', '=', 'users.id')

        ->where(function ($q) use ($scope, $user, $userBank) {

            if ($scope === 'bank') {
                $q->whereRaw(
                    "LOWER(REPLACE(patients.blood_bank_name,' ','')) = ?",
                    [$userBank]
                );
            }

            if ($scope === 'own') {
                $q->where('patients.user_id', $user->id);
            }

            if ($scope === 'none') {
                $q->whereRaw('1 = 0');
            }
        })

        ->when($fromDate, fn ($q) =>
            $q->whereDate('patient_journeys.created_at', '>=', $fromDate)
        )

        ->when($toDate, fn ($q) =>
            $q->whereDate('patient_journeys.created_at', '<=', $toDate)
        )

        ->whereIn('patient_journeys.blood_group', [
            'A-',
            'B-',
            'AB-',
            'O-',
            'A2-',
            'A2B-',
            'BomO-'
        ])

        ->select(
            'patient_journeys.*',
            'patients.first_name',
            'patients.middle_name',
            'patients.surname as last_name',
            'patients.unique_no',
            'patients.hospital',
            'users.name as validated_by_name'
        )

        ->orderBy('patient_journeys.created_at', 'asc')
        ->get();

    break;

            /* -----------------------------------------
             | 2. CROSS MATCH REGISTER
             ----------------------------------------- */
            case 'cross_match_register':

                $reportName = 'Cross Match Register';

                $data = PatientJourneysAllocation::query()
                    ->with([
                        'patient',
                        'patientJourney.patient',
                        'patientJourney.crossValidatedByUser:id,name',
                        'donor',
                        'componentData',
                        'subComponent',
                        'bloodStock'
                    ])
                    ->whereHas('patientJourney.patient', $patientPermissionScope)
                    ->whereHas('patientJourney', function ($q) use ($fromDate, $toDate) {
                        $q->whereNotNull('cross_validated_by')
                          ->when($fromDate, fn ($q) => $q->whereDate('created_at', '>=', $fromDate))
                          ->when($toDate, fn ($q) => $q->whereDate('created_at', '<=', $toDate));
                    })
                    ->orderBy('id', 'asc')
                    ->get()
                    ->map(function ($row) {
                        $journey = $row->patientJourney;
                        $patient = $row->patient ?? $journey->patient;
                          $row->segment = $row->donor->segment;
                        $row->component = $row->component_name;
                        $row->qty_ml    = $row->volume ?? $row->sub_vol;
                        $row->unit_no   = $row->sub_component_name ?? $row->bagbarcode;

                        $row->patient_name_id =
                            trim(($patient->prefix ?? '') . ' ' .($patient->first_name ?? '') . ' ' . ($patient->middle_name ?? '') . ' ' . ($patient->surname ?? ''))
                            . ' / ' . ($patient->unique_no ?? '');

                        $row->age_sex =
                            ($patient->age ?? '-') .
                            ($patient->age_unit ? ' ' . $patient->age_unit : '') .
                            ' / ' .
                            ($patient->gender ?? '-');

                        $row->hospital_doctor     = $patient->hospital ?? '-';
                        $row->unit_blood_group    = $row->donor->blood_group ?? '-';
                        $row->patient_blood_group = $journey->blood_group ?? '-';

                        $row->cross_match_result =
                            in_array(strtolower($journey->cross_compatibility), ['yes', 'compatible'])
                                ? 'Compatible'
                                : 'Incompatible';

                        $row->cross_method = $journey->cross_method ?? '-';
                        $row->done_by      = $journey->crossValidatedByUser->name ?? '-';

                        $row->cm_datetime = \Carbon\Carbon::parse(
                            ($journey->cross_validation_date ?? '') . ' ' . ($journey->cross_validation_time ?? '')
                        )->format('d/M/Y h:i A');

                        return $row;
                    });
                break;

            /* -----------------------------------------
             | 3. PATIENT BG REGISTER
             ----------------------------------------- */
           case 'patient_bg_register':

    $reportName = 'PATIENT BG REGISTER';

    $data = \DB::table('patient_journeys')
        ->join('patients', 'patient_journeys.patient_id', '=', 'patients.id')
        ->leftJoin('users', 'patient_journeys.validated_by', '=', 'users.id')

        ->where(function ($q) use ($scope, $user, $userBank) {

            if ($scope === 'bank') {
                $q->whereRaw(
                    "LOWER(REPLACE(patients.blood_bank_name,' ','')) = ?",
                    [$userBank]
                );
            }

            if ($scope === 'own') {
                $q->where('patients.user_id', $user->id);
            }

            if ($scope === 'none') {
                $q->whereRaw('1 = 0');
            }
        })

        ->when($fromDate, fn ($q) =>
            $q->whereDate('patient_journeys.created_at', '>=', $fromDate)
        )

        ->when($toDate, fn ($q) =>
            $q->whereDate('patient_journeys.created_at', '<=', $toDate)
        )

        ->select(
            'patient_journeys.*',
            'patients.first_name',
            'patients.middle_name',
            'patients.surname as last_name',
            'patients.unique_no',
            'patients.hospital',
            'users.name as validated_by_name'
        )

        ->orderBy('patient_journeys.created_at', 'asc')
        ->get();

    break;

            /* -----------------------------------------
             | 4. ISSUE REGISTER
             ----------------------------------------- */
          case 'issue_register':

    $reportName = 'Issue Register';

    $data = PatientJourneysAllocation::query()
        ->with([
            'patient',
            'donor',
            'componentData',
            'subComponent',
            'bloodStock',
            'patientJourney.patient',
            'patientJourney.issuedByUser:id,name'
        ])

        // 🔐 PATIENT PERMISSION (CORRECT)
        ->whereHas('patientJourney.patient', $patientPermissionScope)

        // ✅ ORIGINAL BUSINESS CONDITION
        ->whereHas('patientJourney', function ($q) use ($fromDate, $toDate) {
            $q->whereNotNull('issued_by')
              ->when($fromDate, fn ($q) => $q->whereDate('bag_issue_date', '>=', $fromDate))
              ->when($toDate, fn ($q) => $q->whereDate('bag_issue_date', '<=', $toDate));
        })
        ->orderBy('id', 'asc')
        ->get()

        // ✅ RESTORED ORIGINAL MAPPING (UNCHANGED)
        ->map(function ($row) {

            $journey = $row->patientJourney;
            $patient = $row->patient ?? $journey->patient;

            $rawDate = $journey->bag_issue_date ?? ($row->bag_issue_at ? date('Y-m-d', strtotime($row->bag_issue_at)) : null);
            $rawTime = $journey->bag_issue_time ?? ($row->bag_issue_at ? date('H:i:s', strtotime($row->bag_issue_at)) : null);

            $row->issue_date = $rawDate ? \Carbon\Carbon::parse($rawDate)->format('d/M/Y') : '-';
            $row->issue_time = $rawTime ? \Carbon\Carbon::parse($rawTime)->format('h:i A') : '';

            $row->issue_datetime = ($row->issue_date !== '-' && !empty($row->issue_time))
                ? ($row->issue_date . ' / ' . $row->issue_time)
                : $row->issue_date;

            $row->issue_no = $row->patientJourney->report_unique_issue_no;
            $row->unit_no  = $row->sub_component_name ?? '-';
            $row->tube_no  = $row->donor->segment ?? '-';

            $row->component_name = $row->component_name;
            $row->volume_ml      = intval($row->volume ?? $row->sub_vol) . ' ml';

            $row->collection_date = $row->donor->created_at
                ? \Carbon\Carbon::parse($row->donor->created_at)->format('d-M-Y')
                : '-';

            $row->expiry_date = $row->componentData->expired_date
                ? \Carbon\Carbon::parse($row->componentData->expired_date)->format('d-M-Y')
                : '-';

            $row->bag_blood_group     = $row->donor->blood_group ?? '-';
            $row->patient_blood_group = $journey->blood_group ?? '-';

            $row->patient_name = trim(($patient->prefix ?? '') . ' ' .
                ($patient->first_name ?? '') . ' ' .
                ($patient->middle_name ?? '') . ' ' .
                ($patient->surname ?? '')
            );

            $row->age_sex = trim(
                ($patient->age ?? '-') . ' ' . ($patient->age_unit ?? '')
            ) . ' / ' . ($patient->gender ?? '-');

            $row->hospital   = $patient->hospital ?? '-';
            $row->indication = $patient->transfusion_indication ?? '-';

            $row->cross_match = in_array(
                strtolower($journey->cross_compatibility),
                ['yes', 'compatible']
            ) ? 'Compatible' : 'Incompatible';

            $row->cross_method = $journey->cross_method ?? '-';

            if ($journey->bag_issue_visual === 'all') {
                $row->visual_inspection =
                    "1. No clots.\n2. No signs of Hemolysis.\n3. No Discolouration.";
            } else {
                $row->visual_inspection = "-";
            }

            $row->issued_by_name = $journey->issuedByUser->name ?? '-';

            return $row;
        });

    break;

case 'sample_discard_register':

    $reportName = 'Sample Discard Register';

    $data = \DB::table('patient_journeys')
        ->join('patients', 'patient_journeys.patient_id', '=', 'patients.id')
        ->join(
            'patient_journeys_allocations',
            'patient_journeys.id',
            '=',
            'patient_journeys_allocations.patient_journey_id'
        )

        ->where(function ($q) use ($scope, $user, $userBank) {

            if ($scope === 'bank') {
                $q->whereRaw(
                    "LOWER(REPLACE(patients.blood_bank_name,' ','')) = ?",
                    [$userBank]
                );
            }

            if ($scope === 'own') {
                $q->where('patients.user_id', $user->id);
            }

            if ($scope === 'none') {
                $q->whereRaw('1 = 0');
            }
        })

        ->whereNotNull('patient_journeys_allocations.bag_issue_at')

        ->when($fromDate, fn ($q) =>
            $q->whereDate(
                'patient_journeys_allocations.bag_issue_at',
                '>=',
                $fromDate
            )
        )

        ->when($toDate, fn ($q) =>
            $q->whereDate(
                'patient_journeys_allocations.bag_issue_at',
                '<=',
                $toDate
            )
        )

        ->select(
            'patient_journeys.*',
            'patients.first_name',
            'patients.middle_name',
            'patients.surname as last_name',
            'patients.unique_no',
            'patients.hospital',
            'patient_journeys_allocations.bag_issue_at'
        )

        ->orderBy('patient_journeys_allocations.bag_issue_at', 'asc')
        ->get();

    break;
                
                /* -----------------------------------------
             | 1. PATIENT DU TEST REGISTER
             ----------------------------------------- */
       case 'patient_return_to_stock_bag_report':

    $reportName = 'RETURN TO STOCK BAG';

    $data = \App\Models\PatientJourney::with([
        'patient',
        'validatedByUser',
        'allocations' => function ($q) use ($fromDate, $toDate) {
            $q->where('allocation_status', 'returned')

              ->when($fromDate, function ($q) use ($fromDate) {
                  $q->whereDate('updated_at', '>=', $fromDate);
              })
              ->when($toDate, function ($q) use ($toDate) {
                  $q->whereDate('updated_at', '<=', $toDate);
              });
        }
    ])

    ->whereHas('patient', function ($q) use ($scope, $user, $userBank) {
        if ($scope === 'bank') {
            $q->whereRaw(
                "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
                [$userBank]
            );
        } elseif ($scope === 'own') {
            $q->where('user_id', $user->id);
        } elseif ($scope === 'none') {
            $q->whereRaw('1 = 0');
        }
    })

    ->whereHas('allocations', function ($q) use ($fromDate, $toDate) {
        $q->where('allocation_status', 'returned')

          ->when($fromDate, function ($q) use ($fromDate) {
              $q->whereDate('updated_at', '>=', $fromDate);
          })
          ->when($toDate, function ($q) use ($toDate) {
              $q->whereDate('updated_at', '<=', $toDate);
          });
    })

    ->get()
    ->flatMap(function ($journey) {
        return $journey->allocations->map(function ($alloc) use ($journey) {

            return (object)[  // ✅ IMPORTANT FIX

                'first_name' => $journey->patient->first_name ?? null,
                'middle_name' => $journey->patient->middle_name ?? null,
                'last_name' => $journey->patient->surname ?? null,
                'unique_no' => $journey->patient->unique_no ?? null,
                'hospital' => $journey->patient->hospital ?? null,

                'validated_by_name' => $journey->validatedByUser->name ?? null,

                'component_name' => $alloc->component_name,
                'bagbarcode' => $alloc->bagbarcode,
                'volume' => $alloc->volume,

                // ✅ ISSUE NO FROM JOURNEY
                'bag_issue_no_unique' => $journey->report_unique_issue_no,

                'bag_issue_at' => $alloc->bag_issue_at,
                'bag_visual_inspection' => $alloc->bag_visual_inspection,

                // ✅ SAFE RETURN TIME
                'return_time' => $alloc->return_date_time ?? $alloc->updated_at,
            ];
        });
    })
    ->sortBy('return_time')
    ->values();

break;
case 'daily_cash_report':
    break;

/* -----------------------------------------
| THALESEMIA ISSUE REPORT
----------------------------------------- */
case 'patient_thalesemia_issue':

    $reportName = 'THALESEMIA ISSUE REPORT';

    $data = \DB::table('patients')
        ->join(
            'patient_journeys_allocations',
            'patients.id',
            '=',
            'patient_journeys_allocations.patient_id'
        )

        ->leftJoin(
            'donor_journey_components_datas',
            'patient_journeys_allocations.component_data_id',
            '=',
            'donor_journey_components_datas.id'
        )

        ->leftJoin(
            'users',
            'patient_journeys_allocations.bag_issue_by',
            '=',
            'users.id'
        )
        ->leftJoin(
    'patient_journeys',
    'patient_journeys.patient_id',
    '=',
    'patients.id'
)
->leftJoin(
    'donor_journeys',
    'donor_journey_components_datas.donor_journey_id',
    '=',
    'donor_journeys.id'
)
->leftJoin(
    'donors',
    'patient_journeys_allocations.donor_id',
    '=',
    'donors.id'
)

        ->when($scope === 'bank', function ($q) use ($userBank) {
            $q->whereRaw(
                "LOWER(REPLACE(patients.blood_bank_name,' ','')) = ?",
                [$userBank]
            );
        })

        ->when($scope === 'own', function ($q) use ($user) {
            $q->where('patients.user_id', $user->id);
        })

        ->when($scope === 'none', function ($q) {
            $q->whereRaw('1 = 0');
        })

        ->where('patients.request_type', 'THALESEMIA')

        ->when($fromDate, function ($q) use ($fromDate) {
            $q->whereDate(
                'patient_journeys_allocations.bag_issue_at',
                '>=',
                $fromDate
            );
        })

        ->when($toDate, function ($q) use ($toDate) {
            $q->whereDate(
                'patient_journeys_allocations.bag_issue_at',
                '<=',
                $toDate
            );
        })
        

        ->select(
            'patients.id as patient_id',
            'patients.unique_no',
            'patients.first_name',
            'patients.middle_name',
            'patients.surname as last_name',
            'patients.age',
            'patients.age_unit',
            'patients.gender',
            'patients.hospital',
            'patients.transfusion_indication',
'donors.segment as donor_segment',
            'patient_journeys_allocations.component_name',
            'patient_journeys_allocations.volume',
            'patient_journeys_allocations.bagbarcode',
            'patient_journeys_allocations.component_type',
            'patient_journeys_allocations.sub_component_name',
            'patient_journeys_allocations.sub_vol',
            'patient_journeys_allocations.bag_issue_no_unique',
            'patient_journeys_allocations.patient_cross_method',
            'patient_journeys_allocations.patient_cross_component',
            'patient_journeys_allocations.patient_cross_major_rt',
            'patient_journeys_allocations.patient_cross_minor_rt',
            'patient_journeys_allocations.patient_cross_compatibility',
            'patient_journeys_allocations.bag_visual_inspection',
            'patient_journeys_allocations.bag_issue_at',
            'patient_journeys.blood_group as patient_blood_group',
            'donor_journey_components_datas.collection_date',
            'donor_journey_components_datas.expired_date',
            'donor_journeys.blood_group as bag_blood_group',
            'users.name as issue_by_name'
        )

        ->orderBy(
            'patient_journeys_allocations.bag_issue_at',
            'asc'
        )
        ->get();

    // Blood Group Summary
  $bloodGroupSummary = [];

foreach ($data as $row) {

    $bg = trim($row->patient_blood_group ?? '');

    if (empty($bg)) {
        continue;
    }

    $bg = $bloodGroups[$bg] ?? $bg;

    if (!isset($bloodGroupSummary[$bg])) {
        $bloodGroupSummary[$bg] = 0;
    }

    $bloodGroupSummary[$bg]++;
}

ksort($bloodGroupSummary);

$totalBags = array_sum($bloodGroupSummary);

    break;
            default:
                $reportName = 'REPORT';
                $data = collect();
                break;
        }
    }

    $bloodGroups = [
        "A+" => "A Rh Positive", "A-" => "A Rh Negative",
        "B+" => "B Rh Positive", "B-" => "B Rh Negative",
        "AB+" => "AB Rh Positive", "AB-" => "AB Rh Negative",
        "O+" => "O Rh Positive", "O-" => "O Rh Negative",
        "A" => "A Rh Du Positive", "BomO+" => "Bom O Rh Positive",
        "BomO-" => "Bom O Rh Negative", "A2B+" => "A2B Rh Positive",
        "A2B-" => "A2B Rh Negative", "A2+" => "A2 Rh Positive",
        "A2-" => "A2 Rh Negative",
    ];

    return view('report-analytics.patient-report.index', compact(
        'data',
        'reportType',
        'fromDate',
        'toDate',
        'reportName',
        'bloodGroups','bloodGroupSummary','totalBags'
    ));
}

public function ttiReportFilter(Request $request)
{
    $user = auth()->user();

    $reportType = $request->report_type;
    $fromDate   = $request->from_date;
    $toDate     = $request->to_date;

    $data = collect();
    $reportName = '';

    /* =====================================================
     | 🔐 SCOPE RESOLUTION
     ===================================================== */
    $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name ?? ''));

    $isSuperAdmin = strtolower($user->is_admin) === 'admin';
    $isRoleAdmin  = strtolower($user->role_id) === 'admin';

    if ($isSuperAdmin) {
        $scope = 'all';
    } elseif ($isRoleAdmin) {
        $scope = 'bank';
    } elseif (PermissionHelper::check('donor_view_all')) {
        $scope = 'all';
    } elseif (PermissionHelper::check('donor_view_bank')) {
        $scope = 'bank';
    } elseif (PermissionHelper::check('donor_view_own')) {
        $scope = 'own';
    } else {
        $scope = 'none';
    }

    /* =====================================================
     | REPORT SWITCH
     ===================================================== */
    if ($reportType) {

        switch ($reportType) {

            /* =====================================================
             | DONOR TTI REGISTER REPORT
             ===================================================== */
            case 'tti_report':

                $reportName = 'TTI REGISTER';

                $data = \DB::table('donor_journeys as dj')

                    ->join('donors as d', 'dj.donor_id', '=', 'd.id')

                    ->leftJoin('donor_journey_ttd_tests as t', 'dj.id', '=', 't.donor_journey_id')

                    ->leftJoin('users as tester', 'dj.ttd_test_by', '=', 'tester.id')
                    ->leftJoin('users as validator', 'dj.ttd_validated_by', '=', 'validator.id')

                    /* 🔐 PERMISSION FILTER */
                    ->when($scope === 'bank', function ($q) use ($userBank) {
                        $q->whereRaw(
                            "LOWER(REPLACE(d.blood_bank_name,' ','')) = ?",
                            [$userBank]
                        );
                    })

                    ->when($scope === 'own', function ($q) use ($user) {
                        $q->where('d.user_id', $user->id);
                    })

                    ->when($scope === 'none', function ($q) {
                        $q->whereRaw('1 = 0');
                    })

                    /* 📅 DATE FILTER */
                    ->when($fromDate, fn ($q) =>
                        $q->whereDate('dj.ttd_validation_date', '>=', $fromDate)
                    )

                    ->when($toDate, fn ($q) =>
                        $q->whereDate('dj.ttd_validation_date', '<=', $toDate)
                    )

                    /* 📊 SELECT WITH PIVOT
                     * ✅ REACTIVE PRIORITY: Use CASE to show Reactive/Positive first.
                     *    MAX() alone is not enough — if the same test has both Reactive and
                     *    Non-Reactive entries, we must always surface the Reactive result.
                     *    Logic: If ANY row for this test type is Reactive/Positive → show it.
                     *           Otherwise show Non-Reactive / Negative.
                     */
                    ->select(

                        'dj.id',
                        'dj.ttd_validation_date',
                        'dj.ttd_validation_time',
                        'dj.blood_group',

                        'd.unique_number',
                        'd.first_name',
                        'd.middle_name',
                        'd.last_name',

                        'tester.name as tested_by_name',
                        'validator.name as validated_by_name',

                        // HIV — Reactive/Positive takes priority over Non-Reactive
                        \DB::raw("MAX(CASE WHEN t.test_type='HIV' AND LOWER(t.test_result) IN ('reactive','positive') THEN t.test_result END) as hiv_reactive_result"),
                        \DB::raw("MAX(CASE WHEN t.test_type='HIV' AND LOWER(t.test_result) NOT IN ('reactive','positive') THEN t.test_result END) as hiv_nonreactive_result"),
                        \DB::raw("MAX(CASE WHEN t.test_type='HIV' THEN t.method END) as hiv_method"),

                        // HBSAG
                        \DB::raw("MAX(CASE WHEN t.test_type='HBSAG' AND LOWER(t.test_result) IN ('reactive','positive') THEN t.test_result END) as hbsag_reactive_result"),
                        \DB::raw("MAX(CASE WHEN t.test_type='HBSAG' AND LOWER(t.test_result) NOT IN ('reactive','positive') THEN t.test_result END) as hbsag_nonreactive_result"),
                        \DB::raw("MAX(CASE WHEN t.test_type='HBSAG' THEN t.method END) as hbsag_method"),

                        // HCV
                        \DB::raw("MAX(CASE WHEN t.test_type='HCV' AND LOWER(t.test_result) IN ('reactive','positive') THEN t.test_result END) as hcv_reactive_result"),
                        \DB::raw("MAX(CASE WHEN t.test_type='HCV' AND LOWER(t.test_result) NOT IN ('reactive','positive') THEN t.test_result END) as hcv_nonreactive_result"),
                        \DB::raw("MAX(CASE WHEN t.test_type='HCV' THEN t.method END) as hcv_method"),

                        // VDRL
                        \DB::raw("MAX(CASE WHEN t.test_type='VDRL' AND LOWER(t.test_result) IN ('reactive','positive') THEN t.test_result END) as vdrl_reactive_result"),
                        \DB::raw("MAX(CASE WHEN t.test_type='VDRL' AND LOWER(t.test_result) NOT IN ('reactive','positive') THEN t.test_result END) as vdrl_nonreactive_result"),
                        \DB::raw("MAX(CASE WHEN t.test_type='VDRL' THEN t.method END) as vdrl_method"),

                        // MP
                        \DB::raw("MAX(CASE WHEN t.test_type='MP' AND LOWER(t.test_result) IN ('reactive','positive') THEN t.test_result END) as mp_reactive_result"),
                        \DB::raw("MAX(CASE WHEN t.test_type='MP' AND LOWER(t.test_result) NOT IN ('reactive','positive') THEN t.test_result END) as mp_nonreactive_result"),
                        \DB::raw("MAX(CASE WHEN t.test_type='MP' THEN t.method END) as mp_method")
                    )

                    ->groupBy(
                        'dj.id',
                        'dj.ttd_validation_date',
                        'dj.ttd_validation_time',
                        'dj.blood_group',
                        'd.unique_number',
                        'd.first_name',
                        'd.middle_name',
                        'd.last_name',
                        'tester.name',
                        'validator.name'
                    )

                    ->orderBy('dj.ttd_validation_date', 'asc')
                    ->orderBy('dj.ttd_validation_time', 'asc')
                    ->orderBy('d.unique_number', 'asc')
                    ->orderBy('dj.id', 'asc')
                    ->get();

                break;


            default:
                $reportName = 'REPORT';
                $data = collect();
                break;
        }
    }

    $bloodGroups = [
        "A+" => "A Rh Positive", "A-" => "A Rh Negative",
        "B+" => "B Rh Positive", "B-" => "B Rh Negative",
        "AB+" => "AB Rh Positive", "AB-" => "AB Rh Negative",
        "O+" => "O Rh Positive", "O-" => "O Rh Negative",
        "A" => "A Rh Du Positive", "BomO+" => "Bom O Rh Positive",
        "BomO-" => "Bom O Rh Negative", "A2B+" => "A2B Rh Positive",
        "A2B-" => "A2B Rh Negative", "A2+" => "A2 Rh Positive",
        "A2-" => "A2 Rh Negative",
    ];

    return view('report-analytics.TTI-report.index', compact(
        'data',
        'reportType',
        'fromDate',
        'toDate',
        'reportName',
        'bloodGroups'
    ));
}
 


public function donorReportIndex(Request $request, $company)
{
    $user = auth()->user();

    $reportType = $request->report_type;
    $fromDate   = $request->from_date;
    $toDate     = $request->to_date;
    $district   = $request->district;

    $data = collect();
    $reportName = '';

    // ✅ Prevent undefined variable errors
    $bagTypes = [];
    $reportData = [];

    /* =====================================================
     | 🔐 SCOPE RESOLUTION
     ===================================================== */
    $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name ?? ''));

    $isSuperAdmin = strtolower($user->is_admin) === 'admin';
    $isRoleAdmin  = strtolower($user->role_id) === 'admin';
    
    

    if ($isSuperAdmin) {
        $scope = 'all';
    } elseif ($isRoleAdmin) {
        $scope = 'bank';
    } elseif (PermissionHelper::check('donor_view_all')) {
        $scope = 'all';
    } elseif (PermissionHelper::check('donor_view_bank')) {
        $scope = 'bank';
    } elseif (PermissionHelper::check('donor_view_own')) {
        $scope = 'own';
    } else {
        $scope = 'none';
    }

    /* =====================================================
     | REUSABLE PERMISSION FUNCTION
     ===================================================== */
    $applyDonorScope = function ($query) use ($scope, $user, $userBank) {

        if ($scope === 'bank') {
            $query->whereRaw(
                "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
                [$userBank]
            );
        }

        if ($scope === 'own') {
            $query->where('user_id', $user->id);
        }

        if ($scope === 'none') {
            $query->whereRaw('1 = 0');
        }

        return $query;
    };

    /* =====================================================
     | REPORT SWITCH
     ===================================================== */
    if ($reportType) {

        switch ($reportType) {

            /* -----------------------------------------
             | 1. DONOR REGISTER
             ----------------------------------------- */
            // case 'donor_register':

            //     $reportName = 'Donor Register';

            //     $query = \DB::table('donor_journeys')
            //         ->join('donors', 'donor_journeys.donor_id', '=', 'donors.id')
            //         ->leftJoin('users', 'donor_journeys.validated_by', '=', 'users.id');

            //     $query = $applyDonorScope($query);

            //     $data = $query
            //         ->when($fromDate, fn ($q) =>
            //             $q->whereDate('donor_journeys.created_at', '>=', $fromDate)
            //         )
            //         ->when($toDate, fn ($q) =>
            //             $q->whereDate('donor_journeys.created_at', '<=', $toDate)
            //         )
            //         ->select(
            //             'donor_journeys.*',
            //             'donors.first_name',
            //             'donors.middle_name',
            //             'donors.last_name',
            //             'donors.unique_number',
            //             'users.name as validated_by_name'
            //         )
            //         ->orderBy('donor_journeys.created_at')
            //         ->get();

            // break;
            
                 case 'donor_register':

                $reportName = 'Donor Register';

                $query = Donor::with(['user', 'donorJourneys'])
                    ->where('step', 'completed')
                    ->where('status', '!=', 'inactive')
                    ->whereNotIn('donor_type', ['CAMP', 'IMPORT DATA', 'camp', 'import data'])
                    ->where(function ($q) {
                        $q->whereNull('camp_id')->orWhere('camp_id', 0);
                    })
                    ->where(function ($q) {
                        $q->whereNull('camp_excel_import_id')->orWhere('camp_excel_import_id', 0);
                    })
                    ->whereNotNull('unique_number');
                $query = $applyDonorScope($query);

                $data = $query
                    ->when($fromDate, fn ($q) =>
                        $q->whereDate('created_at', '>=', $fromDate)
                    )
                    ->when($toDate, fn ($q) =>
                        $q->whereDate('created_at', '<=', $toDate)
                    )
                    ->orderBy('id', 'asc')
                    ->get();

            break;

            /* -----------------------------------------
             | 2. ELIGIBLE DONOR LIST
             ----------------------------------------- */
            case 'eligible_donor_list':

                $reportName = 'Eligible Donor List';

                $query = \DB::table('donors');
                $query = $applyDonorScope($query);

                $data = $query
                    ->when($fromDate, fn ($q) =>
                        $q->whereDate('created_at', '>=', $fromDate)
                    )
                    ->when($toDate, fn ($q) =>
                        $q->whereDate('created_at', '<=', $toDate)
                    )
                    ->orderBy('id', 'asc')
                    ->get();

            break;

            /* -----------------------------------------
             | 3. APHERESIS DONOR LIST
             ----------------------------------------- */
            case 'apheresis-donor':

                $reportName = 'Apheresis Donor List';

                $query = Donor::with([
                    'donorJourneys.ttdTests',
                    'donorJourneys.components.children',
                    'donorJourneys.childComponents',      // ✅ Direct child bags for expiry
                    'donorJourneys.bloodGroupTestedBy',
                    'donorJourneys.ttdTestedBy',
                    'donorJourneys.ttdValidatedBy',
                    'patientJourneyAllocations.patient',
                    'patientJourneyAllocations.issuedByUser',
                    'user'
                ])
                // ✅ STRICT APHERESIS FILTER: Only donors explicitly marked as Apheresis
                // - apheresis_donor = 'Yes' (set in Medical Details step)
                // - OR bag_type starts with 'SDP' (SDP_250, SDP bags used only for apheresis)
                // NOTE: 'donor_for LIKE APHERESIS' removed — that field shows donation PURPOSE
                //       and many regular donors also select APHERESIS as a donation option.
                ->where(function ($q) {
                    $q->whereRaw("LOWER(apheresis_donor) = 'yes'")
                      ->orWhere('bag_type', 'like', 'SDP%');
                })
                ->where('step', 'completed'); // Only completed registrations

                $query = $applyDonorScope($query);

                $data = $query
                    ->when($fromDate, fn ($q) =>
                        $q->whereDate('created_at', '>=', $fromDate)
                    )
                    ->when($toDate, fn ($q) =>
                        $q->whereDate('created_at', '<=', $toDate)
                    )
                    ->orderBy('id', 'asc')
                    ->get();

            break;
case 'donor_bg':

    $reportName = 'Donor BG Report';

    $data = \App\Models\DonorJourney::with(['donor','bloodGroupValidatedBy'])
        ->whereNotNull('ttd_validated_by')

        ->whereHas('donor', function ($q) use ($applyDonorScope) {
            $applyDonorScope($q);
        })

        ->when($fromDate, fn ($q) =>
            $q->whereDate('created_at', '>=', $fromDate)
        )

        ->when($toDate, fn ($q) =>
            $q->whereDate('created_at', '<=', $toDate)
        )

        ->orderBy('created_at')
        ->get();

break;

        //   /* -----------------------------------------
        //      | 5. DONOR DU REGISTER
        //      ----------------------------------------- */
        //     case 'donor_du':

        //         $reportName = 'Donor BG DU Register';

        //         $data = \App\Models\DonorJourney::with(['donor','bloodGroupValidatedBy'])
        //             ->whereNotNull('blood_group_validated_by')
        //             ->when($fromDate, fn ($q) =>
        //                 $q->whereDate('blood_group_date', '>=', $fromDate)
        //             )
        //             ->when($toDate, fn ($q) =>
        //                 $q->whereDate('blood_group_date', '<=', $toDate)
        //             )
        //             ->whereIn('blood_group', [
        //     'A-',
        //     'B-',
        //     'AB-',
        //     'O-',
        //     'A2-',
        //     'A2B-',
        //     'BomO-'
        // ])
        //             ->orderBy('blood_group_date')
        //             ->get();

        //     break;
        
        /* -----------------------------------------
| 5. DONOR DU REGISTER
----------------------------------------- */
case 'donor_du':

    $reportName = 'Donor BG DU Register';

    $data = \App\Models\DonorJourney::with([
            'donor',
            'bloodGroupValidatedBy'
        ])

        // Only validated DU records
        ->whereNotNull('blood_group_validated_by')

        // Donor Permission Scope
        ->whereHas('donor', function ($q) use ($scope, $user, $userBank) {

            if ($scope === 'bank') {

                $q->whereRaw(
                    "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
                    [$userBank]
                );

            } elseif ($scope === 'own') {

                $q->where('user_id', $user->id);

            } elseif ($scope === 'none') {

                $q->whereRaw('1 = 0');

            }

            // scope === all
            // no filter required
        })

        // Date Filter
        ->when($fromDate, function ($q) use ($fromDate) {
            $q->whereDate('blood_group_date', '>=', $fromDate);
        })

        ->when($toDate, function ($q) use ($toDate) {
            $q->whereDate('blood_group_date', '<=', $toDate);
        })

        // DU Blood Groups Only
        ->whereIn('blood_group', [
            'A-',
            'B-',
            'AB-',
            'O-',
            'A2-',
            'A2B-',
            'BomO-'
        ])

        ->orderBy('blood_group_date', 'asc')
        ->get();

    break;


//             /* -----------------------------------------
//              | 6. DONOR BAG COUNT REPORT
//              ----------------------------------------- */
//             case 'donor_bag_count':

//     $reportName = 'Donor Bag Count';

//     $query = \DB::table('donors');
//     $query = $applyDonorScope($query);

//     $collection = $query
//         ->when($fromDate && $toDate, fn ($q) =>
//             $q->whereBetween('donation_date', [$fromDate, $toDate])
//         )
//         ->when($district, fn ($q) =>
//             $q->where('district', $district)
//         )
//         ->whereNotNull('donation_date')
//         ->where('status', 'active')
//         ->where('step', 'completed')

//         ->selectRaw("
//             donor_type,
//             DATE(donation_date) as donation_date,
//             bag_type,
//             COUNT(*) as total
//         ")

//         ->groupByRaw("donor_type, DATE(donation_date), bag_type")
//         ->orderBy('donor_type')
//         ->orderBy('donation_date')
//         ->get();


//     // ✅ Get unique bag types
//     $bagTypes = $collection->pluck('bag_type')
//         ->unique()
//         ->sort()
//         ->values()
//         ->toArray();


//     // ✅ Structure data
//     foreach ($collection as $row) {
//         $reportData[$row->donor_type][$row->donation_date][$row->bag_type] = $row->total;
//     }

// break;


/* -----------------------------------------
| 6. DONOR BAG COUNT REPORT
----------------------------------------- */
case 'donor_bag_count':

    $reportName = 'Donor Bag Count';

    $query = \DB::table('donors')

        ->when($scope === 'bank', function ($q) use ($userBank) {
            $q->whereRaw(
                "LOWER(REPLACE(donors.blood_bank_name,' ','')) = ?",
                [$userBank]
            );
        })

        ->when($scope === 'own', function ($q) use ($user) {
            $q->where('donors.user_id', $user->id);
        })

        ->when($scope === 'none', function ($q) {
            $q->whereRaw('1 = 0');
        });

    $collection = $query

        ->when($fromDate && $toDate, function ($q) use ($fromDate, $toDate) {
            $q->whereBetween('donation_date', [$fromDate, $toDate]);
        })

        ->when($district, function ($q) use ($district) {
            $q->where('district', $district);
        })

        ->whereNotNull('donation_date')
        ->where('status', 'active')
        ->where('step', 'completed')

        ->selectRaw("
            donor_type,
            DATE(donation_date) as donation_date,
            bag_type,
            COUNT(*) as total
        ")

        ->groupByRaw("
            donor_type,
            DATE(donation_date),
            bag_type
        ")

        ->orderBy('donor_type')
        ->orderBy('donation_date')

        ->get();

    // Get Unique Bag Types
    $bagTypes = $collection->pluck('bag_type')
        ->unique()
        ->sort()
        ->values()
        ->toArray();

    // Structure Report Data
    $reportData = [];

    foreach ($collection as $row) {

        $reportData[$row->donor_type]
                   [$row->donation_date]
                   [$row->bag_type] = $row->total;
    }

break;
  /* -----------------------------------------
             | 6. DONOR BAG COUNT REPORT
             ----------------------------------------- */
case 'donor_repeated':

    $reportName = 'Repeated Donor List';

    $baseQuery = DB::table('donors');
    $baseQuery = $applyDonorScope($baseQuery);

    // Apply common filters first
    $baseQuery = $baseQuery
        ->whereNotNull('mobile')
        ->whereNotNull('dob')
        ->whereNotNull('gender')
        ->whereNotNull('donation_date')
        ->where('status', 'active')
        ->where('step', 'completed');

    // STEP 1: Get repeated donors
    $repeated = $baseQuery
        ->selectRaw('mobile, dob, gender, COUNT(*) as total_count')
        ->groupBy('mobile', 'dob', 'gender')
        ->havingRaw('COUNT(*) > 1')
        ->get();

    // STEP 2: Get full rows of repeated donors
    $dataQuery = DB::table('donors');
    $dataQuery = $applyDonorScope($dataQuery);

    $data = $dataQuery
        ->where(function ($query) use ($repeated) {
            foreach ($repeated as $person) {
                $query->orWhere(function ($q) use ($person) {
                    $q->where('mobile', $person->mobile)
                      ->where('dob', $person->dob)
                      ->where('gender', $person->gender);
                });
            }
        })
        ->when($fromDate && $toDate, function ($q) use ($fromDate, $toDate) {
    $q->whereDate('created_at', '>=', $fromDate)
      ->whereDate('created_at', '<=', $toDate);
})
        ->where('status', 'active')
        ->where('step', 'completed')
        ->orderBy('donation_date', 'asc')
        ->get();

    // STEP 3: Build donation count map
    $donationCounts = [];

    foreach ($repeated as $person) {
        $key = trim($person->mobile) . '|' .
               trim($person->dob) . '|' .
               trim($person->gender);

        $donationCounts[$key] = $person->total_count;
    }

break; 
        }
    }

    $bloodGroups = [
        "A+"=>"A Rh Positive","A-"=>"A Rh Negative",
        "B+"=>"B Rh Positive","B-"=>"B Rh Negative",
        "AB+"=>"AB Rh Positive","AB-"=>"AB Rh Negative",
        "O+"=>"O Rh Positive","O-"=>"O Rh Negative",
        "A"=>"A Rh Du Positive","BomO+"=>"Bom O Rh Positive",
        "BomO-"=>"Bom O Rh Negative","A2B+"=>"A2B Rh Positive",
        "A2B-"=>"A2B Rh Negative","A2+"=>"A2 Rh Positive",
        "A2-"=>"A2 Rh Negative",
    ];

    return view('report-analytics.donor-report.index', compact(
        'data',
        'reportType',
        'fromDate',
        'toDate',
        'reportName',
        'bloodGroups',
        'bagTypes',
        'reportData'
    ));
}




public function componentReportIndex(Request $request, $company)
{
    $user = auth()->user();

    $reportType = $request->report_type;
    $fromDate   = $request->from_date;
    $toDate     = $request->to_date;

    $data = collect();
    $reportName = '';
    $testedSummary = collect();
    $componentGroups=collect();
$detailGroups=collect();
    $testKits = [];
    $consumables = [];
    $donorRows = [];
    $extraRows = [];
    $testingRows = [];
    $componentRows = [];
    /* =====================================================
     | 🔐 DONOR PERMISSION RESOLUTION (SAME AS INDEX)
     ===================================================== */
    $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name ?? ''));
    $company  = strtolower(preg_replace('/\s+/', '', $company));

    $isSuperAdmin = strtolower($user->is_admin) === 'admin';
    $isRoleAdmin  = strtolower($user->role_id) === 'admin';

    if ($isSuperAdmin) {
        $scope = 'all';
    } elseif ($isRoleAdmin) {
        $scope = 'bank';
    } elseif (PermissionHelper::check('donor_view_all')) {
        $scope = 'all';
    } elseif (PermissionHelper::check('donor_view_bank')) {
        $scope = 'bank';
    } elseif (PermissionHelper::check('donor_view_own')) {
        $scope = 'own';
    } else {
        $scope = 'none';
    }

    /* =====================================================
     | 🔐 DONOR PERMISSION QUERY SCOPE
     ===================================================== */
    $donorPermissionScope = function ($q) use ($scope, $user, $userBank) {

        if ($scope === 'bank') {
            $q->whereRaw(
                "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
                [$userBank]
            );
        }

        if ($scope === 'own') {
            $q->where('user_id', $user->id);
        }

        if ($scope === 'none') {
            $q->whereRaw('1 = 0'); // 🚫 no access
        }
    };

    /* =====================================================
     | 📊 REPORT SWITCH
     ===================================================== */
    if ($reportType) {

        switch ($reportType) {

            /* -----------------------------------------
             | 1. COMPONENT PREPARATION
             ----------------------------------------- */
            case 'component_preparation':

                $reportName = 'COMPONENT PREPARATION REGISTER';

                $data = DonorJourneyComponentsData::with([
                        'donor:id,unique_number,segment,bag_type,blood_group,ml,created_at,user_id,blood_bank_name',
                        'validatedBy:id,name'
                    ])

                    // 🔐 APPLY DONOR PERMISSION
                    ->whereHas('donor', $donorPermissionScope)

                    // Only moved components
                    ->where('valid_or_invalid', 'moved')

                    ->when($fromDate, fn ($q) =>
                        $q->whereDate('validated_date', '>=', $fromDate)
                    )
                    ->when($toDate, fn ($q) =>
                        $q->whereDate('validated_date', '<=', $toDate)
                    )
                    ->orderBy('validated_date', 'asc')
                    ->get()

                    // ⬇️ Mapping UNCHANGED
                    ->map(function ($row, $index) {
                        return (object) [
                            'sr_no' => $index + 1,

                            'collection_datetime' =>
                                $row->donor && $row->donor->created_at
                                    ? \Carbon\Carbon::parse($row->donor->created_at)
                                        ->format('d-M-Y h:i A')
                                    : '-',

                            'unit_tube_no' =>
                                ($row->bagbarcode ?? '-') .
                                ' / ' .
                                ($row->donor->segment ?? '-'),

                            'bag_type' =>
                                $row->donor->bag_type ?? '-',

                            'blood_group' =>
                                $row->donor->blood_group ?? '-',

                            'whole_blood_vol' =>
                                ($row->donor->ml ?? '-') . ' ml',

                            'product_prepared' =>
                                ($row->component ?? '-') .
                                ' (' . ($row->mb_vol ?? '-') . ' ml)',

                            'prepared_datetime' =>
                                ($row->validated_date && $row->validated_time)
                                    ? \Carbon\Carbon::parse(
                                        $row->validated_date . ' ' . $row->validated_time
                                      )->format('d-M-Y h:i A')
                                    : '-',

                            'expiry_date' =>
                                $row->expired_date
                                    ? \Carbon\Carbon::parse($row->expired_date)->format('d-M-Y')
                                    : '-',

                            'prepared_by' =>
                                $row->validatedBy->name ?? '-',

                            'remark' =>
                                $row->valid_or_invalid ?? '-',
                        ];
                    });

                break;



case 'c1_daily_stock_near_to_expiry_report':

   $bloodGroups = [

    "A+"    => "A+",
    "A-"    => "A-",

    "B+"    => "B+",
    "B-"    => "B-",

    "AB+"   => "AB+",
    "AB-"   => "AB-",

    "O+"    => "O+",
    "O-"    => "O-",

    "A"     => "A",
    "BomO+" => "BomO+",
    "BomO-" => "BomO-",

    "A2B+"  => "A2B+",
    "A2B-"  => "A2B-",

    "A2+"   => "A2+",
    "A2-"   => "A2-",

];
    $reportName = 'Daily Stock Near Expiry (Summary) Report';

    $select = [
        'dcd.expired_date',
        'dcd.component',   // ✅ USE ACTUAL COMPONENT
    ];

    foreach (array_keys($bloodGroups) as $group) {
        $alias = preg_replace('/[^A-Za-z0-9]/', '_', $group);

        $select[] = \DB::raw("
            SUM(CASE WHEN dbs.blood_group_name = '{$group}'
            THEN 1 ELSE 0 END) as {$alias}
        ");
    }

    $select[] = \DB::raw("COUNT(dbgd.id) as total");

    $data = \DB::table('donor_blood_group_stock_details as dbgd')

        ->join('donor_blood_stocks as dbs', 'dbgd.blood_stock_id', '=', 'dbs.id')
        ->join('donor_journey_components_datas as dcd', 'dbgd.component_data_id', '=', 'dcd.id')
        ->join('donors as d', 'dcd.donor_id', '=', 'd.id')

        ->where('dbgd.status', 'available')
        // ->where('dcd.valid_or_invalid', 'valid')

        ->when($scope === 'bank', function ($q) use ($userBank) {
            $q->whereRaw(
                "LOWER(REPLACE(d.blood_bank_name,' ','')) = ?",
                [$userBank]
            );
        })
        ->when($scope === 'own', function ($q) use ($user) {
            $q->where('d.user_id', $user->id);
        })
        ->when($scope === 'none', function ($q) {
            $q->whereRaw('1 = 0');
        })

        ->when($fromDate, fn ($q) =>
            $q->whereDate('dcd.expired_date', '>=', $fromDate)
        )

        ->when($toDate, fn ($q) =>
            $q->whereDate('dcd.expired_date', '<=', $toDate)
        )

        ->select($select)

        ->groupBy('dcd.expired_date', 'dcd.component')   // ✅ FIXED

        ->orderBy('dcd.expired_date')
        ->orderBy('dcd.component')

        ->get();

    break;

            /* -----------------------------------------
             | 2. COMPONENT DISCARD REGISTER
             ----------------------------------------- */
            case 'component_discard_register':

                $reportName = 'Component Discard Register';

                $data = ComponentDiscardRegister::with([
        'user:id,name',
        'validatedBy:id,name',
        'donor:id,blood_group,bag_type,manufacturer',
        'componentData:id,collection_date,expired_date,donor_id'
    ])
    ->whereHas('donor', $donorPermissionScope)
    ->when($fromDate, fn ($q) =>
        $q->whereDate('created_at', '>=', $fromDate)
    )
    ->when($toDate, fn ($q) =>
        $q->whereDate('created_at', '<=', $toDate)
    )
    ->orderBy('id', 'asc')
    ->get();

                break;


            /* -----------------------------------------
             | 3. COMPONENT MASTER REGISTER
             ----------------------------------------- */
            case 'component_master_register':

                $reportName = 'Component Master Register';

                $data = DonorJourney::with([
                        'donor:id,first_name,middle_name,last_name,address,mobile,blood_group,bag_type,manufacturer,segment,batch_number,created_at,user_id,blood_bank_name',
                        'ttdTests:id,donor_journey_id,donor_journey_data_id,test_type,test_result',
                        'componentsData',
                        'componentsData.validatedBy:id,name',
                        'componentsData.discardRegister',
                        'componentsData.patientAllocations.patientJourney'
                    ])

                    // 🔐 APPLY DONOR PERMISSION
                    ->whereHas('donor', $donorPermissionScope)

                    ->when($fromDate, fn ($q) =>
                        $q->whereDate('created_at', '>=', $fromDate)
                    )
                    ->when($toDate, fn ($q) =>
                        $q->whereDate('created_at', '<=', $toDate)
                    )
                    ->orderBy('id', 'asc')
                    ->get();

                break;
                  /* -----------------------------------------
             | 2. COMPONENT DISCARD REGISTER
             ----------------------------------------- */
            case 'autoclave_register':

                $reportName = 'AUTOCLAVE REGISTER';

                $data = ComponentDiscardRegister::with([
        'user:id,name',
        'validatedBy:id,name',
        'donor:id,blood_group,bag_type,manufacturer',
        'componentData:id,collection_date,expired_date,donor_id'
    ])
    ->whereHas('donor', $donorPermissionScope)
    ->where('discard_type','autoclave_discard')
    ->when($fromDate, fn ($q) =>
        $q->whereDate('created_at', '>=', $fromDate)
    )
    ->when($toDate, fn ($q) =>
        $q->whereDate('created_at', '<=', $toDate)
    )
    ->orderBy('id', 'asc')
    ->get();

                break;

            case 'bio_medical_discard_register':

                $reportName = 'BIO MEDICAL DISCARD REGISTER';

                $data = ComponentDiscardRegister::with([
        'user:id,name',
        'validatedBy:id,name',
        'donor:id,blood_group,bag_type,manufacturer,donation_date,created_at',
        'componentData:id,collection_date,expired_date,donor_id'
    ])
    ->whereHas('donor', $donorPermissionScope)
    ->where('discard_type','bio_medical_discard')
    ->when($fromDate, fn ($q) =>
        $q->whereDate('created_at', '>=', $fromDate)
    )
    ->when($toDate, fn ($q) =>
        $q->whereDate('created_at', '<=', $toDate)
    )
    ->orderBy('id', 'asc')
    ->get();

                break;
                

// /* -----------------------------------------
// | DAILY STOCK REGISTER
// ----------------------------------------- */

// case 'daily_stock_register':

//     $reportName = 'DAILY STOCK REPORT SUMMARY';

//     /*
//     |--------------------------------------------------------------------------
//     | DEFAULT CURRENT DATE
//     |--------------------------------------------------------------------------
//     */

//     if (empty($fromDate) && empty($toDate)) {

//         $fromDate = now()->format('Y-m-d');
//         $toDate   = now()->format('Y-m-d');

//     }

//     /*
//     |--------------------------------------------------------------------------
//     | DAILY STOCK SUMMARY
//     |--------------------------------------------------------------------------
//     |
//     | TESTED:
//     | valid_or_invalid = moved
//     |
//     | UNTESTED:
//     | valid_or_invalid IS NULL
//     | OR valid_or_invalid != moved
//     |--------------------------------------------------------------------------
//     */

//     $data = DB::table('donor_journey_components_datas as djcd')

//         /*
//         |--------------------------------------------------------------------------
//         | DONOR JOURNEY
//         |--------------------------------------------------------------------------
//         */

//         ->join(
//             'donor_journeys as dj',
//             'djcd.donor_journey_id',
//             '=',
//             'dj.id'
//         )

//         /*
//         |--------------------------------------------------------------------------
//         | DONOR
//         |--------------------------------------------------------------------------
//         */

//         ->join(
//             'donors as d',
//             'djcd.donor_id',
//             '=',
//             'd.id'
//         )

//         /*
//         |--------------------------------------------------------------------------
//         | DATE FILTER
//         |--------------------------------------------------------------------------
//         */

//         ->when($fromDate, function ($q) use ($fromDate) {

//             $q->whereDate(
//                 'djcd.created_at',
//                 '>=',
//                 $fromDate
//             );

//         })

//         ->when($toDate, function ($q) use ($toDate) {

//             $q->whereDate(
//                 'djcd.created_at',
//                 '<=',
//                 $toDate
//             );

//         })

//         /*
//         |--------------------------------------------------------------------------
//         | SELECT
//         |--------------------------------------------------------------------------
//         */

//         ->select(

//             /*
//             |--------------------------------------------------------------------------
//             | TEST STATUS
//             |--------------------------------------------------------------------------
//             */

//             DB::raw("
//                 CASE

//                     WHEN djcd.valid_or_invalid = 'moved'
//                     THEN 'TESTED'

//                     ELSE 'UNTESTED'

//                 END as test_status
//             "),

//             /*
//             |--------------------------------------------------------------------------
//             | COMPONENT
//             |--------------------------------------------------------------------------
//             */

//             DB::raw("
//                 UPPER(djcd.component) as component
//             "),

//             /*
//             |--------------------------------------------------------------------------
//             | BLOOD GROUP
//             |--------------------------------------------------------------------------
//             */

//             DB::raw("
//                 UPPER(dj.blood_group) as blood_group
//             "),

//             /*
//             |--------------------------------------------------------------------------
//             | TOTAL UNITS
//             |--------------------------------------------------------------------------
//             */

//             DB::raw("
//                 COUNT(djcd.id) as total_units
//             ")

//         )

//         /*
//         |--------------------------------------------------------------------------
//         | GROUP BY
//         |--------------------------------------------------------------------------
//         */

//         ->groupBy(
//             'test_status',
//             'component',
//             'blood_group'
//         )

//         /*
//         |--------------------------------------------------------------------------
//         | ORDER BY
//         |--------------------------------------------------------------------------
//         */

//         ->orderByRaw("
//             CASE
//                 WHEN test_status = 'TESTED'
//                 THEN 1
//                 ELSE 2
//             END
//         ")

//         ->orderBy('component')
//         ->orderBy('blood_group')

//         /*
//         |--------------------------------------------------------------------------
//         | GET
//         |--------------------------------------------------------------------------
//         */

//         ->get();

// break;

/* -----------------------------------------
| DAILY STOCK REGISTER
----------------------------------------- */
// case 'daily_stock_register':

//     $reportName = 'DAILY STOCK REPORT SUMMARY';

//     if (empty($fromDate) && empty($toDate)) {

//         $fromDate = now()->format('Y-m-d');
//         $toDate   = now()->format('Y-m-d');

//     }

//     $data = DB::table('donor_journey_components_datas as djcd')

//         ->join(
//             'donor_journeys as dj',
//             'djcd.donor_journey_id',
//             '=',
//             'dj.id'
//         )

//         ->join(
//             'donors as d',
//             'djcd.donor_id',
//             '=',
//             'd.id'
//         )

//         /* ==========================================
//         | DONOR PERMISSION
//         ========================================== */

//         ->when($scope === 'bank', function ($q) use ($userBank) {

//             $q->whereRaw(
//                 "LOWER(REPLACE(d.blood_bank_name,' ','')) = ?",
//                 [$userBank]
//             );

//         })

//         ->when($scope === 'own', function ($q) use ($user) {

//             $q->where('d.user_id', $user->id);

//         })

//         ->when($scope === 'none', function ($q) {

//             $q->whereRaw('1 = 0');

//         })

//         /* ==========================================
//         | DATE FILTER
//         ========================================== */

//         ->when($fromDate, function ($q) use ($fromDate) {

//             $q->whereDate(
//                 'djcd.created_at',
//                 '>=',
//                 $fromDate
//             );

//         })

//         ->when($toDate, function ($q) use ($toDate) {

//             $q->whereDate(
//                 'djcd.created_at',
//                 '<=',
//                 $toDate
//             );

//         })

//         /* ==========================================
//         | SELECT
//         ========================================== */

//         ->select(

//             DB::raw("
//                 CASE
//                     WHEN djcd.valid_or_invalid = 'moved'
//                     THEN 'TESTED'
//                     ELSE 'UNTESTED'
//                 END as test_status
//             "),

//             DB::raw("
//                 UPPER(djcd.component) as component
//             "),

//             DB::raw("
//                 UPPER(dj.blood_group) as blood_group
//             "),

//             DB::raw("
//                 COUNT(djcd.id) as total_units
//             ")
//         )

//         /* ==========================================
//         | GROUP BY
//         ========================================== */

//         ->groupBy(
//             'test_status',
//             'component',
//             'blood_group'
//         )

//         /* ==========================================
//         | ORDER BY
//         ========================================== */

//         ->orderByRaw("
//             CASE
//                 WHEN test_status = 'TESTED'
//                 THEN 1
//                 ELSE 2
//             END
//         ")

//         ->orderBy('component')
//         ->orderBy('blood_group')

//         ->get();

// break;

/* -----------------------------------------
| DAILY STOCK REGISTER
----------------------------------------- */
// case 'daily_stock_register':

//     $reportName = 'DAILY STOCK REPORT SUMMARY';

//     if (empty($fromDate) && empty($toDate)) {

//         $fromDate = now()->format('Y-m-d');
//         $toDate   = now()->format('Y-m-d');

//     }

//     /*
//     |--------------------------------------------------------------------------
//     | SUMMARY
//     |--------------------------------------------------------------------------
//     */

//     $data = DB::table('donor_journey_components_datas as djcd')

//         ->join(
//             'donor_journeys as dj',
//             'djcd.donor_journey_id',
//             '=',
//             'dj.id'
//         )

//         ->join(
//             'donors as d',
//             'djcd.donor_id',
//             '=',
//             'd.id'
//         )

//         ->when($scope === 'bank', function ($q) use ($userBank) {

//             $q->whereRaw(
//                 "LOWER(REPLACE(d.blood_bank_name,' ','')) = ?",
//                 [$userBank]
//             );

//         })

//         ->when($scope === 'own', function ($q) use ($user) {

//             $q->where('d.user_id', $user->id);

//         })

//         ->when($scope === 'none', function ($q) {

//             $q->whereRaw('1 = 0');

//         })

//         ->when($fromDate, function ($q) use ($fromDate) {

//             $q->whereDate(
//                 'djcd.created_at',
//                 '>=',
//                 $fromDate
//             );

//         })

//         ->when($toDate, function ($q) use ($toDate) {

//             $q->whereDate(
//                 'djcd.created_at',
//                 '<=',
//                 $toDate
//             );

//         })

//         ->select(

//             DB::raw("
//                 CASE
//                     WHEN djcd.valid_or_invalid = 'moved'
//                     THEN 'TESTED'
//                     ELSE 'UNTESTED'
//                 END as test_status
//             "),

//             DB::raw("
//                 UPPER(djcd.component) as component
//             "),

//             DB::raw("
//                 UPPER(dj.blood_group) as blood_group
//             "),

//             DB::raw("
//                 COUNT(djcd.id) as total_units
//             ")
//         )

//         ->groupBy(
//             'test_status',
//             'component',
//             'blood_group'
//         )

//         ->orderByRaw("
//             CASE
//                 WHEN test_status = 'TESTED'
//                 THEN 1
//                 ELSE 2
//             END
//         ")

//         ->orderBy('component')
//         ->orderBy('blood_group')

//         ->get();


//     /*
//     |--------------------------------------------------------------------------
//     | DETAILS
//     |--------------------------------------------------------------------------
//     */

//     $detailData = DB::table('donor_journey_components_datas as djcd')

//         ->join(
//             'donor_journeys as dj',
//             'djcd.donor_journey_id',
//             '=',
//             'dj.id'
//         )

//         ->join(
//             'donors as d',
//             'djcd.donor_id',
//             '=',
//             'd.id'
//         )

//         ->when($scope === 'bank', function ($q) use ($userBank) {

//             $q->whereRaw(
//                 "LOWER(REPLACE(d.blood_bank_name,' ','')) = ?",
//                 [$userBank]
//             );

//         })

//         ->when($scope === 'own', function ($q) use ($user) {

//             $q->where('d.user_id', $user->id);

//         })

//         ->when($scope === 'none', function ($q) {

//             $q->whereRaw('1 = 0');

//         })

//         ->when($fromDate, function ($q) use ($fromDate) {

//             $q->whereDate(
//                 'djcd.created_at',
//                 '>=',
//                 $fromDate
//             );

//         })

//         ->when($toDate, function ($q) use ($toDate) {

//             $q->whereDate(
//                 'djcd.created_at',
//                 '<=',
//                 $toDate
//             );

//         })

//         ->select(

//             DB::raw("
//                 CASE
//                     WHEN djcd.valid_or_invalid = 'moved'
//                     THEN 'TESTED'
//                     ELSE 'UNTESTED'
//                 END as test_status
//             "),

//             DB::raw("
//                 UPPER(djcd.component) as component
//             "),

//             DB::raw("
//                 UPPER(dj.blood_group) as blood_group
//             "),

//             'd.unique_number as unit_id',

//             'djcd.collection_date',

//             'djcd.expired_date'

//         )

//         ->orderBy('component')
//         ->orderBy('blood_group')
//         ->orderBy('unit_id')

//         ->get();

// break;

/* -----------------------------------------
| DAILY STOCK REGISTER
----------------------------------------- */
case 'daily_stock_register':

    $reportName = 'DAILY STOCK REPORT SUMMARY';

    $data = DB::table('donor_journey_components_datas as djcd')

        ->join(
            'donor_journeys as dj',
            'djcd.donor_journey_id',
            '=',
            'dj.id'
        )

        ->join(
            'donors as d',
            'djcd.donor_id',
            '=',
            'd.id'
        )

        /* ==========================================
        | DONOR PERMISSION
        ========================================== */

        ->when($scope === 'bank', function ($q) use ($userBank) {

            $q->whereRaw(
                "LOWER(REPLACE(d.blood_bank_name,' ','')) = ?",
                [$userBank]
            );

        })

        ->when($scope === 'own', function ($q) use ($user) {

            $q->where('d.user_id', $user->id);

        })

        ->when($scope === 'none', function ($q) {

            $q->whereRaw('1 = 0');

        })

        /* ==========================================
        | DATE FILTER (Only if specified)
        ========================================== */

        ->when($fromDate, function ($q) use ($fromDate) {

            $q->where(function ($sub) use ($fromDate) {
                $sub->whereDate('djcd.collection_date', '>=', $fromDate)
                    ->orWhere(function ($s2) use ($fromDate) {
                        $s2->whereNull('djcd.collection_date')
                           ->whereDate('djcd.created_at', '>=', $fromDate);
                    });
            });

        })

        ->when($toDate, function ($q) use ($toDate) {

            $q->where(function ($sub) use ($toDate) {
                $sub->whereDate('djcd.collection_date', '<=', $toDate)
                    ->orWhere(function ($s2) use ($toDate) {
                        $s2->whereNull('djcd.collection_date')
                           ->whereDate('djcd.created_at', '<=', $toDate);
                    });
            });

        })

        /* ==========================================
        | SELECT
        ========================================== */

        ->select(

            DB::raw("
                CASE
                    WHEN djcd.valid_or_invalid = 'moved'
                    THEN 'TESTED'
                    ELSE 'UNTESTED'
                END as test_status
            "),

            DB::raw("
                UPPER(djcd.component) as component
            "),

            DB::raw("
                UPPER(TRIM(REPLACE(COALESCE(NULLIF(TRIM(dj.blood_group), ''), d.blood_group), UNHEX('C2A0'), ' '))) as blood_group
            "),

            DB::raw("
                COUNT(djcd.id) as total_units
            ")
        )

        /* ==========================================
        | GROUP BY
        ========================================== */

        ->groupBy(
            'test_status',
            'component',
            'blood_group'
        )

        /* ==========================================
        | ORDER BY
        ========================================== */

        ->orderByRaw("
            CASE
                WHEN test_status = 'TESTED'
                THEN 1
                ELSE 2
            END
        ")

        ->orderBy('component')
        ->orderBy('blood_group')

        ->get();

        /*
|--------------------------------------------------------------------------
| DETAILS DATA
|--------------------------------------------------------------------------
*/

$detailGroups = DB::table('donor_journey_components_datas as djcd')

    ->join(
        'donor_journeys as dj',
        'djcd.donor_journey_id',
        '=',
        'dj.id'
    )

    ->join(
        'donors as d',
        'djcd.donor_id',
        '=',
        'd.id'
    )

    /* ==========================================
    | DONOR PERMISSION
    ========================================== */

    ->when($scope === 'bank', function ($q) use ($userBank) {

        $q->whereRaw(
            "LOWER(REPLACE(d.blood_bank_name,' ','')) = ?",
            [$userBank]
        );

    })

    ->when($scope === 'own', function ($q) use ($user) {

        $q->where('d.user_id', $user->id);

    })

    ->when($scope === 'none', function ($q) {

        $q->whereRaw('1 = 0');

    })

    /* ==========================================
    | DATE FILTER (Only if specified)
    ========================================== */

    ->when($fromDate, function ($q) use ($fromDate) {

        $q->where(function ($sub) use ($fromDate) {
            $sub->whereDate('djcd.collection_date', '>=', $fromDate)
                ->orWhere(function ($s2) use ($fromDate) {
                    $s2->whereNull('djcd.collection_date')
                       ->whereDate('djcd.created_at', '>=', $fromDate);
                });
        });

    })

    ->when($toDate, function ($q) use ($toDate) {

        $q->where(function ($sub) use ($toDate) {
            $sub->whereDate('djcd.collection_date', '<=', $toDate)
                ->orWhere(function ($s2) use ($toDate) {
                    $s2->whereNull('djcd.collection_date')
                       ->whereDate('djcd.created_at', '<=', $toDate);
                });
        });

    })

    /* ==========================================
    | SELECT
    ========================================== */

    ->select(

        DB::raw("
            CASE
                WHEN djcd.valid_or_invalid = 'moved'
                THEN 'TESTED'
                ELSE 'UNTESTED'
            END as test_status
        "),

        DB::raw("
            UPPER(djcd.component) as component
        "),

        DB::raw("
            UPPER(TRIM(REPLACE(COALESCE(NULLIF(TRIM(dj.blood_group), ''), d.blood_group), UNHEX('C2A0'), ' '))) as blood_group
        "),

        'd.unique_number as unit_id',

        'djcd.collection_date',

        'djcd.expired_date'

    )

    ->orderByRaw("
        CASE
            WHEN djcd.valid_or_invalid = 'moved'
            THEN 1
            ELSE 2
        END
    ")

    ->orderBy('component')
    ->orderBy('blood_group')
    ->orderBy('unit_id')

    ->get()

    ->groupBy('test_status')

    ->map(function ($statusData) {

        return $statusData

            ->groupBy('component')

            ->map(function ($componentData) {

                return $componentData

                    ->groupBy('blood_group');

            });

    });

break;

/* -----------------------------------------
| DAILY STOCK DETAILS
----------------------------------------- */
// case 'daily_stock_details':

//     $reportName = 'Daily Stock Details';

//     $data = DB::table('donor_blood_group_stock_details as dbgsd')

//         ->join(
//             'donor_journey_components_datas as c',
//             'dbgsd.component_data_id',
//             '=',
//             'c.id'
//         )

//         ->join(
//             'donors as d',
//             'dbgsd.donor_id',
//             '=',
//             'd.id'
//         )

//         ->leftJoin(

//             DB::raw('
//                 (
//                     SELECT
//                         donor_journey_id,
//                         MAX(method) as method
//                     FROM donor_journey_ttd_tests
//                     GROUP BY donor_journey_id
//                 ) as dtt
//             '),

//             'dbgsd.donor_journey_id',
//             '=',
//             'dtt.donor_journey_id'
//         )

//         ->where('c.valid_or_invalid', 'moved')

//         // DONOR SCOPE
//         ->when($scope === 'bank', function ($q) use ($userBank) {

//             $q->whereRaw(
//                 "LOWER(REPLACE(d.blood_bank_name,' ','')) = ?",
//                 [$userBank]
//             );

//         })

//         ->when($scope === 'own', function ($q) use ($user) {

//             $q->where('d.user_id', $user->id);

//         })

//         ->when($scope === 'none', function ($q) {

//             $q->whereRaw('1 = 0');

//         })

//         // DATE FILTER
//         ->when($fromDate, function ($q) use ($fromDate) {

//             $q->whereDate(
//                 'c.collection_date',
//                 '>=',
//                 $fromDate
//             );

//         })

//         ->when($toDate, function ($q) use ($toDate) {

//             $q->whereDate(
//                 'c.collection_date',
//                 '<=',
//                 $toDate
//             );

//         })

//         ->select(

//             'd.unique_number as unit_id',

//             'c.collection_date',

//             'c.expired_date',

//             'd.blood_group',

//             DB::raw('UPPER(c.component) as component'),

//             'c.mb_vol as volume',

//             DB::raw("
//                 CASE
//                     WHEN dtt.method IS NULL
//                     THEN 'UNTESTED'
//                     ELSE UPPER(dtt.method)
//                 END as method
//             ")

//         )

//         ->orderBy('c.component')

//         ->orderBy('d.blood_group')

//         ->orderBy('c.collection_date')

//         ->get();

//     // IMPORTANT FOR OLD REPORT DESIGN

//     $componentGroups = $data->groupBy('component');

// break;

/* -----------------------------------------
| DAILY STOCK DETAILS
----------------------------------------- */
case 'daily_stock_details':

    $reportName = 'Daily Stock Details';

    $data = DB::table('donor_blood_group_stock_details as dbgsd')

        ->join(
            'donor_journey_components_datas as c',
            'dbgsd.component_data_id',
            '=',
            'c.id'
        )

        ->join(
            'donors as d',
            'dbgsd.donor_id',
            '=',
            'd.id'
        )

        ->leftJoin(
            DB::raw("
                (
                    SELECT
                        donor_journey_id,
                        MAX(method) as method
                    FROM donor_journey_ttd_tests
                    GROUP BY donor_journey_id
                ) as dtt
            "),
            'dbgsd.donor_journey_id',
            '=',
            'dtt.donor_journey_id'
        )

        ->where('c.valid_or_invalid', 'moved')

        /* ==========================================
        | DONOR PERMISSION
        ========================================== */

        ->when($scope === 'bank', function ($q) use ($userBank) {

            $q->whereRaw(
                "LOWER(REPLACE(d.blood_bank_name,' ','')) = ?",
                [$userBank]
            );

        })

        ->when($scope === 'own', function ($q) use ($user) {

            $q->where('d.user_id', $user->id);

        })

        ->when($scope === 'none', function ($q) {

            $q->whereRaw('1 = 0');

        })

        /* ==========================================
        | DATE FILTER (Only if specified)
        ========================================== */

        ->when($fromDate, function ($q) use ($fromDate) {

            $q->where(function ($sub) use ($fromDate) {
                $sub->whereDate('c.collection_date', '>=', $fromDate)
                    ->orWhere(function ($s2) use ($fromDate) {
                        $s2->whereNull('c.collection_date')
                           ->whereDate('c.created_at', '>=', $fromDate);
                    });
            });

        })

        ->when($toDate, function ($q) use ($toDate) {

            $q->where(function ($sub) use ($toDate) {
                $sub->whereDate('c.collection_date', '<=', $toDate)
                    ->orWhere(function ($s2) use ($toDate) {
                        $s2->whereNull('c.collection_date')
                           ->whereDate('c.created_at', '<=', $toDate);
                    });
            });

        })

        /* ==========================================
        | SELECT
        ========================================== */

        ->select(

            'd.unique_number as unit_id',

            'c.collection_date',

            'c.expired_date',

            DB::raw("UPPER(TRIM(REPLACE(COALESCE(NULLIF(TRIM(d.blood_group), ''), ''), UNHEX('C2A0'), ' '))) as blood_group"),

            DB::raw('UPPER(c.component) as component'),

            'c.mb_vol as volume',

            DB::raw("
                CASE
                    WHEN dtt.method IS NULL
                    THEN 'UNTESTED'
                    ELSE UPPER(dtt.method)
                END as method
            ")

        )

        ->orderBy('c.component')
        ->orderBy('d.blood_group')
        ->orderBy('c.collection_date')

        ->get();

    $componentGroups = $data->groupBy('component');

break;
   
        }

$testKits = [];
$consumables = [];
$donorRows = [];
$extraRows = [];
$testingRows = [];
$componentRows = [];
$discardRows = [];


if ($reportType === 'daily_cash_report') {
    $reportName = 'Consumptions of Test Kits and Consumables';

    // ---------------------------------------------------------
    // 1. BASE DONOR QUERY
    // ---------------------------------------------------------
    $scopeClosure = function($q) use ($scope, $user, $userBank) {
        if ($scope === 'bank') {
            $q->whereRaw("LOWER(REPLACE(blood_bank_name,' ','')) = ?", [$userBank]);
        } elseif ($scope === 'own') {
            $q->where('user_id', $user->id);
        } elseif ($scope === 'none') {
            $q->whereRaw('1 = 0');
        }
    };

    $donorQuery = \App\Models\Donor::query()
        ->where($scopeClosure)
        ->when($fromDate, fn($q) => $q->whereDate('created_at', '>=', $fromDate))
        ->when($toDate, fn($q) => $q->whereDate('created_at', '<=', $toDate));

    $donorsList = (clone $donorQuery)->get();
    
    // Get distinct donor types from DB
    $dbDonorTypes = $donorsList->pluck('donor_type')->filter()->unique()->values()->toArray();
    if(empty($dbDonorTypes)) {
        $dbDonorTypes = ['VOLUNTARY', 'REPLACEMENT']; // Fallback if no donors exist
    }

    $grandMale = 0;
    $grandFem = 0;
    $grandCampMale = 0;
    $grandCampFem = 0;
    $grandTotal = 0;

    foreach ($dbDonorTypes as $dType) {
        // In-house
        $inMale = $donorsList->where('donor_type', $dType)->whereNull('camp_id')->where('gender', 'Male')->count();
        $inFem  = $donorsList->where('donor_type', $dType)->whereNull('camp_id')->where('gender', 'Female')->count();
        // Camp
        $campMale = $donorsList->where('donor_type', $dType)->whereNotNull('camp_id')->where('gender', 'Male')->count();
        $campFem  = $donorsList->where('donor_type', $dType)->whereNotNull('camp_id')->where('gender', 'Female')->count();

        $totMale = $inMale + $campMale;
        $totFem  = $inFem + $campFem;
        $tot     = $totMale + $totFem;

        $malePerc = $tot > 0 ? round(($totMale / $tot) * 100, 2) . '%' : '0%';
        $femPerc  = $tot > 0 ? round(($totFem / $tot) * 100, 2) . '%' : '0%';

        $donorRows[] = [
            $dType . ' Blood Donation', ucfirst(strtolower($dType)) . ' Blood Donor',
            $inMale, $inFem, $campMale, $campFem,
            $totMale, $malePerc, $totFem, $femPerc, $tot
        ];

        $grandMale += $totMale;
        $grandFem += $totFem;
        $grandCampMale += $campMale;
        $grandCampFem += $campFem;
        $grandTotal += $tot;
    }

    // Grand totals
    $grandMalePerc = $grandTotal > 0 ? round(($grandMale / $grandTotal) * 100, 2) . '%' : '0%';
    $grandFemPerc  = $grandTotal > 0 ? round(($grandFem / $grandTotal) * 100, 2) . '%' : '0%';
    
    $donorRows[] = [
        'Grand Total', '',
        $grandMale - $grandCampMale, $grandFem - $grandCampFem, // Inhouse Male, Inhouse Female
        $grandCampMale, $grandCampFem,
        $grandMale, $grandMalePerc, $grandFem, $grandFemPerc, $grandTotal
    ];

    // ---------------------------------------------------------
    // 2. EXTRA ROWS (DEFERRALS & CAMPS)
    // ---------------------------------------------------------
    $repeatDonors = \App\Models\Donor::whereIn('id', $donorsList->pluck('id'))->whereNotNull('last_donated')->count();
    $totalCounseled = $donorsList->count();
    
    $extraRows[] = ['Number of Donors coming for repeat donation', $repeatDonors, '', '', '', ''];
    $extraRows[] = ['Number of Blood Donors Counseled before Donation', $totalCounseled, '', '', '', ''];

    $deferralsList = (clone $donorQuery)->where('donor_defer', 'Yes')->get();
    $extraRows[] = ['Number of Blood Donors Deferred because of following reasons (Total)', $deferralsList->count(), '', '0', '', '0'];

    $distinctReasons = $deferralsList->pluck('deferred_reason')->filter()->unique()->values();
    foreach($distinctReasons as $reason) {
        $count = $deferralsList->where('deferred_reason', $reason)->count();
        if ($count > 0) {
            $extraRows[] = [$reason, $count, '', '', '', '0'];
        }
    }

    $campsCount = \App\Models\Camp::where($scopeClosure)->when($fromDate, fn($q) => $q->whereDate('camp_date', '>=', $fromDate))
        ->when($toDate, fn($q) => $q->whereDate('camp_date', '<=', $toDate))
        ->count();
    $extraRows[] = ['Number of Voluntary Blood Donation Camps Organized', $campsCount, '', '', '', ''];

    // ---------------------------------------------------------
    // 3. TESTING ROWS
    // ---------------------------------------------------------
    $ttdTests = \App\Models\DonorJourneyTtdTest::with('donorJourney.donor')
        ->whereHas('donorJourney', function($q) use ($fromDate, $toDate) {
            $q->when($fromDate, fn($q2) => $q2->whereDate('created_at', '>=', $fromDate))
              ->when($toDate, fn($q2) => $q2->whereDate('created_at', '<=', $toDate));
        })
        ->whereHas('donorJourney.donor', $scopeClosure)
        ->get();

    $distinctTestTypes = $ttdTests->pluck('test_type')->filter()->unique()->values();

    foreach ($distinctTestTypes as $testType) {
        $testData = $ttdTests->where('test_type', $testType);
        
        $volUnits = $testData->filter(fn($t) => strtoupper(optional(optional($t->donorJourney)->donor)->donor_type) === 'VOLUNTARY');
        $repUnits = $testData->filter(fn($t) => strtoupper(optional(optional($t->donorJourney)->donor)->donor_type) === 'REPLACEMENT');

        $volTested = $volUnits->count();
        $volPos = $volUnits->where('test_result', 'Reactive')->count();
        $volPerc = $volTested > 0 ? round(($volPos / $volTested) * 100, 2) . '%' : '0%';

        $repTested = $repUnits->count();
        $repPos = $repUnits->where('test_result', 'Reactive')->count();
        $repPerc = $repTested > 0 ? round(($repPos / $repTested) * 100, 2) . '%' : '0%';

        $testingRows[] = [
            $testType,
            $volTested, $volPos, '', '', $volPerc,
            $repTested, $repPos, '', '', $repPerc
        ];
    }
    
    // Test Kits Dynamic Data
    foreach ($distinctTestTypes as $testType) {
        $testCount = $ttdTests->where('test_type', $testType)->count();
        $testKits[] = [
            $testType . ' Test Kit', '', '', '', $testCount, '', '', '', ''
        ];
    }

    // ---------------------------------------------------------
    // 4. COMPONENT ROWS
    // ---------------------------------------------------------
    $componentData = \App\Models\DonorJourneyComponentsData::whereHas('donor', $scopeClosure)->when($fromDate, fn($q) => $q->whereDate('collection_date', '>=', $fromDate))
        ->when($toDate, fn($q) => $q->whereDate('collection_date', '<=', $toDate))
        ->get();

    $patientAllocations = \App\Models\PatientJourneysAllocation::whereHas('donor', $scopeClosure)->when($fromDate, fn($q) => $q->whereDate('created_at', '>=', $fromDate))
        ->when($toDate, fn($q) => $q->whereDate('created_at', '<=', $toDate))
        ->get();

    $discardData = \App\Models\ComponentDiscardRegister::whereHas('donor', $scopeClosure)->when($fromDate, fn($q) => $q->whereDate('created_at', '>=', $fromDate))
        ->when($toDate, fn($q) => $q->whereDate('created_at', '<=', $toDate))
        ->get()
        ->unique('component_data_id');

    // Fetch master list of components + what exists in components data
    $masterComponents = \App\Models\ComponentTestingMaster::pluck('name')->toArray();
    $collectedComponents = $componentData->pluck('component')->filter(fn($c) => is_string($c))->map(fn($c) => strtoupper($c))->toArray();
    $issuedComponents = $patientAllocations->pluck('component_name')->filter(fn($c) => is_string($c))->map(fn($c) => strtoupper($c))->toArray();
    $discardedComponents = $discardData->pluck('component_name')->filter(fn($c) => is_string($c))->map(fn($c) => strtoupper($c))->toArray();
    
    $allComponents = collect(array_merge($masterComponents, $collectedComponents, $issuedComponents, $discardedComponents))
        ->filter()->unique()->values();

    foreach ($allComponents as $ctype) {
        $collected = $componentData->filter(fn($c) => strtoupper(is_string($c->component) ? $c->component : '') === $ctype)->count();
        $issued = $patientAllocations->filter(fn($c) => strtoupper(is_string($c->component_name) ? $c->component_name : '') === $ctype)->count();
        $discarded = $discardData->filter(fn($c) => strtoupper(is_string($c->component_name) ? $c->component_name : '') === $ctype)->count();
        $balance = max(0, $collected - $issued - $discarded);
        
        if ($collected > 0 || $issued > 0 || $discarded > 0) {
            $componentRows[] = [
                $ctype, '0', $collected, $issued, $discarded, $balance
            ];
        }
    }

    // ---------------------------------------------------------
    // 5. CONSUMABLES DYNAMIC
    // ---------------------------------------------------------
    $distinctBags = $componentData->pluck('bag_type')->filter()->unique()->values();
    foreach($distinctBags as $bagType) {
        $bagCount = $componentData->where('bag_type', $bagType)->count();
        $consumables[] = [
            $bagType . ' Blood Bag', '', '', '', $bagCount, '', '', '', ''
        ];
    }
    // ---------------------------------------------------------
    // 6. CAUSE OF DISCARD
    // ---------------------------------------------------------
    $discardRows = [];
    $totalDiscards = $discardData->count();
    
    // Group discards by category: Outdated, Sero-Reactive, Others
    $outdatedStrs = [];
    $seroStrs = [];
    $otherStrs = [];
    
    $outdatedCount = 0;
    $seroCount = 0;
    $otherCount = 0;

    foreach ($discardData as $d) {
        $r = strtolower($d->reason);
        $comp = strtoupper($d->component_name ?? ''); // use correct component field
        
        if (str_contains($r, 'expir') || str_contains($r, 'date') || str_contains($r, 'outdate')) {
            $outdatedStrs[$comp . ' ' . $d->reason] = ($outdatedStrs[$comp . ' ' . $d->reason] ?? 0) + 1;
            $outdatedCount++;
        } elseif (str_contains($r, 'tti') || str_contains($r, 'reactiv') || str_contains($r, 'sero')) {
            // Try to find the exact test if TTI
            $testName = $d->reason;
            if (str_contains($r, 'tti')) {
                $reactiveTests = \App\Models\DonorJourneyTtdTest::whereHas('donorJourney', fn($q) => $q->where('donor_id', $d->donor_id))
                    ->where('test_result', 'Reactive')
                    ->pluck('test_type')
                    ->toArray();
                if (!empty($reactiveTests)) {
                    $testName = implode('/', $reactiveTests);
                }
            }
            $seroStrs[$comp . ' ' . $testName] = ($seroStrs[$comp . ' ' . $testName] ?? 0) + 1;
            $seroCount++;
        } else {
            $otherStrs[$comp . ' ' . $d->reason] = ($otherStrs[$comp . ' ' . $d->reason] ?? 0) + 1;
            $otherCount++;
        }
    }

    $formatDiscard = function($arr) {
        $parts = [];
        foreach($arr as $key => $count) {
            $parts[] = $count . ' ' . $key;
        }
        return implode(', ', $parts);
    };

    $outdatedPerc = $totalDiscards > 0 ? round(($outdatedCount / $totalDiscards) * 100, 2) . '%' : '0%';
    $seroPerc = $totalDiscards > 0 ? round(($seroCount / $totalDiscards) * 100, 2) . '%' : '0%';
    $otherPerc = $totalDiscards > 0 ? round(($otherCount / $totalDiscards) * 100, 2) . '%' : '0%';

    $discardRows[] = [
        'Outdated Units',
        empty($outdatedStrs) ? '0' : $formatDiscard($outdatedStrs),
        $outdatedPerc
    ];
    $discardRows[] = [
        'Sero-Reactive Units',
        empty($seroStrs) ? '0' : $formatDiscard($seroStrs),
        $seroPerc
    ];
    $discardRows[] = [
        'Others',
        empty($otherStrs) ? '0' : $formatDiscard($otherStrs),
        $otherPerc
    ];
}
    }

    $bloodGroups = [
        "A+" => "A Rh Positive", "A-" => "A Rh Negative",
        "B+" => "B Rh Positive", "B-" => "B Rh Negative",
        "AB+" => "AB Rh Positive", "AB-" => "AB Rh Negative",
        "O+" => "O Rh Positive", "O-" => "O Rh Negative",
        "A" => "A Rh Du Positive", "BomO+" => "Bom O Rh Positive",
        "BomO-" => "Bom O Rh Negative", "A2B+" => "A2B Rh Positive",
        "A2B-" => "A2B Rh Negative", "A2+" => "A2 Rh Positive",
        "A2-" => "A2 Rh Negative",
    ];



    $discardRows = $discardRows ?? [];
    return view(
        'report-analytics.component-report.index',
        compact('data', 'reportType', 'fromDate', 'toDate', 'reportName', 'bloodGroups','testedSummary','componentGroups' ,'detailGroups', 'testKits', 'consumables', 'donorRows', 'extraRows', 'testingRows', 'componentRows', 'discardRows')
    );
}

public function counterReportFilter(Request $request)
{
    $bloodGroups = [
        "A+"    => "A+",
        "A-"    => "A-",
        "B+"    => "B+",
        "B-"    => "B-",
        "AB+"   => "AB+",
        "AB-"   => "AB-",
        "O+"    => "O+",
        "O-"    => "O-",
        "A"     => "A",
        "BomO+" => "BomO+",
        "BomO-" => "BomO-",
        "A2B+"  => "A2B+",
        "A2B-"  => "A2B-",
        "A2+"   => "A2+",
        "A2-"   => "A2-",
    ];

    $user = auth()->user();

    $reportType = $request->report_type;
    $fromDate   = $request->from_date;

    $data = collect();
    $reportName = '';
    $patientRefunds = collect();
    $expenses = collect();

    /* =====================================================
     | SCOPE RESOLUTION
     ===================================================== */

    $userBank = strtolower(
        preg_replace(
            '/\s+/',
            '',
            $user->blood_bank_name ?? ''
        )
    );

    $isSuperAdmin = strtolower(
        $user->is_admin ?? ''
    ) === 'admin';

    $isRoleAdmin = strtolower(
        (string) ($user->role_id ?? '')
    ) === 'admin';

    if ($isSuperAdmin) {

        $scope = 'all';

    } elseif ($isRoleAdmin) {

        $scope = 'bank';

    } elseif (PermissionHelper::check('counter_report_view_all')) {

        $scope = 'all';

    } elseif (PermissionHelper::check('counter_report_view_bank')) {

        $scope = 'bank';

    } elseif (PermissionHelper::check('counter_report_view_own')) {

        $scope = 'own';

    } else {

        $scope = 'none';
    }

    /* =====================================================
     | REPORT SWITCH
     ===================================================== */

    if ($reportType) {

        switch ($reportType) {

            /* =====================================================
             | DAILY CASH REPORT
             ===================================================== */

          case 'daily_cash_report':

    $reportName = 'DAILY CASH REPORT';

    /* =====================================================
     | DEFAULT REPORT DATE
     ===================================================== */

    if (empty($fromDate)) {
        $fromDate = now()->toDateString();
    }

    /* =====================================================
     | PATIENT QUERY WITH USERS LEFT JOIN
     ===================================================== */

    $query = Patient::query()
        ->leftJoin(
            'users',
            'patients.user_id',
            '=',
            'users.id'
        )
        ->select([
            'patients.*',
            'users.name as entry_by_name',
        ]);

    /* =====================================================
     | PERMISSION BASED DATA SCOPE
     ===================================================== */

    if ($scope === 'bank') {

        $query->whereRaw(
            "LOWER(REPLACE(patients.blood_bank_name, ' ', '')) = ?",
            [$userBank]
        );

    } elseif ($scope === 'own') {

        $query->where(
            'patients.user_id',
            $user->id
        );

    } elseif ($scope === 'none') {

        $query->whereRaw('1 = 0');
    }

    /* =====================================================
     | SELECTED DATE FILTER
     ===================================================== */

    $query->whereDate(
        'patients.created_at',
        $fromDate
    );

    /* =====================================================
     | ACTIVE PATIENT CASH DATA
     ===================================================== */

    $data = $query
        ->where(
            'patients.status',
            'active'
        )
        ->orderBy(
            'patients.created_at',
            'asc'
        )
        ->get();

    $patientRefunds = \App\Models\PatientRefund::with('patient', 'user')
        ->whereHas('patient', function ($q) use ($scope, $userBank, $user) {
            if ($scope === 'bank') {
                $q->whereRaw("LOWER(REPLACE(blood_bank_name, ' ', '')) = ?", [$userBank]);
            } elseif ($scope === 'own') {
                $q->where('user_id', $user->id);
            } elseif ($scope === 'none') {
                $q->whereRaw('1 = 0');
            }
        })
        ->whereDate('created_at', $fromDate)
        ->orderBy('created_at', 'asc')
        ->get();

    $expenses = \App\Models\Expense::whereDate('expense_date', $fromDate)
        ->where(function ($q) use ($scope, $userBank, $user) {
            if ($scope === 'bank') {
                $q->whereRaw("LOWER(REPLACE(blood_bank_name, ' ', '')) = ?", [$userBank]);
            } elseif ($scope === 'own') {
                $q->where('user_name', $user->name);
            } elseif ($scope === 'none') {
                $q->whereRaw('1 = 0');
            }
        })
        ->orderBy('expense_date', 'asc')
        ->get();

    break;
            default:

                $reportName = 'REPORT';

                $data = collect();

                break;
        }
    }

    return view(
        'report-analytics.Counter-report.index',
        compact(
            'data',
            'reportType',
            'fromDate',
            'reportName',
            'bloodGroups',
            'patientRefunds',
            'expenses'
        )
    );
}
    


public function MISReportIndex(Request $request, $company)
{
    $user = auth()->user();

    $reportType = $request->report_type;
    $fromDate   = $request->from_date;
    $toDate     = $request->to_date;
    $bagType    = $request->bag_type;

    // ALWAYS define variables
    $voluntaryData   = [];
    $donorTypeTables = [];
    $reportName      = '';
    $componentData   = [];
    $componentName   = '';
    $stockBloodGroups=[];
    $stockRows='';
    $stockDetails='';

    /* =====================================================
     | 🔐 DONOR PERMISSION RESOLUTION
     ===================================================== */
    $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name ?? ''));
    $company  = strtolower(preg_replace('/\s+/', '', $company));

    $isSuperAdmin = strtolower($user->is_admin) === 'admin';
    $isRoleAdmin  = strtolower($user->role_id) === 'admin';

    if ($isSuperAdmin) {
        $scope = 'all';
    } elseif ($isRoleAdmin) {
        $scope = 'bank';
    } elseif (PermissionHelper::check('donor_view_all')) {
        $scope = 'all';
    } elseif (PermissionHelper::check('donor_view_bank')) {
        $scope = 'bank';
    } elseif (PermissionHelper::check('donor_view_own')) {
        $scope = 'own';
    } else {
        $scope = 'none';
    }

    /* =====================================================
     | 🔐 DONOR PERMISSION SCOPE
     ===================================================== */
    $donorPermissionScope = function ($q) use ($scope, $user, $userBank) {

        if ($scope === 'bank') {
            $q->whereRaw(
                "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
                [$userBank]
            );
        }

        if ($scope === 'own') {
            $q->where('user_id', $user->id);
        }

        if ($scope === 'none') {
            $q->whereRaw('1 = 0');
        }
    };

    /* =====================================================
     | 📊 REPORT LOGIC
     ===================================================== */
    if ($reportType) {

        switch ($reportType) {

            /* ------------------------------------------------------------
                TOTAL BAGS COLLECTED
            ------------------------------------------------------------ */
            case 'tables_total_bags_collected':

                $reportName = 'TOTAL BAGS COLLECTED';
                $bagType = $bagType ?? '';

                /* ---------- VOLUNTARY ---------- */
                $voluntaryRecords = DonorJourney::with('donor')
                    ->whereNotNull('ttd_validated_by')
                    ->whereHas('donor', function ($d) use ($donorPermissionScope) {
                        $donorPermissionScope($d);
                        $d->where('donor_type', 'VOLUNTARY');
                    })
                    ->when($bagType, fn($q) =>
                        $q->whereHas('donor', fn($d) =>
                            $d->where('bag_type', $bagType)
                        )
                    )
                    ->when($fromDate, fn($q) =>
                        $q->whereHas('donor', fn($d) =>
                            $d->whereDate('created_at', '>=', $fromDate)
                        )
                    )
                    ->when($toDate, fn($q) =>
                        $q->whereHas('donor', fn($d) =>
                            $d->whereDate('created_at', '<=', $toDate)
                        )
                    )
                    ->get();

                foreach ($voluntaryRecords as $row) {
                    if (!$row->donor) continue;

                    $date   = date('d/M/Y', strtotime($row->donor->created_at));
                    $gender = strtolower($row->donor->gender);

                    $voluntaryData[$date] ??= ['female'=>0,'male'=>0,'total'=>0];
                    $gender === 'female' ? $voluntaryData[$date]['female']++ : $voluntaryData[$date]['male']++;
                    $voluntaryData[$date]['total']++;
                }

                /* ---------- BY DONOR TYPE ---------- */
                $allDonorTypes = ['VOLUNTARY','REPLACEMENT','WALK-IN','INHOUSE','CAMP'];

                foreach ($allDonorTypes as $type) {

                    $records = DonorJourney::with('donor')
                        ->whereNotNull('ttd_validated_by')
                        ->whereHas('donor', function ($d) use ($type, $bagType, $donorPermissionScope) {
                            $donorPermissionScope($d);
                            $d->where('donor_type', $type)
                              ->where('bag_type', $bagType);
                        })
                        ->when($fromDate, fn($q) =>
                            $q->whereHas('donor', fn($d) =>
                                $d->whereDate('created_at', '>=', $fromDate)
                            )
                        )
                        ->when($toDate, fn($q) =>
                            $q->whereHas('donor', fn($d) =>
                                $d->whereDate('created_at', '<=', $toDate)
                            )
                        )
                        ->get();

                    foreach ($records as $row) {
                        if (!$row->donor) continue;

                        $date   = date('d/M/Y', strtotime($row->donor->created_at));
                        $gender = strtolower($row->donor->gender);

                        $donorTypeTables[$type][$date] ??= ['female'=>0,'male'=>0,'total'=>0];
                        $gender === 'female'
                            ? $donorTypeTables[$type][$date]['female']++
                            : $donorTypeTables[$type][$date]['male']++;

                        $donorTypeTables[$type][$date]['total']++;
                    }
                }

            break;

            /* ------------------------------------------------------------
                TOTAL COMPONENT PREPARED
            ------------------------------------------------------------ */
            case 'tables_total_component_prepared':

                $reportName   = 'TOTAL COMPONENT PREPARED';
                $componentName = $request->component;

                $records = DonorJourneyComponentsData::where('valid_or_invalid','moved')
                    ->with(['donorJourney','donor'])
                    ->whereHas('donorJourney', fn($d) =>
                        $d->whereNotNull('ttd_moved_by')
                    )
                    ->whereHas('donor', $donorPermissionScope)
                    ->when($componentName, fn($q) =>
                        $q->where('component', $componentName)
                    )
                    ->when($fromDate, fn($q) =>
                        $q->whereHas('donor', fn($d) =>
                            $d->whereDate('created_at', '>=', $fromDate)
                        )
                    )
                    ->when($toDate, fn($q) =>
                        $q->whereHas('donor', fn($d) =>
                            $d->whereDate('created_at', '<=', $toDate)
                        )
                    )
                    ->get();

                foreach ($records as $row) {
                    if (!$row->donor) continue;
                    $date = date('d/M/Y', strtotime($row->donor->created_at));
                    $componentData[$date]['total'] = ($componentData[$date]['total'] ?? 0) + 1;
                }

            break;
            
              case 'sbtc_report':
$reportName = 'Consumptions of Test Kits and Consumables';

    // ---------------------------------------------------------
    // 1. BASE DONOR QUERY
    // ---------------------------------------------------------
    $scopeClosure = function($q) use ($scope, $user, $userBank) {
        if ($scope === 'bank') {
            $q->whereRaw("LOWER(REPLACE(blood_bank_name,' ','')) = ?", [$userBank]);
        } elseif ($scope === 'own') {
            $q->where('user_id', $user->id);
        } elseif ($scope === 'none') {
            $q->whereRaw('1 = 0');
        }
    };

    $donorQuery = \App\Models\Donor::query()
        ->where($scopeClosure)
        ->when($fromDate, fn($q) => $q->whereDate('created_at', '>=', $fromDate))
        ->when($toDate, fn($q) => $q->whereDate('created_at', '<=', $toDate));

    $donorsList = (clone $donorQuery)->get();
    
    // Get distinct donor types from DB
    $dbDonorTypes = $donorsList->pluck('donor_type')->filter()->unique()->values()->toArray();
    if(empty($dbDonorTypes)) {
        $dbDonorTypes = ['VOLUNTARY', 'REPLACEMENT']; // Fallback if no donors exist
    }

    $grandMale = 0;
    $grandFem = 0;
    $grandCampMale = 0;
    $grandCampFem = 0;
    $grandTotal = 0;

    foreach ($dbDonorTypes as $dType) {
        // In-house
        $inMale = $donorsList->where('donor_type', $dType)->whereNull('camp_id')->where('gender', 'Male')->count();
        $inFem  = $donorsList->where('donor_type', $dType)->whereNull('camp_id')->where('gender', 'Female')->count();
        // Camp
        $campMale = $donorsList->where('donor_type', $dType)->whereNotNull('camp_id')->where('gender', 'Male')->count();
        $campFem  = $donorsList->where('donor_type', $dType)->whereNotNull('camp_id')->where('gender', 'Female')->count();

        $totMale = $inMale + $campMale;
        $totFem  = $inFem + $campFem;
        $tot     = $totMale + $totFem;

        $malePerc = $tot > 0 ? round(($totMale / $tot) * 100, 2) . '%' : '0%';
        $femPerc  = $tot > 0 ? round(($totFem / $tot) * 100, 2) . '%' : '0%';

        $sbtcDonorRows[] = [
            $dType . ' Blood Donation', ucfirst(strtolower($dType)) . ' Blood Donor',
            $inMale, $inFem, $campMale, $campFem,
            $totMale, $malePerc, $totFem, $femPerc, $tot
        ];

        $grandMale += $totMale;
        $grandFem += $totFem;
        $grandCampMale += $campMale;
        $grandCampFem += $campFem;
        $grandTotal += $tot;
    }

    // Grand totals
    $grandMalePerc = $grandTotal > 0 ? round(($grandMale / $grandTotal) * 100, 2) . '%' : '0%';
    $grandFemPerc  = $grandTotal > 0 ? round(($grandFem / $grandTotal) * 100, 2) . '%' : '0%';
    
    $sbtcDonorRows[] = [
        'Grand Total', '',
        $grandMale - $grandCampMale, $grandFem - $grandCampFem, // Inhouse Male, Inhouse Female
        $grandCampMale, $grandCampFem,
        $grandMale, $grandMalePerc, $grandFem, $grandFemPerc, $grandTotal
    ];

    // ---------------------------------------------------------
    // 2. EXTRA ROWS (DEFERRALS & CAMPS)
    // ---------------------------------------------------------
    $repeatDonors = \App\Models\Donor::whereIn('id', $donorsList->pluck('id'))->whereNotNull('last_donated')->count();
    $totalCounseled = $donorsList->count();
    
    $sbtcExtraRows[] = ['Number of Donors coming for repeat donation', $repeatDonors, '', '', '', ''];
    $sbtcExtraRows[] = ['Number of Blood Donors Counseled before Donation', $totalCounseled, '', '', '', ''];

    $deferralsList = (clone $donorQuery)->where('donor_defer', 'Yes')->get();
    $sbtcExtraRows[] = ['Number of Blood Donors Deferred because of following reasons (Total)', $deferralsList->count(), '', '0', '', '0'];

    $distinctReasons = $deferralsList->pluck('deferred_reason')->filter()->unique()->values();
    foreach($distinctReasons as $reason) {
        $count = $deferralsList->where('deferred_reason', $reason)->count();
        if ($count > 0) {
            $sbtcExtraRows[] = [$reason, $count, '', '', '', '0'];
        }
    }

    $campsCount = \App\Models\Camp::where($scopeClosure)->when($fromDate, fn($q) => $q->whereDate('camp_date', '>=', $fromDate))
        ->when($toDate, fn($q) => $q->whereDate('camp_date', '<=', $toDate))
        ->count();
    $sbtcExtraRows[] = ['Number of Voluntary Blood Donation Camps Organized', $campsCount, '', '', '', ''];

    // ---------------------------------------------------------
    // 3. TESTING ROWS
    // ---------------------------------------------------------
    $ttdTests = \App\Models\DonorJourneyTtdTest::with('donorJourney.donor')
        ->whereHas('donorJourney', function($q) use ($fromDate, $toDate) {
            $q->when($fromDate, fn($q2) => $q2->whereDate('created_at', '>=', $fromDate))
              ->when($toDate, fn($q2) => $q2->whereDate('created_at', '<=', $toDate));
        })
        ->whereHas('donorJourney.donor', $scopeClosure)
        ->get();

    $distinctTestTypes = $ttdTests->pluck('test_type')->filter()->unique()->values();

    foreach ($distinctTestTypes as $testType) {
        $testData = $ttdTests->where('test_type', $testType);
        
        $volUnits = $testData->filter(fn($t) => strtoupper(optional(optional($t->donorJourney)->donor)->donor_type) === 'VOLUNTARY');
        $repUnits = $testData->filter(fn($t) => strtoupper(optional(optional($t->donorJourney)->donor)->donor_type) === 'REPLACEMENT');

        $volTested = $volUnits->count();
        $volPos = $volUnits->where('test_result', 'Reactive')->count();
        $volPerc = $volTested > 0 ? round(($volPos / $volTested) * 100, 2) . '%' : '0%';

        $repTested = $repUnits->count();
        $repPos = $repUnits->where('test_result', 'Reactive')->count();
        $repPerc = $repTested > 0 ? round(($repPos / $repTested) * 100, 2) . '%' : '0%';

        $sbtcTestingRows[] = [
            $testType,
            $volTested, $volPos, '', '', $volPerc,
            $repTested, $repPos, '', '', $repPerc
        ];
    }
    
    // Test Kits Dynamic Data
    foreach ($distinctTestTypes as $testType) {
        $testCount = $ttdTests->where('test_type', $testType)->count();
        $sbtcTestKits[] = [
            $testType . ' Test Kit', '', '', '', $testCount, '', '', '', ''
        ];
    }

    // ---------------------------------------------------------
    // 4. COMPONENT ROWS
    // ---------------------------------------------------------
    $componentData = \App\Models\DonorJourneyComponentsData::whereHas('donor', $scopeClosure)->when($fromDate, fn($q) => $q->whereDate('collection_date', '>=', $fromDate))
        ->when($toDate, fn($q) => $q->whereDate('collection_date', '<=', $toDate))
        ->get();

    $patientAllocations = \App\Models\PatientJourneysAllocation::whereHas('donor', $scopeClosure)->when($fromDate, fn($q) => $q->whereDate('created_at', '>=', $fromDate))
        ->when($toDate, fn($q) => $q->whereDate('created_at', '<=', $toDate))
        ->get();

    $discardData = \App\Models\ComponentDiscardRegister::whereHas('donor', $scopeClosure)->when($fromDate, fn($q) => $q->whereDate('created_at', '>=', $fromDate))
        ->when($toDate, fn($q) => $q->whereDate('created_at', '<=', $toDate))
        ->get()
        ->unique('component_data_id');

    // Fetch master list of components + what exists in components data
    $masterComponents = \App\Models\ComponentTestingMaster::pluck('name')->toArray();
    $collectedComponents = $componentData->pluck('component')->filter(fn($c) => is_string($c))->map(fn($c) => strtoupper($c))->toArray();
    $issuedComponents = $patientAllocations->pluck('component_name')->filter(fn($c) => is_string($c))->map(fn($c) => strtoupper($c))->toArray();
    $discardedComponents = $discardData->pluck('component_name')->filter(fn($c) => is_string($c))->map(fn($c) => strtoupper($c))->toArray();
    
    $allComponents = collect(array_merge($masterComponents, $collectedComponents, $issuedComponents, $discardedComponents))
        ->filter()->unique()->values();

    foreach ($allComponents as $ctype) {
        $collected = $componentData->filter(fn($c) => strtoupper(is_string($c->component) ? $c->component : '') === $ctype)->count();
        $issued = $patientAllocations->filter(fn($c) => strtoupper(is_string($c->component_name) ? $c->component_name : '') === $ctype)->count();
        $discarded = $discardData->filter(fn($c) => strtoupper(is_string($c->component_name) ? $c->component_name : '') === $ctype)->count();
        $balance = max(0, $collected - $issued - $discarded);
        
        if ($collected > 0 || $issued > 0 || $discarded > 0) {
            $sbtcComponentRows[] = [
                $ctype, '0', $collected, $issued, $discarded, $balance
            ];
        }
    }

    // ---------------------------------------------------------
    // 5. CONSUMABLES DYNAMIC
    // ---------------------------------------------------------
    $distinctBags = $componentData->pluck('bag_type')->filter()->unique()->values();
    foreach($distinctBags as $bagType) {
        $bagCount = $componentData->where('bag_type', $bagType)->count();
        $sbtcConsumables[] = [
            $bagType . ' Blood Bag', '', '', '', $bagCount, '', '', '', ''
        ];
    }
    // ---------------------------------------------------------
    // 6. CAUSE OF DISCARD
    // ---------------------------------------------------------
    $sbtcDiscardRows = [];
    $totalDiscards = $discardData->count();
    
    // Group discards by category: Outdated, Sero-Reactive, Others
    $outdatedStrs = [];
    $seroStrs = [];
    $otherStrs = [];
    
    $outdatedCount = 0;
    $seroCount = 0;
    $otherCount = 0;

    foreach ($discardData as $d) {
        $r = strtolower($d->reason);
        $comp = strtoupper($d->component_name ?? ''); // use correct component field
        
        if (str_contains($r, 'expir') || str_contains($r, 'date') || str_contains($r, 'outdate')) {
            $outdatedStrs[$comp . ' ' . $d->reason] = ($outdatedStrs[$comp . ' ' . $d->reason] ?? 0) + 1;
            $outdatedCount++;
        } elseif (str_contains($r, 'tti') || str_contains($r, 'reactiv') || str_contains($r, 'sero')) {
            // Try to find the exact test if TTI
            $testName = $d->reason;
            if (str_contains($r, 'tti')) {
                $reactiveTests = \App\Models\DonorJourneyTtdTest::whereHas('donorJourney', fn($q) => $q->where('donor_id', $d->donor_id))
                    ->where('test_result', 'Reactive')
                    ->pluck('test_type')
                    ->toArray();
                if (!empty($reactiveTests)) {
                    $testName = implode('/', $reactiveTests);
                }
            }
            $seroStrs[$comp . ' ' . $testName] = ($seroStrs[$comp . ' ' . $testName] ?? 0) + 1;
            $seroCount++;
        } else {
            $otherStrs[$comp . ' ' . $d->reason] = ($otherStrs[$comp . ' ' . $d->reason] ?? 0) + 1;
            $otherCount++;
        }
    }

    $formatDiscard = function($arr) {
        $parts = [];
        foreach($arr as $key => $count) {
            $parts[] = $count . ' ' . $key;
        }
        return implode(', ', $parts);
    };

    $outdatedPerc = $totalDiscards > 0 ? round(($outdatedCount / $totalDiscards) * 100, 2) . '%' : '0%';
    $seroPerc = $totalDiscards > 0 ? round(($seroCount / $totalDiscards) * 100, 2) . '%' : '0%';
    $otherPerc = $totalDiscards > 0 ? round(($otherCount / $totalDiscards) * 100, 2) . '%' : '0%';

    $sbtcDiscardRows[] = [
        'Outdated Units',
        empty($outdatedStrs) ? '0' : $formatDiscard($outdatedStrs),
        $outdatedPerc
    ];
    $sbtcDiscardRows[] = [
        'Sero-Reactive Units',
        empty($seroStrs) ? '0' : $formatDiscard($seroStrs),
        $seroPerc
    ];
    $sbtcDiscardRows[] = [
        'Others',
        empty($otherStrs) ? '0' : $formatDiscard($otherStrs),
        $otherPerc
    ];
    
    break;
    case 'eraktkosh_report':

    $reportName = 'ERAKTKOSH REPORT';

    /* =====================================================
     | REPORT DATE
     ===================================================== */

    if (empty($fromDate)) {
        $fromDate = now()->toDateString();
    }

    /* =====================================================
     | ERAKTKOSH BLOOD GROUP COLUMNS
     ===================================================== */

    $stockBloodGroups = [
        'O+Ve',
        'O-Ve',
        'A+Ve',
        'A-Ve',
        'B+Ve',
        'B-Ve',
        'AB+Ve',
        'AB-Ve',
        'Oh+Ve',
        'Oh-Ve',
    ];

    /* =====================================================
     | YOUR EXACT COMPONENT MASTER
     |
     | SAME AS componentSelect
     ===================================================== */

    $stockComponents = [
        'PRBC',
        'WHB',
        'SDP',
        'COV-CVP',
        'PRP',
        'RDP',
        'FFP',
        'LD-PRBC',
    ];

    /* =====================================================
     | EMPTY COMPONENT × BLOOD GROUP MATRIX
     ===================================================== */

    $stockRows = [];

    foreach ($stockComponents as $component) {

        $stockRows[$component] = array_fill(
            0,
            count($stockBloodGroups),
            0
        );
    }

    /* =====================================================
     | DATABASE RELATION QUERY
     |
     | STOCK
     |   ↓
     | DONOR
     |   ↓
     | DONOR JOURNEY
     |   ↓
     | COMPONENT DATA
     ===================================================== */

    $stockQuery = \DB::table(
        'donor_blood_group_stock_details as stock'
    )

    /* =====================================================
     | DONOR
     ===================================================== */

    ->join(
        'donors as donor',
        'stock.donor_id',
        '=',
        'donor.id'
    )

    /* =====================================================
     | DONOR JOURNEY
     ===================================================== */

    ->join(
        'donor_journeys as journey',
        function ($join) {

            $join->on(
                'stock.donor_journey_id',
                '=',
                'journey.id'
            );

            $join->on(
                'stock.donor_id',
                '=',
                'journey.donor_id'
            );
        }
    )

    /* =====================================================
     | COMPONENT MASTER
     ===================================================== */

    ->leftJoin(
        'donor_journey_components as component_master',
        function ($join) {

            $join->on(
                'stock.component_id',
                '=',
                'component_master.id'
            );

            $join->on(
                'stock.donor_id',
                '=',
                'component_master.donor_id'
            );
        }
    )

    /* =====================================================
     | COMPONENT DATA
     ===================================================== */

    ->join(
        'donor_journey_components_datas as component_data',
        function ($join) {

            $join->on(
                'stock.component_data_id',
                '=',
                'component_data.id'
            );

            $join->on(
                'stock.donor_id',
                '=',
                'component_data.donor_id'
            );

            $join->on(
                'stock.donor_journey_id',
                '=',
                'component_data.donor_journey_id'
            );
        }
    )

    /* =====================================================
     | SELECT DATABASE DATA
     ===================================================== */

    ->select([

        /* STOCK */

        'stock.id as stock_detail_id',

        'stock.user_id as stock_user_id',

        'stock.blood_stock_id',

        'stock.donor_id',

        'stock.donor_journey_id',

        'stock.component_id',

        'stock.component_data_id',

        'stock.bagbarcode as stock_bagbarcode',

        'stock.status as stock_status',

        'stock.created_at as stock_created_at',

        'stock.updated_at as stock_updated_at',


        /* DONOR */

        'donor.donor_id as donor_number',

        'donor.user_id as donor_user_id',

        'donor.blood_bank_name',

        'donor.donor_type',

        'donor.prefix',

        'donor.first_name',

        'donor.middle_name',

        'donor.last_name',

        'donor.gender',

        'donor.mobile',

        'donor.blood_group as donor_blood_group',

        'donor.donation_date',

        'donor.donation_time',

        'donor.bag_type',

        'donor.unique_number',


        /* DONOR JOURNEY */

        'journey.id as journey_id',

        'journey.blood_group as journey_blood_group',

        'journey.blood_group_date',

        'journey.blood_group_time',

        'journey.blood_group_test_by',

        'journey.blood_group_validated_by',

        'journey.component_type as journey_component_type',

        'journey.component_subtype as journey_component_subtype',

        'journey.ttd_test_by',

        'journey.ttd_validated_by',

        'journey.ttd_moved_by',

        'journey.ttd_validation_date',

        'journey.ttd_validation_time',


        /* COMPONENT MASTER */

        'component_master.component_type as master_component_type',

        'component_master.component_subtype as master_component_subtype',

        'component_master.bag_count',

        'component_master.component_date',

        'component_master.component_time',

        'component_master.component_technician',

        'component_master.status as component_master_status',


        /* COMPONENT DATA */

        'component_data.id as component_data_row_id',

        'component_data.bagbarcode',

        'component_data.collection_date',

        'component_data.collection_time',

        'component_data.component',

        'component_data.segment_tube_no',

        'component_data.result',

        'component_data.mb_vol',

        'component_data.expired_date',

        'component_data.validated_by',

        'component_data.validated_date',

        'component_data.validated_time',

        'component_data.valid_or_invalid',

        'component_data.stock_wait',

        'component_data.available_vol',

    ]);

    /* =====================================================
     | PERMISSION BASED DONOR SCOPE
     ===================================================== */

    if ($scope === 'bank') {

        $stockQuery->whereRaw(
            "LOWER(REPLACE(donor.blood_bank_name,' ','')) = ?",
            [$userBank]
        );

    } elseif ($scope === 'own') {

        $stockQuery->where(
            'donor.user_id',
            $user->id
        );

    } elseif ($scope === 'none') {

        $stockQuery->whereRaw(
            '1 = 0'
        );
    }

    /* =====================================================
     | DONOR MUST BE ACTIVE
     ===================================================== */

    $stockQuery->where(
        'donor.status',
        'active'
    );

    /* =====================================================
     | TTD COMPLETED AND MOVED
     ===================================================== */

    $stockQuery->whereNotNull(
        'journey.ttd_moved_by'
    );

    /* =====================================================
     | COMPONENT MOVED
     ===================================================== */

    $stockQuery->where(
        'component_data.valid_or_invalid',
        'moved'
    );

    /* =====================================================
     | COMPONENT EXISTS
     ===================================================== */

    $stockQuery->whereNotNull(
        'component_data.component'
    );

    $stockQuery->whereNotNull(
        'component_data.bagbarcode'
    );

    /* =====================================================
     | REPORT DATE
     |
     | Stock prepared up to selected date
     ===================================================== */

    $stockQuery->whereDate(
        'component_data.collection_date',
        '<=',
        $fromDate
    );

    /* =====================================================
     | GET DATABASE DATA
     ===================================================== */

    $stockDetails = $stockQuery

        ->orderBy(
            'component_data.collection_date',
            'asc'
        )

        ->orderBy(
            'component_data.collection_time',
            'asc'
        )

        ->get()

        ->unique(
            'component_data_id'
        )

        ->values();

    /* =====================================================
     | BLOOD GROUP NORMALIZATION
     ===================================================== */

    $bloodGroupMap = [

        'O+'              => 'O+Ve',
        'O POSITIVE'      => 'O+Ve',
        'O RH POSITIVE'   => 'O+Ve',
        'O RH +VE'        => 'O+Ve',

        'O-'              => 'O-Ve',
        'O NEGATIVE'      => 'O-Ve',
        'O RH NEGATIVE'   => 'O-Ve',
        'O RH -VE'        => 'O-Ve',

        'A+'              => 'A+Ve',
        'A POSITIVE'      => 'A+Ve',
        'A RH POSITIVE'   => 'A+Ve',
        'A RH +VE'        => 'A+Ve',

        'A-'              => 'A-Ve',
        'A NEGATIVE'      => 'A-Ve',
        'A RH NEGATIVE'   => 'A-Ve',
        'A RH -VE'        => 'A-Ve',

        'B+'              => 'B+Ve',
        'B POSITIVE'      => 'B+Ve',
        'B RH POSITIVE'   => 'B+Ve',
        'B RH +VE'        => 'B+Ve',

        'B-'              => 'B-Ve',
        'B NEGATIVE'      => 'B-Ve',
        'B RH NEGATIVE'   => 'B-Ve',
        'B RH -VE'        => 'B-Ve',

        'AB+'             => 'AB+Ve',
        'AB POSITIVE'     => 'AB+Ve',
        'AB RH POSITIVE'  => 'AB+Ve',
        'AB RH +VE'       => 'AB+Ve',

        'AB-'             => 'AB-Ve',
        'AB NEGATIVE'     => 'AB-Ve',
        'AB RH NEGATIVE'  => 'AB-Ve',
        'AB RH -VE'       => 'AB-Ve',

        'BOMO+'           => 'Oh+Ve',
        'BOM O+'          => 'Oh+Ve',
        'OH+'             => 'Oh+Ve',
        'OH POSITIVE'     => 'Oh+Ve',

        'BOMO-'           => 'Oh-Ve',
        'BOM O-'          => 'Oh-Ve',
        'OH-'             => 'Oh-Ve',
        'OH NEGATIVE'     => 'Oh-Ve',
    ];

    /* =====================================================
     | BUILD REPORT FROM YOUR EXACT COMPONENTS
     ===================================================== */

    foreach ($stockDetails as $stock) {

        /* =================================================
         | COMPONENT FROM YOUR DATABASE
         ================================================= */

        $component = strtoupper(
            trim(
                $stock->component ?? ''
            )
        );

        /*
         | Only components from your componentSelect.
         */

        if (!in_array(
            $component,
            $stockComponents,
            true
        )) {
            continue;
        }

        /* =================================================
         | BLOOD GROUP
         |
         | Tested blood group has first priority.
         ================================================= */

        $bloodGroup = strtoupper(
            trim(
                $stock->journey_blood_group
                    ?: $stock->donor_blood_group
                    ?: ''
            )
        );

        $bloodGroup = preg_replace(
            '/\s+/',
            ' ',
            $bloodGroup
        );

        $reportBloodGroup = $bloodGroupMap[
            $bloodGroup
        ] ?? null;

        if (!$reportBloodGroup) {
            continue;
        }

        /* =================================================
         | FIND COLUMN
         ================================================= */

        $bloodGroupIndex = array_search(
            $reportBloodGroup,
            $stockBloodGroups,
            true
        );

        if ($bloodGroupIndex === false) {
            continue;
        }

        /* =================================================
         | COUNT EXACT COMPONENT
         ================================================= */

        $stockRows[
            $component
        ][
            $bloodGroupIndex
        ]++;
    }

break;

            /* ------------------------------------------------------------
                TOTAL COMPONENT DISCARDED
            ------------------------------------------------------------ */
            case 'tables_total_component_discard':

                $reportName   = 'TOTAL COMPONENT DISCARDED';
                $componentName = $request->component;

                $records = DonorJourneyComponentsData::where('valid_or_invalid','invalid')
                    ->with(['donorJourney','donor'])
                    ->whereHas('donor', $donorPermissionScope)
                    ->when($componentName, fn($q) =>
                        $q->where('component', $componentName)
                    )
                    ->when($fromDate, fn($q) =>
                        $q->whereHas('donor', fn($d) =>
                            $d->whereDate('created_at', '>=', $fromDate)
                        )
                    )
                    ->when($toDate, fn($q) =>
                        $q->whereHas('donor', fn($d) =>
                            $d->whereDate('created_at', '<=', $toDate)
                        )
                    )
                    ->get();

                foreach ($records as $row) {
                    if (!$row->donor) continue;
                    $date = date('d/M/Y', strtotime($row->donor->created_at));
                    $componentData[$date]['total'] = ($componentData[$date]['total'] ?? 0) + 1;
                }

            break;

            default:
                $reportName = 'REPORT';
        }
    }

    // return view('report-analytics.MIS-report.index', compact(
    //     'reportType',
    //     'fromDate',
    //     'toDate',
    //     'reportName',
    //     'voluntaryData',
    //     'donorTypeTables',
    //     'componentName',
    //     'componentData'
    // ));
    $sbtcTestKits = $sbtcTestKits ?? [];
    $sbtcConsumables = $sbtcConsumables ?? [];
    $sbtcDonorRows = $sbtcDonorRows ?? [];
    $sbtcExtraRows = $sbtcExtraRows ?? [];
    $sbtcTestingRows = $sbtcTestingRows ?? [];
    $sbtcComponentRows = $sbtcComponentRows ?? [];
    $sbtcDiscardRows = $sbtcDiscardRows ?? [];

    return view('report-analytics.MIS-report.index', compact(
    'reportType',
    'fromDate',
    'toDate',
    'reportName',
    'voluntaryData',
    'donorTypeTables',
    'componentName',
    'componentData',
    'stockBloodGroups',
    'stockRows',
    'stockDetails',
    'sbtcTestKits',
    'sbtcConsumables',
    'sbtcDonorRows',
    'sbtcExtraRows',
    'sbtcTestingRows',
    'sbtcComponentRows',
    'sbtcDiscardRows'
));
}

     public function loanReportIndex($company)
    {
        return view('report-analytics.loan-report.view-all-report');
    }

    /**
     * Blood Bag History & Traceability Index
     */
    public function bloodBagHistoryIndex(Request $request, $company)
    {
        $user = auth()->user();
        $isSuperAdmin = $user && strtolower($user->is_admin) === 'admin';
        $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name ?? ''));
        $company = strtolower(preg_replace('/\s+/', '', $company));

        $canViewAll  = PermissionHelper::check('blood_bag_report_view_all') || $isSuperAdmin;
        $canViewBank = PermissionHelper::check('blood_bag_report_view_bank') || ($user && strtolower($user->role_id) === 'admin');
        $canViewOwn  = PermissionHelper::check('blood_bag_report_view_own');

        // If direct search query is given, redirect to search.unit
        if ($request->filled('q')) {
            return redirect()->route('search.unit', ['company' => $company, 'q' => trim($request->q)]);
        }

        $donorQuery = \App\Models\Donor::whereNotNull('unique_number')
            ->where('unique_number', '!=', '')
            ->where('donor_type', '!=', 'IMPORT DATA');

        if ($canViewAll) {
            // Full access
        } elseif ($canViewBank) {
            $donorQuery->whereRaw("LOWER(REPLACE(blood_bank_name,' ','')) = ?", [$userBank]);
        } elseif ($canViewOwn) {
            $donorQuery->where('user_id', $user->id);
        } else {
            $donorQuery->whereRaw('1 = 0');
        }

        // Search filter
        if ($request->filled('search')) {
            $term = trim($request->search);
            $donorQuery->where(function ($q) use ($term) {
                $q->where('unique_number', 'like', "%{$term}%")
                  ->orWhere('first_name', 'like', "%{$term}%")
                  ->orWhere('last_name', 'like', "%{$term}%")
                  ->orWhere('mobile', 'like', "%{$term}%")
                  ->orWhere('batch_number', 'like', "%{$term}%")
                  ->orWhere('segment', 'like', "%{$term}%");
            });
        }

        // Blood Group filter
        if ($request->filled('blood_group')) {
            $donorQuery->where('blood_group', $request->blood_group);
        }

        // Date filters
        if ($request->filled('from_date')) {
            $donorQuery->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $donorQuery->whereDate('created_at', '<=', $request->to_date);
        }

        $totalBags = (clone $donorQuery)->count();

        $donors = $donorQuery->with([
                'donorJourneys' => function ($q) {
                    $q->latest('id')->with(['componentsData', 'ttdTests']);
                }
            ])
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('report-analytics.blood-bag-history.index', compact('company', 'donors', 'totalBags'));
    }

}
