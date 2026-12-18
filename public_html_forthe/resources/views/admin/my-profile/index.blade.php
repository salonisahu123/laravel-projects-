@extends('admin.layouts.app')

@section('title', 'My-Profile')

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'My Profile',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('dashboard')],
        ['name' => 'My Profile']
    ]
])

@push('css')
@endpush

<link rel="stylesheet" href="{{ asset('admin/assets/css/my-profile/home.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/assets/css/human-talent.css') }}">


@php
    $requestedTab = request('tab', null);
@endphp

<div class="ht-dashboard">

    <!-- ========================= -->
    <!-- TOP HEADER -->
    <!-- ========================= -->


    <!-- ========================= -->
    <!-- MAIN -->
    <!-- ========================= -->

    <div class="ht-container">

        <div class="dashboard-layout">


            <!-- ====================================== -->
            <!-- TABS TOP -->
            <!-- ====================================== -->

            <aside class="dashboard-sidebar">

                <ul>

                    <li>

                        <button
                            class="dashboard-tab {{ (!$requestedTab || $requestedTab === 'overviewPage') ? 'active' : '' }}"
                            data-target="overviewPage">

                            <i class="fa-solid fa-table-cells-large"></i>

                            <span>Overview</span>

                        </button>

                    </li>

                    <li>

                        <button
                            class="dashboard-tab {{ ($requestedTab === 'profilePage') ? 'active' : '' }}"
                            data-target="profilePage">

                            <i class="fa-regular fa-user"></i>

                            <span>Profile</span>

                        </button>

                    </li>

                    <li>

                        <button
                            class="dashboard-tab {{ ($requestedTab === 'achievementPage') ? 'active' : '' }}"
                            data-target="achievementPage">

                            <i class="fa-solid fa-award"></i>

                            <span>Achievements</span>

                        </button>

                    </li>

                    <li>

                        <button
                            class="dashboard-tab {{ ($requestedTab === 'preferencesPage') ? 'active' : '' }}"
                            data-target="preferencesPage">

                            <i class="fa-solid fa-sliders"></i>

                            <span>Preferences</span>

                        </button>

                    </li>

                    <li>

                        <button
                            class="dashboard-tab {{ ($requestedTab === 'sharingPage') ? 'active' : '' }}"
                            data-target="sharingPage">

                            <i class="fa-solid fa-shield-halved"></i>

                            <span>Sharing</span>

                        </button>

                    </li>

                    <li>

                        <button
                            class="dashboard-tab {{ ($requestedTab === 'previewPage') ? 'active' : '' }}"
                            data-target="previewPage">

                            <i class="fa-regular fa-eye"></i>

                            <span>Preview</span>

                        </button>

                    </li>

                    <li>

                        <button
                            class="dashboard-tab {{ ($requestedTab === 'opportunityPage') ? 'active' : '' }}"
                            data-target="opportunityPage">

                            <i class="fa-solid fa-code-branch"></i>

                            <span>Opportunities</span>

                        </button>

                    </li>

                    <li>

                        <button
                            class="dashboard-tab {{ ($requestedTab === 'settingPage') ? 'active' : '' }}"
                            data-target="settingPage">

                            <i class="fa-solid fa-gear"></i>

                            <span>Settings</span>

                        </button>

                    </li>

                    <li>

                        <a
                            href="{{ route('my-profile.show') }}"
                            class="dashboard-tab text-decoration-none"
                            style="display: flex; align-items: center;">

                            <i class="fa-solid fa-address-card"></i>

                            <span>View Profile</span>

                        </a>

                    </li>

                </ul>

            </aside>


            <!-- ====================================== -->
            <!-- CONTENT -->
            <!-- ====================================== -->

           <div class="dashboard-content">

    <!-- OVERVIEW -->
    <div id="overviewPage" class="dashboard-page {{ (!$requestedTab || $requestedTab === 'overviewPage') ? 'active-page' : '' }}">
        @include('admin.my-profile.partials.overview')
    </div>

    <!-- PROFILE -->
    <div id="profilePage" class="dashboard-page {{ ($requestedTab === 'profilePage') ? 'active-page' : '' }}">
        @include('admin.my-profile.partials.profile')
    </div>

    <!-- ACHIEVEMENTS -->
    <div id="achievementPage" class="dashboard-page {{ ($requestedTab === 'achievementPage') ? 'active-page' : '' }}">
        @include('admin.my-profile.partials.achievementpage')
    </div>

    <!-- PREFERENCES -->
    <div id="preferencesPage" class="dashboard-page {{ ($requestedTab === 'preferencesPage') ? 'active-page' : '' }}">
        @include('admin.my-profile.partials.preferencespage')
    </div>

    <!-- SHARING -->
    <div id="sharingPage" class="dashboard-page {{ ($requestedTab === 'sharingPage') ? 'active-page' : '' }}">
        @include('admin.my-profile.partials.sharingpage')
    </div>

    <!-- PREVIEW -->
    <div id="previewPage" class="dashboard-page {{ ($requestedTab === 'previewPage') ? 'active-page' : '' }}">
        @include('admin.my-profile.partials.previewpage')
    </div>

    <!-- OPPORTUNITIES -->
    <div id="opportunityPage" class="dashboard-page {{ ($requestedTab === 'opportunityPage') ? 'active-page' : '' }}">
        @include('admin.my-profile.partials.opportunitypage')
    </div>

    <!-- SETTINGS -->
    <div id="settingPage" class="dashboard-page {{ ($requestedTab === 'settingPage') ? 'active-page' : '' }}">
        {{-- Settings content --}}
    </div>

</div>

        </div>

    </div>

</div>

<script src="{{ asset('frontend/assets/js/human-talent.js') }}"></script>
<script>
    

document.addEventListener("DOMContentLoaded", function () {

    /*======================================
    Move Footer to the bottom of our content
    ======================================*/
    const footer = document.querySelector('footer') || document.querySelector('.main-footer') || document.querySelector('.footer');
    const targetContainer = document.querySelector('.ht-dashboard');
    if (footer && targetContainer) {
        targetContainer.appendChild(footer);
    }

    const tabs = document.querySelectorAll(".dashboard-tab");
    const pages = document.querySelectorAll(".dashboard-page");
    const links = document.querySelectorAll(".dashboard-tab-link");

    function openPage(targetId, shouldScroll = true) {
        if (!targetId) return;

        /* remove active */
        tabs.forEach(function (tab) {
            tab.classList.toggle("active", tab.dataset.target === targetId);
        });

        pages.forEach(function (page) {
            page.classList.toggle("active-page", page.id === targetId);
        });

        /* Save active tab in localStorage */
        localStorage.setItem('my_profile_active_tab', targetId);

        /* top scroll */
        if (shouldScroll) {
            window.scrollTo({
                top: 0,
                behavior: "smooth"
            });
        }
    }

    /*======================================
    Restore Saved Tab or URL Parameter on Page Load
    ======================================*/
    const urlParams = new URLSearchParams(window.location.search);
    const tabParam = urlParams.get('tab');
    const hashParam = window.location.hash ? window.location.hash.replace('#', '') : null;
    const savedTab = localStorage.getItem('my_profile_active_tab');

    if (tabParam && document.getElementById(tabParam)) {
        openPage(tabParam, false);
    } else if (hashParam && document.getElementById(hashParam)) {
        openPage(hashParam, false);
    } else if (savedTab && document.getElementById(savedTab)) {
        openPage(savedTab, false);
    }

    /*======================================
    Sidebar Click
    ======================================*/
    tabs.forEach(function (tab) {
        if (tab.dataset.target) {
            tab.addEventListener("click", function () {
                openPage(this.dataset.target);
            });
        }
    });

    /*======================================
    Other Buttons
    ======================================*/
    links.forEach(function (btn) {
        btn.addEventListener("click", function () {
            openPage(this.dataset.target);
        });
    });

});
</script>
@endsection
