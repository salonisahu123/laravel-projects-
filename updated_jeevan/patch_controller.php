<?php

$file = 'C:\xampp\htdocs\Jeevan-setu\app\Http\Controllers\ReportController.php';
$content = file_get_contents($file);

$findBlock = "              case 'sbtc_report':

                \$reportName   = 'SBTC REPORT';
                \$componentName = \$request->component;

                \$records = DonorJourneyComponentsData::where('valid_or_invalid','moved')
                    ->with(['donorJourney','donor'])
                    ->whereHas('donorJourney', fn(\$d) =>
                        \$d->whereNotNull('ttd_moved_by')
                    )
                    ->whereHas('donor', \$donorPermissionScope)
                    ->when(\$componentName, fn(\$q) =>
                        \$q->where('component', \$componentName)
                    )
                    ->when(\$fromDate, fn(\$q) =>
                        \$q->whereHas('donor', fn(\$d) =>
                            \$d->whereDate('created_at', '>=', \$fromDate)
                        )
                    )
                    ->when(\$toDate, fn(\$q) =>
                        \$q->whereHas('donor', fn(\$d) =>
                            \$d->whereDate('created_at', '<=', \$toDate)
                        )
                    )
                    ->get();

                foreach (\$records as \$row) {
                    if (!\$row->donor) continue;
                    \$date = date('d/M/Y', strtotime(\$row->donor->created_at));
                    \$componentData[\$date]['total'] = (\$componentData[\$date]['total'] ?? 0) + 1;
                }

            break;";

$replaceBlock = "              case 'sbtc_report':
                \$reportName   = 'SBTC REPORT';
                \$sbtcTestKits = [];
                \$sbtcConsumables = [];
                \$sbtcDonorRows = [];
                \$sbtcExtraRows = [];
                \$sbtcTestingRows = [];
                \$sbtcComponentRows = [];

                if (empty(\$fromDate)) \$fromDate = '2020-01-01';
                if (empty(\$toDate)) \$toDate = '2030-12-31';

                \$products = \DB::table('consumables_stocks')->select('product_name')->selectRaw('SUM(quantity) as received_qty')->groupBy('product_name')->get();
                foreach(\$products as \$prod) {
                    \$name = strtolower(\$prod->product_name);
                    \$isKit = strpos(\$name, 'hiv') !== false || strpos(\$name, 'clia') !== false || strpos(\$name, 'kit') !== false || strpos(\$name, 'syphilis') !== false || strpos(\$name, 'malaria') !== false || strpos(\$name, 'hepatitis') !== false;
                    \$issues = \DB::table('consumable_issues')
                        ->join('consumables_stocks', 'consumables_stocks.id', '=', 'consumable_issues.consumable_id')
                        ->where('consumables_stocks.product_name', \$prod->product_name)
                        ->sum('consumable_issues.issue_qty');
                    \$row = [
                        \$prod->product_name, '', '0', \$prod->received_qty ?? '0', \$issues ?? '0', '0', max(0, \$prod->received_qty - \$issues), '', ''
                    ];
                    if (\$isKit) \$sbtcTestKits[] = \$row; else \$sbtcConsumables[] = \$row;
                }
                if(count(\$sbtcTestKits) == 0) \$sbtcTestKits[] = ['No Test Kits Found', '', '0','0','0','0','0','',''];
                if(count(\$sbtcConsumables) == 0) \$sbtcConsumables[] = ['No Consumables Found', '', '0','0','0','0','0','',''];

                \$donors = \DB::table('donors')->select('donor_type', 'gender', \DB::raw('count(*) as count'))->whereBetween('created_at', [\$fromDate, \$toDate])->groupBy('donor_type', 'gender')->get();
                \$donorStats = []; foreach(\$donors as \$d) \$donorStats[\$d->donor_type][\$d->gender] = \$d->count;
                \$types = ['Voluntary Blood Donor' => 'Voluntary Blood Donation', 'Family Blood Donor' => 'Voluntary Blood Donation', 'Replacement Blood Donor' => 'Replacement Blood Donation'];
                \$grandTotalMale = 0; \$grandTotalFemale = 0;
                foreach(\$types as \$type => \$cat) {
                    \$male = \$donorStats[\$type]['Male'] ?? 0; \$female = \$donorStats[\$type]['Female'] ?? 0; \$total = \$male + \$female;
                    \$grandTotalMale += \$male; \$grandTotalFemale += \$female;
                    \$sbtcDonorRows[] = [\$cat, \$type, \$male, \$female, '0', '0', \$male, (\$total>0 ? round((\$male/\$total)*100, 2).'%' : '0%'), \$female, (\$total>0 ? round((\$female/\$total)*100, 2).'%' : '0%'), \$total];
                }
                \$grandTotal = \$grandTotalMale + \$grandTotalFemale;
                \$sbtcDonorRows[] = ['Grand Total', '', \$grandTotalMale, \$grandTotalFemale, '0', '0', \$grandTotalMale, (\$grandTotal>0 ? round((\$grandTotalMale/\$grandTotal)*100, 2).'%' : '0%'), \$grandTotalFemale, (\$grandTotal>0 ? round((\$grandTotalFemale/\$grandTotal)*100, 2).'%' : '0%'), \$grandTotal];

                \$repeatDonors = \DB::table('donors')->where('donor_type', 'like', '%Repeat%')->count();
                \$counseled = \DB::table('donors')->whereBetween('created_at', [\$fromDate, \$toDate])->count();
                \$unfit = \DB::table('donors')->where('donor_approve', 'UNFIT')->whereBetween('created_at', [\$fromDate, \$toDate])->get();
                \$unfitTotal = \$unfit->count();
                \$reasons = ['Anemia' => 0, 'Under weight / under age' => 0, 'Medical/surgical causes' => 0, 'High risk history' => 0, 'Others' => 0];
                foreach(\$unfit as \$u) {
                    \$r = strtolower(\$u->deferred_reason);
                    if(strpos(\$r, 'anemia')!==false || strpos(\$r, 'hb')!==false) \$reasons['Anemia']++;
                    else if(strpos(\$r, 'weight')!==false || strpos(\$r, 'age')!==false) \$reasons['Under weight / under age']++;
                    else if(strpos(\$r, 'medical')!==false || strpos(\$r, 'surgery')!==false) \$reasons['Medical/surgical causes']++;
                    else if(strpos(\$r, 'risk')!==false || strpos(\$r, 'tattoo')!==false) \$reasons['High risk history']++;
                    else \$reasons['Others']++;
                }
                \$sbtcExtraRows = [
                    ['Number of Donors coming for repeat donation', \$repeatDonors, '','','',''],
                    ['Number of Blood Donors Counseled before Donation', \$counseled, '','','',''],
                    ['Number of Blood Donors Deferred because of following reasons (Total)', \$unfitTotal, '', \$unfitTotal, '', \$unfitTotal],
                    ['Anemia', \$reasons['Anemia'], '','','', \$reasons['Anemia']],
                    ['Under weight / under age', \$reasons['Under weight / under age'], '','','', \$reasons['Under weight / under age']],
                    ['Medical/surgical causes', \$reasons['Medical/surgical causes'], '','','', \$reasons['Medical/surgical causes']],
                    ['High risk history', \$reasons['High risk history'], '','','', \$reasons['High risk history']],
                    ['Others', \$reasons['Others'], '','','', \$reasons['Others']],
                    ['Number of Voluntary Blood Donation Camps Organized', \DB::table('camps')->count(), '','','',''],
                ];

                \$tests = \DB::table('donor_journey_ttd_tests')->selectRaw(\"
                    SUM(CASE WHEN test_type = 'HIV' THEN 1 ELSE 0 END) as hiv_total,
                    SUM(CASE WHEN test_type = 'HIV' AND test_result = 'Reactive' THEN 1 ELSE 0 END) as hiv_pos,
                    SUM(CASE WHEN test_type = 'HBSAG' THEN 1 ELSE 0 END) as hbsag_total,
                    SUM(CASE WHEN test_type = 'HBSAG' AND test_result = 'Reactive' THEN 1 ELSE 0 END) as hbsag_pos,
                    SUM(CASE WHEN test_type = 'HCV' THEN 1 ELSE 0 END) as hcv_total,
                    SUM(CASE WHEN test_type = 'HCV' AND test_result = 'Reactive' THEN 1 ELSE 0 END) as hcv_pos,
                    SUM(CASE WHEN test_type = 'VDRL' THEN 1 ELSE 0 END) as vdrl_total,
                    SUM(CASE WHEN test_type = 'VDRL' AND test_result = 'Reactive' THEN 1 ELSE 0 END) as vdrl_pos,
                    SUM(CASE WHEN test_type = 'MP' THEN 1 ELSE 0 END) as mal_total,
                    SUM(CASE WHEN test_type = 'MP' AND test_result = 'Reactive' THEN 1 ELSE 0 END) as mal_pos
                \")->first();
                \$sbtcTestingRows = [
                    ['HIV', \$tests->hiv_total ?? 0, \$tests->hiv_pos ?? 0, '','','', '', '','','',''],
                    ['hbsag', \$tests->hbsag_total ?? 0, \$tests->hbsag_pos ?? 0, '','','', '', '','','',''],
                    ['HCV', \$tests->hcv_total ?? 0, \$tests->hcv_pos ?? 0, '','','', '', '','','',''],
                    ['VDRL', \$tests->vdrl_total ?? 0, \$tests->vdrl_pos ?? 0, '','','', '', '','','',''],
                    ['Malaria', \$tests->mal_total ?? 0, \$tests->mal_pos ?? 0, '','','', '', '','','',''],
                ];

                \$comps = ['Whole Blood' => 'Whole Blood', 'Packed Cells' => 'PRBC', 'Platelet Concentrate' => 'PRP', 'Fresh Frozen Plasma' => 'FFP'];
                foreach(\$comps as \$name => \$code) {
                    \$collected = \DB::table('donor_journey_components_datas')->where('component', \$code)->count();
                    \$discarded = \DB::table('donor_journey_components_datas')->where('component', \$code)->where('valid_or_invalid', 'invalid')->count();
                    \$supplied = 0;
                    \$balance = max(0, \$collected - \$discarded - \$supplied);
                    \$sbtcComponentRows[] = [
                        \$name, '0', \$collected, \$supplied, \$discarded, \$balance
                    ];
                }
            break;";

$content = str_replace($findBlock, $replaceBlock, $content);

// Now patch the compact statement
$findCompact = "    return view('report-analytics.MIS-report.index', compact(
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
    'stockDetails'
));";

$replaceCompact = "    \$sbtcTestKits = \$sbtcTestKits ?? [];
    \$sbtcConsumables = \$sbtcConsumables ?? [];
    \$sbtcDonorRows = \$sbtcDonorRows ?? [];
    \$sbtcExtraRows = \$sbtcExtraRows ?? [];
    \$sbtcTestingRows = \$sbtcTestingRows ?? [];
    \$sbtcComponentRows = \$sbtcComponentRows ?? [];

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
    'sbtcComponentRows'
));";

$content = str_replace($findCompact, $replaceCompact, $content);

file_put_contents($file, $content);
echo "Patched ReportController.php";
