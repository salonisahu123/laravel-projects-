<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\JobCategory;
use App\Models\JobListing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobMarketplaceController extends Controller
{
    public function index(Request $request)
{
    
    $jobCategories = JobCategory::query()
        ->where('status', true)
        ->orderBy('name')
        ->get();

    $jobListings = JobListing::query()
        ->with([
            'category',
            'recruiter',
        ])

        ->when(
            Auth::guard('job_seeker')->check(),
            function ($query) {
                $query->withExists([
                    'appliedJobs as has_applied' =>
                        function ($applicationQuery) {
                            $applicationQuery->where(
                                'auth_id',
                                Auth::guard('job_seeker')->id()
                            );
                        },
                ]);
            }
        )

        ->whereIn('status', ['1', 1, 'approved', true])

        ->when(
            $request->filled('search'),
            function ($query) use ($request) {
                $search = trim(
                    $request->input('search')
                );

                $query->where(function ($subQuery) use ($search) {
                    $subQuery
                        ->where(
                            'job_title',
                            'like',
                            '%' . $search . '%'
                        )
                        ->orWhere(
                            'company_name',
                            'like',
                            '%' . $search . '%'
                        )
                        ->orWhere(
                            'location',
                            'like',
                            '%' . $search . '%'
                        )
                        ->orWhere(
                            'job_type',
                            'like',
                            '%' . $search . '%'
                        )
                        ->orWhere(
                            'salary_range',
                            'like',
                            '%' . $search . '%'
                        )
                        ->orWhere(
                            'experience_required',
                            'like',
                            '%' . $search . '%'
                        )
                        ->orWhere(
                            'skills',
                            'like',
                            '%' . $search . '%'
                        )
                        ->orWhere(
                            'job_description',
                            'like',
                            '%' . $search . '%'
                        )
                        ->orWhereHas(
                            'category',
                            function ($categoryQuery) use ($search) {
                                $categoryQuery->where(
                                    'name',
                                    'like',
                                    '%' . $search . '%'
                                );
                            }
                        )
                        ->orWhereHas(
                            'recruiter',
                            function ($recruiterQuery) use ($search) {
                                $recruiterQuery
                                    ->where(
                                        'company_name',
                                        'like',
                                        '%' . $search . '%'
                                    )
                                    ->orWhere(
                                        'first_name',
                                        'like',
                                        '%' . $search . '%'
                                    )
                                    ->orWhere(
                                        'last_name',
                                        'like',
                                        '%' . $search . '%'
                                    );
                            }
                        );
                });
            }
        )

        ->when(
            $request->filled('job_category_id'),
            function ($query) use ($request) {
                $query->where(
                    'job_category_id',
                    $request->input('job_category_id')
                );
            }
        )

        ->when(
            $request->filled('job_type'),
            function ($query) use ($request) {
                $query->where(
                    'job_type',
                    $request->input('job_type')
                );
            }
        )

        ->when(
            $request->filled('location'),
            function ($query) use ($request) {
                $query->where(
                    'location',
                    'like',
                    '%' . trim($request->input('location')) . '%'
                );
            }
        )

        ->latest()
        ->paginate(9)
        ->withQueryString();

    return view(
        'frontend.jobs.index',
        compact(
            'jobListings',
            'jobCategories'
        )
    );
}
}