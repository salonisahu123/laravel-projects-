<?php

namespace App\Http\Controllers;

use App\Models\AdmissionEnquiry;
use App\Models\Course;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EnquiryController extends Controller
{
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'student_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'course_name' => ['required', 'string', 'max:120'],
            'stream' => ['nullable', 'string', 'max:255'],
        ]);

        $course = Course::where('short_name', 'like', '%' . $validated['course_name'] . '%')
            ->orWhere('name', 'like', '%' . $validated['course_name'] . '%')
            ->first();

        $streamText = trim((string) ($validated['stream'] ?? ''));
        $detectedStream = null;
        foreach (['PCMB', 'PCB', 'PCM'] as $candidate) {
            if (stripos($streamText, $candidate) !== false) {
                $detectedStream = $candidate;
                break;
            }
        }

        $enquiry = AdmissionEnquiry::create([
            'enquiry_no' => 'ENQ-' . date('Y') . '-' . str_pad((string) ((AdmissionEnquiry::max('id') ?? 0) + 1), 4, '0', STR_PAD_LEFT),
            'student_name' => $validated['student_name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'] ?? null,
            'course_id' => $course?->id,
            'course_name' => $validated['course_name'],
            'stream_12th' => $detectedStream,
            'remarks' => $streamText !== '' ? $streamText : null,
            'source' => 'website',
            'status' => 'new',
        ]);

        NotificationService::push(
            'enquiry',
            "New Lead: {$enquiry->student_name}",
            "{$enquiry->course_name} • {$enquiry->phone}",
            route('admin.enquiries.index'),
            'primary',
            'New Lead',
            "enquiry:{$enquiry->id}"
        );

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'enquiry_no' => $enquiry->enquiry_no,
                'message' => "Thank you, {$enquiry->student_name}! Your enquiry ({$enquiry->enquiry_no}) has been received.",
            ]);
        }

        return back()->with('success', "Thank you! Enquiry {$enquiry->enquiry_no} submitted.");
    }

    public function updateStatus(Request $request, AdmissionEnquiry $enquiry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:new,follow_up,docs_pending,eligible,admitted,closed'],
            'remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        $enquiry->update($validated);

        return back()->with('success', "Enquiry {$enquiry->enquiry_no} status updated.");
    }
}
