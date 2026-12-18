<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdmissionEnquiry;
use App\Models\Batch;
use App\Models\ContactMessage;
use App\Models\Course;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Student;
use App\Models\Subject;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AcademicController extends Controller
{
    public function courses(): View
    {
        $courses = Course::withCount('students')->orderBy('id')->get();
        $subjects = Subject::with(['course', 'department'])->orderBy('course_id')->orderBy('semester_no')->get();
        $departments = Department::orderBy('dept_name')->get();
        return view('admin.courses.index', compact('courses', 'subjects', 'departments'));
    }

    public function storeCourse(Request $request): RedirectResponse
    {
        $data = $this->validateCourse($request);
        $data['status'] = $request->boolean('status', true);
        $course = Course::create($data);
        Batch::create([
            'course_id' => $course->id,
            'batch_name' => "{$course->short_name} " . date('Y') . '-' . (date('Y') + $course->duration_years),
            'start_year' => date('Y'),
            'end_year' => date('Y') + $course->duration_years,
            'is_active' => true,
        ]);

        return back()->with('success', 'Course and default batch created.');
    }

    public function updateCourse(Request $request, Course $course): RedirectResponse
    {
        $data = $this->validateCourse($request, $course->id);
        $data['status'] = $request->boolean('status');
        $course->update($data);

        return back()->with('success', "{$course->short_name} updated successfully.");
    }

    public function destroyCourse(Course $course): RedirectResponse
    {
        $enrolledCount = $course->students()->count();
        if ($enrolledCount > 0) {
            return back()->with('error', "Cannot delete {$course->short_name} because {$enrolledCount} student(s) are currently enrolled.");
        }

        $name = $course->short_name;
        $course->delete();

        return back()->with('success', "{$name} deleted successfully.");
    }

    public function storeSubject(Request $request): RedirectResponse
    {
        $data = $this->validateSubject($request);
        Subject::create($data);

        return back()->with('success', 'RGPV Subject added successfully.');
    }

    public function updateSubject(Request $request, Subject $subject): RedirectResponse
    {
        $data = $this->validateSubject($request);
        $subject->update($data);

        return back()->with('success', "{$subject->subject_name} updated successfully.");
    }

    public function destroySubject(Subject $subject): RedirectResponse
    {
        $name = $subject->subject_name;
        $subject->delete();

        return back()->with('success', "{$name} deleted successfully.");
    }

    private function validateCourse(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'short_name' => ['required', 'string', 'max:50'],
            'code' => ['required', 'string', 'max:30', Rule::unique('courses', 'code')->ignore($ignoreId)],
            'duration_years' => ['required', 'integer', 'min:1', 'max:6'],
            'total_semesters' => ['required', 'integer', 'min:1', 'max:12'],
            'intake_capacity' => ['required', 'integer', 'min:1'],
            'affiliation' => ['required', 'string', 'max:150'],
            'approval_body' => ['required', 'string', 'max:150'],
            'eligibility' => ['nullable', 'string'],
        ]);
    }

    private function validateSubject(Request $request): array
    {
        return $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'semester_no' => ['required', 'integer', 'min:1', 'max:8'],
            'subject_code' => ['required', 'string', 'max:50'],
            'subject_name' => ['required', 'string', 'max:255'],
            'subject_type' => ['required', 'in:theory,practical,both'],
            'credits' => ['required', 'integer', 'min:1', 'max:10'],
        ]);
    }

    public function enquiries(): View
    {
        $enquiries = AdmissionEnquiry::with('course')->latest()->get();
        $contactMessages = ContactMessage::latest()->get();
        $courses = Course::orderBy('name')->get();
        $counselors = Employee::orderBy('name')->get();
        return view('admin.enquiries.index', compact('enquiries', 'contactMessages', 'courses', 'counselors'));
    }

    public function storeEnquiryAdmin(Request $request): RedirectResponse
    {
        $data = $this->validateEnquiryAdmin($request);
        $course = Course::find($data['course_id']);
        $data['course_name'] = $course?->short_name;
        $data['enquiry_no'] = 'PIMR-ENQ-' . date('Y') . '-' . str_pad((string) ((AdmissionEnquiry::max('id') ?? 0) + 1), 3, '0', STR_PAD_LEFT);
        $data['status'] = 'new';
        $enquiry = AdmissionEnquiry::create($data);
        NotificationService::push(
            'enquiry',
            "New Lead: {$enquiry->student_name}",
            "{$enquiry->course_name} • {$enquiry->phone}",
            route('admin.enquiries.index'),
            'primary',
            'New Lead',
            "enquiry:{$enquiry->id}"
        );
        return back()->with('success', 'Admission enquiry created.');
    }

    public function updateEnquiryAdmin(Request $request, AdmissionEnquiry $enquiry): RedirectResponse
    {
        $data = $this->validateEnquiryAdmin($request);
        $course = Course::find($data['course_id']);
        $data['course_name'] = $course?->short_name;
        $enquiry->update($data);

        return back()->with('success', "Enquiry for {$enquiry->student_name} updated.");
    }

    public function convertEnquiry(AdmissionEnquiry $enquiry): RedirectResponse
    {
        if ($enquiry->status === 'admitted') {
            return back()->with('success', 'Already admitted.');
        }

        $course = $enquiry->course ?? Course::first();
        $batch = Batch::where('course_id', $course->id)->latest()->first();
        if (!$batch) {
            $batch = Batch::create([
                'course_id' => $course->id,
                'batch_name' => $course->short_name . ' ' . date('Y') . '-' . (date('Y') + $course->duration_years),
                'start_year' => date('Y'),
                'end_year' => date('Y') + $course->duration_years,
            ]);
        }

        $nextSeq = (Student::max('id') ?? 0) + 1;
        $prefix = strtoupper(substr($course->code, 0, 2));
        Student::create([
            'enquiry_id' => $enquiry->id,
            'course_id' => $course->id,
            'batch_id' => $batch->id,
            'current_semester' => 1,
            'enrollment_no' => 'PIMR' . date('y') . $prefix . str_pad((string) $nextSeq, 3, '0', STR_PAD_LEFT),
            'barcode' => 'PIMR-' . $prefix . '-' . date('Y') . '-' . str_pad((string) $nextSeq, 3, '0', STR_PAD_LEFT),
            'name' => $enquiry->student_name,
            'phone' => $enquiry->phone,
            'email' => $enquiry->email,
            'stream_12th' => $enquiry->stream_12th,
            'admission_date' => now()->toDateString(),
            'status' => 'active',
        ]);

        $enquiry->update(['status' => 'admitted']);
        return back()->with('success', "{$enquiry->student_name} converted to Enrolled Student with Barcode ID.");
    }

    public function students(): View
    {
        $students = Student::with(['course', 'batch'])->latest()->get();
        $courses = Course::orderBy('name')->get();
        $batches = Batch::orderBy('batch_name')->get();
        return view('admin.students.index', compact('students', 'courses', 'batches'));
    }

    public function storeStudent(Request $request): RedirectResponse
    {
        $data = $this->validateStudent($request);

        $course = Course::findOrFail($data['course_id']);
        $nextSeq = (Student::max('id') ?? 0) + 1;
        $prefix = strtoupper(substr($course->code, 0, 2));
        $data['enrollment_no'] = 'PIMR' . date('y') . $prefix . str_pad((string) $nextSeq, 3, '0', STR_PAD_LEFT);
        $data['barcode'] = 'PIMR-' . $prefix . '-' . date('Y') . '-' . str_pad((string) $nextSeq, 3, '0', STR_PAD_LEFT);
        $data['status'] = 'active';

        Student::create($data);
        return back()->with('success', 'Student enrolled and Barcode ID generated.');
    }

    public function updateStudent(Request $request, Student $student): RedirectResponse
    {
        $student->update($this->validateStudent($request));
        return back()->with('success', "Student record {$student->name} updated.");
    }

    private function validateEnquiryAdmin(Request $request): array
    {
        return $request->validate([
            'student_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'course_id' => ['required', 'exists:courses,id'],
            'stream_12th' => ['nullable', 'in:PCB,PCM,PCMB,Other'],
            'percentage_12th' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'city' => ['nullable', 'string', 'max:100'],
            'source' => ['required', 'in:website,walk_in,phone,referral,camp'],
            'remarks' => ['nullable', 'string'],
        ]);
    }

    private function validateStudent(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'father_name' => ['nullable', 'string', 'max:255'],
            'course_id' => ['required', 'exists:courses,id'],
            'batch_id' => ['required', 'exists:batches,id'],
            'current_semester' => ['required', 'integer', 'min:1', 'max:8'],
            'university_roll_no' => ['nullable', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'stream_12th' => ['nullable', 'string', 'max:20'],
            'admission_date' => ['required', 'date'],
        ]);
    }

    public function idCard(Student $student): View
    {
        $student->load(['course', 'batch']);
        return view('admin.students.id-card', compact('student'));
    }

    public function destroyEnquiry(AdmissionEnquiry $enquiry): RedirectResponse
    {
        $name = $enquiry->student_name;
        $enquiry->delete();

        return back()->with('success', "Enquiry for {$name} deleted.");
    }

    public function destroyContactMessage(ContactMessage $contactMessage): RedirectResponse
    {
        $name = $contactMessage->name;
        $contactMessage->delete();

        return back()->with('success', "Contact message from {$name} deleted.");
    }

    public function destroyStudent(Student $student): RedirectResponse
    {
        $name = $student->name;
        $student->delete();

        return back()->with('success', "Student record {$name} deleted.");
    }
}
