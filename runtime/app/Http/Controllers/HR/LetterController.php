<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LetterTemplate;
use App\Models\EmployeeLetter;
use App\Models\Employee;
use App\Models\Business;
use App\Models\BusinessUnit;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use ZipArchive;

class LetterController extends Controller
{
    /**
     * Resolve active business ID consistently
     */
    private function getActiveBusinessId()
    {
        $business_id = session('business_id') 
            ?: (session('active_business_id') 
            ?: (auth()->check() ? auth()->user()->active_business_id : null));

        if (!$business_id && auth()->check()) {
            $business_id = auth()->user()->business_id;
        }

        if (!$business_id) {
            $first = Business::first();
            $business_id = $first ? $first->id : null;
        }

        if ($business_id) {
            session(['business_id' => $business_id, 'active_business_id' => $business_id]);
        }

        return $business_id;
    }

    /**
     * Ensure database schemas and columns are ready
     */
    private function ensureSchema()
    {
        try {
            if (!Schema::hasTable('letter_templates')) {
                Schema::create('letter_templates', function (Blueprint $table) {
                    $table->id();
                    $table->unsignedBigInteger('business_id')->nullable()->index();
                    $table->unsignedBigInteger('user_id')->nullable();
                    $table->string('title');
                    $table->string('type')->nullable();
                    $table->text('description')->nullable();
                    $table->boolean('is_offer_letter')->default(0);
                    $table->string('template_file')->nullable();
                    $table->string('file_name')->nullable();
                    $table->longText('content')->nullable();
                    $table->boolean('is_active')->default(1);
                    $table->timestamps();
                });
            } else {
                if (!Schema::hasColumn('letter_templates', 'description')) {
                    Schema::table('letter_templates', function (Blueprint $table) {
                        $table->text('description')->nullable()->after('type');
                    });
                }
                if (!Schema::hasColumn('letter_templates', 'is_offer_letter')) {
                    Schema::table('letter_templates', function (Blueprint $table) {
                        $table->boolean('is_offer_letter')->default(0)->after('description');
                    });
                }
                if (!Schema::hasColumn('letter_templates', 'template_file')) {
                    Schema::table('letter_templates', function (Blueprint $table) {
                        $table->string('template_file')->nullable()->after('is_offer_letter');
                    });
                }
                if (!Schema::hasColumn('letter_templates', 'file_name')) {
                    Schema::table('letter_templates', function (Blueprint $table) {
                        $table->string('file_name')->nullable()->after('template_file');
                    });
                }
            }

            if (!Schema::hasTable('employee_letters')) {
                Schema::create('employee_letters', function (Blueprint $table) {
                    $table->id();
                    $table->unsignedBigInteger('business_id')->nullable()->index();
                    $table->unsignedBigInteger('employee_id')->nullable()->index();
                    $table->unsignedBigInteger('letter_template_id')->nullable()->index();
                    $table->string('description')->nullable();
                    $table->string('generated_file')->nullable();
                    $table->longText('generated_html')->nullable();
                    $table->string('status')->default('Completed');
                    $table->date('issued_date')->nullable();
                    $table->timestamps();
                });
            } else {
                if (!Schema::hasColumn('employee_letters', 'business_id')) {
                    Schema::table('employee_letters', function (Blueprint $table) {
                        $table->unsignedBigInteger('business_id')->nullable()->index()->after('id');
                    });
                }
                if (!Schema::hasColumn('employee_letters', 'description')) {
                    Schema::table('employee_letters', function (Blueprint $table) {
                        $table->string('description')->nullable()->after('letter_template_id');
                    });
                }
                if (!Schema::hasColumn('employee_letters', 'generated_file')) {
                    Schema::table('employee_letters', function (Blueprint $table) {
                        $table->string('generated_file')->nullable()->after('description');
                    });
                }
            }
        } catch (\Exception $e) {
            Log::warning("LetterController Schema verification: " . $e->getMessage());
        }
    }

    /**
     * Create default .docx template file with tags
     */
    private function createDefaultDocx($savePath, $title, $description = '')
    {
        $dir = dirname($savePath);
        if (!file_exists($dir)) {
            mkdir($dir, 0777, true);
        }

        $zip = new ZipArchive();
        if ($zip->open($savePath, ZipArchive::CREATE | ZipArchive::OVERWRITE)) {
            $contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
                . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
                . '<Default Extension="xml" ContentType="application/xml"/>'
                . '<Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>'
                . '</Types>';

            $rels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
                . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>'
                . '</Relationships>';

            $safeTitle = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
            $safeDesc = htmlspecialchars($description ?: 'Official HR correspondence document.', ENT_QUOTES, 'UTF-8');

            $documentXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                . '<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">'
                . '<w:body>'
                . '<w:p><w:pPr><w:jc w:val="center"/></w:pPr><w:r><w:rPr><w:b/><w:sz w:val="32"/></w:rPr><w:t>{report_title}</w:t></w:r></w:p>'
                . '<w:p><w:pPr><w:jc w:val="center"/></w:pPr><w:r><w:rPr><w:sz w:val="20"/></w:rPr><w:t>{report_header_1}</w:t></w:r></w:p>'
                . '<w:p><w:pPr><w:jc w:val="center"/></w:pPr><w:r><w:rPr><w:sz w:val="18"/></w:rPr><w:t>{report_header_2}</w:t></w:r></w:p>'
                . '<w:p/>'
                . '<w:p><w:pPr><w:jc w:val="right"/></w:pPr><w:r><w:t>Date of Issue: {date_of_issue}</w:t></w:r></w:p>'
                . '<w:p/>'
                . '<w:p><w:pPr><w:jc w:val="center"/></w:pPr><w:r><w:rPr><w:b/><w:u w:val="single"/><w:sz w:val="28"/></w:rPr><w:t>' . $safeTitle . '</w:t></w:r></w:p>'
                . '<w:p/>'
                . '<w:p><w:r><w:t>To,</w:t></w:r></w:p>'
                . '<w:p><w:r><w:rPr><w:b/></w:rPr><w:t>{employee_name}</w:t></w:r></w:p>'
                . '<w:p><w:r><w:t>Employee Code: {employee_code}</w:t></w:r></w:p>'
                . '<w:p><w:r><w:t>Designation: {designation}</w:t></w:r></w:p>'
                . '<w:p><w:r><w:t>Department: {department}</w:t></w:r></w:p>'
                . '<w:p><w:r><w:t>Location: {location}</w:t></w:r></w:p>'
                . '<w:p/>'
                . '<w:p><w:r><w:t>Dear {first_name},</w:t></w:r></w:p>'
                . '<w:p><w:r><w:t>' . $safeDesc . '</w:t></w:r></w:p>'
                . '<w:p><w:r><w:t>This is to formally confirm your engagement with {report_title} with effect from {joining_date} as {designation}.</w:t></w:r></w:p>'
                . '<w:p><w:r><w:t>Your compensation will be gross salary of {gross_salary} (Annual CTC: {annual_ctc}).</w:t></w:r></w:p>'
                . '<w:p><w:r><w:t>You are expected to adhere to all policies and regulations of the company during your tenure.</w:t></w:r></w:p>'
                . '<w:p/>'
                . '<w:p><w:r><w:t>Sincerely,</w:t></w:r></w:p>'
                . '<w:p><w:r><w:rPr><w:b/></w:rPr><w:t>For {report_title}</w:t></w:r></w:p>'
                . '<w:p><w:r><w:t>Authorized Signatory</w:t></w:r></w:p>'
                . '<w:p/>'
                . '<w:p><w:pPr><w:jc w:val="center"/></w:pPr><w:r><w:rPr><w:sz w:val="16"/></w:rPr><w:t>{report_footer_1}</w:t></w:r></w:p>'
                . '</w:body>'
                . '</w:document>';

            $zip->addFromString('[Content_Types].xml', $contentTypes);
            $zip->addFromString('_rels/.rels', $rels);
            $zip->addFromString('word/document.xml', $documentXml);
            $zip->close();
            return true;
        }

        return false;
    }

    /**
     * Seed realistic default letter templates matching screenshot
     */
    private function seedDefaultTemplates($business_id)
    {
        if (LetterTemplate::count() > 0) {
            return;
        }

        $defaults = [
            [
                'title' => 'Appointment Letter [Sample]',
                'description' => null,
                'is_offer_letter' => 0,
                'date' => '2025-09-12 10:00:00'
            ],
            [
                'title' => 'Employment Certificate [Sample]',
                'description' => null,
                'is_offer_letter' => 0,
                'date' => '2025-09-12 10:00:00'
            ],
            [
                'title' => 'Experience Letter [Sample]',
                'description' => null,
                'is_offer_letter' => 0,
                'date' => '2025-09-12 10:00:00'
            ],
            [
                'title' => 'No Dues [Sample]',
                'description' => null,
                'is_offer_letter' => 0,
                'date' => '2025-09-12 10:00:00'
            ],
            [
                'title' => 'Offer Letter [Sample]',
                'description' => null,
                'is_offer_letter' => 1,
                'date' => '2025-09-12 10:00:00'
            ],
            [
                'title' => 'Warning Letter [Sample]',
                'description' => 'This letter can be used to send warning email to employees when time rules are violated.',
                'is_offer_letter' => 0,
                'date' => '2026-05-25 10:00:00'
            ],
            [
                'title' => 'Confirmation Letter [Sample]',
                'description' => 'Official letter confirming completion of the probation period and employment status.',
                'is_offer_letter' => 0,
                'date' => '2026-06-01 10:00:00'
            ],
        ];

        foreach ($defaults as $idx => $d) {
            $slug = preg_replace('/[^a-z0-9]+/i', '_', strtolower($d['title']));
            $filename = "sample_{$slug}.docx";
            $storageRelPath = "letter_templates/{$filename}";
            $fullPath = storage_path("app/public/{$storageRelPath}");

            $this->createDefaultDocx($fullPath, $d['title'], $d['description'] ?? '');

            LetterTemplate::create([
                'business_id' => $business_id ?: 10,
                'title' => $d['title'],
                'description' => $d['description'],
                'is_offer_letter' => $d['is_offer_letter'],
                'template_file' => $storageRelPath,
                'file_name' => $filename,
                'is_active' => 1,
                'created_at' => $d['date'],
                'updated_at' => $d['date'],
            ]);
        }
    }

    /**
     * Grouped Dynamic Field Codes matching Runtime HRMS
     */
    private function getDynamicFieldGroups()
    {
        return [
            'General Fields' => [
                ['name' => 'Date of Issue', 'sub' => '', 'code' => '{date_of_issue}'],
                ['name' => 'Business Name', 'sub' => 'Defined in Setup > Master Setup > Business Units', 'code' => '{report_title}'],
                ['name' => 'Header Line 1', 'sub' => 'Defined in Setup > Master Setup > Business Units', 'code' => '{report_header_1}'],
                ['name' => 'Header Line 2', 'sub' => 'Defined in Setup > Master Setup > Business Units', 'code' => '{report_header_2}'],
                ['name' => 'Footer Line 1', 'sub' => '', 'code' => '{report_footer_1}'],
                ['name' => 'Footer Line 2', 'sub' => '', 'code' => '{report_footer_2}'],
            ],
            'Employee Details' => [
                ['name' => 'Employee Full Name', 'sub' => '', 'code' => '{employee_name}'],
                ['name' => 'First Name', 'sub' => '', 'code' => '{first_name}'],
                ['name' => 'Last Name', 'sub' => '', 'code' => '{last_name}'],
                ['name' => 'Employee Code', 'sub' => '', 'code' => '{employee_code}'],
                ['name' => 'Date of Joining', 'sub' => '', 'code' => '{joining_date}'],
                ['name' => 'Designation', 'sub' => '', 'code' => '{designation}'],
                ['name' => 'Department', 'sub' => '', 'code' => '{department}'],
                ['name' => 'Location / Branch', 'sub' => '', 'code' => '{location}'],
                ['name' => 'Cost Center', 'sub' => '', 'code' => '{cost_center}'],
                ['name' => 'Business Unit', 'sub' => '', 'code' => '{business_unit}'],
                ['name' => 'Gender', 'sub' => '', 'code' => '{gender}'],
                ['name' => 'Date of Birth', 'sub' => '', 'code' => '{dob}'],
                ['name' => 'Official Email', 'sub' => '', 'code' => '{email}'],
                ['name' => 'Mobile Number', 'sub' => '', 'code' => '{phone}'],
                ['name' => 'Residential Address', 'sub' => '', 'code' => '{address}'],
                ['name' => 'Reporting Manager', 'sub' => '', 'code' => '{reporting_manager}'],
            ],
            'Salary & Compensation Fields' => [
                ['name' => 'Monthly Gross Salary', 'sub' => '', 'code' => '{gross_salary}'],
                ['name' => 'Annual CTC', 'sub' => '', 'code' => '{annual_ctc}'],
                ['name' => 'Basic Salary', 'sub' => '', 'code' => '{basic_salary}'],
                ['name' => 'HRA', 'sub' => '', 'code' => '{hra}'],
                ['name' => 'Special Allowance', 'sub' => '', 'code' => '{special_allowance}'],
                ['name' => 'Provident Fund (PF)', 'sub' => '', 'code' => '{pf}'],
                ['name' => 'Net Salary', 'sub' => '', 'code' => '{net_salary}'],
            ],
            'Separation / Exit Fields' => [
                ['name' => 'Confirmation Date', 'sub' => '', 'code' => '{confirmation_date}'],
                ['name' => 'Exit Date / Last Working Day', 'sub' => '', 'code' => '{exit_date}'],
                ['name' => 'Exit Reason', 'sub' => '', 'code' => '{exit_reason}'],
            ],
        ];
    }

    public function index()
    {
        $this->ensureSchema();
        $business_id = $this->getActiveBusinessId();
        $this->seedDefaultTemplates($business_id);

        $templates = LetterTemplate::orderBy('title')->get();

        // Active employees for letter generation
        $empQuery = Employee::where('status', 'Active');
        if ($business_id) {
            $empQuery->where('business_id', $business_id);
        }
        $employees = $empQuery->orderBy('first_name')->get();

        // Generation history (last 90 days)
        $historyQuery = EmployeeLetter::with(['employee', 'template'])
            ->where('created_at', '>=', now()->subDays(90))
            ->orderBy('created_at', 'desc');

        if ($business_id) {
            $historyQuery->where(function($q) use ($business_id) {
                $q->where('business_id', $business_id)
                  ->orWhereNull('business_id');
            });
        }
        $history = $historyQuery->get();

        $dynamicFieldGroups = $this->getDynamicFieldGroups();

        return view('admin.hr.letters.index', compact(
            'templates',
            'employees',
            'history',
            'dynamicFieldGroups'
        ));
    }

    public function store(Request $request)
    {
        $this->ensureSchema();
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_offer_letter' => 'nullable|boolean',
            'template_file' => 'required|file|mimes:docx,doc|max:10240',
        ]);

        $business_id = $this->getActiveBusinessId();

        $filePath = null;
        $fileName = null;
        if ($request->hasFile('template_file')) {
            $file = $request->file('template_file');
            $fileName = $file->getClientOriginalName();
            $filePath = $file->store('letter_templates', 'public');
        }

        LetterTemplate::create([
            'business_id' => $business_id,
            'title' => $request->title,
            'description' => $request->description,
            'is_offer_letter' => $request->has('is_offer_letter') ? 1 : 0,
            'template_file' => $filePath,
            'file_name' => $fileName,
            'is_active' => 1,
        ]);

        return redirect()->route('hr.letters.index')->with('success', 'Letter template created successfully.');
    }

    public function updateTemplate(Request $request, $id)
    {
        $this->ensureSchema();
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_offer_letter' => 'nullable|boolean',
            'template_file' => 'nullable|file|mimes:docx,doc|max:10240',
        ]);

        $template = LetterTemplate::findOrFail($id);

        $data = [
            'title' => $request->title,
            'description' => $request->description,
            'is_offer_letter' => $request->has('is_offer_letter') ? 1 : 0,
        ];

        if ($request->hasFile('template_file')) {
            $file = $request->file('template_file');
            $data['file_name'] = $file->getClientOriginalName();
            $data['template_file'] = $file->store('letter_templates', 'public');
        }

        $template->update($data);

        return redirect()->route('hr.letters.index')->with('success', 'Letter template updated successfully.');
    }

    public function downloadTemplate($id)
    {
        $this->ensureSchema();
        $template = LetterTemplate::findOrFail($id);

        $path = $template->template_file ? storage_path('app/public/' . $template->template_file) : null;

        if (!$path || !file_exists($path)) {
            // Re-generate default template docx file on-the-fly
            $slug = preg_replace('/[^a-z0-9]+/i', '_', strtolower($template->title));
            $filename = "{$slug}_template.docx";
            $storageRelPath = "letter_templates/{$filename}";
            $path = storage_path("app/public/{$storageRelPath}");

            $this->createDefaultDocx($path, $template->title, $template->description ?? '');

            $template->update([
                'template_file' => $storageRelPath,
                'file_name' => $filename
            ]);
        }

        $downloadName = ($template->file_name && str_ends_with(strtolower($template->file_name), '.docx'))
            ? $template->file_name 
            : (preg_replace('/[^a-z0-9]+/i', '_', $template->title) . '.docx');

        return response()->download($path, $downloadName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ]);
    }

    /**
     * Generate Letter for an employee replacing all dynamic tags in docx
     */
    public function generateLetter(Request $request, $id)
    {
        $this->ensureSchema();
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'issued_date' => 'required|date',
            'remarks' => 'nullable|string',
        ]);

        $template = LetterTemplate::findOrFail($id);
        $employee = Employee::with([
            'workProfiles.designation', 
            'workProfiles.department', 
            'workProfiles.location',
            'workProfiles.costCenter',
            'workProfiles.businessUnit',
            'business'
        ])->findOrFail($request->employee_id);

        $business_id = $this->getActiveBusinessId();

        // 1. Resolve Work Profile items
        $currentWP = $employee->workProfiles ? $employee->workProfiles->firstWhere('is_current', 1) : null;
        if (!$currentWP && $employee->workProfiles && $employee->workProfiles->isNotEmpty()) {
            $currentWP = $employee->workProfiles->first();
        }

        $designationName = ($currentWP && $currentWP->designation) ? $currentWP->designation->name : ($employee->designation ?: 'Employee');
        $departmentName = ($currentWP && $currentWP->department) ? $currentWP->department->name : ($employee->department ?: 'General');
        $locationName = ($currentWP && $currentWP->location) ? $currentWP->location->name : 'Head Office';
        $costCenterName = ($currentWP && $currentWP->costCenter) ? $currentWP->costCenter->name : 'Main';
        $businessUnitName = ($currentWP && $currentWP->businessUnit) ? $currentWP->businessUnit->unit_name : ($employee->business ? $employee->business->business_name : 'Somya Vehicles Pvt ltd.');

        // 2. Resolve Business Unit header lines
        $bu = $currentWP && $currentWP->businessUnit ? $currentWP->businessUnit : BusinessUnit::first();
        $reportTitle = $bu && $bu->report_title ? $bu->report_title : $businessUnitName;
        $header1 = $bu && $bu->sub_header_1 ? $bu->sub_header_1 : ($employee->business ? $employee->business->address : 'Indore, Madhya Pradesh');
        $header2 = $bu && $bu->sub_header_2 ? $bu->sub_header_2 : 'Phone: 0731-4000000 | Email: hr@somya.in';
        $footer1 = $bu && $bu->footer_line_1 ? $bu->footer_line_1 : 'This is a system generated letter.';
        $footer2 = $bu && $bu->footer_line_2 ? $bu->footer_line_2 : '';

        // 3. Resolve Salary items
        $salary = (float)($employee->salary ?? 25000);
        $annualCtc = $salary * 12;
        $basicSalary = $salary * 0.50;
        $hra = $salary * 0.25;
        $specialAllowance = $salary * 0.25;
        $pf = min(1800, $basicSalary * 0.12);
        $netSalary = $salary - $pf;

        $issuedDateFormatted = Carbon::parse($request->issued_date)->format('d-M-Y');
        $joiningDateFormatted = $employee->joining_date ? Carbon::parse($employee->joining_date)->format('d-M-Y') : $issuedDateFormatted;
        $dobFormatted = $employee->dob ? Carbon::parse($employee->dob)->format('d-M-Y') : 'N/A';
        $confDateFormatted = $employee->confirmation_date ? Carbon::parse($employee->confirmation_date)->format('d-M-Y') : 'N/A';
        $exitDateFormatted = $employee->exit_date ? Carbon::parse($employee->exit_date)->format('d-M-Y') : 'N/A';

        // 4. Replacement map
        $replacements = [
            '{date_of_issue}' => $issuedDateFormatted,
            '{current_date}' => Carbon::now()->format('d-M-Y'),
            '{report_title}' => $reportTitle,
            '{business_name}' => $reportTitle,
            '{report_header_1}' => $header1,
            '{report_header_2}' => $header2,
            '{report_footer_1}' => $footer1,
            '{report_footer_2}' => $footer2,

            '{employee_name}' => trim($employee->first_name . ' ' . $employee->last_name),
            '{first_name}' => $employee->first_name,
            '{last_name}' => $employee->last_name,
            '{employee_code}' => $employee->employee_code ?: ('EMP' . str_pad($employee->id, 4, '0', STR_PAD_LEFT)),
            '{joining_date}' => $joiningDateFormatted,
            '{designation}' => $designationName,
            '{department}' => $departmentName,
            '{location}' => $locationName,
            '{cost_center}' => $costCenterName,
            '{business_unit}' => $businessUnitName,
            '{gender}' => $employee->gender ?: 'N/A',
            '{dob}' => $dobFormatted,
            '{email}' => $employee->email ?: 'N/A',
            '{phone}' => $employee->phone ?: 'N/A',
            '{address}' => $employee->address ?: 'Indore, M.P.',
            '{reporting_manager}' => 'HR Manager',

            '{gross_salary}' => '₹ ' . number_format($salary, 2),
            '{annual_ctc}' => '₹ ' . number_format($annualCtc, 2),
            '{basic_salary}' => '₹ ' . number_format($basicSalary, 2),
            '{hra}' => '₹ ' . number_format($hra, 2),
            '{special_allowance}' => '₹ ' . number_format($specialAllowance, 2),
            '{pf}' => '₹ ' . number_format($pf, 2),
            '{net_salary}' => '₹ ' . number_format($netSalary, 2),

            '{confirmation_date}' => $confDateFormatted,
            '{exit_date}' => $exitDateFormatted,
            '{exit_reason}' => 'End of Service',
        ];

        // 5. Generate Word Document
        $templateDocxPath = $template->template_file ? storage_path('app/public/' . $template->template_file) : null;
        if (!$templateDocxPath || !file_exists($templateDocxPath)) {
            $slug = preg_replace('/[^a-z0-9]+/i', '_', strtolower($template->title));
            $templateDocxPath = storage_path("app/public/letter_templates/sample_{$slug}.docx");
            $this->createDefaultDocx($templateDocxPath, $template->title, $template->description ?? '');
        }

        $genSlug = preg_replace('/[^a-z0-9]+/i', '_', strtolower($template->title . '_' . $employee->first_name . '_' . $employee->employee_code));
        $genFileName = "{$genSlug}_" . time() . ".docx";
        $genRelPath = "generated_letters/{$genFileName}";
        $genFullPath = storage_path("app/public/{$genRelPath}");

        $genDir = dirname($genFullPath);
        if (!file_exists($genDir)) {
            mkdir($genDir, 0777, true);
        }

        // Copy template to generated path
        copy($templateDocxPath, $genFullPath);

        // Replace tags in document.xml
        $zip = new ZipArchive();
        if ($zip->open($genFullPath) === TRUE) {
            $docXml = $zip->getFromName('word/document.xml');
            if ($docXml) {
                foreach ($replacements as $searchTag => $replaceVal) {
                    $docXml = str_replace($searchTag, htmlspecialchars($replaceVal, ENT_QUOTES, 'UTF-8'), $docXml);
                }
                $zip->addFromString('word/document.xml', $docXml);
            }
            $zip->close();
        }

        // 6. Record in History
        $historyDesc = "{$template->title} - {$employee->first_name} {$employee->last_name} ({$employee->employee_code})";
        EmployeeLetter::create([
            'business_id' => $business_id,
            'employee_id' => $employee->id,
            'letter_template_id' => $template->id,
            'description' => $historyDesc,
            'generated_file' => $genRelPath,
            'status' => 'Completed',
            'issued_date' => $request->issued_date,
        ]);

        $friendlyDownloadName = preg_replace('/[^a-z0-9]+/i', '_', $template->title) . '_' . preg_replace('/[^a-z0-9]+/i', '_', $employee->first_name) . '.docx';

        return response()->download($genFullPath, $friendlyDownloadName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ]);
    }

    public function history()
    {
        $this->ensureSchema();
        $business_id = $this->getActiveBusinessId();

        $history = EmployeeLetter::with(['employee', 'template'])
            ->where('created_at', '>=', now()->subDays(90))
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status' => true,
            'data' => $history
        ]);
    }

    public function destroy($id)
    {
        $this->ensureSchema();
        try {
            $template = LetterTemplate::findOrFail($id);
            $template->delete();

            return redirect()->route('hr.letters.index')->with('success', 'Letter template deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->route('hr.letters.index')->with('error', 'Failed to delete template: ' . $e->getMessage());
        }
    }

    public function destroyHistory($id)
    {
        $this->ensureSchema();
        try {
            $letter = EmployeeLetter::findOrFail($id);
            $letter->delete();

            return redirect()->route('hr.letters.index')->with('success', 'History record deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->route('hr.letters.index')->with('error', 'Failed to delete history record: ' . $e->getMessage());
        }
    }
}
