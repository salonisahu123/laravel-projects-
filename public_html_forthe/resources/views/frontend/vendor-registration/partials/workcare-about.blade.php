
<style>
    /*==========================================
        PART 2
Premium Luxury Questions Section CSS
==========================================*/

:root{

--gold:#d4af37;
--gold-light:#f3d77a;
--gold-dark:#9c7520;

--green:#021d19;
--green2:#082b23;
--green3:#10392d;

--white:#ffffff;
--text:#d9e5df;
--text2:#9eb5ab;

--border:rgba(212,175,55,.28);

--transition:.45s cubic-bezier(.2,.8,.2,1);

}


.owner-question-section{

position:relative;

overflow:hidden;

padding:20px 0;

background:
linear-gradient(135deg,#021d19 0%,#07241d 35%,#0b3328 100%);

}


.container{

width:min(1380px,92%);

margin:auto;

position:relative;

z-index:5;

}


/*==============================
Background
==============================*/

.question-bg{

position:absolute;

inset:0;

background:

radial-gradient(circle at 20% 15%,
rgba(212,175,55,.08),
transparent 28%),

radial-gradient(circle at 80% 15%,
rgba(212,175,55,.09),
transparent 26%),

radial-gradient(circle at 50% 80%,
rgba(212,175,55,.05),
transparent 32%);

pointer-events:none;

}


.question-bg::before{

content:"";

position:absolute;

inset:0;

background-image:

linear-gradient(rgba(255,255,255,.02) 1px,transparent 1px),

linear-gradient(90deg,rgba(255,255,255,.02) 1px,transparent 1px);

background-size:70px 70px;

opacity:.25;

}


/*==============================
Glow Circles
==============================*/

.gold-circle{

position:absolute;

border-radius:50%;

filter:blur(80px);

pointer-events:none;

}


.circle1{

width:280px;

height:280px;

background:rgba(212,175,55,.18);

left:-120px;

top:40px;

}


.circle2{

width:260px;

height:260px;

background:rgba(212,175,55,.12);

right:-100px;

top:100px;

}


.circle3{

width:320px;

height:320px;

background:rgba(212,175,55,.08);

bottom:-100px;

left:40%;

}


/*==============================
Heading
==============================*/

.question-heading{

text-align:center;

margin-bottom:30px;

max-width:980px;

margin-inline:auto;

}


.top-title{

display:inline-flex;

align-items:center;

gap:12px;

padding:12px 24px;

border:1px solid rgba(212,175,55,.35);

background:rgba(255,255,255,.04);

border-radius:60px;

font-size:13px;

letter-spacing:4px;

text-transform:uppercase;

color:var(--gold-light);

font-weight:700;

backdrop-filter:blur(18px);

margin-bottom:30px;

}


.top-title i{

font-size:14px;

color:var(--gold);

}


.question-heading h2{

font-family:'Cormorant Garamond',serif;

font-size:43px;

line-height:1.05;

font-weight:700;

color:#fff;

margin-bottom:28px;

letter-spacing:-1px;

}


.question-heading h2 span{

display:block;

background:linear-gradient(90deg,
#ffffff,
#ffe7a5,
#d4af37);

-webkit-background-clip:text;

-webkit-text-fill-color:transparent;

}


.gold-line{

width:180px;

height:3px;

margin:30px auto;

border-radius:30px;

background:linear-gradient(90deg,
transparent,
var(--gold),
transparent);

box-shadow:

0 0 18px rgba(212,175,55,.5);

}


.question-heading p{

font-size:20px;

line-height:1.9;

color:#fff !important;

max-width:1200px;

margin:auto;

}


/*==============================
Grid
==============================*/

.question-grid{

display:grid;

grid-template-columns:repeat(3,1fr);

gap:30px;

align-items:stretch;

}


/*==============================
Card
==============================*/

.question-card{

position:relative;

padding:38px;

border-radius:26px;

overflow:hidden;

background:

linear-gradient(180deg,
rgba(255,255,255,.06),
rgba(255,255,255,.02));

border:1px solid var(--border);

backdrop-filter:blur(20px);

transition:var(--transition);

min-height:290px;

display:flex;

flex-direction:column;

justify-content:flex-start;

}


.question-card::before{

content:"";

position:absolute;

left:0;

top:0;

width:100%;

height:4px;

background:

linear-gradient(90deg,
transparent,
var(--gold),
transparent);

transform:scaleX(0);

transition:.5s;

}


.question-card::after{

content:"";

position:absolute;

width:220px;

height:220px;

border-radius:50%;

background:

radial-gradient(circle,
rgba(212,175,55,.18),
transparent);

top:-130px;

right:-100px;

transition:.5s;

opacity:0;

}


.question-card:hover{

transform:translateY(-12px);

border-color:rgba(212,175,55,.75);

box-shadow:

0 25px 55px rgba(0,0,0,.45),

0 0 35px rgba(212,175,55,.18);

}


.question-card:hover::before{

transform:scaleX(1);

}


.question-card:hover::after{

opacity:1;

}

/*==========================================
        PART 3
Premium Card Design + Footer + Responsive
==========================================*/

/*==========================
CARD ICON
==========================*/

.card-icon{
    width:82px;
    height:82px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    background:linear-gradient(145deg,
    rgba(212,175,55,.18),
    rgba(255,255,255,.05));
    border:1px solid rgba(212,175,55,.45);
    color:var(--gold);
    font-size:30px;
    margin-bottom:28px;
    position:relative;
    overflow:hidden;
    transition:.45s;
}

.card-icon::before{
    content:"";
    position:absolute;
    inset:8px;
    border-radius:50%;
    border:1px solid rgba(255,255,255,.12);
}

.card-icon::after{
    content:"";
    position:absolute;
    width:160%;
    height:45px;
    background:rgba(255,255,255,.18);
    transform:rotate(-45deg);
    left:-170%;
    top:15px;
    transition:.8s;
}

.question-card:hover .card-icon{
    transform:rotate(8deg) scale(1.08);
    color:#fff;
    box-shadow:
    0 0 25px rgba(212,175,55,.55),
    inset 0 0 20px rgba(212,175,55,.20);
}

.question-card:hover .card-icon::after{
    left:170%;
}


/*==========================
CARD TAG
==========================*/

.card-tag{

display:inline-flex;

align-items:center;

gap:8px;

padding:10px 18px;

border-radius:50px;

width:max-content;

background:rgba(212,175,55,.12);

border:1px solid rgba(212,175,55,.30);

font-size:12px;

font-weight:700;

letter-spacing:2px;

text-transform:uppercase;

color:var(--gold-light);

margin-bottom:22px;

}

.card-tag::before{

content:"";

width:8px;

height:8px;

border-radius:50%;

background:var(--gold);

box-shadow:0 0 10px var(--gold);

}


/*==========================
CARD HEADING
==========================*/

.question-card h3{

font-size:23px;

line-height:1.8;

font-weight:500;

color:#fff;

margin:0;

transition:.4s;

}

.question-card:hover h3{

color:#fff;

}


/*==========================
BOTTOM LINE
==========================*/

.card-bottom{

margin-top:auto;

padding-top:30px;

}

.card-bottom span{

display:block;

width:70px;

height:4px;

border-radius:50px;

background:linear-gradient(90deg,
transparent,
var(--gold),
transparent);

transition:.4s;

}

.question-card:hover .card-bottom span{

width:120px;

}


/*==========================
SHINE EFFECT
==========================*/

.question-card .shine{

position:absolute;

top:0;

left:-130%;

width:60%;

height:100%;

background:

linear-gradient(90deg,
transparent,
rgba(255,255,255,.12),
transparent);

transform:skewX(-25deg);

pointer-events:none;

}

.question-card:hover .shine{

animation:shineMove 1s linear;

}

@keyframes shineMove{

100%{

left:180%;

}

}


/*==========================
FOOTER
==========================*/

.question-footer{

margin-top:70px;

display:flex;

justify-content:center;

}

.footer-box{

display:flex;

align-items:center;

gap:22px;

padding:24px 40px;

border-radius:80px;

background:

linear-gradient(180deg,
rgba(255,255,255,.06),
rgba(255,255,255,.02));

border:1px solid rgba(212,175,55,.30);

backdrop-filter:blur(20px);

flex-wrap:wrap;

justify-content:center;

}

.footer-box i{

font-size:28px;

color:var(--gold);

}

.footer-box span{

font-size:17px;

color:#fff;

font-weight:500;

}

.footer-box .dot{

width:8px;

height:8px;

border-radius:50%;

background:var(--gold);

box-shadow:0 0 12px var(--gold);

}


/*==========================
HOVER GLOW
==========================*/

.question-card:hover{

background:

linear-gradient(180deg,
rgba(255,255,255,.09),
rgba(255,255,255,.04));

}


/*==========================
RESPONSIVE
==========================*/

@media(max-width:1200px){

.question-grid{

grid-template-columns:repeat(2,1fr);

}

.question-heading h2{

font-size:58px;

}

}


@media(max-width:768px){

.owner-question-section{

padding:90px 0;

}

.question-grid{

grid-template-columns:1fr;

gap:22px;

}

.question-heading{

margin-bottom:55px;

}

.question-heading h2{

font-size:42px;

line-height:1.15;

}

.question-heading p{

font-size:17px;

line-height:1.8;

}

.question-card{

padding:28px;

min-height:auto;

}

.card-icon{

width:68px;

height:68px;

font-size:24px;

}

.question-card h3{

font-size:19px;

line-height:1.7;

}

.footer-box{

padding:20px;

border-radius:22px;

gap:15px;

}

.footer-box span{

font-size:15px;

text-align:center;

}

}

@media(max-width:480px){

.question-heading h2{

font-size:34px;

}

.top-title{

font-size:10px;

letter-spacing:2px;

padding:10px 16px;

}

.question-card{

border-radius:18px;

}

}
.show-card{
    opacity:1 !important;
    transform:translateY(0px) !important;
}

.mouse-light{
    position:absolute;
    width:220px;
    height:220px;
    border-radius:50%;
    background:radial-gradient(circle,
    rgba(212,175,55,.22),
    transparent 70%);
    transform:translate(-50%,-50%);
    pointer-events:none;
    opacity:0;
    transition:opacity .25s;
}

.question-card:hover .mouse-light{
    opacity:1;
}

.question-card{
    transform-style:preserve-3d;
    will-change:transform;
}
</style>
<section class="owner-question-section">

    <div class="question-bg"></div>
    <div class="gold-circle circle1"></div>
    <div class="gold-circle circle2"></div>
    <div class="gold-circle circle3"></div>

    <div class="container">

        <div class="question-heading">

            <span class="top-title">
                <i class="fa-solid fa-gem"></i>
                THE QUESTIONS OWNERS CARE ABOUT
            </span>

            <h2>
                We ask how you work —
                <span>not just what you've built.</span>
            </h2>

            <div class="gold-line"></div>

            <p>
                A short set of honest questions tells an owner more than any brochure.
                There are no wrong answers — only revealing ones.
                These appear in your profile and help owners understand how you think.
            </p>

        </div>



        <div class="question-grid">

            <!-- Card 1 -->

            <div class="question-card">

                <div class="card-icon">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>

                <span class="card-tag">
                    Integrity
                </span>

                <h3>
                    Tell us about a project that went wrong —
                    and what you actually did about it.
                </h3>

                <div class="card-bottom">
                    <span></span>
                </div>

            </div>



            <!-- Card 2 -->

            <div class="question-card">

                <div class="card-icon">
                    <i class="fa-regular fa-heart"></i>
                </div>

                <span class="card-tag">
                    Owner Empathy
                </span>

                <h3>
                    When an owner's budget can't meet their brief,
                    how do you handle that conversation?
                </h3>

                <div class="card-bottom">
                    <span></span>
                </div>

            </div>



            <!-- Card 3 -->

            <div class="question-card">

                <div class="card-icon">
                    <i class="fa-solid fa-comments"></i>
                </div>

                <span class="card-tag">
                    Communication
                </span>

                <h3>
                    How do you tell an owner bad news on cost or
                    timeline before it becomes a crisis?
                </h3>

                <div class="card-bottom">
                    <span></span>
                </div>

            </div>



            <!-- Card 4 -->

            <div class="question-card">

                <div class="card-icon">
                    <i class="fa-solid fa-lightbulb"></i>
                </div>

                <span class="card-tag">
                    Practical Thinking
                </span>

                <h3>
                    What mistake do first-time hotel owners most often
                    make at your stage of the project?
                </h3>

                <div class="card-bottom">
                    <span></span>
                </div>

            </div>



            <!-- Card 5 -->

            <div class="question-card">

                <div class="card-icon">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>

                <span class="card-tag">
                    Long-Term Thinking
                </span>

                <h3>
                    Do you stay involved after handover or opening?
                    In what way?
                </h3>

                <div class="card-bottom">
                    <span></span>
                </div>

            </div>



            <!-- Card 6 -->

            <div class="question-card">

                <div class="card-icon">
                    <i class="fa-solid fa-hotel"></i>
                </div>

                <span class="card-tag">
                    Hospitality Understanding
                </span>

                <h3>
                    What makes a hotel project genuinely different
                    from a home or office in your discipline?
                </h3>

                <div class="card-bottom">
                    <span></span>
                </div>

            </div>



            <!-- Card 7 -->

            <div class="question-card">

                <div class="card-icon">
                    <i class="fa-solid fa-handshake"></i>
                </div>

                <span class="card-tag">
                    Independence
                </span>

                <h3>
                    How are you paid — and do you earn any commission
                    from vendors or suppliers you recommend?
                </h3>

                <div class="card-bottom">
                    <span></span>
                </div>

            </div>



            <!-- Card 8 -->

            <div class="question-card">

                <div class="card-icon">
                    <i class="fa-regular fa-user"></i>
                </div>

                <span class="card-tag">
                    Owner First
                </span>

                <h3>
                    Have you ever advised an owner not to proceed,
                    or to spend less? Tell us about it.
                </h3>

                <div class="card-bottom">
                    <span></span>
                </div>

            </div>

        </div>



        <div class="question-footer">

            <div class="footer-box">

                <i class="fa-solid fa-shield-heart"></i>

                <span>
                    Honest answers.
                </span>

                <span class="dot"></span>

                <span>
                    Better decisions.
                </span>

                <span class="dot"></span>

                <span>
                    Stronger hospitality projects.
                </span>

            </div>

        </div>

    </div>

</section>

<!-- ==========================
PART 4
Premium JavaScript
========================== -->
<script>
document.addEventListener("DOMContentLoaded",()=>{

    /*==============================
    Scroll Reveal
    ==============================*/

    const cards=document.querySelectorAll(".question-card");

    const observer=new IntersectionObserver((entries)=>{

        entries.forEach((entry)=>{

            if(entry.isIntersecting){

                entry.target.classList.add("show-card");

            }

        });

    },{

        threshold:.15

    });

    cards.forEach((card,index)=>{

        card.style.opacity="0";

        card.style.transform="translateY(70px)";

        card.style.transition=
        "all .8s cubic-bezier(.22,1,.36,1) "+(index*.08)+"s";

        observer.observe(card);

    });




    /*==============================
    Mouse Glow
    ==============================*/

    cards.forEach(card=>{

        card.addEventListener("mousemove",(e)=>{

            const rect=card.getBoundingClientRect();

            const x=e.clientX-rect.left;

            const y=e.clientY-rect.top;

            card.style.setProperty("--mouse-x",x+"px");

            card.style.setProperty("--mouse-y",y+"px");

        });

    });




    /*==============================
    Floating Animation
    ==============================*/

    cards.forEach((card,index)=>{

        card.animate([

            {

                transform:"translateY(0px)"

            },

            {

                transform:"translateY(-10px)"

            },

            {

                transform:"translateY(0px)"

            }

        ],{

            duration:5000+(index*350),

            iterations:Infinity,

            easing:"ease-in-out"

        });

    });




    /*==============================
    Premium Tilt Effect
    ==============================*/

    cards.forEach(card=>{

        card.addEventListener("mousemove",(e)=>{

            const rect=card.getBoundingClientRect();

            const x=e.clientX-rect.left;

            const y=e.clientY-rect.top;

            const rotateY=((x-rect.width/2)/18);

            const rotateX=((rect.height/2-y)/18);

            card.style.transform=

            `perspective(1000px)
            rotateX(${rotateX}deg)
            rotateY(${rotateY}deg)
            translateY(-12px)
            scale(1.02)`;

        });

        card.addEventListener("mouseleave",()=>{

            card.style.transform="";

        });

    });




    /*==============================
    Mouse Light Effect
    ==============================*/

    cards.forEach(card=>{

        const glow=document.createElement("div");

        glow.className="mouse-light";

        card.appendChild(glow);

        card.addEventListener("mousemove",(e)=>{

            const rect=card.getBoundingClientRect();

            glow.style.left=(e.clientX-rect.left)+"px";

            glow.style.top=(e.clientY-rect.top)+"px";

        });

    });




    /*==============================
    Heading Fade Animation
    ==============================*/

    const heading=document.querySelector(".question-heading");

    if(heading){

        heading.animate([

            {

                opacity:0,

                transform:"translateY(40px)"

            },

            {

                opacity:1,

                transform:"translateY(0)"

            }

        ],{

            duration:1200,

            fill:"forwards",

            easing:"ease"

        });

    }

});




/*==============================
Reveal Class
==============================*/

const reveal=document.querySelectorAll(".question-card");

window.addEventListener("scroll",()=>{

    reveal.forEach(card=>{

        const top=card.getBoundingClientRect().top;

        if(top<window.innerHeight-80){

            card.classList.add("show-card");

        }

    });

});




/*==============================
Counter Animation
==============================*/

const footer=document.querySelector(".footer-box");

if(footer){

footer.animate([

{

opacity:.5,

transform:"scale(.97)"

},

{

opacity:1,

transform:"scale(1)"

}

],{

duration:1600,

iterations:Infinity,

direction:"alternate",

easing:"ease-in-out"

});

}
</script>