<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>INSIGHT by HARSH | Login</title>

    <meta name="description"
        content="Access Hospitality Opportunities, Hotel Properties, Vendors, Human Talent and Business Services.">

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=DM+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">

    <link rel="stylesheet"
        href="{{ asset('frontend/css/login.css') }}">
<style>
/*==========================================
ROOT
==========================================*/

:root{

--primary:#0b7d5c;
--primary-dark:#075540;
--primary-light:#15a77b;

--bg:#041b18;
--bg2:#072924;
--bg3:#0b3d35;

--gold:#d4af37;

--white:#ffffff;

--text:#e9f6f3;

--muted:#b9d7d1;

--border:rgba(255,255,255,.08);

--glass:rgba(255,255,255,.05);

--shadow:0 30px 70px rgba(0,0,0,.45);

}


/*==========================================
RESET
==========================================*/

*{
margin:0;
padding:0;
box-sizing:border-box;
}

html{
scroll-behavior:smooth;
}

body{

font-family:'DM Sans',sans-serif;

background:linear-gradient(135deg,#021310,#06241e,#0a4037);

color:#fff;

overflow-x:hidden;

min-height:100vh;

}


/*==========================================
BACKGROUND
==========================================*/

.login-bg{

position:fixed;

inset:0;

overflow:hidden;

z-index:-10;

}

.bg-orb{

position:absolute;

border-radius:50%;

filter:blur(120px);

opacity:.45;

animation:float 15s infinite ease-in-out;

}

.orb1{

width:500px;

height:500px;

background:#0b7d5c;

left:-150px;

top:-120px;

}

.orb2{

width:450px;

height:450px;

background:#15a77b;

right:-100px;

bottom:-120px;

animation-delay:2s;

}

.orb3{

width:350px;

height:350px;

background:#d4af37;

left:45%;

top:40%;

opacity:.18;

animation-delay:4s;

}


/*==========================================
GRID
==========================================*/

.grid-pattern{

position:absolute;

inset:0;

background-image:

linear-gradient(rgba(255,255,255,.04) 1px,transparent 1px),

linear-gradient(90deg,rgba(255,255,255,.04) 1px,transparent 1px);

background-size:45px 45px;

mask-image:radial-gradient(circle,#fff 30%,transparent 90%);

animation:gridMove 20s linear infinite;

}


/*==========================================
LOGIN PAGE
==========================================*/

.login-page{

width:100%;

min-height:100vh;

display:flex;

align-items:center;

justify-content:center;

padding:60px;

}


/*==========================================
WRAPPER
==========================================*/

.login-wrapper{

width:100%;

max-width:1400px;

display:grid;

grid-template-columns:1.2fr .8fr;

background:rgba(255,255,255,.04);

border:1px solid rgba(255,255,255,.08);

border-radius:35px;

overflow:hidden;

backdrop-filter:blur(18px);

box-shadow:0 40px 90px rgba(0,0,0,.5);

}


/*==========================================
LEFT
==========================================*/

.login-left{

padding:0px 30px;

position:relative;

display:flex;

flex-direction:column;

justify-content:center;

background:linear-gradient(160deg,#06221d,#0b3c34,#0e5d4d);

}

.brand-badge{

display:inline-flex;

align-items:center;

padding:12px 22px;

border-radius:50px;

background:rgba(255,255,255,.08);

border:1px solid rgba(255,255,255,.08);

color:#b8f3de;

font-size:13px;

font-weight:700;

width:max-content;

margin-bottom:30px;

}

.login-left h5{

font-size:20px;

letter-spacing:3px;

color:#86f5c8;

margin-bottom:20px;

}

.login-left h1{

font-family:'Playfair Display',serif;

font-size:64px;

line-height:1.05;

margin-bottom:30px;

max-width:620px;

}

.login-left p{

font-size:18px;

line-height:34px;

color:#d2ebe5;

max-width:620px;

margin-bottom:50px;

}


/*==========================================
FEATURE LIST
==========================================*/

.feature-list{

display:grid;

grid-template-columns:repeat(2,1fr);

gap:25px;

margin-bottom:50px;

}

.feature{

display:flex;

gap:18px;

padding:22px;

border-radius:20px;

background:rgba(255,255,255,.05);

border:1px solid rgba(255,255,255,.07);

transition:.4s;

}

.feature:hover{

transform:translateY(-6px);

background:rgba(11,125,92,.25);

border-color:#15a77b;

}

.feature .icon{

width:60px;

height:60px;

border-radius:18px;

background:linear-gradient(135deg,#15a77b,#0b7d5c);

display:flex;

align-items:center;

justify-content:center;

font-size:22px;

color:#fff;

flex-shrink:0;

}

.feature h4{

font-size:18px;

margin-bottom:8px;

}

.feature span{

font-size:14px;

color:#d3ece7;

line-height:24px;

}


/*==========================================
STATS
==========================================*/

.stats{

display:flex;

gap:40px;

margin-top:15px;

}

.stat{

display:flex;

flex-direction:column;

}

.stat strong{

font-size:42px;

font-weight:800;

color:#fff;

margin-bottom:8px;

}

.stat span{

font-size:14px;

color:#b8d9d2;

}


/*==========================================
COPYRIGHT
==========================================*/

.copyright{

margin-top:60px;

font-size:14px;

color:#b7d8d1;

}


/*==========================================
ANIMATION
==========================================*/

@keyframes float{

0%{

transform:translateY(0);

}

50%{

transform:translateY(-35px);

}

100%{

transform:translateY(0);

}

}

@keyframes gridMove{

from{

transform:translateY(0);

}

to{

transform:translateY(45px);

}

}

/*==========================================
RIGHT SIDE
==========================================*/

.login-right{

display:flex;

align-items:center;

justify-content:center;

padding:0px;

background:rgba(2,18,15,.45);

position:relative;

}


/*==========================================
LOGIN CARD
==========================================*/

.glass-card{

position:relative;

width:100%;

max-width:520px;

padding:50px 45px;

border-radius:0px;

background:rgba(255,255,255,.08);

border:1px solid rgba(255,255,255,.08);

backdrop-filter:blur(30px);

-webkit-backdrop-filter:blur(30px);

overflow:hidden;

box-shadow:0 35px 70px rgba(0,0,0,.45);

}


/*==========================================
GLOW
==========================================*/

.card-glow{

position:absolute;

inset:-120px;

background:radial-gradient(circle,#15a77b55,transparent 70%);

filter:blur(80px);

pointer-events:none;

animation:pulseGlow 8s linear infinite;

}

.card-border{

position:absolute;

inset:0;

padding:1px;

border-radius:0px;

background:linear-gradient(135deg,

#15a77b,

#0b7d5c,

#0e4d3e,

#d4af37,

#15a77b);

background-size:300%;

animation:borderMove 8s linear infinite;

-webkit-mask:

linear-gradient(#fff 0 0) content-box,

linear-gradient(#fff 0 0);

-webkit-mask-composite:xor;

mask-composite:exclude;

pointer-events:none;

}


/*==========================================
LOGO
==========================================*/

.login-logo{

display:flex;

justify-content:center;

margin-bottom:28px;

}

.logo-circle{

width:95px;

height:95px;

border-radius:50%;

display:flex;

align-items:center;

justify-content:center;

font-size:38px;

background:linear-gradient(135deg,#15a77b,#0b7d5c);

color:#fff;

box-shadow:0 0 35px rgba(21,167,123,.5);

}


/*==========================================
HEADING
==========================================*/

.login-heading{

text-align:center;

margin-bottom:35px;

}

.login-heading span{

display:block;

font-size:13px;

letter-spacing:3px;

font-weight:700;

color:#8ff3d0;

margin-bottom:15px;

text-transform:uppercase;

}

.login-heading h2{

font-size:42px;

margin-bottom:15px;

font-family:'Playfair Display',serif;

}

.login-heading p{

font-size:15px;

line-height:28px;

color:#d0e5df;

}


/*==========================================
FORM
==========================================*/

form{

width:100%;

}


/*==========================================
INPUT GROUP
==========================================*/

.input-group{

position:relative;

margin-bottom:22px;

}

.input-group input{

width:100%;

height:62px;

border-radius:18px;

border:1px solid rgba(255,255,255,.08);

background:rgba(255,255,255,.05);

padding:0 58px;

font-size:15px;

color:#fff;

outline:none;

transition:.35s;

}

.input-group input::placeholder{

color:#aacfc6;

}

.input-group input:focus{

border-color:#15a77b;

background:rgba(255,255,255,.08);

box-shadow:0 0 0 4px rgba(21,167,123,.12);

}

.input-group>i{

position:absolute;

left:20px;

top:50%;

transform:translateY(-50%);

font-size:18px;

color:#8ad8bf;

}

.toggle-password{

position:absolute;

right:18px;

top:50%;

transform:translateY(-50%);

background:none;

border:none;

color:#8ad8bf;

cursor:pointer;

font-size:18px;

}


/*==========================================
OPTIONS
==========================================*/

.login-options{

display:flex;

justify-content:space-between;

align-items:center;

margin:10px 0 30px;

font-size:14px;

}

.login-options label{

display:flex;

align-items:center;

gap:8px;

color:#d4ece5;

}

.login-options input{

accent-color:#15a77b;

}

.login-options a{

color:#6df0c2;

text-decoration:none;

font-weight:600;

}

.login-options a:hover{

color:#fff;

}


/*==========================================
LOGIN BUTTON
==========================================*/

.login-btn{

width:100%;

height:62px;

border:none;

border-radius:18px;

cursor:pointer;

font-size:17px;

font-weight:700;

letter-spacing:1px;

color:#fff;

display:flex;

align-items:center;

justify-content:center;

gap:12px;

background:linear-gradient(135deg,#15a77b,#0b7d5c);

transition:.35s;

box-shadow:0 18px 35px rgba(11,125,92,.35);

}

.login-btn:hover{

transform:translateY(-5px);

background:linear-gradient(135deg,#18bc89,#0d8c67);

box-shadow:0 25px 45px rgba(11,125,92,.45);

}

.login-btn i{

transition:.35s;

}

.login-btn:hover i{

transform:translateX(8px);

}


/*==========================================
DIVIDER
==========================================*/

.divider{

text-align:center;

margin:35px 0;

position:relative;

}

.divider::before{

content:"";

position:absolute;

left:0;

top:50%;

width:100%;

height:1px;

background:rgba(255,255,255,.12);

}

.divider span{

position:relative;

padding:0 18px;

background:#0a2a24;

font-size:12px;

letter-spacing:2px;

color:#8ef3cf;

}


/*==========================================
SECURITY
==========================================*/

.security{

display:flex;

justify-content:space-between;

margin-bottom:30px;

}

.security div{

display:flex;

align-items:center;

gap:10px;

font-size:14px;

color:#d6ece6;

}

.security i{

color:#15a77b;

}


/*==========================================
REGISTER
==========================================*/

.register-link{

text-align:center;

font-size:15px;

color:#cbe5df;

}

.register-link a{

color:#6df0c2;

font-weight:700;

text-decoration:none;

margin-left:5px;

}

.register-link a:hover{

color:#fff;

}


/*==========================================
ANIMATION
==========================================*/

@keyframes borderMove{

0%{

background-position:0%;

}

100%{

background-position:300%;

}

}

@keyframes pulseGlow{

0%{

transform:scale(1);

opacity:.45;

}

50%{

transform:scale(1.25);

opacity:.8;

}

100%{

transform:scale(1);

opacity:.45;

}

}

/*==========================================
PARTICLES
==========================================*/

.particles{

position:absolute;

inset:0;

pointer-events:none;

overflow:hidden;

}

.particles span{

position:absolute;

width:5px;

height:5px;

border-radius:50%;

background:#ffffff;

opacity:.35;

animation:particle 14s linear infinite;

}

.particles span:nth-child(1){left:5%;top:100%;animation-duration:9s;}
.particles span:nth-child(2){left:12%;top:104%;animation-duration:11s;}
.particles span:nth-child(3){left:18%;top:98%;animation-duration:10s;}
.particles span:nth-child(4){left:25%;top:102%;animation-duration:13s;}
.particles span:nth-child(5){left:32%;top:99%;animation-duration:9s;}
.particles span:nth-child(6){left:40%;top:104%;animation-duration:12s;}
.particles span:nth-child(7){left:48%;top:103%;animation-duration:10s;}
.particles span:nth-child(8){left:55%;top:98%;animation-duration:14s;}
.particles span:nth-child(9){left:63%;top:101%;animation-duration:11s;}
.particles span:nth-child(10){left:70%;top:100%;animation-duration:13s;}
.particles span:nth-child(11){left:78%;top:103%;animation-duration:12s;}
.particles span:nth-child(12){left:86%;top:99%;animation-duration:10s;}
.particles span:nth-child(13){left:94%;top:104%;animation-duration:9s;}
.particles span:nth-child(14){left:8%;top:102%;animation-duration:12s;}
.particles span:nth-child(15){left:20%;top:104%;animation-duration:13s;}
.particles span:nth-child(16){left:35%;top:100%;animation-duration:11s;}
.particles span:nth-child(17){left:52%;top:103%;animation-duration:10s;}
.particles span:nth-child(18){left:68%;top:104%;animation-duration:14s;}
.particles span:nth-child(19){left:82%;top:102%;animation-duration:9s;}
.particles span:nth-child(20){left:97%;top:104%;animation-duration:12s;}

@keyframes particle{

0%{

transform:translateY(0) scale(0);

opacity:0;

}

15%{

opacity:.8;

transform:scale(1);

}

100%{

transform:translateY(-120vh) scale(0);

opacity:0;

}

}


/*==========================================
MOUSE LIGHT
==========================================*/

.mouse-light{

position:fixed;

width:260px;

height:260px;

border-radius:50%;

pointer-events:none;

background:radial-gradient(circle,

rgba(21,167,123,.25),

transparent 70%);

transform:translate(-50%,-50%);

filter:blur(25px);

z-index:2;

}


/*==========================================
HOVER
==========================================*/

.glass-card:hover{

transform:translateY(-8px);

box-shadow:

0 45px 90px rgba(0,0,0,.5),

0 0 50px rgba(21,167,123,.15);

transition:.4s;

}

.feature:hover .icon{

transform:rotate(-8deg) scale(1.08);

transition:.4s;

}


/*==========================================
SCROLLBAR
==========================================*/

::-webkit-scrollbar{

width:8px;

}

::-webkit-scrollbar-track{

background:#031613;

}

::-webkit-scrollbar-thumb{

background:#0b7d5c;

border-radius:20px;

}

::-webkit-scrollbar-thumb:hover{

background:#15a77b;

}


/*==========================================
RESPONSIVE
==========================================*/

@media(max-width:1200px){

.login-wrapper{

grid-template-columns:1fr;

max-width:700px;

}

.login-left{

padding:60px;

text-align:center;

}

.brand-badge{

margin:auto auto 25px;

}

.login-left h1{

font-size:48px;

margin:auto;

margin-bottom:25px;

}

.login-left p{

margin:auto;

margin-bottom:40px;

}

.feature-list{

grid-template-columns:1fr;

}

.stats{

justify-content:center;

}

.copyright{

text-align:center;

}

.login-right{

padding:45px;

}

}

@media(max-width:768px){

.login-page{

padding:25px;

}

.login-left{

padding:40px 30px;

}

.login-left h1{

font-size:38px;

}

.login-left p{

font-size:16px;

line-height:28px;

}

.login-right{

padding:25px;

}

.glass-card{

padding:35px 25px;

}

.logo-circle{

width:80px;

height:80px;

font-size:30px;

}

.login-heading h2{

font-size:32px;

}

.login-options{

flex-direction:column;

align-items:flex-start;

gap:15px;

}

.security{

flex-direction:column;

gap:15px;

}

.stats{

flex-wrap:wrap;

gap:25px;

}

}

@media(max-width:480px){

.login-page{

padding:15px;

}

.login-left{

padding:30px 20px;

}

.login-left h1{

font-size:30px;

}

.login-left h5{

font-size:17px;

}

.feature{

padding:18px;

}

.feature .icon{

width:52px;

height:52px;

font-size:18px;

}

.glass-card{

padding:30px 20px;

border-radius:22px;

}

.logo-circle{

width:70px;

height:70px;

font-size:24px;

}

.login-heading h2{

font-size:28px;

}

.input-group input{

height:56px;

padding:0 50px;

}

.login-btn{

height:56px;

font-size:15px;

}

.stat strong{

font-size:32px;

}

.stat span{

font-size:13px;

}

}
</style>
</head>

<body>

    <!-----------------------------------
    BACKGROUND
    ------------------------------------>

    <div class="login-bg">

        <div class="bg-orb orb1"></div>

        <div class="bg-orb orb2"></div>

        <div class="bg-orb orb3"></div>

        <div class="grid-pattern"></div>

        <div class="mouse-light"></div>

        <div class="particles">

            @for($i=0;$i<35;$i++)
                <span></span>
            @endfor

        </div>

    </div>



    <!-----------------------------------
    LOGIN WRAPPER
    ------------------------------------>

    <section class="login-page">

        <div class="login-wrapper">

            <!-----------------------------------
            LEFT
            ------------------------------------>

            <div class="login-left">

                <div class="brand-badge">

                    Hospitality Investment Platform

                </div>


                <h5>

                    INSIGHT by HARSH

                </h5>


                <h1>

                    Hospitality
                    Opportunities

                </h1>


                <p>

                    Access hotel property opportunities,
                    hospitality assets, human talent,
                    vendors and business services
                    from one premium platform.

                </p>



                <div class="feature-list">

                    <div class="feature">

                        <div class="icon">

                            <i class="fa-solid fa-hotel"></i>

                        </div>

                        <div>

                            <h4>Hotel Properties</h4>

                            <span>Hotels • Resorts • Land • Projects</span>

                        </div>

                    </div>



                    <div class="feature">

                        <div class="icon">

                            <i class="fa-solid fa-users"></i>

                        </div>

                        <div>

                            <h4>Human Talent</h4>

                            <span>Consultants • GM • Operations • Staff</span>

                        </div>

                    </div>



                    <div class="feature">

                        <div class="icon">

                            <i class="fa-solid fa-briefcase"></i>

                        </div>

                        <div>

                            <h4>Business Services</h4>

                            <span>Architects • Vendors • Contractors</span>

                        </div>

                    </div>



                    <div class="feature">

                        <div class="icon">

                            <i class="fa-solid fa-shield-halved"></i>

                        </div>

                        <div>

                            <h4>Verified Opportunities</h4>

                            <span>Premium & Curated Listings</span>

                        </div>

                    </div>

                </div>

            </div>



            <!-----------------------------------
            RIGHT
            ------------------------------------>

            <div class="login-right">

                <div class="glass-card">

                    <div class="card-border"></div>

                    <div class="card-glow"></div>



                    <div class="login-logo">

                        <div class="logo-circle">

                            <i class="fa-solid fa-shield-halved"></i>

                        </div>

                    </div>



                    <div class="login-heading">

                        <span>

                            INSIGHT by HARSH

                        </span>

                        <h2>

                            Login

                        </h2>

                        <p>

                            Enter your registered email and password
                            to continue.

                        </p>

                    </div>



                    <form method="POST"
                        action="{{ route('login') }}">

                        @csrf



                        <div class="input-group">

                            <i class="fa-solid fa-envelope"></i>

                            <input
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="Enter your email"
                                required>

                        </div>





                        <div class="input-group">

                            <i class="fa-solid fa-lock"></i>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Enter password"
                                required>

                            <button
                                type="button"
                                class="toggle-password">

                                <i class="fa-solid fa-eye"></i>

                            </button>

                        </div>





                        <div class="login-options">

                            <label>

                                <input
                                    type="checkbox"
                                    name="remember">

                                Remember Me

                            </label>


                            <a href="">

                                Forgot password?

                            </a>

                        </div>





                        <button
                            class="login-btn"
                            type="submit">

                            LOGIN

                            <i class="fa-solid fa-arrow-right"></i>

                        </button>

                    </form>





                    <div class="divider">

                        <span>

                            SECURE LOGIN

                        </span>

                    </div>




                    <div class="security">

                        <div>

                            <i class="fa-solid fa-lock"></i>

                            SSL Protected

                        </div>

                        <div>

                            <i class="fa-solid fa-shield-halved"></i>

                            Secure Access

                        </div>

                    </div>





                    <div class="register-link">
    Don't have an account?
 <a href="{{ route('user.signup') }}">
    Create Account
</a>
</div>

                </div>

            </div>

        </div>

    </section>




    <script src="{{ asset('frontend/js/login.js') }}"></script>
<script>
    /*==========================================
LOGIN.JS
==========================================*/

document.addEventListener("DOMContentLoaded", () => {

    /*==================================
    PASSWORD TOGGLE
    ==================================*/

    const toggle = document.querySelector(".toggle-password");

    const password = document.getElementById("password");

    if (toggle && password) {

        toggle.addEventListener("click", () => {

            if (password.type === "password") {

                password.type = "text";

                toggle.innerHTML =
                    '<i class="fa-solid fa-eye-slash"></i>';

            } else {

                password.type = "password";

                toggle.innerHTML =
                    '<i class="fa-solid fa-eye"></i>';

            }

        });

    }


    /*==================================
    MOUSE LIGHT
    ==================================*/

    const light = document.querySelector(".mouse-light");

    document.addEventListener("mousemove", (e) => {

        if (!light) return;

        light.style.left = e.clientX + "px";

        light.style.top = e.clientY + "px";

    });


    /*==================================
    COUNTER
    ==================================*/

    const counters = document.querySelectorAll("[data-count]");

    counters.forEach(counter => {

        const target = +counter.dataset.count;

        let value = 0;

        const speed = target / 120;

        function update() {

            value += speed;

            if (value < target) {

                counter.innerHTML = Math.floor(value) + "+";

                requestAnimationFrame(update);

            } else {

                counter.innerHTML = target + "+";

            }

        }

        update();

    });


    /*==================================
    INPUT EFFECT
    ==================================*/

    const inputs = document.querySelectorAll(".input-group input");

    inputs.forEach(input => {

        input.addEventListener("focus", () => {

            input.parentElement.classList.add("active");

        });

        input.addEventListener("blur", () => {

            if (input.value === "") {

                input.parentElement.classList.remove("active");

            }

        });

    });


    /*==================================
    CARD TILT
    ==================================*/

    const card = document.querySelector(".glass-card");

    if (card) {

        card.addEventListener("mousemove", (e) => {

            const rect = card.getBoundingClientRect();

            const x = e.clientX - rect.left;

            const y = e.clientY - rect.top;

            const rotateX = -(y - rect.height / 2) / 25;

            const rotateY = (x - rect.width / 2) / 25;

            card.style.transform =
                `perspective(1200px) rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;

        });

        card.addEventListener("mouseleave", () => {

            card.style.transform =
                "perspective(1200px) rotateX(0deg) rotateY(0deg)";

        });

    }


    /*==================================
    BUTTON RIPPLE
    ==================================*/

    const btn = document.querySelector(".login-btn");

    if (btn) {

        btn.addEventListener("click", function (e) {

            const ripple = document.createElement("span");

            const rect = this.getBoundingClientRect();

            ripple.className = "ripple";

            ripple.style.left = e.clientX - rect.left + "px";

            ripple.style.top = e.clientY - rect.top + "px";

            this.appendChild(ripple);

            setTimeout(() => {

                ripple.remove();

            }, 600);

        });

    }


    /*==================================
    FLOATING FEATURES
    ==================================*/

    const features = document.querySelectorAll(".feature");

    features.forEach((box, i) => {

        box.animate(

            [

                {

                    transform: "translateY(0px)"

                },

                {

                    transform: "translateY(-8px)"

                },

                {

                    transform: "translateY(0px)"

                }

            ],

            {

                duration: 3500 + (i * 250),

                iterations: Infinity,

                easing: "ease-in-out"

            }

        );

    });

});


/*==========================================
RIPPLE STYLE
==========================================*/

const style = document.createElement("style");

style.innerHTML = `

.login-btn{

position:relative;

overflow:hidden;

}

.ripple{

position:absolute;

width:20px;

height:20px;

background:rgba(255,255,255,.45);

border-radius:50%;

transform:translate(-50%,-50%) scale(0);

animation:ripple .6s linear;

pointer-events:none;

}

@keyframes ripple{

to{

transform:translate(-50%,-50%) scale(18);

opacity:0;

}

}

`;

document.head.appendChild(style);
</script>
</body>

</html>