<!-- ========================================= -->
<!-- BUYER FORM - STEP 1 -->
<!-- ========================================= -->
<style>
/*=========================================================
BUYER STEP 1
Part 2A - Premium CSS
=========================================================*/

.buyer-step{

    position:relative;

    padding:90px 0;

    overflow:hidden;

    background:
    radial-gradient(circle at left top,
    rgba(205,172,96,.16),
    transparent 28%),

    radial-gradient(circle at right bottom,
    rgba(205,172,96,.13),
    transparent 28%),

    linear-gradient(
    90deg,

    #faf7f1 0%,

    #f5efe3 18%,

    #fcfaf6 38%,

    #f6f1e7 58%,

    #fcfaf7 80%,

    #f7f3ea 100%);

}

/*=====================================
Overlay
=====================================*/

.buyer-step::before{

    content:"";

    position:absolute;

    inset:0;

    background:

    repeating-linear-gradient(

        -45deg,

        transparent 0px,

        transparent 10px,

        rgba(0,0,0,.015) 10px,

        rgba(0,0,0,.015) 11px);

    pointer-events:none;

}

.buyer-container{

    width:min(980px,92%);

    margin:auto;

    position:relative;

    z-index:2;

}

/*=====================================
Header
=====================================*/

.buyer-header{

    max-width:520px;

    margin-bottom:34px;

}

.buyer-header h2{

    font-family:'Playfair Display',serif;

    font-size:60px;

    line-height:1.1;

    color:#12372f;

    margin:0;

    font-weight:700;

}

.buyer-header p{

    margin-top:18px;

    color:#5d655f;

    font-size:17px;

    line-height:1.8;

}

/*=====================================
Progress
=====================================*/

.buyer-progress{

    display:grid;

    grid-template-columns:repeat(4,1fr);

    gap:10px;

    margin:42px 0 28px;

}

.progress-item{

    height:5px;

    border-radius:30px;

    background:#e9e2d7;

    overflow:hidden;

    position:relative;

}

.progress-item.active{

    background:#143b33;

}

.progress-item.active::before{

    content:"";

    position:absolute;

    inset:0;

    background:

    linear-gradient(

        90deg,

        #0f332c,

        #24564b);

}

/*=====================================
Card
=====================================*/

.buyer-card{

    background:#fff;

    border-radius:24px;

    padding:34px;

    border:1px solid #e8e0d4;

    box-shadow:

    0 18px 40px rgba(0,0,0,.10),

    0 2px 6px rgba(0,0,0,.04);

}

/*=====================================
Card Heading
=====================================*/

.buyer-card-header{

    margin-bottom:28px;

}

.buyer-card-header h3{

    font-family:'Playfair Display',serif;

    font-size:46px;

    color:#15372f;

    margin:0;

}

.buyer-card-header p{

    margin-top:10px;

    color:#687169;

    font-size:16px;

}

/*=====================================
Fields
=====================================*/

.buyer-field{

    display:flex;

    flex-direction:column;

    margin-bottom:22px;

}

.buyer-field.full{

    width:100%;

}

.buyer-grid{

    display:grid;

    grid-template-columns:1fr 1fr;

    gap:18px;

}

.buyer-field label{

    font-size:13px;

    color:#17382f;

    font-weight:700;

    margin-bottom:10px;

}

.buyer-field label span{

    color:#8d908a;

    font-size:11px;

    font-weight:500;

}

/*=====================================
Input
=====================================*/

.buyer-field input,

.buyer-field select{

    width:100%;

    height:58px;

    padding:0 18px;

    border-radius:12px;

    border:1px solid #ddd3c3;

    background:#faf8f4;

    font-size:15px;

    color:#17362e;

    outline:none;

    transition:.3s;

    appearance:none;

}

.buyer-field select{

    cursor:pointer;

    background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='18' height='18' fill='%2317362e' viewBox='0 0 16 16'%3E%3Cpath d='M1.5 5l6.5 6 6.5-6' stroke='%2317362e' stroke-width='2' fill='none'/%3E%3C/svg%3E");

    background-repeat:no-repeat;

    background-position:right 16px center;

}

.buyer-field input:focus,

.buyer-field select:focus{

    border-color:#c79d4c;

    background:#fff;

    box-shadow:0 0 0 4px rgba(199,157,76,.10);

}

/*=====================================
Footer
=====================================*/

.buyer-footer{

    display:flex;

    align-items:center;

    justify-content:space-between;

    margin-top:36px;

}

.buyer-step-count{

    color:#7a7a73;

    font-size:15px;

}

.buyer-step-count strong{

    color:#17372f;

}

/*=====================================
Button
=====================================*/

.buyer-next-btn{

    border:none;

    background:#163a32;

    color:#fff;

    height:54px;

    padding:0 28px;

    border-radius:40px;

    font-size:16px;

    font-weight:700;

    display:inline-flex;

    align-items:center;

    gap:10px;

    cursor:pointer;

    transition:.35s;

}

.buyer-next-btn:hover{

    background:#0f2e28;

    box-shadow:

    0 15px 35px rgba(20,58,50,.25);

}

.buyer-next-btn i{

    transition:.3s;

}

.buyer-next-btn:hover i{

    transform:translateX(5px);

}

/*=========================================================
BUYER STEP 1
Part 2B - Responsive + Premium Effects
=========================================================*/


/*=========================================
Premium Card Hover
=========================================*/

.buyer-card{

    transition:

    transform .35s ease,

    box-shadow .35s ease;

}

.buyer-card:hover{

    transform:translateY(-4px);

    box-shadow:

    0 25px 60px rgba(0,0,0,.12),

    0 8px 18px rgba(0,0,0,.05);

}


/*=========================================
Input Hover
=========================================*/

.buyer-field input:hover,

.buyer-field select:hover{

    border-color:#caa35b;

    background:#fffdf8;

}


/*=========================================
Placeholder
=========================================*/

.buyer-field input::placeholder{

    color:#9b9b9b;

}


/*=========================================
Select Option
=========================================*/

.buyer-field select option{

    color:#17362e;

    background:#fff;

}


/*=========================================
Scrollbar
=========================================*/

.buyer-field select{

    scrollbar-width:thin;

}


/*=========================================
Desktop
=========================================*/

@media (max-width:1400px){

.buyer-container{

max-width:920px;

}

.buyer-header h2{

font-size:56px;

}

.buyer-card{

padding:32px;

}

}


/*=========================================
Laptop
=========================================*/

@media (max-width:1200px){

.buyer-container{

max-width:900px;

}

.buyer-header h2{

font-size:50px;

}

.buyer-card-header h3{

font-size:40px;

}

}


/*=========================================
Tablet Landscape
=========================================*/

@media (max-width:992px){

.buyer-step{

padding:70px 0;

}

.buyer-container{

width:94%;

}

.buyer-header{

max-width:100%;

}

.buyer-header h2{

font-size:46px;

}

.buyer-card{

padding:28px;

}

.buyer-card-header h3{

font-size:36px;

}

}


/*=========================================
Tablet Portrait
=========================================*/

@media (max-width:768px){

.buyer-step{

padding:60px 0;

}

.buyer-header{

text-align:center;

margin-bottom:25px;

}

.buyer-header h2{

font-size:40px;

}

.buyer-header p{

font-size:15px;

}

.buyer-progress{

margin:30px 0;

gap:8px;

}

.buyer-card{

padding:24px;

border-radius:20px;

}

.buyer-card-header{

text-align:center;

}

.buyer-card-header h3{

font-size:34px;

}

.buyer-grid{

grid-template-columns:1fr;

gap:16px;

}

.buyer-footer{

flex-direction:column;

align-items:stretch;

gap:20px;

}

.buyer-step-count{

text-align:center;

order:2;

}

.buyer-next-btn{

width:100%;

justify-content:center;

order:1;

}

}


/*=========================================
Mobile
=========================================*/

@media (max-width:576px){

.buyer-step{

padding:50px 0;

}

.buyer-container{

width:94%;

}

.buyer-header h2{

font-size:34px;

}

.buyer-header p{

font-size:14px;

line-height:1.7;

}

.buyer-progress{

gap:6px;

margin:25px 0;

}

.progress-item{

height:4px;

}

.buyer-card{

padding:20px;

border-radius:18px;

}

.buyer-card-header h3{

font-size:30px;

line-height:1.2;

}

.buyer-card-header p{

font-size:14px;

}

.buyer-field label{

font-size:12px;

}

.buyer-field input,

.buyer-field select{

height:52px;

font-size:14px;

padding:0 16px;

}

.buyer-next-btn{

height:50px;

font-size:15px;

}

}


/*=========================================
Small Mobile
=========================================*/

@media (max-width:400px){

.buyer-header h2{

font-size:30px;

}

.buyer-card-header h3{

font-size:26px;

}

.buyer-card{

padding:18px;

}

.buyer-next-btn{

height:48px;

font-size:14px;

}

}


/*=========================================
Animations
=========================================*/

@keyframes buyerFade{

0%{

opacity:0;

transform:translateY(40px);

}

100%{

opacity:1;

transform:translateY(0);

}

}

.buyer-step{

animation:buyerFade .7s ease;

}


/*=========================================
Reduce Motion
=========================================*/

@media (prefers-reduced-motion:reduce){

*{

animation:none!important;

transition:none!important;

scroll-behavior:auto!important;

}

}
</style>
<section class="buyer-step active" id="buyerStep1">

    <div class="buyer-container">

        <!-- ========================= -->
        <!-- Heading -->
        <!-- ========================= -->

        <div class="buyer-header">

            <h2>
                Looking to Buy
            </h2>

            <p>
                Tell us what you need. We'll match it against live assets and
                alert you when something fits — so you don't have to keep
                checking back.
            </p>

        </div>

        <!-- ========================= -->
        <!-- Progress -->
        <!-- ========================= -->

        <div class="buyer-progress">

            <div class="progress-item active"></div>

            <div class="progress-item"></div>

            <div class="progress-item"></div>

            <div class="progress-item"></div>

        </div>

        <!-- ========================= -->
        <!-- Card -->
        <!-- ========================= -->

        <div class="buyer-card">

            <div class="buyer-card-header">

                <h3>

                    What are you looking for?

                </h3>

                <p>

                    Pick the families you need —
                    you can refine later.

                </p>

            </div>

            <form id="buyerStepOneForm">

                <!-- ========================= -->
                <!-- Category -->
                <!-- ========================= -->

                <div class="buyer-field full">

                    <label>

                        Category families needed

                    </label>

                    <select
                        name="category_family"
                        id="category_family">

                        <option value="">

                            Any

                        </option>

                        <option>

                            Hotel Furniture

                        </option>

                        <option>

                            Restaurant Equipment

                        </option>

                        <option>

                            Kitchen Equipment

                        </option>

                        <option>

                            Laundry Equipment

                        </option>

                        <option>

                            Banquet Furniture

                        </option>

                        <option>

                            Spa & Wellness

                        </option>

                        <option>

                            HVAC

                        </option>

                        <option>

                            Electrical

                        </option>

                        <option>

                            Security System

                        </option>

                    </select>

                </div>

                <!-- ========================= -->
                <!-- Row -->
                <!-- ========================= -->

                <div class="buyer-grid">

                    <!-- Left -->

                    <div class="buyer-field">

                        <label>

                            Specific Item

                            <span>

                                (optional)

                            </span>

                        </label>

                        <input
                            type="text"
                            id="specific_item"
                            name="specific_item"
                            placeholder="e.g. DG set 250 kVA">

                    </div>

                    <!-- Right -->

                    <div class="buyer-field">

                        <label>

                            Preferred Condition

                        </label>

                        <select
                            name="condition"
                            id="condition">

                            <option>

                                Any

                            </option>

                            <option>

                                Brand New

                            </option>

                            <option>

                                Like New

                            </option>

                            <option>

                                Excellent

                            </option>

                            <option>

                                Good

                            </option>

                            <option>

                                Refurbished

                            </option>

                            <option>

                                Used

                            </option>

                        </select>

                    </div>

                </div>

                <!-- ========================= -->
                <!-- Footer -->
                <!-- ========================= -->

                <div class="buyer-footer">

                    <div class="buyer-step-count">

                        Step

                        <strong>

                            1

                        </strong>

                        of

                        <strong>

                            4

                        </strong>

                    </div>

                    <button
                        type="button"
                        class="buyer-next-btn"
                        id="buyerStep1Next">

                        Continue

                        <i class="fa-solid fa-arrow-right-long"></i>

                    </button>

                </div>

            </form>

        </div>

    </div>

</section>

<!-- ========================================= -->
<!-- BUYER FORM STEP 2 -->
<!-- ========================================= -->

<section class="buyer-step" id="buyerStep2" style="display:none;">

    <div class="buyer-container">

        <!-- Header -->

        <div class="buyer-header">

            <h2>

                Looking to Buy

            </h2>

            <p>

                Tell us what you need. We'll match it against live assets and
                alert you when something fits — so you don't have to keep
                checking back.

            </p>

        </div>

        <!-- Progress -->

        <div class="buyer-progress">

            <div class="progress-item completed"></div>

            <div class="progress-item active"></div>

            <div class="progress-item"></div>

            <div class="progress-item"></div>

        </div>

        <!-- Card -->

        <div class="buyer-card">

            <div class="buyer-card-header">

                <h3>

                    Your Project

                </h3>

                <p>

                    This powers smart matching —
                    we'll surface only relevant assets.

                </p>

            </div>

            <form id="buyerStepTwoForm">

                <!-- Row -->

                <div class="buyer-grid">

                    <!-- Project Type -->

                    <div class="buyer-field">

                        <label>

                            Project Type

                        </label>

                        <select
                            name="project_type"
                            id="project_type">

                            <option value="">

                                Select Project Type

                            </option>

                            <option>

                                Hotel

                            </option>

                            <option selected>

                                Resort

                            </option>

                            <option>

                                Restaurant

                            </option>

                            <option>

                                Banquet

                            </option>

                            <option>

                                Cafe

                            </option>

                            <option>

                                Club

                            </option>

                            <option>

                                Wellness Retreat

                            </option>

                        </select>

                    </div>

                    <!-- Size -->

                    <div class="buyer-field">

                        <label>

                            Size (Keys)

                        </label>

                        <select
                            name="project_size"
                            id="project_size">

                            <option>

                                Below 20

                            </option>

                            <option selected>

                                21 - 50

                            </option>

                            <option>

                                51 - 100

                            </option>

                            <option>

                                101 - 200

                            </option>

                            <option>

                                200+

                            </option>

                        </select>

                    </div>

                </div>

                <!-- Row -->

                <div class="buyer-grid">

                    <!-- State -->

                    <div class="buyer-field">

                        <label>

                            State

                        </label>

                        <select
                            name="state"
                            id="state">

                            <option selected>

                                Madhya Pradesh

                            </option>

                            <option>

                                Maharashtra

                            </option>

                            <option>

                                Rajasthan

                            </option>

                            <option>

                                Gujarat

                            </option>

                            <option>

                                Goa

                            </option>

                            <option>

                                Karnataka

                            </option>

                            <option>

                                Uttar Pradesh

                            </option>

                        </select>

                    </div>

                    <!-- City -->

                    <div class="buyer-field">

                        <label>

                            City / District

                        </label>

                        <input
                            type="text"
                            id="city"
                            name="city"
                            placeholder="Enter City / District">

                    </div>

                </div>

                <!-- Footer -->

                <div class="buyer-footer">

                    <button
                        type="button"
                        class="buyer-back-btn"
                        id="buyerStep2Back">

                        <i class="fa-solid fa-arrow-left"></i>

                        Back

                    </button>

                    <button
                        type="button"
                        class="buyer-next-btn"
                        id="buyerStep2Next">

                        Continue

                        <i class="fa-solid fa-arrow-right-long"></i>

                    </button>

                </div>

            </form>

        </div>

    </div>

</section>