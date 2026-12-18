<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Business;
use App\Models\Employee;
use App\Models\GeneralSetting;
use App\Models\LetterTemplate;
use App\Models\EmployeeLetter;
use App\Models\EmployeeDocument;
use App\Models\EmployeeActivityLog;
use Carbon\Carbon;
use ZipArchive;

class ProcessEmployeeConfirmations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'confirmations:auto-process';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automatically confirms employees whose confirmation date has passed or is today if Auto-Confirm is enabled.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting Auto-Confirm Employee Lifecycle Engine...');
        $today = Carbon::today();

        $settings = GeneralSetting::where('auto_confirm', 1)->get();

        if ($settings->isEmpty()) {
            $this->info('Auto-confirm is not enabled for any business.');
            return 0;
        }

        $totalConfirmed = 0;

        foreach ($settings as $setting) {
            $businessId = $setting->business_id;
            $this->info("Checking business ID {$businessId}...");

            $template = null;
            if ($setting->confirmation_letter_template) {
                $template = LetterTemplate::where('business_id', $businessId)
                    ->where('id', $setting->confirmation_letter_template)
                    ->first();
            }

            $dueEmployees = Employee::with('workProfiles.location', 'workProfiles.department', 'workProfiles.designation')
                ->where('business_id', $businessId)
                ->where('status', 'active')
                ->where('is_confirmed', 0)
                ->whereNotNull('confirmation_date')
                ->whereDate('confirmation_date', '<=', $today)
                ->get();

            foreach ($dueEmployees as $employee) {
                $employee->is_confirmed = 1;
                $employee->confirmed_at = now();
                $employee->save();

                $totalConfirmed++;
                $this->info("  -> Auto-confirmed: {$employee->employee_code} {$employee->first_name} {$employee->last_name}");

                // Optional confirmation letter generation
                if ($template) {
                    $this->generateConfirmationLetter($employee, $template, $businessId);
                }

                // Activity Log
                EmployeeActivityLog::create([
                    'employee_id' => $employee->id,
                    'action' => 'Auto-Confirmed',
                    'description' => "Employee automatically confirmed as per probation end date (" . Carbon::parse($employee->confirmation_date)->format('d-M-Y') . ") by Auto-Confirm feature.",
                    'performed_by' => null,
                    'ip' => '127.0.0.1',
                    'new_data' => json_encode(['is_confirmed' => 1, 'confirmed_at' => now()]),
                ]);
            }
        }

        $this->info("Auto-confirm process completed. Total employees confirmed: {$totalConfirmed}");
        return 0;
    }

    private function generateConfirmationLetter($employee, $template, $businessId)
    {
        try {
            $currentWP = $employee->workProfiles ? $employee->workProfiles->firstWhere('is_current', 1) : null;
            $designation = ($currentWP && $currentWP->designation) ? $currentWP->designation->name : ($employee->designation ?: 'Employee');
            $department = ($currentWP && $currentWP->department) ? $currentWP->department->name : ($employee->department ?: 'N/A');
            $location = ($currentWP && $currentWP->location) ? $currentWP->location->name : 'N/A';
            $confDateFormatted = Carbon::parse($employee->confirmation_date)->format('d-M-Y');

            $genSlug = preg_replace('/[^a-z0-9]+/i', '_', strtolower($template->title . '_' . $employee->first_name . '_' . $employee->employee_code));
            $genFileName = "{$genSlug}_" . time() . ".docx";
            $genRelPath = "generated_letters/{$genFileName}";
            $genFullPath = storage_path("app/public/{$genRelPath}");

            $genDir = dirname($genFullPath);
            if (!file_exists($genDir)) {
                mkdir($genDir, 0777, true);
            }

            $templateDocxPath = $template->template_file ? storage_path('app/public/' . $template->template_file) : null;
            if ($templateDocxPath && file_exists($templateDocxPath)) {
                copy($templateDocxPath, $genFullPath);

                $zip = new ZipArchive();
                if ($zip->open($genFullPath) === TRUE) {
                    $docXml = $zip->getFromName('word/document.xml');
                    if ($docXml) {
                        $replacements = [
                            '{employee_name}' => $employee->first_name . ' ' . $employee->last_name,
                            '{first_name}' => $employee->first_name,
                            '{last_name}' => $employee->last_name,
                            '{employee_code}' => $employee->employee_code,
                            '{designation}' => $designation,
                            '{department}' => $department,
                            '{location}' => $location,
                            '{joining_date}' => $employee->joining_date ? Carbon::parse($employee->joining_date)->format('d-M-Y') : 'N/A',
                            '{confirmation_date}' => $confDateFormatted,
                            '{date}' => Carbon::today()->format('d-M-Y'),
                        ];
                        foreach ($replacements as $searchTag => $replaceVal) {
                            $docXml = str_replace($searchTag, htmlspecialchars($replaceVal, ENT_QUOTES, 'UTF-8'), $docXml);
                        }
                        $zip->addFromString('word/document.xml', $docXml);
                    }
                    $zip->close();
                }
            }

            // Record in employee_letters
            EmployeeLetter::create([
                'business_id' => $businessId,
                'employee_id' => $employee->id,
                'letter_template_id' => $template->id,
                'description' => "{$template->title} - {$employee->first_name} {$employee->last_name} ({$employee->employee_code})",
                'generated_file' => $genRelPath,
                'status' => 'Completed',
                'issued_date' => $employee->confirmation_date,
            ]);

            // Save in employee_documents
            EmployeeDocument::create([
                'employee_id' => $employee->id,
                'document_name' => "Confirmation Letter - {$confDateFormatted}",
                'document_type' => 'Confirmation Letter',
                'document_file' => 'storage/' . $genRelPath,
                'file' => $genRelPath,
                'status' => 'Verified',
                'is_hidden' => 0,
                'description' => 'Official Confirmation Letter automatically generated and archived.',
            ]);
        } catch (\Throwable $e) {
            // Log and continue without failure
            \Log::error("Auto-confirmation letter generation failed for {$employee->id}: " . $e->getMessage());
        }
    }
}
