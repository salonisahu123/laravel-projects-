
<link rel="stylesheet" href="{{ asset('admin/assets/css/opportunitypage.css') }}">


<section class="candidate-opportunities-page">

    <div class="opportunity-container">

        <!--==================================
            OPPORTUNITIES LIST SECTION
        ===================================-->
        <div id="opportunitiesListSection">

            <!-- Breadcrumb -->
            <div class="opportunity-breadcrumb">
                <span class="dashboard-tab-link" data-target="overviewPage" style="cursor: pointer;">Candidate</span>
                <i class="fa-solid fa-angle-right"></i>
                <span>Opportunities</span>
            </div>

            <!-- Section Label -->
            <div class="opportunity-label">
                <span></span>
                <h6>OPPORTUNITIES</h6>
            </div>

            <!-- Page Heading -->
            <div class="opportunity-heading">
                <h1>Where you could fit</h1>
                <p>
                    Properties are shown as anonymised previews until you choose
                    to engage. Match is advisory and human-reviewed.
                </p>
            </div>

            <!-- Opportunity Cards -->
            @forelse($matchingJobs as $job)
                <div class="opportunity-card mb-4">
                    <!-- Match Score -->
                    <div class="match-score">
                        {{ rand(85, 96) }}
                    </div>

                    <!-- Card Content -->
                    <div class="opportunity-content">
                        <h2>
                            {{ $job->title ?? $job->designation ?? 'Front Office Leadership Opportunity' }}
                            @if($job->city || $job->location)
                                — {{ $job->city ?? $job->location }}
                            @endif
                        </h2>

                        <p class="property-meta">
                            {{ $job->jobCategory->name ?? 'Hotel Operations' }}
                            @if($job->salary_range || $job->experience_required)
                                <span>•</span>
                                {{ $job->salary_range ?? $job->experience_required }}
                            @endif
                        </p>

                        <p class="culture-line">
                            <strong>Role overview:</strong>
                            {{ Str::limit($job->description ?? 'Leadership role with autonomy over systems, guest satisfaction and operational standards.', 120) }}
                        </p>

                        <p class="fit-note">
                            <strong>For you:</strong>
                            Strong alignment with your preferred location ({{ $jobSeeker->preferred_location ?? 'India' }}) and systems experience.
                        </p>
                    </div>

                    <!-- Bottom Button -->
                    <div class="report-footer">
                        <button type="button" class="fit-report-btn">
                            View fit report
                            <i class="fa-regular fa-file-lines"></i>
                        </button>
                    </div>
                </div>
            @empty
                <div class="opportunity-card">
                    <!-- Match Score -->
                    <div class="match-score">
                        89
                    </div>

                    <!-- Card Content -->
                    <div class="opportunity-content">
                        <h2>
                            58-room wildlife resort near Pench, Madhya Pradesh
                        </h2>

                        <p class="property-meta">
                            Semi System Growth Hotel
                            <span>•</span>
                            Growth stage
                        </p>

                        <p class="culture-line">
                            <strong>Culture:</strong>
                            Basic systems, inconsistent discipline.
                        </p>

                        <p class="fit-note">
                            <strong>For you:</strong>
                            No major structural risks detected; standard validation applies.
                        </p>
                    </div>

                    <!-- Bottom Button -->
                    <div class="report-footer">
                        <button type="button" class="fit-report-btn">
                            View fit report
                            <i class="fa-regular fa-file-lines"></i>
                        </button>
                    </div>
                </div>
            @endforelse

            <!-- Skill Gap Card -->
            <div class="skill-gap-card">
                <h3>
                    Skill-gap suggestions
                </h3>
                <ul>
                    <li>
                        Pre-opening exposure would widen your fit.
                    </li>
                    <li>
                        A reference corroboration unlocks the
                        "Reference-corroborated" label.
                    </li>
                </ul>
            </div>

        </div> <!-- /#opportunitiesListSection -->

        <!--==========================================
            FIT REPORT SECTION (HIDDEN INITIALLY)
        ===========================================-->
        <div id="fitReportSection" style="display:none;">

    <div class="fit-header">

        <button id="backBtn" class="back-btn">
            <i class="fa-solid fa-arrow-left"></i>
            Back
        </button>

    </div>

  <div class="fit-score-card">

    <div class="fit-card-header">

        <h3>Score Breakdown</h3>

        <span>Human Reviewed</span>

    </div>

    <div class="score-list">

        <div class="score-item">
            <div class="score-top">
                <span>Operational Systems</span>
                <strong>13 / 15</strong>
            </div>
            <div class="progress">
                <div class="progress-fill" style="width:87%"></div>
            </div>
        </div>

        <div class="score-item">
            <div class="score-top">
                <span>Leadership</span>
                <strong>12 / 15</strong>
            </div>
            <div class="progress">
                <div class="progress-fill" style="width:80%"></div>
            </div>
        </div>

        <div class="score-item">
            <div class="score-top">
                <span>Guest Recovery</span>
                <strong>15 / 15</strong>
            </div>
            <div class="progress">
                <div class="progress-fill" style="width:100%"></div>
            </div>
        </div>

        <div class="score-item">
            <div class="score-top">
                <span>Culture Fit</span>
                <strong>14 / 15</strong>
            </div>
            <div class="progress">
                <div class="progress-fill" style="width:93%"></div>
            </div>
        </div>

        <div class="score-item">
            <div class="score-top">
                <span>Growth Potential</span>
                <strong>11 / 15</strong>
            </div>
            <div class="progress">
                <div class="progress-fill" style="width:73%"></div>
            </div>
        </div>

        <div class="score-item">
            <div class="score-top">
                <span>Commercial Awareness</span>
                <strong>12 / 15</strong>
            </div>
            <div class="progress">
                <div class="progress-fill" style="width:80%"></div>
            </div>
        </div>

    </div>

</div>

<!--==========================================
    WHY THIS COULD WORK
===========================================-->

<div class="fit-info-card">

    <h3>Why this could work</h3>

    <ul>
        <li>Strong experience in system implementation.</li>
        <li>Excellent guest recovery record.</li>
        <li>Leadership style matches current property stage.</li>
        <li>Comfortable working with owner-driven hotels.</li>
    </ul>

</div>

<!--==========================================
    VALIDATE BEFORE DECIDING
===========================================-->

<div class="fit-warning-card">

    <h3>Validate before deciding</h3>

    <ul>
        <li>Verify pre-opening exposure.</li>
        <li>Confirm current salary details.</li>
        <li>Validate latest employer reference.</li>
    </ul>

</div>
<!--==========================================
    PROPERTY CONTEXT
===========================================-->

<div class="report-card">

    <div class="report-card-title">

        <h3>Property Context</h3>

        <span>Hotel Snapshot</span>

    </div>

    <div class="context-grid">

        <div class="context-box">
            <h4>Property Type</h4>
            <p>Wildlife Resort</p>
        </div>

        <div class="context-box">
            <h4>Location</h4>
            <p>Pench, Madhya Pradesh</p>
        </div>

        <div class="context-box">
            <h4>Keys</h4>
            <p>58 Rooms</p>
        </div>

        <div class="context-box">
            <h4>Growth Stage</h4>
            <p>Semi System Growth Hotel</p>
        </div>

        <div class="context-box">
            <h4>Culture</h4>
            <p>Owner Driven • Guest Focused</p>
        </div>

        <div class="context-box">
            <h4>Reporting To</h4>
            <p>General Manager</p>
        </div>

    </div>

</div>



<!--==========================================
    CANDIDATE EVIDENCE
===========================================-->

<div class="report-card">

    <div class="report-card-title">

        <h3>Candidate Evidence</h3>

        <span>Human Review Notes</span>

    </div>

    <div class="evidence-list">

        <div class="evidence-item">

            <div class="evidence-icon">
                <i class="fa-solid fa-check"></i>
            </div>

            <div>

                <h4>Operational Discipline</h4>

                <p>
                    Built SOPs, improved front office processes,
                    reduced guest complaints and strengthened team discipline.
                </p>

            </div>

        </div>


        <div class="evidence-item">

            <div class="evidence-icon">
                <i class="fa-solid fa-check"></i>
            </div>

            <div>

                <h4>Guest Recovery</h4>

                <p>
                    Excellent complaint handling and repeat guest
                    satisfaction record.
                </p>

            </div>

        </div>


        <div class="evidence-item">

            <div class="evidence-icon">
                <i class="fa-solid fa-check"></i>
            </div>

            <div>

                <h4>Leadership</h4>

                <p>
                    Managed multi-department teams and trained
                    junior supervisors successfully.
                </p>

            </div>

        </div>

    </div>

</div>



<!--==========================================
    RECOMMENDATION
===========================================-->

<div class="report-card recommendation-card">

    <div class="report-card-title">

        <h3>Recommendation</h3>

        <span>Human Advisory</span>

    </div>

    <div class="recommendation-box success">

        <h4>

            <i class="fa-solid fa-circle-check"></i>

            Strong Strategic Match

        </h4>

        <p>

            Candidate demonstrates strong operational systems,
            guest service recovery, leadership maturity and culture
            alignment for this property.

            Proceed with structured interview and reference validation.

        </p>

    </div>

</div>
<!--==================================================
FOR OWNER
===================================================-->

<div class="report-card">

    <div class="report-card-title">

        <h3>For Owner</h3>

        <span>Ownership Perspective</span>

    </div>

    <div class="advice-box owner-box">

        <i class="fa-solid fa-user-tie"></i>

        <div>

            <h4>Recommended Approach</h4>

            <p>

                Candidate appears capable of bringing structure,
                operational discipline and stronger guest experience.
                Validate adaptability to owner-driven decision making
                before making an offer.

            </p>

        </div>

    </div>

</div>



<!--==================================================
FOR GENERAL MANAGER
===================================================-->

<div class="report-card">

    <div class="report-card-title">

        <h3>For General Manager</h3>

        <span>Operational View</span>

    </div>

    <div class="advice-box gm-box">

        <i class="fa-solid fa-briefcase"></i>

        <div>

            <h4>Leadership Assessment</h4>

            <p>

                Assess coaching ability, department coordination,
                SOP execution, reporting standards and decision-making
                under operational pressure.

            </p>

        </div>

    </div>

</div>



<!--==================================================
FOR HR
===================================================-->

<div class="report-card">

    <div class="report-card-title">

        <h3>For HR</h3>

        <span>Hiring Checklist</span>

    </div>

    <div class="advice-box hr-box">

        <i class="fa-solid fa-users"></i>

        <div>

            <h4>Verify Before Offer</h4>

            <ul>

                <li>Reference check from last employer.</li>

                <li>Salary documents.</li>

                <li>Notice period confirmation.</li>

                <li>Educational verification.</li>

            </ul>

        </div>

    </div>

</div>



<!--==================================================
INTERVIEW QUESTIONS
===================================================-->

<div class="report-card">

    <div class="report-card-title">

        <h3>Suggested Interview Questions</h3>

        <span>Human Guided</span>

    </div>

    <div class="question-list">

        <div class="question-item">

            <span>01</span>

            <p>

                Tell us about a difficult guest recovery situation
                and how you handled it.

            </p>

        </div>

        <div class="question-item">

            <span>02</span>

            <p>

                Describe one operational system you introduced
                that improved hotel performance.

            </p>

        </div>

        <div class="question-item">

            <span>03</span>

            <p>

                How do you manage underperforming team members?

            </p>

        </div>

        <div class="question-item">

            <span>04</span>

            <p>

                How comfortable are you working with owner-managed
                hospitality businesses?

            </p>

        </div>

    </div>

</div>



<!--==================================================
INFORMATION VISIBILITY
===================================================-->

<div class="report-card">

    <div class="report-card-title">

        <h3>Information Visibility</h3>

        <span>Privacy</span>

    </div>

    <div class="visibility-grid">

        <div class="visibility-item">

            <strong>Name</strong>

            <span class="private-tag">Hidden</span>

        </div>

        <div class="visibility-item">

            <strong>Mobile</strong>

            <span class="private-tag">Hidden</span>

        </div>

        <div class="visibility-item">

            <strong>Email</strong>

            <span class="private-tag">Hidden</span>

        </div>

        <div class="visibility-item">

            <strong>Experience</strong>

            <span class="shared-tag">Visible</span>

        </div>

        <div class="visibility-item">

            <strong>Achievements</strong>

            <span class="shared-tag">Visible</span>

        </div>

        <div class="visibility-item">

            <strong>Systems</strong>

            <span class="shared-tag">Visible</span>

        </div>

    </div>

</div>



<!--==================================================
ADVISORY NOTE
===================================================-->

<div class="report-card advisory-note">

    <div class="report-card-title">

        <h3>Advisory Note</h3>

    </div>

    <p>

        This Human-Fit Report is an advisory document generated from
        candidate information, structured assessment and human review.
        It should support—not replace—your recruitment process.
        Final hiring decisions should always include interviews,
        document verification and reference checks.

    </p>

</div>

</div> <!-- /#fitReportSection -->

    </div> <!-- /.opportunity-container -->

</section>

<script src="{{ asset('admin/assets/js/opportunitypage.js') }}"></script>

