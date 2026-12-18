
@extends('frontend.layouts.app')

@section('title', 'Vendor Registration')

@section('content')

  
  
    <link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
<style>
html {
    scroll-behavior: smooth;
}
/*=========================================
        LUXURY HERO
=========================================*/
#projectDetails{
    transition:.35s ease;
}

.project-card{
    cursor:pointer;
    transition:.35s;
}

.project-card.active{
    border-color:#d4af37;
    transform:translateY(-8px);
    box-shadow:0 15px 40px rgba(0,0,0,.18);
}
.luxury-hero{

    position:relative;

    width:100%;

    height:100vh;

    overflow:hidden;

    background:
    linear-gradient(
        90deg,
        rgba(6,24,18,.92) 0%,
        rgba(6,24,18,.75) 35%,
        rgba(6,24,18,.40) 65%,
        rgba(6,24,18,.12) 100%
    ),
    url("https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=2200&q=80");

    background-size:cover;

    background-position:center;

    background-repeat:no-repeat;

}

/*=========================================*/

.hero-overlay{

    position:absolute;

    inset:0;

    background:
    radial-gradient(circle at top right,
    rgba(215,170,73,.18),
    transparent 45%),

    linear-gradient(
        to bottom,
        rgba(0,0,0,.08),
        rgba(0,0,0,.35)
    );

    z-index:1;

}

/*=========================================
        HERO CONTAINER
=========================================*/

.hero-container{

    position:absolute;

    top:50%;

    left:50px;

    transform:translateY(-50%);

    width:650px;

    z-index:10;

}

/*=========================================
        HERO CONTENT
=========================================*/

.hero-content{

    width:100%;

    margin:0;

    text-align:left;

}

/*=========================================
        BADGE
=========================================*/

.hero-badge{

    display:inline-flex;

    align-items:center;

    gap:10px;

    padding:12px 22px;

    border-radius:50px;

    background:rgba(20,74,48,.90);

    border:1px solid rgba(255,255,255,.12);

    color:#fff;

    font-size:12px;

    font-weight:700;

    letter-spacing:1px;

    text-transform:uppercase;

    backdrop-filter:blur(15px);

    margin-bottom:28px;

}

.badge-dot{

    width:10px;

    height:10px;

    border-radius:50%;

    background:#57d96f;

    box-shadow:0 0 15px #57d96f;

}

/*=========================================
        HEADING
=========================================*/

.hero-content h1{

    font-family:"Cormorant Garamond",serif;

    font-size:76px;

    line-height:1.03;

    color:#fff;

    font-weight:500;

    margin:0 0 24px;

}

.hero-content h1 span{

    color:#d9aa4a;

}

/*=========================================
        PARAGRAPH
=========================================*/

.hero-content p{

    max-width:560px;

    color:rgba(255,255,255,.88);

    font-size:20px;

    line-height:1.8;

    margin-bottom:40px;

}


/*=========================================
        HERO BUTTONS
=========================================*/

.hero-buttons{

    display:flex;

    align-items:center;

    gap:18px;

    flex-wrap:wrap;

    margin-top:15px;

}

/*=========================================
        PRIMARY BUTTON
=========================================*/

.btn-primary{

    position:relative;

    display:inline-flex;

    align-items:center;

    justify-content:center;

    gap:12px;

    min-width:240px;

    height:60px;

    padding:0 35px;

    border-radius:60px;

    background:linear-gradient(
        135deg,
        #f6dc97 0%,
        #ddb04d 45%,
        #c98b28 100%
    );

    color:#173126;

    font-size:15px;

    font-weight:700;

    text-decoration:none;

    overflow:hidden;

    transition:.35s ease;

    box-shadow:
    0 18px 40px rgba(201,139,40,.35);

}

.btn-primary i{

    transition:.35s;

}

.btn-primary:hover{

    transform:translateY(-6px);

    box-shadow:
    0 30px 60px rgba(201,139,40,.45);

}

.btn-primary:hover i{

    transform:translateX(6px);

}

/* Gold Shine */

.btn-primary::before{

    content:"";

    position:absolute;

    top:0;

    left:-120%;

    width:60%;

    height:100%;

    transform:skewX(-25deg);

    background:rgba(255,255,255,.35);

    transition:.8s;

}

.btn-primary:hover::before{

    left:160%;

}

/*=========================================
        GLASS BUTTON
=========================================*/

.btn-outline{

    display:inline-flex;

    align-items:center;

    justify-content:center;

    gap:12px;

    min-width:250px;

    height:60px;

    padding:0 35px;

    border-radius:60px;

    /*background:rgba(255,255,255,.08);*/

    border:1px solid rgba(255,255,255,.18);

    backdrop-filter:blur(18px);

    -webkit-backdrop-filter:blur(18px);

    color:#fff;

    text-decoration:none;

    font-size:15px;

    font-weight:600;

    transition:.35s;

}

.btn-outline:hover{

    background:#fff;

    color:#173126;

    transform:translateY(-6px);

    box-shadow:

    0 20px 45px rgba(0,0,0,.22);

}

.btn-outline i{

    color:#d8aa48;

    transition:.35s;

}

.btn-outline:hover i{

    color:#173126;

}

/*=========================================
        TRUST SECTION
=========================================*/

.hero-trust{

    display:flex;

    align-items:center;

    gap:30px;

    margin-top:55px;

}

.trust-item{

    transition:.35s;

}

.trust-item:hover{

    transform:translateY(-5px);

}

.trust-item h3{

    font-family:"Cormorant Garamond",serif;

    font-size:42px;

    color:#d8aa48;

    margin-bottom:5px;

}

.trust-item span{

    color:#fff;

    font-size:14px;

    letter-spacing:.4px;

    opacity:.9;

}

.trust-divider{

    width:1px;

    height:45px;

    background:rgba(255,255,255,.18);

}

/*=========================================
        GOLD LINE
=========================================*/

.hero-content::after{

    content:"";

    display:block;

    width:90px;

    height:4px;

    margin-top:30px;

    border-radius:50px;

    background:linear-gradient(
        90deg,
        #f5d98d,
        #c98b28
    );

}


/*=========================================
        PREMIUM ANIMATIONS
=========================================*/

.hero-badge{
    animation:fadeDown .8s ease;
}

.hero-content h1{
    animation:fadeLeft 1s ease;
}

.hero-content p{
    animation:fadeLeft 1.2s ease;
}

.hero-buttons{
    animation:fadeUp 1.4s ease;
}

.hero-trust{
    animation:fadeUp 1.6s ease;
}

/*=========================================*/

@keyframes fadeLeft{

    from{
        opacity:0;
        transform:translateX(-70px);
    }

    to{
        opacity:1;
        transform:translateX(0);
    }

}

@keyframes fadeDown{

    from{
        opacity:0;
        transform:translateY(-40px);
    }

    to{
        opacity:1;
        transform:translateY(0);
    }

}

@keyframes fadeUp{

    from{
        opacity:0;
        transform:translateY(45px);
    }

    to{
        opacity:1;
        transform:translateY(0);
    }

}

/*=========================================
        BACKGROUND ZOOM
=========================================*/

.luxury-hero{

    animation:heroZoom 20s ease-in-out infinite alternate;

}

@keyframes heroZoom{

    from{
        background-size:100%;
    }

    to{
        background-size:108%;
    }

}

/*=========================================
        FLOATING GOLD LIGHT
=========================================*/

.luxury-hero::before{

    content:"";

    position:absolute;

    width:650px;

    height:650px;

    right:-220px;

    top:-180px;

    border-radius:50%;

    background:radial-gradient(
        circle,
        rgba(215,170,73,.22),
        transparent 70%
    );

    filter:blur(90px);

    animation:floatGlow 10s ease-in-out infinite;

    z-index:0;

}

@keyframes floatGlow{

    0%{
        transform:translateY(0) scale(1);
    }

    50%{
        transform:translateY(-25px) scale(1.08);
    }

    100%{
        transform:translateY(0) scale(1);
    }

}

/*=========================================
        PREMIUM TEXT
=========================================*/

.hero-content h1{

    text-shadow:
    0 10px 30px rgba(0,0,0,.35);

}

.hero-content p{

    text-shadow:
    0 2px 10px rgba(0,0,0,.20);

}

/*=========================================
        HOVER EFFECTS
=========================================*/

.hero-content h1 span{

    transition:.35s;

}

.hero-content:hover h1 span{

    color:#f7dc98;

}

.hero-badge{

    transition:.35s;

}

.hero-badge:hover{

    transform:translateY(-3px);

    background:#1b5a3d;

}

.trust-item:hover{

    transform:translateY(-5px);

}

.trust-item:hover h3{

    color:#f6d88f;

}

/*=========================================
        SCROLL INDICATOR
=========================================*/

.scroll-indicator{

    position:absolute;

    left:50%;

    bottom:35px;

    transform:translateX(-50%);

    width:30px;

    height:50px;

    border:2px solid rgba(255,255,255,.35);

    border-radius:40px;

    display:flex;

    justify-content:center;

    z-index:10;

}

.scroll-indicator span{

    width:6px;

    height:10px;

    margin-top:8px;

    border-radius:20px;

    background:#d8aa48;

    animation:scrollMove 1.6s infinite;

}

@keyframes scrollMove{

    0%{

        opacity:1;

        transform:translateY(0);

    }

    100%{

        opacity:0;

        transform:translateY(16px);

    }

}

/*=========================================
        RESPONSIVE
=========================================*/

@media(max-width:1200px){

.hero-container{

    left:40px;

    width:600px;

}

.hero-content h1{

    font-size:62px;

}

}

@media(max-width:992px){

.hero-container{

    left:35px;

    width:560px;

}

.hero-content h1{

    font-size:52px;

}

.hero-content p{

    font-size:18px;

}

.hero-trust{

    flex-wrap:wrap;

    gap:18px;

}

}

@media(max-width:768px){

.luxury-hero{

    background-attachment:scroll;

    height:auto;

    min-height:100vh;

}

.hero-container{

    position:relative;

    top:auto;

    left:auto;

    transform:none;

    width:100%;

    padding:90px 20px;

}

.hero-content{

    max-width:100%;

}

.hero-content h1{

    font-size:42px;

    line-height:1.15;

}

.hero-content p{

    font-size:16px;

}

.hero-buttons{

    flex-direction:column;

    align-items:stretch;

}

.btn-primary,
.btn-outline{

    width:100%;

}

.hero-trust{

    flex-wrap:wrap;

    gap:15px;

}

.trust-divider{

    display:none;

}

.scroll-indicator{

    display:none;

}

}

@media(max-width:480px){

.hero-content h1{

    font-size:34px;

}

.hero-content p{

    font-size:15px;

}

.hero-badge{

    font-size:10px;

    padding:8px 14px;

}

.btn-primary,
.btn-outline{

    height:55px;

    font-size:14px;

}

}

/*=========================================
        PREMIUM FINISH
=========================================*/

*{

    box-sizing:border-box;

    -webkit-font-smoothing:antialiased;

    -moz-osx-font-smoothing:grayscale;

}

.hero-content,
.hero-buttons,
.hero-trust{

    position:relative;

    z-index:5;

}

.hero-overlay{

    pointer-events:none;

}


/*  */
/*==================================
PLANNER WRAPPER
==================================*/

.planner-wrapper{

    width:100%;
    background:#ffffff;

    position:relative;   /* Sticky remove */

    z-index:1;

    border-bottom:1px solid #ececec;

    box-shadow:0 8px 20px rgba(0,0,0,.05);

    margin-bottom:50px;

}


/*==================================
NAVIGATION
==================================*/

.planner-nav{

    width:100%;
    background:#fff;

}


.planner-nav-inner{

    width:100%;
    max-width:1400px;

    margin:auto;

    display:flex;

    align-items:center;

    justify-content:center;

    gap:18px;

    padding:18px 30px;

    overflow-x:auto;

    scrollbar-width:none;

}

.planner-nav-inner::-webkit-scrollbar{

    display:none;

}


/*==================================
TAB
==================================*/

.planner-tab{

    display:flex;

    align-items:center;

    gap:10px;

    padding:6px 12px;

    border-radius:50px;

    text-decoration:none;

    color:#1f3b36;

    font-size:12px;

    font-weight:600;

    transition:.35s;

    white-space:nowrap;

    border:1px solid transparent;

}

.planner-tab span{

    width:34px;

    height:34px;

    border-radius:50%;

    display:flex;

    align-items:center;

    justify-content:center;

    background:#f4efe5;

    color:#b4882d;

    font-size:13px;

    font-weight:700;

    transition:.35s;

}

.planner-tab:hover{

    background:#f8f5ef;

    border-color:#d9c8a5;

    color:#10352d;

}

.planner-tab:hover span{

    background:#c8a35d;

    color:#fff;

}

.planner-tab.active{

    background:#10352d;

    color:#fff;

}

.planner-tab.active span{

    background:#c8a35d;

    color:#fff;

}


/*==================================
RESPONSIVE
==================================*/

@media(max-width:992px){

    .planner-nav-inner{

        justify-content:flex-start;

    }

}

@media(max-width:768px){

    .planner-nav-inner{

        padding:15px;

        gap:12px;

    }

    .planner-tab{

        font-size:13px;

        padding:8px 14px;

    }

    .planner-tab span{

        width:30px;

        height:30px;

        font-size:12px;

    }

}


/* step 1  */
/*=========================================
STEP 1
=========================================*/

#step1{
    position:relative;
    padding:20px 20px !important;
    background:#f8f5ee;
    overflow:hidden;
}

#step1::before{
    content:"";
    position:absolute;
    width:550px;
    height:550px;
    border-radius:50%;
    background:rgba(190,160,80,.08);
    top:-250px;
    right:-180px;
    filter:blur(70px);
}

#step1::after{
    content:"";
    position:absolute;
    width:420px;
    height:420px;
    border-radius:50%;
    background:rgba(13,63,48,.06);
    bottom:-180px;
    left:-150px;
    filter:blur(70px);
}

.planner-container{

    margin:0px 20px;
    position:relative;
    z-index:5;
}

/*=========================================
HEADER
=========================================*/

.step-header{
    max-width:850px;
    margin-bottom:20px;
}

.step-badge{

    display:inline-flex;
    align-items:center;
    gap:8px;

    padding:6px 16px;

    border-radius:50px;

    background:#ffffff;

    border:1px solid #d7c69b;

    color:#b6882e;

    font-size:11px;

    font-weight:700;

    letter-spacing:2px;

    text-transform:uppercase;

    margin-bottom:12px;

    box-shadow:0 8px 20px rgba(0,0,0,.04);

}

.step-header h2{

    font-size:38px;

    line-height:1.15;

    color:#163629;

    font-weight:700;

    margin-bottom:10px;

    font-family:Georgia,serif;

}

.step-header h2 span{

    color:#b6882e;

}

.step-header p{

    font-size:14.5px;

    line-height:1.6;

    color:#5f635f;

    max-width:1360px !important;

}

/*=========================================
GRID - ONE SINGLE LINE HORIZONTAL ROW
=========================================*/

.project-grid{

    display:flex;

    gap:14px;

    overflow-x:auto;

    padding:6px 4px 16px 4px;

    margin-top:18px;

    scroll-snap-type:x mandatory;

    scrollbar-width:thin;

    scrollbar-color:#d2b166 rgba(0,0,0,.04);

    -webkit-overflow-scrolling:touch;

}

.project-grid::-webkit-scrollbar{
    height:6px;
}
.project-grid::-webkit-scrollbar-track{
    background:rgba(0,0,0,.04);
    border-radius:10px;
}
.project-grid::-webkit-scrollbar-thumb{
    background:#d2b166;
    border-radius:10px;
}

/*=========================================
CARD - COMPACT, CONSISTENT & SLEEK
=========================================*/

.project-card{

    flex:0 0 calc((100% - 84px) / 7);

    min-width:155px;

    max-width:200px;

    scroll-snap-align:start;

    position:relative;

    background:#fff;

    border:1.5px solid #ece2c7;

    border-radius:18px;

    padding:18px 16px;

    overflow:hidden;

    cursor:pointer;

    transition:all .35s cubic-bezier(0.25, 0.8, 0.25, 1);

    box-shadow:0 6px 20px rgba(0,0,0,.04);

    display:flex;

    flex-direction:column;

    align-items:flex-start;

}

.project-card::before{

    content:"";

    position:absolute;

    top:0;

    left:0;

    width:100%;

    height:4px;

    background:linear-gradient(90deg,#d2b166,#0f4735);

    transform:scaleX(0);

    transform-origin:left;

    transition:.35s;

}

.project-card:hover{

    transform:translateY(-3px);

    border-color:#d2b166;

    box-shadow:0 12px 28px rgba(15,71,53,.10);

}

.project-card:hover::before{

    transform:scaleX(1);

}

/*=========================================
ACTIVE CARD
=========================================*/

.project-card.active{

    background:linear-gradient(135deg,#163629,#0b231b);

    color:#fff;

    border-color:#0b231b;

    box-shadow:0 14px 34px rgba(7,35,27,.40);

    transform:translateY(-2px);

}

.project-card.active::before{

    transform:scaleX(1);

}

.project-card.active h3{

    color:#fff;

}

.project-card.active p{

    color:rgba(255,255,255,.82);

}

.project-card.active .project-tags span{

    background:rgba(255,255,255,.12);

    color:#fff;

    border-color:rgba(255,255,255,.18);

}

/*=========================================
ICON - CONSISTENT THROUGHOUT
=========================================*/

.project-icon{

    width:46px;

    height:46px;

    border-radius:14px;

    display:flex;

    align-items:center;

    justify-content:center;

    font-size:20px;

    margin-bottom:14px;

    background:linear-gradient(135deg,#f4e7bc,#d9b563);

    color:#143427;

    box-shadow:0 6px 16px rgba(188,151,71,.28);

    flex-shrink:0;

    transition:all .3s ease;

}

.project-card.active .project-icon{

    background:#fff;

    color:#0d3c2f;

    box-shadow:0 6px 16px rgba(0,0,0,.25);

}

/*=========================================
TEXT
=========================================*/

.project-card h3{

    font-size:16px;

    color:#17382a;

    margin-bottom:8px;

    font-family:Georgia,serif;

    line-height:1.25;

    font-weight:700;

}

.project-card p{

    font-size:12px;

    color:#666;

    line-height:1.45;

    margin-bottom:0;

    display:-webkit-box;

    -webkit-line-clamp:2;

    -webkit-box-orient:vertical;

    overflow:hidden;

}


/*=========================================
TAGS
=========================================*/

.project-tags{

    display:flex;

    flex-wrap:wrap;

    gap:10px;

}

.project-tags span{

    padding:10px 18px;

    border-radius:40px;

    border:1px solid #e8ddbe;

    background:#faf7ef;

    color:#846320;

    font-size:13px;

    font-weight:600;

    transition:.35s;

}

.project-card:hover .project-tags span{

    background:#d3b066;

    color:#fff;

    border-color:#d3b066;

}


/*=========================================
PROJECT DETAILS CARD
=========================================*/

.project-details-card{

    margin-top:24px;

    background:#ffffff;

    border-radius:22px;

    padding:30px 36px;

    border:1px solid #e7dec7;

    box-shadow:0 20px 50px rgba(0,0,0,.06);

    position:relative;

    overflow:hidden;

}

.project-details-card::before{

    content:"";

    position:absolute;

    top:0;

    left:0;

    width:100%;

    height:6px;

    background:linear-gradient(90deg,#d7b464,#0f4735);

}

.project-details-card::after{

    content:"";

    position:absolute;

    width:420px;

    height:420px;

    right:-180px;

    top:-180px;

    border-radius:50%;

    background:rgba(15,71,53,.05);

    filter:blur(70px);

}

/*=========================================
TOP
=========================================*/

.details-top{

    display:flex;

    justify-content:space-between;

    align-items:center;

    gap:40px;

    margin-bottom:45px;

}

.details-left{

    display:flex;

    align-items:center;

    gap:25px;

}

.details-icon{

    width:90px;

    height:90px;

    border-radius:24px;

    display:flex;

    justify-content:center;

    align-items:center;

    font-size:36px;

    color:#fff;

    background:linear-gradient(135deg,#0f4735,#1d6a52);

    box-shadow:0 18px 45px rgba(15,71,53,.30);

}

.details-left h2{

    font-size:38px;

    color:#17382a;

    margin-bottom:10px;

    font-family:Georgia,serif;

}

.details-left p{

    font-size:17px;

    color:#666;

    line-height:1.8;

    max-width:650px;

}

.staffing-chip{

    min-width:240px;

    background:#faf7ef;

    border:1px solid #e5d8b8;

    border-radius:18px;

    padding:22px 28px;

    text-align:center;

}

.staffing-chip span{

    display:block;

    font-size:12px;

    letter-spacing:2px;

    color:#9b8b63;

    text-transform:uppercase;

    margin-bottom:8px;

}

.staffing-chip strong{

    color:#0f4735;

    font-size:18px;

    font-weight:700;

}

/*=========================================
DETAIL GRID
=========================================*/

.details-grid{

    display:grid;

    grid-template-columns:repeat(3,1fr);

    gap:28px;

    margin-bottom:45px;

}

/*=========================================
INFO BOX
=========================================*/

.info-box{

    background:#fcfbf8;

    border:1px solid #ece2c8;

    border-radius:22px;

    padding:28px;

    transition:.40s;

    position:relative;

    overflow:hidden;

}

.info-box:hover{

    transform:translateY(-8px);

    box-shadow:0 20px 45px rgba(0,0,0,.08);

}

.info-box::before{

    content:"";

    position:absolute;

    left:0;

    top:0;

    width:5px;

    height:100%;

}

/*=========================================
BOX HEAD
=========================================*/

.box-head{

    display:flex;

    align-items:center;

    gap:14px;

    margin-bottom:22px;

}

.box-head i{

    width:48px;

    height:48px;

    border-radius:14px;

    display:flex;

    justify-content:center;

    align-items:center;

    color:#fff;

    font-size:18px;

}

.box-head h4{

    font-size:22px;

    color:#17382a;

    font-family:Georgia,serif;

}

/*=========================================
WARNING
=========================================*/

.warning-box::before{

    background:#e59d23;

}

.warning-box .box-head i{

    background:#e59d23;

}

.warning-box ul{

    list-style:none;

    padding:0;

    margin:0;

}

.warning-box li{

    position:relative;

    padding-left:24px;

    margin-bottom:16px;

    color:#555;

    line-height:1.7;

}

.warning-box li::before{

    content:"⚠";

    position:absolute;

    left:0;

    color:#e59d23;

}

/*=========================================
VENDOR
=========================================*/

.vendor-box::before{

    background:#0f4735;

}

.vendor-box .box-head i{

    background:#0f4735;

}

.box-sub{
    display:block;
    font-size:12px;
    color:#7c8a83;
    font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;
    margin-top:2px;
    font-weight:normal;
}

.vendor-meta-pill{
    background:rgba(15,71,53,.08);
    color:#0f4735;
    font-size:11.5px;
    font-weight:700;
    padding:5px 12px;
    border-radius:20px;
    border:1px solid rgba(15,71,53,.15);
    white-space:nowrap;
}

.chip-group{
    display:flex;
    flex-wrap:wrap;
    gap:10px;
    margin-bottom:18px;
}

.vendor-chip{
    padding:8px 14px;
    background:#ffffff;
    border:1.5px solid #dfd5be;
    border-radius:30px;
    font-size:12.5px;
    font-weight:600;
    color:#55441b;
    cursor:pointer;
    transition:all .25s ease;
    display:inline-flex;
    align-items:center;
    gap:7px;
    user-select:none;
}

.vendor-chip i{
    font-size:11px;
    transition:transform .2s ease;
    color:#b6882e;
}

.vendor-chip:hover{
    border-color:#0f4735;
    transform:translateY(-1px);
    box-shadow:0 4px 10px rgba(0,0,0,.06);
}

.vendor-chip.selected{
    background:linear-gradient(135deg,#0f4735,#145a43);
    color:#ffffff;
    border-color:#0f4735;
    box-shadow:0 4px 12px rgba(15,71,53,.25);
}

.vendor-chip.selected i{
    color:#f4e7bc;
}

.vendor-action-bar{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:10px;
    margin-bottom:20px;
    padding-bottom:16px;
    border-bottom:1px dashed #e5dbcb;
    flex-wrap:wrap;
}

.btn-vendor-toggle{
    background:none;
    border:none;
    color:#8c6820;
    font-size:12px;
    font-weight:700;
    cursor:pointer;
    text-decoration:underline;
    padding:0;
}

.btn-vendor-proceed{
    background:#0f4735;
    color:#ffffff !important;
    font-size:12px;
    font-weight:700;
    padding:7px 16px;
    border-radius:20px;
    text-decoration:none;
    display:inline-flex;
    align-items:center;
    gap:7px;
    transition:all .25s ease;
}

.btn-vendor-proceed:hover{
    background:#b6882e;
    color:#ffffff !important;
    transform:translateY(-1px);
}

.expert-title{
    font-size:15px;
    color:#17382a;
    margin-bottom:12px;
    font-weight:700;
    display:flex;
    align-items:center;
    gap:8px;
}

.expert-list{
    display:flex;
    flex-wrap:wrap;
    gap:10px;
}

.expert-list span{
    padding:8px 16px;
    border-radius:30px;
    background:#17382a;
    color:#ffffff;
    font-size:12.5px;
    font-weight:600;
    display:inline-flex;
    align-items:center;
    gap:6px;
}

/*=========================================
RISK BOX & STORYTELLING METER
=========================================*/

.risk-box::before{
    background:#c53a2f;
}

.risk-box .box-head i{
    background:#c53a2f;
}

.risk-meter-wrap{
    background:#fff8f8;
    border:1px solid #f2dede;
    border-radius:12px;
    padding:10px 14px;
    margin-bottom:16px;
}

.risk-meter-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    font-size:11.5px;
    color:#666;
    margin-bottom:6px;
}

.risk-badge-high{
    background:rgba(197,58,47,.12);
    color:#c53a2f;
    font-size:10.5px;
    font-weight:800;
    padding:2px 8px;
    border-radius:10px;
    text-transform:uppercase;
    letter-spacing:.5px;
}

.risk-meter-bar{
    height:5px;
    background:#ebd2d0;
    border-radius:6px;
    overflow:hidden;
}

.risk-meter-fill{
    height:100%;
    background:linear-gradient(90deg,#e59d23,#c53a2f);
    border-radius:6px;
    transition:width .5s ease;
}

.interactive-risk-list, .interactive-warning-list{
    list-style:none;
    margin:0;
    padding:0;
}

.interactive-risk-list li{
    position:relative;
    padding-left:26px;
    margin-bottom:14px;
    color:#444;
    font-size:13px;
    line-height:1.6;
}

.interactive-risk-list li::before{
    content:"◆";
    position:absolute;
    left:2px;
    top:0;
    color:#c53a2f;
    font-size:12px;
}

.interactive-warning-list li{
    position:relative;
    padding-left:26px;
    margin-bottom:14px;
    color:#444;
    font-size:13px;
    line-height:1.6;
}

.interactive-warning-list li::before{
    content:"⚠";
    position:absolute;
    left:0;
    top:0;
    color:#e59d23;
    font-size:13px;
}


/*=========================================
HIGHLIGHTS
=========================================*/

.project-highlights{

    display:grid;

    grid-template-columns:repeat(4,1fr);

    gap:22px;

    margin-top:20px;

}

.highlight{

    background:linear-gradient(135deg,#17382a,#0d2f24);

    color:#fff;

    text-align:center;

    padding:28px 20px;

    border-radius:22px;

    transition:.40s;

}

.highlight:hover{

    transform:translateY(-8px);

    box-shadow:0 20px 40px rgba(15,71,53,.30);

}

.highlight h3{

    font-size:38px;

    margin-bottom:10px;

    color:#d9b866;

    font-family:Georgia,serif;

}

.highlight p{

    margin:0;

    color:rgba(255,255,255,.82);

    font-size:15px;

    line-height:1.6;

}



/*=========================================
DETAIL BUTTONS
=========================================*/

.details-buttons{

    display:flex;
    align-items:center;
    justify-content:flex-start;
    gap:18px;
    margin-top:45px;
    flex-wrap:wrap;

}

.btn-primary{

    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:12px;

    padding:18px 34px;

    background:linear-gradient(135deg,#d8b86a,#b98b33);

    color:#fff;

    font-size:15px;
    font-weight:700;
    letter-spacing:.5px;

    text-decoration:none;

    border-radius:60px;

    box-shadow:0 18px 40px rgba(184,136,42,.35);

    transition:.4s;

}

.btn-primary:hover{

    transform:translateY(-5px);

    box-shadow:0 25px 60px rgba(184,136,42,.45);

}

.btn-primary i{

    transition:.35s;

}

.btn-primary:hover i{

    transform:translateX(6px);

}

.btn-outline{

    display:inline-flex;
    align-items:center;
    justify-content:center;

    padding:18px 34px;

    border-radius:60px;

    border:2px solid #184332;

    color:#fff !important;

    text-decoration:none;

    font-size:15px;

    font-weight:700;

    transition:.4s;

}

.btn-outline:hover{

    background:#184332;

    color:#fff;

    transform:translateY(-5px);

}

/*=========================================
CARD ANIMATION
=========================================*/

.project-card{

    animation:cardFade .6s ease both;

}

.project-card:nth-child(2){

    animation-delay:.08s;

}

.project-card:nth-child(3){

    animation-delay:.16s;

}

.project-card:nth-child(4){

    animation-delay:.24s;

}

.project-card:nth-child(5){

    animation-delay:.32s;

}

.project-card:nth-child(6){

    animation-delay:.40s;

}

.project-card:nth-child(7){

    animation-delay:.48s;

}

@keyframes cardFade{

    from{

        opacity:0;

        transform:translateY(40px);

    }

    to{

        opacity:1;

        transform:translateY(0);

    }

}

/*=========================================
DETAIL PANEL
=========================================*/

.project-details-card{

    animation:panelFade .7s ease;

}

@keyframes panelFade{

    from{

        opacity:0;

        transform:translateY(45px);

    }

    to{

        opacity:1;

        transform:translateY(0);

    }

}

/*=========================================
PREMIUM HOVER GLOW
=========================================*/

.project-card:hover{

    background:#fff;

}

.project-card:hover .project-icon{

    transform:rotate(-6deg) scale(1.08);

}

.project-icon{

    transition:.45s;

}

.highlight{

    transition:.45s;

}

.highlight:hover h3{

    transform:scale(1.08);

}

.highlight h3{

    transition:.35s;

}

.info-box{

    transition:.35s;

}

.info-box:hover{

    border-color:#d2b165;

}

.info-box:hover .box-head i{

    transform:scale(1.1);

}

.box-head i{

    transition:.35s;

}

/*=========================================
CUSTOM SCROLLBAR
=========================================*/

::-webkit-scrollbar{

    width:10px;

}

::-webkit-scrollbar-track{

    background:#f4f4f4;

}

::-webkit-scrollbar-thumb{

    background:#b89649;

    border-radius:50px;

}

::-webkit-scrollbar-thumb:hover{

    background:#9d7930;

}

/*=========================================
RESPONSIVE
=========================================*/

@media(max-width:1200px){

.details-grid{

grid-template-columns:repeat(2,1fr);

}

.project-highlights{

grid-template-columns:repeat(2,1fr);

}

}

@media(max-width:992px){

.step-header h2{

font-size:46px;

}

.details-top{

flex-direction:column;

align-items:flex-start;

}

.staffing-chip{

width:100%;

}

}

@media(max-width:768px){

.project-grid{

gap:10px;

}

.details-grid{

grid-template-columns:1fr;

}

.project-highlights{

grid-template-columns:1fr;

}

.details-buttons{

flex-direction:column;

align-items:stretch;

}

.btn-primary,

.btn-outline{

width:100%;

}

.step-header h2{

font-size:36px;

}

.details-left{

flex-direction:column;

align-items:flex-start;

}

.details-icon{

width:75px;
height:75px;
font-size:28px;

}

.details-left h2{

font-size:30px;

}

.project-details-card{

padding:30px;

}

}

@media(max-width:576px){

#step1{

padding:70px 0;

}

.step-header{

text-align:center;

}

.step-header p{

font-size:16px;

}

.project-card{

padding:24px;

}

.project-card h3{

font-size:24px;

}

.project-card p{

font-size:15px;

}

.highlight{

padding:24px;

}

.highlight h3{

font-size:32px;

}

.btn-primary,

.btn-outline{

padding:16px 22px;

font-size:14px;

}

}

/*=========================================
ACTIVE EFFECT
=========================================*/

.project-card.active{

position:relative;

overflow:hidden;

}

.project-card.active::after{

content:"";

position:absolute;

width:220px;

height:220px;

background:rgba(255,255,255,.08);

border-radius:50%;

top:-110px;

right:-80px;

}

.project-card.active .project-icon{

animation:iconPulse 2s infinite;

}

@keyframes iconPulse{

0%{

transform:scale(1);

}

50%{

transform:scale(1.08);

}

100%{

transform:scale(1);

}

}



/*=====================================================
STEP 2 - PREMIUM CSS
======================================================*/

.planner-step2{
    position:relative;
    padding:40px 20px;
    background:
    radial-gradient(circle at top right,#fff8e6 0%,transparent 35%),
    radial-gradient(circle at bottom left,#fdf5dc 0%,transparent 40%),
    linear-gradient(180deg,#fbf8ef,#f5efdf);
    overflow:hidden;
}

.step2-container{
    max-width:1350px;
    margin:auto;
}

/*============================
Heading
=============================*/

.step2-heading{
    max-width:1200px;
    margin:0 auto 30px;
    text-align:center;
}

.step-label{
    display:inline-block;
    padding:9px 20px;
    border-radius:50px;
    background:#fff;
    border:1px solid rgba(196,151,63,.3);
    color:#b88318;
    font-size:12px;
    font-weight:700;
    letter-spacing:3px;
    text-transform:uppercase;
    box-shadow:0 12px 35px rgba(0,0,0,.05);
}

.step2-heading h2{
    margin-top:22px;
    font-size:52px;
    font-weight:700;
    line-height:1.15;
    color:#123229;
}

.step2-heading h2 span{
    color:#c4973f;
}

.step2-heading p{
    margin-top:22px;
    color:#666;
    font-size:18px;
    line-height:1.9;
}

/*============================
Grid
=============================*/

.planning-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:28px;
}

/*============================
Card
=============================*/

.plan-card{

    position:relative;

    background:#fff;

    border-radius:24px;

    padding:28px;

    overflow:hidden;

    transition:.45s;

    border:1px solid rgba(196,151,63,.15);

    box-shadow:
    0 15px 45px rgba(0,0,0,.05);

}

.plan-card::before{

    content:"";

    position:absolute;

    left:0;

    top:0;

    width:100%;

    height:5px;

    background:linear-gradient(
    90deg,
    #c4973f,
    #e7c26b
    );

}

.plan-card:hover{

    transform:translateY(-12px);

    box-shadow:
    0 35px 70px rgba(0,0,0,.12);

    border-color:#c4973f;

}

/*============================
Top
=============================*/

.card-top{

    display:flex;

    justify-content:space-between;

    align-items:center;

    margin-bottom:25px;

}

.icon-box{

    width:62px;

    height:62px;

    border-radius:18px;

    background:
    linear-gradient(
    135deg,
    #d4a84b,
    #f2d98d
    );

    display:flex;

    align-items:center;

    justify-content:center;

    font-size:25px;

    color:#fff;

    transition:.4s;

}

.plan-card:hover .icon-box{

    transform:rotate(-10deg) scale(1.08);

}

.info{

    width:34px;

    height:34px;

    border-radius:50%;

    display:flex;

    justify-content:center;

    align-items:center;

    background:#faf8f1;

    color:#c4973f;

    font-size:15px;

}

/*============================
Text
=============================*/

.plan-card small{

    display:block;

    font-size:12px;

    font-weight:700;

    letter-spacing:2px;

    color:#b68a34;

    margin-bottom:16px;

}

.plan-card h3{

    font-size:34px;

    color:#123229;

    margin-bottom:18px;

    font-weight:700;

}

.plan-card p{

    color:#777;

    font-size:15px;

    line-height:1.8;

    min-height:58px;

}

/*============================
Button
=============================*/

.plan-card button{

    margin-top:25px;

    width:100%;

    border:none;

    outline:none;

    padding:15px;

    border-radius:14px;

    cursor:pointer;

    background:#faf6ea;

    color:#b88318;

    font-weight:700;

    font-size:14px;

    display:flex;

    justify-content:center;

    align-items:center;

    gap:10px;

    transition:.35s;

}

.plan-card button i{

    transition:.35s;

}

.plan-card:hover button{

    background:linear-gradient(
    90deg,
    #c4973f,
    #dfbc6a
    );

    color:#fff;

}

.plan-card:hover button i{

    transform:translateX(8px);

}

/*============================
Bottom Note
=============================*/

.planning-note{

    margin-top:70px;

    display:flex;

    gap:25px;

    align-items:flex-start;

    background:#fff;

    padding:30px;

    border-radius:22px;

    border-left:6px solid #c4973f;

    box-shadow:
    0 18px 45px rgba(0,0,0,.06);

}

.planning-note i{

    font-size:34px;

    color:#c4973f;

}

.planning-note h4{

    margin-bottom:12px;

    color:#123229;

    font-size:22px;

}

.planning-note p{

    color:#666;

    line-height:1.9;

    font-size:16px;

}

/*============================
Responsive
=============================*/

@media(max-width:1200px){

.planning-grid{

grid-template-columns:repeat(2,1fr);

}

}

@media(max-width:768px){

.step2-heading h2{

font-size:38px;

}

.step2-heading p{

font-size:16px;

}

.planning-grid{

grid-template-columns:1fr;

}

.plan-card{

padding:24px;

}

.plan-card h3{

font-size:28px;

}

.planning-note{

flex-direction:column;

}

}


/*=========================================================
STEP 3 - PROJECT JOURNEY
Premium Luxury Design
=========================================================*/

.journey-section{
    position:relative;
    padding:20px 20px;
    background:
    radial-gradient(circle at top right,#fff7e4 0%,transparent 35%),
    radial-gradient(circle at bottom left,#fdf3dc 0%,transparent 40%),
    linear-gradient(180deg,#faf7ef,#f4edde);
    overflow:hidden;
}

.journey-container{
    max-width:1400px;
    margin:auto;
    position:relative;
    z-index:2;
}

/*==========================
Background Blur
==========================*/

.journey-bg-circle{
    position:absolute;
    border-radius:50%;
    filter:blur(90px);
    z-index:-1;
}

.bg1{
    width:320px;
    height:320px;
    background:#efd9a3;
    top:-100px;
    right:-80px;
    opacity:.35;
}

.bg2{
    width:260px;
    height:260px;
    background:#d6e8d7;
    left:-80px;
    bottom:0;
    opacity:.35;
}

/*==========================
Heading
==========================*/

.journey-heading{
    max-width:820px;
    margin:auto;
    text-align:center;
    margin-bottom:70px;
}

.journey-label{
    display:inline-block;
    padding:10px 24px;
    background:#fff;
    border:1px solid rgba(197,151,63,.3);
    border-radius:40px;
    color:#b8861d;
    font-size:12px;
    font-weight:700;
    letter-spacing:3px;
    text-transform:uppercase;
    box-shadow:0 10px 30px rgba(0,0,0,.05);
}

.journey-heading h2{
    margin-top:22px;
    font-size:54px;
    color:#17352d;
    line-height:1.2;
}

.journey-heading h2 span{
    color:#c4973f;
}

.journey-heading p{
    margin-top:18px;
    font-size:18px;
    color:#666;
    line-height:1.9;
}

/*==========================
Timeline
==========================*/

.journey-tabs{

    display:flex;

    justify-content:space-between;

    align-items:center;

    gap:18px;

    overflow-x:auto;

    padding-bottom:15px;

    scrollbar-width:none;

}

.journey-tabs::-webkit-scrollbar{
    display:none;
}

/*==========================
Tab
==========================*/

.journey-tab{

    min-width:135px;

    background:#fff;

    border:1px solid rgba(197,151,63,.18);

    border-radius:22px;

    padding:20px 15px;

    cursor:pointer;

    transition:.35s;

    text-align:center;

    position:relative;

    box-shadow:0 12px 30px rgba(0,0,0,.05);

}

.journey-tab:hover{

    transform:translateY(-8px);

    border-color:#c4973f;

    box-shadow:0 20px 45px rgba(0,0,0,.09);

}

.journey-tab.active{

    background:linear-gradient(
    135deg,
    #18372f,
    #2d5a4d
    );

    color:#fff;

    border:none;

}

.step-no{

    display:block;

    font-size:11px;

    font-weight:700;

    letter-spacing:2px;

    color:#c4973f;

    margin-bottom:14px;

}

.journey-tab.active .step-no{

    color:#f4d48c;

}

.step-icon{

    width:58px;

    height:58px;

    margin:auto;

    border-radius:18px;

    display:flex;

    align-items:center;

    justify-content:center;

    background:#faf7f0;

    color:#c4973f;

    font-size:22px;

    transition:.35s;

}

.journey-tab.active .step-icon{

    background:rgba(255,255,255,.15);

    color:#fff;

}

.journey-tab:hover .step-icon{

    transform:rotate(-8deg) scale(1.08);

}

.step-text{

    display:block;

    margin-top:16px;

    font-size:14px;

    font-weight:700;

}

/*==========================
Progress
==========================*/

.journey-progress{

    height:6px;

    background:#e7dfcd;

    border-radius:50px;

    margin:45px 0 60px;

    overflow:hidden;

}

.journey-progress-fill{

    width:12%;

    height:100%;

    background:linear-gradient(
    90deg,
    #c4973f,
    #e8ca7b
    );

    border-radius:50px;

    transition:.5s;

}

/*==========================
Content Area
==========================*/

#journeyContent{

    margin-top:10px;

    min-height:250px;

}

/*==========================
Animation
==========================*/

.journey-tab,
.step-icon,
.journey-progress-fill{
    transition:all .35s ease;
}

/*==========================
Responsive
==========================*/

@media(max-width:1200px){

.journey-heading h2{
font-size:46px;
}

.journey-tab{
min-width:120px;
}

}

@media(max-width:768px){

.journey-section{
padding:80px 18px;
}

.journey-heading h2{
font-size:36px;
}

.journey-heading p{
font-size:16px;
}

.journey-tab{
min-width:110px;
padding:18px 12px;
}

.step-icon{
width:50px;
height:50px;
font-size:18px;
}

.step-text{
font-size:13px;
}

}
/*=========================================
JOURNEY CONTENT
PART 2 CSS
=========================================*/

.journey-panel{
    animation:fadeUp .6s ease;
}

/*=========================
Top Cards
=========================*/

.journey-cards{

    display:grid;

    grid-template-columns:repeat(3,1fr);

    gap:30px;

    margin-bottom:60px;

}

.journey-card{

    position:relative;

    background:#ffffff;

    border:1px solid rgba(196,151,63,.18);

    border-radius:28px;

    padding:35px;

    overflow:hidden;

    transition:.4s;

    box-shadow:
    0 18px 45px rgba(0,0,0,.06);

    transform:translateZ(0);

}

.journey-card::before{

    content:"";

    position:absolute;

    top:0;

    left:0;

    width:100%;

    height:5px;

    background:linear-gradient(
    90deg,
    #c4973f,
    #e6c46f
    );

}

.journey-card:hover{

    transform:translateY(-12px);

    border-color:#c4973f;

    box-shadow:
    0 30px 70px rgba(0,0,0,.10);

}

.card-label{

    display:inline-block;

    padding:7px 16px;

    background:#faf6e8;

    color:#b8861d;

    border-radius:40px;

    font-size:11px;

    font-weight:700;

    letter-spacing:2px;

    margin-bottom:20px;

}

.journey-card h3{

    color:#17352d;

    font-size:28px;

    margin-bottom:16px;

}

.journey-card p{

    color:#666;

    line-height:1.9;

    font-size:15px;

}

/*=========================
List
=========================*/

.journey-card ul{

    margin-top:25px;

    padding:0;

    list-style:none;

}

.journey-card ul li{

    padding:12px 0;

    color:#17352d;

    border-bottom:1px solid #ece7dc;

    font-weight:500;

}

.journey-card ul li:last-child{

    border:none;

}

/*=========================
Output Box
=========================*/

.output-box{

    margin-top:28px;

    display:flex;

    align-items:center;

    gap:18px;

    background:#faf8f2;

    padding:18px;

    border-radius:18px;

}

.output-box i{

    width:60px;

    height:60px;

    border-radius:18px;

    display:flex;

    justify-content:center;

    align-items:center;

    background:linear-gradient(
    135deg,
    #c4973f,
    #e4bf65
    );

    color:#fff;

    font-size:24px;

}

.output-box strong{

    color:#17352d;

    display:block;

    margin-bottom:6px;

}

/*=========================
CTA Button
=========================*/

.expert-btn{

    display:inline-flex;

    align-items:center;

    gap:12px;

    margin-top:30px;

    padding:16px 28px;

    border-radius:50px;

    text-decoration:none;

    background:linear-gradient(
    135deg,
    #18372f,
    #2d5c4d
    );

    color:#fff;

    font-weight:600;

    transition:.35s;

}

.expert-btn i{

    transition:.35s;

}

.expert-btn:hover{

    transform:translateY(-4px);

    box-shadow:
    0 20px 45px rgba(0,0,0,.15);

}

.expert-btn:hover i{

    transform:translateX(8px);

}

/*=========================
Decision Flow
=========================*/

.decision-flow{

    background:#fff;

    border-radius:30px;

    padding:45px 50px;

    border:1px solid rgba(196,151,63,.18);

    box-shadow:
    0 20px 50px rgba(0,0,0,.06);

    scroll-margin-top:100px;

}

.decision-flow-header{
    display:flex;
    justify-content:space-between;
    align-items:flex-end;
    margin-bottom:35px;
    padding-bottom:20px;
    border-bottom:1px solid #f0e9dc;
}

.decision-flow-header h3{
    color:#17352d;
    font-size:32px;
    margin:0 0 8px 0;
    font-family:'Cormorant Garamond', serif;
}

.decision-flow-subtitle{
    color:#736d5f;
    font-size:14px;
    margin:0;
    line-height:1.6;
}

.decision-flow-badge{
    background:rgba(196,151,63,.12);
    color:#9b7222;
    padding:6px 16px;
    border-radius:20px;
    font-size:12px;
    font-weight:700;
    letter-spacing:1px;
    text-transform:uppercase;
    white-space:nowrap;
}

/* Timeline Container */
.decision-timeline{
    position:relative;
    display:flex;
    flex-direction:column;
    gap:20px;
}

.decision-timeline::before{
    content:"";
    position:absolute;
    top:30px;
    bottom:30px;
    left:28px;
    width:2px;
    background:linear-gradient(180deg, #c4973f 0%, rgba(196,151,63,0.2) 100%);
    z-index:1;
}

/* Timeline Item / Card */
.timeline-item{
    position:relative;
    display:flex;
    gap:24px;
    align-items:flex-start;
    z-index:2;
}

.timeline-marker{
    width:56px;
    height:56px;
    min-width:56px;
    border-radius:50%;
    background:linear-gradient(135deg, #17352d 0%, #255347 100%);
    color:#e6c46f;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:18px;
    box-shadow:0 6px 18px rgba(23,53,45,.25);
    border:3px solid #fff;
    transition:all .35s ease;
}

.timeline-item:hover .timeline-marker{
    background:linear-gradient(135deg, #c4973f 0%, #e6c46f 100%);
    color:#17352d;
    transform:scale(1.08);
    box-shadow:0 8px 24px rgba(196,151,63,.35);
}

.timeline-content{
    flex:1;
    background:#faf8f2;
    border:1px solid rgba(196,151,63,.16);
    border-radius:20px;
    padding:22px 28px;
    transition:all .35s ease;
}

.timeline-item:hover .timeline-content{
    background:#fff;
    border-color:rgba(196,151,63,.4);
    box-shadow:0 12px 30px rgba(0,0,0,.06);
    transform:translateX(6px);
}

.timeline-item.active-gate .timeline-marker{
    background:linear-gradient(135deg, #c4973f 0%, #e6c46f 100%);
    color:#17352d;
    transform:scale(1.1);
    box-shadow:0 8px 24px rgba(196,151,63,.45);
}

.timeline-item.active-gate .timeline-content{
    background:#fff;
    border-color:#c4973f;
    box-shadow:0 14px 32px rgba(196,151,63,.18);
    border-left:4px solid #c4973f;
}

.timeline-top{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:10px;
    gap:12px;
    flex-wrap:wrap;
}

.timeline-title-wrap{
    display:flex;
    align-items:center;
    gap:12px;
}

.timeline-stage-title{
    font-size:18px;
    font-weight:700;
    color:#17352d;
    margin:0;
}

.timeline-stage-pill{
    background:#f2ebd9;
    color:#9b7222;
    padding:3px 12px;
    border-radius:12px;
    font-size:11px;
    font-weight:600;
    letter-spacing:0.5px;
}

.timeline-deliverable{
    display:inline-flex;
    align-items:center;
    gap:6px;
    background:#ffffff;
    border:1px solid #ebd8b0;
    color:#7a5a17;
    padding:4px 12px;
    border-radius:20px;
    font-size:12px;
    font-weight:600;
}

.timeline-deliverable i{
    color:#c4973f;
    font-size:12px;
}

.timeline-desc{
    color:#4a5450;
    font-size:14.5px;
    line-height:1.6;
    margin:0 0 12px 0;
}

.timeline-checkpoints{
    display:flex;
    flex-wrap:wrap;
    gap:10px;
    margin:0;
    padding:0;
    list-style:none;
}

.timeline-checkpoints li{
    display:inline-flex;
    align-items:center;
    gap:6px;
    background:rgba(23,53,45,.04);
    border:1px solid rgba(23,53,45,.08);
    color:#17352d;
    padding:4px 10px;
    border-radius:8px;
    font-size:12px;
    font-weight:500;
}

.timeline-checkpoints li i{
    color:#c4973f;
    font-size:10px;
}

/*=========================
Animation
=========================*/

@keyframes fadeUp{

from{

opacity:0;

transform:translateY(40px);

}

to{

opacity:1;

transform:translateY(0);

}

}

/*=========================
Responsive
=========================*/

@media(max-width:1200px){

.journey-cards{

grid-template-columns:1fr;

}

.flow-row{

grid-template-columns:180px 1fr;

}

}

@media(max-width:768px){

.decision-flow{

padding:25px 18px;

}

.decision-flow-header{
    flex-direction:column;
    align-items:flex-start;
    gap:12px;
}

.decision-timeline::before{
    left:20px;
}

.timeline-item{
    gap:14px;
}

.timeline-marker{
    width:42px;
    height:42px;
    min-width:42px;
    font-size:14px;
}

.timeline-content{
    padding:16px 18px;
}

.timeline-top{
    flex-direction:column;
    align-items:flex-start;
    gap:8px;
}

.journey-card{

padding:25px;

}

.journey-card h3{

font-size:24px;

}

.expert-btn{

width:100%;

justify-content:center;

}

}

/*=========================================================
STEP 4 - PREMIUM ASSUMPTIONS
Luxury Dashboard Design
=========================================================*/

.assumptions-section{
    position:relative;
    padding:20px 20px;
    overflow:hidden;
    background:
    radial-gradient(circle at top right,#fff7e5 0%,transparent 35%),
    radial-gradient(circle at bottom left,#f8eed5 0%,transparent 45%),
    linear-gradient(180deg,#faf8f2,#f3ecdd);
}

.assumption-container{
    max-width:1380px;
    margin:auto;
}

/*=========================
Heading
=========================*/

.assumption-heading{
    text-align:center;
    max-width:850px;
    margin:0 auto 55px;
}

.step-tag{

    display:inline-block;

    padding:9px 22px;

    border-radius:40px;

    background:#fff;

    color:#b88728;

    font-size:12px;

    font-weight:700;

    letter-spacing:3px;

    text-transform:uppercase;

    border:1px solid rgba(197,151,63,.25);

    box-shadow:0 10px 30px rgba(0,0,0,.05);

}

.assumption-heading h2{

    margin-top:22px;

    font-size:54px;

    color:#17352d;

    line-height:1.15;

}

.assumption-heading h2 span{

    color:#c4963d;

}

.assumption-heading p{

    margin-top:18px;

    color:#666;

    font-size:18px;

    line-height:1.8;

}

/*=========================
Search & Recommendations
=========================*/

.assumption-search-wrapper{

    max-width:880px;

    margin:0 auto 50px;

}

.assumption-search{

    position:relative;

    width:100%;

}

.assumption-search input{

    width:100%;

    height:62px;

    border:none;

    outline:none;

    padding:0 50px 0 58px;

    background:#fff;

    border-radius:18px;

    font-size:15px;

    box-shadow:0 15px 35px rgba(0,0,0,.06);

    border:1px solid rgba(197,151,63,.25);

    transition:all .3s ease;

}

.assumption-search input:focus{

    border-color:#c4963d;

    box-shadow:0 15px 40px rgba(196,151,63,.15);

}

.assumption-search i.fa-magnifying-glass{

    position:absolute;

    left:22px;

    top:50%;

    transform:translateY(-50%);

    color:#c4963d;

    font-size:18px;

    pointer-events:none;

}

.search-clear-btn{

    position:absolute;

    right:16px;

    top:50%;

    transform:translateY(-50%);

    background:#f4efe4;

    border:none;

    width:30px;

    height:30px;

    border-radius:50%;

    display:flex;

    align-items:center;

    justify-content:center;

    cursor:pointer;

    color:#7a6d59;

    font-size:13px;

    transition:.2s;

}

.search-clear-btn:hover{

    background:#c4963d;

    color:#fff;

}

/* Recommendations Chips */

.assumption-recs{

    display:flex;

    flex-wrap:wrap;

    align-items:center;

    gap:8px;

    margin-top:16px;

    padding:0 4px;

}

.recs-label{

    font-size:12px;

    font-weight:700;

    color:#7a6d59;

    text-transform:uppercase;

    letter-spacing:0.5px;

    margin-right:4px;

    display:inline-flex;

    align-items:center;

    gap:6px;

}

.rec-chip{

    background:#ffffff;

    border:1px solid rgba(197,151,63,.25);

    color:#5a5042;

    padding:6px 14px;

    border-radius:20px;

    font-size:12.5px;

    font-weight:600;

    cursor:pointer;

    transition:all .25s ease;

    box-shadow:0 2px 8px rgba(0,0,0,.03);

}

.rec-chip:hover{

    background:#faf4e6;

    border-color:#c4963d;

    color:#17352d;

    transform:translateY(-1px);

}

.rec-chip.active{

    background:linear-gradient(135deg, #17352d 0%, #255347 100%);

    color:#e6c46f;

    border-color:#17352d;

    box-shadow:0 4px 12px rgba(23,53,45,.2);

}

/*=========================
Grid
=========================*/

.assumption-grid{

    display:grid;

    grid-template-columns:repeat(4,1fr);

    gap:28px;

}

/*=========================
Cards
=========================*/

.assumption-card{

    position:relative;

    background:#fff;

    border-radius:24px;

    padding:28px;

    overflow:hidden;

    transition:.35s;

    border:1px solid rgba(197,151,63,.15);

    box-shadow:0 18px 40px rgba(0,0,0,.05);

}

.assumption-card::before{

    content:"";

    position:absolute;

    left:0;

    top:0;

    width:100%;

    height:5px;

    background:linear-gradient(90deg,#c4963d,#e8c774);

}

.assumption-card:hover{

    transform:translateY(-10px);

    border-color:#c4963d;

    box-shadow:0 30px 60px rgba(0,0,0,.10);

}

/*=========================
Card Header
=========================*/

.card-head{

    display:flex;

    justify-content:space-between;

    align-items:center;

    margin-bottom:18px;

}

.card-head h3{

    font-size:18px;

    color:#17352d;

    margin:0;

}

/*=========================
Status
=========================*/

.status{

    padding:6px 14px;

    border-radius:50px;

    font-size:11px;

    font-weight:700;

    letter-spacing:1px;

    text-transform:uppercase;

}

.verified{

    background:#fff5d8;

    color:#b8861d;

}

.green{

    background:#e8f7ef;

    color:#15803d;

}

.blue{

    background:#e7f2ff;

    color:#2563eb;

}

/*=========================
Card Content
=========================*/

.assumption-card h4{

    margin:10px 0;

    font-size:32px;

    color:#123229;

}

.assumption-card p{

    color:#666;

    line-height:1.8;

    font-size:15px;

    min-height:70px;

}

/*=========================
Badges
=========================*/

.badge-row{

    display:flex;

    flex-wrap:wrap;

    align-items:center;

    gap:14px;

    margin-top:16px;

    padding-top:14px;

    border-top:1px dashed rgba(0,0,0,0.08);

}

.badge-row .meta-tag,
.badge-row .filter-badge{

    display:inline-flex;

    align-items:center;

    gap:6px;

    padding:0;

    background:transparent !important;

    color:#737373 !important;

    border:none !important;

    border-radius:0 !important;

    font-size:12px;

    font-weight:500;

    cursor:default !important;

    pointer-events:none !important;

    user-select:none;

    box-shadow:none !important;

    transform:none !important;

    transition:none !important;

}

.badge-row .meta-tag i,
.badge-row .filter-badge i{

    font-size:11px;

    color:#a3a3a3 !important;

}

.badge-row .meta-tag:hover,
.badge-row .filter-badge:hover,
.assumption-card:hover .badge-row span,
.assumption-card:hover .badge-row .filter-badge:hover,
.assumption-card:hover .badge-row .meta-tag:hover{

    background:transparent !important;

    color:#737373 !important;

    border:none !important;

    transform:none !important;

    box-shadow:none !important;

}

.badge-row .meta-tag:hover i,
.badge-row .filter-badge:hover i{

    color:#a3a3a3 !important;

}

/* No results state */
.assumption-no-results{

    grid-column:1 / -1;

    text-align:center;

    padding:50px 20px;

    background:#fff;

    border-radius:24px;

    border:1px dashed rgba(197,151,63,.3);

    box-shadow:0 10px 30px rgba(0,0,0,.03);

}

.assumption-no-results i{

    font-size:36px;

    color:#c4963d;

    margin-bottom:15px;

}

.assumption-no-results h4{

    font-size:20px;

    color:#17352d;

    margin-bottom:8px;

}

.assumption-no-results p{

    color:#666;

    font-size:14px;

    margin-bottom:20px;

}

.reset-search-btn{

    background:linear-gradient(135deg, #17352d 0%, #255347 100%);

    color:#e6c46f;

    border:none;

    padding:10px 24px;

    border-radius:25px;

    font-weight:600;

    font-size:13px;

    cursor:pointer;

    transition:.25s;

}

.reset-search-btn:hover{

    background:#c4963d;

    color:#fff;

}

/*=========================
Bottom Note
=========================*/

.assumption-note{

    margin-top:30px;

    display:flex;

    align-items:flex-start;

    gap:25px;

    background:#fff;

    border-radius:24px;

    padding:35px;

    border-left:6px solid #c4963d;

    box-shadow:0 18px 40px rgba(0,0,0,.06);

}

.assumption-note i{

    font-size:36px;

    color:#c4963d;

}

.assumption-note h4{

    color:#17352d;

    margin-bottom:10px;

    font-size:24px;

}

.assumption-note p{

    color:#666;

    line-height:1.9;

    font-size:16px;

}

/*=========================
Responsive
=========================*/

@media(max-width:1200px){

.assumption-grid{

grid-template-columns:repeat(2,1fr);

}

.assumption-heading h2{

font-size:46px;

}

}

@media(max-width:768px){

.assumptions-section{

padding:80px 18px;

}

.assumption-grid{

grid-template-columns:1fr;

}

.assumption-heading h2{

font-size:36px;

}

.assumption-heading p{

font-size:16px;

}

.assumption-search input{

height:56px;

}

.assumption-card{

padding:22px;

}

.assumption-card h4{

font-size:28px;

}

.assumption-note{

flex-direction:column;

padding:28px;

}

}


/*  */
/*====================================================
STEP 5 - EXPERT CONNECT
Premium Luxury UI
====================================================*/

.expert-section{
    position:relative;
    padding:20px 20px !important;
    overflow:hidden;
    background:
    radial-gradient(circle at top right,#fff8e8 0%,transparent 35%),
    radial-gradient(circle at bottom left,#f7efd9 0%,transparent 45%),
    linear-gradient(180deg,#faf8f1,#f2ebdc);
}

.expert-container{
    max-width:1350px;
    margin:auto;
}

/*==========================
Heading
==========================*/

.expert-heading{
    max-width:850px;
    margin:0 auto 55px;
    text-align:center;
}

.expert-label{

    display:inline-block;

    padding:10px 22px;

    background:#fff;

    border-radius:40px;

    border:1px solid rgba(196,151,63,.25);

    color:#b8861d;

    font-size:12px;

    letter-spacing:3px;

    font-weight:700;

    box-shadow:0 10px 30px rgba(0,0,0,.05);

}

.expert-heading h2{

    margin-top:22px;

    font-size:56px;

    color:#17352d;

    line-height:1.15;

}

.expert-heading h2 span{

    color:#c4973f;

}

.expert-heading p{

    margin-top:18px;

    color:#666;

    font-size:18px;

    line-height:1.9;

}

/*==========================
Badge
==========================*/

.expert-badge{

    width:max-content;

    margin:0 auto 45px;

    display:flex;

    align-items:center;

    gap:12px;

    background:#eef7f1;

    color:#1b5a47;

    padding:14px 22px;

    border-radius:50px;

    font-size:13px;

    font-weight:700;

    letter-spacing:1px;

    border:1px solid rgba(27,90,71,.15);

}

.expert-badge i{

    color:#d3a33d;

    font-size:18px;

}

/*==========================
Timeline
==========================*/

.expert-timeline{

    display:flex;

    gap:15px;

    overflow-x:auto;

    padding-bottom:20px;

    scrollbar-width:none;

    margin-bottom:45px;

}

.expert-timeline::-webkit-scrollbar{

    display:none;

}

.expert-tab{

    flex:0 0 auto;

    padding:15px 24px;

    border-radius:50px;

    border:1px solid rgba(196,151,63,.18);

    background:#fff;

    cursor:pointer;

    color:#17352d;

    font-weight:600;

    transition:.35s;

    box-shadow:0 10px 25px rgba(0,0,0,.05);

}

.expert-tab:hover{

    transform:translateY(-5px);

    border-color:#c4973f;

}

.expert-tab.active{

    background:linear-gradient(
    135deg,
    #18372f,
    #2d5b4c
    );

    color:#fff;

    border:none;

}

/*==========================
Intro
==========================*/

.expert-intro{

    text-align:center;

    margin-bottom:40px;

}

.expert-intro h3{

    font-size:30px;

    color:#17352d;

    margin-bottom:10px;

}

.expert-intro p{

    color:#666;

    font-size:17px;

}

/*==========================
Accordion
==========================*/

.expert-list{

    display:flex;

    flex-direction:column;

    gap:22px;

}

.expert-card{

    background:#fff;

    border-radius:22px;

    border:1px solid rgba(196,151,63,.15);

    transition:.35s;

    overflow:hidden;

    box-shadow:0 15px 40px rgba(0,0,0,.05);

}

.expert-card:hover{

    transform:translateY(-6px);

    border-color:#c4973f;

    box-shadow:0 25px 60px rgba(0,0,0,.10);

}

.expert-header{

    display:flex;

    justify-content:space-between;

    align-items:center;

    padding:28px 30px;

    cursor:pointer;

}

.expert-header h3{

    font-size:24px;

    color:#17352d;

    margin-bottom:8px;

}

.expert-header p{

    color:#666;

    line-height:1.8;

    font-size:15px;

}

.plus{

    width:52px;

    height:52px;

    border-radius:50%;

    display:flex;

    justify-content:center;

    align-items:center;

    background:#faf5e8;

    color:#c4973f;

    font-size:30px;

    transition:.35s;

}

.expert-card:hover .plus{

    background:#c4973f;

    color:#fff;

    transform:rotate(90deg);

}

/*==========================
Bottom Note
==========================*/

.expert-note{

    margin-top:60px;

    display:flex;

    gap:25px;

    align-items:flex-start;

    background:#fff;

    border-left:6px solid #c4973f;

    padding:35px;

    border-radius:24px;

    box-shadow:0 20px 50px rgba(0,0,0,.06);

}

.expert-note i{

    font-size:34px;

    color:#c4973f;

}

.expert-note h4{

    color:#17352d;

    font-size:24px;

    margin-bottom:10px;

}

.expert-note p{

    color:#666;

    line-height:1.9;

    font-size:16px;

}

/*==========================
Hover Effects
==========================*/

.expert-card,
.expert-tab,
.plus{

    transition:all .35s ease;

}

/*==========================
Responsive
==========================*/

@media(max-width:1200px){

.expert-heading h2{

font-size:46px;

}

}

@media(max-width:768px){

.expert-section{

padding:80px 18px;

}

.expert-heading h2{

font-size:36px;

}

.expert-heading p{

font-size:16px;

}

.expert-header{

flex-direction:column;

align-items:flex-start;

gap:20px;

}

.plus{

width:46px;

height:46px;

font-size:24px;

}

.expert-note{

flex-direction:column;

padding:28px;

}

.expert-intro h3{

font-size:24px;

}

}


/*=========================================================
STEP 5 - PREMIUM EXPERT SECTION
=========================================================*/

.expert-section{
    position:relative;
    padding:110px 20px;
    overflow:hidden;
    background:
    radial-gradient(circle at top right,#fff8e6 0%,transparent 35%),
    radial-gradient(circle at bottom left,#f8efd8 0%,transparent 40%),
    linear-gradient(180deg,#faf8f2,#f2ecdf);
}

.expert-container{
    max-width:1350px;
    margin:auto;
}

/*========================
Heading
========================*/

.expert-heading{
    max-width:820px;
    margin:auto;
    text-align:center;
    margin-bottom:60px;
}

.expert-label{

    display:inline-block;

    padding:10px 22px;

    border-radius:50px;

    background:#fff;

    border:1px solid rgba(196,151,63,.25);

    color:#b8861d;

    font-size:12px;

    letter-spacing:3px;

    font-weight:700;

    text-transform:uppercase;

    box-shadow:0 12px 30px rgba(0,0,0,.05);

}

.expert-heading h2{

    margin-top:22px;

    font-size:56px;

    color:#16342c;

    line-height:1.15;

}

.expert-heading h2 span{

    color:#c4973f;

}

.expert-heading p{

    margin-top:18px;

    font-size:18px;

    color:#666;

    line-height:1.9;

}

/*========================
Timeline
========================*/

.expert-timeline{

    display:flex;

    gap:15px;

    overflow-x:auto;

    padding-bottom:20px;

    margin-bottom:55px;

    scrollbar-width:none;

}

.expert-timeline::-webkit-scrollbar{

    display:none;

}

.expert-tab{

    flex:0 0 auto;

    padding:15px 28px;

    border:none;

    border-radius:50px;

    background:#fff;

    color:#17352d;

    font-weight:600;

    cursor:pointer;

    transition:.35s;

    box-shadow:0 12px 28px rgba(0,0,0,.05);

    border:1px solid rgba(196,151,63,.15);

}

.expert-tab:hover{

    transform:translateY(-5px);

    border-color:#c4973f;

}

.expert-tab.active{

    background:linear-gradient(135deg,#17352d,#2d5a4c);

    color:#fff;

    border:none;

}

/*========================
Panels
========================*/

.expert-panel{

    display:none;

    animation:fadeUp .5s;

}

.expert-panel.active{

    display:block;

}

/*========================
Cards
========================*/

.expert-card{

    background:#fff;

    border-radius:24px;

    margin-bottom:22px;

    overflow:hidden;

    border:1px solid rgba(196,151,63,.15);

    transition:.35s;

    box-shadow:0 15px 40px rgba(0,0,0,.05);

}

.expert-card:hover{

    transform:translateY(-8px);

    border-color:#c4973f;

    box-shadow:0 28px 60px rgba(0,0,0,.10);

}

.expert-header{

    display:flex;

    justify-content:space-between;

    align-items:center;

    padding:30px;

    cursor:pointer;

}

.expert-header h3{

    color:#17352d;

    font-size:24px;

    margin-bottom:10px;

}

.expert-header p{

    color:#666;

    font-size:15px;

    line-height:1.8;

}

/*========================
Plus
========================*/

.plus{

    width:54px;

    height:54px;

    border-radius:50%;

    background:#faf6ea;

    display:flex;

    justify-content:center;

    align-items:center;

    color:#c4973f;

    font-size:32px;

    transition:.35s;

    flex-shrink:0;

}

.expert-card.active .plus{

    background:#c4973f;

    color:#fff;

    transform:rotate(45deg);

}

/*========================
Accordion
========================*/

.expert-content{

    max-height:0;

    overflow:hidden;

    transition:max-height .45s ease;

    background:#fcfaf4;

}

.expert-card.active .expert-content{

    max-height:450px;

}

.expert-content-inner{

    padding:0 30px 30px;

}

.expert-content ul{

    list-style:none;

    padding:0;

    margin:20px 0 0;

}

.expert-content li{

    position:relative;

    padding:14px 0 14px 28px;

    border-bottom:1px solid #ece6d9;

    color:#555;

    line-height:1.8;

}

.expert-content li:last-child{

    border-bottom:none;

}

.expert-content li::before{

    content:"✔";

    position:absolute;

    left:0;

    color:#c4973f;

    font-weight:700;

}

/*========================
Animation
========================*/

@keyframes fadeUp{

from{

opacity:0;

transform:translateY(30px);

}

to{

opacity:1;

transform:translateY(0);

}

}

/*========================
Responsive
========================*/

@media(max-width:1200px){

.expert-heading h2{

font-size:46px;

}

}

@media(max-width:768px){

.expert-section{

padding:80px 18px;

}

.expert-heading h2{

font-size:36px;

}

.expert-heading p{

font-size:16px;

}

.expert-header{

flex-direction:column;

align-items:flex-start;

gap:20px;

}

.plus{

width:48px;

height:48px;

font-size:26px;

}

.expert-header h3{

font-size:20px;

}

.expert-content-inner{

padding:0 20px 25px;

}

}



/*==================================================
STEP 6 - OWNER PLANNING TOOLKIT
PART 1
==================================================*/

.excel-section{
    position:relative;
    padding:20px 20px !important;
    overflow:hidden;
    background:
    radial-gradient(circle at top right,#fff8e8 0%,transparent 35%),
    radial-gradient(circle at bottom left,#f6edd8 0%,transparent 45%),
    linear-gradient(180deg,#faf8f2,#f2ebdd);
}

.excel-container{
    max-width:1400px;
    margin:auto;
}

/*=========================
Heading
=========================*/

.excel-heading{

    max-width:820px;

    margin:auto;

    text-align:center;

    margin-bottom:70px;

}

.excel-heading .step-label{

    display:inline-block;

    padding:10px 24px;

    background:#fff;

    border-radius:50px;

    color:#b8861d;

    border:1px solid rgba(196,151,63,.25);

    font-size:12px;

    font-weight:700;

    letter-spacing:3px;

    text-transform:uppercase;

    box-shadow:0 10px 30px rgba(0,0,0,.05);

}

.excel-heading h2{

    margin-top:24px;

    font-size:58px;

    line-height:1.15;

    color:#17352d;

    font-weight:700;

}

.excel-heading h2 span{

    color:#c4973f;

}

.excel-heading p{

    margin-top:22px;

    color:#666;

    font-size:18px;

    line-height:1.9;

}

/*=========================
Hero Card
=========================*/

.excel-hero{

    display:grid;

    grid-template-columns:1.5fr .8fr;

    gap:50px;

    align-items:center;

    background:#fff;

    border-radius:34px;

    padding:60px;

    position:relative;

    overflow:hidden;

    border:1px solid rgba(196,151,63,.18);

    box-shadow:0 25px 70px rgba(0,0,0,.07);

    margin-bottom:70px;

}

.excel-hero::before{

    content:"";

    position:absolute;

    top:0;

    left:0;

    width:100%;

    height:6px;

    background:linear-gradient(
    90deg,
    #c4973f,
    #e8cb79
    );

}

/*=========================
Left
=========================*/

.premium-tag{

    display:inline-block;

    padding:10px 22px;

    background:#faf5e8;

    color:#b8861d;

    border-radius:40px;

    font-size:12px;

    letter-spacing:2px;

    font-weight:700;

    margin-bottom:24px;

}

.excel-left h3{

    font-size:42px;

    line-height:1.25;

    color:#17352d;

    margin-bottom:20px;

}

.excel-left p{

    font-size:17px;

    line-height:1.9;

    color:#666;

}

/*=========================
Features
=========================*/

.excel-features{

    display:grid;

    grid-template-columns:repeat(2,1fr);

    gap:18px;

    margin-top:35px;

}

.excel-features div{

    display:flex;

    align-items:center;

    gap:12px;

    background:#faf8f2;

    padding:18px;

    border-radius:16px;

    font-weight:600;

    color:#17352d;

    transition:.35s;

}

.excel-features div:hover{

    background:#fff4d7;

    transform:translateY(-5px);

}

.excel-features i{

    color:#c4973f;

    font-size:18px;

}

/*=========================
Right Side
=========================*/

.excel-right{

    display:flex;

    justify-content:center;

    align-items:center;

}

.excel-icon{

    width:220px;

    height:220px;

    border-radius:40px;

    display:flex;

    justify-content:center;

    align-items:center;

    background:linear-gradient(
    135deg,
    #1a3a31,
    #2e5f50
    );

    color:#fff;

    font-size:95px;

    box-shadow:0 30px 70px rgba(0,0,0,.15);

    transition:.4s;

}

.excel-icon:hover{

    transform:rotate(-6deg) scale(1.05);

}

/*=========================
Responsive
=========================*/

@media(max-width:1200px){

.excel-heading h2{

font-size:48px;

}

.excel-hero{

grid-template-columns:1fr;

text-align:center;

}

.excel-features{

grid-template-columns:1fr 1fr;

}

}

@media(max-width:768px){

.excel-section{

padding:80px 18px;

}

.excel-heading h2{

font-size:36px;

}

.excel-heading p{

font-size:16px;

}

.excel-hero{

padding:35px;

}

.excel-left h3{

font-size:30px;

}

.excel-features{

grid-template-columns:1fr;

}

.excel-icon{

width:170px;

height:170px;

font-size:70px;

}

}

/*==================================================
STEP 6 - PREMIUM CARDS & CTA
PART 2
==================================================*/

/*=========================
Excel Grid
=========================*/

.excel-grid{
    display:grid;
    grid-template-columns:repeat(5,minmax(0,1fr));
    gap:25px;
    width:100%;
}

/*=========================
Card
=========================*/

.excel-card{

    position:relative;

    background:rgba(255,255,255,.95);

    backdrop-filter:blur(12px);

    border-radius:26px;

    padding:32px;

    overflow:hidden;

    border:1px solid rgba(196,151,63,.16);

    transition:.4s;

    box-shadow:
    0 15px 40px rgba(0,0,0,.06);

}

.excel-card::before{

    content:"";

    position:absolute;

    left:0;

    top:0;

    width:100%;

    height:5px;

    background:linear-gradient(
    90deg,
    #c4973f,
    #ecd48b
    );

}

.excel-card::after{

    content:"";

    position:absolute;

    width:180px;

    height:180px;

    border-radius:50%;

    right:-80px;

    top:-80px;

    background:rgba(196,151,63,.08);

    transition:.4s;

}

.excel-card:hover::after{

    transform:scale(1.4);

}

.excel-card:hover{

    transform:translateY(-12px);

    border-color:#c4973f;

    box-shadow:
    0 35px 70px rgba(0,0,0,.12);

}

/*=========================
Number
=========================*/

.card-number{

    width:60px;

    height:60px;

    border-radius:50%;

    display:flex;

    justify-content:center;

    align-items:center;

    background:linear-gradient(
    135deg,
    #18372f,
    #2d5a4d
    );

    color:#fff;

    font-size:18px;

    font-weight:700;

    margin-bottom:22px;

    transition:.35s;

}

.excel-card:hover .card-number{

    transform:rotate(-12deg) scale(1.08);

}

/*=========================
Title
=========================*/

.excel-card h3{

    font-size:24px;

    color:#17352d;

    margin-bottom:15px;

    line-height:1.3;

}

.excel-card p{

    color:#666;

    font-size:15px;

    line-height:1.9;

}

/*=========================
Bottom Banner
=========================*/

.excel-banner{

    margin-top:80px;

    background:linear-gradient(
    135deg,
    #17352d,
    #2e5b4d
    );

    border-radius:34px;

    padding:55px;

    display:flex;

    justify-content:space-between;

    align-items:center;

    gap:45px;

    color:#fff;

    overflow:hidden;

    position:relative;

    box-shadow:
    0 30px 70px rgba(0,0,0,.15);

}

.excel-banner::before{

    content:"";

    position:absolute;

    width:320px;

    height:320px;

    border-radius:50%;

    right:-140px;

    top:-120px;

    background:rgba(255,255,255,.08);

}

.excel-banner::after{

    content:"";

    position:absolute;

    width:220px;

    height:220px;

    border-radius:50%;

    left:-80px;

    bottom:-100px;

    background:rgba(255,255,255,.05);

}

/*=========================
Banner Left
=========================*/

.banner-left{

    position:relative;

    z-index:2;

}

.coming-tag{

    display:inline-block;

    padding:9px 20px;

    border-radius:40px;

    background:#f4d48c;

    color:#17352d;

    font-size:12px;

    font-weight:700;

    letter-spacing:2px;

    margin-bottom:20px;

}

.banner-left h3{

    font-size:40px;

    line-height:1.25;

    margin-bottom:18px;
    color:#fff!important;

}

.banner-left p{

    font-size:17px;

    line-height:1.9;

    opacity:.92;

}

/*=========================
Feature Pills
=========================*/

.banner-features{

    display:flex;

    flex-wrap:wrap;

    gap:15px;

    margin-top:30px;

}

.banner-features span{

    display:flex;

    align-items:center;

    gap:10px;

    padding:12px 18px;

    border-radius:40px;

    background:rgba(255,255,255,.12);

    font-size:14px;

}

.banner-features i{

    color:#f4d48c;

}

/*=========================
Button
=========================*/

.banner-right{

    position:relative;

    z-index:2;

}

.excel-btn{

    display:inline-flex;

    align-items:center;

    gap:14px;

    padding:18px 34px;

    border-radius:60px;

    text-decoration:none;

    background:#f4d48c;

    color:#17352d;

    font-weight:700;

    font-size:16px;

    transition:.35s;

}

.excel-btn:hover{

    transform:translateY(-6px);

    box-shadow:
    0 22px 40px rgba(0,0,0,.25);

}

.excel-btn i{

    transition:.35s;

}

.excel-btn:hover i{

    transform:translateX(8px);

}

/*=========================
Responsive
=========================*/

@media(max-width:1300px){

.excel-grid{

grid-template-columns:repeat(3,1fr);

}

}

@media(max-width:992px){

.excel-banner{

flex-direction:column;

text-align:center;

}

.banner-features{

justify-content:center;

}

}

@media(max-width:768px){

.excel-grid{

grid-template-columns:1fr;

}

.excel-card{

padding:26px;

}

.excel-card h3{

font-size:22px;

}

.banner-left h3{

font-size:30px;

}

.excel-banner{

padding:35px 25px;

}

.banner-features{

flex-direction:column;

align-items:center;

}

.excel-btn{

width:100%;

justify-content:center;

}

}



/*=========================
Active Card
=========================*/

.excel-card.active{

    transform:translateY(-12px);

    border-color:#c4973f;

    box-shadow:0 35px 70px rgba(0,0,0,.15);

}

/*=========================
Reveal Animation
=========================*/

.excel-card,
.excel-hero,
.excel-banner{

    opacity:0;

    transform:translateY(50px);

    transition:.8s;

}

.excel-card.show,
.excel-hero.show,
.excel-banner.show{

    opacity:1;

    transform:translateY(0);

}

/*=========================
Ripple
=========================*/

.excel-btn{

    position:relative;

    overflow:hidden;

}

.ripple{

    position:absolute;

    width:20px;

    height:20px;

    border-radius:50%;

    background:rgba(255,255,255,.6);

    transform:translate(-50%,-50%) scale(0);

    animation:ripple .6s linear;

}

@keyframes ripple{

to{

transform:translate(-50%,-50%) scale(18);

opacity:0;

}

}


/*model css */
/*=========================================
ASSUMPTION MODAL
=========================================*/

.assumption-modal-overlay{
    position:fixed;
    inset:0;
    background:rgba(16,25,22,.45);
    backdrop-filter:blur(8px);
    display:flex;
    align-items:center;
    justify-content:center;
    padding:30px;
    z-index:999999;
    opacity:0;
    visibility:hidden;
    transition:.35s;
}

.assumption-modal-overlay.active{
    opacity:1;
    visibility:visible;
}

.assumption-modal{

    width:100%;
    max-width:780px;
    max-height:94vh;

    overflow-y:auto;

    background:#F6F2EA;

    border-radius:10px;

    box-shadow:
    0 40px 90px rgba(0,0,0,.25);

    position:relative;

    animation:modalPop .35s ease;

}

@keyframes modalPop{

    from{

        transform:translateY(30px) scale(.96);

        opacity:0;

    }

    to{

        transform:none;

        opacity:1;

    }

}

.assumption-modal::-webkit-scrollbar{

    width:7px;

}

.assumption-modal::-webkit-scrollbar-thumb{

    background:#bca77d;

    border-radius:50px;

}

/*=========================================
Close
=========================================*/

.assumption-close{

    position:absolute;

    top:18px;

    right:18px;

    width:36px;

    height:36px;

    border:none;

    background:transparent;

    cursor:pointer;

    color:#666;

    font-size:16px;

    transition:.3s;

}

.assumption-close:hover{

    transform:rotate(90deg);

    color:#000;

}

/*=========================================
Header
=========================================*/

.assumption-header{

    padding:28px 36px 18px;

}

.modal-label{

    display:block;

    font-size:10px;

    letter-spacing:2px;

    color:#8B6C2D;

    font-weight:700;

    text-transform:uppercase;

    margin-bottom:10px;

}

.assumption-header h2{

    font-family:"Playfair Display",serif;

    font-size:34px;

    font-weight:500;

    color:#223228;

    line-height:1.2;

}

/*=========================================
Body
=========================================*/

.assumption-body{

    padding:0 36px 34px;

}

.modal-block{

    margin-bottom:28px;

}

.modal-block h4{

    font-size:11px;

    letter-spacing:1.6px;

    color:#9D7428;

    margin-bottom:12px;

    font-weight:700;

    text-transform:uppercase;

}

.modal-block p{

    color:#444;

    line-height:1.75;

    font-size:14px;

}

/*=========================================
Selected Project
=========================================*/

.selected-range{

    border:2px solid #4F8A6C;

    background:#EEF7F0;

    padding:16px 18px;

    margin:28px 0;

}

.selected-range span{

    display:block;

    font-size:10px;

    letter-spacing:1.5px;

    color:#58715D;

    font-weight:700;

    margin-bottom:10px;

}

.selected-range h3{

    font-family:"Playfair Display",serif;

    font-size:26px;

    color:#334C3D;

    font-weight:600;

}

/*=========================================
Range Title
=========================================*/

.range-title{

    margin-bottom:16px;

    font-size:11px;

    letter-spacing:1.8px;

    color:#96733A;

    font-weight:700;

}

/*=========================================
Table
=========================================*/

.range-table{

    border:1px solid #D8CCBC;

    background:#fffdf9;

}

.range-row{

    display:flex;

    align-items:center;

    justify-content:space-between;

    gap:20px;

    padding:13px 18px;

    border-bottom:1px solid #E6DED1;

    transition:.3s;

}

.range-row:last-child{

    border-bottom:none;

}

.range-row:hover{

    background:#F8F4EE;

}

.range-left{

    color:#4D4D4D;

    font-size:14px;

    font-weight:500;

}

.range-right{

    color:#26392D;

    font-weight:700;

    font-size:14px;

    text-align:right;

}

/*=========================================
Benchmark Cards
=========================================*/

.benchmark-grid{

    margin-top:26px;

    display:grid;

    grid-template-columns:repeat(3,1fr);

    gap:14px;

}

.benchmark-card{

    background:#FDFBF7;

    border:1px solid #D7CDBE;

    padding:18px;

    transition:.3s;

}

.benchmark-card:hover{

    transform:translateY(-4px);

    box-shadow:0 14px 35px rgba(0,0,0,.08);

}

.benchmark-card span{

    display:block;

    font-size:10px;

    letter-spacing:1.6px;

    color:#9B7C44;

    font-weight:700;

    margin-bottom:8px;

}

.benchmark-card h5{

    font-size:20px;

    color:#1F3228;

    margin-bottom:10px;

    font-family:"Playfair Display",serif;

}

.benchmark-card p{

    color:#666;

    line-height:1.7;

    font-size:13px;

}

/*=========================================
WHAT DRIVES SECTION
=========================================*/

.drivers-wrapper{

    display:grid;

    grid-template-columns:repeat(2,1fr);

    gap:22px;

    margin-top:28px;

}

.driver-card{

    background:#FDFBF8;

    border:1px solid #D8CCBE;

    padding:18px 20px;

}

.driver-title{

    font-size:10px;

    letter-spacing:1.8px;

    text-transform:uppercase;

    color:#9C7531;

    font-weight:700;

    margin-bottom:14px;

}

.driver-card ul{

    margin:0;

    padding-left:18px;

}

.driver-card li{

    margin-bottom:10px;

    color:#444;

    line-height:1.6;

    font-size:14px;

}

.driver-card li:last-child{

    margin-bottom:0;

}

/*=========================================
YELLOW NOTE
=========================================*/

.assumption-note{

    margin-top:28px;

    background:#FFF5DF;

    border-left:4px solid #C99A2B;

    border-top:1px solid #E7D2A4;

    border-right:1px solid #E7D2A4;

    border-bottom:1px solid #E7D2A4;

    padding:18px 20px;

}

.assumption-note strong{

    display:block;

    margin-bottom:8px;

    color:#7E5D1A;

    font-size:14px;

}

.assumption-note p{

    margin:0;

    color:#5F5342;

    line-height:1.75;

    font-size:14px;

}

/*=========================================
RED WARNING
=========================================*/

.assumption-warning{

    margin-top:18px;

    background:#F9ECEB;

    border-left:4px solid #B93A32;

    border-top:1px solid #E6C8C5;

    border-right:1px solid #E6C8C5;

    border-bottom:1px solid #E6C8C5;

    padding:18px 20px;

}

.assumption-warning strong{

    color:#9A1D15;

    font-size:14px;

}

.assumption-warning p{

    margin:8px 0 0;

    color:#5A4542;

    line-height:1.7;

    font-size:14px;

}

/*=========================================
SOURCE STRIP
=========================================*/

.source-strip{

    margin-top:22px;

    display:inline-flex;

    align-items:center;

    gap:10px;

    background:#FFF3CC;

    border:1px solid #D8B76C;

    padding:8px 14px;

    font-size:10px;

    font-weight:700;

    letter-spacing:1.6px;

    text-transform:uppercase;

    color:#8B6725;

}

.source-strip i{

    color:#B78625;

    font-size:11px;

}

/*=========================================
BOTTOM DISCLAIMER
=========================================*/

.assumption-footer{

    margin-top:16px;

    font-size:12px;

    color:#7A7A7A;

    line-height:1.7;

}

/*=========================================
HOVER EFFECTS
=========================================*/

.range-row{

    transition:
    background .25s,
    padding-left .25s;

}

.range-row:hover{

    background:#F6F3EC;

    padding-left:24px;

}

.selected-range{

    transition:.35s;

}

.selected-range:hover{

    box-shadow:0 10px 24px rgba(79,138,108,.18);

}

.benchmark-card{

    transition:
    .35s;

}

.benchmark-card:hover{

    transform:translateY(-6px);

    border-color:#B99A62;

}

/*=========================================
RESPONSIVE
=========================================*/

@media(max-width:768px){

    .assumption-modal{

        max-width:100%;

        border-radius:0;

        max-height:100vh;

    }

    .assumption-header{

        padding:24px;

    }

    .assumption-body{

        padding:0 24px 24px;

    }

    .assumption-header h2{

        font-size:28px;

    }

    .selected-range h3{

        font-size:22px;

    }

    .benchmark-grid{

        grid-template-columns:1fr;

    }

    .drivers-wrapper{

        grid-template-columns:1fr;

    }

    .range-row{

        flex-direction:column;

        align-items:flex-start;

        gap:6px;

    }

    .range-right{

        text-align:left;

    }

}

@media(max-width:480px){

    .assumption-modal-overlay{

        padding:0;

    }

    .assumption-header{

        padding:20px;

    }

    .assumption-body{

        padding:0 20px 20px;

    }

    .assumption-header h2{

        font-size:24px;

    }

    .selected-range{

        padding:14px;

    }

    .selected-range h3{

        font-size:20px;

    }

    .benchmark-card{

        padding:16px;

    }

    .driver-card{

        padding:16px;

    }

    .assumption-note,

    .assumption-warning{

        padding:16px;

    }

}
/**/
</style>

   



<!--  -->
<!--=========================================
        LUXURY HERO SECTION
==========================================-->

<section class="luxury-hero">

    <div class="hero-overlay"></div>

    <div class="hero-container">

        <!-- Badge -->

        <div class="hero-badge">

            <span class="badge-dot"></span>

            HOSPITALITY PROJECT PLANNING & DEVELOPMENT

        </div>

        <!-- Content -->

        <div class="hero-content">

            <h1>

                Plan Hospitality Projects

                <br>

                With

                <span>Confidence.</span>

            </h1>

        <p>
From concept to completion, we help you plan,
develop and launch successful hospitality projects.
</p>



        </div>

    </div>


</section>




<!--  -->

<!--====================================
OWNER PLANNER
=====================================-->

<!--==================================
OWNER DECISION PLANNER
===================================-->



<!-- =========================================
STEP 1 : PROJECT TYPE
PART 1A
========================================= -->

<section id="step1" class="planner-section">

    <div class="planner-container">

        <!-- Header -->

        <div class="step-header">

            <span class="step-badge">
                STEP 01
            </span>

            <h2>
                Start with your
                <span>Project Type</span>
            </h2>

            <p>
                Select the hospitality project that best matches your vision.
                Every selection updates planning assumptions, staffing,
                consultants, investment priorities and operational guidance.
            </p>

        </div>

        <!-- =========================================
        PROJECT GRID START
        ========================================= -->

        <div class="project-grid">


            <!-- ===================================================
            CARD 1
            CITY BUSINESS HOTEL
            ==================================================== -->

            <div class="project-card active"

                data-title="City / Business Hotel"
                data-icon="fa-city"
                data-subtitle="Premium hospitality planning profile for urban corporate hotels."
                data-staffing="Upper Midscale / Full Service"

                data-warning="High FAR pressure requires efficient planning.|Basement parking significantly impacts cost.|Banquet circulation should be isolated.|Service corridors must remain hidden.|Lift planning affects operational efficiency."

                data-vendors="MEP Consultant|HVAC Specialist|Technology (PMS)|Kitchen Planner|Laundry Vendor|Fire Consultant|Interior Designer|Lighting Expert"

                data-experts="Hospitality Architect|Revenue Consultant|Hotel Operator|Brand Advisor"

                data-risks="Corporate demand dependency.|Competitive pricing pressure.|Weekday occupancy fluctuations.|Higher operational staffing costs.|Parking capacity limitations.">

                <div class="project-icon">
                    <i class="fas fa-city"></i>
                </div>

                <h3>
                    City Business Hotel
                </h3>

                <p>
                    Urban business hotels focused on efficiency,
                    conferences and corporate travellers.
                </p>

    

            </div>



            <!-- ===================================================
            CARD 2
            BUDGET HOTEL
            ==================================================== -->

            <div class="project-card"

                data-title="Budget Hotel"
                data-icon="fa-building"
                data-subtitle="Lean hospitality planning for economy hotels with optimized investment."
                data-staffing="Limited Service"

                data-warning="Avoid oversized public areas.|Control construction cost.|Optimize room efficiency.|Keep circulation simple.|Reduce unnecessary finishes."

                data-vendors="Civil Contractor|Furniture Vendor|Laundry Vendor|Electrical Consultant|Security System|Signage Vendor"

                data-experts="Hotel Planner|Cost Consultant|Operations Expert|Procurement Advisor"

                data-risks="Low ADR.|Price competition.|High maintenance sensitivity.|Thin operating margins.|Occupancy dependence.">

                <div class="project-icon">
                    <i class="fas fa-building"></i>
                </div>

                <h3>
                    Budget Hotel
                </h3>

                <p>
                    Lean operation with cost-efficient planning,
                    quick delivery and optimized investment.
                </p>

       

            </div>
                        <!-- ===================================================
            CARD 3
            LUXURY BOUTIQUE HOTEL
            ==================================================== -->

            <div class="project-card"

                data-title="Luxury Boutique Hotel"
                data-icon="fa-gem"
                data-subtitle="Experience-driven luxury hospitality with premium interiors and highly personalized guest experiences."
                data-staffing="Luxury Lifestyle"

                data-warning="Premium finish quality mandatory.|Lighting design is critical.|Spa and wellness planning required.|Guest privacy must be protected.|Luxury landscape design should match brand positioning."

                data-vendors="Luxury Interior Designer|Spa Consultant|Lighting Designer|Automation Vendor|Premium Kitchen Planner|Landscape Designer|Art Consultant|Luxury Furniture Supplier"

                data-experts="Luxury Hotel Consultant|Brand Advisor|Interior Architect|Experience Designer"

                data-risks="Higher CapEx investment.|Premium staffing requirements.|Longer ROI period.|Luxury guest expectations.|Brand positioning risk.">

                <div class="project-icon">
                    <i class="fas fa-gem"></i>
                </div>

                <h3>
                    Luxury Boutique
                </h3>

                <p>
                    Experience-driven hospitality with premium
                    interiors, exclusivity and personalized service.
                </p>

       

            </div>



            <!-- ===================================================
            CARD 4
            NATURE RESORT
            ==================================================== -->

            <div class="project-card"

                data-title="Nature Resort"
                data-icon="fa-tree"
                data-subtitle="Destination resort focused on wellness, recreation and sustainable hospitality experiences."
                data-staffing="Resort Operations"

                data-warning="Environmental approvals are essential.|Landscape planning impacts cost.|Storm water management required.|Guest circulation must be seamless.|Utility backup planning is critical."

                data-vendors="Landscape Consultant|Swimming Pool Vendor|Solar Consultant|STP Consultant|Adventure Equipment Vendor|Irrigation Specialist|Spa Vendor|Outdoor Furniture Supplier"

                data-experts="Resort Planner|Ecology Consultant|Landscape Architect|Wellness Advisor"

                data-risks="Seasonal demand fluctuations.|Weather dependency.|Remote staffing challenges.|Infrastructure costs.|High landscape maintenance.">

                <div class="project-icon">
                    <i class="fas fa-tree"></i>
                </div>

                <h3>
                    Nature Resort
                </h3>

                <p>
                    Eco-inspired destination projects focused on
                    wellness, sustainability and recreation.
                </p>

            

            </div>
                        <!-- ===================================================
            CARD 5
            MARRIAGE GARDEN
            ==================================================== -->

            <div class="project-card"

                data-title="Marriage Garden & Banquet"
                data-icon="fa-glass-cheers"
                data-subtitle="Large event destination focused on weddings, banquets and celebration venues."
                data-staffing="Banquet Operations"

                data-warning="Large parking area required.|Traffic movement planning is essential.|Kitchen capacity must match event size.|Soundproof banquet halls recommended.|Rain backup planning required."

                data-vendors="Banquet Kitchen Consultant|Stage Vendor|AV System Vendor|Lighting Vendor|Landscape Consultant|Tent Supplier|Cold Storage Vendor|Furniture Vendor"

                data-experts="Banquet Consultant|Kitchen Designer|Event Planner|Operations Advisor"

                data-risks="Seasonal business demand.|Weekend dependency.|Weather impact.|High utility consumption.|Event cancellation risk.">

                <div class="project-icon">
                    <i class="fas fa-glass-cheers"></i>
                </div>

                <h3>
                    Marriage Garden
                </h3>

                <p>
                    Event-led destination with banquet halls,
                    celebrations and high seasonal occupancy.
                </p>

      

            </div>



            <!-- ===================================================
            CARD 6
            HIGHWAY HOTEL
            ==================================================== -->

            <div class="project-card"

                data-title="Highway Hotel"
                data-icon="fa-road"
                data-subtitle="Transit-oriented hospitality project designed for highway travellers and restaurants."
                data-staffing="Transit Hospitality"

                data-warning="Truck parking must be separated.|Restaurant visibility is critical.|Fuel station safety norms.|Highway entry planning.|Washroom maintenance planning."

                data-vendors="Restaurant Planner|Fuel Consultant|Parking Contractor|Kitchen Equipment Supplier|Security Vendor|Outdoor Signage Vendor|Electrical Consultant|Landscape Vendor"

                data-experts="Highway Hospitality Consultant|Restaurant Advisor|Architect|Operations Consultant"

                data-risks="Traffic dependency.|Fuel price impact.|Night staffing challenges.|Road competition.|Maintenance costs.">

                <div class="project-icon">
                    <i class="fas fa-road"></i>
                </div>

                <h3>
                    Highway Hotel
                </h3>

                <p>
                    Transit-oriented properties designed for
                    travellers, restaurants and quick stays.
                </p>

         
            </div>



            <!-- ===================================================
            CARD 7
            HERITAGE HOTEL
            ==================================================== -->

            <div class="project-card"

                data-title="Heritage Hotel"
                data-icon="fa-landmark"
                data-subtitle="Historic hospitality property delivering authentic heritage experiences with luxury positioning."
                data-staffing="Luxury Heritage"

                data-warning="Conservation approvals required.|Structural restoration needed.|Traditional material sourcing.|Accessibility planning.|Fire compliance for heritage structures."

                data-vendors="Conservation Architect|Stone Contractor|Heritage Interior Designer|Lighting Consultant|Museum Consultant|Luxury Furniture Vendor|Landscape Architect|Restoration Contractor"

                data-experts="Heritage Architect|Restoration Consultant|Luxury Brand Advisor|Hospitality Planner"

                data-risks="Higher restoration costs.|Approval delays.|Limited structural modifications.|Tourism dependency.|Long project duration.">

                <div class="project-icon">
                    <i class="fas fa-landmark"></i>
                </div>

                <h3>
                    Heritage Hotel
                </h3>

                <p>
                    Restored heritage assets delivering authentic
                    cultural experiences with luxury positioning.
                </p>

  

            </div>

        </div>
        <!-- END PROJECT GRID -->

    </div>
    <!-- END planner-container -->

    <!-- ==========================================================
         PART 2 STARTS FROM HERE
         (Project Details Card)
    ========================================================== -->
<!-- ===========================================================
PART 2A
PROJECT DETAILS CARD
=========================================================== -->

<div class="project-details-card" id="projectDetails">

    <!-- =========================================
    TOP HEADER
    ========================================== -->

    <div class="details-top">

        <div class="details-left">

            <div class="details-icon">

                <i id="projectIcon" class="fas fa-city"></i>

            </div>

            <div class="details-heading">

                <h2 id="projectTitle">
                    City / Business Hotel
                </h2>

                <p id="projectSubtitle">
                    Premium hospitality planning profile for urban
                    corporate hotels.
                </p>

            </div>

        </div>


        <!-- Staffing Band -->

        <div class="staffing-chip">

            <span>
                Staffing Band
            </span>

            <strong id="staffingBand">
                Upper Midscale / Full Service
            </strong>

        </div>

    </div>



    <!-- =========================================
    DETAILS GRID START
    ========================================== -->

    <div class="details-grid">


        <!-- =========================================
        DESIGN WARNINGS
        ========================================== -->

        <div class="info-box warning-box">

            <div class="box-head">

                <i class="fas fa-triangle-exclamation"></i>

                <div>
                    <h4>Design Warnings</h4>
                    <span class="box-sub">Critical Pre-Design Pitfalls</span>
                </div>

            </div>

            <ul id="warningList" class="interactive-warning-list">

                <li>High FAR pressure requires efficient planning.</li>
                <li>Basement parking significantly impacts cost.</li>
                <li>Banquet circulation should be isolated.</li>
                <li>Service corridors must remain hidden.</li>
                <li>Lift planning affects operational efficiency.</li>

            </ul>

        </div>



        <!-- =========================================
        VENDOR PRIORITIES
        ========================================== -->

        <div class="info-box vendor-box">

            <div class="box-head">

                <i class="fas fa-layer-group"></i>

                <div style="flex:1;">
                    <h4>Vendor Priorities</h4>
                    <span class="box-sub">Click to select required project partners</span>
                </div>

                <div class="vendor-meta-pill" id="vendorCountBadge">
                    8 Selected
                </div>

            </div>

            <div class="chip-group" id="vendorList">
                <button type="button" class="vendor-chip selected"><i class="fas fa-check"></i> <span>MEP Consultant</span></button>
                <button type="button" class="vendor-chip selected"><i class="fas fa-check"></i> <span>HVAC Specialist</span></button>
                <button type="button" class="vendor-chip selected"><i class="fas fa-check"></i> <span>Technology (PMS)</span></button>
                <button type="button" class="vendor-chip selected"><i class="fas fa-check"></i> <span>Kitchen Planner</span></button>
                <button type="button" class="vendor-chip selected"><i class="fas fa-check"></i> <span>Laundry Vendor</span></button>
                <button type="button" class="vendor-chip selected"><i class="fas fa-check"></i> <span>Fire Consultant</span></button>
                <button type="button" class="vendor-chip selected"><i class="fas fa-check"></i> <span>Interior Designer</span></button>
                <button type="button" class="vendor-chip selected"><i class="fas fa-check"></i> <span>Lighting Expert</span></button>
            </div>

            <div class="vendor-action-bar">
                <button type="button" class="btn-vendor-toggle" id="btnToggleVendors">Select All</button>
                <a href="#step5" class="btn-vendor-proceed"><i class="fas fa-user-check"></i> Shortlist Selected (<span id="btnVendorNum">8</span>)</a>
            </div>

            <h5 class="expert-title">
                <i class="fas fa-award" style="color:#d2b166;"></i> Recommended Lead Experts
            </h5>

            <div class="expert-list" id="expertList">
                <span><i class="fas fa-user-tie"></i> Hospitality Architect</span>
                <span><i class="fas fa-user-tie"></i> Revenue Consultant</span>
                <span><i class="fas fa-user-tie"></i> Hotel Operator</span>
                <span><i class="fas fa-user-tie"></i> Brand Advisor</span>
            </div>

        </div>
        
                <!-- =========================================
        PLANNING RISKS
        ========================================== -->

        <div class="info-box risk-box">

            <div class="box-head">

                <i class="fas fa-shield-halved"></i>

                <div>
                    <h4>Planning Risks</h4>
                    <span class="box-sub">Sensitivity & Exposure Profile</span>
                </div>

            </div>

            <div class="risk-meter-wrap">
                <div class="risk-meter-header">
                    <span>Overall Project Sensitivity</span>
                    <strong class="risk-badge-high" id="riskLevelBadge">High Risk Exposure</strong>
                </div>
                <div class="risk-meter-bar">
                    <div class="risk-meter-fill" id="riskMeterFill" style="width: 78%;"></div>
                </div>
            </div>

            <ul id="riskList" class="interactive-risk-list">

                <li>Corporate demand dependency.</li>
                <li>Competitive pricing pressure.</li>
                <li>Weekday occupancy fluctuations.</li>
                <li>Higher operational staffing costs.</li>
                <li>Parking capacity limitations.</li>

            </ul>

        </div>

    </div>
    <!-- END DETAILS GRID -->


    <!-- =========================================
    PROJECT HIGHLIGHTS
    ========================================== -->

    <div class="project-highlights">

        <div class="highlight">

            <h3 id="stat1">
                120+
            </h3>

            <p>
                Planning Parameters
            </p>

        </div>



        <div class="highlight">

            <h3 id="stat2">
                35+
            </h3>

            <p>
                Expert Categories
            </p>

        </div>



        <div class="highlight">

            <h3 id="stat3">
                100%
            </h3>

            <p>
                Owner Focused
            </p>

        </div>



        <div class="highlight">

            <h3 id="stat4">
                AI
            </h3>

            <p>
                Smart Recommendations
            </p>

        </div>

    </div>




</div>

<!-- =========================================
END PROJECT DETAILS CARD
========================================= -->

</section>

<!-- =========================================
STEP 2 - Planning Numbers
========================================= -->

<section id="step2" class="planner-section planner-step2">

    <div class="step2-container">

        <!-- Heading -->

        <div class="step2-heading">

            <span class="step-label">
                STEP 02
            </span>

            <h2>
                Know the <span>8 Planning Numbers</span>
            </h2>

            <p>
                These planning ranges help estimate investment,
                approvals, staffing and operational requirements before
                detailed feasibility.
            </p>

        </div>

        <!-- Cards -->

        <div class="planning-grid">

            <!-- Card 1 -->

            <div class="plan-card">

                <div class="card-top">

                    <div class="icon-box">
                        <i class="fa-solid fa-sack-dollar"></i>
                    </div>

                    <span class="info">
                        <i class="fa-solid fa-circle-info"></i>
                    </span>

                </div>

                <small>CAPEX PER KEY</small>

                <h3>₹55L – ₹1.2 Cr</h3>

                <p>
                    Estimated investment required
                    per hotel room.
                </p>

           <button id="openAssumptionModal" class="assumption-btn">
    View Assumptions
    <i class="fa-solid fa-arrow-right"></i>
</button>

            </div>
            
            <!-- ========================================================= -->
<!-- ASSUMPTIONS MODAL -->
<!-- ========================================================= -->

<div class="assumption-modal-overlay" id="assumptionModal">

    <div class="assumption-modal">

        <!-- Close -->

        <button class="assumption-close" id="closeAssumptionModal">
            <i class="fa-solid fa-xmark"></i>
        </button>

        <!-- Header -->

        <div class="assumption-header">

            <span class="modal-label">
                THE MATH BEHIND THE NUMBER
            </span>

            <h2>
                Capex per key
            </h2>

        </div>

        <!-- Body -->

        <div class="assumption-body">

            <!-- Meaning -->

            <div class="modal-block">

                <h4>
                    WHAT THIS NUMBER MEANS
                </h4>

                <p>
                    Total capital expenditure to build one key —
                    land development, civil works, MEP,
                    interiors, FF&E, OS&E, soft costs
                    and pre-opening burn.
                    Excludes land cost unless stated.
                </p>

            </div>

            <!-- Selected Project -->

            <div class="selected-range">

                <span>
                    FOR YOUR SELECTED PROJECT:
                    CITY / BUSINESS HOTEL
                </span>

                <h3>
                    ₹55L – ₹1.2 Cr
                </h3>

            </div>

            <!-- Title -->

            <div class="range-title">

                TYPICAL RANGE BY PROJECT TYPE

            </div>

            <!-- Table -->

            <div class="range-table">

                <!-- Row -->

                <div class="range-row">

                    <div class="range-left">
                        🏢 City / Business Hotel
                    </div>

                    <div class="range-right">
                        ₹55L – ₹1.2 Cr
                    </div>

                </div>

                <!-- Row -->

                <div class="range-row">

                    <div class="range-left">
                        🏨 Budget / Midscale Hotel
                    </div>

                    <div class="range-right">
                        ₹28L – ₹55L
                    </div>

                </div>

                <!-- Row -->

                <div class="range-row">

                    <div class="range-left">
                        ✨ Luxury / Boutique Hotel
                    </div>

                    <div class="range-right">
                        ₹1.5 Cr – ₹3 Cr+
                    </div>

                </div>

                <!-- Row -->

                <div class="range-row">

                    <div class="range-left">
                        🌿 Wildlife / Nature Resort
                    </div>

                    <div class="range-right">
                        ₹45L – ₹1.5 Cr
                    </div>

                </div>

                <!-- Row -->

                <div class="range-row">

                    <div class="range-left">
                        💒 Marriage Garden / Banquet
                    </div>

                    <div class="range-right">
                        Use per-sqft / per-event basis
                    </div>

                </div>

                <!-- Row -->

                <div class="range-row">

                    <div class="range-left">
                        🛣 Highway / Transit Property
                    </div>

                    <div class="range-right">
                        ₹30L – ₹70L
                    </div>

                </div>

                <!-- Row -->

                <div class="range-row">

                    <div class="range-left">
                        🏛 Boutique / Heritage / Experiential
                    </div>

                    <div class="range-right">
                        ₹80L – ₹2.5 Cr
                        (restoration variable)
                    </div>

                </div>

            </div>

            <!-- Benchmarks -->

            <div class="benchmark-grid">

                <!-- Card -->

                <div class="benchmark-card">

                    <span>
                        CONSERVATIVE
                    </span>

                    <h5>
                        ₹28L – ₹55L
                    </h5>

                    <p>
                        Lean, tier-2/3,
                        efficient design
                    </p>

                </div>

                <!-- Card -->

                <div class="benchmark-card">

                    <span>
                        BASE
                    </span>

                    <h5>
                        ₹55L – ₹1.2 Cr
                    </h5>

                    <p>
                        Full-service,
                        mid-tier markets
                    </p>

                </div>

                <!-- Card -->

                <div class="benchmark-card">

                    <span>
                        PREMIUM / COMPLEX
                    </span>

                    <h5>
                        ₹1.5 Cr – ₹3 Cr+
                    </h5>

                    <p>
                        Luxury,
                        metros,
                        imported FF&E
                    </p>

                </div>

            </div>

<!-- ========================================= -->
<!-- WHAT DRIVES -->
<!-- ========================================= -->

<div class="drivers-wrapper">

    <!-- LEFT -->

    <div class="driver-card">

        <div class="driver-title">
            WHAT DRIVES IT UP
        </div>

        <ul>

            <li>Luxury positioning & premium FF&E</li>

            <li>Tier-1 land development</li>

            <li>Larger built-up area per key</li>

            <li>Imported materials & finishes</li>

            <li>High-end MEP & HVAC systems</li>

            <li>Slow construction / financing delays</li>

        </ul>

    </div>

    <!-- RIGHT -->

    <div class="driver-card">

        <div class="driver-title">
            WHAT DRIVES IT DOWN
        </div>

        <ul>

            <li>Mid-scale / budget positioning</li>

            <li>Tier-2 / Tier-3 location</li>

            <li>Efficient room layouts</li>

            <li>Local FF&E sourcing</li>

            <li>Disciplined construction management</li>

            <li>Standard specifications</li>

        </ul>

    </div>

</div>

<!-- ========================================= -->
<!-- NOTE -->
<!-- ========================================= -->

<div class="assumption-note">

    <strong>
        What you should not assume.
    </strong>

    <p>
        Don't assume a competitor's cost per key
        automatically applies to your project.
        Every hotel has different land conditions,
        civil scope, design standards,
        operating model and consultant strategy.
        Always verify what is included
        (FF&E, OS&E, external development,
        landscaping, utilities and contingencies).
    </p>

</div>

<!-- ========================================= -->
<!-- WARNING -->
<!-- ========================================= -->

<div class="assumption-warning">

    <strong>
        ⚠ Manual review required
    </strong>

    <p>

        Flag for manual review if your project
        involves heritage restoration,
        hill stations,
        imported heavy specification,
        complex structural systems,
        unusual site conditions,
        or luxury branded developments.

    </p>

</div>

<!-- ========================================= -->
<!-- SOURCE -->
<!-- ========================================= -->

<div class="source-strip">

    <i class="fa-solid fa-chart-column"></i>

    SOURCE CONFIDENCE:
    INDUSTRY BENCHMARK +
    CONSULTANT BENCHMARK

</div>

<!-- ========================================= -->
<!-- FOOTER -->
<!-- ========================================= -->

<div class="assumption-footer">

    Planning ranges are indicative and should
    be validated through project-specific
    feasibility, engineering,
    location analysis and consultant review.

</div>
        </div>

    </div>

</div>

            <!-- Card 2 -->

            <div class="plan-card">

                <div class="card-top">

                    <div class="icon-box">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>

                    <span class="info">
                        <i class="fa-solid fa-circle-info"></i>
                    </span>

                </div>

                <small>BREAK-EVEN OCCUPANCY</small>

                <h3>50–58%</h3>

                <p>
                    Approximate occupancy required
                    for breakeven.
                </p>

                <button>
                    View Assumptions
                    <i class="fa-solid fa-arrow-right"></i>
                </button>

            </div>

            <!-- Card 3 -->

            <div class="plan-card">

                <div class="card-top">

                    <div class="icon-box">
                        <i class="fa-solid fa-hourglass-half"></i>
                    </div>

                    <span class="info">
                        <i class="fa-solid fa-circle-info"></i>
                    </span>

                </div>

                <small>APPROVAL LEAD TIME</small>

                <h3>9–18 Months</h3>

                <p>
                    Government approvals and
                    compliance timeline.
                </p>

                <button>
                    View Assumptions
                    <i class="fa-solid fa-arrow-right"></i>
                </button>

            </div>

            <!-- Card 4 -->

            <div class="plan-card">

                <div class="card-top">

                    <div class="icon-box">
                        <i class="fa-solid fa-building"></i>
                    </div>

                    <span class="info">
                        <i class="fa-solid fa-circle-info"></i>
                    </span>

                </div>

                <small>CONSTRUCTION TIME</small>

                <h3>16–22 Months</h3>

                <p>
                    Average construction period
                    for project completion.
                </p>

                <button>
                    View Assumptions
                    <i class="fa-solid fa-arrow-right"></i>
                </button>

            </div>

            <!-- Card 5 -->

            <div class="plan-card">

                <div class="card-top">

                    <div class="icon-box">
                        <i class="fa-solid fa-users"></i>
                    </div>

                    <span class="info">
                        <i class="fa-solid fa-circle-info"></i>
                    </span>

                </div>

                <small>STAFF PER KEY</small>

                <h3>0.80 – 1.50</h3>

                <p>
                    Recommended staffing ratio
                    per hotel room.
                </p>

                <button>
                    View Assumptions
                    <i class="fa-solid fa-arrow-right"></i>
                </button>

            </div>

            <!-- Card 6 -->

            <div class="plan-card">

                <div class="card-top">

                    <div class="icon-box">
                        <i class="fa-solid fa-bolt"></i>
                    </div>

                    <span class="info">
                        <i class="fa-solid fa-circle-info"></i>
                    </span>

                </div>

                <small>ELECTRICAL LOAD</small>

                <h3>7–9 kVA / Key</h3>

                <p>
                    Typical electrical demand
                    for hotel operations.
                </p>

                <button>
                    View Assumptions
                    <i class="fa-solid fa-arrow-right"></i>
                </button>

            </div>

            <!-- Card 7 -->

            <div class="plan-card">

                <div class="card-top">

                    <div class="icon-box">
                        <i class="fa-solid fa-bed"></i>
                    </div>

                    <span class="info">
                        <i class="fa-solid fa-circle-info"></i>
                    </span>

                </div>

                <small>GUEST ROOM SIZE</small>

                <h3>240–360 sqft</h3>

                <p>
                    Typical guest room area
                    for business hotels.
                </p>

                <button>
                    View Assumptions
                    <i class="fa-solid fa-arrow-right"></i>
                </button>

            </div>

            <!-- Card 8 -->

            <div class="plan-card">

                <div class="card-top">

                    <div class="icon-box">
                        <i class="fa-solid fa-wallet"></i>
                    </div>

                    <span class="info">
                        <i class="fa-solid fa-circle-info"></i>
                    </span>

                </div>

                <small>PRE-OPENING COST</small>

                <h3>5–7% of Capex</h3>

                <p>
                    Estimated pre-opening
                    operational expenses.
                </p>

                <button>
                    View Assumptions
                    <i class="fa-solid fa-arrow-right"></i>
                </button>

            </div>

        </div>

        <!-- Bottom Notice -->

        <div class="planning-note">

            <i class="fa-solid fa-triangle-exclamation"></i>

            <div>

                <h4>Read this first</h4>

                <p>
                    These are planning ranges and not final estimates.
                    Actual values depend on location, approvals,
                    design, consultant inputs and project scope.
                </p>

            </div>

        </div>

    </div>

</section>

<!-- ==========================================
STEP 3 : PROJECT JOURNEY
========================================== -->

<section id="step3" class="planner-section journey-section">

    <div class="journey-container">

        <!-- Background Decoration -->

        <div class="journey-bg-circle bg1"></div>
        <div class="journey-bg-circle bg2"></div>

        <!-- Heading -->

        <div class="journey-heading">

            <span class="journey-label">
                STEP 03
            </span>

            <h2>
                Understand Your
                <span>Project Journey</span>
            </h2>

            <p>
                Follow the complete hospitality development roadmap—from
                selecting the right opportunity to opening your hotel.
                Every stage tells you what to decide, what to prepare,
                and what comes next.
            </p>

        </div>

        <!-- Timeline -->

        <div class="journey-tabs">

            <button class="journey-tab active" data-step="1">

                <span class="step-no">01</span>

                <div class="step-icon">
                    <i class="fa-solid fa-lightbulb"></i>
                </div>

                <span class="step-text">
                    Idea
                </span>

            </button>

            <button class="journey-tab" data-step="2">

                <span class="step-no">02</span>

                <div class="step-icon">
                    <i class="fa-solid fa-location-dot"></i>
                </div>

                <span class="step-text">
                    Land
                </span>

            </button>

            <button class="journey-tab" data-step="3">

                <span class="step-no">03</span>

                <div class="step-icon">
                    <i class="fa-solid fa-chart-column"></i>
                </div>

                <span class="step-text">
                    Feasibility
                </span>

            </button>

            <button class="journey-tab" data-step="4">

                <span class="step-no">04</span>

                <div class="step-icon">
                    <i class="fa-solid fa-pencil-ruler"></i>
                </div>

                <span class="step-text">
                    Design
                </span>

            </button>

            <button class="journey-tab" data-step="5">

                <span class="step-no">05</span>

                <div class="step-icon">
                    <i class="fa-solid fa-file-circle-check"></i>
                </div>

                <span class="step-text">
                    Approvals
                </span>

            </button>

            <button class="journey-tab" data-step="6">

                <span class="step-no">06</span>

                <div class="step-icon">
                    <i class="fa-solid fa-building"></i>
                </div>

                <span class="step-text">
                    Construction
                </span>

            </button>

            <button class="journey-tab" data-step="7">

                <span class="step-no">07</span>

                <div class="step-icon">
                    <i class="fa-solid fa-truck-fast"></i>
                </div>

                <span class="step-text">
                    Procurement
                </span>

            </button>

            <button class="journey-tab" data-step="8">

                <span class="step-no">08</span>

                <div class="step-icon">
                    <i class="fa-solid fa-key"></i>
                </div>

                <span class="step-text">
                    Pre Opening
                </span>

            </button>

            <button class="journey-tab" data-step="9">

                <span class="step-no">09</span>

                <div class="step-icon">
                    <i class="fa-solid fa-flag-checkered"></i>
                </div>

                <span class="step-text">
                    First 100 Days
                </span>

            </button>

        </div>

        <!-- Progress Line -->

        <div class="journey-progress">

            <div class="journey-progress-fill"></div>

        </div>

        <!-- Dynamic Content -->
<div id="journeyContent">

    <div class="journey-panel active">

        <!-- Top Cards -->

        <div class="journey-cards">

            <!-- Card 1 -->

            <div class="journey-card">

                <span class="card-label">
                    WHAT YOU DECIDE
                </span>

                <h3 id="journeyDecideTitle">
                    Define Your Hotel Vision
                </h3>

                <p id="journeyDecideDesc">
                    Decide what to build, which hospitality segment to
                    target, expected investment and who your ideal guest
                    will be.
                </p>

                <ul id="journeyDecideList">

                    <li>✔ Hotel Category</li>

                    <li>✔ Target Market</li>

                    <li>✔ Budget Planning</li>

                    <li>✔ Revenue Strategy</li>

                </ul>

            </div>

            <!-- Card 2 -->

            <div class="journey-card">

                <span class="card-label">
                    OUTPUT EXPECTED
                </span>

                <h3 id="journeyOutputTitle">
                    Concept Brief
                </h3>

                <p id="journeyOutputDesc">
                    A clear project concept that becomes the foundation
                    for land selection, feasibility study and investor
                    discussions.
                </p>

                <div class="output-box">

                    <i class="fa-solid fa-file-lines" id="journeyDeliverableIcon"></i>

                    <div>

                        <strong>Deliverable</strong>

                        <p id="journeyDeliverableText">Hospitality Concept Note</p>

                    </div>

                </div>

            </div>

            <!-- Card 3 -->

            <div class="journey-card decision-card">

                <span class="card-label">
                    DECISION FLOW
                </span>

                <h3 id="journeyDecisionTitle">
                    Ready to Continue?
                </h3>

                <p id="journeyDecisionDesc">

                    If your hotel concept is clear, move to land
                    evaluation and feasibility planning.

                </p>

                <a href="#ownerDecisionFlow" class="expert-btn" id="journeyNextBtn">

                    <span id="journeyNextBtnText">Find The Right Expert</span>

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

            </div>

        </div>

        <!-- Decision Flow -->
        <div class="decision-flow" id="ownerDecisionFlow">

            <div class="decision-flow-header">
                <div>
                    <h3>Owner Decision Flow</h3>
                    <p class="decision-flow-subtitle">Strategic milestone checkpoints every hotel owner validates before committing capital to each subsequent phase.</p>
                </div>
                <span class="decision-flow-badge">6 Project Gates</span>
            </div>

            <div class="decision-timeline">

                <!-- Stage 01 -->
                <div class="timeline-item active-gate" data-gate="1">
                    <div class="timeline-marker">
                        <i class="fa-solid fa-lightbulb"></i>
                    </div>
                    <div class="timeline-content">
                        <div class="timeline-top">
                            <div class="timeline-title-wrap">
                                <span class="timeline-stage-pill">GATE 01</span>
                                <h4 class="timeline-stage-title">Idea & Positioning Thesis</h4>
                            </div>
                            <span class="timeline-deliverable">
                                <i class="fa-solid fa-file-lines"></i> Deliverable: Concept Note
                            </span>
                        </div>
                        <p class="timeline-desc">Finalize hotel segment, target customer profile, room mix and capital investment boundaries before acquiring land.</p>
                        <ul class="timeline-checkpoints">
                            <li><i class="fa-solid fa-check"></i> Hotel Category & Segment</li>
                            <li><i class="fa-solid fa-check"></i> Target Guest Persona</li>
                            <li><i class="fa-solid fa-check"></i> Capex Investment Window</li>
                        </ul>
                    </div>
                </div>

                <!-- Stage 02 -->
                <div class="timeline-item" data-gate="2">
                    <div class="timeline-marker">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                    <div class="timeline-content">
                        <div class="timeline-top">
                            <div class="timeline-title-wrap">
                                <span class="timeline-stage-pill">GATE 02</span>
                                <h4 class="timeline-stage-title">Land & Statutory Due Diligence</h4>
                            </div>
                            <span class="timeline-deliverable">
                                <i class="fa-solid fa-file-circle-check"></i> Deliverable: Title & Zoning Clearance
                            </span>
                        </div>
                        <p class="timeline-desc">Verify road frontage, utility tie-ins (power/water/sewage), master plan zoning, and micro-market tourism catchment.</p>
                        <ul class="timeline-checkpoints">
                            <li><i class="fa-solid fa-check"></i> Highway / Access Frontage</li>
                            <li><i class="fa-solid fa-check"></i> Power & Water Infrastructure</li>
                            <li><i class="fa-solid fa-check"></i> Tourism Policy Zone Compliance</li>
                        </ul>
                    </div>
                </div>

                <!-- Stage 03 -->
                <div class="timeline-item" data-gate="3">
                    <div class="timeline-marker">
                        <i class="fa-solid fa-compass-drafting"></i>
                    </div>
                    <div class="timeline-content">
                        <div class="timeline-top">
                            <div class="timeline-title-wrap">
                                <span class="timeline-stage-pill">GATE 03</span>
                                <h4 class="timeline-stage-title">Architectural, BOH & MEP Planning</h4>
                            </div>
                            <span class="timeline-deliverable">
                                <i class="fa-solid fa-ruler-combined"></i> Deliverable: GFC Drawing Dossier
                            </span>
                        </div>
                        <p class="timeline-desc">Validate guest circulation, back-of-house (BOH) service flow, commercial kitchen staging, and energy-efficient MEP loads.</p>
                        <ul class="timeline-checkpoints">
                            <li><i class="fa-solid fa-check"></i> Guest vs Service Separation</li>
                            <li><i class="fa-solid fa-check"></i> Kitchen & Cold Storage Flow</li>
                            <li><i class="fa-solid fa-check"></i> MEP Load & HVAC Sizing</li>
                        </ul>
                    </div>
                </div>

                <!-- Stage 04 -->
                <div class="timeline-item" data-gate="4">
                    <div class="timeline-marker">
                        <i class="fa-solid fa-helmet-safety"></i>
                    </div>
                    <div class="timeline-content">
                        <div class="timeline-top">
                            <div class="timeline-title-wrap">
                                <span class="timeline-stage-pill">GATE 04</span>
                                <h4 class="timeline-stage-title">Contractor, BOQ & Procurement</h4>
                            </div>
                            <span class="timeline-deliverable">
                                <i class="fa-solid fa-calculator"></i> Deliverable: Milestone BOQ & PMC Contract
                            </span>
                        </div>
                        <p class="timeline-desc">Lock in civil contractor packages, itemized Bill of Quantities (BOQ), long-lead FF&E sourcing and statutory construction clearances.</p>
                        <ul class="timeline-checkpoints">
                            <li><i class="fa-solid fa-check"></i> Itemized BOQ Lock</li>
                            <li><i class="fa-solid fa-check"></i> Long-Lead Material Sourcing</li>
                            <li><i class="fa-solid fa-check"></i> PMC Quality & Milestone Audits</li>
                        </ul>
                    </div>
                </div>

                <!-- Stage 05 -->
                <div class="timeline-item" data-gate="5">
                    <div class="timeline-marker">
                        <i class="fa-solid fa-key"></i>
                    </div>
                    <div class="timeline-content">
                        <div class="timeline-top">
                            <div class="timeline-title-wrap">
                                <span class="timeline-stage-pill">GATE 05</span>
                                <h4 class="timeline-stage-title">Staffing, PMS & Soft Launch</h4>
                            </div>
                            <span class="timeline-deliverable">
                                <i class="fa-solid fa-id-card-clip"></i> Deliverable: Licenses & Handover Certificate
                            </span>
                        </div>
                        <p class="timeline-desc">Recruit departmental HODs, install PMS / channel managers, execute marketing distribution launch and conduct dry-run trial stays.</p>
                        <ul class="timeline-checkpoints">
                            <li><i class="fa-solid fa-check"></i> GM & Core Team Hiring</li>
                            <li><i class="fa-solid fa-check"></i> PMS, CRS & OTA Connectivity</li>
                            <li><i class="fa-solid fa-check"></i> Mock Operations & Soft Trial</li>
                        </ul>
                    </div>
                </div>

                <!-- Stage 06 -->
                <div class="timeline-item" data-gate="6">
                    <div class="timeline-marker">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>
                    <div class="timeline-content">
                        <div class="timeline-top">
                            <div class="timeline-title-wrap">
                                <span class="timeline-stage-pill">GATE 06</span>
                                <h4 class="timeline-stage-title">Stabilization & RevPAR Optimization</h4>
                            </div>
                            <span class="timeline-deliverable">
                                <i class="fa-solid fa-award"></i> Deliverable: 100-Day Performance Audit
                            </span>
                        </div>
                        <p class="timeline-desc">Monitor daily occupancy, ADR, RevPAR penetration, online guest feedback, staffing efficiency and operating breakeven cash flow.</p>
                        <ul class="timeline-checkpoints">
                            <li><i class="fa-solid fa-check"></i> RevPAR & ADR Penetration</li>
                            <li><i class="fa-solid fa-check"></i> Guest Rating & Review Score</li>
                            <li><i class="fa-solid fa-check"></i> Staff-to-Room Ratio & Cash Flow</li>
                        </ul>
                    </div>
                </div>

            </div>

        </div>

    </div>

</div>
    </div>

</section>

<!--==================================================
STEP 4 : ASSUMPTIONS
===================================================-->

<section id="step4" class="planner-section assumptions-section">

    <div class="assumption-container">

        <div class="assumption-heading">

            <span class="step-tag">
                STEP 04
            </span>

            <h2>
                Check The
                <span>Planning Assumptions</span>
            </h2>

            <p>
                Every planning number is based on assumptions. Review the
                benchmark, source and confidence level before making any
                investment decision.
            </p>

        </div>

        <!-- Search & Recommendations -->
        <div class="assumption-search-wrapper">
            <div class="assumption-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input
                    type="text"
                    id="assumptionSearchInput"
                    placeholder="Search by metric, keyword or expert (e.g. Capex, Timeline, MEP, Operator)..."
                    autocomplete="off">
                <button type="button" class="search-clear-btn" id="assumptionSearchClear" style="display:none;" title="Clear search">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- Recommendations / Quick Filters -->
            <div class="assumption-recs">
                <span class="recs-label"><i class="fa-solid fa-sparkles"></i> Recommended:</span>
                <button type="button" class="rec-chip active" data-search="">All (8)</button>
                <button type="button" class="rec-chip" data-search="Capex">Capex</button>
                <button type="button" class="rec-chip" data-search="Occupancy">Occupancy</button>
                <button type="button" class="rec-chip" data-search="Timeline">Timeline</button>
                <button type="button" class="rec-chip" data-search="Staffing">Staffing</button>
                <button type="button" class="rec-chip" data-search="Electrical">MEP / Power</button>
                <button type="button" class="rec-chip" data-search="Room Size">Room Size</button>
                <button type="button" class="rec-chip" data-search="Consultant">Consultant</button>
                <button type="button" class="rec-chip" data-search="Operator">Operator</button>
            </div>
        </div>

        <!-- Cards -->
        <div class="assumption-grid" id="assumptionGrid">

            <!-- Card 1 -->
            <div class="assumption-card" data-keywords="capex per key room investment ₹55l 1.2 cr verified industry benchmark consultant finance">
                <div class="card-head">
                    <h3>Capex Per Key</h3>
                    <span class="status verified">Verified</span>
                </div>
                <h4>₹55L – ₹1.2 Cr</h4>
                <p>Estimated investment required per hotel room.</p>
                <div class="badge-row">
                    <span class="meta-tag"><i class="fa-solid fa-tag"></i> Industry Benchmark</span>
                    <span class="meta-tag"><i class="fa-solid fa-user-tie"></i> Consultant</span>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="assumption-card" data-keywords="breakeven occupancy 50 58% stable operator benchmark operational sales revenue">
                <div class="card-head">
                    <h3>Breakeven Occupancy</h3>
                    <span class="status green">Stable</span>
                </div>
                <h4>50–58%</h4>
                <p>Expected occupancy to achieve operational breakeven.</p>
                <div class="badge-row">
                    <span class="meta-tag"><i class="fa-solid fa-hotel"></i> Operator</span>
                    <span class="meta-tag"><i class="fa-solid fa-chart-simple"></i> Benchmark</span>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="assumption-card" data-keywords="approval lead time 9 18 months official government statutory permissions consultant licensing">
                <div class="card-head">
                    <h3>Approval Lead Time</h3>
                    <span class="status blue">Official</span>
                </div>
                <h4>9–18 Months</h4>
                <p>Government approvals and statutory permissions.</p>
                <div class="badge-row">
                    <span class="meta-tag"><i class="fa-solid fa-landmark"></i> Government</span>
                    <span class="meta-tag"><i class="fa-solid fa-user-tie"></i> Consultant</span>
                </div>
            </div>

            <!-- Card 4 -->
            <div class="assumption-card" data-keywords="construction timeline 16 22 months verified contractor pmc groundbreaking handover civil">
                <div class="card-head">
                    <h3>Construction Timeline</h3>
                    <span class="status verified">Verified</span>
                </div>
                <h4>16–22 Months</h4>
                <p>Construction duration from groundbreaking to handover.</p>
                <div class="badge-row">
                    <span class="meta-tag"><i class="fa-solid fa-helmet-safety"></i> Contractor</span>
                    <span class="meta-tag"><i class="fa-solid fa-compass-drafting"></i> PMC</span>
                </div>
            </div>

            <!-- Card 5 -->
            <div class="assumption-card" data-keywords="staff per key 0.8 1.5 ratio standard operations hr positioning team hotelier staffing">
                <div class="card-head">
                    <h3>Staff Per Key</h3>
                    <span class="status green">Standard</span>
                </div>
                <h4>0.8–1.5</h4>
                <p>Staffing ratio based on hotel positioning.</p>
                <div class="badge-row">
                    <span class="meta-tag"><i class="fa-solid fa-bell-concierge"></i> Operations</span>
                    <span class="meta-tag"><i class="fa-solid fa-users"></i> HR</span>
                </div>
            </div>

            <!-- Card 6 -->
            <div class="assumption-card" data-keywords="electrical load 7 9 kva technical mep consultant power hvac utility requirement">
                <div class="card-head">
                    <h3>Electrical Load</h3>
                    <span class="status blue">Technical</span>
                </div>
                <h4>7–9 kVA</h4>
                <p>Electrical requirement per room.</p>
                <div class="badge-row">
                    <span class="meta-tag"><i class="fa-solid fa-bolt"></i> MEP</span>
                    <span class="meta-tag"><i class="fa-solid fa-user-tie"></i> Consultant</span>
                </div>
            </div>

            <!-- Card 7 -->
            <div class="assumption-card" data-keywords="guest room size 240 360 sqft premium brand standard architect typical area business hotels">
                <div class="card-head">
                    <h3>Guest Room Size</h3>
                    <span class="status verified">Premium</span>
                </div>
                <h4>240–360 sqft</h4>
                <p>Typical guest room area for business hotels.</p>
                <div class="badge-row">
                    <span class="meta-tag"><i class="fa-solid fa-certificate"></i> Brand Standard</span>
                    <span class="meta-tag"><i class="fa-solid fa-compass-drafting"></i> Architect</span>
                </div>
            </div>

            <!-- Card 8 -->
            <div class="assumption-card" data-keywords="pre-opening cost 5 7% planning finance operator budget preopening operations working capital">
                <div class="card-head">
                    <h3>Pre-opening Cost</h3>
                    <span class="status green">Planning</span>
                </div>
                <h4>5–7%</h4>
                <p>Budget before opening operations.</p>
                <div class="badge-row">
                    <span class="meta-tag"><i class="fa-solid fa-coins"></i> Finance</span>
                    <span class="meta-tag"><i class="fa-solid fa-hotel"></i> Operator</span>
                </div>
            </div>

            <!-- No Results State -->
            <div id="assumptionNoResults" class="assumption-no-results" style="display:none;">
                <i class="fa-solid fa-magnifying-glass"></i>
                <h4>No assumptions matching "<span id="searchQueryText"></span>"</h4>
                <p>Try searching for Capex, Timeline, Occupancy, Staffing, MEP, or click below to reset.</p>
                <button type="button" class="reset-search-btn" id="resetAssumptionSearch">Show All Assumptions</button>
            </div>

        </div>

        <!-- Bottom Info -->

        <div class="assumption-note">

            <i class="fa-solid fa-circle-info"></i>

            <div>

                <h4>Important Note</h4>

                <p>

                    These values are planning assumptions only.
                    Actual project costs depend on location,
                    brand, approvals, market conditions,
                    consultants and project scope.

                </p>

            </div>

        </div>

    </div>

</section>

<!-- STEP 5 -->
<!--=========================================
STEP 5 - EXPERT CONNECT
==========================================-->

<!--=====================================================
STEP 5 : CONNECT WITH THE RIGHT EXPERT
======================================================-->
<script>
    
    const cards = document.querySelectorAll(".project-card");

    const projectTitle = document.getElementById("projectTitle");
    const projectSubtitle = document.getElementById("projectSubtitle");
    const projectIcon = document.getElementById("projectIcon");
    const staffingBand = document.getElementById("staffingBand");

    const warningList = document.getElementById("warningList");
    const vendorList = document.getElementById("vendorList");
    const expertList = document.getElementById("expertList");
    const riskList = document.getElementById("riskList");
    const vendorCountBadge = document.getElementById("vendorCountBadge");
    const btnVendorNum = document.getElementById("btnVendorNum");
    const btnToggleVendors = document.getElementById("btnToggleVendors");
    const riskLevelBadge = document.getElementById("riskLevelBadge");
    const riskMeterFill = document.getElementById("riskMeterFill");

    function updateVendorCount() {
        if (!vendorList) return;
        const total = vendorList.querySelectorAll(".vendor-chip").length;
        const selected = vendorList.querySelectorAll(".vendor-chip.selected").length;
        if (vendorCountBadge) vendorCountBadge.textContent = selected + " of " + total + " Selected";
        if (btnVendorNum) btnVendorNum.textContent = selected;
        if (btnToggleVendors) {
            btnToggleVendors.textContent = selected === total ? "Unselect All" : "Select All";
        }
    }

    if (btnToggleVendors) {
        btnToggleVendors.addEventListener("click", function() {
            const chips = vendorList.querySelectorAll(".vendor-chip");
            const allSelected = vendorList.querySelectorAll(".vendor-chip.selected").length === chips.length;
            chips.forEach(chip => {
                if (allSelected) {
                    chip.classList.remove("selected");
                    chip.querySelector("i").className = "fas fa-plus";
                } else {
                    chip.classList.add("selected");
                    chip.querySelector("i").className = "fas fa-check";
                }
            });
            updateVendorCount();
        });
    }

    const riskProfiles = {
        "fa-city": { level: "Moderate to High", pct: "72%", badge: "High Impact" },
        "fa-building": { level: "Controlled Risk", pct: "55%", badge: "Medium Impact" },
        "fa-gem": { level: "High Sensitivity", pct: "85%", badge: "High Exposure" },
        "fa-tree": { level: "Seasonal / Environmental", pct: "82%", badge: "High Sensitivity" },
        "fa-glass-cheers": { level: "Event Volatility", pct: "75%", badge: "High Impact" },
        "fa-road": { level: "Traffic & Transit Dependent", pct: "65%", badge: "Medium Impact" },
        "fa-landmark": { level: "Complex Restoration Risk", pct: "92%", badge: "Critical Risk" }
    };

    cards.forEach(card => {

        card.addEventListener("click", function () {

            // Active Card
            cards.forEach(c => c.classList.remove("active"));
            this.classList.add("active");

            // Top Details
            if (projectTitle) projectTitle.textContent = this.dataset.title;
            if (projectSubtitle) projectSubtitle.textContent = this.dataset.subtitle;
            if (staffingBand) staffingBand.textContent = this.dataset.staffing;

            if (projectIcon) projectIcon.className = "fas " + this.dataset.icon;

            // Warning List
            if (warningList) {
                warningList.innerHTML = "";
                this.dataset.warning.split("|").forEach(item => {
                    warningList.innerHTML += `<li>${item}</li>`;
                });
            }

            // Interactive Vendors
            if (vendorList) {
                vendorList.innerHTML = "";
                this.dataset.vendors.split("|").forEach(item => {
                    const btn = document.createElement("button");
                    btn.type = "button";
                    btn.className = "vendor-chip selected";
                    btn.innerHTML = `<i class="fas fa-check"></i> <span>${item}</span>`;
                    btn.addEventListener("click", function() {
                        this.classList.toggle("selected");
                        const icon = this.querySelector("i");
                        if (this.classList.contains("selected")) {
                            icon.className = "fas fa-check";
                        } else {
                            icon.className = "fas fa-plus";
                        }
                        updateVendorCount();
                    });
                    vendorList.appendChild(btn);
                });
                updateVendorCount();
            }

            // Experts
            if (expertList) {
                expertList.innerHTML = "";
                this.dataset.experts.split("|").forEach(item => {
                    expertList.innerHTML += `<span><i class="fas fa-user-tie"></i> ${item}</span>`;
                });
            }

            // Risks & Storytelling Meter
            if (riskList) {
                riskList.innerHTML = "";
                this.dataset.risks.split("|").forEach(item => {
                    riskList.innerHTML += `<li>${item}</li>`;
                });
            }

            const profile = riskProfiles[this.dataset.icon] || { level: "High Impact", pct: "78%", badge: "High Exposure" };
            if (riskLevelBadge) riskLevelBadge.textContent = profile.badge;
            if (riskMeterFill) riskMeterFill.style.width = profile.pct;

        });

    });

    // Initial vendor count setup for initial active card
    document.querySelectorAll(".vendor-chip").forEach(chip => {
        chip.addEventListener("click", function() {
            this.classList.toggle("selected");
            const icon = this.querySelector("i");
            if (this.classList.contains("selected")) {
                icon.className = "fas fa-check";
            } else {
                icon.className = "fas fa-plus";
            }
            updateVendorCount();
        });
    });
    updateVendorCount();



const assumptionModal =
document.getElementById("assumptionModal");

const openAssumption =
document.getElementById("openAssumptionModal");

const closeAssumption =
document.getElementById("closeAssumptionModal");

// OPEN

openAssumption.addEventListener("click", () => {

    assumptionModal.classList.add("active");

    document.body.style.overflow = "hidden";

});

// CLOSE BUTTON

closeAssumption.addEventListener("click", () => {

    assumptionModal.classList.remove("active");

    document.body.style.overflow = "";

});

// CLICK OUTSIDE

assumptionModal.addEventListener("click", function(e){

    if(e.target === assumptionModal){

        assumptionModal.classList.remove("active");

        document.body.style.overflow = "";

    }

});

// ESC KEY

document.addEventListener("keydown", function(e){

    if(e.key === "Escape"){

        assumptionModal.classList.remove("active");

        document.body.style.overflow = "";

    }

});

// Smooth slight scroll for .expert-btn to Owner Decision Flow
document.querySelectorAll(".expert-btn").forEach(function(btn) {
    btn.addEventListener("click", function(e) {
        var targetId = this.getAttribute("href");
        if (targetId && targetId.startsWith("#") && targetId.length > 1) {
            var targetEl = document.querySelector(targetId);
            if (targetEl) {
                e.preventDefault();
                var headerOffset = 95;
                var elementPosition = targetEl.getBoundingClientRect().top;
                var offsetPosition = elementPosition + window.pageYOffset - headerOffset;
                window.scrollTo({
                    top: offsetPosition,
                    behavior: "smooth"
                });
            }
        }
    });
});

// Step 4 Assumptions Search & Live Recommendations
(function() {
    var searchInput = document.getElementById("assumptionSearchInput");
    var clearBtn = document.getElementById("assumptionSearchClear");
    var recChips = document.querySelectorAll(".rec-chip");
    var cards = document.querySelectorAll(".assumption-card");
    var noResults = document.getElementById("assumptionNoResults");
    var querySpan = document.getElementById("searchQueryText");
    var resetBtn = document.getElementById("resetAssumptionSearch");

    function filterAssumptions(term) {
        term = (term || "").trim().toLowerCase();
        var matchCount = 0;

        cards.forEach(function(card) {
            var keywords = (card.getAttribute("data-keywords") || "").toLowerCase();
            var textContent = card.innerText.toLowerCase();
            var isMatch = !term || keywords.indexOf(term) !== -1 || textContent.indexOf(term) !== -1;

            if (isMatch) {
                card.style.display = "";
                matchCount++;
            } else {
                card.style.display = "none";
            }
        });

        if (clearBtn) {
            clearBtn.style.display = term ? "flex" : "none";
        }

        if (noResults) {
            if (matchCount === 0) {
                noResults.style.display = "block";
                if (querySpan) querySpan.textContent = term;
            } else {
                noResults.style.display = "none";
            }
        }

        // Sync active state on recommended chips
        recChips.forEach(function(chip) {
            var chipTerm = (chip.getAttribute("data-search") || "").toLowerCase();
            if (chipTerm === term || (!chipTerm && !term)) {
                chip.classList.add("active");
            } else {
                chip.classList.remove("active");
            }
        });
    }

    if (searchInput) {
        searchInput.addEventListener("input", function() {
            filterAssumptions(this.value);
        });
    }

    if (clearBtn) {
        clearBtn.addEventListener("click", function() {
            if (searchInput) {
                searchInput.value = "";
                searchInput.focus();
            }
            filterAssumptions("");
        });
    }

    if (resetBtn) {
        resetBtn.addEventListener("click", function() {
            if (searchInput) {
                searchInput.value = "";
                searchInput.focus();
            }
            filterAssumptions("");
        });
    }

    recChips.forEach(function(chip) {
        chip.addEventListener("click", function() {
            var val = this.getAttribute("data-search") || "";
            if (searchInput) {
                searchInput.value = val;
            }
            filterAssumptions(val);
        });
    });
})();

// =====================================================
// STEP 2 : HOSPITALITY JOURNEY TABS & ROADMAP
// =====================================================
(function() {
    var journeyTabs = document.querySelectorAll(".journey-tab");
    var progressFill = document.querySelector(".journey-progress-fill");
    
    var decideTitle = document.getElementById("journeyDecideTitle");
    var decideDesc = document.getElementById("journeyDecideDesc");
    var decideList = document.getElementById("journeyDecideList");
    
    var outputTitle = document.getElementById("journeyOutputTitle");
    var outputDesc = document.getElementById("journeyOutputDesc");
    var deliverableIcon = document.getElementById("journeyDeliverableIcon");
    var deliverableText = document.getElementById("journeyDeliverableText");
    
    var decisionTitle = document.getElementById("journeyDecisionTitle");
    var decisionDesc = document.getElementById("journeyDecisionDesc");
    var nextBtn = document.getElementById("journeyNextBtn");
    var nextBtnText = document.getElementById("journeyNextBtnText");

    var timelineGates = document.querySelectorAll(".decision-timeline .timeline-item");

    var journeyData = {
        1: {
            title: "Define Your Hotel Vision",
            decideDesc: "Decide what to build, which hospitality segment to target, expected investment and who your ideal guest will be.",
            decideItems: ["Hotel Category & Star Rating", "Target Guest Persona & Market", "Initial Capex Budget Window", "Brand vs Independent Strategy"],
            outputTitle: "Concept Brief",
            outputDesc: "A clear project concept that becomes the foundation for land selection, feasibility study and investor discussions.",
            deliverable: "Hospitality Concept Note",
            icon: "fa-solid fa-file-lines",
            decisionTitle: "Ready to Continue?",
            decisionDesc: "If your hotel concept is clear, move to land evaluation and micro-market zoning validation.",
            btnText: "Explore Land Stage",
            nextStep: 2,
            gate: 1
        },
        2: {
            title: "Validate Land & Clearances",
            decideDesc: "Assess site accessibility, road frontage width, master plan zoning, utility connectivity, and municipal setback requirements.",
            decideItems: ["30+ Yr Lease or Freehold Title", "Tourism / Commercial CLU Conversion", "Road Frontage & Right of Way (ROW)", "Power, Water & Drainage Feasibility"],
            outputTitle: "Site Clearance Dossier",
            outputDesc: "Complete legal, title and technical site appraisal validating land readiness for commercial hospitality development.",
            deliverable: "Land Feasibility & Title Audit",
            icon: "fa-solid fa-map-location-dot",
            decisionTitle: "Land Checked & Clear?",
            decisionDesc: "With land suitability confirmed, proceed to comprehensive financial and market viability modeling.",
            btnText: "Explore Feasibility Stage",
            nextStep: 3,
            gate: 2
        },
        3: {
            title: "Test Financial Returns",
            decideDesc: "Project realistic Average Daily Rates (ADR), seasonal occupancy curves, debt-equity ratio, and payback horizon.",
            decideItems: ["Micro-Market Competitor ADR & RevPAR", "Capex Budget per Key Thresholds", "10-Year Cash Flow & IRR Projections", "Debt Service Coverage Ratio (DSCR)"],
            outputTitle: "Detailed Feasibility Report",
            outputDesc: "Bankable financial model and business plan used for lender financing, investor syndication, and brand tie-ups.",
            deliverable: "Bankable Financial Model & DPR",
            icon: "fa-solid fa-chart-pie",
            decisionTitle: "Numbers Stack Up?",
            decisionDesc: "Lock in your business plan and appoint hospitality architects to translate numbers into spatial drawings.",
            btnText: "Explore Design Stage",
            nextStep: 4,
            gate: 3
        },
        4: {
            title: "Lock Architecture & Layouts",
            decideDesc: "Balance front-of-house guest experience with back-of-house (BOH) service efficiency and utility infrastructure.",
            decideItems: ["Master Plan & Guest vs Service Circulation", "Commercial Kitchen & Cold Storage Flow", "MEP Load, HVAC & Substation Sizing", "Guest Room Mix & Carpet Area Efficiency"],
            outputTitle: "GFC Drawing Blueprint",
            outputDesc: "Coordinated Good-For-Construction drawings, structural designs, and detailed interior finishing specifications.",
            deliverable: "Full GFC Drawing Dossier",
            icon: "fa-solid fa-compass-drafting",
            decisionTitle: "Drawings Finalized?",
            decisionDesc: "Submit synchronized drawings to municipal authorities and fire departments for statutory permissions.",
            btnText: "Explore Approvals Stage",
            nextStep: 5,
            gate: 3
        },
        5: {
            title: "Secure Government Licenses",
            decideDesc: "Navigate municipal sanctions, environmental clearances, and departmental no-objection certificates without delay.",
            decideItems: ["Municipal / DTCP Building Sanction", "Fire Department Provisional NOC", "Pollution Control Board Consent to Establish (CTE)", "Airport / NHAI / Forest Clearances"],
            outputTitle: "Statutory Clearances Dossier",
            outputDesc: "Formal legal permits and sanctions authorizing construction commencement under State Tourism guidelines.",
            deliverable: "Sanctioned Plans & CTE Permits",
            icon: "fa-solid fa-stamp",
            decisionTitle: "Permits In Hand?",
            decisionDesc: "Award contractor packages and break ground with structured project management oversight.",
            btnText: "Explore Construction Stage",
            nextStep: 6,
            gate: 4
        },
        6: {
            title: "Build Within Budget & Time",
            decideDesc: "Execute structural plinth, RCC frames, masonry, and rough-in services with stringent quality testing and milestone checks.",
            decideItems: ["Civil Contractor Package Award", "Itemized BOQ & Long-Lead Sourcing", "PMC Structural & Material Quality Audits", "MEP Conduit & Plumbing Pressure Tests"],
            outputTitle: "Structural Handover",
            outputDesc: "Independent audit reports certifying structural integrity, civil completion, and readiness for interior fit-outs.",
            deliverable: "Structural Completion Certificate",
            icon: "fa-solid fa-trowel-bricks",
            decisionTitle: "Superstructure Complete?",
            decisionDesc: "Initiate competitive bidding for interior fit-out contractors, guest room furniture, and kitchen machinery.",
            btnText: "Explore Procurement Stage",
            nextStep: 7,
            gate: 4
        },
        7: {
            title: "Source Interiors & Equipment",
            decideDesc: "Procure hospitality-grade furniture, commercial kitchen lines, guest amenities, laundry plants, and technology stack.",
            decideItems: ["Furniture, Fixtures & Equipment (FF&E)", "Commercial Kitchen & Laundry Machinery", "Property Management System (PMS) & Wi-Fi", "Operating Supplies & Linen (OS&E)"],
            outputTitle: "Procurement Inventory Ledger",
            outputDesc: "Itemized asset register with vendor warranties, delivery schedules, testing reports, and installation sign-offs.",
            deliverable: "Asset Register & Warranty Binder",
            icon: "fa-solid fa-boxes-stacked",
            decisionTitle: "Interiors Fitted Out?",
            decisionDesc: "Hire the General Manager, recruit operations team, and initiate commercial licensing and system training.",
            btnText: "Explore Pre-Opening Stage",
            nextStep: 8,
            gate: 5
        },
        8: {
            title: "Recruit, Train & Test",
            decideDesc: "Assemble hotel staff, configure online distribution channels, obtain final operating licenses, and conduct trial dry-runs.",
            decideItems: ["GM & Department HOD Recruitment", "Final Fire NOC & PCB Consent to Operate (CTO)", "PMS, Channel Manager & OTA Distribution", "Dry-Run Trial Stays & Snagging Audits"],
            outputTitle: "Operational Readiness Dossier",
            outputDesc: "Full set of operating licenses, trade permits, FSSAI certificates, and staff SOP sign-offs for commercial launch.",
            deliverable: "Commercial License Dossier & SOPs",
            icon: "fa-solid fa-id-card-clip",
            decisionTitle: "Ready for Guests?",
            decisionDesc: "Open the doors for commercial reservations and execute the first 100 days revenue and service stabilization plan.",
            btnText: "Explore First 100 Days",
            nextStep: 9,
            gate: 5
        },
        9: {
            title: "Drive Occupancy & Cash Flow",
            decideDesc: "Optimize pricing yield, protect online guest ratings, monitor operational cost ratios, and disburse state tourism subsidies.",
            decideItems: ["Daily ADR, RevPAR & Channel Yield Tuning", "Guest Review Score & Reputation Management", "Staff-to-Room Ratio & Operating Breakeven", "State Tourism Capex Subsidy Claim Filing"],
            outputTitle: "100-Day Performance Audit",
            outputDesc: "Comprehensive operational review analyzing actual vs projected financial performance and subsidy compliance.",
            deliverable: "Post-Opening Performance Audit",
            icon: "fa-solid fa-award",
            decisionTitle: "Asset Stabilized?",
            decisionDesc: "Scale your hospitality portfolio, refinance debt at stabilized rates, or explore brand expansion.",
            btnText: "Back to Step 01 (Idea)",
            nextStep: 1,
            gate: 6
        }
    };

    function switchJourneyStep(stepNum) {
        stepNum = parseInt(stepNum, 10) || 1;
        var data = journeyData[stepNum] || journeyData[1];

        // 1. Update Tabs
        journeyTabs.forEach(function(tab) {
            var tabStep = parseInt(tab.getAttribute("data-step"), 10);
            if (tabStep === stepNum) {
                tab.classList.add("active");
                tab.scrollIntoView({ behavior: "smooth", inline: "center", block: "nearest" });
            } else {
                tab.classList.remove("active");
            }
        });

        // 2. Update Progress Bar Fill
        if (progressFill) {
            var percent = Math.min(100, Math.round((stepNum / 9) * 100));
            progressFill.style.width = percent + "%";
        }

        // 3. Card 1 Update
        if (decideTitle) decideTitle.textContent = data.title;
        if (decideDesc) decideDesc.textContent = data.decideDesc;
        if (decideList) {
            decideList.innerHTML = data.decideItems.map(function(item) {
                return '<li>✔ ' + item + '</li>';
            }).join('');
        }

        // 4. Card 2 Update
        if (outputTitle) outputTitle.textContent = data.outputTitle;
        if (outputDesc) outputDesc.textContent = data.outputDesc;
        if (deliverableText) deliverableText.textContent = data.deliverable;
        if (deliverableIcon) deliverableIcon.className = data.icon;

        // 5. Card 3 Update
        if (decisionTitle) decisionTitle.textContent = data.decisionTitle;
        if (decisionDesc) decisionDesc.textContent = data.decisionDesc;
        if (nextBtnText) nextBtnText.textContent = data.btnText;
        if (nextBtn) nextBtn.setAttribute("data-next", data.nextStep);

        // 6. Highlight Corresponding Gate in Decision Timeline
        if (timelineGates && timelineGates.length) {
            timelineGates.forEach(function(gateItem) {
                var gNum = parseInt(gateItem.getAttribute("data-gate"), 10);
                if (gNum === data.gate) {
                    gateItem.classList.add("active-gate");
                } else {
                    gateItem.classList.remove("active-gate");
                }
            });
        }
    }

    journeyTabs.forEach(function(tab) {
        tab.addEventListener("click", function() {
            var stepNum = this.getAttribute("data-step");
            switchJourneyStep(stepNum);
        });
    });

    if (nextBtn) {
        nextBtn.addEventListener("click", function(e) {
            var nextStep = this.getAttribute("data-next");
            if (nextStep) {
                e.preventDefault();
                switchJourneyStep(nextStep);
                var tabsWrap = document.querySelector(".journey-tabs");
                if (tabsWrap) {
                    tabsWrap.scrollIntoView({ behavior: "smooth", block: "center" });
                }
            }
        });
    }
})();
</script>
                    
                    
@endsection                    
                    