@php
    $isWebUser = Auth::guard('web')->check();
    $isJobSeeker = !$isWebUser
        && Auth::guard('job_seeker')->check();

    $currentUser = $isWebUser
        ? Auth::guard('web')->user()
        : Auth::guard('job_seeker')->user();

    $logoutRoute = $isWebUser
        ? route('logout')
        : route('job-seeker.logout');

    $accountType = $isWebUser
        ? 'Admin Account'
        : 'Job Seeker Account';
@endphp

<nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row ib-navbar">

    {{-- Brand --}}
    <div class="navbar-brand-wrapper ib-navbar-brand-wrapper">

        <a class="navbar-brand brand-logo ib-brand-logo"
           href="{{ route('dashboard') }}">

            <div class="ib-brand-mark">
                <i class="fa-solid fa-hotel"></i>
            </div>

            <div class="ib-brand-text">
                <div class="ib-brand-title-row">
                    <span class="ib-brand-title-dark">Insight</span>
                    <span class="ib-brand-title-green">by Harsh</span>
                </div>

                <span class="ib-brand-subtitle">
                    Hospitality Intelligence
                </span>
            </div>
        </a>

        <a class="navbar-brand brand-logo-mini ib-brand-logo-mini"
           href="{{ route('dashboard') }}">

            <div class="ib-brand-mark mini">
                <span>I</span>
            </div>
        </a>

    </div>

    {{-- Right Area --}}
    <div class="navbar-menu-wrapper ib-navbar-menu-wrapper">

        <button
            class="navbar-toggler ib-menu-toggle"
            type="button"
            data-toggle="minimize"
            aria-label="Toggle sidebar"
        >
            <span class="typcn typcn-th-menu"></span>
        </button>

        <ul class="navbar-nav ms-auto d-flex align-items-center flex-row ib-navbar-actions">

            <li class="nav-item nav-profile dropdown ib-profile-dropdown-wrap">

                <a
                    class="nav-link ib-profile-toggle"
                    href="#"
                    data-bs-toggle="dropdown"
                    id="profileDropdown"
                    aria-expanded="false"
                >
                    @php
                        $profileImg = null;
                        if ($currentUser) {
                            // Job Seekers store their profile image in the job_seekers table
                            $jobSeekerImg = \App\Models\JobSeeker::where('auth_id', $currentUser->id)->value('profile_image');
                            if (!empty($jobSeekerImg) && file_exists(public_path($jobSeekerImg))) {
                                $profileImg = $jobSeekerImg;
                            } 
                            // Everyone else (Recruiters, Vendors, Property Owners, Admins) stores it in users table
                            elseif (!empty($currentUser->profile_image) && file_exists(public_path($currentUser->profile_image))) {
                                $profileImg = $currentUser->profile_image;
                            }
                        }
                        $hasProfileImg = !empty($profileImg);
                    @endphp
                    @if($hasProfileImg)
                        <span class="ib-profile-avatar" style="background: transparent; border: 1px solid #103f35;">
                            <img src="{{ asset($profileImg) }}" alt="Profile" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">
                        </span>
                    @else
                        <span class="ib-profile-avatar">
                            {{ strtoupper(substr($currentUser?->name ?? 'U', 0, 1)) }}
                        </span>
                    @endif

                    <span class="ib-profile-name">
                        {{ $currentUser?->name ?? 'User' }}
                    </span>

                    <i class="fa-solid fa-chevron-down ib-profile-arrow"></i>
                </a>

                <div
                    class="dropdown-menu dropdown-menu-end navbar-dropdown ib-profile-dropdown"
                    aria-labelledby="profileDropdown"
                >
                    <div class="ib-dropdown-user">

                        <strong>
                            {{ $currentUser?->name ?? 'User' }}
                        </strong>

                        @if($currentUser?->email)
                            <small>
                                {{ $currentUser->email }}
                            </small>
                        @else
                            <small>
                                {{ $accountType }}
                            </small>
                        @endif

                        @if($currentUser?->email)
                            <small>
                                {{ $accountType }}
                            </small>
                        @endif

                    </div>

                    <div class="dropdown-divider"></div>

                    <a class="dropdown-item"
                       href="{{ route('dashboard') }}">

                        <i class="typcn typcn-home"></i>
                        Dashboard
                    </a>

                    <form method="POST"
                          action="{{ $logoutRoute }}">

                        @csrf

                        <button
                            type="submit"
                            class="dropdown-item border-0 bg-transparent w-100 text-start"
                        >
                            <i class="typcn typcn-eject text-danger"></i>
                            Logout
                        </button>

                    </form>

                </div>

            </li>

        </ul>

        <button
            class="navbar-toggler navbar-toggler-right d-lg-none align-self-center ib-mobile-menu-btn"
            type="button"
            data-toggle="offcanvas"
            aria-label="Open sidebar"
        >
            <span class="typcn typcn-th-menu"></span>
        </button>

    </div>

</nav>