<!-- ========================================= -->
<!-- BREADCRUMB -->
<!-- ========================================= -->

<div class="ht-breadcrumb">

    <span>Candidate</span>

    <i class="fa-solid fa-angle-right"></i>

    <strong>Overview</strong>

</div>


<!-- ========================================= -->
<!-- PAGE HEADER -->
<!-- ========================================= -->

<div class="overview-header">

    <div>

        <span class="section-label">
            Candidate Dashboard
        </span>

        <h1>
            {{ $jobSeeker->first_name ?? $user->name ?? 'Candidate' }}
            @if($jobSeeker->is_confidential ?? true)
                <span>• Confidential</span>
            @endif
        </h1>

        <p>
            {{ $jobSeeker->current_designation ?? 'Front Office Manager' }}
            <span>•</span>
            {{ $jobSeeker->experience ?? '5+ Years Experience' }}
        </p>

    </div>

    <a href="javascript:void(0)"
       class="edit-profile-btn dashboard-tab-link"
       data-target="profilePage">

        <i class="fa-solid fa-pen"></i>

        Edit Profile

    </a>

</div>


<!-- ========================================= -->
<!-- PROFILE COMPLETION -->
<!-- ========================================= -->

<div class="profile-progress-card dashboard-tab-link" data-target="profilePage" style="cursor: pointer;" title="Click to continue editing profile">

    <div class="progress-top">

        <span>Profile completion</span>

        <strong>{{ $jobSeeker->completion_percentage ?? 85 }}%</strong>

    </div>

    <div class="progress-bar">

        <div class="progress-fill" style="width: {{ $jobSeeker->completion_percentage ?? 85 }}%;"></div>

    </div>

    <div class="progress-note">

        <strong>Next best action:</strong>

        @if(($jobSeeker->completion_percentage ?? 0) < 100)
            Complete your profile steps and add key achievements to reach 100%.
        @else
            Your profile is complete! Ready for top hotel leadership matching.
        @endif

    </div>

</div>



<!-- ========================================= -->
<!-- STATS -->
<!-- ========================================= -->

<div class="dashboard-stats">


    <!-- CARD: SYSTEM PERSONALITY -->

    <div class="dashboard-card dashboard-tab-link" data-target="profilePage" style="cursor: pointer;" title="Edit System & Work Style">

        <div class="card-icon">

            <i class="fa-solid fa-layer-group"></i>

        </div>

        <small>

            SYSTEM

            <br>

            PERSONALITY

        </small>

        <h3>{{ $jobSeeker->personality_tag ?? 'System Improver' }}</h3>

        <p>

            + Luxury Experience

            <br>

            Curator

        </p>

    </div>



    <!-- CARD: ACHIEVEMENTS -->

    <div class="dashboard-card dashboard-tab-link" data-target="achievementPage" style="cursor: pointer;" title="View & Add Achievements">

        <div class="card-icon">

            <i class="fa-solid fa-award"></i>

        </div>

        <small>

            ACHIEVEMENTS

        </small>

        <h2>{{ $achievements->count() }}</h2>

        <p>

            {{ $achievements->where('is_measurable', true)->count() }} measurable

        </p>

    </div>



    <!-- CARD: CONFIDENTIAL SEARCH -->

    <div class="dashboard-card dashboard-tab-link" data-target="sharingPage" style="cursor: pointer;" title="Manage Privacy & Sharing">

        <div class="card-icon">

            <i class="fa-solid fa-lock"></i>

        </div>

        <small>

            CONFIDENTIAL

            <br>

            SEARCH

        </small>

        <h2>{{ ($jobSeeker->is_confidential ?? true) ? 'ON' : 'OFF' }}</h2>

        <p>

            {{ ($jobSeeker->is_confidential ?? true) ? 'Identity Protected' : 'Public Profile' }}

        </p>

    </div>



    <!-- CARD: STATUS -->

    <div class="dashboard-card dashboard-tab-link" data-target="opportunityPage" style="cursor: pointer;" title="View Opportunities Matching">

        <div class="card-icon">

            <i class="fa-solid fa-circle-check"></i>

        </div>

        <small>

            STATUS

        </small>

        <h3>{{ ($jobSeeker->completion_percentage ?? 0) >= 80 ? 'Completed' : 'In Progress' }}</h3>

        <p>

            Ready For Matching

        </p>

    </div>


</div>



<!-- ========================================= -->
<!-- ACTION BUTTONS -->
<!-- ========================================= -->

<div class="overview-actions">

    <a href="{{ route('my-profile.show') }}" class="primary-action text-decoration-none" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px;">

        <i class="fa-solid fa-address-card"></i>

        View Profile Details

    </a>

    <button type="button" class="secondary-action dashboard-tab-link" data-target="previewPage">

        <i class="fa-solid fa-eye"></i>

        Preview what hotels see

    </button>

    <button class="secondary-action dashboard-tab-link"
            data-target="achievementPage">

        Achievements

    </button>

    <button class="secondary-action dashboard-tab-link"
            data-target="sharingPage">

        Privacy & Sharing

    </button>

    <button class="secondary-action dashboard-tab-link"
            data-target="opportunityPage">

        Opportunity Fit

    </button>

</div>



<!-- ========================================= -->
<!-- QUICK INSIGHTS -->
<!-- ========================================= -->

<div class="overview-grid">


    <!-- LEFT -->

    <div class="overview-box">

        <div class="box-title">

            <i class="fa-solid fa-chart-line"></i>

            Profile Strength

        </div>

        <ul>

            <li>

                <i class="fa-solid fa-circle-check"></i>

                Leadership profile completed

            </li>

            <li>

                <i class="fa-solid fa-circle-check"></i>

                Identity protected

            </li>

            <li>

                <i class="fa-solid fa-circle-check"></i>

                Hotel-ready profile

            </li>

            <li>

                <i class="fa-solid fa-circle-check"></i>

                Premium visibility enabled

            </li>

        </ul>

    </div>



    <!-- RIGHT -->

    <div class="overview-box">

        <div class="box-title">

            <i class="fa-solid fa-bolt"></i>

            Next Recommendations

        </div>

        <ul>

            <li>

                Add measurable achievements.

            </li>

            <li>

                Upload leadership certifications.

            </li>

            <li>

                Complete preferences section.

            </li>

            <li>

                Enable recruiter sharing.

            </li>

        </ul>

    </div>


</div>