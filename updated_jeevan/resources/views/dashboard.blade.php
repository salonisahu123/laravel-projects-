
<!DOCTYPE html>
<html dir="ltr" lang="en">
    
<style>

.stock-footer {
    display: flex;
    justify-content: space-around;
    align-items: center;
    text-align: center;
    width: 100%;
}

.stock-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

.label {
    font-weight: 800 !important;
    font-size: 14px;
    line-height: 1;
}

.value {
  
    font-size: 17px;
    font-weight: bold;
    line-height: 1;
}

/* Colors */
.tested {
    color: #28a745;
}

.untested {
    color: #dc3545;
}




.blink.tested {
    color: #28a745 !important;      /* only green */
    text-shadow: none !important;   /* remove any shadow */
    font-weight: 600;
    animation: blinkAnim 2s infinite;
}

/* blink animation */
@keyframes blinkAnim {
    0%   { opacity: 1; }
    50%  { opacity: 0; }
    100% { opacity: 1; }
}



.blink.untested {
    color: #dc3545 !important;   /* red color */
    text-shadow: none !important;
    font-weight: 600;
    animation: blinkAnim 2s infinite;
}

/* blink animation */
@keyframes blinkAnim {
    0%   { opacity: 1; }
    50%  { opacity: 0; }
    100% { opacity: 1; }
}
  /* Default for desktop */
/*  .responsive-card {*/
    height: 650px; /* Desktop height */
/*  }*/

  /* Tablet view */
/*  @media (max-width: 992px) {*/
/*    .responsive-card {*/
      height: 550px; /* Slightly smaller for tablets */
/*    }*/
/*  }*/

  /* Mobile view */
/*  @media (max-width: 576px) {*/
/*    .responsive-card {*/
      height: auto; /* Let it grow based on content */
      min-height: 450px; /* Optional: ensures itâ€™s not too small */
/*    }*/
/*  }*/
/*.apexcharts-legend.apx-legend-position-bottom.apexcharts-align-center{*/
/*         column-gap: 0px !important;*/
/*}*/
    /* All feather icons red */



/*.blink {*/
/*    animation: blink-animation 1s steps(5, start) infinite;*/
/*}*/
/*@keyframes blink-animation {*/
/*    to { visibility: hidden; }*/
/*}*/
/*.text-success { color: green; }*/
/*.text-warning { color: orange; }*/

/* Two-column, cleanly aligned legend layout */
/*.apexcharts-legend.apx-legend-position-bottom.apexcharts-align-center {*/
/*    display: grid !important;*/
/*    grid-template-columns: repeat(2, minmax(200px, 1fr));*/
/*    justify-items: start;*/
/*    align-items: center;*/
/*    row-gap: 6px;*/
/*    column-gap: 0px;*/
/*    margin-top: 20px;*/
/*    overflow: hidden;*/
/*    padding: 0 10px;*/
/*}*/



/* Legend text alignment and spacing */
/*.apexcharts-legend-series {*/
/*    display: flex !important;*/
/*    align-items: center;*/
/*    justify-content: flex-start;*/
/*    width: 100%;*/
/*    white-space: nowrap;*/
/*    overflow: hidden;*/
/*    text-overflow: ellipsis;*/
/*}*/

/* Color dot margin */
/*.apexcharts-legend-marker {*/
/*    margin-right: 20px !important;*/
/*}*/

/*.apexcharts-legend.apexcharts-align-center.apx-legend-position-bottom {*/
/*    right: 0px !important;*/
/*    position: absolute !important;*/
/*    left: 20px !important;*/
/*    top: 360px !important;*/
/*    max-height: 300px !important;*/
/*}*/
/**/
/* ====== Default Legend Styling (Desktop) ====== */
/*.apexcharts-legend.apx-legend-position-bottom.apexcharts-align-center {*/
/*    display: grid !important;*/
/*    grid-template-columns: repeat(2, minmax(200px, 1fr));*/
/*    justify-items: start;*/
/*    align-items: center;*/
/*    row-gap: 6px;*/
/*    column-gap: 0px;*/
/*    margin-top: 20px;*/
/*    overflow: hidden;*/
/*    padding: 0 10px;*/
/*}*/

/* Legend series text alignment */
/*.apexcharts-legend-series {*/
/*    display: flex !important;*/
/*    align-items: center;*/
/*    justify-content: flex-start;*/
/*    width: 100%;*/
/*    white-space: nowrap;*/
/*    overflow: hidden;*/
/*    text-overflow: ellipsis;*/
/*}*/

/* Color dot spacing */
/*.apexcharts-legend-marker {*/
/*    margin-right: 20px !important;*/
/*}*/

/* Absolute positioning on desktop */
/*.apexcharts-legend.apexcharts-align-center.apx-legend-position-bottom {*/
/*    right: 0px !important;*/
/*    position: absolute !important;*/
/*    left: 20px !important;*/
/*    top: 360px !important;*/
/*    max-height: 300px !important;*/
/*}*/

/* ====== Mobile Responsive Legend ====== */
/*@media (max-width: 768px) {*/
/*    .apexcharts-legend.apx-legend-position-bottom.apexcharts-align-center {*/
/*    display: grid !important;*/
    grid-template-columns: repeat(2, 1fr); /* 3 items per row */
/*    row-gap: 8px;*/
    column-gap: 10px; /* adjust spacing between columns */
/*    margin-top: 10px;*/
/*    padding: 0 5px;*/
/*    position: relative !important;*/
/*    left: 0 !important;*/
/*    top: -170px !important;*/
/*    max-height: none !important;*/
/*    margin-left:-43px;*/
    
  
/*}*/


/*    .apexcharts-legend-series {*/
/*        justify-content: flex-start;*/
        font-size: 14px; /* slightly smaller text */
/*    }*/

/*    .apexcharts-legend-marker {*/
        margin-right: 12px !important; /* smaller spacing on mobile */
/*    }*/
/*}*/


/**/
/* ====== Slider Container ====== */
/* ====== Carousel Height ====== */
/*#carouselExampleFade {*/
/*  max-width: 1200px;*/
/*  margin: 0 auto;*/
/*}*/

/*#carouselExampleFade .carousel-inner {*/
  height: 40vh; /* desktop height */
/*}*/

/*#carouselExampleFade .carousel-item img {*/
/*     object-fit: contain;*/
/*    width: 97% !important;*/
/*    height: 100%;*/
/*    margin-left: 18px;*/

/*}*/

/* ====== Responsive ====== */
/*@media (max-width: 1024px) {*/
/*  #carouselExampleFade .carousel-inner { height: auto;  }*/
/*}*/

/*@media (max-width: 768px) {*/
/*  #carouselExampleFade .carousel-inner { height: auto; }*/
/*}*/

/*@media (max-width: 480px) {*/
/*  #carouselExampleFade .carousel-inner { height: auto; }*/
/*}*/

/* ====== Slider Container ====== */
/* ====== Slider Container ====== */
/*#carouselExampleFade {*/
/*  max-width: 1200px;*/
/*  margin: 0 auto;*/
/*  overflow: hidden;*/
/*}*/

/* ====== EACH SLIDE ====== */
/*#carouselExampleFade .carousel-item {*/
  padding: 10px 15px;       /* ✅ LEFT-RIGHT GAP */
/*  box-sizing: border-box;*/
/*}*/

/* ====== IMAGE ====== */
/*#carouselExampleFade .carousel-item img {*/
/*  width: 100% !important;*/
/*  height: auto;*/
/*  display: block;*/
  object-fit: cover;     /* no white space */
/*  margin: 0;*/
   /* optional */
/*}*/


/* ====== Responsive ====== */
/*@media (max-width: 1024px),*/
/*@media (max-width: 768px),*/
/*@media (max-width: 480px) {*/
/*  #carouselExampleFade .carousel-inner {*/
/*    height: auto;*/
/*  }*/
/*}*/

/**/

/* ====== Equal Height Cards for Dashboard ====== */
/*.equal-height-cards {*/
/*  display: flex;*/
/*  flex-wrap: wrap;*/
  gap: 20px; /* spacing between cards */
/*}*/

/*.equal-height-cards > div {*/
/*  display: flex;*/
/*}*/

/*.equal-height-cards .card {*/
/*  flex: 1;*/
/*  width: 100%;*/
/*  height: 100%;*/
/*  border-radius: 10px;*/
/*  border: none;*/
/*  transition: transform 0.2s ease, box-shadow 0.2s ease;*/
/*}*/

/* Hover effect for attractiveness */
/*.equal-height-cards .card:hover {*/
/*  transform: translateY(-4px);*/
/*  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);*/
/*}*/

/* Make sure card-body fills vertically */
/*.equal-height-cards .card-body {*/
/*  display: flex;*/
/*  flex-direction: column;*/
/*  justify-content: space-between;*/
/*}*/

/* Tablet & Desktop same height handling */
/*@media (min-width: 768px) {*/
/*  .equal-height-cards > div {*/
/*    flex: 1 1 calc(50% - 20px);*/
/*  }*/
/*}*/

/* On smaller devices (mobile) â€” full width */
/*@media (max-width: 767px) {*/
/*  .equal-height-cards > div {*/
/*    flex: 1 1 100%;*/
/*  }*/
/*}*/



/**/
/* ====== Equal Height for Desktop & Tablet View Only ====== */
/*@media (min-width: 768px) {*/
/*  .row.equal-height {*/
/*    display: flex !important;*/
/*    align-items: stretch !important;*/
/*  }*/

/*  .row.equal-height > [class*="col-"] {*/
/*    display: flex !important;*/
/*    flex-direction: column !important;*/
/*  }*/

/*  .row.equal-height > [class*="col-"] .card {*/
/*    flex: 1 !important;*/
/*    display: flex !important;*/
/*    flex-direction: column !important;*/
/*    height: 100% !important;*/
/*  }*/

/*  .row.equal-height > [class*="col-"] .card-body {*/
/*    flex: 1 !important;*/
/*    display: flex !important;*/
/*    flex-direction: column !important;*/
/*    justify-content: space-between !important;*/
/*  }*/
/*}*/


</style>
<style>

/* =========================================================
   DASHBOARD GRID
========================================================= */
.blood-dashboard-row{
    display:grid;
    grid-template-columns: minmax(360px, 40%) 1fr;
    gap:20px;
}

@media (max-width: 1366px){
    .blood-dashboard-row{
        grid-template-columns: 45% 55%;
    }
}

@media (max-width: 1024px){
    .blood-dashboard-row{
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px){
    .blood-dashboard-row{
        grid-template-columns: 100%;
    }
}

/* =========================================================
   CARD LAYOUT
========================================================= */
.card-body{
    padding:15px !important;
}

.card-body > .row {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
}

.card-body > .row > [class*="col-"] {
    flex: 0 0 calc(50% - 10px);
    max-width: calc(50% - 10px);
    display: flex;
}

.card-body > .row > [class*="col-"] > .card {
    width: 100%;
    height: 100%;
}

/* =========================================================
   RESPONSIVE CARD HEIGHT & LAYOUT
========================================================= */
.responsive-card {
    /* Height adapts naturally to content */
}

@media (max-width: 768px) {
    .card-body > .row > [class*="col-"] {
        flex: 0 0 100%;
        max-width: 100%;
    }
}

/* =========================================================
   EQUAL HEIGHT CARDS
========================================================= */
.equal-height-cards {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
}

.equal-height-cards > div {
    display: flex;
}

.equal-height-cards .card {
    flex: 1;
    width: 100%;
    height: 100%;
    border-radius: 10px;
    border: none;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.equal-height-cards .card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
}

.equal-height-cards .card-body {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

@media (min-width: 768px) {
    .equal-height-cards > div {
        flex: 1 1 calc(50% - 20px);
    }
}

@media (max-width: 767px) {
    .equal-height-cards > div {
        flex: 1 1 100%;
    }
}

/* =========================================================
   APEX CHART STABILITY FIX (IMPORTANT)
========================================================= */
.apexcharts-canvas {
    min-height: 320px !important;       /* 🔒 stops resize loop */
    overflow: hidden !important;
}

.apexcharts-svg {
    margin-top:20px;
    overflow: hidden !important;
}

/* =========================================================
   LEGEND – DESKTOP (DESIGN SAME)
========================================================= */
.apexcharts-legend.apx-legend-position-bottom.apexcharts-align-center{
    position: absolute !important;
    left: 0 !important;
    right: 0 !important;
    bottom: 0 !important;
    top: auto !important;
    transform: none !important;

    width: 100% !important;
    max-width: 100% !important;
    max-height: 250px !important;
    overflow: visible !important; /* No scrolling */

    display: grid !important;
    grid-template-columns: repeat(2, minmax(140px, max-content)) !important;
    justify-content: center !important;
    gap: 8px 30px !important;

    padding: 10px !important;
    box-sizing: border-box !important;
}

.apexcharts-legend-series{
    display: flex !important;
    align-items: center !important;
    gap: 6px !important;
    
    width: auto !important;
    max-width: 100% !important;

    margin: 0 !important;
    white-space: nowrap !important;
}

.apexcharts-legend-marker {
    margin-right: 5px !important;
}

/* =========================================================
   LEGEND – MOBILE
========================================================= */
@media (max-width: 768px) {
    .apexcharts-legend.apx-legend-position-bottom.apexcharts-align-center{
        display: grid !important;
        grid-template-columns: repeat(2, minmax(120px, max-content)) !important;
        justify-content: center !important;
        max-height: none !important;
        gap: 8px 15px !important;
    }

    .apexcharts-legend-marker {
        margin-right: 4px !important;
    }

    .apexcharts-legend-series {
        font-size: 11px !important;
    }
}

/* =========================================================
   BLINK & COLORS
========================================================= */
.blink {
    animation: blink-animation 1s steps(5, start) infinite;
}

@keyframes blink-animation {
    to { visibility: hidden; }
}

.text-success { color: green; }
.text-warning { color: orange; }

/* =========================================================
   CAROUSEL
========================================================= */
#carouselExampleFade {
    width: 100%;
    margin: 0 auto;
    overflow: hidden;
}

#carouselExampleFade .carousel-item {
    padding: 20px 20px 10px 20px;
    box-sizing: border-box;
}

#carouselExampleFade .carousel-item img {
    width: 100% !important;
    height: auto;
    display: block;
    object-fit: cover;
    border-radius: 12px;
}



/**/
#blood-stock-chart svg text {
  dominant-baseline: middle !important;
  text-anchor: middle !important;
}

/**/

/**/
.blood-stock-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
    gap:18px;
}

/* CARD */
.blood-stock-card{
    border-radius:18px;
    overflow:hidden;
    background:#ffffff;
    box-shadow:0 6px 20px rgba(0,0,0,0.08);
    border:4px solid transparent;
    transition:0.3s ease;
}

/* BLOOD GROUP BORDER COLORS */

.blood-stock-card.a-positive{
    border-color:#facc15 !important; /* Yellow */
}

.blood-stock-card.b-positive{
    border-color:#f9a8d4 !important; /* Light Pink */
}

.blood-stock-card.o-positive{
    border-color:#93c5fd !important; /* Light Blue */
}

.blood-stock-card.a-negative{
    border-color:#facc15 !important; /* Yellow */
}

.blood-stock-card.b-negative{
    border-color:#f9a8d4 !important; /* Light Pink */
}

.blood-stock-card.o-negative{
    border-color:#93c5fd !important; /* Light Blue */
}

.blood-stock-card.ab-positive{
    border-color:#000000 !important; /* Black */
}

.blood-stock-card.ab-negative{
    border-color:#000000 !important; /* Black */
}

.blood-stock-card.a2b-positive{
    border-color:#000000 !important; /* Black */
}

.blood-stock-card.a2b-negative{
    border-color:#000000 !important; /* Black */
}

/* BLOOD GROUP */
.blood-group-name{
    font-size:40px;
    font-weight:800;
    text-align:left;
    padding:10px 10px 10px;
    color:#000;
    letter-spacing:1px;
    background:none !important;
}

/* INSIDE AREA */
.blood-stock-pattern{
    padding:15px;
}

/* ROW */
.stock-row{
    display:grid;
    grid-template-columns:1.2fr 1fr 1fr;
    align-items:center;
    gap:10px;
    margin-bottom: 5px;
}

/* T & U BLOCK */
.stock-row .t,
.stock-row .u{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:4px;
}

/* TITLE */
.stock-row .name{
    font-size:15px;
    font-weight:500;
    color:#000;
    white-space:normal;
    word-break: break-word;
}

/* LABEL */
.stock-row .label{
    width:15px;
    min-width:15px;
    text-align:right;
    font-size:15px;
    font-weight:500 !important;
    color:#000;
}

/* VALUE */
.stock-row .value{
    width:35px;
    min-width:35px;
    display:inline-block;
    text-align:left;
    font-size:15px;
    font-weight:700;
    color:#111827;
    font-variant-numeric:tabular-nums;
}

/* FOOTER */
.stock-footer{
    display:grid;
    grid-template-columns:1.2fr 1fr 1fr;
    align-items:end;
    gap:10px;
    margin-top:18px;
}

.stock-item{
    display:flex;
    flex-direction:column;
    align-items:center;
    text-align:center;
    padding:0;
}

.stock-item .label{
    display:block;
    font-size:12px;
    font-weight:800;
    margin-bottom:6px;
    color:#000;
    letter-spacing:0.5px;
}

.stock-item .value{
    font-size:20px;
    font-weight:800;
}

.tested{
    color:#16a34a;
}

.untested{
    color:#dc2626;
}

.blink{
    animation:blink 1s infinite;
}

@keyframes blink{
    50%{
        opacity:0.5;
    }
}

@media(max-width:576px){

    .stock-row{
        grid-template-columns:1.2fr 1fr 1fr;
        gap:8px;
        padding:8px 0;
    }

    .stock-row .name{
        font-size:12px;
    }

    .stock-row .label,
    .stock-row .value{
        font-size:12px;
    }

}
/**/

/* =========================================================
   IPAD / TABLET RESPONSIVE FIX
========================================================= */

@media only screen 
and (min-width: 768px) 
and (max-width: 1180px) {

    /* =========================================
       MAIN CONTAINER
    ========================================= */
    .container-fluid{
        padding-left:10px !important;
        padding-right:10px !important;
    }

    /* =========================================
       TOP SECTION STACK
    ========================================= */
    .col-lg-5,
    .col-lg-7{
        flex: 0 0 100% !important;
        max-width: 100% !important;
    }

    /* =========================================
       CARD HEIGHT AUTO
    ========================================= */
    .responsive-card{
        height:auto !important;
        min-height:auto !important;
    }

    /* =========================================
       OVERVIEW CARDS
    ========================================= */
    .card-body > .row > [class*="col-"]{
        flex: 0 0 calc(50% - 10px) !important;
        max-width: calc(50% - 10px) !important;
    }

    /* =========================================
       BLOOD STOCK GRID
    ========================================= */
    .blood-stock-grid{
        grid-template-columns: repeat(2, 1fr) !important;
        gap:14px !important;
    }

    .blood-stock-card{
        border-radius:14px !important;
    }

    .blood-group-name{
        font-size:30px !important;
        padding:10px !important;
    }

    /* =========================================
       STOCK ROW
    ========================================= */
    .stock-row{
        grid-template-columns: 1.2fr 1fr 1fr !important;
        gap:10px !important;
        padding:4px 0 !important;
    }

    .stock-row .name{
        font-size:13px !important;
    }

    .stock-row .label,
    .stock-row .value{
        font-size:13px !important;
    }

    /* =========================================
       FOOTER
    ========================================= */
    .stock-item .label{
        font-size:12px !important;
    }

    .stock-item .value{
        font-size:18px !important;
    }

    /* =========================================
       TABLE RESPONSIVE
    ========================================= */
    .table-responsive{
        overflow-x:auto !important;
    }

    table{
        min-width:1000px;
    }

    /* =========================================
       CHART FIX
    ========================================= */
    #blood-stock-chart{
        height:420px !important;
    }

    /* =========================================
       CAROUSEL
    ========================================= */
    #carouselExampleFade .carousel-item img{
        border-radius:12px;
    }

    /* =========================================
       PAGE BREADCRUMB
    ========================================= */
    .page-breadcrumb{
        height:auto !important;
        padding-bottom:10px !important;
    }

}

/* =========================================================
   SMALL IPAD MINI
========================================================= */

@media only screen 
and (max-width: 820px){

    .blood-stock-grid{
        grid-template-columns:1fr !important;
    }

    .card-body > .row > [class*="col-"]{
        flex:0 0 100% !important;
        max-width:100% !important;
    }

}
</style>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
@php
use Carbon\Carbon;
use App\Helpers\PermissionHelper;

$user = Auth::user();
$company = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name ?? ''));
$userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name ?? ''));

$isSuperAdmin = strtolower($user->is_admin) === 'admin';
$isRoleAdmin  = strtolower($user->role_id) === 'admin';

/* ============================================================
   🔐 PERMISSION SCOPES (ADMIN OVERRIDE APPLIED)
============================================================ */

$patientScope = $isSuperAdmin ? 'all'
    : ($isRoleAdmin ? 'bank'
    : (PermissionHelper::check('patient_view_all') ? 'all'
    : (PermissionHelper::check('patient_view_bank') ? 'bank'
    : (PermissionHelper::check('patient_view_own') ? 'own' : 'none'))));

$donorScope = $isSuperAdmin ? 'all'
    : ($isRoleAdmin ? 'bank'
    : (PermissionHelper::check('donor_view_all') ? 'all'
    : (PermissionHelper::check('donor_view_bank') ? 'bank'
    : (PermissionHelper::check('donor_view_own') ? 'own' : 'none'))));

$campScope = $isSuperAdmin ? 'all'
    : ($isRoleAdmin ? 'bank'
    : (PermissionHelper::check('camp_registration_view_all') ? 'all'
    : (PermissionHelper::check('camp_registration_view_bank') ? 'bank'
    : (PermissionHelper::check('camp_registration_view_own') ? 'own' : 'none'))));

$staffScope = $isSuperAdmin ? 'all'
    : ($isRoleAdmin ? 'bank'
    : (PermissionHelper::check('user_view_all') ? 'all'
    : (PermissionHelper::check('user_view_bank') ? 'bank' : 'own')));

/* ============================================================
   🔥 1. Patient Count
============================================================ */
$patientCount = \App\Models\Patient::where('status','active')
    ->when($patientScope === 'bank', fn($q) =>
        $q->whereRaw(
            "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
            [$userBank]
        )
    )
    ->when($patientScope === 'own', fn($q) =>
        $q->where('user_id', $user->id)
    )
    ->count();

/* ============================================================
   🔥 2. Donor Count
============================================================ */
$donorCount = \App\Models\Donor::where('status','active')
->where('donor_type', '!=', 'IMPORT DATA')
    ->when($donorScope === 'bank', fn($q) =>
        $q->whereRaw(
            "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
            [$userBank]
        )
    )
    ->when($donorScope === 'own', fn($q) =>
        $q->where('user_id', $user->id)
    )
    ->count();

/* ============================================================
   🔥 3. Staff Count
============================================================ */
$staffCount = \App\Models\User::where('is_admin','Staff')
    ->when($staffScope === 'bank', fn($q) =>
        $q->whereRaw(
            "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
            [$userBank]
        )
    )
    ->when($staffScope === 'own', fn($q) =>
        $q->where('id', $user->id)
    )
    ->count();

/* ============================================================
   🔥 4. Camp Count
============================================================ */
$campCount = \App\Models\Camp::when($campScope === 'bank', fn($q) =>
        $q->whereRaw(
            "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
            [$userBank]
        )
    )
    ->when($campScope === 'own', fn($q) =>
        $q->where('user_id', $user->id)
    )
    ->count();

/* ============================================================
   🔥 5. Blood Bank Count
============================================================ */
$bloodBankCount = \App\Models\User::where('is_admin','Blood_Bank')
    ->when(!$isSuperAdmin, fn($q) =>
        $q->whereRaw(
            "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
            [$userBank]
        )
    )
    ->count();

/* ============================================================
   🔥 6. Pending Donor Journey Count
============================================================ */
$donorPendingJourneyCount = \App\Models\DonorJourney::whereNull('ttd_validation_date')
    ->whereHas('donor', function ($d) use ($donorScope, $user, $userBank) {

        // ❌ Exclude IMPORT DATA donors
        $d->where('donor_type', '!=', 'IMPORT DATA');

        if ($donorScope === 'bank') {
            $d->whereRaw(
                "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
                [$userBank]
            );
        }

        if ($donorScope === 'own') {
            $d->where('user_id', $user->id);
        }
    })
    ->count();

@endphp





<body>
    <!-- ============================================================== -->
    <!-- Preloader - style you can find in spinners.css -->
    <!-- ============================================================== -->
  
    <!-- ============================================================== -->
    <!-- Main wrapper - style you can find in pages.scss -->
    <!-- ============================================================== -->
    <div id="main-wrapper" data-theme="light" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
        data-sidebar-position="fixed" data-header-position="fixed" data-boxed-layout="full">
        <!-- ============================================================== -->
        <!-- Topbar header - style you can find in pages.scss -->
        <!-- ============================================================== -->
        <x-header />
        <!-- ============================================================== -->
        <!-- End Topbar header -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
        <x-sidebar />
        <!-- ============================================================== -->
        <!-- End Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Page wrapper  -->
        <!-- ============================================================== -->
       <div class="page-wrapper">
<!-- ====== Bootstrap Carousel ====== -->
<!-- ====== Bootstrap Carousel (Fade only) ====== -->
<!--<div id="carouselExampleFade" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="3000">-->
<!--  <div class="carousel-inner">-->

  
<!--    <div class="carousel-item active">-->
<!--      <picture>-->
<!--        <source media="(max-width: 576px)" srcset="{{ asset('images/welcome-mobile.png') }}">-->
<!--        <source media="(max-width: 992px)" srcset="{{ asset('images/welcome-tablet.png') }}">-->
<!--        <img src="{{ asset('images/welcome.png') }}" class="d-block w-100" alt="Banner 1">-->
<!--      </picture>-->
<!--    </div>-->

   
<!--    <div class="carousel-item">-->
<!--      <picture>-->
<!--        <source media="(max-width: 576px)" srcset="{{ asset('images/mixwelcome-mobile.png') }}">-->
<!--        <source media="(max-width: 992px)" srcset="{{ asset('images/mixwelcome-tablet.png') }}">-->
<!--        <img src="{{ asset('images/mixwelcome.png') }}" class="d-block w-100" alt="Banner 2">-->
<!--      </picture>-->
<!--    </div>-->

    
<!--    <div class="carousel-item">-->
<!--      <picture>-->
<!--        <source media="(max-width: 576px)" srcset="{{ asset('images/welcomeblue-mobile.png') }}">-->
<!--        <source media="(max-width: 992px)" srcset="{{ asset('images/welcomeblue-tablet.png') }}">-->
<!--        <img src="{{ asset('images/welcomeblue.png') }}" class="d-block w-100" alt="Banner 3">-->
<!--      </picture>-->
<!--    </div>-->

<!--  </div>-->

<!--   Controls -->
<!--  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="prev">-->
<!--    <span class="carousel-control-prev-icon"></span>-->
<!--  </button>-->
<!--  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="next">-->
<!--    <span class="carousel-control-next-icon"></span>-->
<!--  </button>-->
<!--</div>-->

<!-- ============================================ -->
<!-- IF USER HAS NO BANNERS => SHOW DEFAULT CAROUSEL -->
<!-- ============================================ -->
@if($banners->count() == 0)

<div id="carouselExampleFade" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="3000">
  <div class="carousel-inner">

    <!-- Banner 1 -->
    <div class="carousel-item active">
      <picture>
        <source media="(max-width: 576px)" srcset="{{ asset('images/welcome-mobile.png') }}">
        <source media="(max-width: 992px)" srcset="{{ asset('images/welcome-tablet.png') }}">
        <img src="{{ asset('images/welcome.png') }}" class="d-block w-100" alt="Banner 1">
      </picture>
    </div>

    <!-- Banner 2 -->
    <div class="carousel-item">
      <picture>
        <source media="(max-width: 576px)" srcset="{{ asset('images/mixwelcome-mobile.png') }}">
        <source media="(max-width: 992px)" srcset="{{ asset('images/mixwelcome-tablet.png') }}">
        <img src="{{ asset('images/mixwelcome.png') }}" class="d-block w-100" alt="Banner 2">
      </picture>
    </div>

    <!-- Banner 3 -->
    <div class="carousel-item">
      <picture>
        <source media="(max-width: 576px)" srcset="{{ asset('images/welcomeblue-mobile.png') }}">
        <source media="(max-width: 992px)" srcset="{{ asset('images/welcomeblue-tablet.png') }}">
        <img src="{{ asset('images/welcomeblue.png') }}" class="d-block w-100" alt="Banner 3">
      </picture>
    </div>

  </div>

  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>

  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>

@else

<!-- ============================================ -->
<!-- IF USER HAS BANNERS => SHOW DYNAMIC CAROUSEL -->
<!-- ============================================ -->

<div id="carouselExampleFade" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="3000">
  <div class="carousel-inner">

    @foreach($banners as $key => $banner)
        <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
            <img src="{{ asset($banner->image_path) }}" class="d-block w-100" alt="Banner">
        </div>
    @endforeach

  </div>

  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>

  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>

@endif

<!-- ====== Banner Slider ====== -->
<!--<div class="banner-container1">-->
<!--  <div class="banner-slide active">-->
<!--    <img src="{{ asset('images/welcome.png') }}" alt="Camp Banner 1">-->
<!--  </div>-->
<!--  <div class="banner-slide">-->
<!--    <img src="{{ asset('images/mixwelcome.png') }}" alt="Camp Banner 2">-->
<!--  </div>-->
<!--  <div class="banner-slide">-->
<!--    <img src="{{ asset('images/welcomeblue.png') }}" alt="Camp Banner 3">-->
<!--  </div>-->


  <!-- Dots -->
<!--  <div class="dots">-->
<!--    <div class="dot active"></div>-->
<!--    <div class="dot"></div>-->
<!--    <div class="dot"></div>-->
<!--  </div>-->
<!--</div>-->



    <div class="page-breadcrumb" style="height:124px">
        <div class="row" style="margin-top: 0px;">
            <div class="col-7 align-self-center text-left">
                @php
                    

                    $hour = Carbon::now()->format('H');
                    if ($hour >= 5 && $hour < 12) {
                        $greeting = 'Good Morning';
                    } elseif ($hour >= 12 && $hour < 17) {
                        $greeting = 'Good Afternoon';
                    } elseif ($hour >= 17 && $hour < 21) {
                        $greeting = 'Good Evening';
                    } else {
                        $greeting = 'Good Night';
                    }

                    $currentDateTime = Carbon::now()->format('l, d F Y - h:i A'); // Example: Saturday, 11 October 2025 - 10:25 AM
                @endphp


                <h3 class="page-title text-truncate text-dark font-weight-bold mb-1">
                    {{ $greeting }} !
                </h3>
                <p class="text-dark mb-4">
                    {{ $currentDateTime }}
                </p>
            </div>
            
            <div class="col-5 align-self-center">
            </div>
        </div>
    </div>

    <div class="container-fluid" style="margin-top:-30px">
        <div class="row text-left">

            <div class="col-12" style="margin-top: -35px;">
                <div class="row">
                     @if(
    PermissionHelper::check('blood_stock_view_all') ||
    PermissionHelper::check('blood_stock_view_bank') ||
    PermissionHelper::check('blood_stock_view_own') ||
    strtolower(Auth::user()->is_admin) === 'admin' || strtolower(Auth::user()->role_id) === 'admin'
)
                    <div class="col-lg-5 col-md-12 mb-3">
                  <div class="card responsive-card h-100">
    <div class="card-body">
        <a href="{{ route('inventory.index', ['company' => $company]) }}">
            <h4 class="card-title">Blood Stock Overview</h4>
        </a>

        <div class="blood-chart-wrapper">
            <div id="blood-stock-chart" style="height:500px; width:100%;"></div>
        </div>
    </div>
</div>

                    </div>
                    @endif
                    <div class="col-lg-7 col-md-12 mb-3">
                           <div class="card responsive-card h-100">
                        <div class="card-body">
  <div class="d-flex justify-content-between align-items-center mb-0 mt-4">

        <h4 class="card-title">Overview</h4>
    </div>

    <div class="row">
         @if(
    PermissionHelper::check('patient_view_own') ||
    PermissionHelper::check('patient_view_all') ||
    PermissionHelper::check('patient_view_bank') ||
    strtolower(Auth::user()->is_admin) === 'admin' || strtolower(Auth::user()->role_id) === 'admin'
)
        <div class="col-md-6 mb-3 d-flex">
            <div class="card shadow h-100" style="border-left: 4px solid #4CAF50;">
                <div class="card-body">
                    <a href="{{ route('patient.index', ['company' => $company]) }}" class="text-decoration-none text-dark">
                        <div class="row no-gutters">
                            <div class="col ">
                                <div class="text-xs font-weight-bold text-success text-uppercase ">
                                    Total Patients
                                </div>
                                
                                <div class="h4 mb-0 font-weight-bold">{{ $patientCount }}</div>
                            </div>
                            <div class="col-auto">
                                <i data-feather="user" class="text-secondary" style="font-size: 1.5rem;"></i>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
        @endif
        
         @if(
    PermissionHelper::check('donor_view_own') ||
    PermissionHelper::check('donor_view_bank') ||
    PermissionHelper::check('donor_view_all') ||
    strtolower(Auth::user()->is_admin) === 'admin' || strtolower(Auth::user()->role_id) === 'admin'
)

        <div class="col-md-6 mb-3 d-flex">
            <div class="card shadow h-100" style="border-left: 4px solid #9C27B0;">
                <div class="card-body">
                    <a href="{{ route('donor.index', ['company' => $company]) }}" class="text-decoration-none text-dark">
                        <div class="row no-gutters">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-uppercase " style="color:#9C27B0;">
                                    Total Donors
                                </div>
                               
                                <div class="h4 mb-0 font-weight-bold">{{ $donorCount }}</div>
                            </div>
                            <div class="col-auto">
                                <i data-feather="calendar" class="text-secondary" style="font-size: 1.5rem;"></i>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
        @endif

                @php
    $patient_journey_pending = $patient_detail->filter(function($patient) {
        return !$patient->journey || ($patient->journey && $patient->journey->status !== 'completed');
    })->count();
@endphp
        <!-- Pending Patients -->
        
    @if(
    PermissionHelper::check('donor_view_own') ||
    PermissionHelper::check('donor_view_bank') ||
    PermissionHelper::check('donor_view_all') ||
    strtolower(Auth::user()->is_admin) === 'admin' || strtolower(Auth::user()->role_id) === 'admin'
)
        <div class="col-md-6 mb-3 d-flex">
            <div class="card shadow h-100" style="border-left: 4px solid #000;">
                <div class="card-body">
                    <a href="{{route('patientIndex.view', ['company' => $company])}}" class="text-decoration-none text-dark">
                        <div class="row no-gutters">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-uppercase mb-1" style="color:#000;">
                                    Pending Patients
                                </div>
                                @php
                                $patientPendingJourneyCount = \App\Models\PatientJourney::whereNull('bag_issue_visual')->count();
                                @endphp
                                <div class="h4 mb-0 font-weight-bold">{{ $patient_journey_pending }}</div>
                            </div>
                            <div class="col-auto">
                                <i data-feather="calendar" class="text-secondary" style="font-size: 1.5rem;"></i>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
        @endif

        <!-- Pending Donors -->
         @if(
    PermissionHelper::check('donor_view_own') ||
    PermissionHelper::check('donor_view_bank') ||
    PermissionHelper::check('donor_view_all') ||
    strtolower(Auth::user()->is_admin) === 'admin' || strtolower(Auth::user()->role_id) === 'admin'
)
        <div class="col-md-6 mb-3 d-flex">
            <div class="card shadow h-100" style="border-left: 4px solid #9C2700;">
                <div class="card-body">
                    <a href="{{route('donorSerology.DonorIndex', ['company' => $company])}}" class="text-decoration-none text-dark">
                        <div class="row no-gutters">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-uppercase mb-1" style="color:#9C2700;">
                                    Pending Donors
                                </div>
                             
                                <div class="h4 mb-0 font-weight-bold">{{ $donorPendingJourneyCount }}</div>
                            </div>
                            <div class="col-auto">
                                <i data-feather="calendar" class="text-secondary" style="font-size: 1.5rem;"></i>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
        @endif
        
          @if(
    PermissionHelper::check('blood_bank_m_view_own') ||
    PermissionHelper::check('blood_bank_m_view_bank') ||
    PermissionHelper::check('blood_bank_m_view_all') ||
    strtolower(Auth::user()->is_admin) === 'admin' 
)

        <div class="col-md-6 mb-3 d-flex">
            <div class="card shadow h-100" style="border-left: 4px solid #FF9800;">
                <div class="card-body">
                    <a href="{{ route('blood-banks.index', ['company' => $company]) }}" class="text-decoration-none text-dark">
                        <div class="row no-gutters">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-uppercase mb-1" style="color:#FF9800;">
                                    Blood Banks
                                </div>
                              
                                <div class="h4 mb-0 font-weight-bold">{{ $bloodBankCount }}</div>
                            </div>
                            <div class="col-auto">
                                <i data-feather="heart" class="text-secondary" style="font-size: 1.5rem;"></i>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
        @else
        <!-- Critical Shortage (If no Blood Bank Permission) -->
        <div class="col-md-6 mb-3 d-flex">
            <div class="card shadow h-100" style="border-left: 4px solid #F44336;">
                <div class="card-body py-2">
                    <div class="d-flex justify-content-between align-items-start w-100">
                        <div class="mr-2 flex-grow-1">
                            <div class="text-xs font-weight-bold text-uppercase mb-1" style="color:#F44336; white-space: nowrap;">
                                Critical Shortage
                            </div>
                            @php
                                $allBloodGroups = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-', 'A2B+', 'A2B-', 'A2+', 'A2-', 'A', 'BomO+', 'BomO-'];
                                $stockMap = [];
                                if (!empty($chartLabels) && !empty($chartSeries)) {
                                    foreach ($chartLabels as $index => $label) {
                                        $stockMap[$label] = $chartSeries[$index] ?? 0;
                                    }
                                }
                                
                                $criticalShortagesList = [];
                                foreach ($allBloodGroups as $bg) {
                                    if (!isset($stockMap[$bg]) || $stockMap[$bg] == 0) {
                                        $criticalShortagesList[] = $bg;
                                    }
                                }
                            @endphp
                            @php
                                $totalShortages = count($criticalShortagesList);
                                $half = ceil($totalShortages / 2);
                                $chunks = $totalShortages > 0 ? array_chunk($criticalShortagesList, $half > 0 ? $half : 1) : [];
                            @endphp
                            <div class="mt-1 d-flex flex-column" style="gap: 5px; padding-right: 2px;">
                                @forelse($chunks as $chunk)
                                    <div class="d-flex w-100" style="gap: 5px;">
                                        @foreach($chunk as $bg)
                                            <span class="badge flex-fill text-center d-flex align-items-center justify-content-center" style="background-color: transparent; border: 1px solid #F44336; color: #333; font-size: 10px; padding: 4px 2px; white-space: nowrap; border-radius: 4px;">{{ $bg }}</span>
                                        @endforeach
                                    </div>
                                @empty
                                    <span class="text-muted font-weight-bold" style="font-size: 14px;">None</span>
                                @endforelse
                            </div>
                        </div>
                        <div>
                            <i data-feather="alert-circle" class="text-secondary" style="font-size: 1.5rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
        
         @if(
    PermissionHelper::check('camp_registration_view_all') ||
    PermissionHelper::check('camp_registration_view_bank') ||
    PermissionHelper::check('camp_registration_view_own') ||
    strtolower(Auth::user()->is_admin) === 'admin' || strtolower(Auth::user()->role_id) === 'admin'
)
        
        <div class="col-md-6 mb-3 d-flex">
            <div class="card shadow h-100" style="border-left: 4px solid #9C27B0;">
                <div class="card-body">
                    <a href="{{ route('camp.index', ['company' => $company]) }}" class="text-decoration-none text-dark">
                        <div class="row no-gutters">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-uppercase mb-1" style="color:#9C27B0;">
                                    Total Camps
                                </div>
                                
                                <div class="h4 mb-0 font-weight-bold">{{ $campCount }}</div>
                            </div>
                            <div class="col-auto">
                                <i data-feather="calendar" class="text-secondary" style="font-size: 1.5rem;"></i>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
        @endif
         @if(
    PermissionHelper::check('blood_bank_staff_view_own') ||
    PermissionHelper::check('blood_bank_staff_view_bank') ||
    PermissionHelper::check('blood_bank_staff_view_all') ||
    strtolower(Auth::user()->is_admin) === 'admin' || strtolower(Auth::user()->role_id) === 'admin'
)
                <div class="col-md-6 mb-3 d-flex">
            <div class="card shadow h-100" style="border-left: 4px solid #4CAF50;">
                <div class="card-body">
                    <a href="{{ route('staff.index', ['company' => $company]) }}" class="text-decoration-none text-dark">
                        <div class="row no-gutters">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    Total Staff
                                </div>
                               
                                <div class="h4 mb-0 font-weight-bold">{{ $staffCount }}</div>
                            </div>
                            <div class="col-auto">
                                <i data-feather="user" class="text-secondary" style="font-size: 1.5rem;"></i>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
        @endif
        
          <div class="col-md-6 mb-3 d-flex">
            <div class="card shadow h-100" style="border-left: 4px solid #4CAF50;">
                <div class="card-body">
                    <a href="" class="text-decoration-none text-dark">
                        <div class="row no-gutters">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">
                                    Total Units
                                </div>
                               
                                <div class="h4 mb-0 font-weight-bold">{{$totalUnits}}</div>
                            </div>
                            <div class="col-auto">
                                <i data-feather="user" class="text-secondary" style="font-size: 1.5rem;"></i>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
   
    </div> <!-- end row -->
</div>

                        </div>
                    </div>

                </div>
            </div>
            @if(
    PermissionHelper::check('blood_stock_view_all') ||
    PermissionHelper::check('blood_stock_view_bank') ||
    PermissionHelper::check('blood_stock_view_own') ||
    strtolower(Auth::user()->is_admin) === 'admin' || strtolower(Auth::user()->role_id) === 'admin'
)


@php
    $borderClasses = [
        'A+'   => 'a-positive',
        'B+'   => 'b-positive',
        'O+'   => 'o-positive',
        'A-'   => 'a-negative',
        'B-'   => 'b-negative',
        'O-'   => 'o-negative',
        'AB+'  => 'ab-positive',
        'AB-'  => 'ab-negative',
        'A2B+' => 'a2b-positive',
        'A2B-' => 'a2b-negative',
    ];
@endphp

<div class="col-12" style="margin-top: -12px;">
    <div class="card">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <a href="{{ route('inventory.index', ['company' => $company]) }}">
                    <h4 class="card-title">Blood Stock</h4>
                </a>
            </div>

            <div class="blood-stock-grid">

                @foreach($bloodStockSummary as $bloodGroup => $components)

                @php
                    $ready = 0;
                    $pending = 0;

                    foreach($components as $c){
                        $ready += $c['T'];
                        $pending += $c['U'];
                    }

                    $cardClass = $borderClasses[$bloodGroup] ?? '';
                @endphp

                <div class="blood-stock-card {{ $cardClass }}">

                    <div class="blood-group-name">
                        {{ $bloodGroup }}
                    </div>

                    <div class="blood-stock-pattern">

                        @foreach($allComponents as $componentName)

                            @if(stripos($componentName, 'Aliqout') === false)

                                @php
                                    $values = $components[$componentName] ?? ['T'=>0,'U'=>0];
                                @endphp

                                <div class="stock-row">

                                    <div class="name">
                                        {{ $componentName }}
                                    </div>

                                    <div class="t">
                                        <span class="label">T:</span>
                                        <span class="value">{{ $values['T'] }}</span>
                                    </div>

                                    <div class="u">
                                        <span class="label">U:</span>
                                        <span class="value">{{ $values['U'] }}</span>
                                    </div>

                                </div>

                            @endif

                        @endforeach

                        <div class="stock-footer">
                            <div></div> <!-- Empty space for the component name column -->
                            <div class="stock-item">
                                <span class="label">TESTED</span>
                                <span class="value tested blink">{{ $ready }}</span>
                            </div>

                            <div class="stock-item">
                                <span class="label">UNTESTED</span>
                                <span class="value untested blink">{{ $pending }}</span>
                            </div>

                        </div>

                    </div>

                </div>

                @endforeach

            </div>

        </div>
    </div>
</div>

@endif

              @if(
    PermissionHelper::check('patient_journey_view_all') ||
    PermissionHelper::check('patient_journey_view_bank') ||
    PermissionHelper::check('patient_journey_view_own') ||
    strtolower(Auth::user()->is_admin) === 'admin' || strtolower(Auth::user()->role_id) === 'admin'
)
            <div class="col-12" style="margin-top: -12px;">
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <a href="{{ route('patientIndex.view', ['company' => $company]) }}">
                    <h4 class="card-title">Patient Journey</h4>
                </a>
            </div>

            <div class="table-responsive">
    <table class="table table-striped table-bordered no-wrap" id="patientJourneyTable">

        <thead>
            <tr>
                <th>S.No</th>
                <th>Patient Name</th>
                <th>Unique No</th>
                <th>Status</th>
                <th>Registration Time</th>
                <th>BG</th>
                <th>BGV</th>
                <th>BI</th>
                <th>CM</th>
                <th>CMV</th>
                <th>Issue</th>
                <th>Total Time</th>
            </tr>
        </thead>
        <tbody class="text-center">
            @foreach ($patient_detail as $key => $patient)
                @php
                    $pj = $patient->journey; // may be null if no journey yet

                    $formatTime = function($date = null, $time = null) {
                        if ($date && $time) return \Carbon\Carbon::parse("$date $time")->format('h:i A');
                        elseif ($date) return \Carbon\Carbon::parse($date)->format('h:i A');
                        elseif ($time) return \Carbon\Carbon::parse($time)->format('h:i A');
                        else return null;
                    };

                    // Define stages
                    $stages = [
                        'registration' => \Carbon\Carbon::parse($patient->created_at)->format('h:i A'),
                        'bg'           => $pj?->created_at ? \Carbon\Carbon::parse($pj->created_at)->format('h:i A') : null,
                        'bgv'          => $pj ? $formatTime($pj->validation_date, $pj->validation_time) : null,
                        'bi'           => $pj ? $formatTime($pj->bl_date, $pj->bl_time) : null,
                        'cm'           => $pj ? $formatTime($pj->cm_date, $pj->cm_time) : null,
                        'cmv'          => $pj ? $formatTime($pj->cross_validation_date, $pj->cross_validation_time) : null,
                        'issue'        => $pj ? $formatTime($pj->bag_issue_date, $pj->bag_issue_time) : null,
                    ];

                    // Status
                    $statusCompleted = $pj && $pj->status === 'completed';
                    $statusText = $statusCompleted ? 'Completed' : 'In Progress';
                    $statusBadge = $statusCompleted ? 'success' : 'warning';

                    // Display logic
                    $displayStage = function($stage, $time, $stages) use ($statusCompleted, $pj) {
                        if (!$pj) {
                            // Only registered: Registration = green, BG = blinking yellow
                            if ($stage === 'registration') {
                                return '<span class="text-success">'.\Carbon\Carbon::parse($stages['registration'])->format('h:i A').'</span>';
                            }
                            if ($stage === 'bg') {
                                return '<span class="text-warning blink">'.\Carbon\Carbon::now()->format('h:i A').'</span>';
                            }
                            return '-';
                        }

                        if ($statusCompleted) {
                            return $time ? '<span class="text-success">'.$time.'</span>' : '-';
                        }

                        // Determine current stage
                        $completedStages = [];
                        foreach ($stages as $s => $t) {
                            if ($t) $completedStages[] = $s;
                            else break;
                        }
                        $lastCompleted = end($completedStages);
                        $stageKeys = array_keys($stages);
                        $currentStageIndex = array_search($stage, $stageKeys);
                        $lastCompletedIndex = $lastCompleted ? array_search($lastCompleted, $stageKeys) : -1;

                        if ($stage === 'registration') {
                            // Registration always green
                            return '<span class="text-success">'.$time.'</span>';
                        } elseif (in_array($stage, $completedStages)) {
                            // Completed stages â†’ green
                            return '<span class="text-success">'.$time.'</span>';
                        } elseif ($currentStageIndex === $lastCompletedIndex + 1) {
                            // Current stage â†’ yellow blinking
                            return '<span class="text-warning blink">'.\Carbon\Carbon::now()->format('h:i A').'</span>';
                        } else {
                            return '-';
                        }
                    };

                    // Total time
                    $start = \Carbon\Carbon::parse($patient->created_at);
                    if ($pj && $pj->bag_issue_date && $pj->bag_issue_time) {
                        $end = \Carbon\Carbon::parse($pj->bag_issue_date . ' ' . $pj->bag_issue_time);
                        $diff = $start->diff($end);
                        $totalTime = ($diff->d ? $diff->d.' day'.($diff->d>1?'s ':' ') : '').
                                     ($diff->h ? $diff->h.' hour'.($diff->h>1?'s ':' ') : '').
                                     ($diff->i ? $diff->i.' min'.($diff->i>1?'s ':' ') : '').
                                     ($diff->s && $diff->h==0 && $diff->i==0 ? $diff->s.' sec' : '');
                    } else {
                        $totalTime = '-';
                    }
                @endphp

                <tr @if($statusCompleted) style="background-color:#d5f7e6;" @endif>
                    <td>{{ $key + 1 }}</td>
                    <td style="text-align:left">{{ $patient->prefix }} {{ $patient->first_name }} {{ $patient->middle_name }} {{ $patient->surname }}</td>
                    <td style="text-align:left">{{ $patient->unique_no }}</td>
                    <td><span class="badge bg-{{ $statusBadge }}">{{ $statusText }}</span></td>

                    @foreach($stages as $stage => $time)
                        <td>{!! $displayStage($stage, $time, $stages) !!}</td>
                    @endforeach

                    <td>{{ $totalTime }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

   
</div>
 @if(count($patient_detail) >= 10)
        <div class="d-flex justify-content-end mt-3">
            <a href="{{ route('patientIndex.view', ['company' => $company]) }}">
                <button type="button" class="btn btn-primary">Show All</button>
            </a>
        </div>
    @endif


        </div>
    </div>
</div>
@endif
<style>
    .blink {
        animation: blinker 1s linear infinite;
    }
    @keyframes blinker {
        50% { opacity: 0; }
    }
</style>

@if(
    PermissionHelper::check('blood_stock_view_all') ||
    PermissionHelper::check('blood_stock_view_bank') ||
    PermissionHelper::check('blood_stock_view_own') ||
    strtolower(Auth::user()->is_admin) === 'admin' || strtolower(Auth::user()->role_id) === 'admin'
)
    <div class="col-12" style="margin-top: -12px;">
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                  <a href="{{route('inventory.index', ['company' => $company])}}"><h4 class="card-title">Near Expiry Blood Stock</h4></a>
            </div>

             <div class="table-responsive">
                                    <table id="patientExpireTable" class="table table-striped table-bordered no-wrap">
                                        <thead>
                                            <tr>
                                                <th>S.No</th>
                <th>Bag Barcode</th>
                <th>Status</th>
                <th>Component</th>
                <th>Volume</th>
                <th>Remaining Volume</th>
                <th>Expiry Date</th>
                                            </tr>
                                        </thead>
                                   <tbody class="text-center">
@forelse ($nearToExpired as $index => $stock)
    @php
        $data = $stock->componentData;
        $expiry = !empty($data->expired_date) ? \Carbon\Carbon::parse($data->expired_date) : null;
        $daysLeft = $expiry ? now()->diffInDays($expiry, false) : null;

        // Skip expired rows
        if ($daysLeft !== null && $daysLeft <= 0) {
            continue;
        }

        // Badge color logic
        $badgeClass = 'bg-warning text-dark';
        if ($daysLeft <= 7) $badgeClass = 'bg-danger';
        elseif ($daysLeft <= 30) $badgeClass = 'bg-warning text-dark';
    @endphp

    <tr>
        <td>{{ ++$index }}</td>
        <td style="text-align:left">{{ $data->bagbarcode ?? '-' }}</td>
        <td>
            <span class="badge {{ $badgeClass }}">
                {{ $daysLeft . ' days left' }}
            </span>
        </td>
        <td>{{ $data->component ?? '-' }}</td>
        <td>{{ $data->mb_vol ?? '-' }}</td>
        <td>{{ $data->available_vol ?? '-' }}</td>
        <td>
            {{ !empty($data->expired_date) ? \Carbon\Carbon::parse($data->expired_date)->format('d/m/Y') : '-' }}
        </td>
    </tr>

@empty
    <tr>
        <td colspan="7" class="text-center text-muted">No expiring components found</td>
    </tr>
@endforelse
</tbody>


                                    </table>
                                </div>
        </div>
    </div>
</div>
@endif
@if(
    PermissionHelper::check('consumbles_stock_view_own') ||
    PermissionHelper::check('consumbles_stock_view_bank') ||
    PermissionHelper::check('consumbles_stock_view_all') ||
    strtolower(Auth::user()->is_admin) === 'admin' || strtolower(Auth::user()->role_id) === 'admin'
)
  <div class="col-12" style="margin-top: -12px;">
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <a href="{{ route('inventory.consumableStockIndex', ['company' => $company]) }}">
                    <h4 class="card-title">Consumable Stock Alert</h4>
                </a>
            </div>

            <div class="table-responsive">
                <table id="issueStockTable" class="table table-striped table-bordered no-wrap">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Product Name</th>
                             @if( strtolower(Auth::user()->is_admin) === 'admin')
                               <th>Blood Bank Name</th>
                               @endif
                            <th>Threshold</th>
                            <th>Balance Quantity</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($issues as $index => $issue)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td style="text-align:left">{{ $issue->product_name }}</td>

                                @if( strtolower(Auth::user()->is_admin) === 'admin')
                                <td style="text-align:left">{{ $issue->original_blood_bank_name ?? $issue->blood_bank_name  }}</td>
                                @endif
                                <td>
                                    @if ($issue->quantity < $issue->threshold)
                                        <span >{{ $issue->threshold }}</span>
                                    @else
                                        {{ $issue->threshold }}
                                    @endif
                                </td>

                                <td class="text-danger  fw-bold"> <span class="blink">{{ $issue->quantity }}</span></td>
                              
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">No issued records found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endif

            </div> </div>
    <x-footer />
    </div>
        <!-- ============================================================== -->
        <!-- End Page wrapper  -->
        <!-- ============================================================== -->
    </div>
    <!-- ============================================================== -->
    <!-- End Wrapper -->
    <!-- ============================================================== -->
    <!-- End Wrapper -->
    <!-- ============================================================== -->

</body>

<!-- ====== Bootstrap JS ====== -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(document).ready(function() {
    $('#patientJourneyTable').DataTable({
        pageLength: 10
    });
});
</script>
<script>
$(document).ready(function() {
    $('#patientExpireTable').DataTable({
        pageLength: 10
    });
});
</script>
<script>
$(document).ready(function() {
    $('#issueStockTable').DataTable({
        pageLength: 10
    });
});
</script>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
window.addEventListener("load", function () {

    var bloodGroups = @json($blood_stock->pluck('blood_group_name'));
    var series = @json($blood_stock->pluck('stock_count'));

    var bloodGroupNamesMap = {
        'A+'  : 'A Rh Positive',
        'A-'  : 'A Rh Negative',
        'B+'  : 'B Rh Positive',
        'B-'  : 'B Rh Negative',
        'AB+' : 'AB Rh Positive',
        'AB-' : 'AB Rh Negative',
        'O+'  : 'O Rh Positive',
        'O-'  : 'O Rh Negative',
        'A'   : 'A Rh Du Positive',
        'BomO+' : 'Bom O Rh Positive',
        'BomO-' : 'Bom O Rh Negative',
        'A2B+' : 'A2B Rh Positive',
        'A2B-' : 'A2B Rh Negative',
        'A2+'  : 'A2 Rh Positive',
        'A2-'  : 'A2 Rh Negative',
    };

    var labels = bloodGroups.map(code => bloodGroupNamesMap[code] || code);

    var options = {
        chart: {
            type: 'donut',
            height: 380,
            redrawOnWindowResize: false,
            redrawOnParentResize: false,
            animations: {
                enabled: false   // ✅ removes flicker completely
            }
        },

        series: series,
        labels: labels,

        colors: [
            '#007bff', '#28a745', '#dc3545', '#ffc107',
            '#6f42c1', '#fd7e14', '#20c997', '#e83e8c',
            '#6610f2', '#17a2b8', '#343a40'
        ],

        stroke: { width: 0 },

        legend: {
            position: 'bottom',
            fontSize: '13px'
        },

        plotOptions: {
            pie: {
                donut: { size: '88%' }
            }
        },

        tooltip: {
            y: {
                formatter: function (val) {
                    return val + " Units";
                }
            }
        }
    };

    var chart = new ApexCharts(
        document.querySelector("#blood-stock-chart"),
        options
    );

    chart.render();
});
</script>

 <script>
// document.addEventListener("DOMContentLoaded", function () {

//     // Original data from Laravel
//     var bloodGroups = @json($blood_stock->pluck('blood_group_name'));
//     var series = @json($blood_stock->pluck('stock_count'));

//     // Map shorthand codes to full names
//     var bloodGroupNamesMap = {
//         'A+'  : 'A Rh Positive',
//         'A-'  : 'A Rh Negative',
//         'B+'  : 'B Rh Positive',
//         'B-'  : 'B Rh Negative',
//         'AB+' : 'AB Rh Positive',
//         'AB-' : 'AB Rh Negative',
//         'O+'  : 'O Rh Positive',
//         'O-'  : 'O Rh Negative',
//         'A'   : 'A Rh Du Positive',
//         'BomO+' : 'Bom O Rh Positive',
//         'BomO-' : 'Bom O Rh Negative',
//         'A2B+' : 'A2B Rh Positive',
//         'A2B-' : 'A2B Rh Negative',
//         'A2+'  : 'A2 Rh Positive',
//         'A2-'  : 'A2 Rh Negative',
//     };

//     var labels = bloodGroups.map(code => bloodGroupNamesMap[code] || code);

//     var options = {
//         chart: {
//     type: 'donut',
//     height: 380,
//     redrawOnWindowResize: false,
//     redrawOnParentResize: false,
//     animations: {
//         enabled: true,
//         speed: 800
//     }
// },


//         series: series,
//         labels: labels,

//         colors: [
//             '#007bff', '#28a745', '#dc3545', '#ffc107',
//             '#6f42c1', '#fd7e14', '#20c997', '#e83e8c',
//             '#6610f2', '#17a2b8', '#343a40'
//         ],

//         // 👇 Donut slices tightly connected
//         stroke: {
//             width: 0
//         },

//         dataLabels: {
//             enabled: true,
//             formatter: function (val) {
//                 return val.toFixed(1) + "%";
//             },
//             style: {
//                 fontSize: '13px',
//                 fontWeight: 'bold'
//             }
//         },

//         // 👇 Compact, clean legend
//         legend: {
//             show: true,
//             position: 'bottom',
//             horizontalAlign: 'center',
//             floating: false,
//             fontSize: '13px',
//             itemMargin: {
//                 horizontal: 8,
//                 vertical: 4
//             },
//             markers: {
//                 width: 10,
//                 height: 10
//             }
//         },

//         plotOptions: {
//             pie: {
//                 expandOnClick: false,
//                 donut: {
//                     size: '88%',   // tighter look
//                     labels: {
//                         show: true,
//                         total: {
//                             show: true,
//                             label: 'Total',
//                             formatter: function (w) {
//                                 return w.globals.seriesTotals.reduce((a, b) => a + b, 0);
//                             }
//                         },
//                         value: {
//                             formatter: function (val, opts) {
//                                 var total = opts.globals.seriesTotals.reduce((a, b) => a + b, 0);
//                                 return ((val / total) * 100).toFixed(1) + "%";
//                             }
//                         }
//                     }
//                 }
//             }
//         },

//         tooltip: {
//             y: {
//                 formatter: function (val) {
//                     return val + " Units";
//                 }
//             }
//         }
//     };

//     var chart = new ApexCharts(document.querySelector("#blood-stock-chart"), options);
//     chart.render();
// });
// </script>

 <script>
// document.addEventListener("DOMContentLoaded", function () {

//     // Data from Laravel
//     var bloodGroups = @json($blood_stock->pluck('blood_group_name'));
//     var series      = @json($blood_stock->pluck('stock_count'));

//     // ⭐ Full Blood Group Mapping
//     var bloodGroupNamesMap = {
//         'A+': 'A Rh Positive',
//         'A-': 'A Rh Negative',

//         'B+': 'B Rh Positive',
//         'B-': 'B Rh Negative',

//         'AB+': 'AB Rh Positive',
//         'AB-': 'AB Rh Negative',

//         'O+': 'O Rh Positive',
//         'O-': 'O Rh Negative',

//         'A': 'A Rh Du Positive',

//         'BomO+': 'Bom O Rh Positive',
//         'BomO-': 'Bom O Rh Negative',

//         'A2B+': 'A2B Rh Positive',
//         'A2B-': 'A2B Rh Negative',

//         'A2+': 'A2 Rh Positive',
//         'A2-': 'A2 Rh Negative'
//     };

//     // ⭐ Label formatting: Show Full Name + Count
//     var labels = bloodGroups.map((code, i) => {
//         let name  = bloodGroupNamesMap[code] || code;
//         let count = series[i] ?? 0;
//         return `${name} ${count}`;
//     });

//     var options = {
//         chart: {
//             type: 'donut',
//             height: 500,
//             animations: { enabled: true, speed: 800 }
//         },
//         series: series,
//         labels: labels,

//         colors: [
//             '#007bff', '#28a745', '#dc3545', '#ffc107', '#6f42c1',
//             '#fd7e14', '#20c997', '#e83e8c', '#6610f2',
//             '#ff6384', '#36a2eb', '#cc65fe', '#ffce56'
//         ],

//         legend: {
//             show: true,
//             position: 'bottom',
//             horizontalAlign: 'center',
//             fontSize: '12px',
//             markers: { width: 12, height: 12 },
//             itemMargin: { horizontal: 20, vertical: 5 },
//             formatter: function (val) {
//                 return val;
//             }
//         },

//         dataLabels: {
//             enabled: true,
//             formatter: function (val, opts) {
//                 return opts.w.config.series[opts.seriesIndex];
//             },
//             style: { fontSize: '12px', fontWeight: 'bold' }
//         },

//         plotOptions: {
//             pie: {
//                 donut: {
//                     size: '85%',
//                     labels: {
//                         show: true,
//                         total: {
//                             show: true,
//                             label: 'Total Stock',
//                             formatter: function (w) {
//                                 return w.globals.seriesTotals.reduce((a, b) => a + b, 0);
//                             }
//                         },
//                         value: {
//                             formatter: function (val, opts) {
//                                 return opts.w.config.series[opts.seriesIndex];
//                             }
//                         }
//                     }
//                 }
//             }
//         }
//     };

//     var chart = new ApexCharts(document.querySelector("#blood-stock-chart"), options);

//     chart.render().then(() => {
//         const legend = document.querySelector("#blood-stock-chart .apexcharts-legend");
//         if (legend) {
//             legend.style.display = "grid";
//             legend.style.gridTemplateColumns = "repeat(2, minmax(200px, 1fr))";
//             legend.style.justifyItems = "start";
//             legend.style.alignItems = "center";
//             legend.style.rowGap = "6px";
//             legend.style.columnGap = "30px";
//         }
//     });

// });
// </script>
@php
    // Sum all components per blood group
    $bloodStockForGraph = collect($result)->map(function ($components, $bloodGroup) {
        return [
            'blood_group' => $bloodGroup,
            'total' => collect($components)->sum()
        ];
    })->values();
@endphp
<script>
document.addEventListener("DOMContentLoaded", function () {

    var bloodGroups = @json($chartLabels);
    var series = @json($chartSeries);

    var bloodGroupNamesMap = {
        'A+': 'A Rh Positive',
        'A-': 'A Rh Negative',
        'B+': 'B Rh Positive',
        'B-': 'B Rh Negative',
        'AB+': 'AB Rh Positive',
        'AB-': 'AB Rh Negative',
        'O+': 'O Rh Positive',
        'O-': 'O Rh Negative',
        'A2B+': 'A2B Rh Positive',
        'A2B-': 'A2B Rh Negative',
        'A2+': 'A2 Rh Positive',
        'A2-': 'A2 Rh Negative',
        'A': 'A Rh Du Positive',
        'BomO+': 'Bombay O Rh Positive',
        'BomO-': 'Bombay O Rh Negative'
    };

    var labels = bloodGroups.map(function (code, index) {
        var name = bloodGroupNamesMap[code] || code;
        return name + " (" + series[index] + ")";
    });

    var options = {
        chart: {
            type: 'donut',
            height: 500
        },

        series: series,
        labels: labels,

        colors: [
            '#007bff',
            '#28a745',
            '#dc3545',
            '#ffc107',
            '#6f42c1',
            '#fd7e14',
            '#20c997',
            '#e83e8c',
            '#6610f2',
            '#17a2b8',
            '#6c757d'
        ],

        legend: {
            show: true,
            position: 'bottom',
            fontSize: '12px'
        },

        dataLabels: {
            enabled: true,
            formatter: function (val, opts) {
                var value = opts.w.config.series[opts.seriesIndex];
                return value == 1 ? '' : value;
            },
            style: {
                fontSize: '11px',
                fontWeight: 'bold',
                colors: ['#fff']
            },
            dropShadow: {
                enabled: true,
                top: 1,
                left: 1,
                blur: 2,
                color: '#000',
                opacity: 0.9
            },
            offset: -2
        },

        plotOptions: {
            pie: {
                dataLabels: {
                    minAngleToShowLabel: 0
                },
                donut: {
                    size: '80%',
                    labels: {
                        show: true,
                        total: {
                            show: true,
                            label: 'Total Stock',
                            formatter: function (w) {
                                return w.globals.seriesTotals.reduce(function (a, b) {
                                    return a + b;
                                }, 0);
                            }
                        },
                        value: {
                            formatter: function (val, opts) {
                                return opts.w.config.series[opts.seriesIndex];
                            }
                        }
                    }
                }
            }
        },

        tooltip: {
            y: {
                formatter: function (val) {
                    return val + " Units";
                }
            }
        }
    };

    if (document.querySelector("#blood-stock-chart")) {
        var chart = new ApexCharts(
            document.querySelector("#blood-stock-chart"),
            options
        );

        chart.render();
    }

});
</script>
<script>
// document.addEventListener("DOMContentLoaded", function () {

//     // =============================
//     // Data from Laravel (SUMMED)
//     // =============================
//     var bloodGroups = @json($bloodStockForGraph->pluck('blood_group'));
//     var series      = @json($bloodStockForGraph->pluck('total'));

//     // =============================
//     // Blood Group Full Names
//     // =============================
//     var bloodGroupNamesMap = {
//         'A+': 'A Rh Positive',
//         'A-': 'A Rh Negative',

//         'B+': 'B Rh Positive',
//         'B-': 'B Rh Negative',

//         'AB+': 'AB Rh Positive',
//         'AB-': 'AB Rh Negative',

//         'O+': 'O Rh Positive',
//         'O-': 'O Rh Negative',

//         'A': 'A Rh Du Positive',

//         'BomO+': 'Bom O Rh Positive',
//         'BomO-': 'Bom O Rh Negative',

//         'A2B+': 'A2B Rh Positive',
//         'A2B-': 'A2B Rh Negative',

//         'A2+': 'A2 Rh Positive',
//         'A2-': 'A2 Rh Negative'
//     };

//     // =============================
//     // Labels (Name + Count)
//     // =============================
//     var labels = bloodGroups.map(function(code, index) {
//         var name  = bloodGroupNamesMap[code] || code;
//         var count = series[index] || 0;
//         return name + " (" + count + ")";
//     });

//     // =============================
//     // ApexChart Options
//     // =============================
//     var options = {
//         chart: {
//             type: 'donut',
//             height: 500
//         },

//         series: series,
//         labels: labels,

//         colors: [
//             '#007bff', '#28a745', '#dc3545', '#ffc107',
//             '#6f42c1', '#fd7e14', '#20c997', '#e83e8c',
//             '#6610f2', '#17a2b8', '#6c757d'
//         ],

//         legend: {
//             show: true,
//             position: 'bottom',
//             fontSize: '12px'
//         },

// dataLabels: {
//     enabled: true,
//     formatter: function (val, opts) {
//         var value = opts.w.config.series[opts.seriesIndex];

//         if (value === 1) return '';   // ⭐ sirf 1 ko hide karega

//         return value;
//     },
//     style: {
//         fontSize: '11px',
//         fontWeight: 'bold',
//         colors: ['#fff']
//     },
//     dropShadow: {
//         enabled: true,
//         top: 1,
//         left: 1,
//         blur: 2,
//         color: '#000',
//         opacity: 0.9
//     },
//     offset: -2
// },




//       plotOptions: {
//     pie: {
//         dataLabels: {
//             minAngleToShowLabel: 0   // ⭐ ADD THIS (MAIN FIX)
//         },
//         donut: {
//             size: '80%',
//             labels: {
//                 show: true,
//                 total: {
//                     show: true,
//                     label: 'Total Stock',
//                     formatter: function (w) {
//                         return w.globals.seriesTotals.reduce(function(a, b) {
//                             return a + b;
//                         }, 0);
//                     }
//                 },
//                 value: {
//                     formatter: function (val, opts) {
//                         return opts.w.config.series[opts.seriesIndex];
//                     }
//                 }
//             }
//         }
//     }
// },


//         tooltip: {
//             y: {
//                 formatter: function (val) {
//                     return val + " Units";
//                 }
//             }
//         }
//     };

//     // =============================
//     // Render Chart
//     // =============================
//     var chart = new ApexCharts(
//         document.querySelector("#blood-stock-chart"),
//         options
//     );

//     chart.render();

// });
</script>


  <script>
    const slides = document.querySelectorAll('.banner-slide');
    const dots = document.querySelectorAll('.dot');
    const prev = document.querySelector('.prev');
    const next = document.querySelector('.next');
    let index = 0;

    function showSlide(i) {
      slides.forEach(slide => slide.classList.remove('active'));
      dots.forEach(dot => dot.classList.remove('active'));
      slides[i].classList.add('active');
      dots[i].classList.add('active');
    }

    function nextSlide() {
      index = (index + 1) % slides.length;
      showSlide(index);
    }

    function prevSlide() {
      index = (index - 1 + slides.length) % slides.length;
      showSlide(index);
    }

 

    dots.forEach((dot, i) => {
      dot.addEventListener('click', () => {
        index = i;
        showSlide(index);
      });
    });

    // Auto slide
  setInterval(nextSlide, 5000); // every 5 seconds
  </script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const elements = document.querySelectorAll('.blink');

    let active = false;

    setInterval(() => {
        active = !active;

        elements.forEach(el => {
            el.style.transition = "all 10s ease";

            if (active) {
                el.style.color = "#ff0000";
                el.style.textShadow = "0 0 8px rgba(255,0,0,0.7)";
                el.style.transform = "scale(1.1)";
            } else {
                el.style.color = "";
                el.style.textShadow = "none";
                el.style.transform = "scale(1)";
            }
        });

    }, 5500); // slow timing
});
</script>
</html>
