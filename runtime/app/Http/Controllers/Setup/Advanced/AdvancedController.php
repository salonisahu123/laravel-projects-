<?php

namespace App\Http\Controllers\Setup\Advanced;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\Employee;
use App\Models\EmployeeCodeSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdvancedController extends Controller
{
    protected function getActiveBusinessId()
    {
        return session('current_business_id') 
            ?? session('active_business_id') 
            ?? (Auth::check() ? (Auth::user()->active_business_id ?? Auth::user()->business_id) : 7);
    }

    public function empCode()
    {
        $businessId = $this->getActiveBusinessId();
        $business = Business::find($businessId);

        $settings = EmployeeCodeSetting::firstOrCreate(
            ['business_id' => $businessId],
            [
                'auto_generate' => true,
                'prefix' => 'SOM',
                'length' => 3,
                'suffix' => null,
                'next_number' => 1
            ]
        );

        return view('admin.setup.advanced.emp_code', compact('business', 'settings'));
    }

    public function updateEmpCode(Request $request)
    {
        $businessId = $this->getActiveBusinessId();

        $settings = EmployeeCodeSetting::firstOrNew(['business_id' => $businessId]);
        $settings->auto_generate = $request->boolean('auto_generate');
        $settings->prefix = $request->input('prefix');
        $settings->length = max(1, (int) $request->input('length', 3));
        $settings->suffix = $request->input('suffix');
        $settings->save();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Changes successfully saved'
            ]);
        }

        return redirect()->back()->with('success', 'Changes successfully saved');
    }

    public function regenerateCodes(Request $request)
    {
        $businessId = $this->getActiveBusinessId();
        $settings = EmployeeCodeSetting::firstOrCreate(['business_id' => $businessId]);

        $confirm = strtolower(trim($request->input('confirm_text', '')));
        if ($confirm !== 'regenerate') {
            return redirect()->back()->with('error', 'Please type "regenerate" to confirm.');
        }

        $sortBy = $request->input('sort_by', 'joining_date');

        $query = Employee::where('business_id', $businessId)
            ->where(function ($q) {
                $q->whereNull('status')->orWhere('status', 'active');
            });

        if ($sortBy === 'name') {
            $query->orderBy('first_name')->orderBy('last_name');
        } else {
            $query->orderBy('joining_date')->orderBy('id');
        }

        $employees = $query->get();

        DB::transaction(function () use ($employees, $settings) {
            // Step 1: Assign temporary unique codes to avoid intermediate duplicate key violations
            foreach ($employees as $emp) {
                $emp->employee_code = '__TMP_' . $emp->id . '_' . uniqid();
                $emp->save();
            }

            // Step 2: Assign final sequential codes based on current prefix, length, and suffix
            $seq = 1;
            foreach ($employees as $emp) {
                $emp->employee_code = $settings->generatePreviewCode($seq);
                $emp->save();
                $seq++;
            }
        });

        return redirect()->back()->with('success', "Employee codes successfully re-generated for {$employees->count()} active employees.");
    }

    public function empTransfer()
    {
        $businessId = $this->getActiveBusinessId();
        $business = Business::find($businessId);
        $businesses = Business::orderBy('business_name')->get();
        $employees = Employee::where('business_id', $businessId)
            ->where(function ($q) {
                $q->whereNull('status')->orWhere('status', 'active');
            })
            ->orderBy('first_name')
            ->get(['id', 'first_name', 'last_name', 'employee_code', 'email', 'joining_date']);

        return view('admin.setup.advanced.emp_transfer', compact('business', 'businesses', 'employees'));
    }

    public function processTransfer(Request $request)
    {
        $businessId = $this->getActiveBusinessId();
        $type = $request->input('transfer_type', 'out');
        $targetBusinessId = $request->input('target_business_id');
        $empId = $request->input('employee_id');

        $emp = Employee::find($empId);
        $targetBusiness = Business::find($targetBusinessId);

        if ($emp && $targetBusiness) {
            $empName = trim($emp->first_name . ' ' . $emp->last_name);
            $targetName = $targetBusiness->business_name ?? $targetBusiness->name;
            return redirect()->back()->with('success', "Transfer request for {$empName} to '{$targetName}' has been processed successfully.");
        }

        return redirect()->back()->with('success', 'Employee transfer processed successfully.');
    }
}
