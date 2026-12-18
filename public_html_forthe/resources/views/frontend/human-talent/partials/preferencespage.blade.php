
<style>
    /*=========================================
    GOOGLE FONT
=========================================*/

@import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap');

/*=========================================
    ROOT
=========================================*/

:root{

    --bg:#f8f3ec;
    --card:#ffffff;

    --heading:#24211d;
    --text:#67625c;

    --border:#e7ddd0;

    --primary:#bf6f36;

    --shadow:
        0 8px 20px rgba(46,35,20,.06);

    --hover:
        0 18px 35px rgba(46,35,20,.10);

}

/*=========================================
    SECTION
=========================================*/

.preferences-section{

    background:var(--bg);

    padding:35px;

    min-height:auto;

    font-family:'DM Sans',sans-serif;

}

/*=========================================
    CONTAINER
=========================================*/

.preferences-container{

    max-width:1250px;

    margin:auto;

}

/*=========================================
    HEADER
=========================================*/

.preferences-top{

    display:flex;

    justify-content:space-between;

    align-items:flex-start;

    margin-bottom:28px;

}

/*=========================================
    BREADCRUMB
=========================================*/

.breadcrumb{

    display:flex;

    align-items:center;

    gap:10px;

    font-size:14px;

    color:#8c847d;

    margin-bottom:18px;

}

.breadcrumb i{

    font-size:10px;

}

.breadcrumb .active{

    color:#36322d;

    font-weight:700;

}

/*=========================================
    SUB TITLE
=========================================*/

.section-subtitle{

    display:inline-flex;

    align-items:center;

    gap:10px;

    color:var(--primary);

    font-size:12px;

    font-weight:700;

    text-transform:uppercase;

    letter-spacing:2px;

    margin-bottom:14px;

}

.section-subtitle::before{

    content:"";

    width:38px;

    height:2px;

    border-radius:20px;

    background:var(--primary);

}

/*=========================================
    TITLE
=========================================*/

.preferences-heading h2{

    margin:0;

    font-family:'Playfair Display',serif;

    font-size:46px;

    color:var(--heading);

    line-height:1.1;

}

.preferences-heading p{

    margin-top:12px;

    font-size:15px;

    color:var(--text);

}

/*=========================================
    BUTTON
=========================================*/

.edit-btn{

    height:46px;

    padding:0 22px;

    border-radius:12px;

    border:1px solid #d9cdbc;

    background:#fff;

    display:flex;

    align-items:center;

    gap:10px;

    cursor:pointer;

    font-size:14px;

    font-weight:600;

    color:#335b49;

    transition:.35s;

    box-shadow:var(--shadow);

}

.edit-btn:hover{

    transform:translateY(-3px);

    background:#edf5ef;

}

/*=========================================
    GRID
=========================================*/

.preferences-grid{

    display:grid;

    grid-template-columns:repeat(2,1fr);

    gap:18px;

}

/*=========================================
    CARD
=========================================*/

.preference-card{

    background:var(--card);

    border:1px solid var(--border);

    border-radius:18px;

    padding:22px;

    display:flex;

    gap:18px;

    align-items:flex-start;

    min-height:155px;

    transition:.35s;

    position:relative;

    overflow:hidden;

    box-shadow:var(--shadow);

}

.preference-card:hover{

    transform:translateY(-5px);

    box-shadow:var(--hover);

}

/* Top Accent */

.preference-card::before{

    content:"";

    position:absolute;

    left:0;

    top:0;

    width:100%;

    height:3px;

    background:linear-gradient(
        90deg,
        #c98957,
        #efd7c2,
        transparent
    );

}

/*=========================================
    ICON
=========================================*/

.card-icon{

    width:52px;

    height:52px;

    border-radius:14px;

    display:flex;

    align-items:center;

    justify-content:center;

    flex-shrink:0;

    font-size:20px;

}

.card-content{

    flex:1;

}

.card-content h3{

    margin:0 0 16px;

    font-size:23px;

    line-height:1.2;

    color:#222;

    font-family:'Playfair Display',serif;

}

/*=========================================
    TAGS WRAPPER
=========================================*/

.tags{

    display:flex;

    flex-wrap:wrap;

    gap:10px;

}

/*=========================================
    TAG
=========================================*/

.tag{

    display:inline-flex;

    align-items:center;

    justify-content:center;

    padding:8px 14px;

    border-radius:8px;

    font-size:13px;

    font-weight:600;

    line-height:1;

    white-space:nowrap;

    transition:.30s;

    border:1px solid transparent;

    cursor:default;

}

.tag:hover{

    transform:translateY(-2px);

}


/*=========================================
    GREEN
=========================================*/

.card-icon.green{

    background:#e7f3ea;

    color:#41745b;

}

.tag.green{

    background:#e8f4ec;

    color:#45765f;

    border-color:#d5e8db;

}


/*=========================================
    ORANGE
=========================================*/

.card-icon.orange{

    background:#fff0e7;

    color:#c06f45;

}

.tag.orange{

    background:#fdebe1;

    color:#bf7148;

    border-color:#f5d8c6;

}


/*=========================================
    BLUE
=========================================*/

.card-icon.blue{

    background:#eaf2fb;

    color:#4a78a7;

}

.tag.blue{

    background:#edf5ff;

    color:#4b78a5;

    border-color:#d7e6fa;

}


/*=========================================
    YELLOW
=========================================*/

.card-icon.purple{

    background:#f1ebfb;

    color:#785bb4;

}

.tag.yellow{

    background:#fdf3d9;

    color:#9b7a2c;

    border-color:#f4e3b1;

}


/*=========================================
    GROWTH CARD
=========================================*/

.growth-card{

    align-items:center;

}

.growth-card h4{

    margin:5px 0 10px;

    font-size:18px;

    font-weight:700;

    color:#2b2b2b;

}

.growth-card p{

    margin:0;

    font-size:14px;

    color:#666;

    line-height:1.6;

    max-width:300px;

}


/*=========================================
    CARD HOVER EFFECT
=========================================*/

.preference-card:hover .card-icon{

    transform:scale(1.08);

}

.card-icon{

    transition:.35s;

}

.preference-card:hover .tag{

    box-shadow:0 6px 14px rgba(0,0,0,.08);

}


/*=========================================
    RESPONSIVE
=========================================*/

@media(max-width:991px){

.preferences-top{

    flex-direction:column;

    gap:20px;

}

.preferences-grid{

    grid-template-columns:1fr;

}

.preferences-heading h2{

    font-size:38px;

}

}


@media(max-width:767px){

.preferences-section{

    padding:20px;

}

.preference-card{

    padding:18px;

    min-height:auto;

}

.preferences-heading h2{

    font-size:30px;

}

.card-content h3{

    font-size:20px;

}

.edit-btn{

    width:100%;

    justify-content:center;

}

.tags{

    gap:8px;

}

.tag{

    font-size:12px;

    padding:7px 12px;

}

}
</style>

<section id="preferences" class="preferences-section">

    <div class="preferences-container">

        <!--==============================
            Header
        ==============================-->

        <div class="preferences-top">

            <div class="preferences-heading">

                <div class="breadcrumb">

                    <span>Candidate</span>

                    <i class="fa-solid fa-angle-right"></i>

                    <span class="active">Preferences</span>

                </div>

                <span class="section-subtitle">
                    PREFERENCES
                </span>

                <h2>
                    Where you fit best
                </h2>

                <p>
                    Editable from your profile anytime.
                </p>

            </div>

            <div class="preferences-action">

                <button class="edit-btn">

                    <i class="fa-regular fa-pen-to-square"></i>

                    Edit Preferences

                </button>

            </div>

        </div>



        <!--==============================
            Cards
        ==============================-->

        <div class="preferences-grid">

            <!-- Card 1 -->

            <div class="preference-card">

                <div class="card-icon green">

                    <i class="fa-solid fa-hotel"></i>

                </div>

                <div class="card-content">

                    <h3>
                        Best-fit Property Types
                    </h3>

                    <div class="tags">

                        <span class="tag green">
                            Boutique Resort
                        </span>

                        <span class="tag green">
                            Wildlife Resort
                        </span>

                    </div>

                </div>

            </div>



            <!-- Card 2 -->

            <div class="preference-card">

                <div class="card-icon orange">

                    <i class="fa-solid fa-circle-exclamation"></i>

                </div>

                <div class="card-content">

                    <h3>
                        Use Caution With
                    </h3>

                    <div class="tags">

                        <span class="tag orange">
                            Turnaround Property
                        </span>

                        <span class="tag orange">
                            Pre-opening Hotel
                        </span>

                    </div>

                </div>

            </div>



            <!-- Card 3 -->

            <div class="preference-card">

                <div class="card-icon blue">

                    <i class="fa-solid fa-user-gear"></i>

                </div>

                <div class="card-content">

                    <h3>
                        System Personality
                    </h3>

                    <div class="tags">

                        <span class="tag blue">
                            System Improver
                        </span>

                        <span class="tag yellow">
                            Luxury Experience Curator
                        </span>

                    </div>

                </div>

            </div>



            <!-- Card 4 -->

            <div class="preference-card growth-card">

                <div class="card-icon purple">

                    <i class="fa-solid fa-arrow-trend-up"></i>

                </div>

                <div class="card-content">

                    <h3>
                        Growth Intention
                    </h3>

                    <h4>

                        Next :
                        Operations Manager

                    </h4>

                    <p>

                        Grow with a growth-stage resort
                        building its systems.

                    </p>

                </div>

            </div>

        </div>

    </div>

</section>