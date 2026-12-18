<!-- Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- Local Stylesheet (Laravel Asset Helper) -->
<link rel="stylesheet" href="{{ asset('admin/assets/css/my-profile/my-profile.css') }}">

<section class="candidate-profile-section">

    <div class="candidate-profile-container">

        <!-- ========================= -->
        <!-- Breadcrumb -->
        <!-- ========================= -->
        <div class="candidate-breadcrumb">
            <span>Candidate</span>
            <i class="fa-solid fa-angle-right"></i>
            <span>Profile</span>
        </div>

        <!-- ========================= -->
        <!-- Header -->
        <!-- ========================= -->
        <div class="candidate-header">
            <div class="candidate-header-left">
                <span class="candidate-label">
                    Leadership Profile • Editing
                </span>
                <h1>Your confidential profile</h1>
            </div>
            <div class="candidate-header-right">
                <span class="candidate-status">Completed</span>
                <small>14% through</small>
            </div>
        </div>

        <!-- ========================= -->
        <!-- Main Card -->
        <!-- ========================= -->
        <div class="candidate-card">

            <!-- ========================= -->
            <!-- Step Navigation -->
            <!-- ========================= -->
            <div class="candidate-stepper">
                <div class="candidate-step active">
                    <span>1</span>
                    <label>Basics</label>
                </div>
                <div class="candidate-step">
                    <span>2</span>
                    <label>Career</label>
                </div>
                <div class="candidate-step">
                    <span>3</span>
                    <label>System</label>
                </div>
                <div class="candidate-step">
                    <span>4</span>
                    <label>Work Style</label>
                </div>
                <div class="candidate-step">
                    <span>5</span>
                    <label>Preferences</label>
                </div>
                <div class="candidate-step">
                    <span>6</span>
                    <label>Growth</label>
                </div>
                <div class="candidate-step">
                    <span>7</span>
                    <label>Privacy</label>
                </div>
            </div>

            <!-- ========================= -->
            <!-- Step 1 -->
            <!-- ========================= -->
            <div id="step1" class="profile-step active-step">
                <form>
                    <div class="candidate-form-grid">
                        <div class="candidate-form-group" style="grid-column: 1 / -1;">
                            <label>Profile Image</label>
                            <input type="file" name="profile_image" id="profile_image" class="form-control" accept="image/*" style="padding: 10px;" onchange="previewProfileImage(event)">
                            @php
                                $hasProfileImg = !empty($jobSeeker->profile_image) && file_exists(public_path($jobSeeker->profile_image));
                            @endphp
                            <div class="mt-2" id="profile_image_preview_container" style="{{ !$hasProfileImg ? 'display: none;' : '' }}">
                                <img id="profile_image_preview" src="{{ $hasProfileImg ? asset($jobSeeker->profile_image) : '#' }}" alt="Profile Image" style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover; border: 2px solid #123d30;">
                            </div>
                        </div>
                        <div class="candidate-form-group">
                            <label>Name <span class="text-danger" style="color: #dc2626;">*</span></label>
                            <input type="text" name="name" value="{{ $jobSeeker->first_name ?? $user->name ?? '' }}" placeholder="Raghav Sharma">
                        </div>
                        <div class="candidate-form-group">
                            <label>Current role <span class="text-danger" style="color: #dc2626;">*</span></label>
                            <select name="current_role">
                                <option value="">Select...</option>
                                @if(isset($jobRoles) && count($jobRoles) > 0)
                                    @foreach($jobRoles as $jr)
                                        <option value="{{ $jr->name }}" {{ ($jobSeeker->current_designation ?? '') == $jr->name ? 'selected' : '' }}>{{ $jr->name }}</option>
                                    @endforeach
                                @else
                                    <option value="Front Office Manager" {{ ($jobSeeker->current_designation ?? '') == 'Front Office Manager' ? 'selected' : '' }}>Front Office Manager</option>
                                    <option value="Operations Manager" {{ ($jobSeeker->current_designation ?? '') == 'Operations Manager' ? 'selected' : '' }}>Operations Manager</option>
                                    <option value="General Manager" {{ ($jobSeeker->current_designation ?? '') == 'General Manager' ? 'selected' : '' }}>General Manager</option>
                                    <option value="F&B Director" {{ ($jobSeeker->current_designation ?? '') == 'F&B Director' ? 'selected' : '' }}>F&B Director</option>
                                    <option value="Executive Housekeeper" {{ ($jobSeeker->current_designation ?? '') == 'Executive Housekeeper' ? 'selected' : '' }}>Executive Housekeeper</option>
                                @endif
                            </select>
                        </div>
                        <div class="candidate-form-group">
                            <label>Department <span class="text-danger" style="color: #dc2626;">*</span></label>
                            <select name="department" id="departmentSelect">
                                <option value="">Select...</option>
                                @if(isset($departments) && count($departments) > 0)
                                    @foreach($departments as $dept)
                                        <option value="{{ $dept->name }}" data-id="{{ $dept->id }}" {{ ($jobSeeker->department ?? '') == $dept->name ? 'selected' : '' }}>{{ $dept->name }}</option>
                                    @endforeach
                                @else
                                    <option value="Operations" {{ ($jobSeeker->department ?? '') == 'Operations' ? 'selected' : '' }}>Operations</option>
                                    <option value="Front Office" {{ ($jobSeeker->department ?? '') == 'Front Office' ? 'selected' : '' }}>Front Office</option>
                                    <option value="Housekeeping" {{ ($jobSeeker->department ?? '') == 'Housekeeping' ? 'selected' : '' }}>Housekeeping</option>
                                    <option value="Food & Beverage" {{ ($jobSeeker->department ?? '') == 'Food & Beverage' ? 'selected' : '' }}>Food & Beverage</option>
                                    <option value="Kitchen Staff" {{ ($jobSeeker->department ?? '') == 'Kitchen Staff' ? 'selected' : '' }}>Kitchen Staff</option>
                                    <option value="Sales & Marketing" {{ ($jobSeeker->department ?? '') == 'Sales & Marketing' ? 'selected' : '' }}>Sales & Marketing</option>
                                    <option value="Human Resources" {{ ($jobSeeker->department ?? '') == 'Human Resources' ? 'selected' : '' }}>Human Resources</option>
                                    <option value="Finance & Accounts" {{ ($jobSeeker->department ?? '') == 'Finance & Accounts' ? 'selected' : '' }}>Finance & Accounts</option>
                                @endif
                            </select>
                        </div>
                        <div class="candidate-form-group">
                            <label>Current city <span class="text-danger" style="color: #dc2626;">*</span></label>
                            <input type="text" name="current_city" value="{{ $jobSeeker->current_city ?? '' }}" placeholder="Indore">
                        </div>
                        <div class="candidate-form-group">
                            <label>Preferred location <span class="text-danger" style="color: #dc2626;">*</span></label>
                            <select name="preferred_location">
                                <option value="">Select...</option>
                                @if(isset($states) && count($states) > 0)
                                    @foreach($states as $st)
                                        <option value="{{ $st->name }}" {{ ($jobSeeker->preferred_location ?? '') == $st->name ? 'selected' : '' }}>{{ $st->name }}</option>
                                    @endforeach
                                @else
                                    <option value="Delhi NCR" {{ ($jobSeeker->preferred_location ?? '') == 'Delhi NCR' ? 'selected' : '' }}>Delhi NCR</option>
                                    <option value="Mumbai" {{ ($jobSeeker->preferred_location ?? '') == 'Mumbai' ? 'selected' : '' }}>Mumbai</option>
                                    <option value="Bengaluru" {{ ($jobSeeker->preferred_location ?? '') == 'Bengaluru' ? 'selected' : '' }}>Bengaluru</option>
                                    <option value="Goa" {{ ($jobSeeker->preferred_location ?? '') == 'Goa' ? 'selected' : '' }}>Goa</option>
                                    <option value="Jaipur" {{ ($jobSeeker->preferred_location ?? '') == 'Jaipur' ? 'selected' : '' }}>Jaipur</option>
                                    <option value="Indore" {{ ($jobSeeker->preferred_location ?? '') == 'Indore' ? 'selected' : '' }}>Indore</option>
                                    <option value="Udaipur" {{ ($jobSeeker->preferred_location ?? '') == 'Udaipur' ? 'selected' : '' }}>Udaipur</option>
                                    <option value="Shimla" {{ ($jobSeeker->preferred_location ?? '') == 'Shimla' ? 'selected' : '' }}>Shimla</option>
                                    <option value="Kerala" {{ ($jobSeeker->preferred_location ?? '') == 'Kerala' ? 'selected' : '' }}>Kerala</option>
                                @endif
                            </select>
                        </div>
                        <div class="candidate-form-group">
                            <label>Years in hospitality <span class="text-danger" style="color: #dc2626;">*</span></label>
                            <select name="years_experience">
                                <option value="">Select...</option>
                                <option value="1 - 3 Years" {{ ($jobSeeker->experience ?? '') == '1 - 3 Years' ? 'selected' : '' }}>1 - 3 Years</option>
                                <option value="3 - 5 Years" {{ ($jobSeeker->experience ?? '') == '3 - 5 Years' ? 'selected' : '' }}>3 - 5 Years</option>
                                <option value="5 - 8 Years" {{ ($jobSeeker->experience ?? '') == '5 - 8 Years' ? 'selected' : '' }}>5 - 8 Years</option>
                                <option value="8 - 12 Years" {{ ($jobSeeker->experience ?? '') == '8 - 12 Years' ? 'selected' : '' }}>8 - 12 Years</option>
                                <option value="12 - 15 Years" {{ ($jobSeeker->experience ?? '') == '12 - 15 Years' ? 'selected' : '' }}>12 - 15 Years</option>
                                <option value="15+ Years" {{ ($jobSeeker->experience ?? '') == '15+ Years' ? 'selected' : '' }}>15+ Years</option>
                            </select>
                        </div>
                        <div class="candidate-form-group">
                            <label>Notice period <span class="text-danger" style="color: #dc2626;">*</span></label>
                            <select name="notice_period">
                                <option value="">Select...</option>
                                <option value="Immediate" {{ ($jobSeeker->notice_period ?? '') == 'Immediate' ? 'selected' : '' }}>Immediate</option>
                                <option value="15 days" {{ ($jobSeeker->notice_period ?? '') == '15 days' ? 'selected' : '' }}>15 days</option>
                                <option value="30 days" {{ ($jobSeeker->notice_period ?? '') == '30 days' ? 'selected' : '' }}>30 days</option>
                                <option value="45 days" {{ ($jobSeeker->notice_period ?? '') == '45 days' ? 'selected' : '' }}>45 days</option>
                                <option value="60 days" {{ ($jobSeeker->notice_period ?? '') == '60 days' ? 'selected' : '' }}>60 days</option>
                                <option value="90 days" {{ ($jobSeeker->notice_period ?? '') == '90 days' ? 'selected' : '' }}>90 days</option>
                            </select>
                        </div>
                        <div class="candidate-form-group">
                            <label>Compensation expectation <span class="text-danger" style="color: #dc2626;">*</span></label>
                            <select name="compensation_expectation">
                                <option value="">Select...</option>
                                <option value="₹5 Lakh - ₹8 Lakh" {{ ($jobSeeker->compensation_expectation ?? '') == '₹5 Lakh - ₹8 Lakh' ? 'selected' : '' }}>₹5 Lakh - ₹8 Lakh</option>
                                <option value="₹8 Lakh - ₹12 Lakh" {{ ($jobSeeker->compensation_expectation ?? '') == '₹8 Lakh - ₹12 Lakh' ? 'selected' : '' }}>₹8 Lakh - ₹12 Lakh</option>
                                <option value="₹12 Lakh - ₹18 Lakh" {{ ($jobSeeker->compensation_expectation ?? '') == '₹12 Lakh - ₹18 Lakh' ? 'selected' : '' }}>₹12 Lakh - ₹18 Lakh</option>
                                <option value="₹18 Lakh - ₹25 Lakh" {{ ($jobSeeker->compensation_expectation ?? '') == '₹18 Lakh - ₹25 Lakh' ? 'selected' : '' }}>₹18 Lakh - ₹25 Lakh</option>
                                <option value="₹25 Lakh - ₹35 Lakh" {{ ($jobSeeker->compensation_expectation ?? '') == '₹25 Lakh - ₹35 Lakh' ? 'selected' : '' }}>₹25 Lakh - ₹35 Lakh</option>
                                <option value="₹35 Lakh+" {{ ($jobSeeker->compensation_expectation ?? '') == '₹35 Lakh+' ? 'selected' : '' }}>₹35 Lakh+</option>
                            </select>
                        </div>
                    </div>

                    <!-- Confidential -->
                    <div class="candidate-confidential">
                        <div class="candidate-confidential-icon">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <div>
                            <strong>Confidential search mode.</strong>
                            <p>My current employer should not be contacted and my identity remains hidden until I approve a share.</p>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="candidate-footer">
                        <button type="button" class="candidate-btn-light" disabled>
                            <i class="fa-solid fa-arrow-left"></i>
                            Back
                        </button>
                        <div class="candidate-footer-right">
                            <button type="button" class="candidate-btn-outline">
                                <i class="fa-regular fa-floppy-disk"></i>
                                Save draft
                            </button>
                            <button type="button" id="continueStep2" class="candidate-btn-primary">
                                Continue
                                <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- ========================= -->
            <!-- Step 2 -->
            <!-- ========================= -->
            <div id="step2" class="profile-step">
                <form class="profile-form">
                    <!-- Property Types -->
                    <div class="career-section">
                        <h4 class="career-title">Property types you've handled <small class="text-muted" style="font-size: 13px; font-weight: normal;">(optional)</small></h4>
                        @php
                            $savedPropertyTypes = $jobSeeker->property_types ?? [];
                            $propOptions = ['Business Hotel', 'Budget Hotel', 'Mid-Market Hotel', 'Boutique Resort', 'Wildlife Resort', 'Luxury Resort', 'Wedding Resort', 'Heritage Hotel', 'Highway Hotel', 'Pilgrimage Hotel', 'Wellness Retreat', 'Pre-opening Hotel', 'Turnaround Property'];
                        @endphp
                        <div class="career-chip-group">
                            @foreach($propOptions as $opt)
                                <button type="button" class="career-chip {{ in_array($opt, (array)$savedPropertyTypes) ? 'active' : '' }}">{{ $opt }}</button>
                            @endforeach
                        </div>
                        <p class="career-note">Select all that apply.</p>
                    </div>

                    <!-- Career Form -->
                    <div class="career-grid">
                        @php
                            $cMetrics = $jobSeeker->career_metrics ?? [];
                            $savedLargestProp = $cMetrics['largest_property'] ?? ($jobSeeker->property_sizes[0] ?? '');
                            $savedLargestTeam = $cMetrics['largest_team'] ?? '';
                            $savedRev = $cMetrics['revenue_responsibility'] ?? '';
                            $savedOwnerExp = $cMetrics['owner_exposure'] ?? '';
                        @endphp
                        <div class="career-field">
                            <label>Largest property (rooms) <small class="text-muted" style="font-size: 12px; font-weight: normal;">(optional)</small></label>
                            <select name="largest_property">
                                <option value="">Select...</option>
                                <option value="50 Rooms" {{ $savedLargestProp == '50 Rooms' ? 'selected' : '' }}>50 Rooms</option>
                                <option value="100 Rooms" {{ $savedLargestProp == '100 Rooms' ? 'selected' : '' }}>100 Rooms</option>
                                <option value="200 Rooms" {{ $savedLargestProp == '200 Rooms' ? 'selected' : '' }}>200 Rooms</option>
                                <option value="300+ Rooms" {{ $savedLargestProp == '300+ Rooms' ? 'selected' : '' }}>300+ Rooms</option>
                            </select>
                        </div>
                        <div class="career-field">
                            <label>Largest team led <small class="text-muted" style="font-size: 12px; font-weight: normal;">(optional)</small></label>
                            <select name="largest_team">
                                <option value="">Select...</option>
                                <option value="10 Employees" {{ $savedLargestTeam == '10 Employees' ? 'selected' : '' }}>10 Employees</option>
                                <option value="25 Employees" {{ $savedLargestTeam == '25 Employees' ? 'selected' : '' }}>25 Employees</option>
                                <option value="50 Employees" {{ $savedLargestTeam == '50 Employees' ? 'selected' : '' }}>50 Employees</option>
                                <option value="100+ Employees" {{ $savedLargestTeam == '100+ Employees' ? 'selected' : '' }}>100+ Employees</option>
                            </select>
                        </div>
                        <div class="career-field">
                            <label>Revenue responsibility <small class="text-muted" style="font-size: 12px; font-weight: normal;">(optional)</small></label>
                            <select name="revenue_responsibility">
                                <option value="">Select...</option>
                                <option value="₹25 Lakh" {{ $savedRev == '₹25 Lakh' ? 'selected' : '' }}>₹25 Lakh</option>
                                <option value="₹50 Lakh" {{ $savedRev == '₹50 Lakh' ? 'selected' : '' }}>₹50 Lakh</option>
                                <option value="₹1 Crore" {{ $savedRev == '₹1 Crore' ? 'selected' : '' }}>₹1 Crore</option>
                                <option value="₹5 Crore+" {{ $savedRev == '₹5 Crore+' ? 'selected' : '' }}>₹5 Crore+</option>
                            </select>
                        </div>
                        <div class="career-field">
                            <label>Owner / GM exposure <small class="text-muted" style="font-size: 12px; font-weight: normal;">(optional)</small></label>
                            <select name="owner_exposure">
                                <option value="">Select...</option>
                                <option value="Daily" {{ $savedOwnerExp == 'Daily' ? 'selected' : '' }}>Daily</option>
                                <option value="Weekly" {{ $savedOwnerExp == 'Weekly' ? 'selected' : '' }}>Weekly</option>
                                <option value="Monthly" {{ $savedOwnerExp == 'Monthly' ? 'selected' : '' }}>Monthly</option>
                                <option value="Quarterly" {{ $savedOwnerExp == 'Quarterly' ? 'selected' : '' }}>Quarterly</option>
                            </select>
                        </div>
                    </div>

                    <!-- Experience Tags -->
                    <div class="career-section experience-section">
                        <h4 class="career-title">Experience tags <small class="text-muted" style="font-size: 13px; font-weight: normal;">(optional)</small></h4>
                        @php
                            $savedExpTags = $jobSeeker->scope_highlights ?? [];
                            $expTagOptions = ['Cost responsibility', 'Pre-opening', 'Turnaround', 'Brand / Franchise', 'Boutique / Resort'];
                        @endphp
                        <div class="career-chip-group">
                            @foreach($expTagOptions as $opt)
                                <button type="button" class="career-chip {{ in_array($opt, (array)$savedExpTags) ? 'active' : '' }}">{{ $opt }}</button>
                            @endforeach
                        </div>
                        <p class="career-note">Tap any that apply.</p>
                    </div>

                    <!-- Footer -->
                    <div class="profile-footer">
                        <button type="button" class="btn-light" id="backStep1">
                            <i class="fa-solid fa-arrow-left"></i>
                            Back
                        </button>
                        <div class="footer-right">
                            <button type="button" class="btn-outline">
                                <i class="fa-regular fa-floppy-disk"></i>
                                Save draft
                            </button>
                            <button type="button" class="btn-primary" id="continueStep3">
                                Continue
                                <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- ========================= -->
            <!-- Step 3 -->
            <!-- ========================= -->
            <div id="step3" class="profile-step">
                <form class="profile-form">
                    <div class="system-header">
                        <h3>Where do you perform best?</h3>
                    </div>

                    <div class="system-option-list">
                        <!-- Option 1 -->
                        <label class="system-option">
                            <input type="radio" name="system_type">
                            <span class="system-radio"></span>
                            <div class="system-text">
                                Ready systems with clear SOPs — <strong>(System follower)</strong>
                            </div>
                        </label>

                        <!-- Option 2 -->
                        <label class="system-option active">
                            <input type="radio" name="system_type" checked>
                            <span class="system-radio"></span>
                            <div class="system-text">
                                Systems exist but need improvement — <strong>(System improver)</strong>
                            </div>
                        </label>

                        <!-- Option 3 -->
                        <label class="system-option">
                            <input type="radio" name="system_type">
                            <span class="system-radio"></span>
                            <div class="system-text">
                                Systems need to be built from scratch — <strong>(System builder)</strong>
                            </div>
                        </label>

                        <!-- Option 4 -->
                        <label class="system-option">
                            <input type="radio" name="system_type">
                            <span class="system-radio"></span>
                            <div class="system-text">
                                Chaotic property needing stabilisation — <strong>(Chaos stabiliser)</strong>
                            </div>
                        </label>

                        <!-- Option 5 -->
                        <label class="system-option">
                            <input type="radio" name="system_type">
                            <span class="system-radio"></span>
                            <div class="system-text">
                                Brand-standard mature hotel — <strong>(Brand-standard executor)</strong>
                            </div>
                        </label>

                        <!-- Option 6 -->
                        <label class="system-option">
                            <input type="radio" name="system_type">
                            <span class="system-radio"></span>
                            <div class="system-text">
                                Owner-driven entrepreneurial hotel — <strong>(Entrepreneurial operator)</strong>
                            </div>
                        </label>

                        <!-- Option 7 -->
                        <label class="system-option">
                            <input type="radio" name="system_type">
                            <span class="system-radio"></span>
                            <div class="system-text">
                                Boutique / experience-led resort — <strong>(Luxury experience curator)</strong>
                            </div>
                        </label>
                    </div>

                    <!-- Personality Tags -->
                    <div class="system-tags-section">
                        <h4 class="system-tag-title">Which two describe you best?</h4>
                        @php
                            $savedSystemTags = explode(', ', $jobSeeker->system_comfort_level ?? 'I can improve weak systems, I enjoy high guest interaction');
                            $sysTagOptions = ['I perform best in ready systems', 'I can improve weak systems', 'I can build systems from scratch', 'I can stabilise chaos', 'I can maintain brand standards', 'I work closely with owners', 'I prefer professional boundaries', 'I enjoy high guest interaction', 'I enjoy commercial pressure', 'I enjoy pre-opening work', 'I enjoy turnaround assignments'];
                        @endphp
                        <div class="system-tag-group">
                            @foreach($sysTagOptions as $opt)
                                <button type="button" class="system-tag {{ in_array($opt, (array)$savedSystemTags) ? 'active' : '' }}">{{ $opt }}</button>
                            @endforeach
                        </div>
                        <p class="system-note">Sets your primary &amp; secondary system personality.</p>
                    </div>

                    <!-- Footer -->
                    <div class="profile-footer">
                        <button type="button" class="btn-light" id="backStep2">
                            <i class="fa-solid fa-arrow-left"></i>
                            Back
                        </button>
                        <div class="footer-right">
                            <button type="button" class="btn-outline">
                                <i class="fa-regular fa-floppy-disk"></i>
                                Save draft
                            </button>
                            <button type="button" class="btn-primary" id="continueStep4">
                                Continue
                                <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- ========================= -->
            <!-- Step 4 -->
            <!-- ========================= -->
            <div id="step4" class="profile-step">
                <form class="profile-form">
                    <div class="workstyle-header">
                        <h3>Slide to where you naturally sit — no ideal score. <small class="text-muted" style="font-size: 14px; font-weight: normal;">(optional)</small></h3>
                    </div>

                    @php
                        $scores = $jobSeeker->workstyle_scores ?? [];
                    @endphp
                    <div class="workstyle-grid">
                        <!-- LEFT COLUMN -->
                        <div class="workstyle-column">
                            <div class="slider-card">
                                <label>Structure preference</label>
                                <input type="range" class="style-slider" data-key="structure_preference" min="0" max="100" value="{{ $scores['structure_preference'] ?? 55 }}">
                                <div class="slider-labels">
                                    <span>Flexible</span>
                                    <span>Needs structure</span>
                                </div>
                            </div>
                            <div class="slider-card">
                                <label>Speed vs process</label>
                                <input type="range" class="style-slider" data-key="speed_vs_process" min="0" max="100" value="{{ $scores['speed_vs_process'] ?? 60 }}">
                                <div class="slider-labels">
                                    <span>Process-led</span>
                                    <span>Fast &amp; decisive</span>
                                </div>
                            </div>
                            <div class="slider-card">
                                <label>Crisis tolerance</label>
                                <input type="range" class="style-slider" data-key="crisis_tolerance" min="0" max="100" value="{{ $scores['crisis_tolerance'] ?? 74 }}">
                                <div class="slider-labels">
                                    <span>Avoids crisis</span>
                                    <span>Calm in chaos</span>
                                </div>
                            </div>
                            <div class="slider-card">
                                <label>Cost sensitivity</label>
                                <input type="range" class="style-slider" data-key="cost_sensitivity" min="0" max="100" value="{{ $scores['cost_sensitivity'] ?? 66 }}">
                                <div class="slider-labels">
                                    <span>Spends freely</span>
                                    <span>Frugal &amp; sharp</span>
                                </div>
                            </div>
                            <div class="slider-card">
                                <label>Team empathy</label>
                                <input type="range" class="style-slider" data-key="team_empathy" min="0" max="100" value="{{ $scores['team_empathy'] ?? 79 }}">
                                <div class="slider-labels">
                                    <span>Task-first</span>
                                    <span>People-first</span>
                                </div>
                            </div>
                            <div class="slider-card">
                                <label>Local adaptability</label>
                                <input type="range" class="style-slider" data-key="local_adaptability" min="0" max="100" value="{{ $scores['local_adaptability'] ?? 70 }}">
                                <div class="slider-labels">
                                    <span>Corporate-only</span>
                                    <span>Local-savvy</span>
                                </div>
                            </div>
                        </div>

                        <!-- RIGHT COLUMN -->
                        <div class="workstyle-column">
                            <div class="slider-card">
                                <label>Owner interaction comfort</label>
                                <input type="range" class="style-slider" data-key="owner_interaction_comfort" min="0" max="100" value="{{ $scores['owner_interaction_comfort'] ?? 75 }}">
                                <div class="slider-labels">
                                    <span>Prefers distance</span>
                                    <span>Loves owner contact</span>
                                </div>
                            </div>
                            <div class="slider-card">
                                <label>Autonomy comfort</label>
                                <input type="range" class="style-slider" data-key="autonomy_comfort" min="0" max="100" value="{{ $scores['autonomy_comfort'] ?? 56 }}">
                                <div class="slider-labels">
                                    <span>Likes direction</span>
                                    <span>Wants autonomy</span>
                                </div>
                            </div>
                            <div class="slider-card">
                                <label>Guest obsession</label>
                                <input type="range" class="style-slider" data-key="guest_obsession" min="0" max="100" value="{{ $scores['guest_obsession'] ?? 86 }}">
                                <div class="slider-labels">
                                    <span>Operational</span>
                                    <span>Guest-obsessed</span>
                                </div>
                            </div>
                            <div class="slider-card">
                                <label>Commercial pressure comfort</label>
                                <input type="range" class="style-slider" data-key="commercial_pressure_comfort" min="0" max="100" value="{{ $scores['commercial_pressure_comfort'] ?? 55 }}">
                                <div class="slider-labels">
                                    <span>Service-first</span>
                                    <span>Loves targets</span>
                                </div>
                            </div>
                            <div class="slider-card">
                                <label>Reporting maturity</label>
                                <input type="range" class="style-slider" data-key="reporting_maturity" min="0" max="100" value="{{ $scores['reporting_maturity'] ?? 70 }}">
                                <div class="slider-labels">
                                    <span>Informal</span>
                                    <span>Strong MIS</span>
                                </div>
                            </div>
                            <div class="slider-card">
                                <label>Remote-location comfort</label>
                                <input type="range" class="style-slider" data-key="remote_location_comfort" min="0" max="100" value="{{ $scores['remote_location_comfort'] ?? 60 }}">
                                <div class="slider-labels">
                                    <span>City-only</span>
                                    <span>Anywhere</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="profile-footer">
                        <button type="button" class="btn-light" id="backStep3">
                            <i class="fa-solid fa-arrow-left"></i>
                            Back
                        </button>
                        <div class="footer-right">
                            <button type="button" class="btn-outline">
                                <i class="fa-regular fa-floppy-disk"></i>
                                Save draft
                            </button>
                            <button type="button" class="btn-primary" id="continueStep5">
                                Continue
                                <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- ========================= -->
            <!-- Step 5 -->
            <!-- ========================= -->
            <div id="step5" class="profile-step">
                <form class="profile-form">
                    <div class="preference-header">
                        <h3>Preferred property types <small class="text-muted" style="font-size: 14px; font-weight: normal;">(optional)</small></h3>
                    </div>

                    @php
                        $savedHotelTypes = $jobSeeker->preferred_hotel_types ?? [];
                        $allHotelTypes = ['Business Hotel', 'Budget Hotel', 'Mid-Market Hotel', 'Boutique Resort', 'Wildlife Resort', 'Luxury Resort', 'Wedding Resort', 'Heritage Hotel', 'Highway Hotel', 'Pilgrimage Hotel', 'Wellness Retreat', 'Pre-opening Hotel', 'Turnaround Property'];
                    @endphp
                    <div class="property-chip-group">
                        @foreach($allHotelTypes as $hType)
                            <button type="button" class="property-chip {{ in_array($hType, (array)$savedHotelTypes) ? 'active' : '' }}">{{ $hType }}</button>
                        @endforeach
                    </div>
                    <p class="preference-note">Select a few, then pick your top 2 below.</p>

                    <!-- Top 2 Choices -->
                    <div class="top-choice-section">
                        <h4 class="top-choice-title">Choose your top 2 <small class="text-muted" style="font-size: 13px; font-weight: normal;">(optional)</small></h4>
                        @php
                            $savedTopChoices = $jobSeeker->top_career_priorities ?? [];
                        @endphp
                        <div class="top-choice-selected" data-initial-choices="{{ json_encode($savedTopChoices) }}">
                            @foreach($savedTopChoices as $topH)
                                <button type="button" class="top-choice-chip active">{{ $topH }}</button>
                            @endforeach
                        </div>
                        <p class="top-choice-note">From the ones you selected above.</p>
                    </div>

                    <!-- Footer -->
                    <div class="profile-footer">
                        <button type="button" class="btn-light" id="backStep4">
                            <i class="fa-solid fa-arrow-left"></i>
                            Back
                        </button>
                        <div class="footer-right">
                            <button type="button" class="btn-outline">
                                <i class="fa-regular fa-floppy-disk"></i>
                                Save draft
                            </button>
                            <button type="button" class="btn-primary" id="continueStep6">
                                Continue
                                <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- ========================= -->
            <!-- Step 6 -->
            <!-- ========================= -->
            <div id="step6" class="profile-step">
                <form class="profile-form">
                    <div class="growth-header">
                        <h3>Growth</h3>
                    </div>

                    <div class="growth-grid">
                        <div class="growth-field">
                            <label>Role you want next <span class="text-danger" style="color: #dc2626;">*</span></label>
                            @php
                                $currentNextRole = $jobSeeker->growth_role_next ?? '';
                            @endphp
                            <select name="growth_role_next" id="growthRoleNextSelect">
                                <option value="">Select...</option>
                                @if(isset($jobRoles) && count($jobRoles) > 0)
                                    @foreach($jobRoles as $jr)
                                        <option value="{{ $jr->name }}" data-category-id="{{ $jr->job_category_id }}" {{ $currentNextRole == $jr->name ? 'selected' : '' }}>{{ $jr->name }}</option>
                                    @endforeach
                                @else
                                    @php
                                        $roleNextOptions = ['Operations Manager', 'General Manager track', 'Executive Housekeeper', 'F&B Director', 'Front Office Manager', 'Same role, better property', 'HOD role', 'Senior HOD', 'Pre-opening leadership', 'Resort leadership', 'Commercial leadership'];
                                    @endphp
                                    @foreach($roleNextOptions as $rOpt)
                                        <option value="{{ $rOpt }}" {{ $currentNextRole == $rOpt ? 'selected' : '' }}>{{ $rOpt }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="growth-field">
                            <label>Property you'd like to grow with <small class="text-muted" style="font-size: 12px; font-weight: normal;">(optional)</small></label>
                            <input type="text" name="growth_property_target" value="{{ $jobSeeker->growth_property_target ?? '' }}" placeholder="A growth-stage resort building its systems">
                        </div>
                    </div>

                    <!-- What brings your best -->
                    <div class="growth-section" data-section="what_brings_best">
                        <h4 class="growth-title">What brings your best? <small class="text-muted" style="font-size: 13px; font-weight: normal;">(optional)</small></h4>
                        @php
                            $savedBringsBest = $jobSeeker->what_brings_best ?? [];
                            $bringsBestOptions = ['Clear systems', 'High autonomy', 'Owner trust', 'Strong team', 'Guest interaction', 'Commercial targets', 'Creative freedom', 'Training culture', 'Luxury service environment', 'Challenging turnaround'];
                        @endphp
                        <div class="growth-chip-group">
                            @foreach($bringsBestOptions as $opt)
                                <button type="button" class="growth-chip {{ in_array($opt, (array)$savedBringsBest) ? 'active' : '' }}">{{ $opt }}</button>
                            @endforeach
                        </div>
                        <p class="growth-note">Select all that apply.</p>
                    </div>

                    <!-- What drains you -->
                    <div class="growth-section" data-section="what_drains_you">
                        <h4 class="growth-title">What drains you? <small class="text-muted" style="font-size: 13px; font-weight: normal;">(optional)</small></h4>
                        @php
                            $savedDrains = $jobSeeker->what_drains_you ?? [];
                            $drainsOptions = ['Unclear authority', 'Daily blame culture', 'No systems', 'No owner alignment', 'Poor staff discipline', 'Remote location', 'Excessive reporting', 'No growth path', 'Weak ethics', 'Constant firefighting'];
                        @endphp
                        <div class="growth-chip-group">
                            @foreach($drainsOptions as $opt)
                                <button type="button" class="growth-chip {{ in_array($opt, (array)$savedDrains) ? 'active' : '' }}">{{ $opt }}</button>
                            @endforeach
                        </div>
                        <p class="growth-note">Select all that apply.</p>
                    </div>

                    <!-- Non Negotiables -->
                    <div class="growth-section" data-section="non_negotiables">
                        <h4 class="growth-title">Non-negotiables <small class="text-muted" style="font-size: 13px; font-weight: normal;">(optional)</small></h4>
                        @php
                            $savedNonNeg = $jobSeeker->non_negotiables ?? [];
                            $nonNegOptions = ['Salary', 'Accommodation', 'Family relocation', 'Weekly off', 'Ethical work culture', 'Role clarity', 'Owner respect', 'Growth path', 'Location', 'Work-life balance'];
                        @endphp
                        <div class="growth-chip-group">
                            @foreach($nonNegOptions as $opt)
                                <button type="button" class="growth-chip {{ in_array($opt, (array)$savedNonNeg) ? 'active' : '' }}">{{ $opt }}</button>
                            @endforeach
                        </div>
                        <p class="growth-note">Select all that apply.</p>
                    </div>

                    <!-- Notes -->
                    <div class="growth-message">
                        <label>Anything hotels should know before considering you? <small class="text-muted" style="font-size: 12px; font-weight: normal;">(optional)</small></label>
                        <textarea rows="4" name="notes" placeholder="Limited wildlife exposure but strong on guest recovery and team discipline.">{{ $jobSeeker->notes ?? '' }}</textarea>
                    </div>

                    <!-- Footer -->
                    <div class="profile-footer">
                        <button type="button" class="btn-light" id="backStep5">
                            <i class="fa-solid fa-arrow-left"></i>
                            Back
                        </button>
                        <div class="footer-right">
                            <button type="button" class="btn-outline">
                                <i class="fa-regular fa-floppy-disk"></i>
                                Save draft
                            </button>
                            <button type="button" class="btn-primary" id="continueStep7">
                                Continue
                                <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- ========================= -->
            <!-- Step 7 -->
            <!-- ========================= -->
            <div id="step7" class="profile-step">
                <form class="profile-form" id="submitBtn">
                    <div class="privacy-header">
                        <h3>Who can see this profile?</h3>
                    </div>

                    <!-- Privacy Toggle List -->
                    @php
                        $pSettings = $jobSeeker->privacy_settings ?? [];
                        $visMode = $jobSeeker->visibility_mode ?? 'approval_required';
                    @endphp
                    <div class="privacy-toggle-list">
                        <div class="privacy-toggle-item">
                            <span>Show full name (off = initials only)</span>
                            <label class="privacy-switch">
                                <input type="checkbox" name="privacy_show_full_name" {{ ($pSettings['show_full_name'] ?? false) ? 'checked' : '' }}>
                                <span class="privacy-slider"></span>
                            </label>
                        </div>
                        <div class="privacy-toggle-item">
                            <span>Show phone / email before permission</span>
                            <label class="privacy-switch">
                                <input type="checkbox" name="privacy_show_contact" {{ ($pSettings['show_contact'] ?? false) ? 'checked' : '' }}>
                                <span class="privacy-slider"></span>
                            </label>
                        </div>
                        <div class="privacy-toggle-item">
                            <span>Show current employer</span>
                            <label class="privacy-switch">
                                <input type="checkbox" name="privacy_show_employer" {{ ($pSettings['show_employer'] ?? false) ? 'checked' : '' }}>
                                <span class="privacy-slider"></span>
                            </label>
                        </div>
                        <div class="privacy-toggle-item">
                            <span>Show salary expectation</span>
                            <label class="privacy-switch">
                                <input type="checkbox" name="privacy_show_salary" {{ ($pSettings['show_salary'] ?? true) ? 'checked' : '' }}>
                                <span class="privacy-slider"></span>
                            </label>
                        </div>
                        <div class="privacy-toggle-item">
                            <span>Show references before final stage</span>
                            <label class="privacy-switch">
                                <input type="checkbox" name="privacy_show_references" {{ ($pSettings['show_references'] ?? false) ? 'checked' : '' }}>
                                <span class="privacy-slider"></span>
                            </label>
                        </div>
                    </div>

                    <div class="privacy-divider"></div>

                    <!-- Visibility Options -->
                    <h4 class="visibility-title">Visibility mode</h4>
                    <div class="visibility-options">
                        <label class="visibility-card {{ $visMode == 'open_selected' ? 'active' : '' }}">
                            <input type="radio" name="visibility" value="open_selected" {{ $visMode == 'open_selected' ? 'checked' : '' }}>
                            <span class="visibility-radio"></span>
                            <div class="visibility-content">
                                <strong>Open to selected hotels</strong>
                                <small>Shareable with hotels you approve.</small>
                            </div>
                        </label>
                        <label class="visibility-card {{ $visMode == 'insight_reviewed' ? 'active' : '' }}">
                            <input type="radio" name="visibility" value="insight_reviewed" {{ $visMode == 'insight_reviewed' ? 'checked' : '' }}>
                            <span class="visibility-radio"></span>
                            <div class="visibility-content">
                                <strong>Insight-reviewed only</strong>
                                <small>Only the advisory desk sees your full profile.</small>
                            </div>
                        </label>
                        <label class="visibility-card {{ $visMode == 'anonymous_preview' ? 'active' : '' }}">
                            <input type="radio" name="visibility" value="anonymous_preview" {{ $visMode == 'anonymous_preview' ? 'checked' : '' }}>
                            <span class="visibility-radio"></span>
                            <div class="visibility-content">
                                <strong>Anonymous profile preview</strong>
                                <small>Hotels see an anonymised summary first.</small>
                            </div>
                        </label>
                        <label class="visibility-card {{ $visMode == 'approval_required' ? 'active' : '' }}">
                            <input type="radio" name="visibility" value="approval_required" {{ $visMode == 'approval_required' ? 'checked' : '' }}>
                            <span class="visibility-radio"></span>
                            <div class="visibility-content">
                                <strong>Share only after approval</strong>
                                <small>Every share needs your explicit approval.</small>
                            </div>
                        </label>
                        <label class="visibility-card {{ $visMode == 'fully_private' ? 'active' : '' }}">
                            <input type="radio" name="visibility" value="fully_private" {{ $visMode == 'fully_private' ? 'checked' : '' }}>
                            <span class="visibility-radio"></span>
                            <div class="visibility-content">
                                <strong>Fully private / not searchable</strong>
                                <small>Hidden from all matching.</small>
                            </div>
                        </label>
                    </div>

                    <!-- Consent -->
                    <div class="privacy-consent-wrapper">
                        <label class="privacy-consent">
                            <input type="checkbox" name="consent_agreed" value="1" {{ ($jobSeeker->consent_agreed ?? true) ? 'checked' : '' }}>
                            <span class="privacy-check"></span>
                            <div class="privacy-consent-text">
                                <strong>I agree that my profile may be used by Insight to assess fit and shared only with selected hotels after my approval.</strong>
                                <small>AI assists with summaries. Humans review all matches. You can withdraw consent anytime.</small>
                            </div>
                        </label>
                        <div id="consentErrorContainer"></div>
                    </div>

                    <!-- Footer -->
                    <div class="profile-footer">
                        <button type="button" class="btn-light" id="backStep6">
                            <i class="fa-solid fa-arrow-left"></i>
                            Back
                        </button>
                        <div class="footer-right">
                            <button type="button" class="btn-outline">
                                <i class="fa-regular fa-floppy-disk"></i>
                                Save draft
                            </button>
                            <button type="submit" class="btn-primary">
                                Save Profile
                                <i class="fa-solid fa-circle-check"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>

        </div>

    </div>

</section>

<!-- Local Javascript Wizard -->
<script>
    window.allJobRoles = @json($jobRoles ?? []);
    window.allJobCategories = @json($departments ?? []);
    window.savedCurrentDesignation = @json($jobSeeker->current_designation ?? '');
    window.savedGrowthRoleNext = @json($jobSeeker->growth_role_next ?? '');

    function previewProfileImage(event) {
        var reader = new FileReader();
        reader.onload = function(){
            var output = document.getElementById('profile_image_preview');
            output.src = reader.result;
            document.getElementById('profile_image_preview_container').style.display = 'block';
        };
        if(event.target.files[0]) {
            reader.readAsDataURL(event.target.files[0]);
        }
    }
</script>
<script src="{{ asset('admin/assets/js/profile.js') }}"></script>
