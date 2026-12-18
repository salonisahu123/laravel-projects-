<style>
/* =========================================================
   JOB TABS — HERO THEME
========================================================= */

.bottom-bar {
    width: 100%;
    max-width: 760px;
    margin: 35px auto 30px;
    padding: 0 20px;
    box-sizing: border-box;
}

.bottom-bar-inner {
    width: 100%;
    background: transparent;
    border: 0;
    box-shadow: none;
    padding: 0;
}

.bottom-menu {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    align-items: center;
    gap: 8px;
}


/* =========================================================
   TAB
========================================================= */

.bottom-item {
    position: relative;

    display: flex;
    align-items: center;
    justify-content: center;

    gap: 10px;

    min-height: 52px;
    padding: 0 20px;

    color: rgba(255,255,255,.72);

    background: rgba(255,255,255,.035);

    border: 1px solid rgba(255,255,255,.10);
    border-radius: 12px;

    text-decoration: none;

    font-size: 14px;
    font-weight: 700;

    transition: all .3s ease;
}


/* =========================================================
   ICON
========================================================= */

.bottom-item i {
    width: 30px;
    height: 30px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 8px;

    background: rgba(255,255,255,.07);

    color: #d9a52f;

    font-size: 13px;

    transition: all .3s ease;
}


/* =========================================================
   HOVER
========================================================= */

.bottom-item:hover {
    color: #ffffff;

    background: rgba(255,255,255,.07);

    border-color: rgba(218,169,55,.35);

    transform: translateY(-2px);
}

.bottom-item:hover i {
    background: rgba(218,169,55,.15);

    color: #e2ad38;

    transform: scale(1.08);
}


/* =========================================================
   ACTIVE TAB
========================================================= */

.bottom-item.active {
    color: #ffffff;

    background: rgba(255,255,255,.075);

    border-color: rgba(218,169,55,.35);

    box-shadow:
        0 8px 25px rgba(0,0,0,.08);
}


/* =========================================================
   ACTIVE ICON
========================================================= */

.bottom-item.active i {
    background: rgba(218,169,55,.15);

    color: #e2ad38;
}


/* =========================================================
   GOLD ACTIVE LINE
========================================================= */

.bottom-item.active::after {
    content: "";

    position: absolute;

    left: 50%;
    bottom: -6px;

    width: 42px;
    height: 3px;

    transform: translateX(-50%);

    background: #dca52f;

    border-radius: 50px;

    box-shadow:
        0 0 10px rgba(220,165,47,.35);
}


/* =========================================================
   MOBILE
========================================================= */

@media (max-width: 600px) {

    .bottom-bar {
        width: 100%;
        max-width: 100%;

        margin: 25px auto 25px;

        padding: 0 12px;
    }

    .bottom-menu {
        gap: 5px;
    }

    .bottom-item {
        min-height: 46px;

        padding: 0 8px;

        gap: 6px;

        font-size: 12px;

        border-radius: 10px;
    }

    .bottom-item i {
        width: 27px;
        height: 27px;

        font-size: 11px;
    }

    .bottom-item.active::after {
        width: 30px;
        height: 2px;

        bottom: -5px;
    }
}


/* =========================================================
   SMALL MOBILE
========================================================= */

@media (max-width: 380px) {

    .bottom-bar {
        padding: 0 8px;
    }

    .bottom-item {
        min-height: 43px;

        padding: 0 4px;

        font-size: 11px;

        gap: 4px;
    }

    .bottom-item i {
        width: 24px;
        height: 24px;

        font-size: 10px;
    }
}
</style>


<!-- =========================================================
     JOB TABS
========================================================= -->

<div class="bottom-bar">

    <div class="bottom-bar-inner">

        <nav class="bottom-menu" aria-label="Job Navigation">

            <!-- HOME -->
            <a
                href="{{ route('jobs.tab-section') }}"
                class="bottom-item {{ request()->routeIs('jobs.tab-section') ? 'active' : '' }}"
            >
                <i class="fas fa-house"></i>
                <span>Home</span>
            </a>


            <!-- CANDIDATES -->
            <a
                href="{{ route('candidates') }}"
                class="bottom-item {{ request()->routeIs('candidates') ? 'active' : '' }}"
            >
                <i class="fas fa-users"></i>
                <span>Candidates</span>
            </a>


            <!-- MATCH -->
            <a
                href="{{ route('match') }}"
                class="bottom-item {{ request()->routeIs('match') ? 'active' : '' }}"
            >
                <i class="fas fa-handshake"></i>
                <span>Match</span>
            </a>

        </nav>

    </div>

</div>


<!-- =========================================================
     FONT AWESOME
     Agar aapke layout me already loaded hai to isko
     dobara add karne ki zarurat nahi hai.
========================================================= -->

<link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
>
<script>

document.addEventListener("DOMContentLoaded",function(){

    const profile=document.querySelector(".bottom-profile");

    profile.addEventListener("click",function(e){

        e.stopPropagation();

        this.classList.toggle("active");

    });

    document.addEventListener("click",function(){

        profile.classList.remove("active");

    });

});




const profileMenu = document.getElementById("profileMenu");
const profileTrigger = document.getElementById("profileTrigger");

profileTrigger.addEventListener("click", function (e) {

    e.stopPropagation();

    profileMenu.classList.toggle("active");

});

document.addEventListener("click", function (e) {

    if (!profileMenu.contains(e.target)) {

        profileMenu.classList.remove("active");

    }

});
</script>

