<style>

/*=========================================================
PROJECT MATCHER CONTAINER
=========================================================*/

.matcher-page{

    width:100%;

    padding:60px 0;

    background:#f8f7f3;

}

.matcher-container{

    width:100%;

    max-width:1440px;

    margin:0 auto;

    padding:0 40px;

    box-sizing:border-box;

}
@media(max-width:992px){

    .matcher-container{

        padding:0 24px;

    }

}

@media(max-width:768px){

    .matcher-container{

        padding:0 18px;

    }

}

@media(max-width:480px){

    .matcher-container{

        padding:0 15px;

    }

}

/*=========================================================
PROJECT MATCHER HERO
=========================================================*/

.matcher-hero{

    display:grid;

    grid-template-columns:1.2fr .8fr;

    gap:60px;

    align-items:center;

    padding:70px 0;

}

.matcher-tag{

    display:inline-flex;

    align-items:center;

    gap:10px;

    padding:10px 18px;

    background:#eef7f2;

    color:#0E6E4B;

    border-radius:50px;

    font-size:13px;

    font-weight:700;

    letter-spacing:.5px;

    margin-bottom:20px;

}

.matcher-tag i{

    color:#CBA233;

}

.matcher-hero h1{

    font-size:56px;

    line-height:1.1;

    margin:0 0 20px;

    color:#18362d;

    font-family:"Playfair Display",serif;

}

.matcher-hero p{

    font-size:17px;

    line-height:1.8;

    color:#66716b;

    max-width:650px;

}

.matcher-highlights{

    display:flex;

    flex-wrap:wrap;

    gap:15px;

    margin:35px 0;

}

.matcher-highlight{

    display:flex;

    align-items:center;

    gap:8px;

    padding:12px 18px;

    background:#fff;

    border:1px solid #e8e2d8;

    border-radius:40px;

    font-size:14px;

    font-weight:600;

}

.matcher-highlight i{

    color:#0E6E4B;

}

.matcher-buttons{

    display:flex;

    gap:18px;

    margin-top:20px;

}

.matcher-primary-btn{

    background:#0E6E4B;

    color:#fff;

    padding:15px 28px;

    border-radius:12px;

    text-decoration:none;

    font-weight:700;

    display:inline-flex;

    align-items:center;

    gap:10px;

    transition:.3s;

}

.matcher-primary-btn:hover{

    background:#084E36;

    transform:translateY(-3px);

}

.matcher-secondary-btn{

    background:#fff;

    color:#0E6E4B;

    border:1px solid #d9d9d9;

    padding:15px 28px;

    border-radius:12px;

    text-decoration:none;

    font-weight:700;

    display:inline-flex;

    align-items:center;

    gap:10px;

}

.matcher-secondary-btn:hover{

    background:#f6f6f6;

}

.matcher-image-card{

    background:#fff;

    border-radius:28px;

    padding:40px;

    box-shadow:0 25px 60px rgba(0,0,0,.08);

    border:1px solid #ece4d8;

}

.matcher-image-icon{

    width:80px;

    height:80px;

    border-radius:22px;

    background:linear-gradient(135deg,#eef7f2,#faf5ea);

    display:flex;

    align-items:center;

    justify-content:center;

    margin-bottom:25px;

}

.matcher-image-icon i{

    font-size:34px;

    color:#0E6E4B;

}

.matcher-image-card h3{

    font-size:28px;

    margin-bottom:12px;

    color:#18362d;

}

.matcher-image-card p{

    color:#6b756f;

    margin-bottom:30px;

}

.matcher-stats{

    display:grid;

    grid-template-columns:repeat(3,1fr);

    gap:18px;

}

.matcher-stats div{

    background:#f8f8f8;

    border-radius:14px;

    padding:18px;

    text-align:center;

}

.matcher-stats strong{

    display:block;

    font-size:26px;

    color:#0E6E4B;

}

.matcher-stats span{

    font-size:13px;

    color:#666;

}

@media(max-width:991px){

.matcher-hero{

grid-template-columns:1fr;

gap:40px;

}

.matcher-hero h1{

font-size:42px;

}

}

@media(max-width:768px){

.matcher-buttons{

flex-direction:column;

}

.matcher-primary-btn,
.matcher-secondary-btn{

width:100%;

justify-content:center;

}

.matcher-stats{

grid-template-columns:1fr;

}

.matcher-hero h1{

font-size:34px;

}

}



/**/

/*=========================================================
PROJECT MATCHER FILTER
=========================================================*/

.matcher-filter-card{

    background:#fff;

    border-radius:24px;

    padding:35px;

    margin:50px 0;

    border:1px solid #e8dfd3;

    box-shadow:0 18px 45px rgba(0,0,0,.06);

}

.matcher-filter-header{

    margin-bottom:30px;

}

.matcher-filter-header h2{

    font-size:30px;

    margin:0 0 10px;

    color:#18362d;

    font-family:"Playfair Display",serif;

}

.matcher-filter-header p{

    color:#6d7570;

    font-size:15px;

    line-height:1.7;

}

.matcher-filter-form{

    width:100%;

}

.matcher-grid{

    display:grid;

    grid-template-columns:repeat(4,minmax(0,1fr));

    gap:22px;

}

.matcher-grid-flex{

    display:flex;

    align-items:flex-end;

    gap:16px;

    flex-wrap:wrap;

}

.matcher-grid-flex .matcher-group{

    flex:0 0 240px;

}

.matcher-action-inline{

    display:flex;

    align-items:flex-end;

}

.matcher-action-inline .matcher-btn{

    height:54px;

    padding:0 28px;

    white-space:nowrap;

}

.matcher-group{

    display:flex;

    flex-direction:column;

}

.matcher-group label{

    font-size:13px;

    font-weight:700;

    color:#20342d;

    margin-bottom:8px;

}

.matcher-group input,
.matcher-group select{

    width:100%;

    height:54px;

    border:1px solid #ddd5ca;

    border-radius:12px;

    padding:0 18px;

    background:#fff;

    font-size:14px;

    transition:.3s;

}

.matcher-group input:focus,
.matcher-group select:focus{

    outline:none;

    border-color:#0E6E4B;

    box-shadow:0 0 0 4px rgba(14,110,75,.10);

}

.matcher-group select{

    appearance:none;

    cursor:pointer;

    padding-right:45px;

    background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='18' height='18' fill='none' stroke='%230E6E4B' stroke-width='2' viewBox='0 0 24 24'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");

    background-repeat:no-repeat;

    background-position:right 16px center;

}

.matcher-action{

    margin-top:28px;

    text-align:right;

}

.matcher-btn{

    background:#0E6E4B;

    color:#fff;

    border:none;

    border-radius:12px;

    padding:15px 34px;

    font-size:15px;

    font-weight:700;

    cursor:pointer;

    display:inline-flex;

    align-items:center;

    gap:10px;

    transition:.3s;

}

.matcher-btn:hover{

    background:#084E36;

    transform:translateY(-2px);

}

@media(max-width:992px){

.matcher-grid{

grid-template-columns:repeat(2,1fr);

}

}

@media(max-width:768px){

.matcher-grid{

grid-template-columns:1fr;

}

.matcher-action{

text-align:center;

}

.matcher-btn{

width:100%;

justify-content:center;

}

}



/**/

/*=========================================================
MATCHER CHIPS
=========================================================*/

.matcher-categories{

    margin:45px 0 35px;

}

.matcher-categories h4{

    font-size:24px;

    color:#18362d;

    margin-bottom:22px;

    font-family:"Playfair Display",serif;

}

.matcher-chip-wrap{

    display:flex;

    flex-wrap:wrap;

    gap:14px;

}

.matcher-chip{

    display:inline-flex;

    align-items:center;

    gap:10px;

    padding:12px 18px;

    background:#fff;

    border:1px solid #e5ddd1;

    border-radius:50px;

    text-decoration:none;

    color:#21342d;

    font-size:14px;

    font-weight:600;

    transition:.30s;

}

.matcher-chip i{

    color:#0E6E4B;

}

.matcher-chip:hover{

    background:#0E6E4B;

    color:#fff;

    border-color:#0E6E4B;

    transform:translateY(-2px);

}

.matcher-chip:hover i{

    color:#fff;

}

.matcher-chip.active{

    background:#0E6E4B;

    color:#fff;

    border-color:#0E6E4B;

}

.matcher-chip.active i{

    color:#fff;

}


/*=========================================================
RESULT TITLE
=========================================================*/

.matcher-result-title{

    display:flex;

    justify-content:space-between;

    align-items:center;

    margin:45px 0 30px;

    gap:20px;

}

.matcher-result-title h2{

    margin:0;

    font-size:32px;

    color:#18362d;

    font-family:"Playfair Display",serif;

}

.matcher-result-title p{

    margin-top:8px;

    color:#707873;

    font-size:15px;

}

.matcher-count{

    background:#eef7f2;

    color:#0E6E4B;

    padding:10px 18px;

    border-radius:50px;

    font-size:14px;

    font-weight:700;

}


/*=========================================================
MATCHER CARDS
=========================================================*/

.matcher-assets{

    display:grid;

    grid-template-columns:repeat(3,minmax(0,1fr));

    gap:26px;

    margin-bottom:60px;

}

.matcher-card{

    background:#fff;

    border-radius:22px;

    border:1px solid #e7dfd2;

    padding:26px;

    box-shadow:0 14px 35px rgba(0,0,0,.05);

    transition:.35s;

}

.matcher-card:hover{

    transform:translateY(-8px);

    box-shadow:0 22px 45px rgba(0,0,0,.10);

}

.matcher-card-top{

    display:flex;

    justify-content:space-between;

    align-items:center;

    margin-bottom:18px;

}

.matcher-badge{

    background:#eef7f2;

    color:#0E6E4B;

    font-size:12px;

    font-weight:700;

    padding:8px 14px;

    border-radius:30px;

    letter-spacing:.5px;

}

.matcher-icon{

    width:56px;

    height:56px;

    border-radius:16px;

    background:linear-gradient(135deg,#faf5ea,#f4eee3);

    display:flex;

    align-items:center;

    justify-content:center;

}

.matcher-icon i{

    font-size:24px;

    color:#0E6E4B;

}

.matcher-card h3{

    margin:0 0 18px;

    font-size:22px;

    color:#19352d;

    font-family:"Playfair Display",serif;

    line-height:1.4;

}

.matcher-meta{

    list-style:none;

    padding:0;

    margin:0 0 22px;

}

.matcher-meta li{

    display:flex;

    align-items:center;

    gap:10px;

    margin-bottom:12px;

    color:#66706b;

    font-size:14px;

}

.matcher-meta i{

    color:#0E6E4B;

    width:18px;

}

.matcher-price{

    font-size:30px;

    font-weight:800;

    color:#0E6E4B;

    margin-bottom:22px;

}

.matcher-card-footer{

    display:flex;

    gap:12px;

}

.matcher-view{

    flex:1;

    text-align:center;

    text-decoration:none;

    padding:13px;

    border-radius:10px;

    border:1px solid #dadada;

    color:#333;

    font-weight:700;

    transition:.30s;

}

.matcher-view:hover{

    background:#f7f7f7;

}

.matcher-enquiry{

    flex:1;

    text-align:center;

    text-decoration:none;

    padding:13px;

    border-radius:10px;

    background:#0E6E4B;

    color:#fff;

    font-weight:700;

    transition:.30s;

}

.matcher-enquiry:hover{

    background:#084E36;

}


/*=========================================================
RESPONSIVE
=========================================================*/

@media(max-width:992px){

.matcher-assets{

grid-template-columns:repeat(2,1fr);

}

.matcher-result-title{

flex-direction:column;

align-items:flex-start;

}

}

@media(max-width:768px){

.matcher-assets{

grid-template-columns:1fr;

}

.matcher-chip-wrap{

gap:10px;

}

.matcher-chip{

width:100%;

justify-content:center;

}

.matcher-card-footer{

flex-direction:column;

}

.matcher-view,
.matcher-enquiry{

width:100%;

}

.matcher-result-title h2{

font-size:26px;

}

}

</style>
