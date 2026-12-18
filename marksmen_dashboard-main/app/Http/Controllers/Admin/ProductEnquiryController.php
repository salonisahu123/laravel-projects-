<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductEnquiryRequest;
use App\Models\ProductEnquiry;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProductEnquiryController extends Controller
{
    /**
     * Display product enquiries.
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
            'admin.product-enquiries.index',
            compact('enquiries')
        );
    }

    /**
     * Export enquiries to CSV / Excel.
     */
    public function export(Request $request): StreamedResponse
    {
        $query = $this->buildFilteredQuery($request);
        $fileName = 'product_enquiries_'.now()->format('Y-m-d_His').'.csv';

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
                'Customer Name',
                'Email',
                'Mobile Number',
                'Location',
                'Product / Portfolio',
                'Requirements',
                'Status',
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
                        $enquiry->project_location,
                        $enquiry->product_portfolio,
                        $enquiry->requirements ?: '',
                        ucfirst($enquiry->status),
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
        $query = ProductEnquiry::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('mobile_number', 'like', "%{$search}%")
                    ->orWhere('project_location', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('product_portfolio', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('product_portfolio')) {
            $query->where('product_portfolio', 'like', "%{$request->product_portfolio}%");
        }

        if ($request->filled('project_location')) {
            $query->where('project_location', 'like', "%{$request->project_location}%");
        }

        return $query;
    }

    /**
     * Show enquiry details.
     */
    public function show(ProductEnquiry $productEnquiry)
    {
        return view(
            'admin.product-enquiries.show',
            compact('productEnquiry')
        );
    }

    /**
     * Edit enquiry.
     */
    public function edit(ProductEnquiry $productEnquiry)
    {
        return view(
            'admin.product-enquiries.edit',
            compact('productEnquiry')
        );
    }

    /**
     * Update enquiry.
     */
    public function update(
        ProductEnquiryRequest $request,
        ProductEnquiry $productEnquiry
    ) {
        $productEnquiry->update(
            $request->validated()
        );

        return redirect()
            ->route('admin.product-enquiries.index')
            ->with(
                'success',
                'Product enquiry updated successfully.'
            );
    }

    /**
     * Delete enquiry.
     */
    public function destroy(ProductEnquiry $productEnquiry)
    {
        $productEnquiry->delete();

        return redirect()
            ->route('admin.product-enquiries.index')
            ->with(
                'success',
                'Product enquiry deleted successfully.'
            );
    }
}
