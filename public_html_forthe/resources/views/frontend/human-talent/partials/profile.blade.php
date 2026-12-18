<style>
    /*==================================================
PROFILE PAGE
==================================================*/

.candidate-profile-section{

    background:#F8F3EB;

    min-height:100vh;

    padding:30px 20px 70px;

}

.candidate-profile-container{

    max-width:980px;

    margin:auto;

}

/*==================================================
BREADCRUMB
==================================================*/

.candidate-breadcrumb{

    display:flex;

    align-items:center;

    gap:8px;

    margin-bottom:12px;

    font-size:13px;

    color:#8B8175;

}

.candidate-breadcrumb i{

    font-size:11px;

}

/*==================================================
HEADER
==================================================*/

.candidate-header{

    display:flex;

    justify-content:space-between;

    align-items:flex-start;

    margin-bottom:20px;

}

.candidate-label{

    display:block;

    font-size:11px;

    text-transform:uppercase;

    letter-spacing:2px;

    color:#C1713A;

    margin-bottom:8px;

}

.candidate-header h1{

    font-size:44px;

    font-family:"Playfair Display",serif;

    color:#231F1B;

    margin:0;

}

.candidate-header-right{

    text-align:right;

}

.candidate-status{

    display:inline-block;

    background:#EAF5EC;

    color:#245F46;

    padding:6px 16px;

    border-radius:30px;

    font-size:12px;

    font-weight:700;

}

.candidate-header-right small{

    display:block;

    margin-top:8px;

    color:#867C71;

    font-size:12px;

}

/*==================================================
CARD
==================================================*/

.candidate-card{

    background:#fff;

    border:1px solid #E3D5C4;

    border-radius:18px;

    padding:30px;

    box-shadow:0 10px 35px rgba(0,0,0,.06);

}

/*==================================================
STEPPER
==================================================*/

.candidate-stepper{

    display:flex;

    justify-content:space-between;

    align-items:center;

    margin-bottom:35px;

}

.candidate-step{

    display:flex;

    align-items:center;

    gap:8px;

}

.candidate-step span{

    width:28px;

    height:28px;

    border-radius:50%;

    background:#EFE8DE;

    display:flex;

    align-items:center;

    justify-content:center;

    font-size:12px;

    font-weight:700;

    color:#7B7266;

}

.candidate-step label{

    font-size:13px;

    font-weight:600;

    color:#7A7065;

}

.candidate-step.active span{

    background:#C8743A;

    color:#fff;

}

.candidate-step.active label{

    color:#222;

}

/*==================================================
FORM
==================================================*/

.candidate-form-grid{

    display:grid;

    grid-template-columns:repeat(2,1fr);

    gap:22px 18px;

}

.candidate-form-group{

    display:flex;

    flex-direction:column;

}

.candidate-form-group label{

    font-size:13px;

    font-weight:700;

    margin-bottom:8px;

    color:#61584C;

}

.candidate-form-group input,

.candidate-form-group select{

    height:48px;

    border:1px solid #D9CCBC;

    border-radius:10px;

    padding:0 14px;

    background:#fff;

    font-size:14px;

    color:#444;

}

.candidate-form-group input:focus,

.candidate-form-group select:focus{

    outline:none;

    border-color:#184C3A;

    box-shadow:0 0 0 3px rgba(24,76,58,.08);

}

/*==================================================
CONFIDENTIAL
==================================================*/

.candidate-confidential{

    margin-top:28px;

    display:flex;

    gap:14px;

    align-items:center;

    border:1px solid #184C3A;

    border-radius:12px;

    padding:18px;

    background:#F8FBF9;

}

.candidate-confidential-icon{

    width:36px;

    height:36px;

    border-radius:50%;

    background:#EAF5EC;

    display:flex;

    align-items:center;

    justify-content:center;

    color:#184C3A;

    flex-shrink:0;

}

.candidate-confidential strong{

    display:block;

    margin-bottom:4px;

    color:#184C3A;

    font-size:14px;

}

.candidate-confidential p{

    margin:0;

    color:#666;

    font-size:13px;

    line-height:1.6;

}

/*==================================================
FOOTER
==================================================*/

.candidate-footer{

    margin-top:28px;

    display:flex;

    justify-content:space-between;

    align-items:center;

}

.candidate-footer-right{

    display:flex;

    gap:10px;

}

.candidate-btn-light,

.candidate-btn-outline,

.candidate-btn-primary{

    height:42px;

    border-radius:10px;

    padding:0 18px;

    border:none;

    font-size:13px;

    font-weight:600;

    cursor:pointer;

}

.candidate-btn-light{

    background:#F3EFE8;

    border:1px solid #DDD0C2;

}

.candidate-btn-outline{

    background:#fff;

    border:1px solid #DDD0C2;

}

.candidate-btn-primary{

    background:#184C3A;

    color:#fff;

}

.candidate-btn-primary:hover{

    background:#123A2D;

}

/*==================================================
RESPONSIVE
==================================================*/

@media(max-width:768px){

.candidate-header{

    flex-direction:column;

    gap:18px;

}

.candidate-form-grid{

    grid-template-columns:1fr;

}

.candidate-stepper{

    overflow:auto;

    gap:20px;

}

.candidate-footer{

    flex-direction:column;

    gap:15px;

}

.candidate-footer-right{

    width:100%;

    flex-direction:column;

}

.candidate-btn-light,

.candidate-btn-outline,

.candidate-btn-primary{

    width:100%;

}

}



/* step2  */

/*==================================================
STEP 2 - CAREER
==================================================*/

.career-section{

    margin-bottom:28px;

}

.career-title{

    text-align:center;

    font-size:14px;

    font-weight:700;

    color:#5E554A;

    margin-bottom:12px;

}

.career-chip-group{

    display:flex;

    justify-content:center;

    align-items:center;

    flex-wrap:wrap;

    gap:8px;

    max-width:780px;

    margin:0 auto;

}

.career-chip{

    height:30px;

    padding:0 14px;

    border:1px solid #D8CCBC;

    background:#fff;

    border-radius:9px;

    font-size:12px;

    font-weight:600;

    color:#696154;

    cursor:pointer;

    transition:.30s;

}

.career-chip:hover{

    border-color:#184C3A;

    color:#184C3A;

}

.career-chip.active{

    background:#EEF5F1;

    border-color:#184C3A;

    color:#184C3A;

}

.career-note{

    margin-top:10px;

    text-align:center;

    font-size:11px;

    color:#9A9186;

}

/*==================================================
FORM GRID
==================================================*/

.career-grid{

    display:grid;

    grid-template-columns:repeat(2,1fr);

    gap:18px 22px;

    margin-top:20px;

}

.career-field{

    display:flex;

    flex-direction:column;

}

.career-field label{

    text-align:center;

    margin-bottom:8px;

    font-size:12px;

    font-weight:700;

    color:#665C50;

}

.career-field select{

    width:100%;

    height:40px;

    border:1px solid #DCCFBE;

    border-radius:10px;

    background:#fff;

    padding:0 14px;

    font-size:13px;

    color:#444;

    transition:.25s;

}

.career-field select:focus{

    outline:none;

    border-color:#184C3A;

    box-shadow:0 0 0 3px rgba(24,76,58,.08);

}

/*==================================================
EXPERIENCE TAGS
==================================================*/

.experience-section{

    margin-top:22px;

}

.experience-section .career-chip{

    min-width:auto;

}
/*  */


/*=========================================
STEP 2 PREMIUM CHIPS
=========================================*/

.career-chip-group{
    display:flex;
    flex-wrap:wrap;
    justify-content:center;
    gap:12px;
    margin-top:18px;
}

.career-chip{
    padding:12px 18px;
    min-height:44px;
    border:1px solid #DDD5C8;
    border-radius:12px;
    background:#fff;
    color:#5F564B;
    font-size:13px;
    font-weight:600;
    cursor:pointer;
    transition:all .30s ease;
    box-shadow:0 2px 8px rgba(0,0,0,.04);
}

.career-chip:hover{
    transform:translateY(-2px);
    border-color:#184C3A;
    color:#184C3A;
    box-shadow:0 10px 22px rgba(24,76,58,.12);
}

.career-chip.active{
    background:#184C3A;
    color:#fff;
    border-color:#184C3A;
    box-shadow:0 12px 24px rgba(24,76,58,.25);
}

/*=========================================
STEP 2 FOOTER
=========================================*/

.profile-footer{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-top:40px;
    padding-top:24px;
    border-top:1px solid #ECE3D8;
}

.footer-right{
    display:flex;
    gap:14px;
}

/* Back */

.btn-light{
    height:46px;
    padding:0 22px;
    border-radius:12px;
    border:1px solid #DED3C6;
    background:#F8F5F0;
    color:#5A5247;
    font-size:14px;
    font-weight:700;
    transition:.30s;
}

.btn-light:hover{
    background:#ECE5DA;
}

/* Save */

.btn-outline{
    height:46px;
    padding:0 24px;
    border-radius:12px;
    border:1px solid #DCCFBE;
    background:#fff;
    color:#555;
    font-size:14px;
    font-weight:700;
    transition:.30s;
}

.btn-outline:hover{
    border-color:#184C3A;
    color:#184C3A;
}

/* Continue */

.btn-primary{
    height:46px;
    padding:0 30px;
    border:none;
    border-radius:12px;
    background:linear-gradient(135deg,#184C3A,#2A7A5C);
    color:#fff;
    font-size:14px;
    font-weight:700;
    display:flex;
    align-items:center;
    gap:10px;
    cursor:pointer;
    transition:.30s;
    box-shadow:0 12px 25px rgba(24,76,58,.25);
}

.btn-primary:hover{
    transform:translateY(-2px);
    box-shadow:0 18px 30px rgba(24,76,58,.35);
}

.btn-primary i{
    transition:.30s;
}

.btn-primary:hover i{
    transform:translateX(4px);
}


/* step3 */

/*==================================================
STEP 3 - SYSTEM
==================================================*/

.system-header{
    text-align:center;
    margin-bottom:18px;
}

.system-header h3{
    font-size:15px;
    font-weight:700;
    color:#5E564B;
    margin:0;
}

/*====================================
SYSTEM OPTIONS
====================================*/

.system-option-list{
    display:flex;
    flex-direction:column;
    gap:10px;
}

.system-option{
    position:relative;
    display:flex;
    align-items:center;
    gap:14px;
    min-height:48px;
    padding:0 18px;
    background:#fff;
    border:1px solid #DDD2C4;
    border-radius:12px;
    cursor:pointer;
    transition:.30s;
}

.system-option:hover{
    border-color:#184C3A;
    transform:translateY(-1px);
    box-shadow:0 8px 20px rgba(0,0,0,.05);
}

.system-option input{
    display:none;
}

.system-radio{
    width:16px;
    height:16px;
    border-radius:50%;
    border:2px solid #B8AA97;
    position:relative;
    flex-shrink:0;
    transition:.30s;
}

.system-radio::after{
    content:"";
    position:absolute;
    width:8px;
    height:8px;
    border-radius:50%;
    background:#184C3A;
    left:50%;
    top:50%;
    transform:translate(-50%,-50%) scale(0);
    transition:.25s;
}

.system-option.active{
    border:2px solid #184C3A;
    background:#FCFEFD;
    box-shadow:0 10px 24px rgba(24,76,58,.08);
}

.system-option.active .system-radio{
    border-color:#184C3A;
}

.system-option.active .system-radio::after{
    transform:translate(-50%,-50%) scale(1);
}

.system-text{
    font-size:14px;
    color:#4E473E;
    line-height:1.4;
}

.system-text strong{
    font-weight:600;
    color:#61584E;
}
/*==================================================
STEP 3 TAGS
==================================================*/

.system-tags-section{

    margin-top:28px;
    text-align:center;

}

.system-tag-title{

    font-size:14px;
    font-weight:700;
    color:#5E564B;
    margin-bottom:16px;

}

.system-tag-group{

    display:flex;
    flex-wrap:wrap;
    justify-content:center;
    gap:10px;

}

.system-tag{

    padding:10px 16px;
    background:#fff;
    border:1px solid #D9CEBF;
    border-radius:10px;
    color:#665E53;
    font-size:13px;
    font-weight:600;
    cursor:pointer;
    transition:.30s;
    white-space:nowrap;

}

.system-tag:hover{

    border-color:#184C3A;
    color:#184C3A;
    transform:translateY(-2px);

}

.system-tag.active{

    background:#EEF8F3;
    color:#184C3A;
    border-color:#184C3A;
    box-shadow:0 8px 18px rgba(24,76,58,.12);

}

.system-note{

    margin-top:14px;
    font-size:12px;
    color:#9A9186;

}


/*==================================================
FOOTER
==================================================*/

.profile-footer{

    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-top:35px;
    padding-top:24px;
    border-top:1px solid #E8DDD0;

}

.footer-right{

    display:flex;
    gap:12px;

}


/*==================================================
RESPONSIVE
==================================================*/

@media(max-width:768px){

    .system-option{

        padding:14px;

    }

    .system-text{

        font-size:13px;

    }

    .profile-footer{

        flex-direction:column;
        gap:15px;

    }

    .footer-right{

        width:100%;
        flex-direction:column;

    }

    .btn-light,
    .btn-outline,
    .btn-primary{

        width:100%;

    }

    .system-tag-group{

        justify-content:flex-start;

    }

}


/* step4 */
/*==================================================
STEP 4 - WORK STYLE
==================================================*/

.workstyle-header{
    text-align:center;
    margin-bottom:26px;
}

.workstyle-header h3{
    margin:0;
    font-size:15px;
    font-weight:600;
    color:#777065;
}


/*=========================================
GRID
=========================================*/

.workstyle-grid{
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:22px;
}

.workstyle-column{
    display:flex;
    flex-direction:column;
    gap:20px;
}


/*=========================================
SLIDER CARD
=========================================*/

.slider-card{
    display:flex;
    flex-direction:column;
}

.slider-card label{
    text-align:center;
    font-size:13px;
    font-weight:700;
    color:#645C50;
    margin-bottom:10px;
}


/*=========================================
RANGE SLIDER
=========================================*/

.style-slider{

    -webkit-appearance:none;
    appearance:none;

    width:100%;
    height:4px;

    background:#D5D0C8;

    border-radius:30px;

    outline:none;

}


/* Chrome */

.style-slider::-webkit-slider-runnable-track{

    height:4px;
    background:#D5D0C8;
    border-radius:30px;

}

.style-slider::-webkit-slider-thumb{

    -webkit-appearance:none;
    appearance:none;

    width:14px;
    height:14px;

    border-radius:50%;

    background:#184C3A;

    border:2px solid #184C3A;

    cursor:pointer;

    margin-top:-5px;

    box-shadow:0 3px 8px rgba(24,76,58,.25);

    transition:.25s;

}

.style-slider::-webkit-slider-thumb:hover{

    transform:scale(1.15);

}


/* Firefox */

.style-slider::-moz-range-track{

    height:4px;
    background:#D5D0C8;
    border-radius:30px;

}

.style-slider::-moz-range-thumb{

    width:14px;
    height:14px;

    border:none;

    border-radius:50%;

    background:#184C3A;

    cursor:pointer;

}

/*==================================================
STEP 4 LABELS
==================================================*/

.slider-labels{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-top:8px;
}

.slider-labels span{
    font-size:11px;
    font-weight:600;
    color:#A0978B;
    line-height:1.3;
}


/*==================================================
GREEN PROGRESS
==================================================*/

.style-slider{
    background:linear-gradient(to right,#184C3A 0%,#184C3A 50%,#D8D4CC 50%,#D8D4CC 100%);
}


/*==================================================
FOOTER
==================================================*/

#step4 .profile-footer{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-top:34px;
    padding-top:22px;
    border-top:1px solid #E9E1D6;
}

#step4 .footer-right{
    display:flex;
    gap:12px;
}


/*==================================================
BUTTONS
==================================================*/

#step4 .btn-light,
#step4 .btn-outline,
#step4 .btn-primary{
    height:44px;
}

#step4 .btn-primary{
    min-width:120px;
}


/*==================================================
RESPONSIVE
==================================================*/

@media(max-width:991px){

    .workstyle-grid{
        grid-template-columns:1fr;
        gap:18px;
    }

}

@media(max-width:768px){

    .slider-card label{
        font-size:13px;
    }

    .slider-labels span{
        font-size:10px;
    }

    #step4 .profile-footer{
        flex-direction:column;
        gap:15px;
    }

    #step4 .footer-right{
        width:100%;
        flex-direction:column;
    }

    #step4 .btn-light,
    #step4 .btn-outline,
    #step4 .btn-primary{
        width:100%;
    }

}


/* step5 */
/*==================================================
STEP 5 - PREFERENCES
==================================================*/

.preference-header{
    text-align:center;
    margin-bottom:18px;
}

.preference-header h3{
    margin:0;
    font-size:15px;
    font-weight:700;
    color:#5E564B;
}


/*=========================================
PROPERTY CHIPS
=========================================*/

.property-chip-group{
    display:flex;
    flex-wrap:wrap;
    justify-content:center;
    gap:10px;
    max-width:820px;
    margin:0 auto;
}

.property-chip{
    padding:10px 18px;
    background:#fff;
    border:1px solid #D8CDBF;
    border-radius:10px;
    color:#665E53;
    font-size:13px;
    font-weight:600;
    cursor:pointer;
    transition:.30s;
    line-height:1;
}

.property-chip:hover{
    border-color:#184C3A;
    color:#184C3A;
    transform:translateY(-2px);
    box-shadow:0 8px 18px rgba(24,76,58,.08);
}

.property-chip.active{
    background:#EEF8F3;
    border:2px solid #184C3A;
    color:#184C3A;
    box-shadow:0 8px 18px rgba(24,76,58,.12);
}


/*=========================================
NOTE
=========================================*/

.preference-note{
    margin-top:10px;
    text-align:center;
    font-size:12px;
    color:#9A9186;
}

/*==================================================
TOP 2 SECTION
==================================================*/

.top-choice-section{
    margin-top:28px;
    text-align:center;
}

.top-choice-title{
    margin:0 0 18px;
    font-size:15px;
    font-weight:700;
    color:#5F564A;
}

.top-choice-selected{
    display:flex;
    justify-content:center;
    gap:10px;
    flex-wrap:wrap;
}

.top-choice-chip{
    padding:10px 18px;
    border-radius:10px;
    border:2px solid #184C3A;
    background:#EEF8F3;
    color:#184C3A;
    font-size:13px;
    font-weight:700;
}

.top-choice-note{
    margin-top:14px;
    font-size:12px;
    color:#A1998D;
}


/*==================================================
FOOTER
==================================================*/

#step5 .profile-footer{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-top:34px;
    padding-top:24px;
    border-top:1px solid #E8DED2;
}

#step5 .footer-right{
    display:flex;
    gap:12px;
}


/*==================================================
RESPONSIVE
==================================================*/

@media(max-width:768px){

    .property-chip-group{
        justify-content:flex-start;
    }

    .top-choice-selected{
        justify-content:flex-start;
    }

    #step5 .profile-footer{
        flex-direction:column;
        gap:15px;
    }

    #step5 .footer-right{
        width:100%;
        flex-direction:column;
    }

    #step5 .btn-light,
    #step5 .btn-outline,
    #step5 .btn-primary{
        width:100%;
    }

}
/*  */

/* step6 */
/*==================================================
STEP 6 - GROWTH
==================================================*/

.growth-header{
    text-align:center;
    margin-bottom:24px;
}

.growth-header h3{
    margin:0;
    font-size:15px;
    font-weight:700;
    color:#5D554A;
}


/*=========================================
TOP GRID
=========================================*/

.growth-grid{
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:18px;
    margin-bottom:24px;
}

.growth-field{
    display:flex;
    flex-direction:column;
}

.growth-field label{
    text-align:center;
    margin-bottom:8px;
    font-size:12px;
    font-weight:700;
    color:#6A6155;
}

.growth-field input{
    width:100%;
    height:44px;
    padding:0 16px;
    border:1px solid #DCCFBE;
    border-radius:10px;
    background:#fff;
    color:#444;
    font-size:13px;
    transition:.30s;
}

.growth-field input:focus{
    outline:none;
    border-color:#184C3A;
    box-shadow:0 0 0 3px rgba(24,76,58,.08);
}


/*=========================================
SECTION
=========================================*/

.growth-section{
    margin-top:20px;
}

.growth-title{
    text-align:center;
    margin-bottom:12px;
    font-size:14px;
    font-weight:700;
    color:#5F564B;
}


/*=========================================
CHIPS
=========================================*/

.growth-chip-group{
    display:flex;
    justify-content:center;
    flex-wrap:wrap;
    gap:8px;
}

.growth-chip{
    padding:9px 16px;
    border:1px solid #D8CCBC;
    background:#fff;
    border-radius:10px;
    color:#655C50;
    font-size:12px;
    font-weight:600;
    cursor:pointer;
    transition:.30s;
}

.growth-chip:hover{
    border-color:#184C3A;
    color:#184C3A;
    transform:translateY(-2px);
    box-shadow:0 8px 18px rgba(24,76,58,.08);
}

.growth-chip.active{
    background:#EEF8F3;
    border:2px solid #184C3A;
    color:#184C3A;
    box-shadow:0 8px 18px rgba(24,76,58,.12);
}

.growth-note{
    margin-top:10px;
    text-align:center;
    font-size:11px;
    color:#A1988D;
}

/*==================================================
TEXTAREA
==================================================*/

.growth-message{
    margin-top:24px;
}

.growth-message label{
    display:block;
    text-align:center;
    margin-bottom:10px;
    font-size:13px;
    font-weight:700;
    color:#5F564B;
}

.growth-message textarea{
    width:100%;
    min-height:110px;
    resize:vertical;
    padding:14px 16px;
    border:1px solid #DCCFBE;
    border-radius:12px;
    background:#fff;
    color:#444;
    font-size:13px;
    line-height:1.7;
    transition:.30s;
    font-family:inherit;
}

.growth-message textarea:focus{
    outline:none;
    border-color:#184C3A;
    box-shadow:0 0 0 3px rgba(24,76,58,.08);
}


/*==================================================
FOOTER
==================================================*/

#step6 .profile-footer{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-top:30px;
    padding-top:22px;
    border-top:1px solid #E8DED2;
}

#step6 .footer-right{
    display:flex;
    gap:12px;
}


/*==================================================
BUTTONS
==================================================*/

#step6 .btn-light,
#step6 .btn-outline,
#step6 .btn-primary{
    height:46px;
}

#step6 .btn-primary{
    min-width:120px;
}


/*==================================================
RESPONSIVE
==================================================*/

@media(max-width:991px){

    .growth-grid{
        grid-template-columns:1fr;
    }

}

@media(max-width:768px){

    .growth-chip-group{
        justify-content:flex-start;
    }

    .growth-message textarea{
        min-height:130px;
    }

    #step6 .profile-footer{
        flex-direction:column;
        gap:15px;
    }

    #step6 .footer-right{
        width:100%;
        flex-direction:column;
    }

    #step6 .btn-light,
    #step6 .btn-outline,
    #step6 .btn-primary{
        width:100%;
    }

}
/*  */


/* step 7  */

/*==================================================
STEP 7 - PRIVACY
==================================================*/

.privacy-header{
    text-align:center;
    margin-bottom:18px;
}

.privacy-header h3{
    margin:0;
    font-size:15px;
    font-weight:700;
    color:#5F564B;
}


/*==================================================
TOGGLE LIST
==================================================*/

.privacy-toggle-list{
    margin-bottom:18px;
}

.privacy-toggle-item{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:13px 0;
}

.privacy-toggle-item span{
    font-size:13px;
    color:#5E564B;
    font-weight:600;
}


/*==================================================
IOS SWITCH
==================================================*/

.privacy-switch{
    position:relative;
    width:48px;
    height:26px;
    display:inline-block;
}

.privacy-switch input{
    display:none;
}

.privacy-slider{

    position:absolute;
    inset:0;

    background:#D7CCBE;

    border-radius:30px;

    cursor:pointer;

    transition:.30s;

}

.privacy-slider:before{

    content:"";

    position:absolute;

    width:20px;
    height:20px;

    left:3px;
    top:3px;

    background:#fff;

    border-radius:50%;

    transition:.30s;

    box-shadow:0 3px 8px rgba(0,0,0,.12);

}

.privacy-switch input:checked + .privacy-slider{

    background:#184C3A;

}

.privacy-switch input:checked + .privacy-slider:before{

    transform:translateX(22px);

}


/*==================================================
DIVIDER
==================================================*/

.privacy-divider{

    margin:18px 0;

    border-top:1px solid #E6DBCF;

}

.visibility-title{

    text-align:center;

    font-size:13px;

    font-weight:700;

    color:#6B6256;

    margin-bottom:18px;

}

/*==================================================
VISIBILITY OPTIONS
==================================================*/

.visibility-options{

    display:flex;
    flex-direction:column;
    gap:10px;
    margin-bottom:22px;

}

.visibility-card{

    position:relative;

    display:flex;
    align-items:center;
    gap:14px;

    padding:15px 18px;

    background:#fff;

    border:1px solid #DDD2C3;

    border-radius:12px;

    cursor:pointer;

    transition:.30s;

}

.visibility-card:hover{

    border-color:#184C3A;
    transform:translateY(-1px);
    box-shadow:0 8px 18px rgba(24,76,58,.08);

}

.visibility-card input{

    display:none;

}

.visibility-radio{

    width:18px;
    height:18px;

    border-radius:50%;

    border:2px solid #CDBEA9;

    position:relative;

    flex-shrink:0;

}

.visibility-radio::after{

    content:"";

    position:absolute;

    width:8px;
    height:8px;

    background:#184C3A;

    border-radius:50%;

    left:50%;
    top:50%;

    transform:translate(-50%,-50%) scale(0);

    transition:.25s;

}

.visibility-card.active{

    border:2px solid #184C3A;

    background:#F7FCF9;

}

.visibility-card.active .visibility-radio{

    border-color:#184C3A;

}

.visibility-card.active .visibility-radio::after{

    transform:translate(-50%,-50%) scale(1);

}

.visibility-content{

    display:flex;
    flex-direction:column;
    gap:4px;

}

.visibility-content strong{

    font-size:13px;
    color:#234537;

}

.visibility-content small{

    color:#7A7167;
    font-size:12px;
    line-height:1.6;

}


/*==================================================
CONSENT
==================================================*/

.privacy-consent{

    display:flex;
    align-items:flex-start;
    gap:14px;

    padding:16px;

    border:2px solid #184C3A;

    background:#F7FCF9;

    border-radius:12px;

    cursor:pointer;

    margin-bottom:26px;

}

.privacy-consent input{

    display:none;

}

.privacy-check{

    width:18px;
    height:18px;

    border-radius:50%;

    border:2px solid #184C3A;

    background:#184C3A;

    position:relative;

    flex-shrink:0;

    margin-top:2px;

}

.privacy-check::after{

    content:"✓";

    color:#fff;

    font-size:11px;

    position:absolute;

    left:50%;
    top:50%;

    transform:translate(-50%,-55%);

}

.privacy-consent-text strong{

    display:block;

    font-size:13px;

    color:#234537;

    margin-bottom:6px;

    line-height:1.5;

}

.privacy-consent-text small{

    color:#7B7267;

    font-size:12px;

    line-height:1.6;

}


/*==================================================
FOOTER
==================================================*/

#step7 .profile-footer{

    display:flex;
    justify-content:space-between;
    align-items:center;

    border-top:1px solid #E7DDD2;

    padding-top:22px;

}

#step7 .footer-right{

    display:flex;
    gap:12px;

}


/*==================================================
RESPONSIVE
==================================================*/

@media(max-width:768px){

    .privacy-toggle-item{

        gap:12px;

    }

    .privacy-toggle-item span{

        font-size:12px;

    }

    .visibility-card{

        padding:14px;

    }

    #step7 .profile-footer{

        flex-direction:column;
        gap:15px;

    }

    #step7 .footer-right{

        width:100%;
        flex-direction:column;

    }

    #step7 .btn-light,
    #step7 .btn-outline,
    #step7 .btn-primary{

        width:100%;

    }

}
/*  */
    </style>



<section class="candidate-profile-section">

    <div class="candidate-profile-container">

        <!-- ========================= -->
        <!-- Breadcrumb -->
        <!-- ========================= -->

        <div class="candidate-breadcrumb">

            <span>Candidate</span>

            <i class="fa-solid fa-angle-right"></i>

            <span>Profile</span>

        </div>


        <!-- ========================= -->
        <!-- Header -->
        <!-- ========================= -->

        <div class="candidate-header">

            <div class="candidate-header-left">

                <span class="candidate-label">

                    Leadership Profile • Editing

                </span>

                <h1>

                    Your confidential profile

                </h1>

            </div>


            <div class="candidate-header-right">

                <span class="candidate-status">

                    Completed

                </span>

                <small>

                    14% through

                </small>

            </div>

        </div>


        <!-- ========================= -->
        <!-- Main Card -->
        <!-- ========================= -->

        <div class="candidate-card">


            <!-- ========================= -->
            <!-- Step Navigation -->
            <!-- ========================= -->

            <div class="candidate-stepper">

                <div class="candidate-step active">

                    <span>1</span>

                    <label>Basics</label>

                </div>

                <div class="candidate-step">

                    <span>2</span>

                    <label>Career</label>

                </div>

                <div class="candidate-step">

                    <span>3</span>

                    <label>System</label>

                </div>

                <div class="candidate-step">

                    <span>4</span>

                    <label>Work Style</label>

                </div>

                <div class="candidate-step">

                    <span>5</span>

                    <label>Preferences</label>

                </div>

                <div class="candidate-step">

                    <span>6</span>

                    <label>Growth</label>

                </div>

                <div class="candidate-step">

                    <span>7</span>

                    <label>Privacy</label>

                </div>

            </div>


            <!-- ========================= -->
            <!-- Step 1 -->
            <!-- ========================= -->

            <div id="step1" class="profile-step active-step">

                <form>

                    <div class="candidate-form-grid">


                        <div class="candidate-form-group">

                            <label>

                                Name

                            </label>

                            <input
                                type="text"
                                placeholder="Raghav Sharma">

                        </div>


                        <div class="candidate-form-group">

                            <label>

                                Current role

                            </label>

                            <select>

                                <option>

                                    Front Office Manager

                                </option>

                            </select>

                        </div>



                        <div class="candidate-form-group">

                            <label>

                                Current city

                            </label>

                            <input
                                type="text"
                                placeholder="Indore">

                        </div>



                        <div class="candidate-form-group">

                            <label>

                                Preferred location

                            </label>

                            <select>

                                <option>

                                    Select...

                                </option>

                            </select>

                        </div>



                        <div class="candidate-form-group">

                            <label>

                                Department

                            </label>

                            <input
                                type="text"
                                placeholder="Front Office">

                        </div>



                        <div class="candidate-form-group">

                            <label>

                                Years in hospitality

                            </label>

                            <select>

                                <option>

                                    Select...

                                </option>

                            </select>

                        </div>



                        <div class="candidate-form-group">

                            <label>

                                Notice period

                            </label>

                            <input
                                type="text"
                                placeholder="30 Days">

                        </div>



                        <div class="candidate-form-group">

                            <label>

                                Compensation expectation

                            </label>

                            <select>

                                <option>

                                    Select...

                                </option>

                            </select>

                        </div>

                    </div>


                    <!-- Confidential -->

                    <div class="candidate-confidential">

                        <div class="candidate-confidential-icon">

                            <i class="fa-solid fa-shield-halved"></i>

                        </div>

                        <div>

                            <strong>

                                Confidential search mode.

                            </strong>

                            <p>

                                My current employer should not be contacted and my identity remains hidden until I approve a share.

                            </p>

                        </div>

                    </div>


                    <!-- Footer -->

                    <div class="candidate-footer">

                        <button
                            type="button"
                            class="candidate-btn-light">

                            <i class="fa-solid fa-arrow-left"></i>

                            Back

                        </button>


                        <div class="candidate-footer-right">

                            <button
                                type="button"
                                class="candidate-btn-outline">

                                <i class="fa-regular fa-floppy-disk"></i>

                                Save draft

                            </button>


                            <button
                                type="button"
                                id="continueStep2"
                                class="candidate-btn-primary">

                                Continue

                                <i class="fa-solid fa-arrow-right"></i>

                            </button>

                        </div>

                    </div>

                </form>

            </div>


            <!-- STEP 2 YAHAN AAYEGA -->

         <!-- ===================================================== -->
<!-- STEP 2 : CAREER INFORMATION -->
<!-- ===================================================== -->

<div id="step2" class="profile-step-page">

    <form class="profile-form">

        <!-- =============================== -->
        <!-- Property Types -->
        <!-- =============================== -->

        <div class="career-section">

            <h4 class="career-title">

                Property types you've handled

            </h4>

            <div class="career-chip-group">

                <button type="button" class="career-chip">
                    Business Hotel
                </button>

                <button type="button" class="career-chip">
                    Budget Hotel
                </button>

                <button type="button" class="career-chip active">
                    Mid-Market Hotel
                </button>

                <button type="button" class="career-chip active">
                    Boutique Resort
                </button>

                <button type="button" class="career-chip">
                    Wildlife Resort
                </button>

                <button type="button" class="career-chip">
                    Luxury Resort
                </button>

                <button type="button" class="career-chip">
                    Wedding Resort
                </button>

                <button type="button" class="career-chip">
                    Heritage Hotel
                </button>

                <button type="button" class="career-chip">
                    Highway Hotel
                </button>

                <button type="button" class="career-chip">
                    Pilgrimage Hotel
                </button>

                <button type="button" class="career-chip">
                    Wellness Retreat
                </button>

                <button type="button" class="career-chip">
                    Pre-opening Hotel
                </button>

                <button type="button" class="career-chip">
                    Turnaround Property
                </button>

            </div>

            <p class="career-note">

                Select all that apply.

            </p>

        </div>


        <!-- =============================== -->
        <!-- Career Form -->
        <!-- =============================== -->

        <div class="career-grid">

            <div class="career-field">

                <label>

                    Largest property (rooms)

                </label>

                <select>

                    <option>

                        Select...

                    </option>

                    <option>

                        50 Rooms

                    </option>

                    <option>

                        100 Rooms

                    </option>

                    <option>

                        200 Rooms

                    </option>

                    <option>

                        300+ Rooms

                    </option>

                </select>

            </div>


            <div class="career-field">

                <label>

                    Largest team led

                </label>

                <select>

                    <option>

                        Select...

                    </option>

                    <option>

                        10 Employees

                    </option>

                    <option>

                        25 Employees

                    </option>

                    <option>

                        50 Employees

                    </option>

                    <option>

                        100+ Employees

                    </option>

                </select>

            </div>


            <div class="career-field">

                <label>

                    Revenue responsibility

                </label>

                <select>

                    <option>

                        Select...

                    </option>

                    <option>

                        ₹25 Lakh

                    </option>

                    <option>

                        ₹50 Lakh

                    </option>

                    <option>

                        ₹1 Crore

                    </option>

                    <option>

                        ₹5 Crore+

                    </option>

                </select>

            </div>


            <div class="career-field">

                <label>

                    Owner / GM exposure

                </label>

                <select>

                    <option>

                        Select...

                    </option>

                    <option>

                        Daily

                    </option>

                    <option>

                        Weekly

                    </option>

                    <option>

                        Monthly

                    </option>

                    <option>

                        Quarterly

                    </option>

                </select>

            </div>

        </div>
                <!-- ================================= -->
        <!-- Experience Tags -->
        <!-- ================================= -->

        <div class="career-section experience-section">

            <h4 class="career-title">

                Experience tags

            </h4>

            <div class="career-chip-group">

                <button type="button" class="career-chip active">
                    Cost responsibility
                </button>

                <button type="button" class="career-chip">
                    Pre-opening
                </button>

                <button type="button" class="career-chip">
                    Turnaround
                </button>

                <button type="button" class="career-chip">
                    Brand / Franchise
                </button>

                <button type="button" class="career-chip active">
                    Boutique / Resort
                </button>

            </div>

            <p class="career-note">

                Tap any that apply.

            </p>

        </div>


        <!-- ================================= -->
        <!-- Footer Buttons -->
        <!-- ================================= -->

        <div class="profile-footer">

            <button
                type="button"
                class="btn-light"
                id="backStep1">

                <i class="fa-solid fa-arrow-left"></i>

                Back

            </button>


            <div class="footer-right">

                <button
                    type="button"
                    class="btn-outline">

                    <i class="fa-regular fa-floppy-disk"></i>

                    Save draft

                </button>


                <button
                    type="button"
                    class="btn-primary"
                    id="continueStep3">

                    Continue

                    <i class="fa-solid fa-arrow-right"></i>

                </button>

            </div>

        </div>

    </form>

</div>



<!-- step3 -->
 <div id="step3" class="profile-step">

    <form class="profile-form">

        <!--==============================-->
        <!-- Heading -->
        <!--==============================-->

        <div class="system-header">

            <h3>Where do you perform best?</h3>

        </div>

        <!--==============================-->
        <!-- System Options -->
        <!--==============================-->

        <div class="system-option-list">

            <!-- Option 1 -->

            <label class="system-option">

                <input
                    type="radio"
                    name="system_type">

                <span class="system-radio"></span>

                <div class="system-text">

                    Ready systems with clear SOPs —
                    <strong>(System follower)</strong>

                </div>

            </label>

            <!-- Option 2 -->

            <label class="system-option active">

                <input
                    type="radio"
                    name="system_type"
                    checked>

                <span class="system-radio"></span>

                <div class="system-text">

                    Systems exist but need improvement —
                    <strong>(System improver)</strong>

                </div>

            </label>

            <!-- Option 3 -->

            <label class="system-option">

                <input
                    type="radio"
                    name="system_type">

                <span class="system-radio"></span>

                <div class="system-text">

                    Systems need to be built from scratch —
                    <strong>(System builder)</strong>

                </div>

            </label>

            <!-- Option 4 -->

            <label class="system-option">

                <input
                    type="radio"
                    name="system_type">

                <span class="system-radio"></span>

                <div class="system-text">

                    Chaotic property needing stabilisation —
                    <strong>(Chaos stabiliser)</strong>

                </div>

            </label>

            <!-- Option 5 -->

            <label class="system-option">

                <input
                    type="radio"
                    name="system_type">

                <span class="system-radio"></span>

                <div class="system-text">

                    Brand-standard mature hotel —
                    <strong>(Brand-standard executor)</strong>

                </div>

            </label>

            <!-- Option 6 -->

            <label class="system-option">

                <input
                    type="radio"
                    name="system_type">

                <span class="system-radio"></span>

                <div class="system-text">

                    Owner-driven entrepreneurial hotel —
                    <strong>(Entrepreneurial operator)</strong>

                </div>

            </label>

            <!-- Option 7 -->

            <label class="system-option">

                <input
                    type="radio"
                    name="system_type">

                <span class="system-radio"></span>

                <div class="system-text">

                    Boutique / experience-led resort —
                    <strong>(Luxury experience curator)</strong>

                </div>

            </label>

        </div>
                <!--================================-->
        <!-- Personality Tags -->
        <!--================================-->

        <div class="system-tags-section">

            <h4 class="system-tag-title">

                Which two describe you best?

            </h4>

            <div class="system-tag-group">

                <button type="button" class="system-tag">
                    I perform best in ready systems
                </button>

                <button type="button" class="system-tag active">
                    I can improve weak systems
                </button>

                <button type="button" class="system-tag">
                    I can build systems from scratch
                </button>

                <button type="button" class="system-tag">
                    I can stabilise chaos
                </button>

                <button type="button" class="system-tag">
                    I can maintain brand standards
                </button>

                <button type="button" class="system-tag">
                    I work closely with owners
                </button>

                <button type="button" class="system-tag">
                    I prefer professional boundaries
                </button>

                <button type="button" class="system-tag active">
                    I enjoy high guest interaction
                </button>

                <button type="button" class="system-tag">
                    I enjoy commercial pressure
                </button>

                <button type="button" class="system-tag">
                    I enjoy pre-opening work
                </button>

                <button type="button" class="system-tag">
                    I enjoy turnaround assignments
                </button>

            </div>

            <p class="system-note">

                Sets your primary &amp; secondary system personality.

            </p>

        </div>


        <!--================================-->
        <!-- Footer -->
        <!--================================-->

        <div class="profile-footer">

            <button
                type="button"
                class="btn-light"
                id="backStep2">

                <i class="fa-solid fa-arrow-left"></i>

                Back

            </button>


            <div class="footer-right">

                <button
                    type="button"
                    class="btn-outline">

                    <i class="fa-regular fa-floppy-disk"></i>

                    Save draft

                </button>


                <button
                    type="button"
                    class="btn-primary"
                    id="continueStep4">

                    Continue

                    <i class="fa-solid fa-arrow-right"></i>

                </button>

            </div>

        </div>

    </form>

</div>

<!-- step4 -->
 <div id="step4" class="profile-step">

    <form class="profile-form">

        <!--==============================-->
        <!-- Header -->
        <!--==============================-->

        <div class="workstyle-header">

            <h3>Slide to where you naturally sit — no ideal score.</h3>

        </div>

        <!--==============================-->
        <!-- Slider Grid -->
        <!--==============================-->

        <div class="workstyle-grid">

            <!-- LEFT COLUMN -->

            <div class="workstyle-column">

                <!-- Structure Preference -->

                <div class="slider-card">

                    <label>Structure preference</label>

                    <input
                        type="range"
                        class="style-slider"
                        min="0"
                        max="100"
                        value="55">

                    <div class="slider-labels">

                        <span>Flexible</span>

                        <span>Needs structure</span>

                    </div>

                </div>

                <!-- Speed vs Process -->

                <div class="slider-card">

                    <label>Speed vs process</label>

                    <input
                        type="range"
                        class="style-slider"
                        min="0"
                        max="100"
                        value="60">

                    <div class="slider-labels">

                        <span>Process-led</span>

                        <span>Fast &amp; decisive</span>

                    </div>

                </div>

                <!-- Crisis Tolerance -->

                <div class="slider-card">

                    <label>Crisis tolerance</label>

                    <input
                        type="range"
                        class="style-slider"
                        min="0"
                        max="100"
                        value="74">

                    <div class="slider-labels">

                        <span>Avoids crisis</span>

                        <span>Calm in chaos</span>

                    </div>

                </div>

                <!-- Cost Sensitivity -->

                <div class="slider-card">

                    <label>Cost sensitivity</label>

                    <input
                        type="range"
                        class="style-slider"
                        min="0"
                        max="100"
                        value="66">

                    <div class="slider-labels">

                        <span>Spends freely</span>

                        <span>Frugal &amp; sharp</span>

                    </div>

                </div>

                <!-- Team Empathy -->

                <div class="slider-card">

                    <label>Team empathy</label>

                    <input
                        type="range"
                        class="style-slider"
                        min="0"
                        max="100"
                        value="79">

                    <div class="slider-labels">

                        <span>Task-first</span>

                        <span>People-first</span>

                    </div>

                </div>

                <!-- Local Adaptability -->

                <div class="slider-card">

                    <label>Local adaptability</label>

                    <input
                        type="range"
                        class="style-slider"
                        min="0"
                        max="100"
                        value="70">

                    <div class="slider-labels">

                        <span>Corporate-only</span>

                        <span>Local-savvy</span>

                    </div>

                </div>

            </div>
                        <!-- RIGHT COLUMN -->

            <div class="workstyle-column">

                <!-- Owner Interaction Comfort -->

                <div class="slider-card">

                    <label>Owner interaction comfort</label>

                    <input
                        type="range"
                        class="style-slider"
                        min="0"
                        max="100"
                        value="75">

                    <div class="slider-labels">

                        <span>Prefers distance</span>

                        <span>Loves owner contact</span>

                    </div>

                </div>

                <!-- Autonomy Comfort -->

                <div class="slider-card">

                    <label>Autonomy comfort</label>

                    <input
                        type="range"
                        class="style-slider"
                        min="0"
                        max="100"
                        value="56">

                    <div class="slider-labels">

                        <span>Likes direction</span>

                        <span>Wants autonomy</span>

                    </div>

                </div>

                <!-- Guest Obsession -->

                <div class="slider-card">

                    <label>Guest obsession</label>

                    <input
                        type="range"
                        class="style-slider"
                        min="0"
                        max="100"
                        value="86">

                    <div class="slider-labels">

                        <span>Operational</span>

                        <span>Guest-obsessed</span>

                    </div>

                </div>

                <!-- Commercial Pressure -->

                <div class="slider-card">

                    <label>Commercial pressure comfort</label>

                    <input
                        type="range"
                        class="style-slider"
                        min="0"
                        max="100"
                        value="55">

                    <div class="slider-labels">

                        <span>Service-first</span>

                        <span>Loves targets</span>

                    </div>

                </div>

                <!-- Reporting Maturity -->

                <div class="slider-card">

                    <label>Reporting maturity</label>

                    <input
                        type="range"
                        class="style-slider"
                        min="0"
                        max="100"
                        value="70">

                    <div class="slider-labels">

                        <span>Informal</span>

                        <span>Strong MIS</span>

                    </div>

                </div>

                <!-- Remote Location -->

                <div class="slider-card">

                    <label>Remote-location comfort</label>

                    <input
                        type="range"
                        class="style-slider"
                        min="0"
                        max="100"
                        value="60">

                    <div class="slider-labels">

                        <span>City-only</span>

                        <span>Anywhere</span>

                    </div>

                </div>

            </div>

        </div>


        <!--==============================-->
        <!-- Footer -->
        <!--==============================-->

        <div class="profile-footer">

            <button
                type="button"
                class="btn-light"
                id="backStep3">

                <i class="fa-solid fa-arrow-left"></i>

                Back

            </button>


            <div class="footer-right">

                <button
                    type="button"
                    class="btn-outline">

                    <i class="fa-regular fa-floppy-disk"></i>

                    Save draft

                </button>

                <button
                    type="button"
                    class="btn-primary"
                    id="continueStep5">

                    Continue

                    <i class="fa-solid fa-arrow-right"></i>

                </button>

            </div>

        </div>

    </form>

</div>
 <!--  -->

 <!-- step5 -->
  <div id="step5" class="profile-step">

    <form class="profile-form">

        <!--================================-->
        <!-- Heading -->
        <!--================================-->

        <div class="preference-header">

            <h3>Preferred property types</h3>

        </div>

        <!--================================-->
        <!-- Property Type Chips -->
        <!--================================-->

        <div class="property-chip-group">

            <button type="button" class="property-chip">
                Business Hotel
            </button>

            <button type="button" class="property-chip">
                Budget Hotel
            </button>

            <button type="button" class="property-chip">
                Mid-Market Hotel
            </button>

            <button type="button" class="property-chip active">
                Boutique Resort
            </button>

            <button type="button" class="property-chip active">
                Wildlife Resort
            </button>

            <button type="button" class="property-chip">
                Luxury Resort
            </button>

            <button type="button" class="property-chip">
                Wedding Resort
            </button>

            <button type="button" class="property-chip">
                Heritage Hotel
            </button>

            <button type="button" class="property-chip">
                Highway Hotel
            </button>

            <button type="button" class="property-chip">
                Pilgrimage Hotel
            </button>

            <button type="button" class="property-chip">
                Wellness Retreat
            </button>

            <button type="button" class="property-chip">
                Pre-opening Hotel
            </button>

            <button type="button" class="property-chip">
                Turnaround Property
            </button>

        </div>

        <p class="preference-note">

            Select a few, then pick your top 2 below.

        </p>
                <!--================================-->
        <!-- Top 2 Selection -->
        <!--================================-->

        <div class="top-choice-section">

            <h4 class="top-choice-title">

                Choose your top 2

            </h4>

            <div class="top-choice-selected">

                <button type="button" class="top-choice-chip active">

                    Boutique Resort

                </button>

                <button type="button" class="top-choice-chip active">

                    Wildlife Resort

                </button>

            </div>

            <p class="top-choice-note">

                From the ones you selected above.

            </p>

        </div>


        <!--================================-->
        <!-- Footer -->
        <!--================================-->

        <div class="profile-footer">

            <button
                type="button"
                class="btn-light"
                id="backStep4">

                <i class="fa-solid fa-arrow-left"></i>

                Back

            </button>


            <div class="footer-right">

                <button
                    type="button"
                    class="btn-outline">

                    <i class="fa-regular fa-floppy-disk"></i>

                    Save draft

                </button>


                <button
                    type="button"
                    class="btn-primary"
                    id="continueStep6">

                    Continue

                    <i class="fa-solid fa-arrow-right"></i>

                </button>

            </div>

        </div>

    </form>

</div>
  <!--  -->

  <!-- step6 -->
   <div id="step6" class="profile-step">

    <form class="profile-form">

        <!--================================-->
        <!-- Header -->
        <!--================================-->

        <div class="growth-header">

            <h3>Growth</h3>

        </div>

        <!--================================-->
        <!-- Top Fields -->
        <!--================================-->

        <div class="growth-grid">

            <div class="growth-field">

                <label>

                    Role you want next

                </label>

                <input
                    type="text"
                    placeholder="Operations Manager">

            </div>


            <div class="growth-field">

                <label>

                    Property you'd like to grow with (optional)

                </label>

                <input
                    type="text"
                    placeholder="A growth-stage resort building its systems">

            </div>

        </div>


        <!--================================-->
        <!-- What brings your best -->
        <!--================================-->

        <div class="growth-section">

            <h4 class="growth-title">

                What brings your best?

            </h4>

            <div class="growth-chip-group">

                <button type="button" class="growth-chip">
                    Clear systems
                </button>

                <button type="button" class="growth-chip">
                    High autonomy
                </button>

                <button type="button" class="growth-chip active">
                    Owner trust
                </button>

                <button type="button" class="growth-chip active">
                    Strong team
                </button>

                <button type="button" class="growth-chip">
                    Guest interaction
                </button>

                <button type="button" class="growth-chip">
                    Commercial targets
                </button>

                <button type="button" class="growth-chip">
                    Creative freedom
                </button>

                <button type="button" class="growth-chip">
                    Training culture
                </button>

                <button type="button" class="growth-chip">
                    Luxury service environment
                </button>

                <button type="button" class="growth-chip">
                    Challenging turnaround
                </button>

            </div>

            <p class="growth-note">

                Select all that apply.

            </p>

        </div>

                <!--================================-->
        <!-- What drains you? -->
        <!--================================-->

        <div class="growth-section">

            <h4 class="growth-title">

                What drains you?

            </h4>

            <div class="growth-chip-group">

                <button type="button" class="growth-chip">
                    Unclear authority
                </button>

                <button type="button" class="growth-chip">
                    Daily blame culture
                </button>

                <button type="button" class="growth-chip">
                    No systems
                </button>

                <button type="button" class="growth-chip">
                    No owner alignment
                </button>

                <button type="button" class="growth-chip">
                    Poor staff discipline
                </button>

                <button type="button" class="growth-chip">
                    Remote location
                </button>

                <button type="button" class="growth-chip">
                    Excessive reporting
                </button>

                <button type="button" class="growth-chip">
                    No growth path
                </button>

                <button type="button" class="growth-chip">
                    Weak ethics
                </button>

                <button type="button" class="growth-chip">
                    Constant firefighting
                </button>

            </div>

            <p class="growth-note">

                Select all that apply.

            </p>

        </div>


        <!--================================-->
        <!-- Non Negotiables -->
        <!--================================-->

        <div class="growth-section">

            <h4 class="growth-title">

                Non-negotiables

            </h4>

            <div class="growth-chip-group">

                <button type="button" class="growth-chip">
                    Salary
                </button>

                <button type="button" class="growth-chip">
                    Accommodation
                </button>

                <button type="button" class="growth-chip">
                    Family relocation
                </button>

                <button type="button" class="growth-chip">
                    Weekly off
                </button>

                <button type="button" class="growth-chip active">
                    Ethical work culture
                </button>

                <button type="button" class="growth-chip">
                    Role clarity
                </button>

                <button type="button" class="growth-chip">
                    Owner respect
                </button>

                <button type="button" class="growth-chip">
                    Growth path
                </button>

                <button type="button" class="growth-chip">
                    Location
                </button>

                <button type="button" class="growth-chip">
                    Work-life balance
                </button>

            </div>

            <p class="growth-note">

                Select all that apply.

            </p>

        </div>


        <!--================================-->
        <!-- Notes -->
        <!--================================-->

        <div class="growth-message">

            <label>

                Anything hotels should know before considering you? (optional)

            </label>

            <textarea
                rows="4"
                placeholder="Limited wildlife exposure but strong on guest recovery and team discipline."></textarea>

        </div>


        <!--================================-->
        <!-- Footer -->
        <!--================================-->

        <div class="profile-footer">

            <button
                type="button"
                class="btn-light"
                id="backStep5">

                <i class="fa-solid fa-arrow-left"></i>

                Back

            </button>


            <div class="footer-right">

                <button
                    type="button"
                    class="btn-outline">

                    <i class="fa-regular fa-floppy-disk"></i>

                    Save draft

                </button>

                <button
                    type="button"
                    class="btn-primary"
                    id="continueStep7">

                    Continue

                    <i class="fa-solid fa-arrow-right"></i>

                </button>

            </div>

        </div>

    </form>

</div>
   <!--  -->
<!-- step7 -->
 <div id="step7" class="profile-step">

    <form class="profile-form">

        <!--================================-->
        <!-- Header -->
        <!--================================-->

        <div class="privacy-header">

            <h3>What hotels can see</h3>

        </div>

        <!--================================-->
        <!-- Privacy Toggle List -->
        <!--================================-->

        <div class="privacy-toggle-list">

            <!-- 1 -->

            <div class="privacy-toggle-item">

                <span>

                    Show full name (off = initials only)

                </span>

                <label class="privacy-switch">

                    <input
                        type="checkbox">

                    <span class="privacy-slider"></span>

                </label>

            </div>


            <!-- 2 -->

            <div class="privacy-toggle-item">

                <span>

                    Show phone / email before permission

                </span>

                <label class="privacy-switch">

                    <input
                        type="checkbox">

                    <span class="privacy-slider"></span>

                </label>

            </div>


            <!-- 3 -->

            <div class="privacy-toggle-item">

                <span>

                    Show current employer

                </span>

                <label class="privacy-switch">

                    <input
                        type="checkbox">

                    <span class="privacy-slider"></span>

                </label>

            </div>


            <!-- 4 -->

            <div class="privacy-toggle-item">

                <span>

                    Show salary expectation

                </span>

                <label class="privacy-switch">

                    <input
                        type="checkbox">

                    <span class="privacy-slider"></span>

                </label>

            </div>


            <!-- 5 -->

            <div class="privacy-toggle-item">

                <span>

                    Show references before final stage

                </span>

                <label class="privacy-switch">

                    <input
                        type="checkbox">

                    <span class="privacy-slider"></span>

                </label>

            </div>

        </div>

        <div class="privacy-divider"></div>

        <h4 class="visibility-title">

            Visibility mode

        </h4>
                <!--================================-->
        <!-- Visibility Options -->
        <!--================================-->

        <div class="visibility-options">

            <!-- Option 1 -->

            <label class="visibility-card">

                <input
                    type="radio"
                    name="visibility">

                <span class="visibility-radio"></span>

                <div class="visibility-content">

                    <strong>

                        Open to selected hotels

                    </strong>

                    <small>

                        Shareable with hotels you approve.

                    </small>

                </div>

            </label>


            <!-- Option 2 -->

            <label class="visibility-card">

                <input
                    type="radio"
                    name="visibility">

                <span class="visibility-radio"></span>

                <div class="visibility-content">

                    <strong>

                        Insight-reviewed only

                    </strong>

                    <small>

                        Only the advisory desk sees your full profile.

                    </small>

                </div>

            </label>


            <!-- Option 3 -->

            <label class="visibility-card">

                <input
                    type="radio"
                    name="visibility">

                <span class="visibility-radio"></span>

                <div class="visibility-content">

                    <strong>

                        Anonymous profile preview

                    </strong>

                    <small>

                        Hotels see an anonymised summary first.

                    </small>

                </div>

            </label>


            <!-- Option 4 -->

            <label class="visibility-card active">

                <input
                    type="radio"
                    name="visibility"
                    checked>

                <span class="visibility-radio"></span>

                <div class="visibility-content">

                    <strong>

                        Share only after approval

                    </strong>

                    <small>

                        Every share needs your explicit approval.

                    </small>

                </div>

            </label>


            <!-- Option 5 -->

            <label class="visibility-card">

                <input
                    type="radio"
                    name="visibility">

                <span class="visibility-radio"></span>

                <div class="visibility-content">

                    <strong>

                        Fully private / not searchable

                    </strong>

                    <small>

                        Hidden from all matching.

                    </small>

                </div>

            </label>

        </div>


        <!--================================-->
        <!-- Consent -->
        <!--================================-->

        <label class="privacy-consent">

            <input
                type="checkbox"
                checked>

            <span class="privacy-check"></span>

            <div class="privacy-consent-text">

                <strong>

                    I agree that my profile may be used by Insight to assess fit and shared only with selected hotels after my approval.

                </strong>

                <small>

                    AI assists with summaries. Humans review all matches. You can withdraw consent anytime.

                </small>

            </div>

        </label>


        <!--================================-->
        <!-- Footer -->
        <!--================================-->

        <div class="profile-footer">

            <button
                type="button"
                class="btn-light"
                id="backStep6">

                <i class="fa-solid fa-arrow-left"></i>

                Back

            </button>


            <div class="footer-right">

                <button
                    type="button"
                    class="btn-outline">

                    <i class="fa-regular fa-floppy-disk"></i>

                    Save draft

                </button>


                <button
                    type="submit"
                    class="btn-primary">

                    Save Profile

                    <i class="fa-solid fa-circle-check"></i>

                </button>

            </div>

        </div>

    </form>

</div>
 <!--  -->
        </div>

    </div>

</section>

<script>

    document.addEventListener("DOMContentLoaded", function () {

    function showStep(stepId){

        document.querySelectorAll(".profile-step, .profile-step-page")
            .forEach(function(step){

                step.style.display="none";
                step.classList.remove("active-step");

            });

        const current=document.getElementById(stepId);

        if(current){

            current.style.display="block";
            current.classList.add("active-step");

            window.scrollTo({
                top:0,
                behavior:"smooth"
            });

        }

    }

    showStep("step1");

    document.getElementById("continueStep2")?.addEventListener("click",function(e){

        e.preventDefault();

        showStep("step2");

    });

    document.getElementById("backStep1")?.addEventListener("click",function(e){

        e.preventDefault();

        showStep("step1");

    });

});



// 

//==============================
// STEP 3 RADIO
//==============================

document.querySelectorAll(".system-option").forEach(function(option){

    option.addEventListener("click",function(){

        document.querySelectorAll(".system-option").forEach(function(item){

            item.classList.remove("active");

        });

        this.classList.add("active");

        this.querySelector("input").checked=true;

    });

});


//==============================
// STEP 3 TAGS
// Maximum 2 Selection
//==============================

document.addEventListener("DOMContentLoaded", function () {

    function showStep(stepId){

        document.querySelectorAll(".profile-step, .profile-step-page").forEach(function(step){
            step.style.display = "none";
            step.classList.remove("active-step");
        });

        let current = document.getElementById(stepId);

        if(current){
            current.style.display = "block";
            current.classList.add("active-step");
        }
    }

    showStep("step1");

    // STEP 1 → STEP 2
    document.getElementById("continueStep2")?.addEventListener("click", function () {
        showStep("step2");
    });

    // STEP 2 → STEP 1
    document.getElementById("backStep1")?.addEventListener("click", function () {
        showStep("step1");
    });

    // STEP 2 → STEP 3
    document.getElementById("continueStep3")?.addEventListener("click", function () {
        showStep("step3");
    });

    // STEP 3 → STEP 2
    document.getElementById("backStep2")?.addEventListener("click", function () {
        showStep("step2");
    });

    // STEP 3 → STEP 4
    document.getElementById("continueStep4")?.addEventListener("click", function () {
        showStep("step4");
    });
        // STEP 4 → STEP 5
    document.getElementById("continueStep5")?.addEventListener("click", function () {
        showStep("step5");
    });
   
        document.getElementById("continueStep6")?.addEventListener("click", function () {
        showStep("step6");
    });
        document.getElementById("continueStep7")?.addEventListener("click", function () {
        showStep("step7");
    });


});



// 
/*=========================================
STEP 4 SLIDER PROGRESS
=========================================*/

document.querySelectorAll(".style-slider").forEach(function(slider){

    function updateSlider(){

        let value=slider.value;

        slider.style.background=
        "linear-gradient(to right,#184C3A 0%,#184C3A "+value+"%,#D8D4CC "+value+"%,#D8D4CC 100%)";

    }

    updateSlider();

    slider.addEventListener("input",updateSlider);

});


/*=========================================
STEP NAVIGATION
=========================================*/

// Step 3 → Step 4

document.getElementById("continueStep4")?.addEventListener("click",function(e){

    e.preventDefault();

    showStep("step4");

});


// Step 4 → Step 3

document.getElementById("backStep3")?.addEventListener("click",function(e){

    e.preventDefault();

    showStep("step3");

});


// Step 4 → Step 5

document.getElementById("continueStep5")?.addEventListener("click",function(e){

    e.preventDefault();

    showStep("step5");

});


/*=========================================
PROPERTY TYPE SELECTION
=========================================*/

document.querySelectorAll(".property-chip").forEach(function(chip){

    chip.addEventListener("click",function(){

        this.classList.toggle("active");

    });

});


/*=========================================
STEP NAVIGATION
=========================================*/

// Step 4 → Step 5

document.getElementById("continueStep5")?.addEventListener("click",function(e){

    e.preventDefault();

    showStep("step5");

});


// Step 5 → Step 4

document.getElementById("backStep4")?.addEventListener("click",function(e){

    e.preventDefault();

    showStep("step4");

});


// Step 5 → Step 6

document.getElementById("continueStep6")?.addEventListener("click",function(e){

    e.preventDefault();

    showStep("step6");

});


// 

/*=========================================
STEP 6 CHIP SELECTION
=========================================*/

document.querySelectorAll(".growth-chip").forEach(function(chip){

    chip.addEventListener("click",function(){

        this.classList.toggle("active");

    });

});


/*=========================================
STEP 6 NAVIGATION
=========================================*/

// Step 5 → Step 6

document.getElementById("continueStep6")?.addEventListener("click",function(e){

    e.preventDefault();

    showStep("step6");

});


// Step 6 → Step 5

document.getElementById("backStep5")?.addEventListener("click",function(e){

    e.preventDefault();

    showStep("step5");

});


// Step 6 → Step 7

document.getElementById("continueStep7")?.addEventListener("click",function(e){

    e.preventDefault();

    showStep("step7");

});

/*=========================================
VISIBILITY CARD
=========================================*/

document.querySelectorAll(".visibility-card").forEach(function(card){

    card.addEventListener("click",function(){

        document.querySelectorAll(".visibility-card").forEach(function(item){

            item.classList.remove("active");

        });

        this.classList.add("active");

        this.querySelector("input").checked=true;

    });

});


/*=========================================
STEP 7 NAVIGATION
=========================================*/

document.getElementById("backStep6")?.addEventListener("click",function(e){

    e.preventDefault();

    showStep("step6");

});


/*=========================================
SAVE PROFILE
=========================================*/

document.querySelector("#step7 form").addEventListener("submit",function(e){

    e.preventDefault();

    alert("Profile saved successfully.");

});
</script>