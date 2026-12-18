<?php

namespace App\Http\Controllers\Setup\Salary;

use App\Http\Controllers\Controller;
use App\Models\SalaryComponent;
use App\Models\UserBusinessSession ;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SalaryComponentController extends Controller
{
    public function index()
    {
        $components = SalaryComponent::latest()->get();

        return view(
            'admin.setup.salary-deduction.component.index',
            compact('components')
        );
    }


public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'short_name' => 'required',
        'unit_type' => 'required'
    ]);

    $activeBusiness = UserBusinessSession::where('user_id', Auth::id())
                        ->where('status', 'ACTIVE')
                        ->latest()
                        ->first();

    SalaryComponent::create([

        'business_id' => $activeBusiness->business_id,

        'auth_id' => Auth::id(),

        'name' => $request->name,

        'short_name' => $request->short_name,

        'unit_type' => $request->unit_type,

        'active' => $request->has('active'),

        'exclude_from_gross_salary' => $request->has('exclude_from_gross_salary'),

        'hide_in_ctc_reports' => $request->has('hide_in_ctc_reports'),

        'not_payable' => $request->has('not_payable')

    ]);

    return back()->with(
        'success',
        'Component Added Successfully'
    );
}


    public function edit($id)
    {
        return SalaryComponent::findOrFail($id);
    }


    public function update(Request $request, $id)
    {
        $component = SalaryComponent::findOrFail($id);

        $component->update([
            'name' => $request->name,
            'short_name' => $request->short_name,
            'unit_type' => $request->unit_type,
            'active' => $request->active ?? 0,
            'exclude_from_gross_salary' => $request->exclude_from_gross_salary ?? 0,
            'hide_in_ctc_reports' => $request->hide_in_ctc_reports ?? 0,
            'not_payable' => $request->not_payable ?? 0
        ]);

        return back()->with('success','Updated Successfully');
    }


    public function destroy($id)
    {
        try {
            $component = SalaryComponent::findOrFail($id);

            // Check if used in salary structure rules
            $rulesCount = \App\Models\SalaryStructureRule::where('salary_component_id', $component->id)->count();
            if ($rulesCount > 0) {
                return back()->with('error', "Cannot delete component '{$component->component_name}' because it is used in {$rulesCount} salary structure rule(s).");
            }

            // Check if used in employee salary variables
            $variablesCount = \App\Models\EmployeeSalaryVariable::where('salary_component_id', $component->id)->count();
            if ($variablesCount > 0) {
                return back()->with('error', "Cannot delete component '{$component->component_name}' because it is assigned to {$variablesCount} employee variable record(s).");
            }

            $component->delete();

            return back()->with('success', 'Component Deleted Successfully');
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->with('error', 'Cannot delete this Component because salary or payroll records depend on it.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to delete Component: ' . $e->getMessage());
        }
    }
}