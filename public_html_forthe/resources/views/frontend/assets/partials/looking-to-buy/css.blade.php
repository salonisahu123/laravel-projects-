<style>
:root{

    --primary:#0E6E4B;
    --primary-dark:#084E36;
    --gold:#CBA233;

    --white:#ffffff;

    --text:#1f3029;
    --muted:#6b756f;

    --border:#e6dfd3;

    --bg:#f7f5ef;

    --shadow:
        0 8px 30px rgba(0,0,0,.06);

    --radius:20px;

    --transition:.30s ease;

}


/*==================================================
SECTION
==================================================*/

.buy-section{

    position:relative;

    padding:60px 0 70px;

    overflow:hidden;

    background:
    radial-gradient(circle at top left,#fffefb 0%,#faf6ef 35%,#f4efe4 100%);

}

.buy-section::before{

    content:"";

    position:absolute;

    width:420px;

    height:420px;

    border-radius:50%;

    background:rgba(203,162,51,.06);

    filter:blur(110px);

    left:-180px;

    top:-150px;

}

.buy-section::after{

    content:"";

    position:absolute;

    width:420px;

    height:420px;

    border-radius:50%;

    background:rgba(14,110,75,.05);

    filter:blur(120px);

    right:-170px;

    bottom:-170px;

}


/*==================================================
CONTAINER
==================================================*/

.buy-container{

    width:min(1180px,94%);

    margin:auto;

    position:relative;

    z-index:2;

}


/*==================================================
HEADER
==================================================*/

.buy-header{

    margin-bottom:32px;

}

.page-tag{

    display:inline-flex;

    align-items:center;

    gap:8px;

    padding:9px 18px;

    background:#eef7f2;

    color:var(--primary);

    border-radius:100px;

    font-size:12px;

    font-weight:700;

    letter-spacing:.8px;

    text-transform:uppercase;

    margin-bottom:18px;

}

.page-tag i{

    color:var(--gold);

    font-size:13px;

}

.buy-header h1{

    font-size:42px;

    line-height:1.15;

    color:#19352d;

    margin:0 0 14px;

    font-family:"Playfair Display",serif;

    font-weight:700;

}

.buy-header p{

    max-width:700px;

    font-size:17px;

    color:var(--muted);

    line-height:1.7;

    margin:0;

}


/*==================================================
PROGRESS BAR
==================================================*/

.buy-progress{

    margin-bottom:30px;

    position:relative;

}

.progress-line{

    position:absolute;

    left:6%;

    right:6%;

    top:24px;

    height:5px;

    background:#ebe5d9;

    border-radius:50px;

}

.progress-fill{

    width:25%;

    height:100%;

    border-radius:50px;

    background:
    linear-gradient(90deg,#0E6E4B,#2aa36e);

    transition:.45s;

}

.progress-items{

    display:flex;

    justify-content:space-between;

    position:relative;

}

.progress-step{

    width:25%;

    text-align:center;

    cursor:pointer;

}

.step-circle{

    width:48px;

    height:48px;

    margin:auto;

    border-radius:50%;

    display:flex;

    align-items:center;

    justify-content:center;

    font-size:17px;

    font-weight:700;

    background:#f8f4ea;

    border:2px solid #ece2cf;

    color:#7b7467;

    transition:.30s;

}

.progress-step span{

    display:block;

    margin-top:8px;

    font-size:13px;

    font-weight:600;

    color:#707b75;

}

.progress-step.active .step-circle{

    background:
    linear-gradient(135deg,#0E6E4B,#084E36);

    color:#fff;

    border:none;

    transform:scale(1.05);

    box-shadow:
        0 8px 18px rgba(14,110,75,.25);

}

.progress-step.active span{

    color:var(--primary);

}


/*==================================================
STEP WRAPPER
==================================================*/

.buy-steps-wrapper{

    position:relative;

}

.buy-step{

    display:none;

    animation:fadeSlide .35s ease;

}

.buy-step.active{

    display:block;

}


/*==================================================
ANIMATION
==================================================*/

@keyframes fadeSlide{

    from{

        opacity:0;

        transform:translateY(18px);

    }

    to{

        opacity:1;

        transform:translateY(0);

    }

}

/*=========================================================
PART 2
CARD • FORM GRID • INPUTS
=========================================================*/


/*==================================================
CARD
==================================================*/

.buy-card{

    background:rgba(255,255,255,.96);

    backdrop-filter:blur(16px);

    border:1px solid rgba(224,218,205,.9);

    border-radius:22px;

    box-shadow:var(--shadow);

    padding:28px;

}


/*==================================================
CARD HEADER
==================================================*/

.card-title{

    display:flex;

    align-items:center;

    gap:16px;

    margin-bottom:22px;

    padding-bottom:18px;

    border-bottom:1px solid #ece6da;

}

.title-icon{

    width:60px;

    height:60px;

    border-radius:18px;

    background:
    linear-gradient(135deg,#faf5ea,#f3eee3);

    display:flex;

    align-items:center;

    justify-content:center;

    flex-shrink:0;

}

.title-icon i{

    font-size:24px;

    color:var(--primary);

}

.card-title h2{

    font-size:28px;

    color:#20342d;

    margin:0 0 5px;

    font-family:"Playfair Display",serif;

    font-weight:700;

}

.card-title p{

    margin:0;

    font-size:15px;

    color:#6f7771;

    line-height:1.6;

}


/*==================================================
FORM GRID
==================================================*/

.form-grid{

    display:grid;

    grid-template-columns:repeat(2,minmax(0,1fr));

    gap:18px;

    margin-bottom:18px;

}

.form-grid.full{

    grid-template-columns:1fr;

}


/*==================================================
FORM GROUP
==================================================*/

.form-group{

    display:flex;

    flex-direction:column;

    position:relative;

}

.form-group label{

    font-size:14px;

    font-weight:700;

    color:#233830;

    margin-bottom:7px;

    letter-spacing:.2px;

}

.form-group small{

    display:block;

    margin-top:4px;

    font-size:12px;

    color:#8a918d;

    line-height:1.5;

}


/*==================================================
INPUT
==================================================*/

.form-group input,
.form-group select,
.form-group textarea{

    width:100%;

    border:1px solid #e5ddd1;

    background:#fff;

    color:#21342d;

    border-radius:12px;

    outline:none;

    transition:.30s;

    box-shadow:0 2px 10px rgba(0,0,0,.03);

}


/*==================================================
INPUT + SELECT
==================================================*/

.form-group input,
.form-group select{

    height:48px;

    padding:0 16px;

    font-size:14px;

    font-weight:500;

}


/*==================================================
TEXTAREA
==================================================*/

.form-group textarea{

    min-height:110px;

    padding:14px 16px;

    resize:vertical;

    font-size:14px;

    line-height:1.7;

}


/*==================================================
PLACEHOLDER
==================================================*/

.form-group input::placeholder,
.form-group textarea::placeholder{

    color:#a1aaa4;

}


/*==================================================
HOVER
==================================================*/

.form-group input:hover,
.form-group select:hover,
.form-group textarea:hover{

    border-color:#d6bc76;

}


/*==================================================
FOCUS
==================================================*/

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus{

    border-color:#0E6E4B;

    background:#fff;

    box-shadow:
        0 0 0 4px rgba(14,110,75,.10),
        0 10px 25px rgba(14,110,75,.10);

}


/*==================================================
SELECT
==================================================*/

.form-group select{

    appearance:none;

    cursor:pointer;

    padding-right:45px;

    background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='18' height='18' fill='none' stroke='%230E6E4B' stroke-width='2' viewBox='0 0 24 24'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");

    background-repeat:no-repeat;

    background-position:right 16px center;

}


/*==================================================
NUMBER
==================================================*/

input[type=number]{

    appearance:textfield;

}

input[type=number]::-webkit-inner-spin-button,
input[type=number]::-webkit-outer-spin-button{

    -webkit-appearance:none;

    margin:0;

}


/*==================================================
DATE
==================================================*/

input[type=date]{

    cursor:pointer;

}


/*==================================================
FILE
==================================================*/

input[type=file]{

    height:48px;

    padding:10px 14px;

    cursor:pointer;

}


/*==================================================
CHECKBOX
==================================================*/

.checkbox-group{

    display:flex;

    align-items:center;

    gap:10px;

    margin-top:8px;

}

.checkbox-group input{

    width:18px;

    height:18px;

}

.checkbox-group label{

    margin:0;

    font-size:13px;

    font-weight:500;

}


/*==================================================
ERROR
==================================================*/

.form-group.error input,
.form-group.error select,
.form-group.error textarea{

    border-color:#dc3545;

    box-shadow:
        0 0 0 4px rgba(220,53,69,.08);

}

.form-group.error label{

    color:#dc3545;

}


/*==================================================
SUCCESS
==================================================*/

.form-group.success input,
.form-group.success select,
.form-group.success textarea{

    border-color:#198754;

}


/*==================================================
READ ONLY
==================================================*/

.form-group input[readonly],
.form-group textarea[readonly]{

    background:#f8f8f8;

}


/*==================================================
DISABLED
==================================================*/

.form-group input:disabled,
.form-group select:disabled,
.form-group textarea:disabled{

    background:#f3f3f3;

    cursor:not-allowed;

    opacity:.7;

}


/*==================================================
FIELD SPACING
==================================================*/

.form-group + .form-group{

    margin-top:0;

}

/*=========================================================
PART 3
FOOTER • BUTTONS • REVIEW • RESPONSIVE
=========================================================*/


/*====================================
CARD FOOTER
====================================*/

.card-footer{

    display:flex;

    align-items:center;

    justify-content:space-between;

    gap:18px;

    margin-top:24px;

    padding-top:20px;

    border-top:1px solid #ebe4d7;

}

.card-footer span{

    font-size:13px;

    color:#6e7771;

    font-weight:500;

}


/*====================================
BUTTONS
====================================*/

.next-btn,
.prev-btn,
.submit-btn{

    height:48px;

    min-width:150px;

    border:none;

    border-radius:12px;

    display:inline-flex;

    align-items:center;

    justify-content:center;

    gap:10px;

    cursor:pointer;

    font-size:14px;

    font-weight:700;

    transition:.30s ease;

    text-decoration:none;

}


/*====================================
NEXT BUTTON
====================================*/

.next-btn{

    color:#fff;

    background:
    linear-gradient(135deg,#0E6E4B,#084E36);

    box-shadow:
        0 10px 22px rgba(14,110,75,.25);

}

.next-btn:hover{

    transform:translateY(-2px);

    box-shadow:
        0 16px 30px rgba(14,110,75,.30);

}


/*====================================
PREVIOUS
====================================*/

.prev-btn{

    background:#fff;

    color:#0E6E4B;

    border:1px solid #dcdcdc;

}

.prev-btn:hover{

    background:#eef7f2;

    border-color:#0E6E4B;

}


/*====================================
SUBMIT
====================================*/

.submit-btn{

    color:#fff;

    background:
    linear-gradient(135deg,#CBA233,#b78e1b);

    box-shadow:
        0 10px 25px rgba(203,162,51,.30);

}

.submit-btn:hover{

    transform:translateY(-2px);

    box-shadow:
        0 16px 32px rgba(203,162,51,.35);

}


/*====================================
DISABLED
====================================*/

.next-btn:disabled,
.prev-btn:disabled,
.submit-btn:disabled{

    opacity:.55;

    cursor:not-allowed;

    transform:none;

    box-shadow:none;

}


/*====================================
REVIEW BOX
====================================*/

.review-box{

    padding:22px;

    border-radius:18px;

    background:#fcfaf5;

    border:1px dashed #d8ccb4;

}

.review-box h4{

    font-size:22px;

    margin-bottom:10px;

    color:#173830;

    font-family:"Playfair Display",serif;

}

.review-box p{

    font-size:14px;

    line-height:1.7;

    color:#69736d;

}


/*====================================
SUCCESS BOX
====================================*/

.success-box{

    padding:18px;

    border-radius:14px;

    background:#eef8f3;

    border:1px solid #cde8da;

    color:#0E6E4B;

    margin-top:18px;

}


/*====================================
WARNING BOX
====================================*/

.warning-box{

    padding:18px;

    border-radius:14px;

    background:#fff8eb;

    border:1px solid #efd999;

    color:#9b6d00;

}


/*====================================
TABLET
====================================*/

@media(max-width:992px){

    .buy-header h1{

        font-size:34px;

    }

    .buy-header p{

        font-size:16px;

    }

    .card-title{

        flex-direction:column;

        align-items:flex-start;

    }

    .card-title h2{

        font-size:24px;

    }

    .form-grid{

        grid-template-columns:1fr;

    }

    .buy-card{

        padding:24px;

    }

}


/*====================================
MOBILE
====================================*/

@media(max-width:768px){

    .buy-section{

        padding:40px 0;

    }

    .buy-header{

        text-align:center;

    }

    .buy-header h1{

        font-size:28px;

    }

    .buy-header p{

        font-size:15px;

        line-height:1.6;

    }

    .page-tag{

        font-size:11px;

        padding:8px 15px;

    }

    .progress-line{

        display:none;

    }

    .progress-items{

        gap:8px;

    }

    .step-circle{

        width:40px;

        height:40px;

        font-size:14px;

    }

    .progress-step span{

        font-size:10px;

        margin-top:6px;

    }

    .buy-card{

        padding:18px;

        border-radius:16px;

    }

    .title-icon{

        width:52px;

        height:52px;

    }

    .title-icon i{

        font-size:20px;

    }

    .card-title h2{

        font-size:22px;

    }

    .card-title p{

        font-size:14px;

    }

    .form-group input,
    .form-group select{

        height:44px;

        font-size:13px;

    }

    .form-group textarea{

        min-height:90px;

        font-size:13px;

    }

    .card-footer{

        flex-direction:column;

        align-items:stretch;

        gap:14px;

    }

    .next-btn,
    .prev-btn,
    .submit-btn{

        width:100%;

        min-width:100%;

    }

}


/*====================================
SMALL MOBILE
====================================*/

@media(max-width:480px){

    .buy-container{

        width:94%;

    }

    .buy-header h1{

        font-size:24px;

    }

    .buy-header p{

        font-size:14px;

    }

    .card-title h2{

        font-size:20px;

    }

    .title-icon{

        width:48px;

        height:48px;

    }

    .form-group label{

        font-size:13px;

    }

    .form-group input,
    .form-group select{

        height:42px;

        font-size:13px;

        padding:0 12px;

    }

    .form-group textarea{

        padding:12px;

    }

    .review-box{

        padding:16px;

    }

    .review-box h4{

        font-size:18px;

    }

    .review-box p{

        font-size:13px;

    }

}


/*=========================================================
PART 4
STEP 2 - YOUR PROJECT
=========================================================*/

#step2{

    animation:fadeSlide .35s ease;

}

#step2 .buy-card{

    max-width:760px;

    margin:0 auto;

    background:#fff;

    border:1px solid #e6dfd2;

    border-radius:22px;

    box-shadow:
        0 10px 35px rgba(0,0,0,.08);

    padding:34px 36px;

}

#step2 .card-title{

    display:block;

    border:none;

    padding:0;

    margin:0 0 24px;

}

#step2 .title-icon{

    display:none;

}

#step2 h2{

    margin:0;

    font-size:42px;

    line-height:1.1;

    color:#16362e;

    font-family:"Playfair Display",serif;

    font-weight:700;

}

#step2 .card-title p{

    margin-top:8px;

    color:#6b756f;

    font-size:15px;

    line-height:1.7;

}

#step2 .form-grid{

    display:grid;

    grid-template-columns:repeat(2,minmax(0,1fr));

    gap:22px;

    margin-bottom:18px;

}

#step2 .form-group{

    display:flex;

    flex-direction:column;

}

#step2 .form-group label{

    margin-bottom:8px;

    font-size:13px;

    font-weight:700;

    color:#1f3029;

}

#step2 input,
#step2 select{

    width:100%;

    height:56px;

    border:1px solid #d9d6cf;

    border-radius:10px;

    background:#fff;

    padding:0 18px;

    font-size:14px;

    color:#21342d;

    outline:none;

    transition:.30s;

}

#step2 input:focus,
#step2 select:focus{

    border-color:#0E6E4B;

    box-shadow:
        0 0 0 4px rgba(14,110,75,.10);

}

#step2 select{

    appearance:none;

    cursor:pointer;

    padding-right:48px;

    background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='18' height='18' fill='none' stroke='%230E6E4B' stroke-width='2' viewBox='0 0 24 24'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");

    background-repeat:no-repeat;

    background-position:right 16px center;

}

#step2 .card-footer{

    margin-top:28px;

    padding-top:0;

    border:none;

    display:flex;

    align-items:center;

    justify-content:space-between;

}

#step2 .prev-btn{

    background:transparent;

    border:none;

    color:#555;

    font-size:18px;

    font-weight:500;

    padding:0;

    min-width:auto;

    box-shadow:none;

}

#step2 .prev-btn:hover{

    color:#0E6E4B;

    background:none;

}

#step2 .next-btn{

    min-width:150px;

    height:46px;

    border-radius:4px;

    background:#0E4F43;

    color:#fff;

    font-size:14px;

    font-weight:700;

    border:none;

    box-shadow:none;

}

#step2 .next-btn:hover{

    background:#0b4037;

    transform:none;

}


/*==========================================
STEP 2 RESPONSIVE
==========================================*/

@media(max-width:768px){

    #step2 .buy-card{

        padding:22px;

    }

    #step2 h2{

        font-size:32px;

    }

    #step2 .form-grid{

        grid-template-columns:1fr;

        gap:16px;

    }

    #step2 .card-footer{

        flex-direction:column;

        gap:18px;

        align-items:stretch;

    }

    #step2 .prev-btn,
    #step2 .next-btn{

        width:100%;

    }

}


/*step 3*/
/*=========================================================
PREMIUM STEP 3
=========================================================*/

.premium-step3{

    max-width:860px;

    margin:0 auto;

    padding:36px;

    background:#fff;

    border-radius:24px;

    border:1px solid #e9dfcf;

    box-shadow:
        0 20px 60px rgba(0,0,0,.08);

}

.premium-step3 .card-title{

    display:flex;

    align-items:center;

    gap:18px;

    margin-bottom:28px;

    padding-bottom:20px;

    border-bottom:1px solid #ece6db;

}

.premium-step3 .title-icon{

    width:70px;

    height:70px;

    border-radius:20px;

    background:linear-gradient(135deg,#fff8ea,#f4ebd7);

    display:flex;

    align-items:center;

    justify-content:center;

}

.premium-step3 .title-icon i{

    font-size:30px;

    color:#0E6E4B;

}

.premium-step3 h2{

    margin:0;

    font-size:34px;

    color:#19352d;

    font-family:"Playfair Display",serif;

}

.premium-step3 p{

    margin-top:8px;

    color:#6c746f;

    font-size:15px;

}

.premium-step3 .form-grid{

    display:grid;

    grid-template-columns:repeat(2,minmax(0,1fr));

    gap:22px;

    margin-bottom:20px;

}

.premium-step3 .form-group{

    display:flex;

    flex-direction:column;

}

.premium-step3 label{

    margin-bottom:8px;

    font-size:13px;

    font-weight:700;

    color:#223730;

}

.premium-step3 input,
.premium-step3 select{

    height:56px;

    width:100%;

    padding:0 18px;

    border:1px solid #ddd5c8;

    border-radius:12px;

    background:#fff;

    font-size:14px;

    transition:.30s;

}

.premium-step3 textarea{

    width:100%;

    min-height:130px;

    padding:18px;

    border:1px solid #ddd5c8;

    border-radius:12px;

    resize:none;

    font-size:14px;

}

.premium-step3 input:focus,
.premium-step3 select:focus,
.premium-step3 textarea:focus{

    outline:none;

    border-color:#0E6E4B;

    box-shadow:0 0 0 4px rgba(14,110,75,.10);

}

.full-width{

    width:100%;

    margin-bottom:24px;

}

.premium-step3 .card-footer{

    margin-top:30px;

    display:flex;

    justify-content:space-between;

    align-items:center;

}

.premium-step3 .prev-btn{

    background:#fff;

    border:1px solid #d8d8d8;

    color:#444;

    border-radius:10px;

    padding:14px 22px;

    min-width:140px;

}

.premium-step3 .prev-btn:hover{

    background:#f5f5f5;

}

.premium-step3 .next-btn{

    background:#0E4F43;

    color:#fff;

    border:none;

    border-radius:10px;

    padding:14px 30px;

    min-width:180px;

    box-shadow:0 10px 25px rgba(14,79,67,.20);

}

.premium-step3 .next-btn:hover{

    background:#0a4037;

    transform:translateY(-2px);

}

@media(max-width:768px){

.premium-step3{

padding:22px;

}

.premium-step3 h2{

font-size:28px;

}

.premium-step3 .form-grid{

grid-template-columns:1fr;

gap:18px;

}

.premium-step3 .card-footer{

flex-direction:column;

gap:16px;

}

.premium-step3 .prev-btn,
.premium-step3 .next-btn{

width:100%;

}

}
/**/

/*==================================================
SELECT2 & VALIDATION ERROR STYLES
==================================================*/

.req-star {
    color: #e53935;
    font-weight: bold;
    margin-left: 2px;
}

.opt-span {
    color: #888;
    font-size: 11px;
    font-weight: normal;
    margin-left: 4px;
}

.text-danger {
    color: #dc3545 !important;
    font-size: 13px !important;
    margin-top: 5px !important;
    display: block !important;
    font-weight: 500 !important;
}

.input-error {
    border-color: #dc3545 !important;
    background-color: #fff8f8 !important;
    box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.12) !important;
}

/* HIDE ORIGINAL HTML NATIVE SELECT WHEN SELECT2 IS ACTIVE */
select.select2-hidden-accessible,
.form-group select.select2-hidden-accessible {
    border: 0 !important;
    clip: rect(0, 0, 0, 0) !important;
    height: 1px !important;
    margin: -1px !important;
    overflow: hidden !important;
    padding: 0 !important;
    position: absolute !important;
    width: 1px !important;
    white-space: nowrap !important;
}

/* SELECT2 CONTAINER - SLEEK DYNAMIC HEIGHT MATCHING INPUTS */
.select2-container {
    width: 100% !important;
    display: block !important;
}

.select2-container--default .select2-selection--multiple {
    background-color: #efebe4 !important;
    border: 1px solid #dcd5c9 !important;
    border-radius: 14px !important;
    min-height: 50px !important;
    height: auto !important;
    padding: 3px 10px !important;
    font-family: inherit !important;
    font-size: 15px !important;
    color: #17352d !important;
    display: flex !important;
    align-items: center !important;
    flex-wrap: wrap !important;
    cursor: pointer !important;
    box-shadow: none !important;
}

.select2-container--default.select2-container--focus .select2-selection--multiple {
    background-color: #ffffff !important;
    border-color: #17352d !important;
    box-shadow: 0 0 0 3px rgba(23, 53, 45, 0.12) !important;
}

.select2-container--default .select2-selection--multiple .select2-selection__rendered {
    display: flex !important;
    flex-wrap: wrap !important;
    align-items: center !important;
    gap: 4px !important;
    padding: 0 !important;
    margin: 0 !important;
    width: 100% !important;
}

/* PILL TAGS - COLOR #0E6E4B WITH DIVIDER | AND ABSOLUTE RIGHT CROSS × */
.select2-container--default .select2-selection--multiple .select2-selection__choice {
    position: relative !important;
    background-color: #0E6E4B !important;
    border: none !important;
    color: #ffffff !important;
    border-radius: 20px !important;
    padding: 4px 28px 4px 12px !important; /* Right padding 28px for cross */
    font-size: 13px !important;
    font-weight: 500 !important;
    display: inline-flex !important;
    align-items: center !important;
    margin: 3px 4px 3px 0 !important;
    box-shadow: 0 2px 5px rgba(14, 110, 75, 0.18) !important;
}

/* PILL TEXT ON LEFT */
.select2-container--default .select2-selection--multiple .select2-selection__choice__display {
    color: #ffffff !important;
    padding-right: 0 !important;
}

/* REMOVE CROSS × PINNED ABSOLUTE TO THE RIGHT WITH VERTICAL DIVIDER LINE | */
.select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
    position: absolute !important;
    right: 8px !important;
    left: auto !important;
    top: 50% !important;
    transform: translateY(-50%) !important;
    color: #ffffff !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    margin: 0 !important;
    padding: 0 0 0 6px !important;
    border: none !important;
    border-left: 1px solid rgba(255, 255, 255, 0.4) !important; /* Divider Line | */
    background: transparent !important;
    cursor: pointer !important;
    line-height: 1 !important;
    display: inline-block !important;
    float: none !important;
}

.select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
    background-color: transparent !important;
    color: #ffcccc !important;
}

/* INLINE SEARCH FIELD COMPACT HEIGHT */
.select2-container--default .select2-search--inline {
    display: inline-block !important;
    margin: 0 !important;
    padding: 0 !important;
}

.select2-container--default .select2-search--inline .select2-search__field {
    min-height: 24px !important;
    height: 24px !important;
    max-height: 24px !important;
    resize: none !important;
    background: transparent !important;
    border: none !important;
    outline: none !important;
    box-shadow: none !important;
    padding: 0 4px !important;
    margin: 0 !important;
    font-size: 14px !important;
    color: #17352d !important;
}

/* DROPDOWN MENU */
.select2-dropdown {
    background-color: #ffffff !important;
    border: 1px solid #e3dcce !important;
    border-radius: 14px !important;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12) !important;
    overflow: hidden !important;
    z-index: 99999 !important;
    margin-top: 4px !important;
}

.select2-results__option {
    padding: 10px 16px !important;
    font-size: 14px !important;
    color: #222222 !important;
    border-bottom: 1px solid #f4f0e8 !important;
}

.select2-results__option:last-child {
    border-bottom: none !important;
}

.select2-results__option--highlighted[aria-selected] {
    background-color: #0E6E4B !important;
    color: #ffffff !important;
    font-weight: 500 !important;
}

.select2-results__option[aria-selected="true"] {
    background-color: #e6ded0 !important;
    color: #0E6E4B !important;
    font-weight: 600 !important;
}
</style>