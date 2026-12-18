
<style>
    /*==============================
    NON ACTIVE TAB TEXT BLACK
==============================*/

.asset-nav-inner .nav-link{
    color:#000 !important;
    text-decoration: none !important;
}

.asset-nav-inner .nav-link::after,
.asset-nav-inner .nav-link:hover::after,
.asset-nav-inner .nav-link.active::after,
.asset-nav-inner .nav-link span::after,
.asset-nav-inner .nav-link span:hover::after {
    display: none !important;
    content: none !important;
    width: 0 !important;
    height: 0 !important;
    opacity: 0 !important;
    border: none !important;
}

.asset-nav-inner .nav-link span{
    color:#000 !important;
    text-decoration: none !important;
}

.asset-nav-inner .nav-link i{
    color:#17362f !important;
}

/* Active */

.asset-nav-inner .nav-link.active{
    background:#CBA233;
    color:#17362f !important;
}

.asset-nav-inner .nav-link.active span{
    color:#17362f !important;
}

.asset-nav-inner .nav-link.active i{
    background:#17362f;
    color:#fff !important;
}

/* Hover */

.asset-nav-inner .nav-link:hover{
    color:#000 !important;
}

.asset-nav-inner .nav-link:hover span{
    color:#000 !important;
}

.asset-nav-inner .nav-link:hover i{
    background:#CBA233;
    color:#fff !important;
}
/*==============================
    MOBILE NAVIGATION
===============================*/

@media (max-width:768px){

.asset-navigation{
    padding:72px 8px 14px;
}

.asset-nav-inner{
    display:flex;
    flex-wrap:nowrap;
    overflow-x:auto;
    overflow-y:hidden;
    gap:6px;
    justify-content:flex-start;
    padding-bottom:4px;
    scrollbar-width:none;
    -ms-overflow-style:none;
}

.asset-nav-inner::-webkit-scrollbar{
    display:none;
}

.asset-nav-inner .nav-link{

    flex:0 0 auto;

    padding:5px 10px;

    min-height:34px;

    border-radius:30px;

    gap:5px;

    font-size:10px;

    font-weight:600;

    box-shadow:0 4px 10px rgba(0,0,0,.08);

}

.asset-nav-inner .nav-link i{

    width:18px;
    height:18px;

    font-size:8px;

}

.asset-nav-inner .nav-link span{

    font-size:10px;
    line-height:1;

}

}


/* 320px */

@media (max-width:380px){

.asset-nav-inner .nav-link{

    padding:4px 8px;

    gap:4px;

}

.asset-nav-inner .nav-link i{

    width:16px;
    height:16px;

    font-size:7px;

}

.asset-nav-inner .nav-link span{

    font-size:9px;

}

}
          
/*=========================================================
            PREMIUM ASSET NAVIGATION
=========================================================*/

.asset-navigation{

    position: relative;
    width: 100%;
    background: #17362f;
    padding: 95px 20px 35px;
    overflow: hidden;
    z-index: 10;

}

/* Optional decorative circles */

.asset-navigation::before{

    content: "";
    position: absolute;
    width: 320px;
    height: 320px;
    border-radius: 50%;
    background: rgba(203,162,51,.08);
    top: -180px;
    left: -120px;

}

.asset-navigation::after{

    content: "";
    position: absolute;
    width: 260px;
    height: 260px;
    border-radius: 50%;
    background: rgba(255,255,255,.04);
    right: -100px;
    bottom: -150px;

}

/*=========================================================
                NAV WRAPPER
=========================================================*/

.asset-nav-inner{

    position: relative;
    z-index: 2;

    max-width: 1450px;
    margin: auto;

    display: flex;
    justify-content: center;
    align-items: center;
    gap: 14px;

    flex-wrap: wrap;

}

/*=========================================================
                    TAB BUTTON
=========================================================*/

.asset-nav-inner .nav-link{

    position: relative;

    display: flex;
    align-items: center;
    gap: 10px;

    padding: 11px 22px;

    background: #fff;

    color: #17362f;

    text-decoration: none;

    font-size: 14px;
    font-weight: 600;

    border-radius: 50px;

    border: 1px solid rgba(255,255,255,.15);

    transition: .35s ease;

    box-shadow:
    0 10px 22px rgba(0,0,0,.12);

    overflow: hidden;

    white-space: nowrap;

}

/* Shine Effect */

.asset-nav-inner .nav-link::before{

    content:"";

    position:absolute;

    top:0;
    left:-120%;

    width:70%;
    height:100%;

    background:
    linear-gradient(
    120deg,
    transparent,
    rgba(255,255,255,.7),
    transparent);

    transform: skewX(-25deg);

    transition:.8s;

}

.asset-nav-inner .nav-link:hover::before{

    left:150%;

}

/*=========================================================
                    ICON
=========================================================*/

.asset-nav-inner .nav-link i{

    width:34px;
    height:34px;

    border-radius:50%;

    display:flex;
    align-items:center;
    justify-content:center;

    background:#f4f5ef;

    color:#17362f;

    font-size:14px;

    transition:.35s;

    flex-shrink:0;

}

/*=========================================================
                    TEXT
=========================================================*/

.asset-nav-inner .nav-link span{

    line-height:1;
    white-space:nowrap;

}

/*=========================================================
                    HOVER
=========================================================*/

.asset-nav-inner .nav-link:hover{

    transform:translateY(-5px);

    border-color:#CBA233;

    color:#17362f;

    box-shadow:
    0 18px 40px rgba(0,0,0,.18);

}

.asset-nav-inner .nav-link:hover i{

    background:#CBA233;

    color:#fff;

    transform:rotate(8deg);

}

/*=========================================================
                    ACTIVE
=========================================================*/

.asset-nav-inner .nav-link.active{

    background:#CBA233;

    color:#17362f;

    border-color:#CBA233;

    box-shadow:
    0 18px 40px rgba(203,162,51,.35);

}

.asset-nav-inner .nav-link.active i{

    background:#17362f;

    color:#fff;

}

/*=========================================================
            LARGE LAPTOP
=========================================================*/

@media(max-width:1400px){

.asset-nav-inner{

gap:12px;

}

.asset-nav-inner .nav-link{

padding:10px 20px;

font-size:13px;

}

}

/*=========================================================
                TABLET
=========================================================*/

@media(max-width:992px){

.asset-navigation{

padding:90px 20px 30px;

}

.asset-nav-inner{

justify-content:flex-start;

flex-wrap:nowrap;

overflow-x:auto;

padding-bottom:10px;

scrollbar-width:none;

}

.asset-nav-inner::-webkit-scrollbar{

display:none;

}

.asset-nav-inner .nav-link{

flex-shrink:0;

}

}

/*=========================================================
                MOBILE
=========================================================*/

@media(max-width:768px){

.asset-navigation{

padding:80px 15px 25px;

}

.asset-nav-inner{

gap:10px;

}

.asset-nav-inner .nav-link{

padding:9px 16px;

font-size:13px;

}

.asset-nav-inner .nav-link i{

width:30px;
height:30px;

font-size:12px;

}

}

/*=========================================================
            SMALL MOBILE
=========================================================*/

@media(max-width:480px){

.asset-navigation{

padding:75px 10px 20px;

}

.asset-nav-inner{

gap:8px;

}

.asset-nav-inner .nav-link{

padding:8px 14px;

font-size:12px;

border-radius:40px;

}

.asset-nav-inner .nav-link i{

width:28px;
height:28px;

font-size:11px;

}

}



/*==============================
        MOBILE NAVIGATION
==============================*/

@media (max-width:768px){

.asset-navigation{
    padding:70px 10px 14px;
}

.asset-nav-inner{
    display:flex !important;
    flex-wrap:nowrap !important;
    overflow-x:auto;
    overflow-y:hidden;
    align-items:center;
    justify-content:flex-start;
    gap:8px;
    padding-bottom:6px;
    -webkit-overflow-scrolling:touch;
    scrollbar-width:none;
}

.asset-nav-inner::-webkit-scrollbar{
    display:none;
}

.asset-nav-inner .nav-link{

    display:inline-flex !important;

    align-items:center;
    justify-content:center;

    flex:0 0 auto !important;

    width:auto !important;
    max-width:none !important;
    min-width:max-content !important;

    white-space:nowrap;

    padding:9px 14px;

    border-radius:40px;

    font-size:12px;
}

.asset-nav-inner .nav-link i{

    width:24px;
    height:24px;

    font-size:10px;

    margin:0;
}

.asset-nav-inner .nav-link span{

    display:inline-block;
    font-size:11px;
    line-height:1;
}

}
</style>

@php
    $isBrowseActive = request()->routeIs('browse-assets') || request()->routeIs('frontend.asset.marketplace') || request()->is('assets*') || request()->is('browse-assets*');
    $isPackageActive = request()->routeIs('package-deals') || request()->is('package-deals*');
    $isSellActive = request()->routeIs('sell-asset') || request()->routeIs('frontend.asset.registration') || request()->is('sell-asset*') || request()->is('asset-registration*');
    $isBuyActive = request()->routeIs('looking-to-buy') || request()->routeIs('register-interest*') || request()->is('looking-to-buy*');
    $isMatcherActive = request()->routeIs('project-matcher') || request()->is('project-matcher*');
    $isVerificationActive = request()->routeIs('verification-inspection') || request()->is('verification-inspection*');
@endphp

<section class="asset-navigation">

    <div class="asset-nav-inner">

        <a href="{{ route('browse-assets') }}" class="nav-link {{ $isBrowseActive ? 'active' : '' }}" data-page="browsePage">
            <i class="fas fa-layer-group"></i>
            <span>Browse Assets</span>
        </a>

        <a href="{{ route('package-deals') }}" class="nav-link {{ $isPackageActive ? 'active' : '' }}" data-page="packagePage">
            <i class="fas fa-box-open"></i>
            <span>Package Deals</span>
        </a>

        <a href="{{ route('sell-asset') }}" class="nav-link {{ $isSellActive ? 'active' : '' }}" data-page="sellPage">
            <i class="fas fa-tags"></i>
            <span>Sell Asset</span>
        </a>

        <a href="{{ route('looking-to-buy') }}" class="nav-link {{ $isBuyActive ? 'active' : '' }}">
            <i class="fas fa-search"></i>
            <span>Looking To Buy</span>
        </a>

        <!-- <a href="{{ route('project-matcher') }}" class="nav-link {{ $isMatcherActive ? 'active' : '' }}" data-page="matcherPage">
            <i class="fas fa-link"></i>
            <span>Project Matcher</span>
        </a> -->

        <a href="{{ route('verification-inspection') }}" class="nav-link {{ $isVerificationActive ? 'active' : '' }}" data-page="verificationPage">
            <i class="fas fa-shield-virus"></i>
            <span>Verification</span>
        </a>

    </div>

</section>