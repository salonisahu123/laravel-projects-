<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\DonorImport;
use App\Models\Camp;
use App\Models\CampExcelImport;

class DonorImportController extends Controller
{
    public function index($company)
    {
        $user = auth()->user();

        $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name));

        $camps = Camp::whereRaw(
            "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
            [$userBank]
        )->orderBy('camp_date', 'desc')->get();

        $uploadHistories = CampExcelImport::with('camp')
            ->where('auth_id', $user->id)
            ->orderBy('id', 'desc')
            ->get();

        return view('donor.import', compact('camps', 'company', 'uploadHistories'));
    }

    public function import(Request $request, $company)
    {
        $file = $request->file('file'); 
        if (!$request->hasFile('file')) {
            return back()->with([
                'message' => 'Please upload a file',
                'type' => 'error'
            ]);
        }

        $fileName = time() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs('temp_imports', $fileName, 'local');

        $import = new DonorImport(
            $company,
            auth()->user(),
            $request->camp_id,
            false // DO NOT INSERT
        );

        Excel::import($import, storage_path('app/' . $filePath));

        $message = "File parsed successfully. Please review the preview before confirming.";
        $type = "info";

        if ($import->errorCount > 0) {
            $message = "Found errors in some rows. Please fix them before uploading.";
            $type = "error";
        }

        session([
            'temp_import_file' => $filePath,
            'temp_import_camp_id' => $request->camp_id,
            'temp_import_original_name' => $file->getClientOriginalName()
        ]);

        return back()->with([
            'preview' => $import->preview,
            'hasErrors' => ($import->errorCount > 0),
            'message' => $message,
            'type' => $type
        ]);
    }

    public function confirm(Request $request, $company)
    {
        $filePath = session('temp_import_file');
        $campId = session('temp_import_camp_id');
        $originalName = session('temp_import_original_name');

        if (!$filePath || !file_exists(storage_path('app/' . $filePath))) {
            return back()->with(['message' => 'Session expired or file not found. Please upload again.', 'type' => 'error']);
        }

        // Move file to public/assets/imports
        $extension = pathinfo($originalName, PATHINFO_EXTENSION);
        $newFileName = time() . '_' . uniqid() . '.' . $extension;

        $publicDir = public_path('assets/imports');
        if (!file_exists($publicDir)) {
            mkdir($publicDir, 0777, true);
        }
        copy(storage_path('app/' . $filePath), $publicDir . '/' . $newFileName);
        $fileUrl = 'assets/imports/' . $newFileName;

        $history = CampExcelImport::create([
            'camp_id' => $campId,
            'auth_id' => auth()->id(),
            'file_name' => $originalName,
            'file_url' => $fileUrl,
            'total_rows' => 0,
            'success_rows' => 0,
            'failed_rows' => 0,
            'status' => 'processing',
            'imported_at' => now(),
        ]);

        $import = new DonorImport(
            $company,
            auth()->user(),
            $campId,
            true, // ACTUAL INSERTION
            $history->id // camp_excel_import_id
        );

        Excel::import($import, public_path($fileUrl));

        if ($import->errorCount == 0 && $import->successCount > 0) {
            $history->update([
                'total_rows' => $import->successCount,
                'success_rows' => $import->successCount,
                'failed_rows' => 0,
                'status' => 'success',
            ]);

            // Clear session & temp file
            if (file_exists(storage_path('app/' . $filePath))) {
                @unlink(storage_path('app/' . $filePath));
            }
            session()->forget(['temp_import_file', 'temp_import_camp_id', 'temp_import_original_name']);

            return redirect()->route('donor.import.index', $company)->with([
                'message' => "All {$import->successCount} rows imported successfully!",
                'type' => 'success'
            ]);
        }

        // Delete any partially inserted donors & history on failure
        \App\Models\Donor::where('camp_excel_import_id', $history->id)->delete();
        $history->delete();
        if (file_exists(public_path($fileUrl))) {
            @unlink(public_path($fileUrl));
        }

        return back()->with([
            'message' => 'Failed to import. Errors encountered during final insertion.',
            'type' => 'error',
            'preview' => $import->preview
        ]);
    }

    public function download($id)
    {
        $history = \App\Models\CampExcelImport::findOrFail($id);
        $filePath = public_path($history->file_url);

        if (file_exists($filePath)) {
            return response()->download($filePath, $history->file_name);
        }

        return back()->with([
            'message' => 'File not found.',
            'type' => 'error'
        ]);
    }

    public function destroy($company, $id)
    {
        $user = auth()->user();
        $history = CampExcelImport::findOrFail($id);

        // Find all donors associated with this import
        $donors = \App\Models\Donor::where('camp_excel_import_id', $history->id)->get();

        // Fallback for older imports if camp_excel_import_id wasn't set:
        if ($donors->isEmpty() && $history->camp_id) {
            $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name));
            $importTime = $history->imported_at ?? $history->created_at;
            $donors = \App\Models\Donor::where('camp_id', $history->camp_id)
                ->whereRaw("LOWER(REPLACE(blood_bank_name,' ','')) = ?", [$userBank])
                ->whereBetween('created_at', [
                    \Carbon\Carbon::parse($importTime)->subMinutes(5),
                    \Carbon\Carbon::parse($importTime)->addMinutes(5)
                ])
                ->get();
        }

        $donorIds = $donors->pluck('id')->toArray();

        if (!empty($donorIds)) {
            $journeyIds = \App\Models\DonorJourney::whereIn('donor_id', $donorIds)->pluck('id')->toArray();

            // 1. Check if any component processing has taken place
            $hasComponents = \App\Models\DonorJourneyComponent::whereIn('donor_journey_id', $journeyIds)->exists();

            // 2. Check if any TTD tests have been recorded
            $hasTtdTests = \App\Models\DonorJourneyTtdTest::whereIn('donor_journey_id', $journeyIds)->exists();

            // 3. Check if any blood stock or patient allocation exists
            $hasStockOrAllocation = \App\Models\BloodGroupBagSubComponent::whereIn('donor_id', $donorIds)->exists()
                || \DB::table('patient_blood_allocations')->whereIn('donor_id', $donorIds)->exists();

            // 4. Check if journey has component/ttd dates
            $hasJourneyActivity = \App\Models\DonorJourney::whereIn('id', $journeyIds)->where(function($q) {
                $q->whereNotNull('component_processing_date')
                  ->orWhereNotNull('ttd_processing_date')
                  ->orWhereNotNull('ttd_validation_date');
            })->exists();

            if ($hasComponents || $hasTtdTests || $hasStockOrAllocation || $hasJourneyActivity) {
                return back()->with([
                    'message' => 'Cannot delete this import! Donors have already started or completed their donor journey (Component processing, TTD testing, or Blood Stock allocation). Deletion aborted for safety.',
                    'type' => 'error'
                ]);
            }

            // Safe to delete!
            \DB::beginTransaction();
            try {
                // Delete initial donor journeys
                \App\Models\DonorJourney::whereIn('donor_id', $donorIds)->delete();

                // Delete donors
                \App\Models\Donor::whereIn('id', $donorIds)->delete();

                // Delete file if exists
                if ($history->file_url && file_exists(public_path($history->file_url))) {
                    @unlink(public_path($history->file_url));
                }

                $deletedCount = count($donorIds);

                // Delete history record
                $history->delete();

                \DB::commit();

                return back()->with([
                    'message' => "Import record and {$deletedCount} associated donors were successfully deleted. You can now re-upload.",
                    'type' => 'success'
                ]);
            } catch (\Exception $e) {
                \DB::rollBack();
                \Log::error('Donor import delete error: ' . $e->getMessage());
                return back()->with([
                    'message' => 'Error deleting import and donors: ' . $e->getMessage(),
                    'type' => 'error'
                ]);
            }
        } else {
            // No donors found, just delete the history record and file
            if ($history->file_url && file_exists(public_path($history->file_url))) {
                @unlink(public_path($history->file_url));
            }
            $history->delete();

            return back()->with([
                'message' => 'Import record deleted successfully.',
                'type' => 'success'
            ]);
        }
    }
}

