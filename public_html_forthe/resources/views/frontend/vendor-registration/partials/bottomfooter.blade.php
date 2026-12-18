<!-- =========================================
PREMIUM LUXURY CTA SECTION
PART 1 - HTML
========================================== -->
<style>
    /*==========================================================
PART 2
PREMIUM CTA SECTION CSS
==========================================================*/

:root{

    --green:#0b3428;
    --green-dark:#07241c;
    --green-light:#125340;

    --gold:#c89b3c;
    --gold-light:#efd18d;

    --white:#ffffff;

    --text:#edf4ef;
    --text-light:rgba(255,255,255,.82);

    --border:rgba(255,255,255,.10);

    --shadow:
    0 20px 60px rgba(0,0,0,.35);

    --transition:.45s cubic-bezier(.4,0,.2,1);

}


/*==========================
SECTION
==========================*/

.vendor-cta-section{

    position:relative;

    overflow:hidden;

    padding:30px 0 60px;

    background:
    radial-gradient(circle at top left,
    rgba(200,155,60,.12),
    transparent 42%),

    radial-gradient(circle at bottom right,
    rgba(255,255,255,.05),
    transparent 40%),

    linear-gradient(135deg,
    #0b3428,
    #06261d 55%,
    #041711);

}


/*==========================
CONTAINER
==========================*/

.vendor-cta-section .container{

    width:min(1180px,92%);

    margin:auto;

    position:relative;

    z-index:5;

    text-align:center;

}


/*==========================
BACKGROUND
==========================*/

.cta-bg{

    position:absolute;

    inset:0;

    overflow:hidden;

    pointer-events:none;

}

.grid-overlay{

    position:absolute;

    inset:0;

    opacity:.08;

    background-image:

    linear-gradient(rgba(255,255,255,.12) 1px,transparent 1px),

    linear-gradient(90deg,rgba(255,255,255,.12) 1px,transparent 1px);

    background-size:60px 60px;

}


/*==========================
BLOBS
==========================*/

.blob{

    position:absolute;

    border-radius:50%;

    filter:blur(100px);

    animation:blobFloat 12s infinite alternate;

}

.blob1{

    width:380px;

    height:380px;

    left:-120px;

    top:-100px;

    background:rgba(200,155,60,.18);

}

.blob2{

    width:420px;

    height:420px;

    right:-120px;

    bottom:-120px;

    background:rgba(255,255,255,.06);

}


/*==========================
GOLD LINES
==========================*/

.gold-line{

    position:absolute;

    width:2px;

    height:260px;

    background:

    linear-gradient(

    transparent,

    var(--gold),

    transparent);

    opacity:.18;

}

.gold-line1{

    left:10%;

    top:0;

}

.gold-line2{

    right:10%;

    bottom:0;

}


/*==========================
BADGE
==========================*/

.cta-badge{

    display:inline-flex;

    align-items:center;

    gap:16px;

    margin-bottom:28px;

    color:var(--gold);

    font-size:13px;

    letter-spacing:5px;

    font-weight:700;

    text-transform:uppercase;

}

.cta-badge span{

    width:70px;

    height:1px;

    background:

    linear-gradient(90deg,

    transparent,

    var(--gold),

    transparent);

}


/*==========================
TITLE
==========================*/

.cta-title{

    max-width:1280px;

    margin:auto;

    color:#fff;

    font-size:42px;

    line-height:1.15;

    font-family:"Cormorant Garamond",serif;

    font-weight:700;

}

.cta-title span{

    color:var(--gold);

}

.cta-title strong{

    display:block;

    color:#fff;

    font-weight:700;

}


/*==========================
TEXT
==========================*/

.cta-text{

    max-width:1250px;

    margin:35px auto 0;

    color:var(--text-light);

    font-size:22px;

    line-height:1.9;

}


/*==========================
STATS
==========================*/

.cta-stats{

    display:grid;

    grid-template-columns:repeat(3,1fr);

    gap:25px;

    margin-top:60px;

}

.stat-card{

    background:rgba(255,255,255,.05);

    backdrop-filter:blur(18px);

    border:1px solid rgba(255,255,255,.10);

    border-radius:24px;

    padding:35px;

    transition:var(--transition);

    box-shadow:var(--shadow);

}

.stat-card:hover{

    transform:translateY(-10px);

    border-color:rgba(200,155,60,.45);

}

.stat-card h3{

    font-size:46px;

    color:var(--gold);

    margin-bottom:12px;

    font-family:"Cormorant Garamond",serif;

}

.stat-card p{

    color:#fff;

    font-size:17px;

    letter-spacing:1px;

}


/*==========================
BUTTON WRAPPER
==========================*/

.cta-buttons{

    display:flex;

    justify-content:center;

    flex-wrap:wrap;

    gap:22px;

    margin-top:70px;

}


/*==========================================================
PART 3
BUTTONS + TRUST BOX + DISCLAIMER + ANIMATIONS + RESPONSIVE
==========================================================*/


/*==========================
BUTTON
==========================*/

.btn{

    position:relative;

    display:inline-flex;

    align-items:center;

    justify-content:center;

    gap:12px;

    min-width:250px;

    height:64px;

    padding:0 34px;

    overflow:hidden;

    border-radius:14px;

    text-decoration:none;

    text-transform:uppercase;

    letter-spacing:2px;

    font-size:13px;

    font-weight:700;

    transition:.45s;

    z-index:2;

}

.btn i{

    font-size:16px;

    transition:.4s;

}

.btn:hover i{

    transform:translateY(-2px) scale(1.1);

}


/*==========================
BUTTON BG
==========================*/

.btn-bg{

    position:absolute;

    inset:0;

    transform:scaleX(0);

    transform-origin:left;

    transition:.5s;

    z-index:-1;

}

.btn:hover .btn-bg{

    transform:scaleX(1);

}


/*==========================
GOLD BUTTON
==========================*/

.btn-gold{

    background:linear-gradient(135deg,#c89b3c,#f2d58d);

    color:#08261d;

    box-shadow:

    0 18px 45px rgba(200,155,60,.35);

}

.btn-gold .btn-bg{

    background:linear-gradient(135deg,#f6de9b,#c89b3c);

}

.btn-gold:hover{

    transform:translateY(-8px);

    box-shadow:

    0 25px 60px rgba(200,155,60,.45);

}


/*==========================
DARK BUTTON
==========================*/

.btn-dark{

    color:#fff;

    border:1px solid rgba(255,255,255,.18);

    background:rgba(255,255,255,.05);

    backdrop-filter:blur(18px);

}

.btn-dark .btn-bg{

    background:linear-gradient(135deg,#1a6c52,#0a3528);

}

.btn-dark:hover{

    border-color:var(--gold);

    transform:translateY(-8px);

}


/*==========================
OUTLINE BUTTON
==========================*/

.btn-outline{

    border:1px solid var(--gold);

    color:#fff;

    background:transparent;

}

.btn-outline .btn-bg{

    background:linear-gradient(135deg,#c89b3c,#b8892d);

}

.btn-outline:hover{

    color:#07241c;

    transform:translateY(-8px);

}


/*==========================
TRUST BOX
==========================*/

.trust-box{

    display:grid;

    grid-template-columns:repeat(4,1fr);

    gap:22px;

    margin-top:80px;

}

.trust-item{

    padding:24px;

    border-radius:18px;

    background:rgba(255,255,255,.05);

    border:1px solid rgba(255,255,255,.10);

    backdrop-filter:blur(20px);

    color:#fff;

    text-align:center;

    transition:.45s;

}

.trust-item i{

    display:block;

    font-size:34px;

    margin-bottom:18px;

    color:var(--gold);

}

.trust-item:hover{

    transform:translateY(-10px);

    border-color:rgba(200,155,60,.45);

    box-shadow:

    0 20px 50px rgba(0,0,0,.25);

}


/*==========================
DISCLAIMER
==========================*/

.vendor-disclaimer{

    background:#f8f4eb;

    padding:70px 0;

}

.disclaimer-card{

    display:flex;

    align-items:flex-start;

    gap:30px;

    max-width:1100px;

    margin:auto;

    padding:45px;

    background:#fff;

    border-radius:22px;

    border:1px solid #eadfc7;

    box-shadow:

    0 18px 45px rgba(0,0,0,.08);

}

.disclaimer-icon{

    width:82px;

    height:82px;

    min-width:82px;

    border-radius:50%;

    display:flex;

    align-items:center;

    justify-content:center;

    background:linear-gradient(135deg,#fff8e8,#f4ddb0);

    color:#b98a2d;

    font-size:34px;

}

.disclaimer-content h4{

    font-size:32px;

    margin-bottom:18px;

    color:#0b3428;

    font-family:"Cormorant Garamond",serif;

}

.disclaimer-content p{

    font-size:18px;

    line-height:2;

    color:#555;

}


/*==========================
HOVER SHINE
==========================*/

.btn::before{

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

    rgba(255,255,255,.45),

    transparent);

    transition:.8s;

}

.btn:hover::before{

    left:130%;

}


/*==========================
ANIMATION
==========================*/

@keyframes blobFloat{

    from{

        transform:translateY(0) scale(1);

    }

    to{

        transform:translateY(-40px) scale(1.12);

    }

}

@keyframes floating{

    0%{

        transform:translateY(0);

    }

    50%{

        transform:translateY(-10px);

    }

    100%{

        transform:translateY(0);

    }

}

.stat-card{

    animation:floating 6s ease-in-out infinite;

}

.stat-card:nth-child(2){

    animation-delay:.6s;

}

.stat-card:nth-child(3){

    animation-delay:1.2s;

}


/*==========================
RESPONSIVE
==========================*/

@media(max-width:991px){

.cta-title{

font-size:50px;

}

.cta-text{

font-size:18px;

}

.cta-stats{

grid-template-columns:1fr;

}

.trust-box{

grid-template-columns:repeat(2,1fr);

}

.disclaimer-card{

flex-direction:column;

text-align:center;

}

.disclaimer-icon{

margin:auto;

}

}

@media(max-width:768px){

.vendor-cta-section{

padding:90px 0;

}

.cta-title{

font-size:38px;

line-height:1.25;

}

.cta-text{

font-size:16px;

line-height:1.8;

}

.btn{

width:100%;

min-width:100%;

}

.cta-buttons{

flex-direction:column;

}

.trust-box{

grid-template-columns:1fr;

}

.disclaimer-card{

padding:28px;

}

.disclaimer-content h4{

font-size:26px;

}

.disclaimer-content p{

font-size:15px;

line-height:1.9;

}

}

@media(max-width:480px){

.cta-title{

font-size:32px;

}

.cta-badge{

font-size:11px;

letter-spacing:2px;

}

.cta-badge span{

width:35px;

}

.stat-card{

padding:28px;

}

.stat-card h3{

font-size:36px;

}

}

.btn{
    position:relative;
    overflow:hidden;
}

.ripple{
    position:absolute;
    border-radius:50%;
    transform:scale(0);
    background:rgba(255,255,255,.35);
    animation:ripple .7s linear;
    pointer-events:none;
}

@keyframes ripple{

    to{

        transform:scale(4);
        opacity:0;

    }

}
</style>
<section class="vendor-cta-section">

    <!-- Animated Background -->
    <div class="cta-bg">
        <span class="blob blob1"></span>
        <span class="blob blob2"></span>
        <span class="grid-overlay"></span>
        <span class="gold-line gold-line1"></span>
        <span class="gold-line gold-line2"></span>
    </div>

    <div class="container">

        <!-- Badge -->
        <div class="cta-badge">
            <span></span>
            JOIN THE NETWORK
            <span></span>
        </div>

        <!-- Main Heading -->
        <h2 class="cta-title">
            Let <span>verified work</span> put you
            in front of serious
            <strong>hotel owners.</strong>
        </h2>

        <!-- Subtitle -->
        <p class="cta-text">
            Register properly, tell the truth,
            and let your completed hospitality projects
            speak for themselves.
            <br>
            Hotel owners don't buy promises —
            they choose proven professionals.
        </p>

        <!-- Premium Stats -->
        <div class="cta-stats">

            <div class="stat-card">
                <h3>10K+</h3>
                <p>Verified Owners</p>
            </div>

            <div class="stat-card">
                <h3>500+</h3>
                <p>Hotel Projects</p>
            </div>

            <div class="stat-card">
                <h3>98%</h3>
                <p>Professional Profiles</p>
            </div>

        </div>

        <!-- Buttons -->
        <div class="cta-buttons">
<a href="#category-section" class="btn btn-gold">

    <span class="btn-bg"></span>

    <i class="fa-solid fa-layer-group"></i>

    Select My Category

</a>

          <a href="{{ asset('frontend/assets/Innsight_Master_Vendor_Workbook (1).xlsx') }}"
   class="workbook-btn"
   download>
    <i class="fa-solid fa-download"></i>
    DOWNLOAD MASTER WORKBOOK
</a>


<a href="#submit-profile" class="btn btn-outline">

    <span class="btn-bg"></span>

    <i class="fa-solid fa-paper-plane"></i>

    Submit Profile

</a>

        </div>

        <!-- Trust Box -->

        <div class="trust-box">

            <div class="trust-item">
                <i class="fa-solid fa-shield-check"></i>
                Trusted Review
            </div>

            <div class="trust-item">
                <i class="fa-solid fa-lock"></i>
                Secure Submission
            </div>

            <div class="trust-item">
                <i class="fa-solid fa-award"></i>
                Premium Visibility
            </div>

            <div class="trust-item">
                <i class="fa-solid fa-building"></i>
                Hospitality Network
            </div>

        </div>

    </div>

</section>

<!-- Bottom Information -->

<section class="vendor-disclaimer">

    <div class="container">

        <div class="disclaimer-card">

            <div class="disclaimer-icon">

                <i class="fa-solid fa-circle-info"></i>

            </div>

            <div class="disclaimer-content">

                <h4>
                    Transparency First
                </h4>

                <p>

                    Insight by Harsh is an owner-first hospitality
                    platform — not a broker or paid listing website.

                    Registration never guarantees projects,
                    rankings or recommendations.

                    Every vendor profile is reviewed on
                    quality, relevance and credibility.

                    Honest information builds long-term trust.

                </p>

            </div>

        </div>

    </div>

</section>

<script>
/*==========================================================
PART 4
PREMIUM CTA JAVASCRIPT
Counter + Reveal + Ripple + Parallax
==========================================================*/

document.addEventListener("DOMContentLoaded", () => {

    /*=================================
    Counter Animation
    =================================*/

    const counters = document.querySelectorAll(".stat-card h3");

    const counterObserver = new IntersectionObserver((entries)=>{

        entries.forEach(entry=>{

            if(!entry.isIntersecting) return;

            const counter = entry.target;

            const text = counter.innerText.trim();

            const number = parseInt(text.replace(/\D/g,""));

            const suffix = text.replace(/[0-9]/g,"");

            let current = 0;

            const increment = Math.max(1,Math.ceil(number/80));

            const updateCounter=()=>{

                current += increment;

                if(current >= number){

                    counter.innerHTML = number + suffix;

                }else{

                    counter.innerHTML = current + suffix;

                    requestAnimationFrame(updateCounter);

                }

            }

            updateCounter();

            counterObserver.unobserve(counter);

        });

    },{

        threshold:.5

    });

    counters.forEach(counter=>{

        counterObserver.observe(counter);

    });


    /*=================================
    Scroll Reveal
    =================================*/

    const revealItems = document.querySelectorAll(

        ".cta-badge,.cta-title,.cta-text,.stat-card,.btn,.trust-item,.disclaimer-card"

    );

    revealItems.forEach((el,index)=>{

        el.style.opacity="0";

        el.style.transform="translateY(60px)";

        el.style.transition=`all .8s cubic-bezier(.22,1,.36,1) ${index*0.08}s`;

    });

    const revealObserver=new IntersectionObserver((entries)=>{

        entries.forEach(entry=>{

            if(entry.isIntersecting){

                entry.target.style.opacity="1";

                entry.target.style.transform="translateY(0)";

                revealObserver.unobserve(entry.target);

            }

        });

    },{

        threshold:.15

    });

    revealItems.forEach(item=>{

        revealObserver.observe(item);

    });


    /*=================================
    Ripple Effect
    =================================*/

    document.querySelectorAll(".btn").forEach(btn=>{

        btn.addEventListener("click",function(e){

            const ripple=document.createElement("span");

            ripple.className="ripple";

            const rect=this.getBoundingClientRect();

            const size=Math.max(rect.width,rect.height);

            ripple.style.width=size+"px";

            ripple.style.height=size+"px";

            ripple.style.left=(e.clientX-rect.left-size/2)+"px";

            ripple.style.top=(e.clientY-rect.top-size/2)+"px";

            this.appendChild(ripple);

            setTimeout(()=>{

                ripple.remove();

            },700);

        });

    });


    /*=================================
    Mouse Parallax
    =================================*/

    const section=document.querySelector(".vendor-cta-section");

    const blob1=document.querySelector(".blob1");

    const blob2=document.querySelector(".blob2");

    section.addEventListener("mousemove",(e)=>{

        const x=e.clientX/window.innerWidth;

        const y=e.clientY/window.innerHeight;

        blob1.style.transform=`translate(${x*35}px,${y*35}px)`;

        blob2.style.transform=`translate(${-x*35}px,${-y*35}px)`;

    });


    /*=================================
    Button Hover Tilt
    =================================*/

    document.querySelectorAll(".btn").forEach(btn=>{

        btn.addEventListener("mousemove",(e)=>{

            const rect=btn.getBoundingClientRect();

            const x=e.clientX-rect.left;

            const y=e.clientY-rect.top;

            const rotateX=((y-rect.height/2)/8);

            const rotateY=((rect.width/2-x)/8);

            btn.style.transform=

            `perspective(700px)
             rotateX(${rotateX}deg)
             rotateY(${rotateY}deg)
             translateY(-6px)`;

        });

        btn.addEventListener("mouseleave",()=>{

            btn.style.transform="";

        });

    });


    /*=================================
    Smooth Floating
    =================================*/

    const cards=document.querySelectorAll(".stat-card,.trust-item");

    let direction=1;

    setInterval(()=>{

        cards.forEach((card,index)=>{

            card.style.transform=

            `translateY(${direction*(index%2===0?6:10)}px)`;

        });

        direction*=-1;

    },2500);

});
</script>