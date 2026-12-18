
<style>
    
    /*====================================================
PART 2 - PREMIUM CARD GRID + DETAIL PANEL
====================================================*/
.submit-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 16px 34px;
    border-radius: 10px;
    text-decoration: none;
    border: 2px solid #173d30;
    color: #fff !important;
    font-weight: 700;
    transition: .35s;
}
/*==========================
EXPAND PANEL
==========================*/

.card-expand{
    display:none;
    position:relative;
    width:100%;
    margin-top:22px;
    padding:38px;
    background:#fffdfa;
    border:1px solid #dbc79e;
    border-radius:18px;
    box-shadow:0 20px 60px rgba(0,0,0,.08);
    animation:fadeExpand .45s ease;
}

.category-card.active{
    grid-column:1/-1;
}

.category-card.active .card-expand{
    display:block;
}

/*==========================
HEADER
==========================*/

.expand-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:20px;
}

.expand-title{
    margin:0;
    font-size:24px;
    font-family:'Playfair Display',serif;
    color:#153b2d;
    font-weight:500;
    line-height:1.2;
}

.expand-close{
    width:48px;
    height:48px;
    border:none;
    border-radius:50%;
    background:#fff;
    color:#000;
    cursor:pointer;
    font-size:20px;
    transition:.35s;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
}

.expand-close:hover{
    background:#153b2d;
    color:#fff;
    transform:rotate(90deg);
}

/*==========================
DIVIDER
==========================*/

.expand-divider{
    height:1px;
    background:#e5d7b8;
    margin:28px 0 34px;
}

/*==========================
GRID
==========================*/

.expand-grid{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:50px 120px;
    margin-bottom:40px;
}

.expand-box{
    text-align:center;
}

.expand-box small{
    display:block;
    margin-bottom:10px;
    color:#c18b2f;
    text-transform:uppercase;
    letter-spacing:3px;
    font-size:12px;
    font-weight:700;
}

.expand-box h5{
    margin:0;
    font-size:24px;
    color:#183f31;
    font-family:'Playfair Display',serif;
    font-weight:500;
}

/*==========================
FIELD TITLE
==========================*/

.field-title{
    text-align:center;
    margin:0 0 24px;
    color:#c18b2f;
    font-size:18px;
    letter-spacing:3px;
    font-weight:700;
    text-transform:uppercase;
}

/*==========================
TAGS
==========================*/

.expand-tags{
    display:flex;
    flex-wrap:wrap;
    gap:12px;
    margin-bottom:38px;
}

.expand-tags span{
    padding:12px 22px;
    border:1px solid #d9c39d;
    border-radius:8px;
    background:#fffaf2;
    color:#6e5a36;
    font-size:15px;
    transition:.35s;
}

.expand-tags span:hover{
    background:#153b2d;
    color:#fff;
    border-color:#153b2d;
}

/*==========================
BUTTONS
==========================*/

.expand-buttons{
    display:flex;
    gap:18px;
    align-items:center;
    flex-wrap:wrap;
}

.download-btn{
    display:inline-flex;
    align-items:center;
    gap:12px;
    padding:18px 34px;
    background:#163c2d;
    color:#fff;
    text-decoration:none;
    border-radius:8px;
    font-size:18px;
    font-weight:700;
    transition:.35s;
}

.download-btn:hover{
    background:#c18b2f;
    transform:translateY(-4px);
}



.submit-btn:hover{
    background:#163c2d;
    color:#fff;
}

/*==========================
ANIMATION
==========================*/

@keyframes fadeExpand{

    from{
        opacity:0;
        transform:translateY(25px);
    }

    to{
        opacity:1;
        transform:translateY(0);
    }

}

/*==========================
RESPONSIVE
==========================*/

/*==========================================
TABLET
==========================================*/

@media (max-width:991px){

.category-grid{
    grid-template-columns:1fr;
    gap:20px;
}

.category-card,
.category-card.active{
    grid-column:1/-1 !important;
    width:100%;
    max-width:100%;
}

.card-expand{
    width:100%;
    padding:24px;
}

.expand-grid{
    grid-template-columns:1fr;
    gap:18px;
}

.expand-header{
    flex-direction:column;
    align-items:flex-start;
    gap:15px;
}

.expand-close{
    position:absolute;
    right:18px;
    top:18px;
}

.expand-buttons{
    flex-direction:column;
    width:100%;
}

.download-btn,
.submit-btn{
    width:100%;
    justify-content:center;
}

}

@media (max-width:768px){

.category-grid{
    display:grid;
    grid-template-columns:1fr !important;
}

.category-card,
.category-card.active{
    grid-column:1/-1 !important;
    width:100%;
}

.card-top{
    display:flex;
    align-items:flex-start;
    gap:15px;
}

.card-info{
    flex:1;
    min-width:0;
}

.card-info h3{
    font-size:26px;
    line-height:1.3;
}

.card-info p{
    font-size:15px;
}

.card-plus{
    flex-shrink:0;
}

.card-expand{
    margin-top:18px;
    padding:20px;
}

.expand-grid{
    display:grid;
    grid-template-columns:1fr;
}

.expand-box{
    padding:18px;
}

.expand-box h5{
    font-size:18px;
}

.expand-content{
    padding:18px;
}

.expand-tags{
    gap:10px;
}

.expand-tags span{
    font-size:13px;
    padding:9px 14px;
}

}

@media (max-width:480px){

.category-card{
    padding:5px !important;
}

.card-top{
    flex-direction:row;
    align-items:flex-start;
}

.card-icon{
    width:60px;
    height:60px;
    font-size:22px;
    flex-shrink:0;
}

.card-info h3{
    font-size:22px;
}

.card-info p{
    font-size:14px;
}

.card-expand{
    padding:16px;
}

.expand-title,
.expand-heading h2{
    font-size:22px;
}

.expand-content h4{
    font-size:18px;
}

.expand-box{
    padding:16px;
}

.expand-buttons{
    gap:12px;
}

.download-btn,
.submit-btn{
    padding:14px;
    font-size:15px;
}

}
/*====================================================
GRID
====================================================*/

/*==========================================
PART 2A
EXPANDABLE CARD CSS
==========================================*/

.category-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:20px;
    align-items:start;
    transition:.4s;
}

/* Default */
.category-card{
    position:relative;
    overflow:hidden;
    transition:.45s ease;
}

/* By default hidden */
.card-expand{
    display:none;
}

/* Active card */
.category-card.active{
    grid-column:span 2;      /* 2 column width */
}
.category-card {
    position: relative;
    min-height: 150px;
    padding: 24px 24px 22px 22px !important;
    border-radius: 10px;
    background: rgba(255, 255, 255, .72);
    border: 1px solid rgba(22, 60, 45, .15);
    border-top: 4px solid #163c2d;
    box-shadow: 0 16px 40px rgba(22, 60, 45, .10);
    transition: .35s ease;
    overflow: hidden;
}

/* Show content */
.category-card.active .card-expand{
    display:block;
    animation:fadeIn .35s ease;
}

@keyframes fadeIn{
    from{
        opacity:0;
        transform:translateY(10px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

/*==========================
INFO GRID
==========================*/

.expand-grid{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:20px;
    margin-bottom:35px;
}

.expand-box{
    background:#faf8f3;
    border:1px solid #eadcc2;
    border-radius:14px;
    padding:22px;
    transition:.35s;
}

.expand-box:hover{
    transform:translateY(-5px);
    box-shadow:0 15px 35px rgba(0,0,0,.08);
    border-color:#b88b2c;
}

.expand-box small{
    display:block;
    margin-bottom:10px;
    color:#b88b2c;
    font-size:11px;
    font-weight:800;
    letter-spacing:2px;
    text-transform:uppercase;
}

.expand-box h5{
    margin:0;
    color:#173d30;
    font-size:18px;
    line-height:1.5;
    font-weight:700;
}

/*==========================
FIELD TITLE
==========================*/

.field-title{
    margin:0 0 18px;
    color:#173d30;
    font-size:24px;
    font-family:'Playfair Display',serif;
}

/*==========================
FIELD TAGS
==========================*/

.expand-tags{
    display:flex;
    flex-wrap:wrap;
    gap:12px;
    margin-bottom:35px;
}

.expand-tags span{
    padding:11px 18px;
    border-radius:40px;
    background:#f7f2e8;
    border:1px solid #e5d6b8;
    color:#735d2c;
    font-size:13px;
    font-weight:600;
    transition:.35s;
}

.expand-tags span:hover{
    background:#173d30;
    border-color:#173d30;
    color:#fff;
    transform:translateY(-3px);
}

/*==========================
DESCRIPTION
==========================*/

.expand-content{
    background:#fcfaf6;
    border:1px solid #eadfc8;
    border-left:5px solid #b88b2c;
    border-radius:14px;
    padding:24px;
    margin-bottom:30px;
}

.expand-content h4{
    margin:0 0 14px;
    color:#173d30;
    font-size:22px;
    font-family:'Playfair Display',serif;
}

.expand-content p{
    margin:0;
    color:#555;
    line-height:1.9;
    font-size:15px;
}
/*==========================================
PART 2C
BUTTONS + ANIMATION + RESPONSIVE
==========================================*/

/*==========================
BUTTONS
==========================*/

.expand-buttons{
    display:flex;
    align-items:center;
    gap:18px;
    flex-wrap:wrap;
}

.download-btn{
    display:inline-flex;
    align-items:center;
    gap:10px;
    background:#173d30;
    color:#fff;
    padding:16px 34px;
    border-radius:10px;
    text-decoration:none;
    font-weight:700;
    transition:.35s;
    border:2px solid #173d30;
}

.download-btn:hover{
    background:#b88b2c;
    border-color:#b88b2c;
    transform:translateY(-4px);
    box-shadow:0 15px 35px rgba(183,138,45,.35);
}

.submit-btn{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    padding:16px 34px;
    border-radius:10px;
    text-decoration:none;
    border:2px solid #173d30;
    color:#173d30;
    font-weight:700;
    transition:.35s;
}

.submit-btn:hover{
    background:#173d30;
    color:#fff;
    transform:translateY(-4px);
}

/*==========================
ANIMATION
==========================*/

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

.category-card.active .expand-heading,
.category-card.active .expand-grid,
.category-card.active .field-title,
.category-card.active .expand-tags,
.category-card.active .expand-content,
.category-card.active .expand-buttons{

    animation:fadeUp .6s ease both;

}

.category-card.active .expand-grid{
    animation-delay:.08s;
}

.category-card.active .expand-tags{
    animation-delay:.15s;
}

.category-card.active .expand-content{
    animation-delay:.22s;
}

.category-card.active .expand-buttons{
    animation-delay:.30s;
}

/*==========================
RESPONSIVE
==========================*/

@media(max-width:1200px){

    .category-grid{

        grid-template-columns:repeat(2,1fr);

    }

}

@media(max-width:768px){

    .category-grid{

        grid-template-columns:1fr;

    }

    .card-top{

        padding:18px;

    }

    .card-info h3{

        font-size:22px;

    }

    .expand-heading h2{

        font-size:28px;

    }

    .expand-grid{

        grid-template-columns:1fr;

    }

    .expand-buttons{

        flex-direction:column;

    }

    .download-btn,
    .submit-btn{

        width:100%;
        justify-content:center;

    }

}

@media (max-width: 575px) {
    .vendor-category-section {
        padding: 5px 6px !important;
    }
}

@media(max-width:480px){

    .card-top{

        flex-direction:column;

        align-items:flex-start;

    }
    

    .card-icon{

        width:55px;
        height:55px;
        font-size:20px;

    }

    .card-plus{

        position:absolute;
        top:18px;
        right:18px;

    }

    .expand-heading h2{

        font-size:24px;

    }

    .expand-box{

        padding:18px;

    }

    .expand-content{

        padding:18px;

    }

}

/*====================================================
RESPONSIVE
====================================================*/

@media(max-width:1200px){

.category-grid{

grid-template-columns:repeat(2,1fr);

}

}

@media(max-width:768px){

.category-grid{

grid-template-columns:1fr;

}

.detail-grid{

grid-template-columns:1fr;

}

.detail-buttons{

flex-direction:column;

}

.download-btn,
.submit-btn{

width:100%;
text-align:center;

}

}



/**/

/*====================================================
MOBILE + TABLET FIX
====================================================*/

@media (max-width:991px){

    .vendor-category-section{
        padding:20px 12px !important;
    }

    .category-grid{
        grid-template-columns:1fr !important;
        gap:16px;
    }

    .category-card,
    .category-card.active{
        grid-column:1/-1 !important;
        width:100%;
        max-width:100%;
        padding:18px !important;
        min-height:auto;
    }

    .card-top{
        display:flex;
        align-items:center;
        gap:15px;
    }

    .card-icon{
        width:60px;
        height:60px;
        min-width:60px;
        font-size:22px;
    }

    .card-info{
        flex:1;
        min-width:0;
    }

    .card-info h3{
        font-size:22px;
        line-height:1.3;
        margin-bottom:6px;
    }

    .card-info p{
        font-size:14px;
        line-height:1.6;
    }

    .card-plus{
        position:static;
        margin-left:auto;
        flex-shrink:0;
    }

    .card-expand{
        margin-top:18px;
        padding:18px;
        border-radius:12px;
    }

    .expand-heading h2,
    .expand-title{
        font-size:24px;
        line-height:1.3;
    }

    .expand-grid{
        grid-template-columns:1fr;
        gap:14px;
        margin-bottom:20px;
    }

    .expand-box{
        padding:16px;
    }

    .expand-box h5{
        font-size:16px;
    }

    .field-title{
        font-size:18px;
        margin-bottom:14px;
    }

    .expand-tags{
        gap:8px;
        margin-bottom:20px;
    }

    .expand-tags span{
        padding:8px 12px;
        font-size:12px;
    }

    .expand-content{
        padding:16px;
        margin-bottom:20px;
    }

    .expand-content h4{
        font-size:18px;
    }

    .expand-content p{
        font-size:14px;
        line-height:1.7;
    }

    .expand-buttons{
        flex-direction:column;
        gap:12px;
    }

    .download-btn,
    .submit-btn{
        width:100%;
        padding:14px;
        justify-content:center;
        font-size:15px;
    }

}


@media (max-width:480px){

    .vendor-category-section{
        padding:15px 8px !important;
    }

    .category-grid{
        gap:12px;
    }

    .category-card,
    .category-card.active{
        padding:15px !important;
        border-radius:10px;
    }

    .card-top{
        flex-direction:row;
        align-items:center;
        gap:12px;
    }

    .card-icon{
        width:52px;
        height:52px;
        min-width:52px;
        font-size:18px;
    }

    .card-info h3{
        font-size:19px;
    }

    .card-info p{
        font-size:13px;
    }

    .card-expand{
        padding:14px;
    }

    .expand-heading h2,
    .expand-title{
        font-size:20px;
    }

    .expand-box{
        padding:14px;
    }

    .expand-content{
        padding:14px;
    }

    .download-btn,
    .submit-btn{
        padding:12px;
        font-size:14px;
    }

}


/**/

/* Laptop */
@media (max-width:1200px){
    .container{
        max-width:100% !important;
        width:100% !important;
        padding:0 22px !important;
        margin:0 auto !important;
    }
}

/* Tablet */
@media (max-width:991px){
    .container{
        max-width:100% !important;
        width:100% !important;
        padding:0 18px !important;
        margin:0 auto !important;
    }
}

/* Mobile */
@media (max-width:768px){
    .container{
        max-width:100% !important;
        width:100% !important;
        padding:0 5px !important;
        margin:0 auto !important;
    }
}

/* Small Mobile */
@media (max-width:480px){
    .container{
        max-width:100% !important;
        width:100% !important;
        padding:0 0px !important;
        margin:0 auto !important;
    }
}
</style>

<section class="vendor-category-section">

<div class="container">

    <!--========================
        CATEGORY TABS
    =========================-->

<!--==========================================
PART 1
TABS + GRID START + CARD 1 TO CARD 6
===========================================-->

<section class="vendor-category-section" id="category-section">

<div class="container">

    <!--=========================
    CATEGORY TABS
    ==========================-->

   <div class="category-tabs">

    <button class="cat-tab active" data-tab="all">All</button>

    <button class="cat-tab" data-tab="legal">A • Pre-Land & Legal</button>

    <button class="cat-tab" data-tab="planning">B • Feasibility & Planning</button>

    <button class="cat-tab" data-tab="design">C • Design & Technical</button>

    <button class="cat-tab" data-tab="approval">D • Approval & Compliance</button>

    <button class="cat-tab" data-tab="execution">E • Construction & Execution</button>

    <button class="cat-tab" data-tab="procurement">F • Interior, FF&E & Procurement</button>

    <button class="cat-tab" data-tab="marketing">G • Technology & Marketing</button>

    <button class="cat-tab" data-tab="operations">H • Pre-opening & Operations</button>

</div>
 


    <!--=========================
    GRID START
    ==========================-->

    <div class="category-grid" id="cardGrid">




<!--==================================
CARD 1
===================================-->

<div class="category-card" data-category="legal">

<div class="card-top">

<div class="card-icon">
<i class="fa-solid fa-scale-balanced"></i>
</div>

<div class="card-info">

<h3>Land Due Diligence Expert</h3>

<p>
Verify title, zoning and overlays before any payment on land.
</p>

<div class="card-badges">
<span>Specialist</span>
<span>~25 min</span>
<span>36 Fields</span>
</div>

</div>

<div class="card-plus">
<i class="fa-solid fa-plus"></i>
</div>

</div>

<div class="card-expand">

    <!-- Header -->
    <div class="expand-header">

        <h2 class="expand-title">
            Land Due Diligence Expert
        </h2>

        <button class="expand-close">
            <i class="fa-solid fa-xmark"></i>
        </button>

    </div>

    <div class="expand-divider"></div>

    <!-- Details -->
    <div class="expand-grid">

        <div class="expand-box">
            <small>WHO SHOULD APPLY</small>
            <h5>Landowners</h5>
        </div>

        <div class="expand-box">
            <small>TYPICAL PROJECTS</small>
            <h5>Land Purchase</h5>
        </div>

        <div class="expand-box">
            <small>EXPERIENCE LEVEL</small>
            <h5>Specialist</h5>
        </div>

        <div class="expand-box">
            <small>DOCUMENTS NEEDED</small>
            <h5>Sample Report</h5>
        </div>

    </div>

    <h4 class="field-title">
        CATEGORY SPECIFIC FIELDS (BEYOND UNIVERSAL)
    </h4>

    <div class="expand-tags">

        <span>Land Review</span>
        <span>Title Search</span>
        <span>ESZ</span>
        <span>Land Conversion</span>
        <span>States</span>

    </div>

    <div class="expand-buttons">

<a href="{{ asset('frontend/assets/Innsight_Vendor_Form_land.xlsx') }}"
   class="download-btn"
   download>
    <i class="fa-solid fa-download"></i>
  DOWNLOAD LAND DUE DILIGENCE EXPERT FORM
</a>
 <a href="#submit-profile" class="submit-btn">
    <i class="fa-solid fa-paper-plane"></i>
    SUBMIT REGISTRATION
</a>
    </div>

</div>

</div>





<!--==================================
CARD 2
===================================-->

<div class="category-card" data-category="legal">

<div class="card-top">

<div class="card-icon">
<i class="fa-solid fa-gavel"></i>
</div>

<div class="card-info">

<h3>Legal / Title Advisor</h3>

<p>
Independent legal review on title,
ownership and agreements.
</p>

<div class="card-badges">
<span>Senior</span>
<span>~25 min</span>
<span>36 Fields</span>
</div>

</div>

<div class="card-plus">
<i class="fa-solid fa-plus"></i>
</div>

</div>

<div class="card-expand">

    <div class="expand-header">

        <h2 class="expand-title">
            Legal / Title Advisor
        </h2>

        <button class="expand-close">
            <i class="fa-solid fa-xmark"></i>
        </button>

    </div>

    <div class="expand-divider"></div>

    <div class="expand-grid">

        <div class="expand-box">
            <small>WHO SHOULD APPLY</small>
            <h5>
                Owners structuring purchase,
                lease or operator deals.
            </h5>
        </div>

        <div class="expand-box">
            <small>TYPICAL PROJECTS</small>
            <h5>
                HMA, Lease & Purchase Structuring
            </h5>
        </div>

        <div class="expand-box">
            <small>EXPERIENCE LEVEL</small>
            <h5>Senior</h5>
        </div>

        <div class="expand-box">
            <small>DOCUMENTS NEEDED</small>
            <h5>Bar Credential</h5>
        </div>

    </div>

    <h4 class="field-title">
        CATEGORY SPECIFIC FIELDS (BEYOND UNIVERSAL)
    </h4>

    <div class="expand-tags">

        <span>Qualification / Bar No. *</span>

        <span>Hospitality Agreements Reviewed *</span>

        <span>HMA / Franchise Contract Experience *</span>

        <span>Land Transactions Handled *</span>

        <span>Jurisdictions Covered *</span>

        <span>Litigation Experience</span>

    </div>

    <div class="expand-buttons">

      <a href="{{ asset('frontend/assets/Innsight_Vendor_Form_legal (1)') }}"
   class="download-btn"
   download>
    <i class="fa-solid fa-download"></i>
DOWNLOAD LEGAL / TITLE ADVISOR FORM
</a>
 <a href="#submit-profile" class="submit-btn">
    <i class="fa-solid fa-paper-plane"></i>
    SUBMIT REGISTRATION
</a>

    </div>

</div>

</div>





<!--==================================
CARD 3
===================================-->

<div class="category-card" data-category="planning">

<div class="card-top">

<div class="card-icon">
<i class="fa-solid fa-building"></i>
</div>

<div class="card-info">

<h3>Hotel Project Consultant</h3>

<p>
Complete project planning from
concept to hotel opening.
</p>

<div class="card-badges">
<span>Senior</span>
<span>~30 min</span>
<span>42 Fields</span>
</div>

</div>

<div class="card-plus">
<i class="fa-solid fa-plus"></i>
</div>

</div>

<div class="card-expand">

    <div class="expand-header">

        <h2 class="expand-title">
            Hotel Project Consultant
        </h2>

        <button class="expand-close">
            <i class="fa-solid fa-xmark"></i>
        </button>

    </div>

    <div class="expand-divider"></div>

    <div class="expand-grid">

        <div class="expand-box">
            <small>WHO SHOULD APPLY</small>
            <h5>
                First-time developers and
                multi-property owners.
            </h5>
        </div>

        <div class="expand-box">
            <small>TYPICAL PROJECTS</small>
            <h5>
                Concept-to-opening
                project steering
            </h5>
        </div>

        <div class="expand-box">
            <small>EXPERIENCE LEVEL</small>
            <h5>Senior</h5>
        </div>

        <div class="expand-box">
            <small>DOCUMENTS NEEDED</small>
            <h5>Owner References</h5>
        </div>

    </div>

    <h4 class="field-title">
        CATEGORY SPECIFIC FIELDS (BEYOND UNIVERSAL)
    </h4>

    <div class="expand-tags">

        <span>Hotels Planned *</span>

        <span>Hotels Opened (End-to-End) *</span>

        <span>Feasibility Studies Completed *</span>

        <span>Brand / Operator Selection Experience *</span>

        <span>Capex Range Handled *</span>

        <span>Owner References (Contactable) *</span>

    </div>

    <div class="expand-buttons">

    <a href="{{ asset('frontend/assets/Innsight_Vendor_Form_hpc.xlsx') }}"
       class="download-btn"
       download>
        <i class="fa-solid fa-download"></i>
        DOWNLOAD HOTEL PROJECT CONSULTANT FORM
    </a>

    <a href="#submit-profile" class="submit-btn">
        <i class="fa-solid fa-paper-plane"></i>
        HOW TO SUBMIT
    </a>

    </div>

</div>

</div>





<!--==================================
CARD 4
===================================-->

<div class="category-card" data-category="planning">

<div class="card-top">

<div class="card-icon">
<i class="fa-solid fa-chart-column"></i>
</div>

<div class="card-info">

<h3>Feasibility Consultant</h3>

<p>
Independent demand,
competition and viability study.
</p>

<div class="card-badges">
<span>Specialist</span>
<span>~25 min</span>
<span>36 Fields</span>
</div>

</div>

<div class="card-plus">
<i class="fa-solid fa-plus"></i>
</div>

</div>

<div class="card-expand">

    <div class="expand-header">

        <h2 class="expand-title">
            Feasibility Consultant
        </h2>

        <button class="expand-close">
            <i class="fa-solid fa-xmark"></i>
        </button>

    </div>

    <div class="expand-divider"></div>

    <div class="expand-grid">

        <div class="expand-box">
            <small>WHO SHOULD APPLY</small>
            <h5>
                Owners testing whether
                to proceed.
            </h5>
        </div>

        <div class="expand-box">
            <small>TYPICAL PROJECTS</small>
            <h5>
                Demand &amp; Viability
                Studies
            </h5>
        </div>

        <div class="expand-box">
            <small>EXPERIENCE LEVEL</small>
            <h5>Specialist</h5>
        </div>

        <div class="expand-box">
            <small>DOCUMENTS NEEDED</small>
            <h5>Sample Study (Redacted)</h5>
        </div>

    </div>

    <h4 class="field-title">
        CATEGORY SPECIFIC FIELDS (BEYOND UNIVERSAL)
    </h4>

    <div class="expand-tags">

        <span>Hospitality-Specific Studies *</span>

        <span>Primary Research Capability *</span>

        <span>Proceed / Pivot / Stop Verdicts Given *</span>

        <span>Bankable DPR Experience</span>

        <span>Sample Study (Redacted)</span>

        <span>Markets / States Studied</span>

    </div>

    <div class="expand-buttons">

   <a href="{{ asset('frontend/assets/Innsight_Vendor_Form_feas.xlsx') }}"
       class="download-btn"
       download>
        <i class="fa-solid fa-download"></i>
        DOWNLOAD INTERIOR DESIGNER FORM
    </a>

    <a href="#submit-profile" class="submit-btn">
        <i class="fa-solid fa-paper-plane"></i>
        HOW TO SUBMIT
    </a>

    </div>

</div>

</div>





<!--==================================
CARD 5
===================================-->

<div class="category-card" data-category="planning">

<div class="card-top">

<div class="card-icon">
<i class="fa-solid fa-handshake"></i>
</div>

<div class="card-info">

<h3>Brand / Operator Consultant</h3>

<p>
Owner-side help to evaluate
hotel brands and operators.
</p>

<div class="card-badges">
<span>Senior</span>
<span>~25 min</span>
<span>35 Fields</span>
</div>

</div>

<div class="card-plus">
<i class="fa-solid fa-plus"></i>
</div>

</div>

<div class="card-expand">

    <div class="expand-header">

        <h2 class="expand-title">
            Brand / Operator Consultant
        </h2>

        <button class="expand-close">
            <i class="fa-solid fa-xmark"></i>
        </button>

    </div>

    <div class="expand-divider"></div>

    <div class="expand-grid">

        <div class="expand-box">
            <small>WHO SHOULD APPLY</small>
            <h5>
                Owners choosing managed,
                franchise or independent.
            </h5>
        </div>

        <div class="expand-box">
            <small>TYPICAL PROJECTS</small>
            <h5>
                Operator Selection &
                HMA Negotiation
            </h5>
        </div>

        <div class="expand-box">
            <small>EXPERIENCE LEVEL</small>
            <h5>Senior</h5>
        </div>

        <div class="expand-box">
            <small>DOCUMENTS NEEDED</small>
            <h5>Deal References</h5>
        </div>

    </div>

    <h4 class="field-title">
        CATEGORY SPECIFIC FIELDS (BEYOND UNIVERSAL)
    </h4>

    <div class="expand-tags">

        <span>Brands / Operators Evaluated *</span>

        <span>Deals Closed (HMA / Franchise) *</span>

        <span>Owner-Side or Operator-Side *</span>

        <span>Management Contract Experience *</span>

        <span>Franchise Experience</span>

    </div>

    <div class="expand-buttons">

     <a href="{{ asset('frontend/assets/Innsight_Vendor_Form_brand.xlsx') }}"
       class="download-btn"
       download>
        <i class="fa-solid fa-download"></i>
        DOWNLOAD BRAND / OPERATOR CONSULTANT FORM
    </a>

    <a href="#submit-profile" class="submit-btn">
        <i class="fa-solid fa-paper-plane"></i>
        HOW TO SUBMIT
    </a>


    </div>

</div>

</div>





<!--==================================
CARD 6
===================================-->

<div class="category-card" data-category="design">

<div class="card-top">

<div class="card-icon">
<i class="fa-solid fa-drafting-compass"></i>
</div>

<div class="card-info">

<h3>Hospitality Architect</h3>

<p>
Translate concept into
operational hotel drawings.
</p>

<div class="card-badges">
<span>Senior</span>
<span>~25 min</span>
<span>36 Fields</span>
</div>

</div>

<div class="card-plus">
<i class="fa-solid fa-plus"></i>
</div>

</div>

<div class="card-expand">

    <div class="expand-header">

        <h2 class="expand-title">
            Hospitality Architect
        </h2>

        <button class="expand-close">
            <i class="fa-solid fa-xmark"></i>
        </button>

    </div>

    <div class="expand-divider"></div>

    <div class="expand-grid">

        <div class="expand-box">
            <small>WHO SHOULD APPLY</small>
            <h5>
                Owners at the design stage.
            </h5>
        </div>

        <div class="expand-box">
            <small>TYPICAL PROJECTS</small>
            <h5>
                Hotel &amp; Resort Design,
                Master Planning
            </h5>
        </div>

        <div class="expand-box">
            <small>EXPERIENCE LEVEL</small>
            <h5>Senior</h5>
        </div>

        <div class="expand-box">
            <small>DOCUMENTS NEEDED</small>
            <h5>
                COA Registration &
                Portfolio
            </h5>
        </div>

    </div>

    <h4 class="field-title">
        CATEGORY SPECIFIC FIELDS (BEYOND UNIVERSAL)
    </h4>

    <div class="expand-tags">

        <span>Hotel Projects Designed *</span>

        <span>Total Keys Designed *</span>

        <span>Hospitality Specialisation % *</span>

        <span>COA Registration No. *</span>

        <span>Luxury / Resort Experience</span>

        <span>Completed Projects Visitable *</span>

    </div>

    <div class="expand-buttons">

    <a href="{{ asset('frontend/assets/Innsight_Vendor_Form_arch%20(1).xlsx') }}"
       class="download-btn"
       download>
        <i class="fa-solid fa-download"></i>
        DOWNLOAD HOSPITALITY ARCHITECT FORM
    </a>

    <a href="#submit-profile" class="submit-btn">
        <i class="fa-solid fa-paper-plane"></i>
        HOW TO SUBMIT
    </a>

    </div>

</div>

</div>

<!--==================================
CARD 7
===================================-->

<div class="category-card" data-category="design">

    <div class="card-top">

        <div class="card-icon">
            <i class="fa-solid fa-pencil-ruler"></i>
        </div>

        <div class="card-info">

            <h3>Interior Designer</h3>

            <p>
                Room and public-area interiors,
                FF&E planning and specifications.
            </p>

            <div class="card-badges">
                <span>Mid-Senior</span>
                <span>~25 min</span>
                <span>36 Fields</span>
            </div>

        </div>

        <div class="card-plus">
            <i class="fa-solid fa-plus"></i>
        </div>

    </div>

    <div class="card-expand">

    <div class="expand-header">

        <h2 class="expand-title">
            Interior Designer
        </h2>

        <button class="expand-close">
            <i class="fa-solid fa-xmark"></i>
        </button>

    </div>

    <div class="expand-divider"></div>

    <div class="expand-grid">

        <div class="expand-box">
            <small>WHO SHOULD APPLY</small>
            <h5>
                Owners defining guest
                experience and look.
            </h5>
        </div>

        <div class="expand-box">
            <small>TYPICAL PROJECTS</small>
            <h5>
                Guestroom & Public-Area
                Interiors, FF&E
            </h5>
        </div>

        <div class="expand-box">
            <small>EXPERIENCE LEVEL</small>
            <h5>Mid–Senior</h5>
        </div>

        <div class="expand-box">
            <small>DOCUMENTS NEEDED</small>
            <h5>Portfolio</h5>
        </div>

    </div>

    <h4 class="field-title">
        CATEGORY SPECIFIC FIELDS (BEYOND UNIVERSAL)
    </h4>

    <div class="expand-tags">

        <span>Hotel Rooms Designed *</span>

        <span>Mock-up Room Practice *</span>

        <span>Fee-only or Vendor Commission *</span>

        <span>FF&E Specification Capability *</span>

        <span>Resort / Luxury Experience</span>

        <span>Signature Style</span>

    </div>

    <div class="expand-buttons">

    <a href="{{ asset('frontend/assets/Innsight_Vendor_Form_int.xlsx') }}"
       class="download-btn"
       download>
        <i class="fa-solid fa-download"></i>
        DOWNLOAD INTERIOR DESIGNER FORM
    </a>

    <a href="#submit-profile" class="submit-btn">
        <i class="fa-solid fa-paper-plane"></i>
        HOW TO SUBMIT
    </a>

    </div>

</div>

</div>





<!--==================================
CARD 8
===================================-->

<div class="category-card" data-category="design">

    <div class="card-top">

        <div class="card-icon">
            <i class="fa-solid fa-fan"></i>
        </div>

        <div class="card-info">

            <h3>MEP Consultant</h3>

            <p>
                HVAC, plumbing,
                electrical and fire services
                for hotel projects.
            </p>

            <div class="card-badges">
                <span>Specialist</span>
                <span>~25 min</span>
                <span>36 Fields</span>
            </div>

        </div>

        <div class="card-plus">
            <i class="fa-solid fa-plus"></i>
        </div>

    </div>

   <div class="card-expand">

    <div class="expand-header">

        <h2 class="expand-title">
            MEP Consultant
        </h2>

        <button class="expand-close">
            <i class="fa-solid fa-xmark"></i>
        </button>

    </div>

    <div class="expand-divider"></div>

    <div class="expand-grid">

        <div class="expand-box">
            <small>WHO SHOULD APPLY</small>
            <h5>
                Owners at design and
                services stage.
            </h5>
        </div>

        <div class="expand-box">
            <small>TYPICAL PROJECTS</small>
            <h5>
                HVAC, Electrical,
                Plumbing & Firefighting
            </h5>
        </div>

        <div class="expand-box">
            <small>EXPERIENCE LEVEL</small>
            <h5>Specialist</h5>
        </div>

        <div class="expand-box">
            <small>DOCUMENTS NEEDED</small>
            <h5>Project List</h5>
        </div>

    </div>

    <h4 class="field-title">
        CATEGORY SPECIFIC FIELDS (BEYOND UNIVERSAL)
    </h4>

    <div class="expand-tags">

        <span>Hotel MEP Projects *</span>

        <span>HVAC Design Experience *</span>

        <span>Firefighting / NBC Experience *</span>

        <span>STP / Water Treatment</span>

        <span>Solar / Off-grid Experience</span>

        <span>Energy Optimisation / BMS</span>

    </div>

    <div class="expand-buttons">

   <a href="{{ asset('frontend/assets/Innsight_Vendor_Form_mep.xlsx') }}"
       class="download-btn"
       download>
        <i class="fa-solid fa-download"></i>
        DOWNLOAD MEP CONSULTANT FORM
    </a>

    <a href="#submit-profile" class="submit-btn">
        <i class="fa-solid fa-paper-plane"></i>
        HOW TO SUBMIT
    </a>

    </div>

</div>

</div>





<!--==================================
CARD 9
===================================-->

<div class="category-card" data-category="design">

    <div class="card-top">

        <div class="card-icon">
            <i class="fa-solid fa-kitchen-set"></i>
        </div>

        <div class="card-info">

            <h3>Kitchen Consultant</h3>

            <p>
                Commercial kitchen planning,
                BOQ,
                equipment and workflow.
            </p>

            <div class="card-badges">
                <span>Specialist</span>
                <span>~25 min</span>
                <span>35 Fields</span>
            </div>

        </div>

        <div class="card-plus">
            <i class="fa-solid fa-plus"></i>
        </div>

    </div>

 <div class="card-expand">

    <div class="expand-header">

        <h2 class="expand-title">
            Kitchen Consultant
        </h2>

        <button class="expand-close">
            <i class="fa-solid fa-xmark"></i>
        </button>

    </div>

    <div class="expand-divider"></div>

    <div class="expand-grid">

        <div class="expand-box">
            <small>WHO SHOULD APPLY</small>
            <h5>
                Owners with F&amp;B or
                banquet operations.
            </h5>
        </div>

        <div class="expand-box">
            <small>TYPICAL PROJECTS</small>
            <h5>
                Commercial Kitchen &
                Exhaust Design
            </h5>
        </div>

        <div class="expand-box">
            <small>EXPERIENCE LEVEL</small>
            <h5>Specialist</h5>
        </div>

        <div class="expand-box">
            <small>DOCUMENTS NEEDED</small>
            <h5>Layout Sample</h5>
        </div>

    </div>

    <h4 class="field-title">
        CATEGORY SPECIFIC FIELDS (BEYOND UNIVERSAL)
    </h4>

    <div class="expand-tags">

        <span>Hotel / Banquet Kitchens Designed *</span>

        <span>OEM-Neutral (No Commission) *</span>

        <span>Exhaust / MUA Design *</span>

        <span>FSSAI / HACCP Layout Compliance *</span>

        <span>Banquet-Scale Experience</span>

    </div>

    <div class="expand-buttons">

  <a href="{{ asset('frontend/assets/Innsight_Vendor_Form_kitchen.xlsx') }}"
       class="download-btn"
       download>
        <i class="fa-solid fa-download"></i>
        DOWNLOAD KITCHEN CONSULTANT FORM
    </a>

    <a href="#submit-profile" class="submit-btn">
        <i class="fa-solid fa-paper-plane"></i>
        HOW TO SUBMIT
    </a>

    </div>

</div>

</div>





<!--==================================
CARD 10
===================================-->

<div class="category-card" data-category="design">

    <div class="card-top">

        <div class="card-icon">
            <i class="fa-solid fa-building-columns"></i>
        </div>

        <div class="card-info">

            <h3>Structural Consultant</h3>

            <p>
                Safe,
                efficient structural
                design for hospitality projects.
            </p>

            <div class="card-badges">
                <span>Specialist</span>
                <span>~25 min</span>
                <span>35 Fields</span>
            </div>

        </div>

        <div class="card-plus">
            <i class="fa-solid fa-plus"></i>
        </div>

    </div>

 <div class="card-expand">

    <div class="expand-header">

        <h2 class="expand-title">
            Structural Consultant
        </h2>

        <button class="expand-close">
            <i class="fa-solid fa-xmark"></i>
        </button>

    </div>

    <div class="expand-divider"></div>

    <div class="expand-grid">

        <div class="expand-box">
            <small>WHO SHOULD APPLY</small>
            <h5>
                Owners with multi-storey
                or complex structures.
            </h5>
        </div>

        <div class="expand-box">
            <small>TYPICAL PROJECTS</small>
            <h5>
                Structural Design for
                Hotel Buildings
            </h5>
        </div>

        <div class="expand-box">
            <small>EXPERIENCE LEVEL</small>
            <h5>Specialist</h5>
        </div>

        <div class="expand-box">
            <small>DOCUMENTS NEEDED</small>
            <h5>Project List</h5>
        </div>

    </div>

    <h4 class="field-title">
        CATEGORY SPECIFIC FIELDS (BEYOND UNIVERSAL)
    </h4>

    <div class="expand-tags">

        <span>Hotel / High-Rise Structures Designed *</span>

        <span>Seismic Zone Experience *</span>

        <span>Largest Span / Height Handled</span>

        <span>Peer-Review / PEC Experience</span>

        <span>Software Used (ETABS / STAAD)</span>

    </div>

    <div class="expand-buttons">

    <a href="{{ asset('frontend/assets/Innsight_Vendor_Form_struct.xlsx') }}"
       class="download-btn"
       download>
        <i class="fa-solid fa-download"></i>
        DOWNLOAD STRUCTURAL CONSULTANT FORM
    </a>

    <a href="#submit-profile" class="submit-btn">
        <i class="fa-solid fa-paper-plane"></i>
        HOW TO SUBMIT
    </a>

    </div>

</div>

</div>





<!--==================================
CARD 11
===================================-->

<div class="category-card" data-category="approval">

    <div class="card-top">

        <div class="card-icon">
            <i class="fa-solid fa-file-signature"></i>
        </div>

        <div class="card-info">

            <h3>Licensing / Approval Consultant</h3>

            <p>
                Government approvals,
                hotel licenses
                and compliance.
            </p>

            <div class="card-badges">
                <span>Specialist</span>
                <span>~25 min</span>
                <span>35 Fields</span>
            </div>

        </div>

        <div class="card-plus">
            <i class="fa-solid fa-plus"></i>
        </div>

    </div>
<div class="card-expand">

    <div class="expand-header">

        <h2 class="expand-title">
            Licensing / Approval Consultant
        </h2>

        <button class="expand-close">
            <i class="fa-solid fa-xmark"></i>
        </button>

    </div>

    <div class="expand-divider"></div>

    <div class="expand-grid">

        <div class="expand-box">
            <small>WHO SHOULD APPLY</small>
            <h5>
                Owners navigating state approvals.
            </h5>
        </div>

        <div class="expand-box">
            <small>TYPICAL PROJECTS</small>
            <h5>
                Approval Mapping &amp; Liaison
            </h5>
        </div>

        <div class="expand-box">
            <small>EXPERIENCE LEVEL</small>
            <h5>Specialist</h5>
        </div>

        <div class="expand-box">
            <small>DOCUMENTS NEEDED</small>
            <h5>
                Recent Approvals List
            </h5>
        </div>

    </div>

    <h4 class="field-title">
        CATEGORY SPECIFIC FIELDS (BEYOND UNIVERSAL)
    </h4>

    <div class="expand-tags">

        <span>Hotel Approvals Closed *</span>

        <span>States Covered *</span>

        <span>Excise / Liquor Licence Experience *</span>

        <span>Recent Approvals (Last 12 Months) *</span>

        <span>Written Timeline Commitment *</span>

    </div>

    <div class="expand-buttons">

     <a href="{{ asset('frontend/assets/Innsight_Vendor_Form_lic.xlsx') }}"
       class="download-btn"
       download>
        <i class="fa-solid fa-download"></i>
        DOWNLOAD LICENSING / APPROVAL CONSULTANT FORM
    </a>

    <a href="#submit-profile" class="submit-btn">
        <i class="fa-solid fa-paper-plane"></i>
        HOW TO SUBMIT
    </a>

    </div>

</div>

</div>





<!--==================================
CARD 12
===================================-->

<div class="category-card" data-category="approval">

    <div class="card-top">

        <div class="card-icon">
            <i class="fa-solid fa-fire-extinguisher"></i>
        </div>

        <div class="card-info">

            <h3>Fire Consultant</h3>

            <p>
                NBC compliance,
                fire drawings,
                approvals
                and audits.
            </p>

            <div class="card-badges">
                <span>Specialist</span>
                <span>~25 min</span>
                <span>35 Fields</span>
            </div>

        </div>

        <div class="card-plus">
            <i class="fa-solid fa-plus"></i>
        </div>

    </div>

 <div class="card-expand">

    <div class="expand-header">

        <h2 class="expand-title">
            Fire Consultant
        </h2>

        <button class="expand-close">
            <i class="fa-solid fa-xmark"></i>
        </button>

    </div>

    <div class="expand-divider"></div>

    <div class="expand-grid">

        <div class="expand-box">
            <small>WHO SHOULD APPLY</small>
            <h5>
                Owners needing fire clearances.
            </h5>
        </div>

        <div class="expand-box">
            <small>TYPICAL PROJECTS</small>
            <h5>
                Fire NOC, NBC Compliance Design
            </h5>
        </div>

        <div class="expand-box">
            <small>EXPERIENCE LEVEL</small>
            <h5>Specialist</h5>
        </div>

        <div class="expand-box">
            <small>DOCUMENTS NEEDED</small>
            <h5>
                Empanelment Proof
            </h5>
        </div>

    </div>

    <h4 class="field-title">
        CATEGORY SPECIFIC FIELDS (BEYOND UNIVERSAL)
    </h4>

    <div class="expand-tags">

        <span>Fire NOCs Obtained *</span>

        <span>State Fire Dept Empanelment *</span>

        <span>Hotel / High-Rise Experience *</span>

        <span>NBC Compliance Design *</span>

        <span>Design + Liaison Scope</span>

    </div>

    <div class="expand-buttons">

   <a href="{{ asset('frontend/assets/Innsight_Vendor_Form_lic.xlsx') }}"
       class="download-btn"
       download>
        <i class="fa-solid fa-download"></i>
        DOWNLOAD FIRE CONSULTANT FORM
    </a>

    <a href="#submit-profile" class="submit-btn">
        <i class="fa-solid fa-paper-plane"></i>
        HOW TO SUBMIT
    </a>

    </div>

</div>

</div>

<!-- PART 3 se CARD 13 continue hoga -->

<!--==================================
CARD 13
===================================-->
<div class="category-card" data-category="pmc-owner-representative">

    <div class="card-top">

        <div class="card-icon">
            <i class="fa-solid fa-helmet-safety"></i>
        </div>

        <div class="card-info">

            <h3>PMC / Owner's Representative</h3>

            <p>
                Owner-side oversight of cost,
                quality and timeline.
            </p>

            <div class="card-badges">
                <span>Senior</span>
                <span>~25 min</span>
                <span>35 Fields</span>
            </div>

        </div>

        <div class="card-plus">
            <i class="fa-solid fa-plus"></i>
        </div>

    </div>

    <div class="card-expand">

        <div class="expand-header">

            <h2 class="expand-title">
                PMC / Owner's Representative
            </h2>

            <button class="expand-close">
                <i class="fa-solid fa-xmark"></i>
            </button>

        </div>

        <div class="expand-divider"></div>

        <div class="expand-grid">

            <div class="expand-box">
                <small>WHO SHOULD APPLY</small>
                <h5>
                    Owners who can't be on site daily.
                </h5>
            </div>

            <div class="expand-box">
                <small>TYPICAL PROJECTS</small>
                <h5>
                    On-site cost/quality/timeline oversight
                </h5>
            </div>

            <div class="expand-box">
                <small>EXPERIENCE LEVEL</small>
                <h5>Senior</h5>
            </div>

            <div class="expand-box">
                <small>DOCUMENTS NEEDED</small>
                <h5>
                    Owner references
                </h5>
            </div>

        </div>

        <h4 class="field-title">
            CATEGORY SPECIFIC FIELDS (BEYOND UNIVERSAL)
        </h4>

        <div class="expand-tags">

            <span>Hotel Projects Managed *</span>

            <span>Avg Delay vs Plan (%) *</span>

            <span>Capex Managed (Cumulative) *</span>

            <span>Independent of Contractors *</span>

            <span>Site Engineers / Team Size</span>

        </div>

        <div class="expand-buttons">

    <a href="{{ asset('frontend/assets/Innsight_Vendor_Form_pmc.xlsx') }}"
       class="download-btn"
       download>
        <i class="fa-solid fa-download"></i>
        DOWNLOAD PMC / OWNER'S REPRESENTATIVE FORM
    </a>

    <a href="#submit-profile" class="submit-btn">
        <i class="fa-solid fa-paper-plane"></i>
        HOW TO SUBMIT
    </a>

        </div>

    </div>

</div>





<!--==================================
CARD 14
===================================-->
<div class="category-card" data-category="execution">

    <div class="card-top">

        <div class="card-icon">
            <i class="fa-solid fa-leaf"></i>
        </div>

        <div class="card-info">

            <h3>Environment / Pollution Consultant</h3>

            <p>
                EC,
                Pollution Control,
                STP,
                Rainwater Harvesting,
                Waste Management
                and Sustainability Planning.
            </p>

            <div class="card-badges">
                <span>Specialist</span>
                <span>~25 min</span>
                <span>35 Fields</span>
            </div>

        </div>

        <div class="card-plus">
            <i class="fa-solid fa-plus"></i>
        </div>

    </div>

    <div class="card-expand">

        <div class="expand-header">

            <h2 class="expand-title">
                Environment / Pollution Consultant
            </h2>

            <button class="expand-close">
                <i class="fa-solid fa-xmark"></i>
            </button>

        </div>

        <div class="expand-divider"></div>

        <div class="expand-grid">

            <div class="expand-box">
                <small>WHO SHOULD APPLY</small>
                <h5>
                    Owners with ESZ-adjacent or large projects.
                </h5>
            </div>

            <div class="expand-box">
                <small>TYPICAL PROJECTS</small>
                <h5>
                    EC, CTE / CTO, ESZ Cases
                </h5>
            </div>

            <div class="expand-box">
                <small>EXPERIENCE LEVEL</small>
                <h5>Specialist</h5>
            </div>

            <div class="expand-box">
                <small>DOCUMENTS NEEDED</small>
                <h5>Accreditation</h5>
            </div>

        </div>

        <h4 class="field-title">
            CATEGORY SPECIFIC FIELDS (BEYOND UNIVERSAL)
        </h4>

        <div class="expand-tags">

            <span>EC / CTE / CTO Cases *</span>

            <span>ESZ / Eco-Sensitive Zone Experience *</span>

            <span>EIA Threshold Experience *</span>

            <span>Accredited (QCI/NABET) *</span>

            <span>States Covered</span>

        </div>

        <div class="expand-buttons">

     
    <a href="{{ asset('frontend/assets/Innsight_Vendor_Form_env.xlsx') }}"
       class="download-btn"
       download>
        <i class="fa-solid fa-download"></i>
        DOWNLOAD ENVIRONMENT / POLLUTION CONSULTANT FORM
    </a>

    <a href="#submit-profile" class="submit-btn">
        <i class="fa-solid fa-paper-plane"></i>
        HOW TO SUBMIT
    </a>

        </div>

    </div>

</div>





<!--==================================
CARD 15
===================================-->

<div class="category-card" data-category="execution">

    <div class="card-top">

        <div class="card-icon">
            <i class="fa-solid fa-person-digging"></i>
        </div>

        <div class="card-info">

            <h3>Contractor</h3>

            <p>
                Execute civil, MEP
                and interior works
                to specification.
            </p>

            <div class="card-badges">
                <span>Established Firm</span>
                <span>~25 min</span>
                <span>36 Fields</span>
            </div>

        </div>

        <div class="card-plus">
            <i class="fa-solid fa-plus"></i>
        </div>

    </div>

    <div class="card-expand">

        <div class="expand-header">

            <h2 class="expand-title">
                Contractor
            </h2>

            <button class="expand-close">
                <i class="fa-solid fa-xmark"></i>
            </button>

        </div>

        <div class="expand-divider"></div>

        <div class="expand-grid">

            <div class="expand-box">
                <small>WHO SHOULD APPLY</small>
                <h5>
                    Owners ready to build.
                </h5>
            </div>

            <div class="expand-box">
                <small>TYPICAL PROJECTS</small>
                <h5>
                    Civil + MEP + Interior Execution
                </h5>
            </div>

            <div class="expand-box">
                <small>EXPERIENCE LEVEL</small>
                <h5>
                    Established Firm
                </h5>
            </div>

            <div class="expand-box">
                <small>DOCUMENTS NEEDED</small>
                <h5>
                    Project List · GST
                </h5>
            </div>

        </div>

        <h4 class="field-title">
            CATEGORY SPECIFIC FIELDS (BEYOND UNIVERSAL)
        </h4>

        <div class="expand-tags">

            <span>Hotel Projects Executed *</span>

            <span>Rooms / Keys Constructed *</span>

            <span>Civil + MEP Turnkey Capability *</span>

            <span>Largest Project (₹) *</span>

            <span>Avg Schedule Adherence *</span>

            <span>Defect Liability / Retention Terms *</span>

        </div>

        <div class="expand-buttons">

          <a href="{{ asset('frontend/assets/Innsight_Vendor_Form_contractor.xlsx') }}"
       class="download-btn"
       download>
        <i class="fa-solid fa-download"></i>
        DOWNLOAD CONTRACTOR FORM
    </a>

    <a href="#submit-profile" class="submit-btn">
        <i class="fa-solid fa-paper-plane"></i>
        HOW TO SUBMIT
    </a>

        </div>

    </div>

</div>





<!--==================================
CARD 16
===================================-->

<div class="category-card" data-category="execution">

    <div class="card-top">

        <div class="card-icon">
            <i class="fa-solid fa-couch"></i>
        </div>

        <div class="card-info">

            <h3>Furniture / FF&amp;E Vendor</h3>

            <p>
                Supply hospitality-grade
                furniture and fixtures
                on schedule.
            </p>

            <div class="card-badges">
                <span>Manufacturer</span>
                <span>~26 min</span>
                <span>37 Fields</span>
            </div>

        </div>

        <div class="card-plus">
            <i class="fa-solid fa-plus"></i>
        </div>

    </div>

    <div class="card-expand">

        <div class="expand-header">

            <h2 class="expand-title">
                Furniture / FF&amp;E Vendor
            </h2>

            <button class="expand-close">
                <i class="fa-solid fa-xmark"></i>
            </button>

        </div>

        <div class="expand-divider"></div>

        <div class="expand-grid">

            <div class="expand-box">
                <small>WHO SHOULD APPLY</small>
                <h5>
                    Owners procuring rooms and public areas.
                </h5>
            </div>

            <div class="expand-box">
                <small>TYPICAL PROJECTS</small>
                <h5>
                    Hospitality-grade furniture supply
                </h5>
            </div>

            <div class="expand-box">
                <small>EXPERIENCE LEVEL</small>
                <h5>
                    Manufacturer
                </h5>
            </div>

            <div class="expand-box">
                <small>DOCUMENTS NEEDED</small>
                <h5>
                    Catalogue · Samples
                </h5>
            </div>

        </div>

        <h4 class="field-title">
            CATEGORY SPECIFIC FIELDS (BEYOND UNIVERSAL)
        </h4>

        <div class="expand-tags">

            <span>Factory Location *</span>

            <span>Monthly Manufacturing Capacity *</span>

            <span>Hospitality-Grade Certification *</span>

            <span>Hotel Clients (Named) *</span>

            <span>Warranty (Years) *</span>

            <span>Lead Time (Weeks) *</span>

            <span>Sample Availability *</span>

        </div>

        <div class="expand-buttons">

         <a href="{{ asset('frontend/assets/Innsight_Vendor_Form_ffe.xlsx') }}"
       class="download-btn"
       download>
        <i class="fa-solid fa-download"></i>
        DOWNLOAD FURNITURE / FF&amp;E VENDOR FORM
    </a>

    <a href="#submit-profile" class="submit-btn">
        <i class="fa-solid fa-paper-plane"></i>
        HOW TO SUBMIT
    </a>

        </div>

    </div>

</div>





<!--==================================
CARD 17
===================================-->

<div class="category-card" data-category="procurement">

    <div class="card-top">

        <div class="card-icon">
            <i class="fa-solid fa-bed"></i>
        </div>

        <div class="card-info">

            <h3>Linen Supplier</h3>

            <p>
                Durable,
                correctly-spec'd linen
                at workable pars.
            </p>

            <div class="card-badges">
                <span>Supplier</span>
                <span>~25 min</span>
                <span>36 Fields</span>
            </div>

        </div>

        <div class="card-plus">
            <i class="fa-solid fa-plus"></i>
        </div>

    </div>

    <div class="card-expand">

        <div class="expand-header">

            <h2 class="expand-title">
                Linen Supplier
            </h2>

            <button class="expand-close">
                <i class="fa-solid fa-xmark"></i>
            </button>

        </div>

        <div class="expand-divider"></div>

        <div class="expand-grid">

            <div class="expand-box">
                <small>WHO SHOULD APPLY</small>
                <h5>
                    Owners setting up housekeeping.
                </h5>
            </div>

            <div class="expand-box">
                <small>TYPICAL PROJECTS</small>
                <h5>
                    Room &amp; F&amp;B Linen at Par Stock
                </h5>
            </div>

            <div class="expand-box">
                <small>EXPERIENCE LEVEL</small>
                <h5>Supplier</h5>
            </div>

            <div class="expand-box">
                <small>DOCUMENTS NEEDED</small>
                <h5>
                    Durability Report
                </h5>
            </div>

        </div>

        <h4 class="field-title">
            CATEGORY SPECIFIC FIELDS (BEYOND UNIVERSAL)
        </h4>

        <div class="expand-tags">

            <span>Hotel Clients *</span>

            <span>GSM / Thread Count Options *</span>

            <span>50-Wash Durability Test Report *</span>

            <span>MOQ *</span>

            <span>Delivery Timeline (Weeks) *</span>

            <span>Custom Branding</span>

        </div>

        <div class="expand-buttons">

        <a href="{{ asset('frontend/assets/Innsight_Vendor_Form_linen.xlsx') }}"
       class="download-btn"
       download>
        <i class="fa-solid fa-download"></i>
        DOWNLOAD LINEN SUPPLIER FORM
    </a>

    <a href="#submit-profile" class="submit-btn">
        <i class="fa-solid fa-paper-plane"></i>
        HOW TO SUBMIT
    </a>


        </div>

    </div>

</div>





<!--==================================
CARD 18
===================================-->

<div class="category-card" data-category="procurement">

    <div class="card-top">

        <div class="card-icon">
            <i class="fa-solid fa-pump-soap"></i>
        </div>

        <div class="card-info">

            <h3>Toiletry Supplier</h3>

            <p>
                Guest amenities with
                quality, compliance
                and cost control.
            </p>

            <div class="card-badges">
                <span>Supplier</span>
                <span>~25 min</span>
                <span>36 Fields</span>
            </div>

        </div>

        <div class="card-plus">
            <i class="fa-solid fa-plus"></i>
        </div>

    </div>

    <div class="card-expand">

        <div class="expand-header">

            <h2 class="expand-title">
                Toiletry Supplier
            </h2>

            <button class="expand-close">
                <i class="fa-solid fa-xmark"></i>
            </button>

        </div>

        <div class="expand-divider"></div>

        <div class="expand-grid">

            <div class="expand-box">
                <small>WHO SHOULD APPLY</small>
                <h5>
                    Owners selecting in-room amenities.
                </h5>
            </div>

            <div class="expand-box">
                <small>TYPICAL PROJECTS</small>
                <h5>
                    Guest Amenities &amp; White-Label
                </h5>
            </div>

            <div class="expand-box">
                <small>EXPERIENCE LEVEL</small>
                <h5>Supplier</h5>
            </div>

            <div class="expand-box">
                <small>DOCUMENTS NEEDED</small>
                <h5>
                    BIS Licence
                </h5>
            </div>

        </div>

        <h4 class="field-title">
            CATEGORY SPECIFIC FIELDS (BEYOND UNIVERSAL)
        </h4>

        <div class="expand-tags">

            <span>Manufacturing or Trading *</span>

            <span>White-Label Capability *</span>

            <span>BIS / Cosmetic Licence *</span>

            <span>Existing Hotel Clients *</span>

            <span>MOQ *</span>

            <span>Eco-Friendly / Refillable Range</span>

        </div>

        <div class="expand-buttons">

     <a href="{{ asset('frontend/assets/Innsight_Vendor_Form_toiletry.xlsx') }}"
       class="download-btn"
       download>
        <i class="fa-solid fa-download"></i>
        DOWNLOAD TOILETRY SUPPLIER FORM
    </a>

    <a href="#submit-profile" class="submit-btn">
        <i class="fa-solid fa-paper-plane"></i>
        HOW TO SUBMIT
    </a>

        </div>

    </div>

</div>

<div class="category-card" data-category="procurement">

    <div class="card-top">

        <div class="card-icon">
            <i class="fa-solid fa-truck-fast"></i>
        </div>

        <div class="card-info">

            <h3>Procurement Consultant</h3>

            <p>
                Owner-side FF&amp;E/OS&amp;E sourcing,
                samples and
                delivery tracking.
            </p>

            <div class="card-badges">
                <span>Specialist</span>
                <span>~25 min</span>
                <span>35 Fields</span>
            </div>

        </div>

        <div class="card-plus">
            <i class="fa-solid fa-plus"></i>
        </div>

    </div>

    <div class="card-expand">

        <div class="expand-header">

            <h2 class="expand-title">
                Procurement Consultant
            </h2>

            <button class="expand-close">
                <i class="fa-solid fa-xmark"></i>
            </button>

        </div>

        <div class="expand-divider"></div>

        <div class="expand-grid">

            <div class="expand-box">
                <small>WHO SHOULD APPLY</small>
                <h5>
                    Owners managing large procurement.
                </h5>
            </div>

            <div class="expand-box">
                <small>TYPICAL PROJECTS</small>
                <h5>
                    Owner-side FF&amp;E / OS&amp;E Sourcing
                </h5>
            </div>

            <div class="expand-box">
                <small>EXPERIENCE LEVEL</small>
                <h5>
                    Specialist
                </h5>
            </div>

            <div class="expand-box">
                <small>DOCUMENTS NEEDED</small>
                <h5>
                    Sample Tracker
                </h5>
            </div>

        </div>

        <h4 class="field-title">
            CATEGORY SPECIFIC FIELDS (BEYOND UNIVERSAL)
        </h4>

        <div class="expand-tags">

            <span>Hotel Procurement Projects *</span>

            <span>Commission-Free (Owner-Paid Only) *</span>

            <span>FF&amp;E + OS&amp;E Coverage *</span>

            <span>Vendor Network Size</span>

            <span>Sample Tracker / BOQ</span>

        </div>

        <div class="expand-buttons">

     <a href="{{ asset('frontend/assets/Innsight_Vendor_Form_proc.xlsx') }}"
       class="download-btn"
       download>
        <i class="fa-solid fa-download"></i>
        DOWNLOAD PROCUREMENT CONSULTANT FORM
    </a>

    <a href="#submit-profile" class="submit-btn">
        <i class="fa-solid fa-paper-plane"></i>
        HOW TO SUBMIT
    </a>


        </div>

    </div>

</div>


<div class="category-card" data-category="marketing">

    <div class="card-top">

        <div class="card-icon">
            <i class="fa-solid fa-bullhorn"></i>
        </div>

        <div class="card-info">

            <h3>Digital Marketing Agency</h3>

            <p>
                OTA onboarding,
                channel manager
                and direct-booking growth.
            </p>

            <div class="card-badges">
                <span>Agency</span>
                <span>~25 min</span>
                <span>36 Fields</span>
            </div>

        </div>

        <div class="card-plus">
            <i class="fa-solid fa-plus"></i>
        </div>

    </div>

    <div class="card-expand">

        <div class="expand-header">

            <h2 class="expand-title">
                Digital Marketing Agency
            </h2>

            <button class="expand-close">
                <i class="fa-solid fa-xmark"></i>
            </button>

        </div>

        <div class="expand-divider"></div>

        <div class="expand-grid">

            <div class="expand-box">
                <small>WHO SHOULD APPLY</small>
                <h5>
                    Owners building distribution.
                </h5>
            </div>

            <div class="expand-box">
                <small>TYPICAL PROJECTS</small>
                <h5>
                    OTA Onboarding &amp; Direct Bookings
                </h5>
            </div>

            <div class="expand-box">
                <small>EXPERIENCE LEVEL</small>
                <h5>
                    Agency
                </h5>
            </div>

            <div class="expand-box">
                <small>DOCUMENTS NEEDED</small>
                <h5>
                    Case Studies
                </h5>
            </div>

        </div>

        <h4 class="field-title">
            CATEGORY SPECIFIC FIELDS (BEYOND UNIVERSAL)
        </h4>

        <div class="expand-tags">

            <span>Hotel Clients *</span>

            <span>Direct-Booking Revenue Driven *</span>

            <span>OTA Onboarding + Parity Tools *</span>

            <span>Channel Manager Setup *</span>

            <span>Case Studies (with Metrics) *</span>

            <span>SEO / SEM Experience</span>

        </div>

        <div class="expand-buttons">


    <a href="{{ asset('frontend/assets/Innsight_Vendor_Form_dm.xlsx') }}"
       class="download-btn"
       download>
        <i class="fa-solid fa-download"></i>
        DOWNLOAD DIGITAL MARKETING AGENCY FORM
    </a>

    <a href="#submit-profile" class="submit-btn">
        <i class="fa-solid fa-paper-plane"></i>
        HOW TO SUBMIT
    </a>
        </div>

    </div>

</div>

<div class="category-card" data-category="marketing">

    <div class="card-top">

        <div class="card-icon">
            <i class="fa-solid fa-camera-retro"></i>
        </div>

        <div class="card-info">

            <h3>Photographer / Videographer</h3>

            <p>
                Hospitality photography
                and video that sells
                the property.
            </p>

            <div class="card-badges">
                <span>Creative</span>
                <span>~25 min</span>
                <span>36 Fields</span>
            </div>

        </div>

        <div class="card-plus">
            <i class="fa-solid fa-plus"></i>
        </div>

    </div>

    <div class="card-expand">

        <div class="expand-header">

            <h2 class="expand-title">
                Photographer / Videographer
            </h2>

            <button class="expand-close">
                <i class="fa-solid fa-xmark"></i>
            </button>

        </div>

        <div class="expand-divider"></div>

        <div class="expand-grid">

            <div class="expand-box">
                <small>WHO SHOULD APPLY</small>
                <h5>
                    Owners preparing to launch.
                </h5>
            </div>

            <div class="expand-box">
                <small>TYPICAL PROJECTS</small>
                <h5>
                    Property Photo &amp; Video for Launch
                </h5>
            </div>

            <div class="expand-box">
                <small>EXPERIENCE LEVEL</small>
                <h5>
                    Creative
                </h5>
            </div>

            <div class="expand-box">
                <small>DOCUMENTS NEEDED</small>
                <h5>
                    Portfolio Link
                </h5>
            </div>

        </div>

        <h4 class="field-title">
            CATEGORY SPECIFIC FIELDS (BEYOND UNIVERSAL)
        </h4>

        <div class="expand-tags">

            <span>Hotel / Resort Shoots Completed *</span>

            <span>Hospitality Portfolio *</span>

            <span>Drone / Aerial Capability</span>

            <span>Styling / Set Support</span>

            <span>Deliverables + Usage Rights *</span>

            <span>Typical Turnaround</span>

        </div>

        <div class="expand-buttons">

            <a href="{{ asset('frontend/assets/Innsight_Vendor_Form_photo.xlsx') }}"
       class="download-btn"
       download>
        <i class="fa-solid fa-download"></i>
        DOWNLOAD PHOTOGRAPHER / VIDEOGRAPHER FORM
    </a>

    <a href="#submit-profile" class="submit-btn">
        <i class="fa-solid fa-paper-plane"></i>
        HOW TO SUBMIT
    </a>

        </div>

    </div>

</div>

<div class="category-card" data-category="operations">

    <div class="card-top">

        <div class="card-icon">
            <i class="fa-solid fa-user-tie"></i>
        </div>

        <div class="card-info">

            <h3>HR / Pre-opening Consultant</h3>

            <p>
                Hiring, training,
                SOPs, soft opening
                and opening readiness.
            </p>

            <div class="card-badges">
                <span>Senior</span>
                <span>~25 min</span>
                <span>35 Fields</span>
            </div>

        </div>

        <div class="card-plus">
            <i class="fa-solid fa-plus"></i>
        </div>

    </div>

    <div class="card-expand">

        <div class="expand-header">

            <h2 class="expand-title">
                HR / Pre-opening Consultant
            </h2>

            <button class="expand-close">
                <i class="fa-solid fa-xmark"></i>
            </button>

        </div>

        <div class="expand-divider"></div>

        <div class="expand-grid">

            <div class="expand-box">
                <small>WHO SHOULD APPLY</small>
                <h5>
                    Owners 3–6 months from opening.
                </h5>
            </div>

            <div class="expand-box">
                <small>TYPICAL PROJECTS</small>
                <h5>
                    Hiring, SOPs, Soft Opening
                </h5>
            </div>

            <div class="expand-box">
                <small>EXPERIENCE LEVEL</small>
                <h5>
                    Senior
                </h5>
            </div>

            <div class="expand-box">
                <small>DOCUMENTS NEEDED</small>
                <h5>
                    Pre-opening References
                </h5>
            </div>

        </div>

        <h4 class="field-title">
            CATEGORY SPECIFIC FIELDS (BEYOND UNIVERSAL)
        </h4>

        <div class="expand-tags">

            <span>Hotels Pre-opened *</span>

            <span>Stays Through Soft Opening *</span>

            <span>120-Day Calendar Provided *</span>

            <span>Hiring + SOP Setup *</span>

            <span>Brand-Standard Training Experience</span>

        </div>

        <div class="expand-buttons">

           <a href="{{ asset('frontend/assets/Innsight_Vendor_Form_hr.xlsx') }}"
       class="download-btn"
       download>
        <i class="fa-solid fa-download"></i>
        DOWNLOAD HR / PRE-OPENING CONSULTANT FORM
    </a>

    <a href="#submit-profile" class="submit-btn">
        <i class="fa-solid fa-paper-plane"></i>
        HOW TO SUBMIT
    </a>

        </div>

    </div>

</div>

<div class="category-card" data-category="operations">

    <div class="card-top">

        <div class="card-icon">
            <i class="fa-solid fa-gears"></i>
        </div>

        <div class="card-info">

            <h3>Operations Consultant</h3>

            <p>
                Stabilise operations,
                costs and service
                after opening.
            </p>

            <div class="card-badges">
                <span>Senior</span>
                <span>~25 min</span>
                <span>35 Fields</span>
            </div>

        </div>

        <div class="card-plus">
            <i class="fa-solid fa-plus"></i>
        </div>

    </div>

    <div class="card-expand">

        <div class="expand-header">

            <h2 class="expand-title">
                Operations Consultant
            </h2>

            <button class="expand-close">
                <i class="fa-solid fa-xmark"></i>
            </button>

        </div>

        <div class="expand-divider"></div>

        <div class="expand-grid">

            <div class="expand-box">
                <small>WHO SHOULD APPLY</small>
                <h5>
                    Owners in first 100 days or fixing an open hotel.
                </h5>
            </div>

            <div class="expand-box">
                <small>TYPICAL PROJECTS</small>
                <h5>
                    100-Day Review, P&amp;L Optimisation
                </h5>
            </div>

            <div class="expand-box">
                <small>EXPERIENCE LEVEL</small>
                <h5>
                    Senior
                </h5>
            </div>

            <div class="expand-box">
                <small>DOCUMENTS NEEDED</small>
                <h5>
                    References
                </h5>
            </div>

        </div>

        <h4 class="field-title">
            CATEGORY SPECIFIC FIELDS (BEYOND UNIVERSAL)
        </h4>

        <div class="expand-tags">

            <span>Hotels Operated / Audited *</span>

            <span>100-Day Review Experience *</span>

            <span>P&amp;L / Cost Optimisation *</span>

            <span>SOP Development</span>

            <span>Segment Experience</span>

        </div>

        <div class="expand-buttons">
   <a href="{{ asset('frontend/assets/Innsight_Vendor_Form_ops.xlsx') }}"
       class="download-btn"
       download>
        <i class="fa-solid fa-download"></i>
        DOWNLOAD OPERATIONS CONSULTANT FORM
    </a>

    <a href="#submit-profile" class="submit-btn">
        <i class="fa-solid fa-paper-plane"></i>
        HOW TO SUBMIT
    </a>

        </div>

    </div>

</div>
<!-- PART 4 se CARD 19 continue hoga -->




</div>

</div>

</section>

<script>
    document.addEventListener("DOMContentLoaded",function(){

    const tabs=document.querySelectorAll(".cat-tab");
    const cards=document.querySelectorAll(".category-card");

    // By default sab collapse
    cards.forEach(card=>{
        card.classList.remove("active");
    });

    /*--------------------------
      TAB FILTER
    ---------------------------*/

    tabs.forEach(tab=>{

        tab.addEventListener("click",function(){

            tabs.forEach(t=>t.classList.remove("active"));
            this.classList.add("active");

            let category=this.dataset.tab;

            cards.forEach(card=>{

                card.classList.remove("active");

                if(category==="all"){

                    card.style.display="block";

                }else{

                    if(card.dataset.category===category){

                        card.style.display="block";

                    }else{

                        card.style.display="none";

                    }

                }

            });

        });

    });

    /*--------------------------
      CARD OPEN
    ---------------------------*/

    cards.forEach(card=>{

        card.addEventListener("click",function(e){

            if(
                e.target.closest(".download-btn") ||
                e.target.closest(".submit-btn")
            ){
                return;
            }

            if(card.classList.contains("active")){

                card.classList.remove("active");

                return;

            }

            cards.forEach(c=>c.classList.remove("active"));

            card.classList.add("active");

        });

    });

});
</script>