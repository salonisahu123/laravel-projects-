
<style>
    /*==================================================
GOOGLE FONT
==================================================*/

@import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap');

/*==================================================
ROOT
==================================================*/

:root{

    --bg:#F8F3EC;
    --white:#fff;

    --border:#E6DACD;

    --text:#24211E;

    --light:#736D67;

    --primary:#C46E36;

    --green:#2E6652;

    --green-bg:#EAF4EF;

    --red:#C65F59;

    --red-bg:#FCE9E8;

    --shadow:
    0 10px 35px rgba(28,22,15,.05);

}


/*==================================================
BODY
==================================================*/

body{

    margin:0;

    background:var(--bg);

    font-family:'DM Sans',sans-serif;

    color:var(--text);

}


/*==================================================
SECTION
==================================================*/

.visibility-preview-page{

    padding:45px;

}


.visibility-container{

    max-width:1080px;

    margin:auto;

}


/*==================================================
HEADER
==================================================*/

.visibility-header{

    display:flex;

    justify-content:space-between;

    align-items:flex-start;

    gap:30px;

    margin-bottom:28px;

}


/*==================================================
BREADCRUMB
==================================================*/

.visibility-breadcrumb{

    display:flex;

    align-items:center;

    gap:8px;

    font-size:14px;

    color:#8B847D;

    margin-bottom:15px;

}


.visibility-breadcrumb strong{

    color:#25221E;

}


/*==================================================
LABEL
==================================================*/

.visibility-label{

    display:flex;

    align-items:center;

    gap:12px;

    color:var(--primary);

    font-size:12px;

    text-transform:uppercase;

    letter-spacing:3px;

    font-weight:700;

    margin-bottom:15px;

}


.visibility-label:before{

    content:"";

    width:42px;

    height:2px;

    background:var(--primary);

}


/*==================================================
TITLE
==================================================*/

.visibility-header h1{

    margin:0;

    font-size:52px;

    line-height:1.08;

    font-family:'Playfair Display',serif;

}


.visibility-header p{

    margin-top:14px;

    max-width:620px;

    color:var(--light);

    line-height:1.7;

    font-size:16px;

}


/*==================================================
BUTTON
==================================================*/

.visibility-edit-btn{

    border:1px solid var(--border);

    background:#fff;

    border-radius:12px;

    height:48px;

    padding:0 22px;

    display:flex;

    align-items:center;

    gap:10px;

    cursor:pointer;

    color:var(--green);

    font-weight:600;

    transition:.30s;

}


.visibility-edit-btn:hover{

    background:var(--green);

    color:#fff;

}


/*==================================================
TABS
==================================================*/

.visibility-tab-wrapper{

    display:flex;

    justify-content:center;

    gap:8px;

    margin:35px auto;

}


.visibility-tab{

    height:46px;

    padding:0 22px;

    border:none;

    background:#EFE8DF;

    border-radius:12px;

    cursor:pointer;

    display:flex;

    align-items:center;

    gap:10px;

    color:#666;

    font-size:14px;

    transition:.30s;

}


.visibility-tab.active{

    background:#fff;

    color:var(--green);

    box-shadow:var(--shadow);

}


/*==================================================
CONTENT
==================================================*/

.visibility-tab-content{

    display:none;

}


.visibility-tab-content.active{

    display:block;

}


/*==================================================
MAIN CARD
==================================================*/

.preview-card,

.anonymous-preview-card{

    background:#fff;

    border:1px solid var(--border);

    border-radius:20px;

    overflow:hidden;

    box-shadow:var(--shadow);

}


/*==================================================
CARD HEADER
==================================================*/

.preview-card-header,

.anonymous-header{

    display:flex;

    justify-content:space-between;

    align-items:center;

    padding:28px 30px;

    border-bottom:1px solid #EEE3D6;

}


.profile-info h2,

.candidate-info h2{

    margin:0;

    font-size:28px;

    font-family:'Playfair Display',serif;

}


.profile-info p,

.candidate-info p{

    margin-top:8px;

    color:var(--light);

}


.profile-info span,

.candidate-info span{

    margin:0 8px;

}


/*==================================================
STATUS
==================================================*/

.status-chip,

.anonymous-badge{

    background:var(--green-bg);

    color:var(--green);

    padding:8px 16px;

    border-radius:30px;

    font-size:13px;

    display:flex;

    align-items:center;

    gap:8px;

    font-weight:600;

}


/*==================================================
AVATAR
==================================================*/

.candidate-avatar{

    width:72px;

    height:72px;

    border-radius:50%;

    background:#EAE2D8;

    display:flex;

    align-items:center;

    justify-content:center;

    font-weight:700;

    font-size:22px;

    color:#555;

}


/*==================================================
ALERT
==================================================*/

.anonymous-alert{

    background:#EDF8F2;

    border-bottom:1px solid #D8EBDD;

    padding:18px 24px;

}


.alert-left{

    display:flex;

    align-items:flex-start;

    gap:15px;

}


.alert-left i{

    color:var(--green);

    font-size:20px;

}


.alert-left strong{

    display:block;

    margin-bottom:6px;

}


.alert-left p{

    margin:0;

    color:#666;

    font-size:14px;

}

/*==================================================
TABLE
==================================================*/

.preview-table,
.anonymous-table{

    display:flex;
    flex-direction:column;

}


/*==================================================
ROWS
==================================================*/

.preview-item,
.anonymous-row{

    display:flex;
    justify-content:space-between;
    align-items:flex-start;

    gap:25px;

    padding:22px 30px;

    border-bottom:1px solid #EFE5DA;

    transition:.30s;

}


.preview-item:last-child,
.anonymous-row:last-child{

    border-bottom:none;

}


.preview-item:hover,
.anonymous-row:hover{

    background:#FCFAF8;

}


/*==================================================
LEFT SIDE
==================================================*/

.item-left,
.anonymous-row>div{

    flex:1;

}


.item-left label,
.anonymous-row label{

    display:block;

    font-size:13px;

    color:#8C857E;

    margin-bottom:8px;

    font-weight:700;

    text-transform:uppercase;

    letter-spacing:1px;

}


.item-left p,
.anonymous-row p{

    margin:0;

    font-size:16px;

    color:#262320;

    line-height:1.7;

}


/*==================================================
RIGHT SIDE
==================================================*/

.item-right{

    display:flex;
    justify-content:flex-end;
    align-items:center;

    min-width:140px;

}


/*==================================================
SHARED BADGE
==================================================*/

.shared-badge,
.shared-green{

    display:inline-flex;

    align-items:center;

    gap:8px;

    padding:8px 16px;

    border-radius:40px;

    background:#ECF8F2;

    color:#2F7058;

    font-size:13px;

    font-weight:700;

    white-space:nowrap;

}


/*==================================================
PRIVATE BADGE
==================================================*/

.private-badge{

    display:inline-flex;

    align-items:center;

    justify-content:center;

    padding:8px 16px;

    border-radius:40px;

    background:#FDECEC;

    color:#B04F4A;

    font-size:13px;

    font-weight:700;

    white-space:nowrap;

}


/*==================================================
FOOTER
==================================================*/

.anonymous-footer{

    padding:25px 30px;

    background:#FCFAF8;

    border-top:1px solid #EEE3D6;

    display:flex;

    justify-content:flex-end;

}


/*==================================================
BUTTON
==================================================*/

.adjust-share-btn{

    border:none;

    height:48px;

    padding:0 24px;

    border-radius:12px;

    background:#2F7058;

    color:#fff;

    font-size:15px;

    font-weight:600;

    cursor:pointer;

    display:flex;

    align-items:center;

    gap:10px;

    transition:.30s;

}


.adjust-share-btn:hover{

    background:#1F5743;

    transform:translateY(-2px);

    box-shadow:0 10px 25px rgba(47,112,88,.18);

}


/*==================================================
RESPONSIVE
==================================================*/

@media(max-width:991px){

.visibility-header{

    flex-direction:column;

}

.preview-card-header,
.anonymous-header{

    flex-direction:column;
    align-items:flex-start;
    gap:18px;

}

.preview-item,
.anonymous-row{

    flex-direction:column;

}

.item-right{

    min-width:auto;

}

.visibility-header h1{

    font-size:40px;

}

}


@media(max-width:767px){

.visibility-preview-page{

    padding:20px;

}

.visibility-header h1{

    font-size:32px;

}

.visibility-tab-wrapper{

    flex-direction:column;

}

.visibility-tab{

    width:100%;
    justify-content:center;

}

.preview-card-header,
.anonymous-header,
.preview-item,
.anonymous-row,
.anonymous-footer{

    padding:18px;

}

.candidate-avatar{

    width:60px;
    height:60px;
    font-size:18px;

}

.profile-info h2,
.candidate-info h2{

    font-size:22px;

}

}
</style>
<section class="visibility-preview-page">

    <div class="visibility-container">

        <!--=========================
            PAGE HEADER
        =========================-->

        <div class="visibility-header">

            <div class="visibility-header-left">

                <!-- Breadcrumb -->

                <div class="visibility-breadcrumb">

                    <span>Candidate</span>

                    <i class="fa-solid fa-angle-right"></i>

                    <strong>Preview</strong>

                </div>


                <!-- Small Label -->

                <span class="visibility-label">

                    Visibility Preview

                </span>


                <!-- Title -->

                <h1>

                    See exactly what is shared

                </h1>


                <!-- Description -->

                <p>

                    Switch tabs to see your complete profile and exactly
                    what a hotel receives based on your privacy settings.

                </p>

            </div>



            <!-- Right Button -->

            <div class="visibility-header-right">

                <button class="visibility-edit-btn">

                    <i class="fa-solid fa-pen"></i>

                    Edit Privacy

                </button>

            </div>

        </div>



        <!--=========================
            TABS
        =========================-->

        <div class="visibility-tab-wrapper">

            <button
                class="visibility-tab active"
                data-tab="fullProfile">

                <i class="fa-regular fa-user"></i>

                Full Profile

            </button>


            <button
                class="visibility-tab"
                data-tab="hotelPreview">

                <i class="fa-regular fa-eye"></i>

                What a hotel sees

            </button>

        </div>



        <!--=========================
            TAB CONTENT
        =========================-->

        <div class="visibility-content">



            <!--================================

                    TAB 01

            =================================-->

            <div
                id="fullProfile"
                class="visibility-tab-content active">



             <div class="preview-card">

    <!--==========================
        Profile Header
    ===========================-->

    <div class="preview-card-header">

        <div class="profile-info">

            <h2>Raghav Sharma</h2>

            <p>
                Front Office Manager
                <span>•</span>
                9 Years
                <span>•</span>
                Indore
            </p>

        </div>

        <div class="profile-status">

            <span class="status-chip">

                <i class="fa-regular fa-eye"></i>

                Visible to you & Insight desk

            </span>

        </div>

    </div>



    <!--==========================
        Information Rows
    ===========================-->

    <div class="preview-table">


        <!-- Row -->

        <div class="preview-item">

            <div class="item-left">

                <label>Full name</label>

                <p>Raghav Sharma</p>

            </div>

            <div class="item-right">

                <span class="shared-badge">

                    <i class="fa-regular fa-eye"></i>

                    Shared

                </span>

            </div>

        </div>


        <!-- Row -->

        <div class="preview-item">

            <div class="item-left">

                <label>Contact</label>

                <p>On file</p>

            </div>

            <div class="item-right">

                <span class="shared-badge">

                    <i class="fa-regular fa-eye"></i>

                    Shared

                </span>

            </div>

        </div>


        <!-- Row -->

        <div class="preview-item">

            <div class="item-left">

                <label>Current compensation</label>

                <p>₹75K / Month</p>

            </div>

            <div class="item-right">

                <span class="shared-badge">

                    <i class="fa-regular fa-eye"></i>

                    Shared

                </span>

            </div>

        </div>


        <!-- Row -->

        <div class="preview-item">

            <div class="item-left">

                <label>Notice period</label>

                <p>30 Days</p>

            </div>

            <div class="item-right">

                <span class="shared-badge">

                    <i class="fa-regular fa-eye"></i>

                    Shared

                </span>

            </div>

        </div>


        <!-- Row -->

        <div class="preview-item">

            <div class="item-left">

                <label>System personality</label>

                <p>
                    System Improver
                    •
                    Luxury Experience Curator
                </p>

            </div>

            <div class="item-right">

                <span class="shared-badge">

                    <i class="fa-regular fa-eye"></i>

                    Shared

                </span>

            </div>

        </div>


        <!-- Row -->

        <div class="preview-item">

            <div class="item-left">

                <label>Achievements</label>

                <p>
                    2 (1 measurable)
                </p>

            </div>

            <div class="item-right">

                <span class="shared-badge">

                    <i class="fa-regular fa-eye"></i>

                    Shared

                </span>

            </div>

        </div>


        <!-- Row -->

        <div class="preview-item last">

            <div class="item-left">

                <label>What hotels should know</label>

                <p>

                    Limited wildlife exposure but strong on guest
                    recovery and team discipline.

                </p>

            </div>

            <div class="item-right">

                <span class="shared-badge">

                    <i class="fa-regular fa-eye"></i>

                    Shared

                </span>

            </div>

        </div>


    </div>

</div>



            </div>



            <!--================================

                    TAB 02

            =================================-->

            <div
                id="hotelPreview"
                class="visibility-tab-content">



               <div class="anonymous-preview-card">

    <!--==================================
        Green Information Bar
    ===================================-->

    <div class="anonymous-alert">

        <div class="alert-left">

            <i class="fa-solid fa-shield-heart"></i>

            <div>

                <strong>
                    This is exactly what hotels will see.
                </strong>

                <p>
                    Your name and contact details remain hidden until you approve a request.
                </p>

            </div>

        </div>

    </div>



    <!--==================================
        Candidate Header
    ===================================-->

    <div class="anonymous-header">

        <div class="candidate-avatar">

            R.S.

        </div>


        <div class="candidate-info">

            <h2>

                Anonymous Hospitality Candidate

            </h2>

            <p>

                Front Office Manager

                <span>•</span>

                9 Years

                <span>•</span>

                Indore

            </p>

        </div>


        <div class="candidate-status">

            <span class="anonymous-badge">

                <i class="fa-solid fa-user-secret"></i>

                Anonymous Preview

            </span>

        </div>

    </div>



    <!--==================================
        Shared Information
    ===================================-->

    <div class="anonymous-table">


        <!-- Row -->

        <div class="anonymous-row">

            <div>

                <label>Name</label>

                <p>

                    Hidden until approval

                </p>

            </div>

            <span class="private-badge">

                Private

            </span>

        </div>



        <!-- Row -->

        <div class="anonymous-row">

            <div>

                <label>Contact Details</label>

                <p>

                    Hidden until approval

                </p>

            </div>

            <span class="private-badge">

                Private

            </span>

        </div>



        <!-- Row -->

        <div class="anonymous-row">

            <div>

                <label>Current Employer</label>

                <p>

                    Hidden

                </p>

            </div>

            <span class="private-badge">

                Private

            </span>

        </div>



        <!-- Row -->

        <div class="anonymous-row">

            <div>

                <label>Experience</label>

                <p>

                    9 Years Hospitality Experience

                </p>

            </div>

            <span class="shared-green">

                Shared

            </span>

        </div>



        <!-- Row -->

        <div class="anonymous-row">

            <div>

                <label>Current Role</label>

                <p>

                    Front Office Manager

                </p>

            </div>

            <span class="shared-green">

                Shared

            </span>

        </div>



        <!-- Row -->

        <div class="anonymous-row">

            <div>

                <label>Preferred Property Type</label>

                <p>

                    Boutique Resort

                    •

                    Wildlife Resort

                </p>

            </div>

            <span class="shared-green">

                Shared

            </span>

        </div>



        <!-- Row -->

        <div class="anonymous-row">

            <div>

                <label>System Personality</label>

                <p>

                    System Improver

                    •

                    Luxury Experience Curator

                </p>

            </div>

            <span class="shared-green">

                Shared

            </span>

        </div>



        <!-- Row -->

        <div class="anonymous-row">

            <div>

                <label>Career Summary</label>

                <p>

                    Strong guest recovery, SOP implementation,
                    service quality improvement and team leadership.

                </p>

            </div>

            <span class="shared-green">

                Shared

            </span>

        </div>

    </div>



    <!--==================================
        Bottom Footer
    ===================================-->

    <div class="anonymous-footer">

        <button class="adjust-share-btn">

            <i class="fa-solid fa-sliders"></i>

            Adjust What Is Shared

        </button>

    </div>

</div>



            </div>



        </div>

    </div>

</section>

<script>
    /*==================================================
PREVIEW PAGE
==================================================*/

document.addEventListener("DOMContentLoaded", function () {

    /*==============================
      TAB SWITCH
    ==============================*/

    const tabs = document.querySelectorAll(".visibility-tab");
    const pages = document.querySelectorAll(".visibility-tab-content");

    tabs.forEach((tab) => {

        tab.addEventListener("click", function () {

            const target = this.getAttribute("data-tab");

            /* Remove Active */

            tabs.forEach((btn) => {

                btn.classList.remove("active");

            });

            pages.forEach((page) => {

                page.classList.remove("active");

            });

            /* Add Active */

            this.classList.add("active");

            document
                .getElementById(target)
                .classList.add("active");

        });

    });




    /*==============================
      BUTTON RIPPLE EFFECT
    ==============================*/

    document.querySelectorAll("button").forEach(function (button) {

        button.addEventListener("mouseenter", function () {

            button.style.transition = ".25s";

        });

    });




    /*==============================
      ROW HOVER
    ==============================*/

    document
        .querySelectorAll(".preview-item,.anonymous-row")
        .forEach(function (row) {

            row.addEventListener("mouseenter", function () {

                row.style.transform = "translateX(4px)";

            });

            row.addEventListener("mouseleave", function () {

                row.style.transform = "translateX(0px)";

            });

        });




    /*==============================
      EDIT PRIVACY BUTTON
    ==============================*/

    const editBtn = document.querySelector(".visibility-edit-btn");

    if (editBtn) {

        editBtn.addEventListener("click", function () {

            // Replace this with your Laravel route
            // window.location.href = "/profile/privacy";

            alert("Redirect to Privacy Page");

        });

    }




    /*==============================
      ADJUST SHARE BUTTON
    ==============================*/

    const adjustBtn = document.querySelector(".adjust-share-btn");

    if (adjustBtn) {

        adjustBtn.addEventListener("click", function () {

            // Replace with your route
            // window.location.href="/profile/privacy";

            alert("Open Privacy Settings");

        });

    }

});
</script>