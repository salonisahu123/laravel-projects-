@extends('frontend.layouts.app')

@section('title', 'Hospitality Jobs | INSIGHT by HARSH')

@push('css')

    <link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
      
    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&family=Cormorant+Garamond:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link rel="stylesheet"
          href="{{ asset('frontend/css/jobs.css') }}?v={{ time() }}">
@endpush

@section('content')

    @include('frontend.jobs.partials.hero')

    @include('frontend.jobs.partials.filters')

    <section class="opportunities-section">

        <div class="main-container">

            <div class="section-header">

                <div class="section-heading">

                    <span class="section-label">
                        Featured Jobs
                    </span>

                    <h2>
                        Premium Hospitality Career Opportunities
                    </h2>

                    <p>
                        Browse verified hotel, resort, restaurant and hospitality
                        management opportunities.
                    </p>

                </div>

                <div class="results-count">
                    Showing
                    <strong>
                        {{ $jobListings->total() }}
                        {{ \Illuminate\Support\Str::plural('job', $jobListings->total()) }}
                    </strong>
                </div>

            </div>

            @if($jobListings->count())

                <div class="opportunities-grid">

                    @foreach($jobListings as $jobListing)

                        @include(
                            'frontend.jobs.partials.job-card',
                            ['jobListing' => $jobListing]
                        )

                    @endforeach

                </div>

                @if($jobListings->hasPages())

                    <div class="marketplace-pagination">
                        {{ $jobListings->links() }}
                    </div>

                @endif

            @else

                <div class="empty-state">

                    <div class="empty-state-icon">
                        <i class="fa-solid fa-briefcase"></i>
                    </div>

                    <h3>
                        No jobs found
                    </h3>

                    <p>
                        No hospitality jobs match your current search or filters.
                    </p>

                    <a href="{{ route('frontend.job.marketplace') }}"
                       class="filter-button">

                        <i class="fa-solid fa-rotate-left"></i>

                        View All Jobs

                    </a>

                </div>

            @endif

        </div>

    </section>

@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    @if(session('success'))
        toastr.success(
            @json(session('success')),
            'Success',
            {
                closeButton: true,
                progressBar: true,
                timeOut: 3000,
                positionClass: 'toast-top-right'
            }
        );
    @endif
});
</script>
@endpush
