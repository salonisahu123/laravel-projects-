@php
    
    $isWebUser = Auth::guard('web')->check();

    $authUser = $isWebUser
        ? Auth::guard('web')->user()
        : Auth::guard('job_seeker')->user();

    $activeRoles = $authUser?->roles
        ? $authUser->roles
            ->filter(function ($role) {
                return $role->status
                    && ($role->pivot->status ?? false);
            })
            ->values()
        : collect();

    $roleSlugs = $activeRoles
        ->pluck('slug')
        ->filter()
        ->values()
        ->toArray();

    $categorySlugs = $activeRoles
        ->map(fn ($role) => $role->roleCategory?->slug)
        ->filter()
        ->unique()
        ->values()
        ->toArray();

    /*
    |--------------------------------------------------------------------------
    | Main roles
    |--------------------------------------------------------------------------
    */

    $isSuperAdmin = in_array('super-admin', $roleSlugs);

    $isJobSeeker = in_array('job-seeker', $roleSlugs)
        || in_array('job_seeker', $roleSlugs)
        || Auth::guard('job_seeker')->check()
        || ($authUser?->registration_type === 'job_seeker' || $authUser?->registration_type === 'job-seeker')
        || ($authUser?->user_slug === 'job_seeker' || $authUser?->user_slug === 'job-seeker');

    $isRecruiter =
        in_array('recruiter', $roleSlugs)
        || in_array('employer', $roleSlugs)
        || in_array('hr-manager', $roleSlugs)
        || in_array('placement-agency', $roleSlugs);
        
    $isPropertyOwner = in_array('property-owner', $roleSlugs);
    $isPropertyBuyer = in_array('property-buyer', $roleSlugs);
    $isPropertyBroker = in_array('property-broker', $roleSlugs);
    $isPropertyConsultant = in_array('property-consultant', $roleSlugs);
    $isHotelOperator = in_array('hotel-operator', $roleSlugs);
    $isHotelDeveloper = in_array('hotel-developer', $roleSlugs);
    $isInvestor = in_array('investor', $roleSlugs);

    $isAssetSeller = in_array('asset-seller', $roleSlugs);
    $isAssetBuyer = in_array('asset-buyer', $roleSlugs);
    $isAssetDealer = in_array('asset-dealer', $roleSlugs);
    $isProcurementConsultant = in_array('procurement-consultant', $roleSlugs);

    $canAddProperty =
        $isSuperAdmin
        || $isPropertyOwner
        || $isPropertyBroker
        || $isPropertyConsultant
        || $isHotelOperator
        || $isHotelDeveloper
        || $isInvestor;
        
    $canPostJobs =
        $isSuperAdmin
        || $isRecruiter;

    /*
    |--------------------------------------------------------------------------
    | Role categories
    |--------------------------------------------------------------------------
    */

    $hasAssetRegistration = $authUser?->id
        ? \App\Models\AssetRegistration::where('auth_id', $authUser->id)->exists()
        : false;

    $isAssetUser =
        in_array('hotel-assets', $categorySlugs)
        || $isAssetSeller
        || $isAssetBuyer
        || $isAssetDealer
        || $isProcurementConsultant
        || $hasAssetRegistration;

    $isPropertyUser =
        in_array('hotel-property', $categorySlugs)
        || $isPropertyOwner
        || $isPropertyBuyer
        || $isPropertyBroker
        || $isPropertyConsultant
        || $isHotelOperator
        || $isHotelDeveloper
        || $isInvestor;

    $hasVendorService =
        $isSuperAdmin
        || in_array('vendor-services', $categorySlugs)
        || in_array('vendor', $roleSlugs);

    $hasHotelAssets =
        $isSuperAdmin
        || $isAssetUser;

    $hasHotelProperty =
        $isSuperAdmin
        || ($isPropertyUser && !$isAssetUser);

    $hasHumanTalent =
        $isSuperAdmin
        || in_array('human-talent', $categorySlugs)
        || $isRecruiter
        || $isJobSeeker;
@endphp

<nav class="sidebar sidebar-offcanvas ib-sidebar" id="sidebar">

    <div class="ib-sidebar-inner">

        <ul class="nav ib-sidebar-nav" id="sidebarAccordion">

            {{-- Dashboard --}}
            <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                   href="{{ route('dashboard') }}">
                    <span class="ib-menu-icon">
                        <i class="fa-solid fa-table-cells-large"></i>
                    </span>
                    <span class="menu-title">
                        Dashboard
                    </span>
                </a>
            </li>

            {{-- My Profile (Hidden for Vendor because they have a specific Vendor Profile below) --}}
            @if(!in_array('vendor', $roleSlugs))
            <li class="nav-item {{ request()->routeIs('profile.*') || request()->routeIs('my-profile.*') ? 'active' : '' }}">
                <a class="nav-link {{ request()->routeIs('profile.*') || request()->routeIs('my-profile.*') ? 'active' : '' }}"
                   href="{{ $isJobSeeker ? route('my-profile.index', ['tab' => 'overviewPage']) : route('profile.index') }}">
                    <span class="ib-menu-icon">
                        <i class="fa-solid fa-user-gear"></i>
                    </span>
                    <span class="menu-title">
                        My Profile
                    </span>
                </a>
            </li>
            @endif

            {{-- Super Admin Access Control (Standalone) --}}
            @if($isSuperAdmin)

                {{-- Role Categories --}}
                <li class="nav-item {{ request()->routeIs('role-categories.*') ? 'active' : '' }}">
                    <a class="nav-link {{ request()->routeIs('role-categories.*') ? 'active' : '' }}"
                       href="{{ route('role-categories.index') }}">
                        <span class="ib-menu-icon">
                            <i class="fa-solid fa-layer-group"></i>
                        </span>
                        <span class="menu-title">Role Categories</span>
                    </a>
                </li>

                {{-- Roles --}}
                <li class="nav-item {{ request()->routeIs('roles.*') ? 'active' : '' }}">
                    <a class="nav-link {{ request()->routeIs('roles.*') ? 'active' : '' }}"
                       href="{{ route('roles.index') }}">
                        <span class="ib-menu-icon">
                            <i class="fa-regular fa-user"></i>
                        </span>
                        <span class="menu-title">Roles</span>
                    </a>
                </li>

                {{-- Permissions --}}
                <li class="nav-item {{ request()->routeIs('permissions.*') ? 'active' : '' }}">
                    <a class="nav-link {{ request()->routeIs('permissions.*') ? 'active' : '' }}"
                       href="{{ route('permissions.index') }}">
                        <span class="ib-menu-icon">
                            <i class="fa-solid fa-key"></i>
                        </span>
                        <span class="menu-title">Permissions</span>
                    </a>
                </li>

                {{-- Labels --}}
                <li class="nav-item {{ request()->routeIs('labels.*') ? 'active' : '' }}">
                    <a class="nav-link {{ request()->routeIs('labels.*') ? 'active' : '' }}"
                       href="{{ route('labels.index') }}">
                        <span class="ib-menu-icon">
                            <i class="fa-solid fa-tags"></i>
                        </span>
                        <span class="menu-title">Labels</span>
                    </a>
                </li>

            @endif

            {{-- Vendor Services (Standalone) --}}
            @if($hasVendorService)
                <li class="nav-item {{ request()->routeIs('vendors.*') ? 'active' : '' }}">
                    <a class="nav-link {{ request()->routeIs('vendors.*') ? 'active' : '' }}"
                       href="{{ route('vendors.index') }}">
                        <span class="ib-menu-icon">
                            <i class="fa-regular fa-building"></i>
                        </span>
                        <span class="menu-title">
                            {{ in_array('vendor', $roleSlugs) ? 'My Profile' : 'Vendor Management' }}
                        </span>
                    </a>
                </li>
            @endif


            {{-- ============================================================
                 1. HOTEL PROPERTY DROPDOWN
            ============================================================ --}}
            @if($hasHotelProperty)

                @php
                    $hotelPropertyActive =
                        request()->routeIs('property-categories.*')
                        || request()->routeIs('property-themes.*')
                        || request()->routeIs('labels.*')
                        || request()->routeIs('property-registrations.*')
                        || request()->routeIs('hotel-property.*')
                        || request()->routeIs('property-interests.*');
                @endphp

                <li class="nav-item {{ $hotelPropertyActive ? 'active' : '' }}">

                    <a class="nav-link collapsed {{ $hotelPropertyActive ? 'active' : '' }}"
                       data-bs-toggle="collapse"
                       href="#hotelPropertyMenu"
                       role="button"
                       aria-expanded="{{ $hotelPropertyActive ? 'true' : 'false' }}"
                       aria-controls="hotelPropertyMenu">

                        <span class="ib-menu-icon">
                            <i class="fa-solid fa-hotel"></i>
                        </span>
                        <span class="menu-title">Hotel Property</span>
                        <i class="fa-solid fa-chevron-right menu-arrow"></i>
                    </a>

                    <div class="collapse ib-submenu-collapse {{ $hotelPropertyActive ? 'show' : '' }}"
                         id="hotelPropertyMenu"
                         data-bs-parent="#sidebarAccordion">

                        <ul class="nav flex-column sub-menu">

                            {{-- Super Admin Property Masters --}}
                            @if($isSuperAdmin)

                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('property-categories.*') ? 'active' : '' }}"
                                       href="{{ route('property-categories.index') }}">
                                        Property Category
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('property-themes.*') ? 'active' : '' }}"
                                       href="{{ route('property-themes.index') }}">
                                        Property Themes
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('property-registrations.*') ? 'active' : '' }}"
                                       href="{{ route('property-registrations.index') }}">
                                        Property Owner Registrations
                                    </a>
                                </li>

                            @endif

                            {{-- Property Buyer vs Owner/Admin --}}
                            @if($isPropertyBuyer && !$isSuperAdmin)

                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('frontend.property.marketplace') }}">
                                        Browse Properties
                                    </a>
                                </li>

                            @else

                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('hotel-property.property-listings.index') || request()->routeIs('hotel-property.property-listings.show') || request()->routeIs('hotel-property.property-listings.edit') ? 'active' : '' }}"
                                       href="{{ route('hotel-property.property-listings.index') }}">
                                        {{ $isSuperAdmin ? 'Property List' : 'My Properties' }}
                                    </a>
                                </li>

                            @endif

                            {{-- Property Enquiries --}}
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('hotel-property.property-enquiries.*') ? 'active' : '' }}"
                                   href="{{ route('hotel-property.property-enquiries.index') }}">
                                    Property Enquiries
                                </a>
                            </li>

                            {{-- Register Interests --}}
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('property-interests.*') ? 'active' : '' }}"
                                   href="{{ route('property-interests.index') }}">
                                    Register Interests
                                </a>
                            </li>

                            {{-- Consultants (Super Admin) - Commented for backup
                            @if($isSuperAdmin)
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('hotel-property.consultants.*') ? 'active' : '' }}"
                                       href="{{ route('hotel-property.consultants.index') }}">
                                        Consultants
                                    </a>
                                </li>
                            @endif
                            --}}

                        </ul>

                    </div>

                </li>

            @endif


            {{-- ============================================================
                 2. HOTEL ASSETS DROPDOWN
            ============================================================ --}}
            @if($hasHotelAssets)

                @php
                    $hotelAssetsActive =
                        request()->routeIs('asset-categories.*')
                        || request()->routeIs('asset-subcategories.*')
                        || request()->routeIs('asset-types.*')
                        || request()->routeIs('hotel-assets.*')
                        || request()->routeIs('asset-registrations.*')
                        || request()->routeIs('asset-buy-interests.*');
                @endphp

                <li class="nav-item {{ $hotelAssetsActive ? 'active' : '' }}">

                    <a class="nav-link collapsed {{ $hotelAssetsActive ? 'active' : '' }}"
                       data-bs-toggle="collapse"
                       href="#hotelAssetsMenu"
                       role="button"
                       aria-expanded="{{ $hotelAssetsActive ? 'true' : 'false' }}"
                       aria-controls="hotelAssetsMenu">

                        <span class="ib-menu-icon">
                            <i class="fa-solid fa-boxes-stacked"></i>
                        </span>
                        <span class="menu-title">Hotel Assets</span>
                        <i class="fa-solid fa-chevron-right menu-arrow"></i>
                    </a>

                    <div class="collapse ib-submenu-collapse {{ $hotelAssetsActive ? 'show' : '' }}"
                         id="hotelAssetsMenu"
                         data-bs-parent="#sidebarAccordion">

                        <ul class="nav flex-column sub-menu">

                            {{-- Super Admin Asset Masters --}}
                            @if($isSuperAdmin)

                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('asset-categories.*') ? 'active' : '' }}"
                                       href="{{ route('asset-categories.index') }}">
                                        Asset Category
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('asset-subcategories.*') ? 'active' : '' }}"
                                       href="{{ route('asset-subcategories.index') }}">
                                        Asset Subcategories
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('asset-types.*') ? 'active' : '' }}"
                                       href="{{ route('asset-types.index') }}">
                                        Asset Types
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('asset-registrations.*') ? 'active' : '' }}"
                                       href="{{ route('asset-registrations.index') }}">
                                        Asset Owner Registrations
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('asset-buy-interests.*') ? 'active' : '' }}"
                                       href="{{ route('asset-buy-interests.index') }}">
                                        Looking To Buy
                                    </a>
                                </li>

                            @endif

                            {{-- Asset Buyer vs Seller/Admin --}}
                            @if($isAssetBuyer && !$isSuperAdmin)

                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('frontend.asset.marketplace') }}">
                                        Browse Assets
                                    </a>
                                </li>

                            @else

                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('hotel-assets.asset-listings.*') ? 'active' : '' }}"
                                       href="{{ route('hotel-assets.asset-listings.index') }}">
                                        {{ $isSuperAdmin ? 'Asset List' : 'My Assets' }}
                                    </a>
                                </li>

                            @endif

                            {{-- Asset Enquiries --}}
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('hotel-assets.asset-enquiries.*') ? 'active' : '' }}"
                                   href="{{ route('hotel-assets.asset-enquiries.index') }}">
                                    Asset Enquiries
                                </a>
                            </li>

                            {{-- Super Admin Sellers & Buyers - Commented for backup
                            @if($isSuperAdmin)

                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('hotel-assets.asset-sellers.*') ? 'active' : '' }}"
                                       href="{{ route('hotel-assets.asset-sellers.index') }}">
                                        Asset Sellers
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('hotel-assets.asset-buyers.*') ? 'active' : '' }}"
                                       href="{{ route('hotel-assets.asset-buyers.index') }}">
                                        Asset Buyers
                                    </a>
                                </li>

                            @endif
                            --}}

                        </ul>

                    </div>

                </li>

            @endif


            {{-- ============================================================
                 3. HUMAN TALENT DROPDOWN
            ============================================================ --}}
            @if($hasHumanTalent)

                @php
                    $humanTalentActive =
                        request()->routeIs('job-portal.*');
                @endphp

                <li class="nav-item {{ $humanTalentActive ? 'active' : '' }}">

                    <a class="nav-link collapsed {{ $humanTalentActive ? 'active' : '' }}"
                       data-bs-toggle="collapse"
                       href="#humanTalentMenu"
                       role="button"
                       aria-expanded="{{ $humanTalentActive ? 'true' : 'false' }}"
                       aria-controls="humanTalentMenu">

                        <span class="ib-menu-icon">
                            <i class="fa-solid fa-users"></i>
                        </span>
                        <span class="menu-title">Human Talent</span>
                        <i class="fa-solid fa-chevron-right menu-arrow"></i>
                    </a>

                    <div class="collapse ib-submenu-collapse {{ $humanTalentActive ? 'show' : '' }}"
                         id="humanTalentMenu"
                         data-bs-parent="#sidebarAccordion">

                        <ul class="nav flex-column sub-menu">

                            {{-- Super Admin Masters & User Registrations --}}
                            @if($isSuperAdmin)

                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('job-portal.job-categories.*') ? 'active' : '' }}"
                                       href="{{ route('job-portal.job-categories.index') }}">
                                        Job Category
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('job-portal.job-roles.*') ? 'active' : '' }}"
                                       href="{{ route('job-portal.job-roles.index') }}">
                                        Job Roles
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('job-portal.job-recruiters.*') ? 'active' : '' }}"
                                       href="{{ route('job-portal.job-recruiters.index') }}">
                                        Recruiters
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('job-portal.job-seekers.*') ? 'active' : '' }}"
                                       href="{{ route('job-portal.job-seekers.index') }}">
                                        Job Seekers
                                    </a>
                                </li>

                            @endif

                            {{-- Job List --}}
                            @if($canPostJobs)
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('job-portal.job-listings.*') ? 'active' : '' }}"
                                       href="{{ route('job-portal.job-listings.index') }}">
                                        Job List
                                    </a>
                                </li>
                            @endif

                            {{-- Applied Jobs --}}
                            @if($isSuperAdmin || $isRecruiter || $isJobSeeker)
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('job-portal.applied-jobs.*') ? 'active' : '' }}"
                                       href="{{ route('job-portal.applied-jobs.index') }}">
                                        Applied Jobs
                                    </a>
                                </li>
                            @endif

                        </ul>

                    </div>

                </li>

            @endif

        </ul>

    </div>

</nav>