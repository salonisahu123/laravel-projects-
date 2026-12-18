
<style>
    /*==================================================
GOOGLE FONT
==================================================*/

@import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap');

/*==================================================
ROOT
==================================================*/

:root{

    --bg:#F8F4EE;
    --card:#FFFFFF;

    --text:#2D2723;
    --light:#746C65;

    --border:#D8C5AE;

    --primary:#C7743D;

    --green:#6C8E7A;
    --green-bg:#EEF5F0;

    --shadow:0 8px 20px rgba(40,30,20,.05);

}


/*==================================================
PAGE
==================================================*/

.candidate-opportunities-page{

    background:var(--bg);

    padding:30px 0 45px;

    min-height:100vh;

    font-family:'DM Sans',sans-serif;

}


.opportunity-container{

    width:100%;

    max-width:980px;

    margin:auto;

}


/*==================================================
BREADCRUMB
==================================================*/

.opportunity-breadcrumb{

    display:flex;

    align-items:center;

    gap:8px;

    font-size:13px;

    color:#8A8178;

    margin-bottom:16px;

}


.opportunity-breadcrumb a{

    color:#8A8178;

    text-decoration:none;

}


.opportunity-breadcrumb span{

    color:#49423C;

    font-weight:600;

}


/*==================================================
LABEL
==================================================*/

.opportunity-label{

    display:flex;

    align-items:center;

    gap:10px;

    margin-bottom:16px;

}


.opportunity-label span{

    width:18px;

    height:2px;

    background:var(--primary);

}


.opportunity-label h6{

    margin:0;

    font-size:10px;

    letter-spacing:3px;

    color:var(--primary);

    font-weight:700;

}


/*==================================================
HEADING
==================================================*/

.opportunity-heading{

    text-align:center;

    margin-bottom:26px;

}


.opportunity-heading h1{

    margin:0;

    font-family:'Playfair Display',serif;

    font-size:44px;

    color:var(--text);

}


.opportunity-heading p{

    margin:12px auto 0;

    max-width:620px;

    color:var(--light);

    font-size:14px;

    line-height:1.7;

}


/*==================================================
MAIN CARD
==================================================*/

.opportunity-card{

    position:relative;

    background:#fff;

    border:1px solid var(--border);

    border-radius:16px;

    padding:18px 18px 14px;

    box-shadow:var(--shadow);

    margin-bottom:16px;

}


/*==================================================
MATCH SCORE
==================================================*/

.match-score{

    position:absolute;

    top:16px;

    right:16px;

    width:22px;

    height:22px;

    border-radius:6px;

    background:var(--green-bg);

    color:var(--green);

    display:flex;

    align-items:center;

    justify-content:center;

    font-size:11px;

    font-weight:700;

}


/*==================================================
CONTENT
==================================================*/

.opportunity-content{

    text-align:center;

    padding:0 40px;

}


.opportunity-content h2{

    margin:0;

    font-family:'Playfair Display',serif;

    font-size:24px;

    color:var(--text);

    line-height:1.35;

}


.property-meta{

    margin:8px 0;

    color:#7A736C;

    font-size:13px;

}


.property-meta span{

    margin:0 8px;

}


.culture-line{

    margin:8px 0;

    font-size:13px;

    color:#5F5852;

}


.culture-line strong{

    color:#36302B;

}


.fit-note{

    margin-top:10px;

    color:#C7743D;

    font-size:12px;

    font-weight:500;

}


/*==================================================
REPORT BUTTON
==================================================*/

.report-footer{

    margin-top:16px;

}


.fit-report-btn{

    width:100%;

    height:42px;

    border:1px solid var(--border);

    background:#FCFBF9;

    border-radius:8px;

    cursor:pointer;

    display:flex;

    justify-content:center;

    align-items:center;

    gap:8px;

    font-size:13px;

    font-weight:600;

    color:#446B59;

    transition:.30s;

}


.fit-report-btn:hover{

    background:#F5EFE7;

    border-color:#C9B395;

}
/*==================================================
SKILL GAP CARD
==================================================*/

.skill-gap-card{

    background:#FFFFFF;

    border:1px solid var(--border);

    border-radius:16px;

    padding:18px 22px;

    box-shadow:var(--shadow);

}


.skill-gap-card h3{

    margin:0 0 14px;

    text-align:center;

    font-family:'Playfair Display',serif;

    font-size:28px;

    color:var(--text);

}


/*==================================================
LIST
==================================================*/

.skill-gap-card ul{

    margin:0;

    padding-left:18px;

}


.skill-gap-card li{

    color:#6E6761;

    font-size:13px;

    line-height:1.9;

    margin-bottom:8px;

}


.skill-gap-card li:last-child{

    margin-bottom:0;

}


.skill-gap-card li::marker{

    color:var(--primary);

}


/*==================================================
CARD HOVER
==================================================*/

.opportunity-card,
.skill-gap-card{

    transition:all .30s ease;

}


.opportunity-card:hover,
.skill-gap-card:hover{

    transform:translateY(-2px);

    box-shadow:0 14px 35px rgba(35,25,15,.08);

}


/*==================================================
BUTTON HOVER
==================================================*/

.fit-report-btn i{

    transition:.30s;

}


.fit-report-btn:hover i{

    transform:translateX(3px);

}


/*==================================================
TEXT SELECTION
==================================================*/

::selection{

    background:#E9D8C4;

    color:#222;

}


/*==================================================
RESPONSIVE
==================================================*/

@media(max-width:991px){

    .candidate-opportunities-page{

        padding:25px 18px 40px;

    }

    .opportunity-container{

        max-width:100%;

    }

    .opportunity-content{

        padding:0 15px;

    }

    .opportunity-heading h1{

        font-size:36px;

    }

    .opportunity-content h2{

        font-size:21px;

    }

}


@media(max-width:767px){

    .candidate-opportunities-page{

        padding:18px 14px 30px;

    }

    .opportunity-heading{

        margin-bottom:20px;

    }

    .opportunity-heading h1{

        font-size:30px;

    }

    .opportunity-heading p{

        font-size:13px;

    }

    .opportunity-card{

        padding:16px;

    }

    .opportunity-content{

        padding:0;

    }

    .opportunity-content h2{

        font-size:19px;

        line-height:1.45;

    }

    .property-meta{

        font-size:12px;

    }

    .culture-line{

        font-size:12px;

    }

    .fit-note{

        font-size:11px;

    }

    .fit-report-btn{

        height:40px;

        font-size:12px;

    }

    .skill-gap-card{

        padding:16px;

    }

    .skill-gap-card h3{

        font-size:22px;

    }

    .skill-gap-card li{

        font-size:12px;

        line-height:1.8;

    }

    .match-score{

        width:20px;

        height:20px;

        font-size:10px;

    }

}



/* report fit  */
/*==================================================
GOOGLE FONT
==================================================*/

@import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap');

/*==================================================
ROOT
==================================================*/

:root{

    --bg:#F8F4EE;
    --white:#ffffff;

    --text:#27221D;
    --light:#746D67;

    --primary:#C97842;

    --green:#4B7B63;
    --green-bg:#EEF7F1;

    --border:#E2D6C9;

    --shadow:0 10px 28px rgba(40,30,20,.05);

}

/*==================================================
BODY
==================================================*/

.fit-report-page{

    background:var(--bg);

    padding:40px 0 70px;

    font-family:'DM Sans',sans-serif;

}

.fit-container{

    max-width:980px;

    margin:auto;

}

/*==================================================
TOP BAR
==================================================*/

.fit-topbar{

    display:flex;

    justify-content:space-between;

    align-items:center;

    margin-bottom:25px;

}

.back-btn{

    display:inline-flex;

    align-items:center;

    gap:10px;

    color:#444;

    text-decoration:none;

    font-weight:600;

}

.top-actions{

    display:flex;

    gap:12px;

}

.print-btn,
.send-btn{

    height:44px;

    padding:0 18px;

    border-radius:10px;

    border:1px solid var(--border);

    background:#fff;

    cursor:pointer;

    font-size:14px;

    transition:.3s;

}

.send-btn{

    background:var(--green);

    color:#fff;

    border:none;

}

.print-btn:hover{

    background:#F5EFE9;

}

.send-btn:hover{

    opacity:.9;

}

/*==================================================
HERO
==================================================*/

.fit-hero-card{

    background:#fff;

    border:1px solid var(--border);

    border-radius:22px;

    padding:42px;

    text-align:center;

    box-shadow:var(--shadow);

    margin-bottom:24px;

}

.report-label{

    display:flex;

    justify-content:center;

    align-items:center;

    gap:10px;

    margin-bottom:18px;

}

.report-label span{

    width:38px;

    height:2px;

    background:var(--primary);

}

.report-label small{

    letter-spacing:3px;

    color:var(--primary);

    font-weight:700;

    font-size:11px;

}

.fit-hero-card h1{

    margin:0;

    font-family:'Playfair Display',serif;

    font-size:44px;

    color:var(--text);

}

.fit-hero-card p{

    margin-top:12px;

    color:var(--light);

    font-size:15px;

}

/*==================================================
SCORE CIRCLE
==================================================*/

.match-circle{

    width:170px;

    height:170px;

    margin:35px auto 25px;

    border-radius:50%;

    background:conic-gradient(
        #5A8B72 0deg,
        #5A8B72 320deg,
        #ECE6DF 320deg,
        #ECE6DF 360deg
    );

    display:flex;

    justify-content:center;

    align-items:center;

}

.circle-value{

    width:130px;

    height:130px;

    border-radius:50%;

    background:#fff;

    display:flex;

    flex-direction:column;

    justify-content:center;

    align-items:center;

}

.circle-value h2{

    margin:0;

    font-size:54px;

    font-family:'Playfair Display',serif;

}

.circle-value span{

    color:#888;

    font-size:15px;

}

/*==================================================
BADGES
==================================================*/

.match-status{

    margin-bottom:20px;

}

.status-success{

    display:inline-flex;

    align-items:center;

    padding:8px 18px;

    border-radius:30px;

    background:#EEF8F2;

    color:#3C7458;

    font-weight:700;

    font-size:13px;

}

.hero-tags{

    display:flex;

    justify-content:center;

    gap:12px;

    flex-wrap:wrap;

}

.hero-tags .tag{

    padding:8px 16px;

    border-radius:30px;

    border:1px solid var(--border);

    background:#fff;

    font-size:13px;

}

.hero-tags .green{

    background:#EEF8F2;

    color:#3C7458;

    border:none;

}

/*==================================================
COMMON CARD
==================================================*/

.fit-score-card,
.fit-info-card,
.fit-warning-card,
.report-card{

    background:#fff;

    border:1px solid var(--border);

    border-radius:18px;

    padding:24px;

    margin-bottom:18px;

    box-shadow:var(--shadow);

}

.fit-card-header,
.report-card-title{

    display:flex;

    justify-content:space-between;

    align-items:center;

    margin-bottom:22px;

}

.fit-card-header h3,
.report-card-title h3{

    margin:0;

    font-size:24px;

    font-family:'Playfair Display',serif;

}

.fit-card-header span,
.report-card-title span{

    font-size:12px;

    color:#777;

    letter-spacing:2px;

    text-transform:uppercase;

}

/*==================================================
SCORE BREAKDOWN
==================================================*/

.score-list{

    display:flex;

    flex-direction:column;

    gap:18px;

}

.score-item{

    display:flex;

    flex-direction:column;

    gap:8px;

}

.score-top{

    display:flex;

    justify-content:space-between;

    align-items:center;

}

.score-top span{

    color:#5E5751;

    font-size:14px;

    font-weight:600;

}

.score-top strong{

    color:#222;

    font-size:14px;

}

.progress{

    width:100%;

    height:8px;

    background:#ECE7E1;

    border-radius:30px;

    overflow:hidden;

}

.progress-fill{

    height:100%;

    border-radius:30px;

    background:linear-gradient(90deg,#4F7C64,#7CA68B);

}


/*==================================================
PROPERTY CONTEXT
==================================================*/

.context-grid{

    display:grid;

    grid-template-columns:repeat(2,1fr);

    gap:18px;

}

.context-box{

    border:1px solid var(--border);

    border-radius:14px;

    padding:18px;

    background:#FCFAF8;

}

.context-box h4{

    margin:0 0 8px;

    font-size:13px;

    color:#8B8177;

    text-transform:uppercase;

    letter-spacing:1px;

}

.context-box p{

    margin:0;

    font-size:15px;

    color:#282420;

    font-weight:600;

}


/*==================================================
CANDIDATE EVIDENCE
==================================================*/

.evidence-list{

    display:flex;

    flex-direction:column;

    gap:18px;

}

.evidence-item{

    display:flex;

    gap:16px;

    align-items:flex-start;

}

.evidence-icon{

    width:44px;

    height:44px;

    border-radius:50%;

    background:#EEF7F1;

    color:#4F7C64;

    display:flex;

    justify-content:center;

    align-items:center;

    flex-shrink:0;

}

.evidence-item h4{

    margin:0 0 6px;

    font-size:16px;

}

.evidence-item p{

    margin:0;

    color:#69625C;

    line-height:1.7;

}


/*==================================================
RECOMMENDATION
==================================================*/

.recommendation-box{

    padding:20px;

    border-radius:14px;

}

.recommendation-box.success{

    background:#EEF7F1;

    border-left:5px solid #4F7C64;

}

.recommendation-box h4{

    margin:0 0 12px;

    color:#35664D;

}

.recommendation-box p{

    margin:0;

    line-height:1.8;

    color:#555;

}


/*==================================================
OWNER / GM / HR
==================================================*/

.advice-box{

    display:flex;

    gap:18px;

    align-items:flex-start;

}

.advice-box i{

    width:48px;

    height:48px;

    border-radius:50%;

    display:flex;

    justify-content:center;

    align-items:center;

    color:#fff;

    flex-shrink:0;

}

.owner-box i{

    background:#8E6946;

}

.gm-box i{

    background:#4F7C64;

}

.hr-box i{

    background:#6E84B7;

}

.advice-box h4{

    margin:0 0 10px;

    font-size:17px;

}

.advice-box p{

    margin:0;

    line-height:1.8;

    color:#666;

}

.advice-box ul{

    margin:0;

    padding-left:18px;

}

.advice-box li{

    margin-bottom:8px;

    color:#666;

}


/*==================================================
INTERVIEW QUESTIONS
==================================================*/

.question-list{

    display:flex;

    flex-direction:column;

    gap:14px;

}

.question-item{

    display:flex;

    gap:16px;

    align-items:flex-start;

    padding:16px;

    border:1px solid var(--border);

    border-radius:12px;

    background:#FCFBFA;

}

.question-item span{

    width:38px;

    height:38px;

    border-radius:50%;

    background:#F2E8DD;

    display:flex;

    justify-content:center;

    align-items:center;

    font-weight:700;

    color:#8E6946;

    flex-shrink:0;

}

.question-item p{

    margin:0;

    line-height:1.7;

}


/*==================================================
VISIBILITY
==================================================*/

.visibility-grid{

    display:grid;

    grid-template-columns:repeat(2,1fr);

    gap:14px;

}

.visibility-item{

    display:flex;

    justify-content:space-between;

    align-items:center;

    border:1px solid var(--border);

    border-radius:12px;

    padding:14px 16px;

}

.shared-tag{

    padding:6px 12px;

    background:#EEF7F1;

    color:#35664D;

    border-radius:30px;

    font-size:12px;

    font-weight:700;

}

.private-tag{

    padding:6px 12px;

    background:#FCEEEE;

    color:#B24F4A;

    border-radius:30px;

    font-size:12px;

    font-weight:700;

}


/*==================================================
ADVISORY
==================================================*/

.advisory-note{

    background:#FFFDF9;

}

.advisory-note p{

    margin:0;

    line-height:1.9;

    color:#666;

}


/*==================================================
RESPONSIVE
==================================================*/

@media(max-width:991px){

.context-grid{

grid-template-columns:1fr;

}

.visibility-grid{

grid-template-columns:1fr;

}

.fit-topbar{

flex-direction:column;

align-items:flex-start;

gap:15px;

}

.top-actions{

width:100%;

}

.print-btn,
.send-btn{

flex:1;

}

.fit-hero-card{

padding:30px;

}

.fit-hero-card h1{

font-size:36px;

}

.match-circle{

width:150px;
height:150px;

}

.circle-value{

width:115px;
height:115px;

}

.circle-value h2{

font-size:46px;

}

}


@media(max-width:767px){

.fit-report-page{

padding:20px 15px;

}

.fit-hero-card{

padding:22px;

}

.fit-hero-card h1{

font-size:28px;

}

.fit-card-header,
.report-card-title{

flex-direction:column;

align-items:flex-start;

gap:8px;

}

.advice-box{

flex-direction:column;

}

.hero-tags{

justify-content:flex-start;

}

.question-item{

flex-direction:column;

}

}


.fit-header{
    display:flex;
    align-items:center;
    margin-bottom:25px;
}

.back-btn{
    display:inline-flex;
    align-items:center;
    gap:8px;
    padding:10px 18px;
    border:1px solid #d8c5ae;
    background:#fff;
    color:#333;
    border-radius:8px;
    cursor:pointer;
    font-size:14px;
    font-weight:600;
    transition:.3s;
}

.back-btn:hover{
    background:#f7f2ec;
}
/*  */
    </style>

    <div id="opportunitiesSection"></div>
<section class="candidate-opportunities-page">

    <div class="opportunity-container">

        <!--==================================
            Breadcrumb
        ===================================-->

        <div class="opportunity-breadcrumb">

            <a href="#">Candidate</a>

            <i class="fa-solid fa-angle-right"></i>

            <span>Opportunities</span>

        </div>


        <!--==================================
            Section Label
        ===================================-->

        <div class="opportunity-label">

            <span></span>

            <h6>OPPORTUNITIES</h6>

        </div>


        <!--==================================
            Page Heading
        ===================================-->

        <div class="opportunity-heading">

            <h1>Where you could fit</h1>

            <p>
                Properties are shown as anonymised previews until you choose
                to engage. Match is advisory and human-reviewed.
            </p>

        </div>



        <!--==================================
            Opportunity Card
        ===================================-->

        <div class="opportunity-card">

            <!-- Match Score -->

            <div class="match-score">

                89

            </div>


            <!-- Card Content -->

            <div class="opportunity-content">

                <h2>

                    58-room wildlife resort near Pench,
                    Madhya Pradesh

                </h2>

                <p class="property-meta">

                    Semi System Growth Hotel

                    <span>•</span>

                    Growth stage

                </p>

                <p class="culture-line">

                    <strong>Culture:</strong>

                    Basic systems, inconsistent discipline.

                </p>

                <p class="fit-note">

                    <strong>For you:</strong>

                    No major structural risks detected;
                    standard validation applies.

                </p>

            </div>



            <!-- Bottom Button -->

            <div class="report-footer">

                <button class="fit-report-btn">

                    View fit report

                    <i class="fa-regular fa-file-lines"></i>

                </button>

            </div>

        </div>
<!--==========================================
    SCORE BREAKDOWN
===========================================-->
<div id="fitReportSection" style="display:none;">

    <div class="fit-header">

        <button id="backBtn" class="back-btn">
            <i class="fa-solid fa-arrow-left"></i>
            Back
        </button>

    </div>

  <div class="fit-score-card">

    <div class="fit-card-header">

        <h3>Score Breakdown</h3>

        <span>Human Reviewed</span>

    </div>

    <div class="score-list">

        <div class="score-item">
            <div class="score-top">
                <span>Operational Systems</span>
                <strong>13 / 15</strong>
            </div>
            <div class="progress">
                <div class="progress-fill" style="width:87%"></div>
            </div>
        </div>

        <div class="score-item">
            <div class="score-top">
                <span>Leadership</span>
                <strong>12 / 15</strong>
            </div>
            <div class="progress">
                <div class="progress-fill" style="width:80%"></div>
            </div>
        </div>

        <div class="score-item">
            <div class="score-top">
                <span>Guest Recovery</span>
                <strong>15 / 15</strong>
            </div>
            <div class="progress">
                <div class="progress-fill" style="width:100%"></div>
            </div>
        </div>

        <div class="score-item">
            <div class="score-top">
                <span>Culture Fit</span>
                <strong>14 / 15</strong>
            </div>
            <div class="progress">
                <div class="progress-fill" style="width:93%"></div>
            </div>
        </div>

        <div class="score-item">
            <div class="score-top">
                <span>Growth Potential</span>
                <strong>11 / 15</strong>
            </div>
            <div class="progress">
                <div class="progress-fill" style="width:73%"></div>
            </div>
        </div>

        <div class="score-item">
            <div class="score-top">
                <span>Commercial Awareness</span>
                <strong>12 / 15</strong>
            </div>
            <div class="progress">
                <div class="progress-fill" style="width:80%"></div>
            </div>
        </div>

    </div>

</div>

<!--==========================================
    WHY THIS COULD WORK
===========================================-->

<div class="fit-info-card">

    <h3>Why this could work</h3>

    <ul>
        <li>Strong experience in system implementation.</li>
        <li>Excellent guest recovery record.</li>
        <li>Leadership style matches current property stage.</li>
        <li>Comfortable working with owner-driven hotels.</li>
    </ul>

</div>

<!--==========================================
    VALIDATE BEFORE DECIDING
===========================================-->

<div class="fit-warning-card">

    <h3>Validate before deciding</h3>

    <ul>
        <li>Verify pre-opening exposure.</li>
        <li>Confirm current salary details.</li>
        <li>Validate latest employer reference.</li>
    </ul>

</div>
<!--==========================================
    PROPERTY CONTEXT
===========================================-->

<div class="report-card">

    <div class="report-card-title">

        <h3>Property Context</h3>

        <span>Hotel Snapshot</span>

    </div>

    <div class="context-grid">

        <div class="context-box">
            <h4>Property Type</h4>
            <p>Wildlife Resort</p>
        </div>

        <div class="context-box">
            <h4>Location</h4>
            <p>Pench, Madhya Pradesh</p>
        </div>

        <div class="context-box">
            <h4>Keys</h4>
            <p>58 Rooms</p>
        </div>

        <div class="context-box">
            <h4>Growth Stage</h4>
            <p>Semi System Growth Hotel</p>
        </div>

        <div class="context-box">
            <h4>Culture</h4>
            <p>Owner Driven • Guest Focused</p>
        </div>

        <div class="context-box">
            <h4>Reporting To</h4>
            <p>General Manager</p>
        </div>

    </div>

</div>



<!--==========================================
    CANDIDATE EVIDENCE
===========================================-->

<div class="report-card">

    <div class="report-card-title">

        <h3>Candidate Evidence</h3>

        <span>Human Review Notes</span>

    </div>

    <div class="evidence-list">

        <div class="evidence-item">

            <div class="evidence-icon">
                <i class="fa-solid fa-check"></i>
            </div>

            <div>

                <h4>Operational Discipline</h4>

                <p>
                    Built SOPs, improved front office processes,
                    reduced guest complaints and strengthened team discipline.
                </p>

            </div>

        </div>


        <div class="evidence-item">

            <div class="evidence-icon">
                <i class="fa-solid fa-check"></i>
            </div>

            <div>

                <h4>Guest Recovery</h4>

                <p>
                    Excellent complaint handling and repeat guest
                    satisfaction record.
                </p>

            </div>

        </div>


        <div class="evidence-item">

            <div class="evidence-icon">
                <i class="fa-solid fa-check"></i>
            </div>

            <div>

                <h4>Leadership</h4>

                <p>
                    Managed multi-department teams and trained
                    junior supervisors successfully.
                </p>

            </div>

        </div>

    </div>

</div>



<!--==========================================
    RECOMMENDATION
===========================================-->

<div class="report-card recommendation-card">

    <div class="report-card-title">

        <h3>Recommendation</h3>

        <span>Human Advisory</span>

    </div>

    <div class="recommendation-box success">

        <h4>

            <i class="fa-solid fa-circle-check"></i>

            Strong Strategic Match

        </h4>

        <p>

            Candidate demonstrates strong operational systems,
            guest service recovery, leadership maturity and culture
            alignment for this property.

            Proceed with structured interview and reference validation.

        </p>

    </div>

</div>
<!--==================================================
FOR OWNER
===================================================-->

<div class="report-card">

    <div class="report-card-title">

        <h3>For Owner</h3>

        <span>Ownership Perspective</span>

    </div>

    <div class="advice-box owner-box">

        <i class="fa-solid fa-user-tie"></i>

        <div>

            <h4>Recommended Approach</h4>

            <p>

                Candidate appears capable of bringing structure,
                operational discipline and stronger guest experience.
                Validate adaptability to owner-driven decision making
                before making an offer.

            </p>

        </div>

    </div>

</div>



<!--==================================================
FOR GENERAL MANAGER
===================================================-->

<div class="report-card">

    <div class="report-card-title">

        <h3>For General Manager</h3>

        <span>Operational View</span>

    </div>

    <div class="advice-box gm-box">

        <i class="fa-solid fa-briefcase"></i>

        <div>

            <h4>Leadership Assessment</h4>

            <p>

                Assess coaching ability, department coordination,
                SOP execution, reporting standards and decision-making
                under operational pressure.

            </p>

        </div>

    </div>

</div>



<!--==================================================
FOR HR
===================================================-->

<div class="report-card">

    <div class="report-card-title">

        <h3>For HR</h3>

        <span>Hiring Checklist</span>

    </div>

    <div class="advice-box hr-box">

        <i class="fa-solid fa-users"></i>

        <div>

            <h4>Verify Before Offer</h4>

            <ul>

                <li>Reference check from last employer.</li>

                <li>Salary documents.</li>

                <li>Notice period confirmation.</li>

                <li>Educational verification.</li>

            </ul>

        </div>

    </div>

</div>



<!--==================================================
INTERVIEW QUESTIONS
===================================================-->

<div class="report-card">

    <div class="report-card-title">

        <h3>Suggested Interview Questions</h3>

        <span>Human Guided</span>

    </div>

    <div class="question-list">

        <div class="question-item">

            <span>01</span>

            <p>

                Tell us about a difficult guest recovery situation
                and how you handled it.

            </p>

        </div>

        <div class="question-item">

            <span>02</span>

            <p>

                Describe one operational system you introduced
                that improved hotel performance.

            </p>

        </div>

        <div class="question-item">

            <span>03</span>

            <p>

                How do you manage underperforming team members?

            </p>

        </div>

        <div class="question-item">

            <span>04</span>

            <p>

                How comfortable are you working with owner-managed
                hospitality businesses?

            </p>

        </div>

    </div>

</div>



<!--==================================================
INFORMATION VISIBILITY
===================================================-->

<div class="report-card">

    <div class="report-card-title">

        <h3>Information Visibility</h3>

        <span>Privacy</span>

    </div>

    <div class="visibility-grid">

        <div class="visibility-item">

            <strong>Name</strong>

            <span class="private-tag">Hidden</span>

        </div>

        <div class="visibility-item">

            <strong>Mobile</strong>

            <span class="private-tag">Hidden</span>

        </div>

        <div class="visibility-item">

            <strong>Email</strong>

            <span class="private-tag">Hidden</span>

        </div>

        <div class="visibility-item">

            <strong>Experience</strong>

            <span class="shared-tag">Visible</span>

        </div>

        <div class="visibility-item">

            <strong>Achievements</strong>

            <span class="shared-tag">Visible</span>

        </div>

        <div class="visibility-item">

            <strong>Systems</strong>

            <span class="shared-tag">Visible</span>

        </div>

    </div>

</div>



<!--==================================================
ADVISORY NOTE
===================================================-->

<div class="report-card advisory-note">

    <div class="report-card-title">

        <h3>Advisory Note</h3>

    </div>

    <p>

        This Human-Fit Report is an advisory document generated from
        candidate information, structured assessment and human review.
        It should support—not replace—your recruitment process.
        Final hiring decisions should always include interviews,
        document verification and reference checks.

    </p>

</div>

</div>

        <!--==================================
            Skill Gap Card
        ===================================-->

        <div class="skill-gap-card">

            <h3>

                Skill-gap suggestions

            </h3>

            <ul>

                <li>
                    Pre-opening exposure would widen your fit.
                </li>

                <li>
                    A reference corroboration unlocks the
                    "Reference-corroborated" label.
                </li>

            </ul>

        </div>

    </div>

</section>

</div>
<script>
document.addEventListener("DOMContentLoaded", function () {

    /*=========================================
      OPEN FIT REPORT
    =========================================*/

    const openReport = document.querySelector(".fit-report-btn");

    const opportunities = document.getElementById("opportunitiesSection");

    const report = document.getElementById("fitReportSection");

    if (openReport) {

        openReport.addEventListener("click", function (e) {

            e.preventDefault();

            opportunities.style.display = "none";

            report.style.display = "block";

            window.scrollTo({

                top: 0,

                behavior: "smooth"

            });

        });

    }

    /*=========================================
      BACK BUTTON
    =========================================*/

    const backBtn = document.querySelector(".back-btn");

    if (backBtn) {

        backBtn.addEventListener("click", function (e) {

            e.preventDefault();

            report.style.display = "none";

            opportunities.style.display = "block";

            window.scrollTo({

                top: 0,

                behavior: "smooth"

            });

        });

    }

    /*=========================================
      PRINT
    =========================================*/

    const printBtn = document.querySelector(".print-btn");

    if (printBtn) {

        printBtn.addEventListener("click", function () {

            window.print();

        });

    }

    /*=========================================
      CARD HOVER
    =========================================*/

    document.querySelectorAll(".report-card").forEach(function (card) {

        card.addEventListener("mouseenter", function () {

            card.style.transform = "translateY(-3px)";

            card.style.transition = ".30s";

        });

        card.addEventListener("mouseleave", function () {

            card.style.transform = "translateY(0px)";

        });

    });

    /*=========================================
      PROGRESS BAR ANIMATION
    =========================================*/

    document.querySelectorAll(".progress-fill").forEach(function (bar) {

        let width = bar.style.width;

        bar.style.width = "0%";

        setTimeout(function () {

            bar.style.transition = "1.2s ease";

            bar.style.width = width;

        }, 300);

    });

});


document.addEventListener("DOMContentLoaded", function () {

    const btn = document.getElementById("openReport");

    const opp = document.getElementById("opportunitiesSection");

    const report = document.getElementById("fitReportSection");

    if(btn){

        btn.onclick = function(){

            opp.style.display = "none";

            report.style.display = "block";

            window.scrollTo(0,0);

        }

    }

});



document.addEventListener("DOMContentLoaded", function () {

    const openBtn = document.getElementById("openReport");
    const backBtn = document.getElementById("backBtn");

    const opp = document.getElementById("opportunitiesSection");
    const report = document.getElementById("fitReportSection");

    // Default
    report.style.display = "none";

    openBtn.addEventListener("click", function () {

        opp.style.display = "none";
        report.style.display = "block";

        window.scrollTo({
            top:0,
            behavior:"smooth"
        });

    });

    backBtn.addEventListener("click", function () {

        report.style.display = "none";
        opp.style.display = "block";

        window.scrollTo({
            top:0,
            behavior:"smooth"
        });

    });

});
</script>