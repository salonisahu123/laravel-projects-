@extends('admin.layouts.app')

@section('title', 'My Profile Details')

@push('css')
<link rel="stylesheet" href="{{ asset('admin/assets/css/property-listing-show.css') }}?v={{ time() }}">
<style>
    /* Compact layout to reduce vertical scrolling */
    .property-section {
        margin-bottom: 12px;
        padding: 16px 20px;
    }
    .property-section-heading {
        margin-bottom: 10px;
        padding-bottom: 8px;
    }
    .property-section-heading h5 {
        font-size: 16px;
    }
    .property-detail-box {
        min-height: auto;
        margin-bottom: 0;
        padding: 10px 14px;
    }
    .property-detail-label {
        margin-bottom: 4px;
        font-size: 10px;
    }
    .property-detail-value {
        font-size: 13px;
        line-height: 1.3;
    }
    .property-price-value {
        font-size: 14px !important;
        margin-bottom: 2px;
    }
    .property-show-body .row > [class*="col-"] {
        margin-bottom: 12px;
    }
    .property-show-header {
        margin-bottom: 16px;
        padding: 14px 20px;
    }
    .candidate-show-avatar {
        width: 120px !important;
        height: 120px !important;
    }
    .tag-badge {
        padding: 4px 10px;
        font-size: 11px;
        margin: 2px;
    }
</style>
@endpush

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'My Profile Details',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('dashboard')],
        ['name' => 'My Profile', 'url' => route('my-profile.index')],
        ['name' => 'View Profile']
    ]
])

@php
    $fullName = $jobSeeker->first_name ?? $user->name ?? 'Candidate';
    $nameParts = explode(' ', trim($fullName));
    $initials = '';
    foreach($nameParts as $part) {
        if (!empty($part)) $initials .= strtoupper($part[0]) . '.';
    }
    if (empty($initials)) $initials = 'C.';

    $careerMetrics = $jobSeeker->career_metrics ?? [];
    $workstyleScores = $jobSeeker->workstyle_scores ?? [];
    $privacy = $jobSeeker->privacy_settings ?? [];
@endphp

<div class="content-wrapper property-show-wrapper">

    <div class="card property-show-card">

        {{-- Page Header --}}
        <div class="property-show-header">
            <div>
                <h4 class="property-show-header-title">
                    {{ $fullName }} — Candidate Profile
                </h4>
                <p class="property-show-header-text">
                    Complete hospitality leadership profile, assessment metrics, preferences and confidential visibility status.
                </p>
            </div>

            <div class="property-show-actions">
                <a href="{{ route('my-profile.index', ['tab' => 'profilePage', 'step' => 1]) }}" class="btn btn-primary property-action-btn">
                    <i class="fa fa-edit me-1"></i>
                    Edit Profile
                </a>
                <a href="{{ route('my-profile.index', ['tab' => 'overviewPage']) }}" class="btn btn-light border property-action-btn">
                    <i class="fa fa-arrow-left me-1"></i>
                    Back to Dashboard
                </a>
            </div>
        </div>

        <div class="property-show-body">

            {{-- 1. Main Profile Summary Section --}}
            <div class="property-section">
                <div class="row align-items-start">
                    <div class="col-lg-2 col-md-3 mb-4 mb-lg-0 text-center text-lg-start">
                        @if(!empty($jobSeeker->profile_image))
                            <div class="candidate-show-avatar" style="width: 120px !important; height: 120px !important; border-radius: 50%; margin: 0 auto; background: url('{{ asset($jobSeeker->profile_image) }}') center/cover no-repeat; border: 4px solid #fff; box-shadow: 0 8px 20px rgba(18, 61, 48, 0.15);">
                                <!-- Only the image is shown -->
                            </div>
                        @else
                            <div class="candidate-show-avatar" style="width: 150px; height: 150px; border-radius: 50%; margin: 0 auto; display: flex; align-items: center; justify-content: center;">
                                <span class="avatar-initials" style="font-size: 42px;">{{ $initials }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="col-lg-10 col-md-9">
                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
                            <h2 class="property-summary-title mb-0">
                                {{ $fullName }}
                            </h2>
                            <div>
                                @if(($jobSeeker->completion_percentage ?? 0) >= 80)
                                    <span class="property-badge badge-success">
                                        <i class="fa fa-check-circle"></i> Profile {{ $jobSeeker->completion_percentage ?? 85 }}% Completed
                                    </span>
                                @else
                                    <span class="property-badge badge-neutral">
                                        Profile {{ $jobSeeker->completion_percentage ?? 14 }}% In Progress
                                    </span>
                                @endif

                                @if($jobSeeker->is_confidential ?? true)
                                    <span class="property-badge badge-success ms-1">
                                        <i class="fa fa-lock"></i> Confidential Search ON
                                    </span>
                                @else
                                    <span class="property-badge badge-neutral ms-1">
                                        Public Search
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-3 mb-4 mt-3">
                            @if(!empty($jobSeeker->current_designation))
                                <div class="d-flex align-items-center gap-2 px-3 py-2 rounded-3" style="background: #f4f6f5; border: 1px solid #d2ddd9; color: #123d30; font-weight: 600; font-size: 14px;">
                                    <i class="fa-solid fa-user-tie" style="color: #6c887e;"></i>
                                    {{ $jobSeeker->current_designation }}
                                </div>
                            @endif

                            @if(!empty($jobSeeker->department))
                                <div class="d-flex align-items-center gap-2 px-3 py-2 rounded-3" style="background: #f4f6f5; border: 1px solid #d2ddd9; color: #123d30; font-weight: 600; font-size: 14px;">
                                    <i class="fa-solid fa-sitemap" style="color: #6c887e;"></i>
                                    {{ $jobSeeker->department }}
                                </div>
                            @endif

                            @if(!empty($jobSeeker->experience))
                                <div class="d-flex align-items-center gap-2 px-3 py-2 rounded-3" style="background: #f4f6f5; border: 1px solid #d2ddd9; color: #123d30; font-weight: 600; font-size: 14px;">
                                    <i class="fa-solid fa-business-time" style="color: #6c887e;"></i>
                                    {{ $jobSeeker->experience }}
                                </div>
                            @endif
                        </div>

                        <div class="property-summary-subtitle mb-4">
                            @if(!empty($jobSeeker->current_city) || !empty($jobSeeker->preferred_location))
                                {{ $jobSeeker->current_city ?? $jobSeeker->preferred_location }}
                            @endif
                        </div>

                        <div class="row">
                            @if(!empty($user->email) || !empty($jobSeeker->email))
                            <div class="col-md-4 mb-3">
                                <div class="property-detail-box">
                                    <span class="property-detail-label">Email Address</span>
                                    <div class="property-detail-value">{{ $user->email ?? $jobSeeker->email }}</div>
                                </div>
                            </div>
                            @endif

                            @if(!empty($user->phone))
                            <div class="col-md-4 mb-3">
                                <div class="property-detail-box">
                                    <span class="property-detail-label">Phone Number</span>
                                    <div class="property-detail-value">{{ $user->phone }}</div>
                                </div>
                            </div>
                            @endif

                            @if(!empty($jobSeeker->preferred_location))
                            <div class="col-md-4 mb-3">
                                <div class="property-detail-box">
                                    <span class="property-detail-label">Preferred Location</span>
                                    <div class="property-detail-value">{{ $jobSeeker->preferred_location }}</div>
                                </div>
                            </div>
                            @endif

                            @if(!empty($jobSeeker->compensation_expectation))
                            <div class="col-md-4 mb-3">
                                <div class="property-detail-box">
                                    <span class="property-detail-label">Compensation Expectation</span>
                                    <div class="property-price-value" style="font-size: 16px;">{{ $jobSeeker->compensation_expectation }}</div>
                                </div>
                            </div>
                            @endif

                            @if(!empty($jobSeeker->notice_period))
                            <div class="col-md-4 mb-3">
                                <div class="property-detail-box">
                                    <span class="property-detail-label">Notice Period</span>
                                    <div class="property-detail-value">{{ $jobSeeker->notice_period }}</div>
                                </div>
                            </div>
                            @endif

                            @if(!empty($jobSeeker->personality_tag))
                            <div class="col-md-4 mb-3">
                                <div class="property-detail-box">
                                    <span class="property-detail-label">System Personality</span>
                                    <div class="property-detail-value">{{ $jobSeeker->personality_tag }}</div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- 2. Career Scope & Highlights Section --}}
            <div class="property-section">
                <div class="property-section-heading">
                    <h5>Career Scope & Experience</h5>
                    <p>Operational background, scale of management and property metrics.</p>
                </div>

                <div class="row">
                    @if(!empty($careerMetrics['largest_property']) || !empty($jobSeeker->property_sizes[0]))
                    <div class="col-md-3 mb-3">
                        <div class="property-detail-box">
                            <span class="property-detail-label">Largest Property</span>
                            <div class="property-detail-value">{{ $careerMetrics['largest_property'] ?? $jobSeeker->property_sizes[0] }}</div>
                        </div>
                    </div>
                    @endif

                    @if(!empty($careerMetrics['largest_team']))
                    <div class="col-md-3 mb-3">
                        <div class="property-detail-box">
                            <span class="property-detail-label">Largest Team Managed</span>
                            <div class="property-detail-value">{{ $careerMetrics['largest_team'] }}</div>
                        </div>
                    </div>
                    @endif

                    @if(!empty($careerMetrics['revenue_responsibility']))
                    <div class="col-md-3 mb-3">
                        <div class="property-detail-box">
                            <span class="property-detail-label">Revenue / Budget</span>
                            <div class="property-detail-value">{{ $careerMetrics['revenue_responsibility'] }}</div>
                        </div>
                    </div>
                    @endif

                    @if(!empty($careerMetrics['owner_exposure']))
                    <div class="col-md-3 mb-3">
                        <div class="property-detail-box">
                            <span class="property-detail-label">Owner Exposure</span>
                            <div class="property-detail-value">{{ $careerMetrics['owner_exposure'] }}</div>
                        </div>
                    </div>
                    @endif

                    @if(!empty($jobSeeker->property_types))
                    <div class="col-md-6 mt-2">
                        <span class="property-detail-label d-block mb-2">Property Types Handled</span>
                        <div>
                            @php
                                $propList = (array)$jobSeeker->property_types;
                            @endphp
                            @forelse($propList as $pt)
                                <span class="tag-badge"><i class="fa fa-hotel"></i> {{ $pt }}</span>
                            @empty
                            @endforelse
                        </div>
                    </div>
                    @endif

                    @if(!empty($jobSeeker->scope_highlights))
                        <div class="col-md-6 mt-3">
                            <span class="property-detail-label d-block mb-2">Operational Highlights</span>
                            <div>
                                @foreach((array)$jobSeeker->scope_highlights as $sh)
                                    <span class="tag-badge tag-badge-neutral"><i class="fa fa-check"></i> {{ $sh }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- 3. Work Style Assessment & Scores Section --}}
            <div class="property-section">
                <div class="property-section-heading">
                    <h5>Work Style & Operational Assessment</h5>
                    <p>Leadership calibration across 12 core hotel operational dimensions.</p>
                </div>

                @php
                    $sliderLabels = [
                        'structure_preference' => 'Structure & Process Orientation',
                        'speed_vs_process' => 'Speed vs Methodical Execution',
                        'crisis_tolerance' => 'High-Pressure Crisis Tolerance',
                        'cost_sensitivity' => 'Cost & Margin Sensitivity',
                        'team_empathy' => 'Team Culture & Mentorship',
                        'local_adaptability' => 'Local Adaptability & Remote Readiness',
                        'owner_interaction_comfort' => 'Owner Interaction Comfort',
                        'autonomy_comfort' => 'Autonomy & Independent Decision Making',
                        'guest_obsession' => 'Guest Experience & Recovery Obsession',
                        'commercial_pressure_comfort' => 'Commercial & Target Comfort',
                        'reporting_maturity' => 'Structured MIS & Reporting Maturity',
                        'remote_location_comfort' => 'Destination & Remote Location Comfort',
                    ];
                @endphp

                @if(!empty($workstyleScores))
                <div class="row">
                    @foreach($sliderLabels as $sKey => $sLabel)
                        @if(isset($workstyleScores[$sKey]))
                            @php
                                $val = $workstyleScores[$sKey];
                            @endphp
                            <div class="col-md-4 mb-3">
                                <div class="property-detail-box p-3">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="property-detail-label mb-0">{{ $sLabel }}</span>
                                        <strong>{{ $val }}%</strong>
                                    </div>
                                    <div class="score-progress-bar">
                                        <div class="score-progress-fill" style="width: {{ $val }}%;"></div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
                @else
                <p class="text-muted mb-0">Operational assessment not completed.</p>
                @endif
            </div>

            {{-- 4. Preferences & Career Growth Target Section --}}
            <div class="property-section">
                <div class="property-section-heading">
                    <h5>Preferences, Culture & Next Growth Role</h5>
                    <p>Target career role, ideal property environment, motivators and non-negotiables.</p>
                </div>

                <div class="row">
                    @if(!empty($jobSeeker->growth_role_next))
                    <div class="col-md-6 mb-3">
                        <div class="property-detail-box">
                            <span class="property-detail-label">Role You Want Next</span>
                            <div class="property-detail-value" style="font-weight: 700; color: #123d30;">
                                {{ $jobSeeker->growth_role_next }}
                            </div>
                        </div>
                    </div>
                    @endif

                    @if(!empty($jobSeeker->growth_property_target))
                    <div class="col-md-6 mb-3">
                        <div class="property-detail-box">
                            <span class="property-detail-label">Target Property Environment</span>
                            <div class="property-detail-value">
                                {{ $jobSeeker->growth_property_target }}
                            </div>
                        </div>
                    </div>
                    @endif

                    @if(!empty($jobSeeker->preferred_hotel_types))
                    <div class="col-md-6 mt-2 mb-3">
                        <span class="property-detail-label d-block mb-2">Preferred Hotel Types to Grow With</span>
                        <div>
                            @php
                                $prefHotelTypes = (array)$jobSeeker->preferred_hotel_types;
                            @endphp
                            @forelse($prefHotelTypes as $pht)
                                <span class="tag-badge"><i class="fa fa-star"></i> {{ $pht }}</span>
                            @empty
                            @endforelse
                        </div>
                    </div>
                    @endif

                    @if(!empty($jobSeeker->what_brings_best))
                    <div class="col-md-6 mb-3">
                        <span class="property-detail-label d-block mb-2">What Brings Out Your Best</span>
                        <div>
                            @php
                                $bringsBest = (array)$jobSeeker->what_brings_best;
                            @endphp
                            @forelse($bringsBest as $bb)
                                <span class="tag-badge"><i class="fa fa-thumbs-up"></i> {{ $bb }}</span>
                            @empty
                            @endforelse
                        </div>
                    </div>
                    @endif

                    @if(!empty($jobSeeker->what_drains_you))
                    <div class="col-md-6 mb-3">
                        <span class="property-detail-label d-block mb-2">What Drains You</span>
                        <div>
                            @php
                                $drains = (array)$jobSeeker->what_drains_you;
                            @endphp
                            @forelse($drains as $dr)
                                <span class="tag-badge tag-badge-danger"><i class="fa fa-ban"></i> {{ $dr }}</span>
                            @empty
                            @endforelse
                        </div>
                    </div>
                    @endif

                    @if(!empty($jobSeeker->non_negotiables))
                    <div class="col-md-6 mb-3">
                        <span class="property-detail-label d-block mb-2">Non-Negotiables</span>
                        <div>
                            @php
                                $nonNeg = (array)$jobSeeker->non_negotiables;
                            @endphp
                            @forelse($nonNeg as $nn)
                                <span class="tag-badge tag-badge-neutral"><i class="fa fa-shield"></i> {{ $nn }}</span>
                            @empty
                            @endforelse
                        </div>
                    </div>
                    @endif

                    @if(!empty($jobSeeker->notes))
                        <div class="col-12 mt-2">
                            <div class="property-detail-box p-3" style="background: #faf8f5;">
                                <span class="property-detail-label">Notes for Potential Employers</span>
                                <p class="mb-0 text-dark">{{ $jobSeeker->notes }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- 5. Achievements Section --}}
            <div class="property-section">
                <div class="property-section-heading">
                    <div class="property-heading-flex">
                        <div>
                            <h5>Key Achievements & Track Record</h5>
                            <p>Documented achievements and measurable career impacts.</p>
                        </div>
                        <span class="property-badge badge-neutral">
                            {{ $achievements->count() }} Documented ({{ $achievements->where('is_measurable', true)->count() }} Measurable)
                        </span>
                    </div>
                </div>

                @if($achievements->count() > 0)
                    <div class="row">
                        @foreach($achievements as $ach)
                            <div class="col-md-6 mb-3">
                                <div class="property-detail-box p-3 h-100 border">
                                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                        <h6 class="mb-0 font-weight-bold text-dark">{{ $ach->title }}</h6>
                                        @if($ach->metric_value)
                                            <span class="property-badge badge-success">{{ $ach->metric_value }}</span>
                                        @endif
                                    </div>
                                    <small class="text-muted d-block mb-2">
                                        <i class="fa fa-building me-1"></i> {{ $ach->property_type }} · <i class="fa fa-folder me-1"></i> {{ $ach->area }}
                                    </small>
                                    @if($ach->context)
                                        <p class="small mb-1"><strong>Context:</strong> {{ $ach->context }}</p>
                                    @endif
                                    @if($ach->action_taken)
                                        <p class="small mb-0"><strong>Action:</strong> {{ $ach->action_taken }}</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted mb-0">No achievements documented yet. You can add key measurable milestones from the Achievements tab.</p>
                @endif
            </div>

            {{-- 6. Privacy & Sharing Settings Section --}}
            <div class="property-section">
                <div class="property-section-heading">
                    <h5>Privacy, Anonymity & Sharing Controls</h5>
                    <p>Current visibility rules and recruiter access settings.</p>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <div class="property-detail-box">
                            <span class="property-detail-label">Visibility Mode</span>
                            <div class="property-detail-value text-capitalize">
                                {{ str_replace('_', ' ', $jobSeeker->visibility_mode ?? 'approval_required') }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <div class="property-detail-box">
                            <span class="property-detail-label">Full Name Visibility</span>
                            <div>
                                @if($privacy['show_full_name'] ?? false)
                                    <span class="tag-badge">Visible</span>
                                @else
                                    <span class="tag-badge tag-badge-neutral">Hidden (Initials Only)</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <div class="property-detail-box">
                            <span class="property-detail-label">Contact Details</span>
                            <div>
                                @if($privacy['show_contact'] ?? false)
                                    <span class="tag-badge">Direct Access</span>
                                @else
                                    <span class="tag-badge tag-badge-neutral">Requires Your Approval</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>

</div>

@endsection
