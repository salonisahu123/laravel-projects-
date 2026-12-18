<!-- =========================================
     INSIGHT PREMIUM HEADER - PART 1 (HTML)
     Unique Class Names (No CSS Conflict)
========================================= -->
<style>
    /*==========================================
  INSIGHT PREMIUM HEADER CSS
  PART 1
==========================================*/
/*====================================
MOBILE SIDEBAR ONLY
Desktop & Tablet Unchanged
=====================================*/

@media (max-width:991px){

    .ih-mobile-toggle{

        display:flex;
        width:48px;
        height:48px;
        align-items:center;
        justify-content:center;
        flex-direction:column;
        gap:6px;
        background:transparent !important;
        border:none;
        outline:none;
        box-shadow:none;
        z-index:100001;
        position:relative;
    }

    .ih-mobile-toggle span{

        width:28px;
        height:3px;
        border-radius:50px;
        background:#ffffff !important;
        transition:.35s ease;

    }

    .ih-mobile-toggle:hover{

        background:transparent !important;
        box-shadow:none;

    }

    .ih-mobile-toggle:focus{

        outline:none;
        box-shadow:none;

    }

    /*========================*/

    .ih-nav{

        position:fixed;

        top:76px;

        left:-100%;

        width:300px;

        height:calc(100vh - 76px);

        background:linear-gradient(180deg,#184735,#123729);

        overflow-y:auto;
        overflow-x:hidden;

        padding:18px 22px 40px;

        transition:left .35s ease;

        display:block;

        z-index:99999;

    }

    .ih-nav.active{

        left:0;

    }

    /*========================*/

    .ih-menu{

        display:flex;

        flex-direction:column;

        align-items:flex-start;

        justify-content:flex-start;

        width:100%;

        margin:0 !important;

        padding:0 !important;

    }

    .ih-item{

        width:100%;

        margin:0;

    }

    .ih-link{

        width:100%;

        display:flex;

        align-items:center;

        justify-content:space-between;

        padding:15px 0;

        color:#fff !important;

        border-bottom:1px solid rgba(255,255,255,.08);

    }

    .ih-dropdown-menu{

        margin-top:8px;

    }

}
:root{

    --ih-primary:#184735;
    --ih-secondary:#123729;
    --ih-dark:#0d2219;
    --ih-gold:#d7b56d;
    --ih-gold-light:#f3d99b;
    --ih-white:#ffffff;
    --ih-black:#111111;

    --ih-border:rgba(255,255,255,.14);

    --ih-shadow:
    0 18px 45px rgba(0,0,0,.18);

    --ih-radius:14px;

    --ih-transition:.35s ease;

}

/*===============================
RESET
================================*/

*{

    margin:0;
    padding:0;
    box-sizing:border-box;

}

html{

    scroll-behavior:smooth;

}

body{

    overflow-x:hidden;

}

/*===============================
HEADER
================================*/

.ih-header{

    position:fixed;

    top:0;

    left:0;

    width:100%;

    z-index:99999;

    background:transparent;

    transition:all .35s ease;

}

.ih-header::before{

    content:"";

    position:absolute;

    inset:0;

    background:

    linear-gradient(
    180deg,
    rgba(0,0,0,.40),
    rgba(0,0,0,.18),
    transparent);

    pointer-events:none;

}

.ih-header::after{

    content:"";

    position:absolute;

    left:0;

    bottom:0;

    width:100%;

    height:1px;

    background:rgba(255,255,255,.10);

    transition:.35s;

}

/*===============================
SCROLL HEADER
================================*/

.ih-header.ih-scroll{

    background:

    linear-gradient(
    90deg,
    #184735,
    #1d5740,
    #184735);

    backdrop-filter:blur(22px);

    -webkit-backdrop-filter:blur(22px);

    box-shadow:

    0 15px 45px rgba(0,0,0,.18);

}

.ih-header.ih-scroll::after{

    background:rgba(255,255,255,.18);

}

/*===============================
CONTAINER
================================*/

.ih-container{

    width:min(1320px,92%);

    margin:auto;

    height:84px;

    display:flex;

    align-items:center;

    justify-content:space-between;

    transition:.35s;

    position:relative;

    z-index:5;

}

.ih-header.ih-scroll .ih-container{

    height:76px;

}

/*===============================
LOGO
================================*/

.ih-brand{

    display:flex;

    align-items:center;

    gap:18px;

    text-decoration:none;

    flex-shrink:0;

}

.ih-brand-left{

    display:flex;

    flex-direction:column;

}

.ih-logo-title{

    font-size:28px;

    color:#fff;

    line-height:1;

    letter-spacing:1px;

    font-weight:700;

    transition:.35s;

}

.ih-logo-title span{

    display:block;

    margin-top:6px;

    font-size:11px;

    letter-spacing:4px;

    color:#fff;

    transition:.35s;

}

.ih-divider{

    width:1px;

    height:46px;

    background:rgba(255,255,255,.22);

}

.ih-brand-right{

    display:flex;

    flex-direction:column;

}

.ih-brand-right span{

    font-size:13px;

    color:#fff;

    font-weight:700;

    line-height:1.35;

}

.ih-brand-right small{

    font-size:12px;

    color:rgba(255,255,255,.82);

    margin-top:3px;

}

/*===============================
SCROLL COLORS
================================*/

.ih-header.ih-scroll .ih-logo-title,

.ih-header.ih-scroll .ih-logo-title span,

.ih-header.ih-scroll .ih-brand-right span,

.ih-header.ih-scroll .ih-brand-right small{

    color:#fff;

}

.ih-header.ih-scroll .ih-divider{

    background:rgba(255,255,255,.28);

}

/*===============================
NAVIGATION
================================*/

.ih-nav{

    display:flex;

    align-items:center;

}

.ih-menu{

    display:flex;

    align-items:center;

    list-style:none;

    gap:34px;

}

.ih-item{

    position:relative;

}

.ih-link{

    position:relative;

    display:flex;

    align-items:center;

    gap:8px;

    text-decoration:none;

    color:#fff;

    font-size:15px;

    font-weight:600;

    padding:10px 0;

    transition:.35s;

}

.ih-link::after{

    content:"";

    position:absolute;

    left:0;

    bottom:-6px;

    width:0;

    height:2px;

    border-radius:20px;

    background:var(--ih-gold);

    transition:.35s;

}

.ih-link:hover{

    color:var(--ih-gold);

}

.ih-link:hover::after{

    width:100%;

}

.ih-active{

    color:var(--ih-gold);

}

.ih-active::after{

    width:100%;

}

.ih-arrow{

    width:15px;

    height:15px;

    transition:.35s;

}

.ih-dropdown:hover .ih-arrow{

    transform:rotate(180deg);

}

/*==========================================
  PART 2
  DROPDOWN + ACTIONS + LOGIN + SEARCH
==========================================*/

/*===============================
RIGHT ACTIONS
================================*/

.ih-actions{

    display:flex;

    align-items:center;

    gap:16px;

    flex-shrink:0;

}

/*===============================
SEARCH BUTTON
================================*/

.ih-search-btn{

    width:46px;

    height:46px;

    border:none;

    border-radius:50%;

    background:transparent;

    color:#fff;

    display:flex;

    align-items:center;

    justify-content:center;

    cursor:pointer;

    transition:all .35s ease;

}

.ih-search-btn i{

    font-size:18px;

}

.ih-search-btn:hover{

    background:rgba(255,255,255,.12);

    transform:rotate(90deg);

}

.ih-header.ih-scroll .ih-search-btn{

    color:#fff;

}

.ih-header.ih-scroll .ih-search-btn:hover{

    background:rgba(255,255,255,.14);

}

/*===============================
LOGIN BUTTON
================================*/

.ih-login-btn{

    position:relative;

    overflow:hidden;

    display:inline-flex;

    align-items:center;

    justify-content:center;

    padding:13px 28px;

    border-radius:12px;

    background:#fff;

    color:var(--ih-primary);

    font-size:15px;

    font-weight:700;

    text-decoration:none;

    transition:all .35s ease;

    box-shadow:

    0 12px 35px rgba(0,0,0,.18);

}

.ih-login-btn:hover{

    transform:translateY(-3px);

    box-shadow:

    0 18px 45px rgba(0,0,0,.22);

}

.ih-login-btn::before{

    content:"";

    position:absolute;

    top:0;

    left:-120%;

    width:100%;

    height:100%;

    background:

    linear-gradient(

    90deg,

    transparent,

    rgba(255,255,255,.55),

    transparent

    );

    transition:.7s;

}

.ih-login-btn:hover::before{

    left:120%;

}

.ih-header.ih-scroll .ih-login-btn{

    background:#fff;

    color:var(--ih-primary);

}

/*===============================
DROPDOWN
================================*/

.ih-dropdown{

    position:relative;

}

.ih-dropdown-menu{

    position:absolute;

    top:120%;

    left:0;

    width:280px;

    list-style:none;

    background:#fff;

    border-radius:18px;

    padding:14px 0;

    opacity:0;

    visibility:hidden;

    transform:translateY(20px);

    transition:.35s;

    box-shadow:

    0 30px 60px rgba(0,0,0,.18);

    overflow:hidden;

    z-index:99999;

}

.ih-dropdown:hover>.ih-dropdown-menu{

    opacity:1;

    visibility:visible;

    transform:translateY(0);

}

.ih-dropdown-menu li{

    width:100%;

}

.ih-dropdown-menu li a{

    display:flex;

    align-items:center;

    justify-content:space-between;

    padding:15px 24px;

    color:var(--ih-primary);

    text-decoration:none;

    font-size:15px;

    font-weight:600;

    transition:.35s;

}

.ih-dropdown-menu li a::after{

    content:"➜";

    color:var(--ih-gold);

    opacity:0;

    transform:translateX(-8px);

    transition:.35s;

}

.ih-dropdown-menu li:hover>a{

    background:#f6f8f7;

    color:var(--ih-primary);

    padding-left:30px;

}

.ih-dropdown-menu li:hover>a::after{

    opacity:1;

    transform:translateX(0);

}

/*===============================
MEGA DROPDOWN SHADOW
================================*/

.ih-dropdown-menu::before{

    content:"";

    position:absolute;

    top:0;

    left:0;

    width:100%;

    height:4px;

    background:

    linear-gradient(

    90deg,

    var(--ih-gold),

    #f0d48a,

    var(--ih-gold)

    );

}

/*===============================
LINK HOVER
================================*/

.ih-item:hover>.ih-link{

    color:var(--ih-gold);

}

.ih-header.ih-scroll .ih-link{

    color:#fff;

}

.ih-header.ih-scroll .ih-link:hover{

    color:var(--ih-gold);

}

/*===============================
HEADER ANIMATION
================================*/

.ih-header{

    animation:headerFade .5s ease;

}

@keyframes headerFade{

    from{

        opacity:0;

        transform:translateY(-20px);

    }

    to{

        opacity:1;

        transform:translateY(0);

    }

}
/*==========================================
  PART 3
  RESPONSIVE (1400px / 1200px / 1100px / 991px)
==========================================*/

/*===============================
1400px
================================*/

@media (max-width:1400px){

    .ih-container{
        width:95%;
    }

    .ih-menu{
        gap:28px;
    }

    .ih-logo-title{
        font-size:26px;
    }

    .ih-brand-right span{
        font-size:12px;
    }

    .ih-brand-right small{
        font-size:11px;
    }

    .ih-link{
        font-size:14px;
    }

    .ih-login-btn{
        padding:12px 24px;
    }

}

/*===============================
1200px
================================*/

@media (max-width:1200px){

    .ih-container{
        width:96%;
        height:80px;
    }

    .ih-header.ih-scroll .ih-container{
        height:74px;
    }

    .ih-brand{
        gap:14px;
    }

    .ih-divider{
        height:40px;
    }

    .ih-logo-title{
        font-size:24px;
    }

    .ih-logo-title span{
        font-size:10px;
        letter-spacing:3px;
    }

    .ih-brand-right{
        display:none;
    }

    .ih-menu{
        gap:22px;
    }

    .ih-link{
        font-size:14px;
    }

    .ih-login-btn{
        padding:11px 22px;
        font-size:14px;
    }

}

/*===============================
1100px
================================*/

@media (max-width:1100px){

    .ih-menu{
        gap:18px;
    }

    .ih-link{
        font-size:13px;
    }

    .ih-search-btn{
        width:42px;
        height:42px;
    }

    .ih-login-btn{
        padding:10px 20px;
    }

}

/*===============================
991px
================================*/

@media (max-width:991px){

    .ih-mobile-toggle{

        display:flex;

        width:46px;

        height:46px;

        border:none;

        background:transparent;

        align-items:center;

        justify-content:center;

        cursor:pointer;

        flex-direction:column;

        gap:5px;

    }

    .ih-mobile-toggle span{

        width:28px;

        height:3px;

        border-radius:50px;

        background:#fff;

        transition:.35s;

    }

    .ih-header.ih-scroll .ih-mobile-toggle span{

        background:#fff;

    }

    .ih-nav{

        position:fixed;

        top:84px;

        left:-100%;

        width:320px;

        height:calc(100vh - 84px);

        background:linear-gradient(
        180deg,
        #184735,
        #123729);

        transition:.35s;

        overflow:auto;

        padding:30px;

        box-shadow:0 25px 60px rgba(0,0,0,.25);

    }

    .ih-nav.active{

        left:0;

    }

    .ih-menu{

        display:block;

    }

    .ih-item{

        margin-bottom:12px;

    }

    .ih-link{

        display:flex;

        justify-content:space-between;

        padding:15px 0;

        border-bottom:1px solid rgba(255,255,255,.10);

        color:#fff !important;

        font-size:15px;

    }

    .ih-dropdown-menu{

        position:relative;

        top:0;

        left:0;

        width:100%;

        opacity:1;

        visibility:visible;

        transform:none;

        display:none;

        background:#205741;

        border-radius:12px;

        margin-top:10px;

        box-shadow:none;

    }

    .ih-dropdown.active>.ih-dropdown-menu{

        display:block;

    }

    .ih-dropdown-menu li a{

        color:#fff;

        padding:14px 18px;

    }

    .ih-dropdown-menu li:hover>a{

        background:#2d6d54;

        color:#fff;

    }

    .ih-actions{

        gap:10px;

    }

    .ih-login-btn{

        padding:10px 18px;

    }

}
/*==========================================
  PART 4
  MOBILE + SMALL DEVICES + FINAL POLISH
==========================================*/

/*===============================
768px
================================*/

@media (max-width:768px){

    .ih-container{

        width:94%;

        height:76px;

    }

    .ih-header.ih-scroll .ih-container{

        height:72px;

    }

    .ih-logo-title{

        font-size:22px;

    }

    .ih-logo-title span{

        font-size:10px;

        letter-spacing:2px;

    }

    .ih-divider{

        display:none;

    }

    .ih-nav{

        top:76px;

        width:100%;

        height:calc(100vh - 76px);

        padding:25px;

    }

    .ih-link{

        font-size:15px;

    }

    .ih-dropdown-menu li a{

        font-size:14px;

    }

    .ih-search-btn{

        width:42px;

        height:42px;

    }

    .ih-login-btn{

        padding:10px 18px;

        font-size:14px;

    }

}

/*===============================
576px
================================*/

@media (max-width:576px){

    .ih-container{

        width:92%;

    }

    .ih-logo-title{

        font-size:20px;

    }

    .ih-logo-title span{

        font-size:9px;

    }

    .ih-search-btn{

        display:none;

    }

    .ih-login-btn{

        display:none;

    }

    .ih-mobile-toggle{

        width:42px;

        height:42px;

    }

    .ih-mobile-toggle span{

        width:26px;

    }

}

/*===============================
420px
================================*/

@media (max-width:420px){

    .ih-container{

        height:70px;

    }

    .ih-header.ih-scroll .ih-container{

        height:66px;

    }

    .ih-logo-title{

        font-size:18px;

    }

    .ih-nav{

        top:-130px;

        height:calc(100vh - 70px);

        padding:20px;

    }

}

/*===============================
HEADER SHADOW
================================*/

.ih-header{

    box-shadow:none;

}

.ih-header.ih-scroll{

    box-shadow:
    0 10px 40px rgba(0,0,0,.18);

}

/*===============================
SMOOTH TRANSITION
================================*/

.ih-header,
.ih-container,
.ih-brand,
.ih-logo-title,
.ih-logo-title span,
.ih-brand-right,
.ih-link,
.ih-search-btn,
.ih-login-btn,
.ih-dropdown-menu,
.ih-arrow{

    transition:all .35s ease;

}

/*===============================
SELECTION
================================*/

::selection{

    background:#184735;

    color:#ffffff;

}

::-moz-selection{

    background:#184735;

    color:#ffffff;

}

/*===============================
SCROLLBAR
================================*/

::-webkit-scrollbar{

    width:8px;

}

::-webkit-scrollbar-track{

    background:#f2f2f2;

}

::-webkit-scrollbar-thumb{

    background:#184735;

    border-radius:50px;

}

::-webkit-scrollbar-thumb:hover{

    background:#123729;

}

/*===============================
FOCUS
================================*/

a:focus,
button:focus{

    outline:none;

}

/*===============================
IMAGE
================================*/

img{

    max-width:100%;

    height:auto;

    display:block;

}

/*===============================
UTILITY
================================*/

.ih-hidden{

    display:none !important;

}

.ih-show{

    display:block !important;

}

.ih-flex{

    display:flex;

}

.ih-center{

    display:flex;

    align-items:center;

    justify-content:center;

}

/*===============================
END
================================*/
</style>
<header class="ih-header" id="ihHeader">

    <div class="ih-container">

        <!-- ================= Logo ================= -->

        <a href="{{ route('home') }}" class="ih-brand">

            <div class="ih-brand-left">

                <h2 class="ih-logo-title">
                   For 
                   The Hotelier
                </h2>

            </div>

            <div class="ih-divider"></div>

            <div class="ih-brand-right">

                <span>
                    Hospitality Investment Advisory
                </span>

                <small>
                    MP Tourism Policy 2025
                </small>

            </div>

        </a>

        <!-- ================= Navigation ================= -->

        <nav class="ih-nav" id="ihNav">

            <ul class="ih-menu">

                <!-- Home -->

                <li class="ih-item">

                    <a href="{{ route('home') }}"
                       class="ih-link ih-active">
                        Home
                    </a>

                </li>

                <!-- Solutions -->

                <li class="ih-item ih-dropdown">

                    <a href="javascript:void(0)"
                       class="ih-link">

                        Solutions

                        <svg class="ih-arrow"
                             viewBox="0 0 24 24">

                            <path
                                d="M6 9L12 15L18 9"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"/>

                        </svg>

                    </a>

                    <ul class="ih-dropdown-menu">
                         <li>

                            <a href="{{ route('viabilities') }}">
                                Project Viabilities
                            </a>

                        </li>
                        
                            <li>

                            <a href="{{ route('subsidyy') }}">
                                Subsidy & Policy
                            </a>

                        </li>
                        
                          <li>

                            <a href="{{ route('projectplaning') }}">
                                Vendor Planning
                            </a>

                        </li>
                        <li>

                            <a href="{{ route('brand') }}">
                                Brand Insights
                            </a>

                        </li>

                    

                      

                   

                    </ul>

                </li>

                <!-- Hospitality -->

                <li class="ih-item ih-dropdown">

                    <a href="javascript:void(0)"
                       class="ih-link">

                        Hospitality Opportunities

                        <svg class="ih-arrow"
                             viewBox="0 0 24 24">

                            <path
                                d="M6 9L12 15L18 9"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"/>

                        </svg>

                    </a>

                    <ul class="ih-dropdown-menu">

                        <li>

                            <a href="{{ route('frontend.property.marketplace') }}">
                                Hotel Properties
                            </a>

                        </li>

                        <li>

                            <a href="{{ route('frontend.asset.marketplace') }}">
                                Assets
                            </a>

                        </li>

                        <li>

                            <a href="{{ route('frontend.job.marketplace') }}">
                                Human Talent
                            </a>

                        </li>

                    </ul>

                </li>

                <!-- About -->

                <li class="ih-item">

                    <a href="{{ route('about') }}"
                       class="ih-link">
                        About Us
                    </a>

                </li>

                <!-- Contact -->

                <li class="ih-item">

                    <a href="{{ route('contact') }}"
                       class="ih-link">
                        Contact Us
                    </a>

                </li>

            </ul>

        </nav>

        <!-- ================= Right Area ================= -->

        <div class="ih-actions">

            <!-- Search -->


            <!-- Login -->

<a href="{{ route('login') }}" class="ih-login-btn">
    <i class="fa-solid fa-user"></i>
     Login
</a>

            <!-- Mobile -->

            <button
                class="ih-mobile-toggle"
                id="ihMobileToggle">

                <span></span>
                <span></span>
                <span></span>

            </button>

        </div>

    </div>

</header>

<script>
/*==========================================
INSIGHT HEADER JAVASCRIPT
GREEN SCROLL VERSION
==========================================*/

document.addEventListener("DOMContentLoaded", function () {

    const header = document.getElementById("ihHeader");
    const mobileBtn = document.getElementById("ihMobileToggle");
    const nav = document.getElementById("ihNav");

    /*==========================================
      GREEN HEADER ON SCROLL
    ==========================================*/

    function headerScroll() {

        if (window.scrollY > 50) {

            header.classList.add("ih-scroll");

        } else {

            header.classList.remove("ih-scroll");

        }

    }

    window.addEventListener("scroll", headerScroll);
    window.addEventListener("load", headerScroll);

    /*==========================================
      MOBILE MENU
    ==========================================*/

    if (mobileBtn) {

        mobileBtn.addEventListener("click", function () {

            nav.classList.toggle("active");
            this.classList.toggle("active");

        });

    }

    /*==========================================
      MOBILE DROPDOWN
    ==========================================*/

    document.querySelectorAll(".ih-dropdown > .ih-link")
    .forEach(function(link){

        link.addEventListener("click",function(e){

            if(window.innerWidth <= 991){

                e.preventDefault();

                this.parentElement.classList.toggle("active");

            }

        });

    });

    /*==========================================
      ACTIVE MENU
    ==========================================*/

    const current = window.location.href;

    document.querySelectorAll(".ih-link").forEach(function(link){

        if(link.href === current){

            document.querySelectorAll(".ih-link").forEach(function(item){

                item.classList.remove("ih-active");

            });

            link.classList.add("ih-active");

        }

    });

    /*==========================================
      CLOSE MOBILE MENU
    ==========================================*/

    document.addEventListener("click",function(e){

        if(
            nav &&
            !nav.contains(e.target) &&
            mobileBtn &&
            !mobileBtn.contains(e.target)
        ){

            nav.classList.remove("active");

            mobileBtn.classList.remove("active");

        }

    });

    /*==========================================
      ESC CLOSE
    ==========================================*/

    document.addEventListener("keyup",function(e){

        if(e.key === "Escape"){

            nav.classList.remove("active");

            mobileBtn.classList.remove("active");

        }

    });

    /*==========================================
      SHRINK HEADER
    ==========================================*/

    window.addEventListener("scroll",function(){

        if(window.scrollY > 60){

            header.style.padding = "0";

        }else{

            header.style.padding = "";

        }

    });

});

/*==========================================
SMOOTH SCROLL EFFECT
==========================================*/

window.addEventListener("scroll", function(){

    const header = document.getElementById("ihHeader");

    if(window.scrollY > 50){

        header.classList.add("ih-scroll");

    }else{

        header.classList.remove("ih-scroll");

    }

});

/*==========================================
OPTIONAL STICKY SHADOW
==========================================*/

window.addEventListener("scroll",function(){

    const header = document.querySelector(".ih-header");

    if(window.scrollY > 120){

        header.style.boxShadow =
        "0 15px 40px rgba(0,0,0,.18)";

    }else{

        header.style.boxShadow = "";

    }

});

/*==========================================
PREVENT MENU FLICKER
==========================================*/

window.addEventListener("resize",function(){

    if(window.innerWidth > 991){

        document
        .getElementById("ihNav")
        .classList.remove("active");

        document
        .getElementById("ihMobileToggle")
        .classList.remove("active");

    }

});

/*==========================================
HEADER TRANSITION
==========================================*/

const style = document.createElement("style");

style.innerHTML = `
.ih-header{
transition:
background .35s ease,
box-shadow .35s ease,
height .35s ease,
padding .35s ease;
}

.ih-header.ih-scroll{
background:#184735 !important;
}
`;

document.head.appendChild(style);
</script>