<?php

namespace App\Http\Controllers\DataCapture;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BusinessUnit;
use App\Models\Location;
use App\Models\Department;
use App\Models\Employee;
use App\Models\ItDeclarationItem;
use App\Models\EmployeeItDeclarationDetail;
use App\Models\EmployeeSalaryRevision;
use Illuminate\Support\Facades\DB;

class ItDeclarationController extends Controller
{
    public function index(Request $request)
    {
        $businessId = session('active_business_id', auth()->user()->active_business_id ?? 7);

        $businessUnits = BusinessUnit::where('business_id', $businessId)->get();
        if ($businessUnits->isEmpty()) {
            $businessUnits = BusinessUnit::all();
        }

        $locations = Location::where('business_id', $businessId)->get();
        if ($locations->isEmpty()) {
            $locations = Location::all();
        }

        $departments = Department::where('business_id', $businessId)->get();
        if ($departments->isEmpty()) {
            $departments = Department::all();
        }

        $financialYear = $request->input('financial_year', '2026-27');

        // Fetch active employees for business
        $employeeQuery = Employee::with(['currentWorkProfile.designation', 'currentWorkProfile.department'])
            ->where('business_id', $businessId)
            ->where(function ($q) {
                $q->where('status', 'Active')->orWhereNull('status');
            });

        if ($request->filled('business_unit_id')) {
            $employeeQuery->whereHas('workProfiles', function ($q) use ($request) {
                $q->where('business_unit_id', $request->business_unit_id);
            });
        }

        if ($request->filled('location_id')) {
            $employeeQuery->whereHas('workProfiles', function ($q) use ($request) {
                $q->where('location_id', $request->location_id);
            });
        }

        if ($request->filled('department_id')) {
            $dept = Department::find($request->department_id);
            $deptName = $dept ? $dept->name : null;
            $employeeQuery->where(function ($q) use ($request, $deptName) {
                $q->whereHas('workProfiles', function ($wq) use ($request) {
                    $wq->where('department_id', $request->department_id);
                });
                if ($deptName) {
                    $q->orWhere('department', $deptName);
                }
            });
        }

        $employees = $employeeQuery->orderBy('first_name')->get();

        // Find selected employee
        $selectedEmployee = null;
        if ($request->filled('employee_id')) {
            $selectedEmployee = $employees->firstWhere('id', $request->employee_id) ?: Employee::find($request->employee_id);
        } elseif ($request->filled('employee_search')) {
            $searchTerm = trim($request->employee_search);
            $selectedEmployee = $employees->first(function ($emp) use ($searchTerm) {
                return stripos($emp->first_name, $searchTerm) !== false ||
                       stripos($emp->last_name, $searchTerm) !== false ||
                       stripos($emp->employee_code, $searchTerm) !== false;
            });
        }

        // If still no employee selected, pick first active employee
        if (!$selectedEmployee && $employees->isNotEmpty()) {
            $selectedEmployee = $employees->first();
        }

        // Deductions & Investments (all 36 standard items)
        $deductionItems = ItDeclarationItem::where('section', '!=', 'OTHER')
            ->where('is_active', true)
            ->orderBy('id')
            ->get();

        // Other Declarations (8 items)
        $otherItems = ItDeclarationItem::where('section', 'OTHER')
            ->where('is_active', true)
            ->orderBy('id')
            ->get();

        // Declarations map: [item_id => declared_amount]
        $declarations = [];
        $isNewRegime = false;

        if ($selectedEmployee) {
            $declarations = EmployeeItDeclarationDetail::where('employee_id', $selectedEmployee->id)
                ->where('financial_year', $financialYear)
                ->pluck('declared_amount', 'it_declaration_item_id')
                ->toArray();

            // Check Tax Regime in latest salary revision
            $latestRevision = EmployeeSalaryRevision::where('employee_id', $selectedEmployee->id)
                ->orderBy('effective_from', 'desc')
                ->first();

            if ($latestRevision && is_array($latestRevision->salary_options)) {
                $regime = $latestRevision->salary_options['it_regime'] ?? '';
                $isNewRegime = (stripos($regime, 'new') !== false);
            }
        }

        return view('admin.data_capture.it_declarations', compact(
            'businessUnits',
            'locations',
            'departments',
            'employees',
            'selectedEmployee',
            'financialYear',
            'deductionItems',
            'otherItems',
            'declarations',
            'isNewRegime'
        ));
    }

    public function saveItem(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'financial_year' => 'required|string',
            'it_declaration_item_id' => 'required|exists:it_declaration_items,id',
            'declared_amount' => 'required|numeric|min:0',
        ]);

        $amount = (float) $request->declared_amount;

        $detail = EmployeeItDeclarationDetail::updateOrCreate(
            [
                'employee_id' => $request->employee_id,
                'financial_year' => $request->financial_year,
                'it_declaration_item_id' => $request->it_declaration_item_id,
            ],
            [
                'declared_amount' => $amount,
                'verified_amount' => $amount,
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Declaration saved successfully',
            'data' => $detail
        ]);
    }

    public function deleteItem(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'financial_year' => 'required|string',
            'it_declaration_item_id' => 'required|exists:it_declaration_items,id',
        ]);

        EmployeeItDeclarationDetail::where([
            'employee_id' => $request->employee_id,
            'financial_year' => $request->financial_year,
            'it_declaration_item_id' => $request->it_declaration_item_id,
        ])->delete();

        return response()->json([
            'success' => true,
            'message' => 'Declaration deleted successfully',
        ]);
    }

    public function updateRegime(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'is_new_regime' => 'required',
        ]);

        $isNew = filter_var($request->is_new_regime, FILTER_VALIDATE_BOOLEAN);

        $latestRevision = EmployeeSalaryRevision::where('employee_id', $request->employee_id)
            ->orderBy('effective_from', 'desc')
            ->first();

        if ($latestRevision) {
            $options = is_array($latestRevision->salary_options) ? $latestRevision->salary_options : [];
            $options['it_regime'] = $isNew ? 'New Regime' : 'Old Regime';
            $latestRevision->update(['salary_options' => $options]);
        } else {
            EmployeeSalaryRevision::create([
                'employee_id' => $request->employee_id,
                'effective_from' => now()->startOfYear(),
                'salary_options' => [
                    'it_regime' => $isNew ? 'New Regime' : 'Old Regime'
                ]
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Tax regime updated successfully to ' . ($isNew ? 'New Regime' : 'Old Regime')
        ]);
    }

    public function getDetails(Request $request)
    {
        $employeeId = $request->employee_id;
        $financialYear = $request->financial_year;

        $items = ItDeclarationItem::where('is_active', true)->orderBy('id')->get();
        
        $details = EmployeeItDeclarationDetail::where('employee_id', $employeeId)
            ->where('financial_year', $financialYear)
            ->get()
            ->keyBy('it_declaration_item_id');

        $groupedItems = [];
        foreach ($items as $item) {
            $detail = $details->get($item->id);
            $groupedItems[$item->section][] = [
                'id' => $item->id,
                'name' => $item->name,
                'max_limit' => $item->max_limit,
                'declared_amount' => $detail ? $detail->declared_amount : 0,
                'verified_amount' => $detail ? $detail->verified_amount : 0,
                'remarks' => $detail ? $detail->remarks : '',
            ];
        }

        return response()->json(['success' => true, 'data' => $groupedItems]);
    }

    public function storeDetails(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'financial_year' => 'required|string',
            'items' => 'required|array'
        ]);

        try {
            DB::beginTransaction();

            foreach ($request->items as $itemId => $data) {
                $declaredAmount = isset($data['declared']) ? floatval($data['declared']) : 0;
                $verifiedAmount = isset($data['verified']) ? floatval($data['verified']) : 0;
                $remarks = isset($data['remarks']) ? $data['remarks'] : null;

                if ($declaredAmount > 0 || $verifiedAmount > 0 || !empty($remarks)) {
                    EmployeeItDeclarationDetail::updateOrCreate(
                        [
                            'employee_id' => $request->employee_id,
                            'financial_year' => $request->financial_year,
                            'it_declaration_item_id' => $itemId,
                        ],
                        [
                            'declared_amount' => $declaredAmount,
                            'verified_amount' => $verifiedAmount,
                            'remarks' => $remarks
                        ]
                    );
                } else {
                    EmployeeItDeclarationDetail::where([
                        'employee_id' => $request->employee_id,
                        'financial_year' => $request->financial_year,
                        'it_declaration_item_id' => $itemId,
                    ])->delete();
                }
            }

            DB::commit();

            return response()->json([
                'success' => true, 
                'message' => 'Details saved successfully'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Error saving data: ' . $e->getMessage()], 500);
        }
    }
}
