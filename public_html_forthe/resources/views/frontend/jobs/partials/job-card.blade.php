@php
    $categoryName = $jobListing->category?->name
        ?? 'Hospitality Job';

    $recruiterName = trim(
        ($jobListing->recruiter?->first_name ?? '') . ' ' .
        ($jobListing->recruiter?->last_name ?? '')
    );

    $companyName = $jobListing->company_name
        ?: $jobListing->recruiter?->company_name
        ?: 'Hospitality Employer';

    $description = trim(
        strip_tags($jobListing->job_description ?? '')
    );

    $skills = collect(
        preg_split(
            '/[,|\n]+/',
            (string) $jobListing->skills
        )
    )
        ->map(fn ($skill) => trim($skill))
        ->filter()
        ->values();

    $deadlineText = null;
    $isExpired = false;

    if ($jobListing->application_deadline) {
        $deadline = \Illuminate\Support\Carbon::parse(
            $jobListing->application_deadline
        );

        $deadlineText = $deadline->format('d M Y');
        $isExpired = $deadline->isPast();
    }

    $hiringStatus = $isExpired
        ? 'Applications Closed'
        : 'Hiring Now';

    $buttonText = $isExpired
        ? 'Applications Closed'
        : 'Apply Now';
@endphp

<article class="opportunity-card job-opportunity-card">

    <div class="card-top">

        <div class="top-content">

            <span class="category">
                {{ $categoryName }}
            </span>

            <h3 class="card-title">
                {{ $jobListing->job_title }}
            </h3>

            @if($jobListing->location)

                <div class="location">

                    <i class="fa-solid fa-location-dot"></i>

                    <span>
                        {{ $jobListing->location }}
                    </span>

                </div>

            @endif

        </div>

    </div>

    <div class="card-body">

        <p class="description">

            @if($description)

                {{ \Illuminate\Support\Str::limit($description, 95) }}

            @else

                Hospitality career opportunity available with an active employer.

            @endif

        </p>

        @if($skills->isNotEmpty() || $companyName)

            <div class="verification-row">

                @if($skills->isNotEmpty())

                    <span class="badge badge-neutral">

                        <i class="fa-solid fa-list-check"></i>

                        Skills:
                        {{ $skills->take(4)->implode(', ') }}

                    </span>

                @endif

                @if($companyName)

                    <span class="badge badge-gold">

                        <i class="fa-solid fa-building"></i>

                        {{ $companyName }}

                    </span>

                @endif

            </div>

        @endif

        @if(
            $jobListing->salary_range ||
            $jobListing->job_type ||
            $jobListing->experience_required
        )

            <div class="feature-row">

                @if($jobListing->salary_range)

                    <span class="badge badge-neutral">

                        <i class="fa-solid fa-indian-rupee-sign"></i>

                        {{ $jobListing->salary_range }}

                    </span>

                @endif

                @if($jobListing->job_type)

                    <span class="badge badge-neutral">

                        <i class="fa-solid fa-briefcase"></i>

                        {{ $jobListing->job_type }}

                    </span>

                @endif

                @if($jobListing->experience_required)

                    <span class="badge badge-neutral">

                        <i class="fa-solid fa-user-tie"></i>

                        {{ $jobListing->experience_required }}

                    </span>

                @endif

            </div>

        @endif

        <div class="access-info">

            @if($deadlineText)

                <span class="badge badge-neutral">

                    <i class="fa-regular fa-calendar"></i>

                    Apply Before: {{ $deadlineText }}

                </span>

            @endif

            <span class="badge badge-neutral">
                {{ $categoryName }}
            </span>

            @if($recruiterName)

                <span class="badge badge-neutral">

                    <i class="fa-solid fa-user-tie"></i>

                    Recruiter: {{ $recruiterName }}

                </span>

            @endif

        </div>

        <div class="card-divider"></div>

        <div class="card-footer">

            <span class="decision-score">
                {{ $hiringStatus }}
            </span>

            @if(!$isExpired)

                <span class="badge badge-sale">
                    Active Job
                </span>

            @else

                <span class="badge badge-neutral">
                    Closed
                </span>

            @endif

        </div>

@if($isExpired)

    <span class="card-button job-button-disabled">
        Applications Closed
        <i class="fa-solid fa-lock"></i>
    </span>

@elseif(Auth::guard('job_seeker')->check() && $jobListing->has_applied)

    <span class="card-button job-button-disabled">
        Applied
        <i class="fa-solid fa-check"></i>
    </span>

@elseif(Auth::guard('job_seeker')->check())

    <form method="POST"
          action="{{ route('frontend.jobs.apply', $jobListing) }}">

        @csrf

        <button type="submit" class="card-button">
            Apply Now
            <i class="fa-solid fa-arrow-right"></i>
        </button>

    </form>

@else

    <a href="{{ route('job-seeker.login') }}"
       class="card-button">
        Login to Apply
        <i class="fa-solid fa-arrow-right"></i>
    </a>

@endif

    </div>

</article>