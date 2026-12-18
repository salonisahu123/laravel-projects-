
<style>

    /*==================================================
ACHIEVEMENTS PAGE
==================================================*/

.achievement-page{
    padding:30px 0 60px;
}

.achievement-wrapper{
    display:grid;
    grid-template-columns:1.1fr .9fr;
    gap:22px;
    align-items:flex-start;
}


/*==================================================
LEFT FORM CARD
==================================================*/

.achievement-form-card{
    background:#fff;
    border:1px solid #E2D6C8;
    border-radius:18px;
    padding:22px;
    box-shadow:0 10px 25px rgba(0,0,0,.05);
}

.achievement-card-header{
    text-align:center;
    margin-bottom:16px;
}

.achievement-card-header h3{
    margin:0;
    font-size:26px;
    font-family:"Playfair Display",serif;
    color:#2B241D;
}


/*==================================================
SUGGESTION CHIPS
==================================================*/

.achievement-chip-group{
    display:flex;
    flex-wrap:wrap;
    justify-content:center;
    gap:8px;
    margin-bottom:22px;
}

.achievement-chip{
    padding:8px 14px;
    border:1px solid #DCCFBE;
    background:#FDFBF8;
    border-radius:9px;
    font-size:12px;
    font-weight:600;
    color:#6B6258;
    cursor:pointer;
    transition:.30s;
}

.achievement-chip:hover{
    background:#184C3A;
    border-color:#184C3A;
    color:#fff;
}


/*==================================================
FORM
==================================================*/

.achievement-form{
    display:flex;
    flex-direction:column;
    gap:18px;
}

.achievement-row{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:16px;
}

.achievement-field{
    display:flex;
    flex-direction:column;
}

.achievement-field label{
    margin-bottom:8px;
    font-size:13px;
    font-weight:700;
    color:#5F564B;
}

.achievement-field input,
.achievement-field select,
.achievement-field textarea{
    width:100%;
    border:1px solid #DCCFBE;
    border-radius:10px;
    background:#fff;
    padding:12px 14px;
    font-size:13px;
    color:#444;
    transition:.30s;
    font-family:inherit;
}

.achievement-field input{
    height:46px;
}

.achievement-field textarea{
    resize:vertical;
    min-height:78px;
}

.achievement-field input:focus,
.achievement-field select:focus,
.achievement-field textarea:focus{
    outline:none;
    border-color:#184C3A;
    box-shadow:0 0 0 3px rgba(24,76,58,.08);
}

/*==================================================
ADD BUTTON
==================================================*/

.achievement-submit{
    display:flex;
    justify-content:center;
    margin-top:8px;
}

.achievement-add-btn{
    min-width:110px;
    height:46px;
    border:none;
    border-radius:12px;
    background:linear-gradient(135deg,#184C3A,#2B7A5A);
    color:#fff;
    font-size:14px;
    font-weight:700;
    cursor:pointer;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    transition:.30s;
    box-shadow:0 12px 24px rgba(24,76,58,.22);
}

.achievement-add-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 18px 30px rgba(24,76,58,.30);
}


/*==================================================
RIGHT SIDEBAR
==================================================*/

.achievement-sidebar{
    display:flex;
    flex-direction:column;
    gap:18px;
}

.achievement-sidebar-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.achievement-sidebar-header h3{
    margin:0;
    font-size:24px;
    font-family:"Playfair Display",serif;
    color:#2C241C;
}

.achievement-count{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    width:24px;
    height:24px;
    margin-left:8px;
    border-radius:50%;
    background:#EEF8F3;
    color:#184C3A;
    font-size:12px;
    font-weight:700;
}


/*==================================================
EVIDENCE CARD
==================================================*/

.evidence-card{
    position:relative;
    background:#fff;
    border:1px solid #E2D6C8;
    border-radius:16px;
    padding:18px;
    transition:.30s;
    box-shadow:0 8px 20px rgba(0,0,0,.05);
}

.evidence-card:hover{
    transform:translateY(-2px);
    box-shadow:0 14px 28px rgba(0,0,0,.08);
}

.evidence-top{
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
    gap:10px;
    margin-bottom:12px;
}

.evidence-top h4{
    margin:0;
    font-size:15px;
    line-height:1.45;
    color:#2B241C;
    font-weight:700;
}

.evidence-card p{
    margin:0 0 8px;
    font-size:12px;
    color:#777065;
    font-weight:600;
}

.evidence-card small{
    display:block;
    font-size:12px;
    line-height:1.7;
    color:#8A8074;
}


/*==================================================
BADGES
==================================================*/

.evidence-badge{
    display:inline-flex;
    align-items:center;
    gap:5px;
    padding:6px 10px;
    border-radius:30px;
    background:#EEF8F3;
    color:#184C3A;
    font-size:11px;
    font-weight:700;
    white-space:nowrap;
}

.evidence-badge i{
    font-size:10px;
}

.evidence-metric{
    padding:6px 10px;
    border-radius:30px;
    background:#FFF3E8;
    color:#C96B22;
    font-size:11px;
    font-weight:700;
    white-space:nowrap;
}


/*==================================================
DELETE BUTTON
==================================================*/

.evidence-delete{
    position:absolute;
    right:16px;
    bottom:16px;
    width:34px;
    height:34px;
    border:none;
    border-radius:50%;
    background:#F6F4EF;
    color:#8B8176;
    cursor:pointer;
    transition:.30s;
}

.evidence-delete:hover{
    background:#184C3A;
    color:#fff;
}


/*==================================================
RESPONSIVE
==================================================*/

@media(max-width:1100px){

    .achievement-wrapper{
        grid-template-columns:1fr;
    }

    .achievement-sidebar{
        margin-top:10px;
    }

}

@media(max-width:768px){

    .achievement-row{
        grid-template-columns:1fr;
    }

    .achievement-chip-group{
        justify-content:flex-start;
    }

    .achievement-sidebar-header h3{
        font-size:20px;
    }

    .evidence-top{
        flex-direction:column;
    }

    .achievement-add-btn{
        width:100%;
    }

}
    </style>

<section id="candidateAchievements" class="achievement-page">

    <div class="achievement-wrapper">

        <!--====================================-->
        <!-- Left Form -->
        <!--====================================-->

        <div class="achievement-form-card">

            <div class="achievement-card-header">

                <h3>Add an achievement</h3>

            </div>

            <!-- Achievement Suggestions -->

            <div class="achievement-chip-group">

                <button type="button" class="achievement-chip">
                    Increased ARR
                </button>

                <button type="button" class="achievement-chip">
                    Improved guest reviews
                </button>

                <button type="button" class="achievement-chip">
                    Reduced food cost
                </button>

                <button type="button" class="achievement-chip">
                    Reduced attrition
                </button>

                <button type="button" class="achievement-chip">
                    Managed pre-opening
                </button>

                <button type="button" class="achievement-chip">
                    Built SOPs
                </button>

                <button type="button" class="achievement-chip">
                    Improved OTA ranking
                </button>

                <button type="button" class="achievement-chip">
                    Stabilised team
                </button>

            </div>

            <!--===============================-->
            <!-- Form -->
            <!--===============================-->

            <form class="achievement-form">

                <!-- Title -->

                <div class="achievement-field">

                    <label>Title</label>

                    <input
                        type="text"
                        placeholder="">

                </div>


                <!-- Area -->

                <div class="achievement-row">

                    <div class="achievement-field">

                        <label>Area</label>

                        <input
                            type="text"
                            placeholder="">

                    </div>

                    <div class="achievement-field">

                        <label>Property type</label>

                        <select>

                            <option>Select...</option>

                            <option>Hotel</option>

                            <option>Resort</option>

                            <option>Business Hotel</option>

                            <option>Boutique Resort</option>

                        </select>

                    </div>

                </div>


                <!-- Problem Before -->

                <div class="achievement-field">

                    <label>Problem before</label>

                    <textarea
                        rows="3"></textarea>

                </div>


                <!-- Personal Role -->

                <div class="achievement-field">

                    <label>Your personal role</label>

                    <textarea
                        rows="3"></textarea>

                </div>


                <!-- Action Taken -->

                <div class="achievement-field">

                    <label>Action taken</label>

                    <textarea
                        rows="3"></textarea>

                </div>


                <!-- Measurable Result -->

                <div class="achievement-field">

                    <label>Measurable result</label>

                    <textarea
                        rows="3"
                        placeholder="e.g. Review 4.1 → 4.5 in 6 months"></textarea>

                </div>
                                <!--================================-->
                <!-- Bottom Fields -->
                <!--================================-->

                <div class="achievement-row">

                    <div class="achievement-field">

                        <label>Period</label>

                        <input
                            type="text"
                            placeholder="">

                    </div>

                    <div class="achievement-field">

                        <label>Who can corroborate?</label>

                        <input
                            type="text"
                            placeholder="">

                    </div>

                </div>


                <div class="achievement-row">

                    <div class="achievement-field">

                        <label>Proof available?</label>

                        <input
                            type="text"
                            placeholder="">

                    </div>

                    <div class="achievement-field">

                        <label>What you learned</label>

                        <input
                            type="text"
                            placeholder="">

                    </div>

                </div>


                <!--================================-->
                <!-- Add Button -->
                <!--================================-->

                <div class="achievement-submit">

                    <button
                        type="button"
                        class="achievement-add-btn">

                        <i class="fa-solid fa-plus"></i>

                        Add

                    </button>

                </div>

            </form>

        </div>


        <!--====================================-->
        <!-- Right Side Evidence -->
        <!--====================================-->

        <div class="achievement-sidebar">

            <div class="achievement-sidebar-header">

                <h3>

                    Your evidence

                    <span class="achievement-count">

                        2

                    </span>

                </h3>

            </div>


            <!-- Evidence Card 1 -->

            <div class="evidence-card">

                <div class="evidence-top">

                    <h4>

                        Cut guest-complaint escalations 40%

                    </h4>

                    <span class="evidence-badge">

                        <i class="fa-solid fa-circle-check"></i>

                        Measurable

                    </span>

                </div>

                <p>

                    Front Office · Former GM

                </p>

                <small>

                    Guest escalations down ~40% in 6 months; review improved from 4.1 → 4.5.

                </small>

                <button
                    type="button"
                    class="evidence-delete">

                    <i class="fa-regular fa-trash-can"></i>

                </button>

            </div>


            <!-- Evidence Card 2 -->

            <div class="evidence-card">

                <div class="evidence-top">

                    <h4>

                        Stabilised a demoralised FO team

                    </h4>

                    <span class="evidence-metric">

                        Add metric

                    </span>

                </div>

                <p>

                    Front Office · HR Head

                </p>

                <small>

                    Attrition down; discipline restored.

                </small>

                <button
                    type="button"
                    class="evidence-delete">

                    <i class="fa-regular fa-trash-can"></i>

                </button>

            </div>

        </div>

    </div>

</section>

<script>

    /*==================================================
ACHIEVEMENT PAGE
==================================================*/

document.addEventListener("DOMContentLoaded", function () {

    /*=========================================
    SUGGESTION CHIPS
    =========================================*/

    document.querySelectorAll(".achievement-chip").forEach(function(chip){

        chip.addEventListener("click",function(){

            this.classList.toggle("active");

        });

    });


    /*=========================================
    ADD ACHIEVEMENT
    =========================================*/

    const addBtn=document.querySelector(".achievement-add-btn");
    const sidebar=document.querySelector(".achievement-sidebar");
    const count=document.querySelector(".achievement-count");

    function updateCount(){

        count.textContent=
        document.querySelectorAll(".evidence-card").length;

    }

    addBtn?.addEventListener("click",function(){

        let title=document.querySelector('input[type="text"]').value.trim();

        if(title===""){

            alert("Please enter achievement title.");

            return;

        }

        const card=document.createElement("div");

        card.className="evidence-card";

        card.innerHTML=`

            <div class="evidence-top">

                <h4>${title}</h4>

                <span class="evidence-badge">

                    <i class="fa-solid fa-circle-check"></i>

                    Measurable

                </span>

            </div>

            <p>

                Newly Added

            </p>

            <small>

                Achievement added successfully.

            </small>

            <button
                type="button"
                class="evidence-delete">

                <i class="fa-regular fa-trash-can"></i>

            </button>

        `;

        sidebar.appendChild(card);

        updateCount();

        document.querySelector(".achievement-form").reset();

    });


    /*=========================================
    DELETE CARD
    =========================================*/

    document.addEventListener("click",function(e){

        if(e.target.closest(".evidence-delete")){

            e.target.closest(".evidence-card").remove();

            updateCount();

        }

    });


    updateCount();

});
</script>