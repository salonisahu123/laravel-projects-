@extends('frontend.layouts.app')

@section('title','Human Talent Dashboard')

@section('content')

<link rel="stylesheet" href="{{ asset('frontend/assets/css/human-talent.css') }}">
<style>
/*==================================================
 ROOT VARIABLES
==================================================*/

:root{

    --primary:#184C3A;
    --secondary:#B46A38;

    --bg:#F8F3EB;
    --card:#FFFFFF;

    --border:#E2D5C5;

    --text:#2F2A24;
    --muted:#7D756A;

    --shadow:0 10px 28px rgba(0,0,0,.06);

    --radius:14px;

}

/*==================================================
 RESET
==================================================*/

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{

    background:var(--bg);
    color:var(--text);

    font-family:"DM Sans",sans-serif;

    font-size:14px;
    line-height:1.5;

}

a{
    text-decoration:none;
}

ul{
    list-style:none;
}

img{
    max-width:100%;
    display:block;
}

/*==================================================
 CONTAINER
==================================================*/

.container{

    width:min(1320px,94%);
    margin:auto;

}

/*==================================================
 MAIN DASHBOARD
==================================================*/

.ht-dashboard{

    padding:82px 0 45px;

}

.dashboard-layout{

    display:grid;

    grid-template-columns:175px 1fr;

    gap:20px;

    align-items:start;

}

/*==================================================
 SIDEBAR
==================================================*/

.dashboard-sidebar{

    background:#fff;

    border:1px solid var(--border);

    border-radius:16px;

    padding:10px;

    box-shadow:0 6px 18px rgba(0,0,0,.05);

    position:sticky;

    top:20px;

}

.dashboard-sidebar ul{

    display:flex;

    flex-direction:column;

    gap:4px;

}

.dashboard-tab{

    width:100%;

    height:34px;

    display:flex;

    align-items:center;

    gap:10px;

    border:none;

    background:transparent;

    border-radius:10px;

    padding:0 12px;

    cursor:pointer;

    transition:.25s;

    color:#5D554D;

    font-size:12px;

    font-weight:600;

}

.dashboard-tab i{

    width:14px;

    text-align:center;

    font-size:12px;

}

.dashboard-tab:hover{

    background:#F3F0EA;

}

.dashboard-tab.active{

    background:#EEF2EC;

    color:var(--primary);

    font-weight:700;

}

/*==================================================
 CONTENT
==================================================*/

.dashboard-content{

    min-height:600px;

}

.dashboard-page{

    display:none;

    animation:fade .3s ease;

}

.dashboard-page.active-page{

    display:block;

}

@keyframes fade{

    from{

        opacity:0;

        transform:translateY(8px);

    }

    to{

        opacity:1;

        transform:none;

    }

}

/*==================================================
 BREADCRUMB
==================================================*/

.ht-breadcrumb{

    display:flex;

    align-items:center;

    gap:8px;

    color:#8E8478;

    margin-bottom:10px;

    font-size:11px;

}

.ht-breadcrumb strong{

    color:var(--primary);

}

/*==================================================
 PAGE HEADER
==================================================*/

.overview-header,
.profile-header{

    display:flex;

    justify-content:space-between;

    align-items:flex-start;

    margin-bottom:18px;

}

.section-label{

    display:inline-block;

    color:#B46A38;

    text-transform:uppercase;

    letter-spacing:2px;

    font-size:9px;

    font-weight:700;

    margin-bottom:6px;

}

.overview-header h1,
.profile-header h1{

    font-size:22px;

    line-height:1.2;

    font-family:"Playfair Display",serif;

    margin-bottom:4px;

    color:#231F1B;

}

.overview-header h1 span{

    color:#555;

    font-weight:400;

}

.overview-header p{

    color:#777066;

    font-size:12px;

}

.edit-profile-btn{

    height:32px;

    background:var(--primary);

    color:#fff;

    border:none;

    border-radius:8px;

    padding:0 14px;

    display:flex;

    align-items:center;

    gap:8px;

    font-size:11px;

    font-weight:600;

    cursor:pointer;

    transition:.3s;

}

.edit-profile-btn:hover{

    background:#123B2D;

}

/*==================================================
 PROFILE PROGRESS CARD
==================================================*/

.profile-progress-card{

    background:#fff;

    border:1px solid var(--border);

    border-radius:14px;

    padding:16px 18px;

    box-shadow:0 6px 18px rgba(0,0,0,.05);

    margin-bottom:16px;

}

.progress-top{

    display:flex;

    justify-content:space-between;

    align-items:center;

    margin-bottom:8px;

}

.progress-top span{

    font-size:12px;

    font-weight:700;

    color:#575049;

}

.progress-top strong{

    font-size:12px;

    color:var(--primary);

    font-weight:700;

}

.progress-bar{

    width:100%;

    height:6px;

    background:#E8E1D7;

    border-radius:50px;

    overflow:hidden;

}

.progress-fill{

    width:100%;

    height:100%;

    background:#184C3A;

    border-radius:50px;

}

.progress-note{

    margin-top:10px;

    font-size:11px;

    color:#8A8176;

    line-height:1.5;

}

.progress-note strong{

    color:#C46B2C;

    font-weight:700;

}

/*==================================================
 DASHBOARD STATS
==================================================*/

.dashboard-stats{

    display:grid;

    grid-template-columns:repeat(4,1fr);

    gap:14px;

    margin-bottom:18px;

}

.dashboard-card{

    background:#fff;

    border:1px solid var(--border);

    border-radius:14px;

    padding:14px;

    box-shadow:0 6px 18px rgba(0,0,0,.05);

    transition:.25s;

    position:relative;

}

.dashboard-card:hover{

    transform:translateY(-3px);

}

.dashboard-card small{

    display:block;

    color:#9A8F84;

    text-transform:uppercase;

    letter-spacing:1.5px;

    font-size:9px;

    line-height:1.4;

    margin-bottom:10px;

}

.card-icon{

    position:absolute;

    top:14px;

    right:14px;

    width:32px;

    height:32px;

    border-radius:9px;

    background:#F4F1EA;

    color:var(--primary);

    display:flex;

    align-items:center;

    justify-content:center;

    font-size:13px;

}

.dashboard-card h2{

    font-size:30px;

    color:var(--primary);

    line-height:1;

    margin-bottom:4px;

    font-family:"Playfair Display",serif;

}

.dashboard-card h3{

    font-size:18px;

    color:var(--primary);

    line-height:1.25;

    margin-bottom:5px;

    font-family:"Playfair Display",serif;

}

.dashboard-card p{

    font-size:11px;

    color:#7E756A;

    line-height:1.45;

}

.dashboard-card .status{

    color:#1F7B50;

    font-weight:700;

}

.dashboard-card .muted{

    color:#9A8F84;

}

/*==================================================
 RESPONSIVE
==================================================*/

@media(max-width:1200px){

.dashboard-stats{

    grid-template-columns:repeat(2,1fr);

}

}

@media(max-width:768px){

.dashboard-stats{

    grid-template-columns:1fr;

}

.profile-progress-card{

    padding:14px;

}

.dashboard-card{

    padding:14px;

}

}

/*==================================================
 OVERVIEW ACTION BUTTONS
==================================================*/

.overview-actions{

    display:flex;

    align-items:center;

    flex-wrap:wrap;

    gap:8px;

    margin-bottom:18px;

}

.primary-action{

    height:30px;

    padding:0 14px;

    border:none;

    border-radius:8px;

    background:var(--secondary);

    color:#fff;

    font-size:11px;

    font-weight:600;

    display:flex;

    align-items:center;

    gap:6px;

    cursor:pointer;

    transition:.3s;

}

.primary-action:hover{

    background:#9E5A2C;

}

.secondary-action{

    height:30px;

    padding:0 14px;

    border:1px solid var(--border);

    background:#fff;

    border-radius:8px;

    color:#4E4943;

    font-size:11px;

    font-weight:600;

    cursor:pointer;

    transition:.3s;

}

.secondary-action:hover{

    background:#F6F2EC;

    border-color:#D6C7B5;

}

/*==================================================
 OVERVIEW GRID
==================================================*/

.overview-grid{

    display:grid;

    grid-template-columns:repeat(2,1fr);

    gap:14px;

}

.overview-box{

    background:#fff;

    border:1px solid var(--border);

    border-radius:14px;

    padding:16px;

    box-shadow:0 6px 18px rgba(0,0,0,.05);

}

.box-title{

    display:flex;

    align-items:center;

    gap:8px;

    font-size:15px;

    font-weight:700;

    color:var(--primary);

    margin-bottom:14px;

}

.box-title i{

    width:24px;

    height:24px;

    border-radius:50%;

    background:#EEF5F2;

    color:var(--primary);

    display:flex;

    align-items:center;

    justify-content:center;

    font-size:11px;

}

.overview-box ul{

    display:flex;

    flex-direction:column;

    gap:10px;

}

.overview-box li{

    display:flex;

    align-items:flex-start;

    gap:8px;

    font-size:12px;

    color:#70675C;

    line-height:1.5;

}

.overview-box li i{

    color:#1E7A52;

    font-size:11px;

    margin-top:3px;

}

.overview-box strong{

    color:#2E2A25;

    font-weight:600;

}

/*==================================================
 SMALL INFO ROW
==================================================*/

.info-row{

    display:flex;

    justify-content:space-between;

    align-items:center;

    padding:8px 0;

    border-bottom:1px solid #EFE7DC;

    font-size:12px;

}

.info-row:last-child{

    border-bottom:none;

}

.info-label{

    color:#80776B;

    font-weight:500;

}

.info-value{

    color:var(--primary);

    font-weight:700;

}

/*==================================================
 RESPONSIVE
==================================================*/

@media(max-width:992px){

.overview-grid{

    grid-template-columns:1fr;

}

}

@media(max-width:768px){

.overview-actions{

    gap:6px;

}

.primary-action,
.secondary-action{

    font-size:10px;

    height:28px;

    padding:0 12px;

}

.overview-box{

    padding:14px;

}

.box-title{

    font-size:14px;

}

.overview-box li{

    font-size:11px;

}

}

/*==================================================
 PROFILE CARD
==================================================*/

.profile-card{

    background:#fff;

    border:1px solid var(--border);

    border-radius:16px;

    padding:20px;

    box-shadow:0 8px 24px rgba(0,0,0,.05);

}

.completed-badge{

    display:inline-flex;

    align-items:center;

    gap:6px;

    background:#EAF7F0;

    color:#19714C;

    padding:5px 12px;

    border-radius:30px;

    font-size:11px;

    font-weight:700;

}

/*==================================================
 STEPPER
==================================================*/

.stepper{

    display:flex;

    justify-content:space-between;

    align-items:flex-start;

    margin:20px 0 25px;

    padding-bottom:18px;

    border-bottom:1px solid #ECE3D7;

}

.step{

    flex:1;

    text-align:center;

    position:relative;

}

.step span{

    width:28px;

    height:28px;

    border-radius:50%;

    background:#ECE7DD;

    display:flex;

    align-items:center;

    justify-content:center;

    margin:0 auto 8px;

    font-size:11px;

    font-weight:700;

    color:#666;

}

.step.active span{

    background:var(--primary);

    color:#fff;

}

.step label{

    display:block;

    font-size:10px;

    line-height:1.4;

    color:#7A7065;

    font-weight:600;

}

/*==================================================
 PROFILE FORM
==================================================*/

.profile-form{

    margin-top:15px;

}

.form-grid{

    display:grid;

    grid-template-columns:repeat(2,1fr);

    gap:16px 18px;

}

.form-group{

    display:flex;

    flex-direction:column;

}

.form-group label{

    font-size:11px;

    font-weight:700;

    color:#5B534B;

    margin-bottom:6px;

}

.form-group input,
.form-group select,
.form-group textarea{

    width:100%;

    min-height:38px;

    border:1px solid var(--border);

    border-radius:8px;

    background:#fff;

    padding:0 12px;

    font-size:12px;

    color:#333;

    transition:.3s;

}

.form-group textarea{

    min-height:90px;

    padding:12px;

    resize:vertical;

}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus{

    outline:none;

    border-color:var(--primary);

    box-shadow:0 0 0 3px rgba(24,76,58,.08);

}

/*==================================================
 CONFIDENTIAL BOX
==================================================*/

.confidential-box{

    margin-top:20px;

    display:flex;

    align-items:flex-start;

    gap:12px;

    background:#F7F3EC;

    border-radius:12px;

    padding:14px;

}

.confidential-icon{

    width:34px;

    height:34px;

    border-radius:10px;

    background:#E7F3EC;

    color:var(--primary);

    display:flex;

    align-items:center;

    justify-content:center;

    font-size:14px;

    flex-shrink:0;

}

.confidential-box h4{

    font-size:13px;

    margin-bottom:4px;

    color:#2E2A25;

}

.confidential-box p{

    font-size:11px;

    color:#766D62;

    line-height:1.6;

}

/*==================================================
 PROFILE FOOTER
==================================================*/

.profile-footer{

    display:flex;

    justify-content:space-between;

    align-items:center;

    margin-top:22px;

    padding-top:16px;

    border-top:1px solid #EFE6DA;

}

.footer-right{

    display:flex;

    gap:8px;

}

.btn-light,
.btn-outline,
.btn-primary{

    height:34px;

    padding:0 16px;

    border-radius:8px;

    font-size:12px;

    font-weight:600;

    cursor:pointer;

    transition:.3s;

}

.btn-light{

    background:#F4EFE8;

    border:none;

}

.btn-outline{

    background:#fff;

    border:1px solid var(--border);

}

.btn-primary{

    background:var(--primary);

    color:#fff;

    border:none;

}

.btn-primary:hover{

    background:#123B2D;

}

.btn-outline:hover{

    background:#F6F2EC;

}

/*==================================================
 RESPONSIVE
==================================================*/

@media(max-width:992px){

    .form-grid{

        grid-template-columns:1fr;

    }

    .stepper{

        overflow-x:auto;

        gap:20px;

    }

    .step{

        min-width:80px;

    }

}

@media(max-width:768px){

    .profile-card{

        padding:16px;

    }

    .profile-footer{

        flex-direction:column;

        gap:12px;

        align-items:stretch;

    }

    .footer-right{

        width:100%;

        flex-direction:column;

    }

    .btn-light,
    .btn-outline,
    .btn-primary{

        width:100%;

    }

}


/*==================================================
 FINAL COMPACT POLISH
==================================================*/

/* Card Hover */

.dashboard-card,
.overview-box,
.profile-card,
.profile-progress-card{

    transition:all .30s ease;

}

.dashboard-card:hover,
.overview-box:hover{

    transform:translateY(-3px);

    box-shadow:0 10px 24px rgba(0,0,0,.08);

}

/* Scrollbar */

::-webkit-scrollbar{

    width:8px;

}

::-webkit-scrollbar-thumb{

    background:#D7CCBE;

    border-radius:20px;

}

::-webkit-scrollbar-track{

    background:#F7F3EC;

}

/* Selection */

::selection{

    background:#184C3A;

    color:#fff;

}

/* Focus */

button:focus,
input:focus,
select:focus,
textarea:focus{

    outline:none;

}

/* Images */

img{

    max-width:100%;

    height:auto;

}

/* Links */

a{

    transition:.3s;

}

a:hover{

    color:var(--primary);

}

/*==================================================
 LARGE LAPTOP
==================================================*/

@media (max-width:1400px){

.dashboard-layout{

    grid-template-columns:170px 1fr;

    gap:18px;

}

.container{

    width:95%;

}

.dashboard-card{

    padding:14px;

}

}

/*==================================================
 LAPTOP
==================================================*/

@media (max-width:1200px){

.dashboard-layout{

    grid-template-columns:160px 1fr;

}

.dashboard-stats{

    grid-template-columns:repeat(2,1fr);

}

.overview-grid{

    grid-template-columns:1fr;

}

}

/*==================================================
 TABLET
==================================================*/

@media (max-width:992px){

.dashboard-layout{

    grid-template-columns:1fr;

}

.dashboard-sidebar{

    position:relative;

    top:0;

    margin-bottom:18px;

}

.dashboard-sidebar ul{

    flex-direction:row;

    flex-wrap:wrap;

    gap:8px;

}

.dashboard-tab{

    width:auto;

    padding:0 14px;

}

.profile-header,
.overview-header{

    flex-direction:column;

    align-items:flex-start;

    gap:12px;

}

.edit-profile-btn{

    margin-top:4px;

}

}

/*==================================================
 MOBILE
==================================================*/

@media (max-width:768px){

body{

    font-size:13px;

}

.container{

    width:94%;

}

.dashboard-stats{

    grid-template-columns:1fr;

}

.dashboard-sidebar{

    padding:10px;

}

.dashboard-sidebar ul{

    display:grid;

    grid-template-columns:repeat(2,1fr);

}

.dashboard-tab{

    width:100%;

    justify-content:flex-start;

}

.overview-header h1,
.profile-header h1{

    font-size:22px;

}

.section-label{

    font-size:9px;

}

.card-icon{

    width:30px;

    height:30px;

}

.dashboard-card{

    padding:14px;

}

.overview-box{

    padding:14px;

}

.profile-card{

    padding:16px;

}

.profile-progress-card{

    padding:14px;

}

}

/*==================================================
 SMALL MOBILE
==================================================*/

@media (max-width:480px){

.dashboard-sidebar ul{

    grid-template-columns:1fr;

}

.dashboard-tab{

    height:34px;

    font-size:11px;

}

.overview-header h1,
.profile-header h1{

    font-size:20px;

}

.dashboard-card h2{

    font-size:26px;

}

.dashboard-card h3{

    font-size:16px;

}

.box-title{

    font-size:14px;

}

.form-group input,
.form-group select,
.form-group textarea{

    font-size:11px;

}

.btn-primary,
.btn-outline,
.btn-light{

    width:100%;

}

.footer-right{

    flex-direction:column;

}

}

/*==================================================
 PREMIUM LOOK
==================================================*/

.dashboard-card{

    background:linear-gradient(#fff,#fff);

}

.overview-box{

    background:#fff;

}

.profile-card{

    background:#fff;

}

.profile-progress-card{

    background:#fff;

}

.dashboard-card,
.overview-box,
.profile-card,
.profile-progress-card{

    border:1px solid #E8DED2;

}

.dashboard-card:hover{

    border-color:#CDB397;

}

.overview-box:hover{

    border-color:#CDB397;

}

.profile-card:hover{

    border-color:#CDB397;

}

.profile-progress-card:hover{

    border-color:#CDB397;

}

/*==================================================
 END
==================================================*/
</style>
<section class="ht-dashboard">

    <!-- ========================= -->
    <!-- TOP HEADER -->
    <!-- ========================= -->


    <!-- ========================= -->
    <!-- MAIN -->
    <!-- ========================= -->

    <div class="container">

        <div class="dashboard-layout">


            <!-- ====================================== -->
            <!-- SIDEBAR -->
            <!-- ====================================== -->

            <aside class="dashboard-sidebar">

                <ul>

                    <li>

                        <button
                            class="dashboard-tab active"
                            data-target="overviewPage">

                            <i class="fa-solid fa-table-cells-large"></i>

                            <span>Overview</span>

                        </button>

                    </li>

                    <li>

                        <button
                            class="dashboard-tab"
                            data-target="profilePage">

                            <i class="fa-regular fa-user"></i>

                            <span>Profile</span>

                        </button>

                    </li>

                    <li>

                        <button
                            class="dashboard-tab"
                            data-target="achievementPage">

                            <i class="fa-solid fa-award"></i>

                            <span>Achievements</span>

                        </button>

                    </li>

                    <li>

                        <button
                            class="dashboard-tab"
                            data-target="preferencesPage">

                            <i class="fa-solid fa-sliders"></i>

                            <span>Preferences</span>

                        </button>

                    </li>

                    <li>

                        <button
                            class="dashboard-tab"
                            data-target="sharingPage">

                            <i class="fa-solid fa-shield-halved"></i>

                            <span>Sharing</span>

                        </button>

                    </li>

                    <li>

                        <button
                            class="dashboard-tab"
                            data-target="previewPage">

                            <i class="fa-regular fa-eye"></i>

                            <span>Preview</span>

                        </button>

                    </li>

                    <li>

                        <button
                            class="dashboard-tab"
                            data-target="opportunityPage">

                            <i class="fa-solid fa-code-branch"></i>

                            <span>Opportunities</span>

                        </button>

                    </li>

                    <li>

                        <button
                            class="dashboard-tab"
                            data-target="settingPage">

                            <i class="fa-solid fa-gear"></i>

                            <span>Settings</span>

                        </button>

                    </li>

                </ul>

            </aside>


            <!-- ====================================== -->
            <!-- CONTENT -->
            <!-- ====================================== -->

            <div class="dashboard-content">


                <!-- OVERVIEW -->

                <div
                    id="overviewPage"
                    class="dashboard-page active-page">

                    @include('frontend.human-talent.partials.overview')

                </div>



                <!-- PROFILE -->

                <div
                    id="profilePage"
                    class="dashboard-page">

                    @include('frontend.human-talent.partials.profile')

                </div>



                <!-- ACHIEVEMENTS -->

                <div
                    id="achievementPage"
                    class="dashboard-page">
 @include('frontend.human-talent.partials.achievementpage')

                </div>



                <!-- PREFERENCES -->

                <div
                    id="preferencesPage"
                    class="dashboard-page">

 @include('frontend.human-talent.partials.preferencespage')


                </div>



                <!-- SHARING -->

                <div
                    id="sharingPage"
                    class="dashboard-page">

 @include('frontend.human-talent.partials.sharingpage')

                </div>



                <!-- PREVIEW -->

                <div
                    id="previewPage"
                    class="dashboard-page">
 @include('frontend.human-talent.partials.previewpage')

                </div>



                <!-- OPPORTUNITIES -->

                <div
                    id="opportunityPage"
                    class="dashboard-page">
 @include('frontend.human-talent.partials.opportunitypage')
            
                </div>



                <!-- SETTINGS -->

                <div
                    id="settingPage"
                    class="dashboard-page">

                   

                </div>


            </div>

        </div>

    </div>

</section>

<script src="{{ asset('frontend/assets/js/human-talent.js') }}"></script>
<script>
    /*==================================================
HUMAN TALENT DASHBOARD
==================================================*/

document.addEventListener("DOMContentLoaded", function () {

    const tabs = document.querySelectorAll(".dashboard-tab");
    const pages = document.querySelectorAll(".dashboard-page");
    const links = document.querySelectorAll(".dashboard-tab-link");

    function openPage(targetId) {

        /* remove active */

        tabs.forEach(function (tab) {

            tab.classList.remove("active");

        });

        pages.forEach(function (page) {

            page.classList.remove("active-page");

        });


        /* open page */

        const page = document.getElementById(targetId);

        if (page) {

            page.classList.add("active-page");

        }

        /* active sidebar */

        tabs.forEach(function (tab) {

            if (tab.dataset.target === targetId) {

                tab.classList.add("active");

            }

        });

        /* top scroll */

        window.scrollTo({

            top: 0,

            behavior: "smooth"

        });

    }


    /*======================================
    Sidebar Click
    ======================================*/

    tabs.forEach(function (tab) {

        tab.addEventListener("click", function () {

            openPage(this.dataset.target);

        });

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