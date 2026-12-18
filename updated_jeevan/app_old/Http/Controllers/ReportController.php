<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\PatientJourneysAllocation;
use App\Models\DonorJourneyComponentsData;
use App\Models\DonorJourney;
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
    
// public function patientReportFilter(Request $request)
// {
//     $reportType = $request->report_type;
//     $fromDate   = $request->from_date;
//     $toDate     = $request->to_date;

//     $data = collect(); 
//     $reportName = '';

//     if ($reportType) {

//         switch ($reportType) {

//             // -----------------------------------------
//             // 1. PATIENT DU TEST REGISTER
//             // -----------------------------------------
//             case 'patient_du_test_register':
//                 $reportName = 'PATIENT DU TEST REGISTER';

//               $data = \DB::table('patient_journeys')
//                     ->join('patients', 'patient_journeys.patient_id', '=', 'patients.id')
//                     ->leftJoin('users', 'patient_journeys.validated_by', '=', 'users.id')
//                     ->when($fromDate, function ($q) use ($fromDate) {
//                         $q->whereDate('patient_journeys.created_at', '>=', $fromDate);
//                     })
//                     ->when($toDate, function ($q) use ($toDate) {
//                         $q->whereDate('patient_journeys.created_at', '<=', $toDate);
//                     })
//                     ->select(
//                         'patient_journeys.*',

//                         // Patient details
//                         'patients.first_name',
//                         'patients.middle_name',
//                         'patients.surname as last_name',
//                         'patients.unique_no',
//                         'patients.hospital',

//                         // User name
//                         'users.name as validated_by_name'
//                     )
//                     ->orderBy('patient_journeys.created_at', 'asc')
//                     ->get();
//                 break;


//          // -----------------------------------------
// // 2. Cross match register Report Logic
// // -----------------------------------------
// case 'cross_match_register':

//     $reportName = 'Cross Match Register';

//     $data = PatientJourneysAllocation::query()
//         // Eager load related data for efficient querying
//         ->with([
//             'patient',
//             'patientJourney.patient',
//             'patientJourney.crossValidatedByUser:id,name',
//             'donor',
//             'componentData',
//             'subComponent',
//             'bloodStock'
//         ])
//         // Filter allocations based on PatientJourney criteria
//         ->whereHas('patientJourney', function ($q) use ($fromDate, $toDate) {

//             // âœ” Only include entries that have been cross-match validated
//             $q->whereNotNull('cross_validated_by')

//               // Apply date range filters based on journey creation date
//               ->when($fromDate, fn($q) => $q->whereDate('created_at', '>=', $fromDate))
//               ->when($toDate, fn($q) => $q->whereDate('created_at', '<=', $toDate));
//         })
//         // Order by ID
//         ->orderBy('id', 'asc')
//         ->get()
//         // Map and transform data for final report output
//         ->map(function ($row) {

//             $journey = $row->patientJourney;
//             $patient = $row->patient ?? $journey->patient;

//             // Map component and volume details
//             $row->component                = $row->component_name;
//             $row->qty_ml                   = $row->volume ?? $row->sub_vol;
//             $row->unit_no                  = $row->sub_component_name ?? $row->bagbarcode;
            
//             // Format patient identification (Name / ID)
//             $row->patient_name_id          = trim(($patient->first_name ?? '') . ' ' . ($patient->middle_name ?? '') . ' ' . ($patient->surname ?? ''))
//                                               . ' / ' . ($patient->unique_no ?? '');
            
//             // Format patient age and sex
//             $row->age_sex = 
//                 ($patient->age ?? '-') . 
//                 ($patient->age_unit ? ' ' . $patient->age_unit : '') . 
//                 ' / ' . 
//                 ($patient->gender ?? '-');

//             // Map hospital and blood group details
//             $row->hospital_doctor          = $patient->hospital ?? '-';
//             $row->unit_blood_group         = $row->donor->blood_group ?? '-';
//             $row->patient_blood_group      = $journey->blood_group ?? '-';
            
//             // Determine cross-match compatibility result string
//             $row->cross_match_result =
//                 in_array(strtolower($journey->cross_compatibility), ['yes', 'compatible'])
//                     ? 'Compatible'
//                     : 'Incompatible';

//             // Map cross-match method and performing user
//             $row->cross_method             = $journey->cross_method ?? '-';
//             $row->done_by                  = $journey->crossValidatedByUser->name ?? '-';

//             // Combine date and time fields and format the output datetime string
//             $row->cm_datetime = \Carbon\Carbon::parse(
//                 ($journey->cross_validation_date ?? '') . ' ' . ($journey->cross_validation_time ?? '')
//             )->format('d/M/Y h:i A');

//             return $row;
//         });

//     break;



//                 case 'patient_bg_register':
//                 $reportName = 'PATIENT BG REGISTER';
//                 $data = \DB::table('patient_journeys')
//                     ->join('patients', 'patient_journeys.patient_id', '=', 'patients.id')
//                     ->leftJoin('users', 'patient_journeys.validated_by', '=', 'users.id')
//                     ->when($fromDate, function ($q) use ($fromDate) {
//                         $q->whereDate('patient_journeys.created_at', '>=', $fromDate);
//                     })
//                     ->when($toDate, function ($q) use ($toDate) {
//                         $q->whereDate('patient_journeys.created_at', '<=', $toDate);
//                     })
//                     ->select(
//                         'patient_journeys.*',

//                         // Patient details
//                         'patients.first_name',
//                         'patients.middle_name',
//                         'patients.surname as last_name',
//                         'patients.unique_no',
//                         'patients.hospital',

//                         // User name
//                         'users.name as validated_by_name'
//                     )
//                     ->orderBy('patient_journeys.created_at', 'asc')
//                     ->get();
                
//                 break;

// case 'issue_register':

//     $reportName = 'Issue Register';

//     $data = PatientJourneysAllocation::query()
//         ->with([
//             'patient',
//             'donor',
//             'componentData',
//             'subComponent',
//             'bloodStock',
//             'patientJourney.patient',
//             'patientJourney.issuedByUser:id,name'
//         ])
//         ->whereHas('patientJourney', function ($q) use ($fromDate, $toDate) {
//             $q->whereNotNull('issued_by')
//               ->when($fromDate, fn($q) => $q->whereDate('bag_issue_date', '>=', $fromDate))
//               ->when($toDate, fn($q) => $q->whereDate('bag_issue_date', '<=', $toDate));
//         })
//         ->orderBy('id', 'asc')
//         ->get()
//         ->map(function ($row) {

//             $journey = $row->patientJourney;
//             $patient = $row->patient ?? $journey->patient;

//             // -----------------------------
//             // ISSUE DATE & TIME
//             // -----------------------------
//             $row->issue_datetime = \Carbon\Carbon::parse(
//                 ($journey->bag_issue_date ?? '') . ' ' . ($journey->bag_issue_time ?? '')
//             )->format('d/M/Y h:i A');

//             // -----------------------------
//             // BASIC FIELDS
//             // -----------------------------
//             $row->issue_no = $row->bag_issue_no_unique;
//             $row->unit_no  = $row->sub_component_name ?? '-';
//             $row->tube_no  = $row->donor->segment ?? '-';

//             $row->component_name = $row->component_name;
//             $row->volume_ml      = intval($row->volume ?? $row->sub_vol) . ' ml';

//             // -----------------------------
//             // COLLECTION DATE (Donor)
//             // -----------------------------
//             $row->collection_date = $row->donor->created_at
//                 ? \Carbon\Carbon::parse($row->donor->created_at)->format('d-M-Y')
//                 : '-';

//             // -----------------------------
//             // EXPIRY DATE (ComponentData)
//             // -----------------------------
//             $row->expiry_date = $row->componentData->expired_date
//                 ? \Carbon\Carbon::parse($row->componentData->expired_date)->format('d-M-Y')
//                 : '-';

//             // -----------------------------
//             // BLOOD GROUPS
//             // -----------------------------
//             $row->bag_blood_group     = $row->donor->blood_group ?? '-';
//           $row->patient_blood_group = $journey->blood_group ?? '-'; 

//             // -----------------------------
//             // PATIENT INFO
//             // -----------------------------
//             $row->patient_name = trim(
//                 ($patient->first_name ?? '') . ' ' . ($patient->middle_name ?? '') . ' ' . ($patient->surname ?? '')
//             );

//             $row->age_sex = trim(
//                 ($patient->age ?? '-') . ' ' . ($patient->age_unit ?? '')
//             ) . ' / ' . ($patient->gender ?? '-');

//             $row->hospital = $patient->hospital ?? '-';
//             $row->indication = $patient->transfusion_indication ?? '-';

//             // -----------------------------
//             // CROSS MATCH FIELDS
//             // -----------------------------
//             $row->cross_match = in_array(strtolower($journey->cross_compatibility), ['yes', 'compatible'])
//                 ? 'Compatible'
//                 : 'Incompatible';

//             $row->cross_method = $journey->cross_method ?? '-';

//             // -----------------------------
//             // VISUAL INSPECTION
//             // -----------------------------
//             if ($journey->bag_issue_visual == 'all') {
//                 $row->visual_inspection = "1. No clots.\n2. No signs of Hemolysis.\n3. No Discolouration.";
//             } else {
//                 $row->visual_inspection = "-";
//             }

//             // -----------------------------
//             // ISSUED BY
//             // -----------------------------
//             $row->issued_by_name = $journey->issuedByUser->name ?? '-';

//             return $row;
//         });

//     break;



// case 'sample_discard_register':
//     $data = \DB::table('patient_journeys')
//         ->join('patients', 'patient_journeys.patient_id', '=', 'patients.id')

//         // Filter only rows where bag_issue_date is NOT NULL
//         ->whereNotNull('patient_journeys.bag_issue_date')

//         // Date filters
//         ->when($fromDate, function ($q) use ($fromDate) {
//             $q->whereDate('patient_journeys.created_at', '>=', $fromDate);
//         })
//         ->when($toDate, function ($q) use ($toDate) {
//             $q->whereDate('patient_journeys.created_at', '<=', $toDate);
//         })

//         ->select(
//             'patient_journeys.*',
//             'patients.first_name',
//             'patients.middle_name',
//             'patients.surname as last_name',
//             'patients.unique_no',
//             'patients.hospital',
//             'patients.age',
//             'patients.age_unit',
//             'patients.gender',
//             'patients.transfusion_indication'
//         )
//         ->orderBy('patient_journeys.created_at', 'asc')
//         ->get();
//     break;


//             // -----------------------------------------
//             default:
//                 $reportName = 'REPORT';
//                 $data = collect();
//                 break;
//         }
//     }
    
//     $bloodGroups = [
//     "A+"   => "A Rh Positive",
//     "A-"   => "A Rh Negative",
//     "B+"   => "B Rh Positive",
//     "B-"   => "B Rh Negative",
//     "AB+"  => "AB Rh Positive",
//     "AB-"  => "AB Rh Negative",
//     "O+"   => "O Rh Positive",
//     "O-"   => "O Rh Negative",
//     "A"    => "A Rh Du Positive",
//     "BomO+" => "Bom O Rh Positive",
//     "BomO-" => "Bom O Rh Negative",
//     "A2B+" => "A2B Rh Positive",
//     "A2B-" => "A2B Rh Negative",
//     "A2+"  => "A2 Rh Positive",
//     "A2-"  => "A2 Rh Negative",
// ];


//     return view('report-analytics.patient-report.index', compact(
//         'data',
//         'reportType',
//         'fromDate',
//         'toDate',
//         'reportName',
//         'bloodGroups'
//     ));
// }

 public function patientReportFilter(Request $request)
{
    $user = auth()->user();

    $reportType = $request->report_type;
    $fromDate   = $request->from_date;
    $toDate     = $request->to_date;

    $data = collect();
    $reportName = '';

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

                    // 🔐 PATIENT PERMISSION
                    ->when($scope === 'bank', fn ($q) =>
                        $q->whereRaw(
                            "LOWER(REPLACE(patients.blood_bank_name,' ','')) = ?",
                            [$userBank]
                        )
                    )
                    ->when($scope === 'own', fn ($q) =>
                        $q->where('patients.user_id', $user->id)
                    )
                    ->when($scope === 'none', fn ($q) =>
                        $q->whereRaw('1 = 0')
                    )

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

                    ->when($scope === 'bank', fn ($q) =>
                        $q->whereRaw(
                            "LOWER(REPLACE(patients.blood_bank_name,' ','')) = ?",
                            [$userBank]
                        )
                    )
                    ->when($scope === 'own', fn ($q) =>
                        $q->where('patients.user_id', $user->id)
                    )
                    ->when($scope === 'none', fn ($q) =>
                        $q->whereRaw('1 = 0')
                    )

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

            $row->issue_datetime = \Carbon\Carbon::parse(
                ($journey->bag_issue_date ?? '') . ' ' . ($journey->bag_issue_time ?? '')
            )->format('d/M/Y h:i A');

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


            /* -----------------------------------------
             | 5. SAMPLE DISCARD REGISTER
             ----------------------------------------- */
            case 'sample_discard_register':

                $reportName = 'Sample Discard Register';

                $data = \DB::table('patient_journeys')
                    ->join('patients', 'patient_journeys.patient_id', '=', 'patients.id')

                    ->when($scope === 'bank', fn ($q) =>
                        $q->whereRaw(
                            "LOWER(REPLACE(patients.blood_bank_name,' ','')) = ?",
                            [$userBank]
                        )
                    )
                    ->when($scope === 'own', fn ($q) =>
                        $q->where('patients.user_id', $user->id)
                    )
                    ->when($scope === 'none', fn ($q) =>
                        $q->whereRaw('1 = 0')
                    )

                    ->whereNotNull('patient_journeys.bag_issue_date')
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
                        'patients.age',
                        'patients.age_unit',
                        'patients.gender',
                        'patients.transfusion_indication'
                    )
                    ->orderBy('patient_journeys.created_at', 'asc')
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

    return view('report-analytics.patient-report.index', compact(
        'data',
        'reportType',
        'fromDate',
        'toDate',
        'reportName',
        'bloodGroups'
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
     | REPORT SWITCH
     ===================================================== */
    if ($reportType) {

        switch ($reportType) {

            /* =====================================================
             | DONOR TTI REGISTER REPORT
             ===================================================== */
            case 'tti_report':

                $reportName = 'TTI REPORT';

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

                    /* 📊 SELECT WITH PIVOT */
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

                        \DB::raw("MAX(CASE WHEN t.test_type='HIV' THEN t.test_result END) as hiv_result"),
                        \DB::raw("MAX(CASE WHEN t.test_type='HIV' THEN t.method END) as hiv_method"),

                        \DB::raw("MAX(CASE WHEN t.test_type='HBSAG' THEN t.test_result END) as hbsag_result"),
                        \DB::raw("MAX(CASE WHEN t.test_type='HBSAG' THEN t.method END) as hbsag_method"),

                        \DB::raw("MAX(CASE WHEN t.test_type='HCV' THEN t.test_result END) as hcv_result"),
                        \DB::raw("MAX(CASE WHEN t.test_type='HCV' THEN t.method END) as hcv_method"),

                        \DB::raw("MAX(CASE WHEN t.test_type='VDRL' THEN t.test_result END) as vdrl_result"),
                        \DB::raw("MAX(CASE WHEN t.test_type='VDRL' THEN t.method END) as vdrl_method"),

                        \DB::raw("MAX(CASE WHEN t.test_type='MP' THEN t.test_result END) as mp_result"),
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

public function counterReportFilter(Request $request)
{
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
     | REPORT SWITCH
     ===================================================== */
    if ($reportType) {

        switch ($reportType) {

            /* =====================================================
             | DONOR TTI REGISTER REPORT
             ===================================================== */
case 'c1_daily_stock_near_to_expiry_report':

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

        ->where('dbgd.status', 'available')
        // ->where('dcd.valid_or_invalid', 'valid')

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


            default:
                $reportName = 'REPORT';
                $data = collect();
                break;
        }
    }

   

    return view('report-analytics.Counter-report.index', compact(
        'data',
        'reportType',
        'fromDate',
        'toDate',
        'reportName',
        'bloodGroups'
    ));
}
 
//           public function donorReportIndex(Request $request,$company)
//     {
//             $reportType = $request->report_type;
//     $fromDate   = $request->from_date;
//     $toDate     = $request->to_date;

//     $data = collect(); 
//     $reportName = '';

//     if ($reportType) {

        
//          switch ($reportType) {

//             // -----------------------------------------
//             // 1. PATIENT DU TEST REGISTER
//             // -----------------------------------------
//             case 'donor_register':
//                 $reportName = 'Donor Register';

//               $data = \DB::table('donor_journeys')
//                     ->join('donors', 'donor_journeys.donor_id', '=', 'donors.id')
//                     ->leftJoin('users', 'donor_journeys.validated_by', '=', 'users.id')
//                     ->when($fromDate, function ($q) use ($fromDate) {
//                         $q->whereDate('donor_journeys.created_at', '>=', $fromDate);
//                     })
//                     ->when($toDate, function ($q) use ($toDate) {
//                         $q->whereDate('donor_journeys.created_at', '<=', $toDate);
//                     })
//                     ->select(
//                         'donor_journeys.*',

//                         // Patient details
//                         'donors.first_name',
//                         'donors.middle_name',
//                         'donors.last_name as last_name',
//                         'donors.unique_number',

//                         // User name
//                         'users.name as validated_by_name'
//                     )
//                     ->orderBy('donor_journeys.created_at', 'asc')
//                     ->get();
//                 break;
                
//                             // -----------------------------------------
//             // 1. eligible donor list
//             // -----------------------------------------
//             case 'eligible_donor_list':
//                 $reportName = 'Eligible Donor List';
                
//               $data = \DB::table('donors')
//                             ->when($fromDate, function ($q) use ($fromDate) {
//                                 $q->whereDate('created_at', '>=', $fromDate);
//                             })
//                             ->when($toDate, function ($q) use ($toDate) {
//                                 $q->whereDate('created_at', '<=', $toDate);
//                             })
//                             ->orderBy('id', 'desc')
//                             ->get();
                            
//             // -----------------------------------------
//             // 1. Apheresis donor list
//             // -----------------------------------------
//             case 'apheresis-donor':
//                 $reportName = 'Apheresis Donor List';
                
//               $data = \DB::table('donors')
//                             ->when($fromDate, function ($q) use ($fromDate) {
//                                 $q->whereDate('created_at', '>=', $fromDate);
//                             })
//                             ->when($toDate, function ($q) use ($toDate) {
//                                 $q->whereDate('created_at', '<=', $toDate);
//                             })
//                             ->where('apheresis_donor','yes')
//                             ->orderBy('id', 'desc')
//                             ->get();


//          }
         
         
//     }  
//             $bloodGroups = [
//     "A+"   => "A Rh Positive",
//     "A-"   => "A Rh Negative",
//     "B+"   => "B Rh Positive",
//     "B-"   => "B Rh Negative",
//     "AB+"  => "AB Rh Positive",
//     "AB-"  => "AB Rh Negative",
//     "O+"   => "O Rh Positive",
//     "O-"   => "O Rh Negative",
//     "A"    => "A Rh Du Positive",
//     "BomO+" => "Bom O Rh Positive",
//     "BomO-" => "Bom O Rh Negative",
//     "A2B+" => "A2B Rh Positive",
//     "A2B-" => "A2B Rh Negative",
//     "A2+"  => "A2 Rh Positive",
//     "A2-"  => "A2 Rh Negative",
// ];
//         return view('report-analytics.donor-report.index',compact( 'data',
//         'reportType',
//         'fromDate',
//         'toDate',
//         'reportName',
//         'bloodGroups'));
//     }

// public function donorReportIndex(Request $request, $company)
// {
//     $user = auth()->user();

//     $reportType = $request->report_type;
//     $fromDate   = $request->from_date;
//     $toDate     = $request->to_date;

//     $data = collect();
//     $reportName = '';

//     /* =====================================================
//      | 🔐 SCOPE RESOLUTION (SAME PATTERN AS PATIENT)
//      ===================================================== */
//     $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name ?? ''));

//     $isSuperAdmin = strtolower($user->is_admin) === 'admin';
//     $isRoleAdmin  = strtolower($user->role_id) === 'admin';

//     if ($isSuperAdmin) {
//         $scope = 'all';
//     } elseif ($isRoleAdmin) {
//         $scope = 'bank';
//     } elseif (PermissionHelper::check('donor_view_all')) {
//         $scope = 'all';
//     } elseif (PermissionHelper::check('donor_view_bank')) {
//         $scope = 'bank';
//     } elseif (PermissionHelper::check('donor_view_own')) {
//         $scope = 'own';
//     } else {
//         $scope = 'none';
//     }

//     /* =====================================================
//      | 🔐 DONOR PERMISSION SCOPE (REUSABLE)
//      ===================================================== */
//     $donorPermissionScope = function ($q) use ($scope, $user, $userBank) {

//         if ($scope === 'bank') {
//             $q->whereRaw(
//                 "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
//                 [$userBank]
//             );
//         }

//         if ($scope === 'own') {
//             $q->where('user_id', $user->id);
//         }

//         if ($scope === 'none') {
//             $q->whereRaw('1 = 0');
//         }
//     };

//     /* =====================================================
//      | REPORT SWITCH
//      ===================================================== */
//     if ($reportType) {

//         switch ($reportType) {

//             /* -----------------------------------------
//              | 1. DONOR REGISTER
//              ----------------------------------------- */
//             case 'donor_register':

//                 $reportName = 'Donor Register';

//                 $data = \DB::table('donor_journeys')
//                     ->join('donors', 'donor_journeys.donor_id', '=', 'donors.id')
//                     ->leftJoin('users', 'donor_journeys.validated_by', '=', 'users.id')

//                     // 🔐 DONOR PERMISSION
//                     ->when($scope === 'bank', fn ($q) =>
//                         $q->whereRaw(
//                             "LOWER(REPLACE(donors.blood_bank_name,' ','')) = ?",
//                             [$userBank]
//                         )
//                     )
//                     ->when($scope === 'own', fn ($q) =>
//                         $q->where('donors.user_id', $user->id)
//                     )
//                     ->when($scope === 'none', fn ($q) =>
//                         $q->whereRaw('1 = 0')
//                     )

//                     ->when($fromDate, fn ($q) =>
//                         $q->whereDate('donor_journeys.created_at', '>=', $fromDate)
//                     )
//                     ->when($toDate, fn ($q) =>
//                         $q->whereDate('donor_journeys.created_at', '<=', $toDate)
//                     )
//                     ->select(
//                         'donor_journeys.*',
//                         'donors.first_name',
//                         'donors.middle_name',
//                         'donors.last_name',
//                         'donors.unique_number',
//                         'users.name as validated_by_name'
//                     )
//                     ->orderBy('donor_journeys.created_at', 'asc')
//                     ->get();
//                 break;

//             /* -----------------------------------------
//              | 2. ELIGIBLE DONOR LIST
//              ----------------------------------------- */
//             case 'eligible_donor_list':

//                 $reportName = 'Eligible Donor List';

//                 $data = \DB::table('donors')

//                     // 🔐 DONOR PERMISSION
//                     ->when($scope === 'bank', fn ($q) =>
//                         $q->whereRaw(
//                             "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
//                             [$userBank]
//                         )
//                     )
//                     ->when($scope === 'own', fn ($q) =>
//                         $q->where('user_id', $user->id)
//                     )
//                     ->when($scope === 'none', fn ($q) =>
//                         $q->whereRaw('1 = 0')
//                     )

//                     ->when($fromDate, fn ($q) =>
//                         $q->whereDate('created_at', '>=', $fromDate)
//                     )
//                     ->when($toDate, fn ($q) =>
//                         $q->whereDate('created_at', '<=', $toDate)
//                     )
//                     ->orderBy('id', 'desc')
//                     ->get();
//                 break;

//             /* -----------------------------------------
//              | 3. APHERESIS DONOR LIST
//              ----------------------------------------- */
//             case 'apheresis-donor':

//                 $reportName = 'Apheresis Donor List';

//                 $data = \DB::table('donors')

//                     // 🔐 DONOR PERMISSION
//                     ->when($scope === 'bank', fn ($q) =>
//                         $q->whereRaw(
//                             "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
//                             [$userBank]
//                         )
//                     )
//                     ->when($scope === 'own', fn ($q) =>
//                         $q->where('user_id', $user->id)
//                     )
//                     ->when($scope === 'none', fn ($q) =>
//                         $q->whereRaw('1 = 0')
//                     )

//                     ->where('apheresis_donor', 'yes')
//                     ->when($fromDate, fn ($q) =>
//                         $q->whereDate('created_at', '>=', $fromDate)
//                     )
//                     ->when($toDate, fn ($q) =>
//                         $q->whereDate('created_at', '<=', $toDate)
//                     )
//                     ->orderBy('id', 'desc')
//                     ->get();
//                 break;
                
//                 /* -----------------------------------------
//              | 3. BG DONOR LIST
//              ----------------------------------------- */
                
//               case 'donor_bg':

//     $reportName = 'Donor BG Reports';

//     $data = \App\Models\DonorJourney::with([
//             'donor',
//             'bloodGroupValidatedBy'
//         ])
//         ->whereNotNull('ttd_validated_by') // ✅ Only validated
    

//         // 🔐 Permission Scope
//         ->whereHas('donor', function ($q) use ($scope, $user, $userBank) {

//             if ($scope === 'bank') {
//                 $q->whereRaw(
//                     "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
//                     [$userBank]
//                 );
//             }

//             if ($scope === 'own') {
//                 $q->where('user_id', $user->id);
//             }

//             if ($scope === 'none') {
//                 $q->whereRaw('1 = 0');
//             }
//         })

//         ->when($fromDate, fn ($q) =>
//             $q->whereDate('created_at', '>=', $fromDate)
//         )
//         ->when($toDate, fn ($q) =>
//             $q->whereDate('created_at', '<=', $toDate)
//         )

//         ->orderBy('created_at', 'asc')
//         ->get();

//     break;
    
//       /* -----------------------------------------
//              | 3. DU DONOR LIST
//              ----------------------------------------- */
                
//              case 'donor_du':

//     $reportName = 'Donor DU Register';

//     $data = \App\Models\DonorJourney::with([
//             'donor',
//             'bloodGroupValidatedBy'
//         ])
//         ->whereNotNull('blood_group_validated_by') // better than ttd
//         ->when($fromDate, fn ($q) =>
//             $q->whereDate('blood_group_date', '>=', $fromDate)
//         )
//         ->when($toDate, fn ($q) =>
//             $q->whereDate('blood_group_date', '<=', $toDate)
//         )
//         ->orderBy('blood_group_date', 'asc')
//         ->get();

//     break;
    
//           case 'donor_bag_count':

//     $reportName = 'Donor Bag Count';

//     $district = $request->district; // get selected district

//     $collection = \App\Models\Donor::query()

//         ->when($fromDate && $toDate, function ($q) use ($fromDate, $toDate) {
//             $q->whereBetween('donation_date', [$fromDate, $toDate]);
//         })

//         ->when($district, function ($q) use ($district) {
//             $q->where('district', $district);
//         })

//         ->whereNotNull('donation_date')
//         ->where('status', 'active')
//         ->where('step', 'completed')

//         ->selectRaw("
//             donation_date,
//             bag_type,
//             COUNT(*) as total
//         ")

//         ->groupBy('donation_date', 'bag_type')
//         ->orderBy('donation_date')
//         ->get();


//     // ✅ Dynamic bag types
//     $bagTypes = $collection->pluck('bag_type')
//         ->unique()
//         ->sort()
//         ->values()
//         ->toArray();


//     // ✅ Structure report data
//     $reportData = [];

//     foreach ($collection as $row) {
//         $reportData[$row->donation_date][$row->bag_type] = $row->total;
//     }

//     break;
    
    
    
//         }
//     }

//     $bloodGroups = [
//         "A+" => "A Rh Positive", "A-" => "A Rh Negative",
//         "B+" => "B Rh Positive", "B-" => "B Rh Negative",
//         "AB+" => "AB Rh Positive", "AB-" => "AB Rh Negative",
//         "O+" => "O Rh Positive", "O-" => "O Rh Negative",
//         "A" => "A Rh Du Positive", "BomO+" => "Bom O Rh Positive",
//         "BomO-" => "Bom O Rh Negative", "A2B+" => "A2B Rh Positive",
//         "A2B-" => "A2B Rh Negative", "A2+" => "A2 Rh Positive",
//         "A2-" => "A2 Rh Negative",
//     ];

//     return view('report-analytics.donor-report.index', compact(
//         'data',
//         'reportType',
//         'fromDate',
//         'toDate',
//         'reportName',
//         'bloodGroups'
//     ));
// }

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
            case 'donor_register':

                $reportName = 'Donor Register';

                $query = \DB::table('donor_journeys')
                    ->join('donors', 'donor_journeys.donor_id', '=', 'donors.id')
                    ->leftJoin('users', 'donor_journeys.validated_by', '=', 'users.id');

                $query = $applyDonorScope($query);

                $data = $query
                    ->when($fromDate, fn ($q) =>
                        $q->whereDate('donor_journeys.created_at', '>=', $fromDate)
                    )
                    ->when($toDate, fn ($q) =>
                        $q->whereDate('donor_journeys.created_at', '<=', $toDate)
                    )
                    ->select(
                        'donor_journeys.*',
                        'donors.first_name',
                        'donors.middle_name',
                        'donors.last_name',
                        'donors.unique_number',
                        'users.name as validated_by_name'
                    )
                    ->orderBy('donor_journeys.created_at')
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
                    ->orderByDesc('id')
                    ->get();

            break;

            /* -----------------------------------------
             | 3. APHERESIS DONOR LIST
             ----------------------------------------- */
            case 'apheresis-donor':

                $reportName = 'Apheresis Donor List';

                $query = \DB::table('donors')
                    ->where('apheresis_donor', 'yes');

                $query = $applyDonorScope($query);

                $data = $query
                    ->when($fromDate, fn ($q) =>
                        $q->whereDate('created_at', '>=', $fromDate)
                    )
                    ->when($toDate, fn ($q) =>
                        $q->whereDate('created_at', '<=', $toDate)
                    )
                    ->orderByDesc('id')
                    ->get();

            break;

            /* -----------------------------------------
             | 4. DONOR BG REPORT
             ----------------------------------------- */
            case 'donor_bg':

                $reportName = 'Donor BG Reports';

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

            /* -----------------------------------------
             | 5. DONOR DU REGISTER
             ----------------------------------------- */
            case 'donor_du':

                $reportName = 'Donor DU Register';

                $data = \App\Models\DonorJourney::with(['donor','bloodGroupValidatedBy'])
                    ->whereNotNull('blood_group_validated_by')
                    ->when($fromDate, fn ($q) =>
                        $q->whereDate('blood_group_date', '>=', $fromDate)
                    )
                    ->when($toDate, fn ($q) =>
                        $q->whereDate('blood_group_date', '<=', $toDate)
                    )
                    ->orderBy('blood_group_date')
                    ->get();

            break;

            /* -----------------------------------------
             | 6. DONOR BAG COUNT REPORT
             ----------------------------------------- */
            case 'donor_bag_count':

    $reportName = 'Donor Bag Count';

    $query = \DB::table('donors');
    $query = $applyDonorScope($query);

    $collection = $query
        ->when($fromDate && $toDate, fn ($q) =>
            $q->whereBetween('donation_date', [$fromDate, $toDate])
        )
        ->when($district, fn ($q) =>
            $q->where('district', $district)
        )
        ->whereNotNull('donation_date')
        ->where('status', 'active')
        ->where('step', 'completed')

        ->selectRaw("
            donor_type,
            DATE(donation_date) as donation_date,
            bag_type,
            COUNT(*) as total
        ")

        ->groupByRaw("donor_type, DATE(donation_date), bag_type")
        ->orderBy('donor_type')
        ->orderBy('donation_date')
        ->get();


    // ✅ Get unique bag types
    $bagTypes = $collection->pluck('bag_type')
        ->unique()
        ->sort()
        ->values()
        ->toArray();


    // ✅ Structure data
    foreach ($collection as $row) {
        $reportData[$row->donor_type][$row->donation_date][$row->bag_type] = $row->total;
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
        ->orderByDesc('donation_date')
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



//             public function componentReportIndex(Request $request,$company)
//     {
  
//                 $reportType = $request->report_type;
//     $fromDate   = $request->from_date;
//     $toDate     = $request->to_date;

//     $data = collect(); 
//     $reportName = '';

//     if ($reportType) {

        
//          switch ($reportType) {
             
//               case 'component_preparation':

//     $reportName = 'Component Preparation';

//     $data = DonorJourneyComponentsData::query()
//         ->with([
//             'donor',
//             'ttdTests',
//             'parentComponent',
//             'validatedBy'
//         ])

//         // ❌ NO DONOR PERMISSION HERE

//         // Date filters
//         ->when($fromDate, fn ($q) =>
//             $q->whereDate('created_at', '>=', $fromDate)
//         )
//         ->when($toDate, fn ($q) =>
//             $q->whereDate('created_at', '<=', $toDate)
//         )

//         ->orderBy('id', 'desc')
//         ->get()

//         // 🔄 TRANSFORM ROW → REPORT FORMAT
//         ->map(function ($row, $index) {

//             // Map TTD tests by test_type
//             $tests = $row->ttdTests->keyBy(fn ($t) => strtoupper($t->test_type));

//             return (object) [

//                 /* --------------------------------
//                  | BASIC
//                  -------------------------------- */
//                 'sr_no' => $index + 1,

//                 'collection_date' =>
//                     $row->collection_date
//                         ? \Carbon\Carbon::parse($row->collection_date)->format('d-M-Y')
//                         : '-',

//                 'unit_tube_no' =>
//                     ($row->bagbarcode ?? '-') .
//                     ' / ' .
//                     ($row->segment_tube_no ?? '-'),

//                 'bag_type' =>
//                     $row->parentComponent->component_name ?? '-',

//                 'donor_name_addr' =>
//                     trim(
//                         ($row->donor->first_name ?? '') . ' ' .
//                         ($row->donor->middle_name ?? '') . ' ' .
//                         ($row->donor->last_name ?? '')
//                     )
//                     . ' / ' .
//                     ($row->donor->address ?? '-')
//                     . ' / ' .
//                     ($row->donor->mobile_no ?? '-'),

//                 'blood_group' =>
//                     $row->donor->blood_group ?? '-',

//                 /* --------------------------------
//                  | TTD TESTS
//                  -------------------------------- */
//                 'hiv'   => $tests['HIV']->test_result   ?? '-',
//                 'hbsag' => $tests['HBSAG']->test_result ?? '-',
//                 'hcv'   => $tests['HCV']->test_result   ?? '-',
//                 'vdrl'  => $tests['VDRL']->test_result  ?? '-',
//                 'mp'    => $tests['MP']->test_result    ?? '-',

//                 'irregular_ab' =>
//                     $tests['IRREGULAR ANTIBODIES']->test_result ?? '-',

//                 /* --------------------------------
//                  | COMPONENT DETAILS
//                  -------------------------------- */
//                 'component_qty' =>
//                     ($row->component ?? '-') . ' / ' .
//                     ($row->mb_vol ?? $row->available_vol ?? '-') . ' ml',

//                 'expiry_date' =>
//                     $row->expired_date
//                         ? \Carbon\Carbon::parse($row->expired_date)->format('d-M-Y')
//                         : '-',

//                 'utilisation_no' =>
//                     $row->bagbarcode ?? '-',

//                 'moic_sign' =>
//                     $row->validatedBy->name ?? '-',
//             ];
//         });




//               case 'component_discard_register':
//                 $reportName = 'Component Discard Register';
                
//               $data = \DB::table('donor_journey_components_datas')
//               ->leftJoin('users', 'users.id', '=', 'donor_journey_components_datas.validated_by')
//     ->leftJoin('donors', 'donors.id', '=', 'donor_journey_components_datas.donor_id')
//     ->when($fromDate, function ($q) use ($fromDate) {
//         return $q->whereDate('donor_journey_components_datas.created_at', '>=', $fromDate);
//     })
//     ->when($toDate, function ($q) use ($toDate) {
//         return $q->whereDate('donor_journey_components_datas.created_at', '<=', $toDate);
//     })
//     ->where('valid_or_invalid','invalid')
//     ->orderBy('donor_journey_components_datas.id', 'desc')
//     ->select(
//         'donor_journey_components_datas.*',
//         'donors.blood_group',
//         // User name
//       'users.name as validated_by_name'
//     )
//     ->get();
    
//     //               case 'component_master_register':
//     //             $reportName = 'Component Master Register';
                
//     //           $data = \DB::table('donor_journey_components_datas')
//     //           ->leftJoin('users', 'users.id', '=', 'donor_journey_components_datas.validated_by')
//     // ->leftJoin('donors', 'donors.id', '=', 'donor_journey_components_datas.donor_id')
//     // ->when($fromDate, function ($q) use ($fromDate) {
//     //     return $q->whereDate('donor_journey_components_datas.created_at', '>=', $fromDate);
//     // })
//     // ->when($toDate, function ($q) use ($toDate) {
//     //     return $q->whereDate('donor_journey_components_datas.created_at', '<=', $toDate);
//     // })
//     // ->where('valid_or_invalid','invalid')
//     // ->orderBy('donor_journey_components_datas.id', 'desc')
//     // ->select(
//     //     'donor_journey_components_datas.*',
//     //     'donors.blood_group',
//     //     // User name
//     //   'users.name as validated_by_name'
//     // )
//     // ->get();
    
// case 'component_master_register':

//     $reportName = 'Component Master Register';

//     $data = DonorJourney::with([
//         'donor:id,first_name,middle_name,last_name,address,mobile,blood_group,bag_type,manufacturer,segment,batch_number,created_at',
//         'ttdTests:id,donor_journey_id,donor_journey_data_id,test_type,test_result',
//         'componentsData',
//         'componentsData.validatedBy:id,name',
//         'componentsData.patientAllocations.patientJourney' // ðŸ”¥ important
//     ])
//     ->when($fromDate, fn($q) =>
//         $q->whereDate('created_at', '>=', $fromDate)
//     )
//     ->when($toDate, fn($q) =>
//         $q->whereDate('created_at', '<=', $toDate)
//     )
//     ->orderBy('id', 'desc')
//     ->get();




    

//          }
//     }   
//                     $bloodGroups = [
//     "A+"   => "A Rh Positive",
//     "A-"   => "A Rh Negative",
//     "B+"   => "B Rh Positive",
//     "B-"   => "B Rh Negative",
//     "AB+"  => "AB Rh Positive",
//     "AB-"  => "AB Rh Negative",
//     "O+"   => "O Rh Positive",
//     "O-"   => "O Rh Negative",
//     "A"    => "A Rh Du Positive",
//     "BomO+" => "Bom O Rh Positive",
//     "BomO-" => "Bom O Rh Negative",
//     "A2B+" => "A2B Rh Positive",
//     "A2B-" => "A2B Rh Negative",
//     "A2+"  => "A2 Rh Positive",
//     "A2-"  => "A2 Rh Negative",
// ];
//         return view('report-analytics.component-report.index',compact( 'data',
//         'reportType',
//         'fromDate',
//         'toDate',
//         'reportName',
//         'bloodGroups'));
  
// }

public function componentReportIndex(Request $request, $company)
{
    $user = auth()->user();

    $reportType = $request->report_type;
    $fromDate   = $request->from_date;
    $toDate     = $request->to_date;

    $data = collect();
    $reportName = '';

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

                $reportName = 'Component Preparation';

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
                                ($row->donor->unique_number ?? '-') .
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
    ->when($fromDate, fn ($q) =>
        $q->whereDate('created_at', '>=', $fromDate)
    )
    ->when($toDate, fn ($q) =>
        $q->whereDate('created_at', '<=', $toDate)
    )
    ->orderBy('id', 'desc')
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
                    ->orderBy('id', 'desc')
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
    ])->where('discard_type','autoclave_discard')
    ->when($fromDate, fn ($q) =>
        $q->whereDate('created_at', '>=', $fromDate)
    )
    ->when($toDate, fn ($q) =>
        $q->whereDate('created_at', '<=', $toDate)
    )
    ->orderBy('id', 'desc')
    ->get();

                break;
                
                 /* -----------------------------------------
             | 2. COMPONENT DISCARD REGISTER
             ----------------------------------------- */
        case 'daily_stock_register':

    $reportName = 'Daily Stock Register';

    $data = DB::table('donor_blood_group_stock_details as d')

        ->join('donors as dn', 'd.donor_id', '=', 'dn.id')
        ->leftJoin('donor_journeys as dj', 'd.donor_journey_id', '=', 'dj.id')
        ->leftJoin('donor_journey_components_datas as c', 'd.component_data_id', '=', 'c.id')
        ->leftJoin('donor_journey_ttd_tests as t', 'dj.id', '=', 't.donor_journey_id')

        ->when($scope === 'bank', function ($q) use ($userBank) {
            $q->whereRaw(
                "LOWER(REPLACE(dn.blood_bank_name,' ','')) = ?",
                [$userBank]
            );
        })

        ->when($fromDate, fn ($q) =>
            $q->whereDate('d.created_at', '>=', $fromDate)
        )
        ->when($toDate, fn ($q) =>
            $q->whereDate('d.created_at', '<=', $toDate)
        )

        ->select(
            'd.bagbarcode',
            'd.status',
            'dn.first_name',
            'dn.middle_name',
            'dn.last_name',
            'dn.address',
            'dn.mobile',
            'dn.blood_group',
            'dn.bag_type',
            'dn.manufacturer',
            'dn.unique_number',

            'dj.created_at as donation_date',

            'c.component',
            'c.mb_vol',
            'c.expired_date',

            DB::raw("MAX(CASE WHEN t.test_type='HIV' THEN t.test_result END) as hiv"),
            DB::raw("MAX(CASE WHEN t.test_type='HBsAg' THEN t.test_result END) as hbsag"),
            DB::raw("MAX(CASE WHEN t.test_type='HCV' THEN t.test_result END) as hcv"),
            DB::raw("MAX(CASE WHEN t.test_type='VDRL' THEN t.test_result END) as vdrl"),
            DB::raw("MAX(CASE WHEN t.test_type='MP' THEN t.test_result END) as mp"),
            DB::raw("MAX(CASE WHEN t.test_type='Irregular Antibodies' THEN t.test_result END) as irregular_ab")
        )

        ->groupBy(
            'd.bagbarcode',
            'd.status',
            'dn.first_name',
            'dn.middle_name',
            'dn.last_name',
            'dn.address',
            'dn.mobile',
            'dn.blood_group',
            'dn.bag_type',
            'dn.manufacturer',
            'dn.unique_number',
            'dj.created_at',
            'c.component',
            'c.mb_vol',
            'c.expired_date'
        )

        ->orderByDesc('d.created_at')
        ->get();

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

    return view(
        'report-analytics.component-report.index',
        compact('data', 'reportType', 'fromDate', 'toDate', 'reportName', 'bloodGroups')
    );
}


    
// public function MISReportIndex(Request $request, $company)
// {
//     $reportType = $request->report_type;
//     $fromDate   = $request->from_date;
//     $toDate     = $request->to_date;
//     $bagType    = $request->bag_type;

//     // ALWAYS define variables
//     $voluntaryData    = [];
//     $donorTypeTables  = [];
//     $reportName       = '';
//     $componentData =[];
//     $componentName ='';
     
//     if ($reportType) {

//         switch ($reportType) {

//             /* ------------------------------------------------------------
//                 CASE : TOTAL BAGS COLLECTED
//             ------------------------------------------------------------ */
//             case 'tables_total_bags_collected':

//                 $reportName = 'TOTAL BAGS COLLECTED';

//                 // ❗ PREVENT NULL BAG TYPE
//                 if (!$bagType) {
//                     $bagType = '';
//                 }

//                 /* ------------------------------
//                     TABLE – 1 : VOLUNTARY DONORS
//                 ------------------------------ */
//                 $voluntaryRecords = DonorJourney::with('donor')
//                     ->whereNotNull('ttd_validated_by')
//                     ->whereHas('donor', function ($d) {
//                         $d->where('donor_type', 'VOLUNTARY');
//                     })
//                     ->when($bagType, function ($q) use ($bagType) {
//                         $q->whereHas('donor', fn($d) =>
//                             $d->where('bag_type', $bagType)
//                         );
//                     })
//                     ->when($fromDate, function ($q) use ($fromDate) {
//                         $q->whereHas('donor', fn($d) =>
//                             $d->whereDate('created_at', '>=', $fromDate)
//                         );
//                     })
//                     ->when($toDate, function ($q) use ($toDate) {
//                         $q->whereHas('donor', fn($d) =>
//                             $d->whereDate('created_at', '<=', $toDate)
//                         );
//                     })
//                     ->get();

//                 foreach ($voluntaryRecords as $row) {
//                     if (!$row->donor) continue;

//                     $date   = date('d/M/Y', strtotime($row->donor->created_at));
//                     $gender = strtolower($row->donor->gender);

//                     if (!isset($voluntaryData[$date])) {
//                         $voluntaryData[$date] = ['female' => 0, 'male' => 0, 'total' => 0];
//                     }

//                     $gender === 'female'
//                         ? $voluntaryData[$date]['female']++
//                         : $voluntaryData[$date]['male']++;

//                     $voluntaryData[$date]['total']++;
//                 }


//                 /* --------------------------------------------
//                     TABLE – 2 : ONE TABLE FOR EACH DONOR TYPE
//                 -------------------------------------------- */
//                 $allDonorTypes = ['VOLUNTARY', 'REPLACEMENT', 'WALK-IN', 'INHOUSE', 'CAMP'];

//                 foreach ($allDonorTypes as $type) {

//                     $records = DonorJourney::with('donor')
//                         ->whereNotNull('ttd_validated_by')
//                         ->whereHas('donor', fn($d) =>
//                             $d->where('bag_type', $bagType)
//                               ->where('donor_type', $type)
//                         )
//                         ->when($fromDate, fn($q) =>
//                             $q->whereHas('donor', fn($d) =>
//                                 $d->whereDate('created_at', '>=', $fromDate)
//                             )
//                         )
//                         ->when($toDate, fn($q) =>
//                             $q->whereHas('donor', fn($d) =>
//                                 $d->whereDate('created_at', '<=', $toDate)
//                             )
//                         )
//                         ->get();

//                     foreach ($records as $row) {
//                         if (!$row->donor) continue;

//                         $date   = date('d/M/Y', strtotime($row->donor->created_at));
//                         $gender = strtolower($row->donor->gender);

//                         if (!isset($donorTypeTables[$type][$date])) {
//                             $donorTypeTables[$type][$date] = ['female'=>0,'male'=>0,'total'=>0];
//                         }

//                         $gender === 'female'
//                             ? $donorTypeTables[$type][$date]['female']++
//                             : $donorTypeTables[$type][$date]['male']++;

//                         $donorTypeTables[$type][$date]['total']++;
//                     }
//                 }

//             break;


//             /* ------------------------------------------------------------
//                 ALL OTHER REPORT TYPES
//             ------------------------------------------------------------ */
//             case 'tables_bill_receipt':
//                 $reportName = 'BILL RECEIPT';
//                 break;

//             case 'tables_bill_refund':
//                 $reportName = 'BILL REFUND';
//                 break;

//             case 'tables_cash_voucher':
//                 $reportName = 'CASH VOUCHER';
//                 break;

//             case 'tables_mis_periodic_cash_report':
//                 $reportName = 'MIS PERIODIC CASH REPORT';
//                 break;

//             case 'tables_total_component_prepared':

//     $reportName = 'TOTAL COMPONENT PREPARED';
//     $componentName = $request->component;

//     $componentData = [];

//     $records = DonorJourneyComponentsData::where('valid_or_invalid','moved')->with(['donorJourney', 'donor'])
//         ->whereHas('donorJourney', fn($d) =>
//             $d->whereNotNull('ttd_moved_by')
//         )
//         ->when($componentName, fn($q) =>
//             $q->where('component', $componentName)
//         )
//         ->when($fromDate, fn($q) =>
//             $q->whereHas('donor', fn($d) =>
//                 $d->whereDate('created_at', '>=', $fromDate)
//             )
//         )
//         ->when($toDate, fn($q) =>
//             $q->whereHas('donor', fn($d) =>
//                 $d->whereDate('created_at', '<=', $toDate)
//             )
//         )
//         ->get();

//     foreach ($records as $row) {

//         if(!$row->donor) continue;

//         $date = date('d/M/Y', strtotime($row->donor->created_at));

//         if (!isset($componentData[$date])) {
//             $componentData[$date] = ['total' => 0];
//         }

//         $componentData[$date]['total']++;
//     }

// break;




//           case 'tables_total_component_discard':

//     $reportName = 'TOTAL COMPONENT DISCARDED';
//     $componentName = $request->component;

//     $componentData = [];

//     $records = DonorJourneyComponentsData::where('valid_or_invalid', 'invalid')
//         ->with(['donorJourney', 'donor'])
       
//         ->when($componentName, fn($q) =>
//             $q->where('component', $componentName)
//         )
//         ->when($fromDate, fn($q) =>
//             $q->whereHas('donor', fn($d) =>
//                 $d->whereDate('created_at', '>=', $fromDate)
//             )
//         )
//         ->when($toDate, fn($q) =>
//             $q->whereHas('donor', fn($d) =>
//                 $d->whereDate('created_at', '<=', $toDate)
//             )
//         )
//         ->get();

//     foreach ($records as $row) {

//         if (!$row->donor) continue;

//         $date = date('d/M/Y', strtotime($row->donor->created_at));

//         if (!isset($componentData[$date])) {
//             $componentData[$date] = ['total' => 0];
//         }

//         $componentData[$date]['total']++;
//     }

// break;


//             default:
//                 $reportName = 'REPORT';
//         }
//     }

   
    
//     return view('report-analytics.MIS-report.index', compact(
//     'reportType',
//     'fromDate',
//     'toDate',
//     'reportName',
//     'voluntaryData',
//     'donorTypeTables',
//     'componentName',
//     'componentData',   // ADD THIS
// ));

// }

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

    return view('report-analytics.MIS-report.index', compact(
        'reportType',
        'fromDate',
        'toDate',
        'reportName',
        'voluntaryData',
        'donorTypeTables',
        'componentName',
        'componentData'
    ));
}

     public function loanReportIndex($company)
    {
        return view('report-analytics.loan-report.view-all-report');
    }
}
