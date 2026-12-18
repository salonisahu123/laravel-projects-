<style>

/*=========================================================
VERIFICATION PAGE
=========================================================*/

.verification-page{

    padding:90px 0;

    background:
    radial-gradient(circle at top left,#fffefc 0%,#faf6ef 45%,#f6f2e8 100%);

}

.verification-container{

    max-width:1280px;

    margin:auto;

    padding:0 40px;

}


/*=========================================================
HERO
=========================================================*/

.verification-hero{

    margin-bottom:45px;

}

.verification-tag{

    display:inline-flex;

    align-items:center;

    gap:10px;

    padding:10px 18px;

    background:#eef7f2;

    border-radius:40px;

    color:#0E6E4B;

    font-size:12px;

    font-weight:700;

    letter-spacing:1px;

    text-transform:uppercase;

    margin-bottom:20px;

}

.verification-tag i{

    color:#CBA233;

}

.verification-hero h1{

    font-size:54px;

    color:#18362d;

    margin:0 0 18px;

    font-family:"Playfair Display",serif;

}

.verification-hero p{

    max-width:720px;

    font-size:17px;

    line-height:1.8;

    color:#66706b;

}


/*=========================================================
LEVELS
=========================================================*/

.verification-levels{

    display:flex;

    flex-direction:column;

    gap:22px;

}

.verification-level{

    display:flex;

    align-items:center;

    gap:24px;

    padding:28px;

    background:#fff;

    border-radius:22px;

    border:1px solid #e8dfd3;

    box-shadow:0 12px 30px rgba(0,0,0,.05);

    transition:.35s;

}

.verification-level:hover{

    transform:translateY(-4px);

    box-shadow:0 20px 40px rgba(0,0,0,.08);

}

.level-icon{

    width:72px;

    height:72px;

    border-radius:18px;

    background:#f8f2e5;

    display:flex;

    align-items:center;

    justify-content:center;

    flex-shrink:0;

}

.level-icon i{

    font-size:28px;

    color:#0E6E4B;

}

.level-content{

    flex:1;

}

.level-content span{

    display:block;

    color:#C58A1A;

    font-size:12px;

    font-weight:700;

    letter-spacing:1px;

    margin-bottom:8px;

}

.level-content h3{

    margin:0 0 8px;

    font-size:28px;

    color:#18362d;

    font-family:"Playfair Display",serif;

}

.level-content p{

    margin:0;

    color:#6b746f;

    line-height:1.7;

    font-size:15px;

}


/*=========================================================
ACTIVE CARD
=========================================================*/

.verification-level.active{

    background:linear-gradient(135deg,#0E4F43,#163d36);

    color:#fff;

}

.verification-level.active .level-content h3,

.verification-level.active .level-content p{

    color:#fff;

}

.verification-level.active .level-content span{

    color:#F7D26C;

}

.verification-level.active .level-icon{

    background:rgba(255,255,255,.12);

}

.verification-level.active .level-icon i{

    color:#F7D26C;

}


/*=========================================================
RESPONSIVE
=========================================================*/

@media(max-width:992px){

.verification-container{

padding:0 24px;

}

.verification-hero h1{

font-size:42px;

}

}

@media(max-width:768px){

.verification-container{

padding:0 18px;

}

.verification-level{

flex-direction:column;

text-align:center;

}

.verification-hero h1{

font-size:34px;

}

.verification-hero p{

font-size:15px;

}

}


/*=========================================================
QUESTIONS SECTION
=========================================================*/

.verification-faq{

    margin-top:80px;

}

.verification-faq-head{

    display:flex;

    justify-content:space-between;

    align-items:flex-end;

    gap:40px;

    margin-bottom:40px;

}

.faq-tag{

    display:inline-block;

    padding:8px 18px;

    border-radius:30px;

    background:#eef7f2;

    color:#0E6E4B;

    font-size:12px;

    font-weight:700;

    letter-spacing:1px;

    margin-bottom:18px;

}

.verification-faq-head h2{

    font-size:52px;

    line-height:1.15;

    margin:0;

    color:#18362d;

    font-family:"Playfair Display",serif;

    max-width:520px;

}

.verification-faq-head p{

    max-width:380px;

    color:#69726d;

    line-height:1.8;

    font-size:15px;

}


/*=========================================================
FAQ GRID
=========================================================*/

.verification-faq-grid{

    display:grid;

    grid-template-columns:repeat(2,minmax(0,1fr));

    gap:22px;

}


/*=========================================================
FAQ CARD
=========================================================*/

.faq-card{

    background:#fff;

    border:1px solid #e7dfd2;

    border-radius:18px;

    padding:24px;

    display:flex;

    align-items:flex-start;

    gap:18px;

    transition:.35s;

    cursor:pointer;

    position:relative;

    overflow:hidden;

}

.faq-card::before{

    content:"";

    position:absolute;

    left:0;

    top:0;

    width:5px;

    height:100%;

    background:#0E6E4B;

    transform:scaleY(0);

    transition:.35s;

    transform-origin:top;

}

.faq-card:hover{

    transform:translateY(-6px);

    box-shadow:0 20px 40px rgba(0,0,0,.08);

}

.faq-card:hover::before{

    transform:scaleY(1);

}


/*=========================================================
ICON
=========================================================*/

.faq-icon{

    width:60px;

    height:60px;

    border-radius:16px;

    background:#f8f3e8;

    display:flex;

    align-items:center;

    justify-content:center;

    flex-shrink:0;

}

.faq-icon i{

    color:#0E6E4B;

    font-size:24px;

}


/*=========================================================
CONTENT
=========================================================*/

.faq-content{

    flex:1;

}

.faq-content h4{

    margin:0 0 10px;

    font-size:23px;

    color:#18362d;

    font-family:"Playfair Display",serif;

}

.faq-content p{

    margin:0;

    font-size:15px;

    line-height:1.8;

    color:#6c746f;

}


/*=========================================================
ARROW
=========================================================*/

.faq-arrow{

    width:42px;

    height:42px;

    border-radius:50%;

    border:1px solid #ddd;

    display:flex;

    align-items:center;

    justify-content:center;

    transition:.35s;

}

.faq-arrow i{

    color:#0E6E4B;

}

.faq-card:hover .faq-arrow{

    background:#0E6E4B;

    border-color:#0E6E4B;

    transform:translateX(4px);

}

.faq-card:hover .faq-arrow i{

    color:#fff;

}


/*=========================================================
RESPONSIVE
=========================================================*/

@media(max-width:992px){

.verification-faq-head{

flex-direction:column;

align-items:flex-start;

}

.verification-faq-grid{

grid-template-columns:1fr;

}

}

@media(max-width:768px){

.verification-faq{

margin-top:50px;

}

.verification-faq-head h2{

font-size:36px;

}

.faq-card{

padding:20px;

}

.faq-icon{

width:52px;

height:52px;

}

.faq-icon i{

font-size:20px;

}

.faq-content h4{

font-size:20px;

}

.faq-content p{

font-size:14px;

}

}
</style>