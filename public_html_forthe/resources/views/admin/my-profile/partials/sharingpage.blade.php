
<link rel="stylesheet" href="{{ asset('admin/assets/css/my-profile/sharingpage.css') }}?v={{ time() }}">

@php
    $privacy = $jobSeeker->privacy_settings ?? [];
    $currentVisibility = $jobSeeker->visibility_mode ?? 'approval_required';
@endphp

<section class="sharing-page">

    <div class="sharing-container">

        <!--========================
            Header
        ========================-->

        <div class="sharing-header">

            <div class="sharing-left">

                <div class="sharing-breadcrumb">

                    <span class="dashboard-tab-link" data-target="overviewPage" style="cursor: pointer;">Candidate</span>

                    <i class="fa-solid fa-angle-right"></i>

                    <strong>Sharing</strong>

                </div>

                <span class="sharing-label">
                    PRIVACY &amp; SHARING
                </span>

                <h2>
                    You control every share
                </h2>

                <p>
                    Nothing reaches a hotel without your approval.
                </p>

            </div>

            <div class="sharing-right">

                <button type="button" class="preview-btn dashboard-tab-link" data-target="previewPage">

                    <i class="fa-regular fa-eye"></i>

                    Preview employer view

                </button>

            </div>

        </div>



        <!--========================
            Main Card
        ========================-->

        <div class="sharing-card">


            <!-- Search Mode -->

            <div class="sharing-top">

                <div>

                    <h3>
                        Confidential search mode
                    </h3>

                    <p>
                        Current employer protected; identity hidden until you approve.
                    </p>

                </div>

                <label class="switch">

                    <input type="checkbox" {{ ($jobSeeker->is_confidential ?? true) ? 'checked' : '' }}>

                    <span class="slider"></span>

                </label>

            </div>



            <hr>



            <!-- Hotels Can See -->

            <h5 class="section-title">

                What hotels can see

            </h5>



            <div class="toggle-row">

                <span>
                    Show full name (off = initials only)
                </span>

                <label class="switch">

                    <input type="checkbox" {{ ($privacy['show_full_name'] ?? false) ? 'checked' : '' }}>

                    <span class="slider"></span>

                </label>

            </div>



            <div class="toggle-row">

                <span>
                    Show phone / email before permission
                </span>

                <label class="switch">

                    <input type="checkbox" {{ ($privacy['show_contact'] ?? false) ? 'checked' : '' }}>

                    <span class="slider"></span>

                </label>

            </div>



            <div class="toggle-row">

                <span>
                    Show current employer
                </span>

                <label class="switch">

                    <input type="checkbox" {{ ($privacy['show_employer'] ?? false) ? 'checked' : '' }}>

                    <span class="slider"></span>

                </label>

            </div>



            <div class="toggle-row">

                <span>
                    Show salary expectation
                </span>

                <label class="switch">

                    <input type="checkbox" {{ ($privacy['show_salary'] ?? true) ? 'checked' : '' }}>

                    <span class="slider"></span>

                </label>

            </div>



            <div class="toggle-row">

                <span>
                    Show references before final stage
                </span>

                <label class="switch">

                    <input type="checkbox" {{ ($privacy['show_references'] ?? false) ? 'checked' : '' }}>

                    <span class="slider"></span>

                </label>

            </div>



            <hr>



            <!-- Visibility -->

            <h5 class="section-title">

                Visibility mode

            </h5>



            <label class="visibility-item {{ $currentVisibility == 'open_selected' ? 'active' : '' }}">

                <input type="radio" name="visibility" value="open_selected" {{ $currentVisibility == 'open_selected' ? 'checked' : '' }}>

                <span class="radio-circle"></span>

                <span class="visibility-text-inline">
                    Open to selected hotels — Shareable with hotels you approve.
                </span>

            </label>



            <label class="visibility-item {{ $currentVisibility == 'insight_only' ? 'active' : '' }}">

                <input type="radio" name="visibility" value="insight_only" {{ $currentVisibility == 'insight_only' ? 'checked' : '' }}>

                <span class="radio-circle"></span>

                <span class="visibility-text-inline">
                    Insight-reviewed only — Only the advisory desk sees your full profile.
                </span>

            </label>



            <label class="visibility-item {{ $currentVisibility == 'anonymous_summary' ? 'active' : '' }}">

                <input type="radio" name="visibility" value="anonymous_summary" {{ $currentVisibility == 'anonymous_summary' ? 'checked' : '' }}>

                <span class="radio-circle"></span>

                <span class="visibility-text-inline">
                    Anonymous profile preview — Hotels see an anonymised summary first.
                </span>

            </label>



            <label class="visibility-item {{ $currentVisibility == 'approval_required' ? 'active' : '' }}">

                <input
                    type="radio"
                    value="approval_required"
                    {{ $currentVisibility == 'approval_required' ? 'checked' : '' }}
                    name="visibility">

                <span class="radio-circle"></span>

                <span class="visibility-text-inline">
                    Share only after approval — Every share needs your explicit approval.
                </span>

            </label>



            <label class="visibility-item {{ $currentVisibility == 'fully_private' ? 'active' : '' }}">

                <input type="radio" name="visibility" value="fully_private" {{ $currentVisibility == 'fully_private' ? 'checked' : '' }}>

                <span class="radio-circle"></span>

                <span class="visibility-text-inline">
                    Fully private / not searchable — Hidden from all matching.
                </span>

            </label>


        </div>



        <!--========================
            Permission Requests
        ========================-->

        <div class="permission-card">

            <h3>

                Permission requests

                <span>

                    0 pending

                </span>

            </h3>

            <p>

                No pending requests.
                You'll be asked before any hotel sees your full profile.

            </p>

        </div>

    </div>

</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const visibilityItems = document.querySelectorAll('.sharing-page .visibility-item');
    visibilityItems.forEach(item => {
        item.addEventListener('click', function() {
            visibilityItems.forEach(i => i.classList.remove('active'));
            this.classList.add('active');
            const radio = this.querySelector('input[type="radio"]');
            if (radio) radio.checked = true;
        });
    });
});
</script>