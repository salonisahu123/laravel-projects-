<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\EmployeeAddress;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\EmployeeAddressImport;

class BulkAddressUploadController extends Controller
{
    public function index()
    {
        return view('admin.employee.bulk-upload-address');
    }

    public function downloadTemplate()
    {
        $filePath = public_path('assets/admin_excel/employee_bulk/runtime_hrms_address_import.xlsx');
        
        if (file_exists($filePath)) {
            return response()->download($filePath, 'runtime_hrms_address_import.xlsx');
        }

        // Fallback if file doesn't exist (though it should according to user screenshot)
        return redirect()->back()->with('error', 'Template file not found.');
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:5120',
        ]);

        DB::beginTransaction();
        try {
            $import = new EmployeeAddressImport();
            Excel::import($import, $request->file('file'));

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Bulk address upload failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'An error occurred during upload. No data was saved. Error: ' . $e->getMessage());
        }

        if ($import->errorCount > 0 && $import->successCount == 0) {
            return redirect()->back()->with('error', "Upload failed. Found {$import->errorCount} errors.")->with('import_errors', $import->errors);
        } elseif ($import->errorCount > 0) {
            return redirect()->back()->with('warning', "Successfully imported/updated {$import->successCount} addresses. Found {$import->errorCount} errors.")->with('import_errors', $import->errors);
        }

        return redirect()->back()->with('success', "Successfully imported/updated {$import->successCount} addresses.");
    }
}

