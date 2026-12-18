<style>
    /*=========================================
    GOOGLE FONT
=========================================*/

@import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap');


/*=========================================
    ROOT
=========================================*/

:root{

    --bg:#f8f3ec;
    --card:#ffffff;
    --border:#ded1c0;

    --heading:#1f1d1a;
    --text:#6d665f;

    --primary:#c37039;

    --green:#285e4b;

    --shadow:
        0 10px 30px rgba(40,30,20,.05);

}


/*=========================================
    PAGE
=========================================*/

.sharing-page{

    background:var(--bg);

    padding:34px;

    min-height:100vh;

    font-family:'DM Sans',sans-serif;

}

.sharing-container{

    max-width:1220px;

    margin:auto;

}


/*=========================================
    HEADER
=========================================*/

.sharing-header{

    display:flex;

    justify-content:space-between;

    align-items:flex-start;

    margin-bottom:28px;

}


/*=========================================
    BREADCRUMB
=========================================*/

.sharing-breadcrumb{

    display:flex;

    align-items:center;

    gap:10px;

    font-size:14px;

    color:#8b837b;

    margin-bottom:16px;

}

.sharing-breadcrumb strong{

    color:#282522;

}

.sharing-breadcrumb i{

    font-size:10px;

}


/*=========================================
    LABEL
=========================================*/

.sharing-label{

    display:flex;

    align-items:center;

    gap:12px;

    color:var(--primary);

    text-transform:uppercase;

    letter-spacing:3px;

    font-size:12px;

    font-weight:700;

    margin-bottom:16px;

}

.sharing-label:before{

    content:"";

    width:40px;

    height:2px;

    background:var(--primary);

}


/*=========================================
    TITLE
=========================================*/

.sharing-left h2{

    margin:0;

    font-family:'Playfair Display',serif;

    font-size:56px;

    color:var(--heading);

    line-height:1.05;

}

.sharing-left p{

    margin-top:12px;

    color:var(--text);

    font-size:18px;

}


/*=========================================
    BUTTON
=========================================*/

.preview-btn{

    background:#fff;

    border:1px solid var(--border);

    border-radius:12px;

    padding:13px 24px;

    display:flex;

    align-items:center;

    gap:10px;

    color:var(--green);

    font-size:15px;

    font-weight:600;

    cursor:pointer;

    transition:.35s;

}

.preview-btn:hover{

    transform:translateY(-2px);

    box-shadow:var(--shadow);

}


/*=========================================
    MAIN CARD
=========================================*/

.sharing-card{

    background:#fff;

    border:1px solid var(--border);

    border-radius:20px;

    padding:30px;

    box-shadow:var(--shadow);

}


/*=========================================
    SEARCH MODE
=========================================*/

.sharing-top{

    display:flex;

    justify-content:space-between;

    align-items:center;

    margin-bottom:22px;

}

.sharing-top h3{

    margin:0;

    font-size:24px;

    color:#27231f;

    font-family:'Playfair Display',serif;

}

.sharing-top p{

    margin-top:8px;

    color:#777069;

    font-size:15px;

}


/*=========================================
    DIVIDER
=========================================*/

.sharing-card hr{

    border:none;

    border-top:1px solid #e8dfd3;

    margin:26px 0;

}


/*=========================================
    SECTION TITLE
=========================================*/

.section-title{

    text-align:center;

    font-size:15px;

    color:#7a736c;

    font-weight:700;

    margin-bottom:20px;

}


/*=========================================
    TOGGLE ROW
=========================================*/

.toggle-row{

    display:flex;

    justify-content:space-between;

    align-items:center;

    padding:15px 0;

    font-size:16px;

    color:#35322f;

    border-bottom:1px solid #f3ece5;

}

.toggle-row:last-child{

    border-bottom:none;

}


/*=========================================
    PERMISSION CARD
=========================================*/

.permission-card{

    margin-top:22px;

    background:#fff;

    border:1px solid var(--border);

    border-radius:18px;

    padding:28px;

    text-align:center;

    box-shadow:var(--shadow);

}

.permission-card h3{

    margin:0;

    font-family:'Playfair Display',serif;

    font-size:34px;

    color:#24211d;

}

.permission-card span{

    display:inline-block;

    margin-left:10px;

    padding:4px 10px;

    border-radius:20px;

    background:#ece8df;

    font-size:12px;

    font-family:'DM Sans',sans-serif;

    color:#6e685f;

    font-weight:700;

}

.permission-card p{

    margin-top:14px;

    color:#7a736c;

    font-size:15px;

}

/*=========================================
    TOGGLE SWITCH
=========================================*/

.switch{

    position:relative;

    display:inline-block;

    width:56px;

    height:30px;

    flex-shrink:0;

}

.switch input{

    display:none;

}

.slider{

    position:absolute;

    inset:0;

    cursor:pointer;

    background:#d5cab8;

    border-radius:50px;

    transition:.35s;

}

.slider:before{

    content:"";

    position:absolute;

    width:22px;

    height:22px;

    left:4px;

    top:4px;

    background:#fff;

    border-radius:50%;

    transition:.35s;

    box-shadow:0 2px 6px rgba(0,0,0,.18);

}

.switch input:checked + .slider{

    background:#285e4b;

}

.switch input:checked + .slider:before{

    transform:translateX(26px);

}


/*=========================================
    VISIBILITY OPTIONS
=========================================*/

.visibility-item{

    display:flex;

    align-items:center;

    gap:14px;

    background:#fffdfa;

    border:1px solid #ddcfbc;

    border-radius:14px;

    padding:16px 18px;

    margin-bottom:12px;

    cursor:pointer;

    transition:.30s;

    position:relative;

}

.visibility-item:hover{

    border-color:#285e4b;

    box-shadow:0 8px 18px rgba(0,0,0,.05);

}

.visibility-item input{

    display:none;

}


/*=========================================
    RADIO
=========================================*/

.radio-circle{

    width:18px;

    height:18px;

    border-radius:50%;

    border:2px solid #cdbda9;

    flex-shrink:0;

    position:relative;

}

.radio-circle::after{

    content:"";

    position:absolute;

    width:8px;

    height:8px;

    background:#285e4b;

    border-radius:50%;

    top:50%;

    left:50%;

    transform:translate(-50%,-50%) scale(0);

    transition:.25s;

}

.visibility-item.active{

    border:2px solid #285e4b;

    background:#f8fbf9;

}

.visibility-item.active .radio-circle{

    border-color:#285e4b;

}

.visibility-item.active .radio-circle::after{

    transform:translate(-50%,-50%) scale(1);

}


/*=========================================
    TEXT
=========================================*/

.visibility-item div{

    display:flex;

    flex-direction:column;

    gap:5px;

    color:#2f2b27;

    font-size:15px;

    font-weight:600;

}

.visibility-item small{

    color:#7c756d;

    font-size:13px;

    font-weight:400;

    line-height:1.5;

}


/*=========================================
    BUTTON HOVER
=========================================*/

.preview-btn:hover{

    background:#285e4b;

    color:#fff;

}

.preview-btn:hover i{

    color:#fff;

}


/*=========================================
    CARD HOVER
=========================================*/

.sharing-card:hover{

    box-shadow:

        0 18px 40px rgba(0,0,0,.08);

}

.permission-card:hover{

    transform:translateY(-3px);

    transition:.30s;

}


/*=========================================
    RESPONSIVE
=========================================*/

@media(max-width:992px){

    .sharing-header{

        flex-direction:column;

        gap:18px;

    }

    .preview-btn{

        width:100%;

        justify-content:center;

    }

}

@media(max-width:768px){

    .sharing-page{

        padding:20px;

    }

    .sharing-card{

        padding:18px;

    }

    .sharing-left h2{

        font-size:34px;

    }

    .toggle-row{

        font-size:14px;

        gap:12px;

    }

    .visibility-item{

        padding:14px;

        align-items:flex-start;

    }

    .visibility-item div{

        font-size:14px;

    }

    .visibility-item small{

        font-size:12px;

    }

    .permission-card h3{

        font-size:26px;

    }

}
</style>


<section class="sharing-page">

    <div class="sharing-container">

        <!--========================
            Header
        ========================-->

        <div class="sharing-header">

            <div class="sharing-left">

                <div class="sharing-breadcrumb">

                    <span>Candidate</span>

                    <i class="fa-solid fa-angle-right"></i>

                    <strong>Sharing</strong>

                </div>

                <span class="sharing-label">
                    PRIVACY &amp; SHARING
                </span>

                <h2>
                    You control every share
                </h2>

                <p>
                    Nothing reaches a hotel without your approval.
                </p>

            </div>

            <div class="sharing-right">

                <button class="preview-btn">

                    <i class="fa-regular fa-eye"></i>

                    Preview employer view

                </button>

            </div>

        </div>



        <!--========================
            Main Card
        ========================-->

        <div class="sharing-card">


            <!-- Search Mode -->

            <div class="sharing-top">

                <div>

                    <h3>
                        Confidential search mode
                    </h3>

                    <p>
                        Current employer protected; identity hidden until you approve.
                    </p>

                </div>

                <label class="switch">

                    <input type="checkbox" checked>

                    <span class="slider"></span>

                </label>

            </div>



            <hr>



            <!-- Hotels Can See -->

            <h5 class="section-title">

                What hotels can see

            </h5>



            <div class="toggle-row">

                <span>
                    Show full name (off = initials only)
                </span>

                <label class="switch">

                    <input type="checkbox">

                    <span class="slider"></span>

                </label>

            </div>



            <div class="toggle-row">

                <span>
                    Show phone / email before permission
                </span>

                <label class="switch">

                    <input type="checkbox">

                    <span class="slider"></span>

                </label>

            </div>



            <div class="toggle-row">

                <span>
                    Show current employer
                </span>

                <label class="switch">

                    <input type="checkbox">

                    <span class="slider"></span>

                </label>

            </div>



            <div class="toggle-row">

                <span>
                    Show salary expectation
                </span>

                <label class="switch">

                    <input type="checkbox">

                    <span class="slider"></span>

                </label>

            </div>



            <div class="toggle-row">

                <span>
                    Show references before final stage
                </span>

                <label class="switch">

                    <input type="checkbox">

                    <span class="slider"></span>

                </label>

            </div>



            <hr>



            <!-- Visibility -->

            <h5 class="section-title">

                Visibility mode

            </h5>



            <label class="visibility-item">

                <input type="radio" name="visibility">

                <span class="radio-circle"></span>

                <div>

                    Open to selected hotels

                    <small>

                        Shareable with hotels you approve.

                    </small>

                </div>

            </label>



            <label class="visibility-item">

                <input type="radio" name="visibility">

                <span class="radio-circle"></span>

                <div>

                    Insight-reviewed only

                    <small>

                        Only the advisory desk sees your full profile.

                    </small>

                </div>

            </label>



            <label class="visibility-item">

                <input type="radio" name="visibility">

                <span class="radio-circle"></span>

                <div>

                    Anonymous profile preview

                    <small>

                        Hotels see an anonymised summary first.

                    </small>

                </div>

            </label>



            <label class="visibility-item active">

                <input
                    type="radio"
                    checked
                    name="visibility">

                <span class="radio-circle"></span>

                <div>

                    Share only after approval

                    <small>

                        Every share needs your explicit approval.

                    </small>

                </div>

            </label>



            <label class="visibility-item">

                <input type="radio" name="visibility">

                <span class="radio-circle"></span>

                <div>

                    Fully private / not searchable

                    <small>

                        Hidden from all matching.

                    </small>

                </div>

            </label>


        </div>



        <!--========================
            Permission Requests
        ========================-->

        <div class="permission-card">

            <h3>

                Permission requests

                <span>

                    0 pending

                </span>

            </h3>

            <p>

                No pending requests.
                You'll be asked before any hotel sees your full profile.

            </p>

        </div>

    </div>

</section>