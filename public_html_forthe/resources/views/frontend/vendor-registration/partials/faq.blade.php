<style>
    /*=========================================================
PART 2
PREMIUM FAQ CSS
=========================================================*/

:root{

--green:#0d3b2e;
--green-dark:#06271d;
--green-light:#15513d;

--gold:#c79a3d;
--gold-light:#e7c36a;

--text:#123126;
--text-light:#6e6e6e;

--bg:#fbf8f1;

--white:#ffffff;

--border:#eadfc7;

--transition:.45s cubic-bezier(.4,0,.2,1);

}

.premium-faq{

position:relative;

padding:20px 0;

overflow:hidden;

background:

linear-gradient(180deg,#fffefb 0%,#faf6ee 100%);

}


.premium-faq .container{

width:min(1180px,92%);

margin:auto;

position:relative;

z-index:5;

}


/*=========================
Background
=========================*/

.faq-bg-shape{

position:absolute;

border-radius:50%;

filter:blur(90px);

pointer-events:none;

}

.shape1{

width:320px;

height:320px;

background:rgba(199,154,61,.10);

left:-120px;

top:0;

}

.shape2{

width:280px;

height:280px;

background:rgba(13,59,46,.06);

right:-120px;

bottom:100px;

}


/*=========================
Heading
=========================*/

.faq-heading{

text-align:center;

margin-bottom:30px;

}

.faq-subtitle{

display:inline-flex;

align-items:center;

gap:16px;

font-size:13px;

font-weight:700;

letter-spacing:4px;

color:var(--gold);

text-transform:uppercase;

margin-bottom:22px;

}

.faq-subtitle .line{

width:80px;

height:1px;

background:linear-gradient(90deg,
transparent,
var(--gold),
transparent);

}

.faq-heading h2{

font-family:"Cormorant Garamond",serif;

font-size:42px;

line-height:1.05;

font-weight:700;

color:var(--green-dark);

margin-bottom:22px;

}

.faq-heading h2 span{

color:var(--gold);

position:relative;

}

.faq-heading h2 span::after{

content:"";

position:absolute;

left:0;

bottom:-10px;

width:100%;

height:4px;

background:linear-gradient(90deg,
transparent,
var(--gold),
transparent);

border-radius:50px;

}

.faq-heading p{

font-size:22px;

line-height:1.8;

color:#666;

max-width:1200px;

margin:auto;

}

.faq-heading strong{

color:var(--gold);

}


/*=========================
Wrapper
=========================*/

.faq-wrapper{

display:flex;

flex-direction:column;

gap:18px;

}


/*=========================
FAQ Item
=========================*/

.faq-item{

background:#fff;

border:1px solid var(--border);

border-radius:18px;

overflow:hidden;

box-shadow:

0 10px 35px rgba(0,0,0,.05);

transition:var(--transition);

}

.faq-item:hover{

transform:translateY(-4px);

box-shadow:

0 18px 45px rgba(0,0,0,.08);

}


/*=========================
Active Item
=========================*/

.faq-item.active{

border-color:#dcb867;

box-shadow:

0 20px 50px rgba(13,59,46,.12);

}


/*=========================
Question
=========================*/

.faq-question{

width:100%;

border:none;

background:#fff;

cursor:pointer;

display:flex;

align-items:center;

justify-content:space-between;

padding:0;

transition:.4s;

}

.faq-item.active .faq-question{

background:linear-gradient(90deg,
var(--green-dark),
var(--green));

}


/*=========================
Left
=========================*/

.faq-left{

display:flex;

align-items:center;

gap:26px;

padding:24px 28px;

flex:1;

}


/*=========================
Number
=========================*/

.faq-number{

width:58px;

height:58px;

border-radius:50%;

display:flex;

align-items:center;

justify-content:center;

font-size:21px;

font-weight:700;

font-family:"Cormorant Garamond",serif;

background:#fffdf8;

border:2px solid #e5d7b7;

color:var(--green-dark);

transition:.4s;

flex-shrink:0;

}

.faq-item.active .faq-number{

background:rgba(255,255,255,.08);

border:2px solid rgba(255,255,255,.35);

color:#fff;

}


/*=========================
Question Text
=========================*/

.faq-question h3{

font-size:24px;

font-weight:600;

color:var(--green-dark);

line-height:1.4;

transition:.4s;

margin:0;

}

.faq-item.active h3{

color:#fff;

}


/*=========================
Icon
=========================*/

.faq-icon{

width:56px;

height:56px;

margin-right:26px;

border-radius:50%;

display:flex;

align-items:center;

justify-content:center;

background:#fff;

border:2px solid #e5d7b7;

color:var(--gold);

font-size:18px;

transition:.4s;

flex-shrink:0;

}

.faq-item.active .faq-icon{

background:#fff;

color:var(--green-dark);

transform:rotate(180deg);

box-shadow:

0 8px 25px rgba(0,0,0,.18);

}

/*=========================================================
PART 3
FAQ ANSWER + PREMIUM EFFECT + RESPONSIVE
=========================================================*/


/*=========================
ANSWER
=========================*/

.faq-answer{

max-height:0;

overflow:hidden;

background:#fff;

transition:
max-height .55s ease,
padding .55s ease;

}

.faq-item.active .faq-answer{

max-height:450px;

}


/*=========================
ANSWER INNER
=========================*/

.faq-answer-inner{

display:flex;

align-items:flex-start;

gap:28px;

padding:35px 35px 40px;

border-top:1px solid #efe8d8;

}


/*=========================
ANSWER ICON
=========================*/

.answer-icon{

width:74px;

height:74px;

min-width:74px;

border-radius:50%;

display:flex;

align-items:center;

justify-content:center;

font-size:28px;

color:var(--gold);

background:linear-gradient(135deg,#fffdf8,#f8f1df);

border:2px solid #e7d3a3;

box-shadow:

0 12px 30px rgba(199,154,61,.18);

transition:.45s;

}

.faq-item:hover .answer-icon{

transform:rotate(12deg) scale(1.08);

}


/*=========================
ANSWER CONTENT
=========================*/

.answer-content{

flex:1;

}

.answer-content p{

font-size:19px;

line-height:1.9;

color:#5f5f5f;

margin:0;

}

.answer-content strong{

color:var(--green-dark);

font-weight:700;

}


/*=========================
HOVER EFFECT
=========================*/

.faq-item::before{

content:"";

position:absolute;

left:0;

top:0;

width:5px;

height:100%;

background:linear-gradient(180deg,

var(--gold),

#efcb76);

transform:scaleY(0);

transition:.4s;

transform-origin:top;

}

.faq-item{

position:relative;

}

.faq-item:hover::before{

transform:scaleY(1);

}


/*=========================
GLOW
=========================*/

.faq-item::after{

content:"";

position:absolute;

width:260px;

height:260px;

border-radius:50%;

background:

radial-gradient(circle,

rgba(199,154,61,.10),

transparent 70%);

top:-140px;

right:-120px;

opacity:0;

transition:.45s;

pointer-events:none;

}

.faq-item:hover::after{

opacity:1;

}


/*=========================
NUMBER ANIMATION
=========================*/

.faq-item:hover .faq-number{

transform:scale(1.08);

background:#fff;

color:var(--gold);

border-color:var(--gold);

}


/*=========================
ICON HOVER
=========================*/

.faq-item:hover .faq-icon{

transform:rotate(90deg) scale(1.08);

border-color:var(--gold);

box-shadow:

0 12px 30px rgba(199,154,61,.18);

}


/*=========================
SMOOTH SHADOW
=========================*/

.faq-item{

transition:

transform .4s,

box-shadow .4s,

border-color .4s;

}


/*=========================
RESPONSIVE
=========================*/

@media(max-width:991px){

.faq-heading h2{

font-size:54px;

}

.faq-question h3{

font-size:20px;

}

.answer-content p{

font-size:17px;

}

}


@media(max-width:768px){

.premium-faq{

padding:80px 0;

}

.faq-heading{

margin-bottom:45px;

}

.faq-heading h2{

font-size:40px;

line-height:1.15;

}

.faq-heading p{

font-size:16px;

}

.faq-left{

gap:15px;

padding:18px;

}

.faq-number{

width:48px;

height:48px;

font-size:18px;

}

.faq-question h3{

font-size:18px;

}

.faq-icon{

width:46px;

height:46px;

margin-right:18px;

font-size:15px;

}

.faq-answer-inner{

padding:25px 20px;

gap:18px;

}

.answer-icon{

width:58px;

height:58px;

min-width:58px;

font-size:22px;

}

.answer-content p{

font-size:15px;

line-height:1.8;

}

}


@media(max-width:480px){

.faq-heading h2{

font-size:34px;

}

.faq-subtitle{

font-size:11px;

letter-spacing:2px;

}

.faq-question h3{

font-size:16px;

}

.faq-left{

padding:16px;

}

.faq-icon{

margin-right:14px;

}

.answer-content p{

font-size:14px;

}

}
</style>


<section class="premium-faq">

    <div class="faq-bg-shape shape1"></div>
    <div class="faq-bg-shape shape2"></div>

    <div class="container">

        <!-- Heading -->

        <div class="faq-heading">

            <span class="faq-subtitle">

                <span class="line"></span>

                STRAIGHT ANSWERS

                <span class="line"></span>

            </span>

            <h2>
                The questions vendors
                <span>actually ask us.</span>
            </h2>

            <p>
                Clear answers. Real transparency.
                Everything you need to know before joining
                <strong>Insight by Harsh.</strong>
            </p>

        </div>

        <!-- FAQ LIST -->

        <div class="faq-wrapper">


            <!-- FAQ ITEM -->

            <div class="faq-item">

                <button class="faq-question">

                    <div class="faq-left">

                        <div class="faq-number">
                            01
                        </div>

                        <h3>
                            Is registration paid? Can I buy a higher position?
                        </h3>

                    </div>

                    <div class="faq-icon">
                        <i class="fa-solid fa-minus"></i>
                    </div>

                </button>

                <div class="faq-answer">

                    <div class="faq-answer-inner">

                        <div class="answer-icon">

                            <i class="fa-solid fa-award"></i>

                        </div>

                        <div class="answer-content">

                            <p>

                                <strong>No, registration is completely free.</strong>

                                You cannot buy a higher position.

                                Every vendor gets equal opportunity.

                                Visibility depends on profile quality,

                                owner feedback and relevance.

                            </p>

                        </div>

                    </div>

                </div>

            </div>



            <!-- FAQ 02 -->

            <div class="faq-item">

                <button class="faq-question">

                    <div class="faq-left">

                        <div class="faq-number">02</div>

                        <h3>
                            Will every vendor be listed?
                        </h3>

                    </div>

                    <div class="faq-icon">

                        <i class="fa-solid fa-plus"></i>

                    </div>

                </button>

                <div class="faq-answer">

                    <div class="faq-answer-inner">

                        <div class="answer-icon">

                            <i class="fa-solid fa-circle-check"></i>

                        </div>

                        <div class="answer-content">

                            <p>

                                We review every submission.

                                Vendors meeting our quality standards

                                are approved and published.

                            </p>

                        </div>

                    </div>

                </div>

            </div>



            <!-- FAQ 03 -->

            <div class="faq-item">

                <button class="faq-question">

                    <div class="faq-left">

                        <div class="faq-number">03</div>

                        <h3>

                            Will Insight guarantee me leads?

                        </h3>

                    </div>

                    <div class="faq-icon">

                        <i class="fa-solid fa-plus"></i>

                    </div>

                </button>

                <div class="faq-answer">

                    <div class="faq-answer-inner">

                        <div class="answer-icon">

                            <i class="fa-solid fa-chart-line"></i>

                        </div>

                        <div class="answer-content">

                            <p>

                                No.

                                We improve visibility and credibility,

                                but cannot guarantee enquiries or projects.

                            </p>

                        </div>

                    </div>

                </div>

            </div>



            <!-- FAQ 04 -->

            <div class="faq-item">

                <button class="faq-question">

                    <div class="faq-left">

                        <div class="faq-number">04</div>

                        <h3>

                            How will hotel owners actually see my profile?

                        </h3>

                    </div>

                    <div class="faq-icon">

                        <i class="fa-solid fa-plus"></i>

                    </div>

                </button>

                <div class="faq-answer">

                    <div class="faq-answer-inner">

                        <div class="answer-icon">

                            <i class="fa-solid fa-user-group"></i>

                        </div>

                        <div class="answer-content">

                            <p>

                                Profiles appear inside our marketplace,

                                search results and curated recommendations.

                            </p>

                        </div>

                    </div>

                </div>

            </div>



            <!-- FAQ 05 -->

            <div class="faq-item">

                <button class="faq-question">

                    <div class="faq-left">

                        <div class="faq-number">05</div>

                        <h3>

                            I'm strong but newer to hotels specifically.
                            Should I apply?

                        </h3>

                    </div>

                    <div class="faq-icon">

                        <i class="fa-solid fa-plus"></i>

                    </div>

                </button>

                <div class="faq-answer">

                    <div class="faq-answer-inner">

                        <div class="answer-icon">

                            <i class="fa-solid fa-lightbulb"></i>

                        </div>

                        <div class="answer-content">

                            <p>

                                Yes.

                                Strong experience from related sectors

                                is considered where relevant.

                            </p>

                        </div>

                    </div>

                </div>

            </div>



            <!-- FAQ 06 -->

            <div class="faq-item">

                <button class="faq-question">

                    <div class="faq-left">

                        <div class="faq-number">06</div>

                        <h3>

                            Can I apply in more than one category?

                        </h3>

                    </div>

                    <div class="faq-icon">

                        <i class="fa-solid fa-plus"></i>

                    </div>

                </button>

                <div class="faq-answer">

                    <div class="faq-answer-inner">

                        <div class="answer-icon">

                            <i class="fa-solid fa-layer-group"></i>

                        </div>

                        <div class="answer-content">

                            <p>

                                Yes.

                                Apply to every category where you have

                                genuine expertise.

                            </p>

                        </div>

                    </div>

                </div>

            </div>



        </div>

    </div>

</section>
<script>
document.addEventListener("DOMContentLoaded", function () {

    const faqItems = document.querySelectorAll(".faq-item");

    faqItems.forEach(item => {

        const btn = item.querySelector(".faq-question");

        btn.addEventListener("click", function () {

            const isActive = item.classList.contains("active");

            // Close all FAQs
            faqItems.forEach(faq => {

                faq.classList.remove("active");

                const icon = faq.querySelector(".faq-icon i");

                icon.classList.remove("fa-minus");
                icon.classList.add("fa-plus");

            });

            // Open only if it was closed
            if (!isActive) {

                item.classList.add("active");

                const icon = item.querySelector(".faq-icon i");

                icon.classList.remove("fa-plus");
                icon.classList.add("fa-minus");

            }

        });

    });

});
</script>
</script>