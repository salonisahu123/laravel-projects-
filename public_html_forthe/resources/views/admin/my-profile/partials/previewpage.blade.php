<link rel="stylesheet" href="{{ asset('admin/assets/css/my-profile/previewpage.css') }}">

@php
    $fullName = $jobSeeker->first_name ?? $user->name ?? 'Raghav Sharma';
    $designation = $jobSeeker->current_designation ?? 'Front Office Manager';
    $exp = $jobSeeker->experience ?? '9 years';
    $city = $jobSeeker->current_city ?? $jobSeeker->preferred_location ?? 'Indore';
    $compensation = $jobSeeker->compensation_expectation ?? '₹75k/mo';
    $noticePeriod = $jobSeeker->notice_period ?? '30 days';
    $systemPersonality = $jobSeeker->personality_tag ?? ($jobSeeker->system_type ? ucwords(str_replace('_', ' ', $jobSeeker->system_type)) : 'System improver');
    $comfortLevel = $jobSeeker->system_comfort_level ?? 'Luxury experience curator';
    $notesText = !empty($jobSeeker->notes) ? $jobSeeker->notes : 'Limited wildlife exposure but strong on guest recovery and team discipline.';
    $measurableCount = $achievements->where('is_measurable', true)->count();
    
    // Privacy settings
    $privacy = $jobSeeker->privacy_settings ?? [];

    // Initials for avatar
    $nameParts = explode(' ', trim($fullName));
    $initials = '';
    foreach($nameParts as $part) {
        if (!empty($part)) $initials .= strtoupper($part[0]) . '.';
    }
    if (empty($initials)) $initials = 'R.S.';

    // Property types list
    $allProps = array_merge((array)($jobSeeker->preferred_hotel_types ?? []), (array)($jobSeeker->property_types ?? []));
    $allProps = array_unique(array_filter($allProps));
    $propsString = count($allProps) > 0 ? implode(', ', array_slice($allProps, 0, 2)) : 'Boutique Resort, Mid-Market Hotel';
@endphp

<section class="visibility-preview-page">

    <div class="visibility-container">

        <!--=========================
            PILL TABS AT TOP
        =========================-->

        <div class="visibility-tab-container">
            <div class="visibility-tab-wrapper">
                <button
                    type="button"
                    class="visibility-tab active"
                    data-tab="fullProfile">
                    <i class="fa-regular fa-circle-user"></i>
                    Full profile
                </button>

                <button
                    type="button"
                    class="visibility-tab"
                    data-tab="hotelPreview">
                    <i class="fa-regular fa-eye"></i>
                    What a hotel sees
                </button>
            </div>
        </div>

        <!--=========================
            TAB CONTENT
        =========================-->

        <div class="visibility-content">

            <!--================================
                    TAB 01: FULL PROFILE
            =================================-->

            <div id="fullProfile" class="visibility-tab-content active">

                <div class="preview-card">

                    <!-- Profile Header -->
                    <div class="preview-card-header">
                        <div class="profile-info">
                            <h2>{{ $fullName }}</h2>
                            <p>{{ $designation }} · {{ $exp }} · {{ $city }}</p>
                        </div>

                        <div class="profile-status">
                            <span class="status-chip">
                                <i class="fa-regular fa-eye"></i> Visible to you & Innsight desk
                            </span>
                        </div>
                    </div>

                    <!-- Information Rows -->
                    <div class="preview-table">

                        <!-- Row: Full name -->
                        <div class="preview-item">
                            <div class="item-left">
                                <label>Full name</label>
                                <p>{{ $fullName }}</p>
                            </div>
                            <div class="item-right">
                                <span class="shared-badge">
                                    <i class="fa-regular fa-eye"></i> Shared
                                </span>
                            </div>
                        </div>

                        <!-- Row: Contact -->
                        <div class="preview-item">
                            <div class="item-left">
                                <label>Contact</label>
                                <p>{{ $user->phone ?? $user->email ?? 'On file' }}</p>
                            </div>
                            <div class="item-right">
                                <span class="shared-badge">
                                    <i class="fa-regular fa-eye"></i> Shared
                                </span>
                            </div>
                        </div>

                        <!-- Row: Current compensation -->
                        <div class="preview-item">
                            <div class="item-left">
                                <label>Current compensation</label>
                                <p>{{ $compensation }}</p>
                            </div>
                            <div class="item-right">
                                <span class="shared-badge">
                                    <i class="fa-regular fa-eye"></i> Shared
                                </span>
                            </div>
                        </div>

                        <!-- Row: Notice period -->
                        <div class="preview-item">
                            <div class="item-left">
                                <label>Notice period</label>
                                <p>{{ $noticePeriod }}</p>
                            </div>
                            <div class="item-right">
                                <span class="shared-badge">
                                    <i class="fa-regular fa-eye"></i> Shared
                                </span>
                            </div>
                        </div>

                        <!-- Row: System personality -->
                        <div class="preview-item">
                            <div class="item-left">
                                <label>System personality</label>
                                <p>{{ $systemPersonality }} · {{ $comfortLevel }}</p>
                            </div>
                            <div class="item-right">
                                <span class="shared-badge">
                                    <i class="fa-regular fa-eye"></i> Shared
                                </span>
                            </div>
                        </div>

                        <!-- Row: Achievements -->
                        <div class="preview-item">
                            <div class="item-left">
                                <label>Achievements</label>
                                <p>{{ $achievements->count() }} ({{ $measurableCount }} measurable)</p>
                            </div>
                            <div class="item-right">
                                <span class="shared-badge">
                                    <i class="fa-regular fa-eye"></i> Shared
                                </span>
                            </div>
                        </div>

                        <!-- Row: What hotels should know -->
                        <div class="preview-item">
                            <div class="item-left">
                                <label>What hotels should know</label>
                                <p>{{ $notesText }}</p>
                            </div>
                            <div class="item-right">
                                <span class="shared-badge">
                                    <i class="fa-regular fa-eye"></i> Shared
                                </span>
                            </div>
                        </div>

                    </div>

                </div>

            </div>


            <!--================================
                    TAB 02: WHAT A HOTEL SEES
            =================================-->

            <div id="hotelPreview" class="visibility-tab-content">

                <div class="anonymous-preview-card">

                    <!-- Green Information Bar -->
                    <div class="anonymous-alert">
                        <div class="alert-shield-icon">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <p class="alert-text">
                            <strong>Confidential mode is on — and working.</strong> Hotels first see only the anonymised summary below. Your name and contact stay private until you approve a specific hotel.
                        </p>
                    </div>

                    <!-- Candidate Header -->
                    <div class="anonymous-header">
                        <div class="candidate-info">
                            <h2>{{ $initials }}</h2>
                            <p>{{ $designation }} · {{ $exp }}</p>
                        </div>

                        <div class="candidate-status">
                            <span class="anonymous-badge">
                                <i class="fa-solid fa-lock"></i> Anonymous preview
                            </span>
                        </div>
                    </div>

                    <!-- Summary Quote Box -->
                    <div class="summary-quote-box">
                        "Senior {{ $designation }} professional, {{ $exp }}, {{ $propsString }} experience, {{ strtolower($systemPersonality) }}."
                    </div>

                    <!-- Private Information Section -->
                    <div class="anonymous-table">

                        <!-- Row: Full name -->
                        <div class="anonymous-row">
                            <div>
                                <label>Full name</label>
                                <p><i class="fa-solid fa-lock"></i> Revealed after you approve a hotel</p>
                            </div>
                            <span class="private-badge">
                                <i class="fa-solid fa-eye-slash"></i> Private
                            </span>
                        </div>

                        <!-- Row: Phone / email -->
                        <div class="anonymous-row">
                            <div>
                                <label>Phone / email</label>
                                <p><i class="fa-solid fa-lock"></i> Revealed after your approval</p>
                            </div>
                            <span class="private-badge">
                                <i class="fa-solid fa-eye-slash"></i> Private
                            </span>
                        </div>

                        <!-- Row: Current employer -->
                        <div class="anonymous-row">
                            <div>
                                <label>Current employer</label>
                                <p><i class="fa-solid fa-lock"></i> Protected in confidential mode</p>
                            </div>
                            <span class="private-badge">
                                <i class="fa-solid fa-eye-slash"></i> Private
                            </span>
                        </div>

                        <!-- Row: Salary expectation -->
                        <div class="anonymous-row">
                            <div>
                                <label>Salary expectation</label>
                                <p><i class="fa-solid fa-lock"></i> Shared only if you allow it</p>
                            </div>
                            <span class="private-badge">
                                <i class="fa-solid fa-eye-slash"></i> Private
                            </span>
                        </div>

                        <!-- Row: References -->
                        <div class="anonymous-row">
                            <div>
                                <label>References</label>
                                <p><i class="fa-solid fa-lock"></i> Final stage only</p>
                            </div>
                            <span class="private-badge">
                                <i class="fa-solid fa-eye-slash"></i> Private
                            </span>
                        </div>

                    </div>

                    <!-- Always Visible Section Divider -->
                    <div class="section-divider">
                        <span>Always visible to matched hotels</span>
                    </div>

                    <!-- Always Visible Section Table -->
                    <div class="anonymous-table">

                        <!-- Row: System personality -->
                        <div class="anonymous-row">
                            <div>
                                <label>System personality</label>
                                <p>{{ $systemPersonality }} · {{ $comfortLevel }}</p>
                            </div>
                            <span class="shared-green">
                                <i class="fa-regular fa-eye"></i> Shared
                            </span>
                        </div>

                        <!-- Row: Years & property experience -->
                        <div class="anonymous-row">
                            <div>
                                <label>Years & property experience</label>
                                <p>{{ $exp }} · {{ $propsString }}</p>
                            </div>
                            <span class="shared-green">
                                <i class="fa-regular fa-eye"></i> Shared
                            </span>
                        </div>

                        <!-- Row: Achievement strength -->
                        <div class="anonymous-row">
                            <div>
                                <label>Achievement strength</label>
                                <p>{{ $measurableCount > 0 ? $measurableCount . ' measurable results' : $achievements->count() . ' achievements documented' }}</p>
                            </div>
                            <span class="shared-green">
                                <i class="fa-regular fa-eye"></i> Shared
                            </span>
                        </div>

                    </div>

                    <!-- Bottom Centered Action Button -->
                    <div class="anonymous-footer">
                        <button type="button" class="adjust-share-btn dashboard-tab-link" data-target="sharingPage">
                            <i class="fa-solid fa-shield-halved"></i> Adjust what is shared
                        </button>
                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<script src="{{ asset('admin/assets/js/previewpage.js') }}"></script>