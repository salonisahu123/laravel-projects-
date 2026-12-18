<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactEnquiryRequest;
use App\Models\ContactEnquiry;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ContactEnquiryController extends Controller
{
    /**
     * Display contact enquiries.
     */
    public function index(Request $request)
    {
        $query = $this->buildFilteredQuery($request);

        /*
        |--------------------------------------------------------------------------
        | Pagination
        |--------------------------------------------------------------------------
        */
        $enquiries = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'admin.contact-enquiries.index',
            compact('enquiries')
        );
    }

    /**
     * Export contact enquiries to CSV / Excel.
     */
    public function export(Request $request): StreamedResponse
    {
        $query = $this->buildFilteredQuery($request);
        $fileName = 'contact_enquiries_'.now()->format('Y-m-d_His').'.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM so Microsoft Excel reads the file with proper UTF-8 character encoding
            fwrite($handle, "\xEF\xBB\xBF");

            // CSV Header Row
            fputcsv($handle, [
                '#',
                'Name',
                'Email',
                'Mobile Number',
                'Location',
                'Product Enquiry',
                'Message',
                'Date',
            ], ',', '"', '\\');

            $index = 1;
            $query->latest()->chunk(200, function ($enquiries) use ($handle, &$index) {
                foreach ($enquiries as $enquiry) {
                    fputcsv($handle, [
                        $index++,
                        $enquiry->name,
                        $enquiry->email ?: 'N/A',
                        $enquiry->mobile_number,
                        $enquiry->location,
                        $enquiry->product_enquiry ?: 'N/A',
                        $enquiry->message ?: '',
                        $enquiry->created_at ? $enquiry->created_at->format('d M Y, h:i A') : '',
                    ], ',', '"', '\\');
                }
            });

            fclose($handle);
        }, $fileName, $headers);
    }

    /**
     * Build filtered query based on request parameters.
     */
    protected function buildFilteredQuery(Request $request)
    {
        $query = ContactEnquiry::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('mobile_number', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('product_enquiry', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%");
            });
        }

        if ($request->filled('location')) {
            $query->where('location', 'like', "%{$request->location}%");
        }

        if ($request->filled('product_enquiry')) {
            $query->where('product_enquiry', 'like', "%{$request->product_enquiry}%");
        }

        if ($request->filled('email')) {
            $query->where('email', 'like', "%{$request->email}%");
        }

        return $query;
    }

    /**
     * Display enquiry details.
     */
    public function show(ContactEnquiry $contactEnquiry)
    {
        return view(
            'admin.contact-enquiries.show',
            compact('contactEnquiry')
        );
    }

    /**
     * Show edit form.
     */
    public function edit(ContactEnquiry $contactEnquiry)
    {
        return view(
            'admin.contact-enquiries.edit',
            compact('contactEnquiry')
        );
    }

    /**
     * Update enquiry.
     */
    public function update(
        ContactEnquiryRequest $request,
        ContactEnquiry $contactEnquiry
    ) {
        $contactEnquiry->update(
            $request->validated()
        );

        return redirect()
            ->route('admin.contact-enquiries.index')
            ->with(
                'success',
                'Contact enquiry updated successfully.'
            );
    }

    /**
     * Delete enquiry.
     */
    public function destroy(ContactEnquiry $contactEnquiry)
    {
        $contactEnquiry->delete();

        return redirect()
            ->route('admin.contact-enquiries.index')
            ->with(
                'success',
                'Contact enquiry deleted successfully.'
            );
    }
}
