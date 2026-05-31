<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Project Management Consultancy (PMC)</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">


<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{background:#ffffff;color:#111;line-height:1.7;overflow-x:hidden;}

/* ===== HERO ===== */
.hero{
    padding:130px 6% 110px;
}
.hero-wrap{
    max-width:1200px;
    margin:auto;
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:80px;
    align-items:center;
}
.hero h1{
    font-size:clamp(2.6rem,6vw,58px);
    font-weight:800;
    margin-bottom:25px;
}
.hero p{
    font-size:18px;
    color:#444;
    max-width:520px;
}
.hero img{
    width:100%;
    height: 550px;
    border-radius:30px;
    box-shadow:0 50px 120px rgba(0,0,0,0.18);
}

/* ===== TIMELINE ===== */
.timeline{
    padding:120px 6%;
    background:#f9fafb;
}
.timeline-inner{
    max-width:1200px;
    margin:auto;
}
.time-item{
    display:grid;
    grid-template-columns:80px 1fr;
    gap:35px;
    margin-bottom:55px;
}
.time-no{
    font-size:48px;
    font-weight:800;
    color:#2563eb;
}
.time-box{
    background:#fff;
    padding:35px 40px;
    border-radius:24px;
    box-shadow:0 25px 70px rgba(0,0,0,0.08);
}
.time-box h3{
    font-size:24px;
    font-weight:700;
    margin-bottom:12px;
}
.time-box p{
    color:#555;
    font-size:16px;
}

/* ===== WHY PMC (IMAGE + CONTENT) ===== */
.split{
    padding:120px 6%;
}
.split-inner{
    max-width:1200px;
    margin:auto;
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:70px;
    align-items:center;
}
.split img{
    width:100%;
    border-radius:28px;
    box-shadow:0 45px 100px rgba(0,0,0,0.15);
}
.split h2{
    font-size:40px;
    font-weight:800;
    margin-bottom:25px;
}
.split ul{
    list-style:none;
}
.split li{
    margin-bottom:18px;
    font-size:17px;
    color:#444;
    position:relative;
    padding-left:32px;
}
.split li::before{
    content:"✔";
    position:absolute;
    left:0;
    color:#2563eb;
    font-weight:700;
}

/* ===== CARDS ===== */
.cards{
    padding:120px 6%;
    background:#f7f7f7;
}
.cards h2{
    text-align:center;
    font-size:40px;
    font-weight:800;
    margin-bottom:70px;
}
.card-grid{
    max-width:1200px;
    margin:auto;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:40px;
}
.card{
    background:#fff;
    border-radius:26px;
    overflow:hidden;
    box-shadow:0 30px 90px rgba(0,0,0,0.12);
}
.card img{
    width:100%;
    height:220px;
    object-fit:cover;
}
.card-body{
    padding:30px;
}
.card-body h4{
    font-size:22px;
    font-weight:700;
    margin-bottom:10px;
}
.card-body p{
    font-size:15.5px;
    color:#555;
}

/* ===== CTA ===== */
.cta{
    padding:120px 6%;
    background:#111;
    color:#fff;
    text-align:center;
}
.cta h2{
    font-size:42px;
    font-weight:800;
    margin-bottom:20px;
}
.cta p{
    font-size:18px;
    opacity:.9;
}

/* ===== CALL ===== */
.call-btn{
    position:fixed;
    right:20px;
    bottom:100px;
    background:#2563eb;
    color:#fff;
    padding:16px 22px;
    border-radius:60px;
    display:flex;
    gap:12px;
    text-decoration:none;
    font-weight:600;
    box-shadow:0 15px 40px rgba(0,0,0,0.35);
    z-index:9999;
}

/* ===== RESPONSIVE ===== */
@media(max-width:992px){
    .hero-wrap,
    .split-inner{
        grid-template-columns:1fr;
    }
}
@media(max-width:576px){
    .call-btn span{display:none;}
}

/* ===== TOP BACK BUTTON ===== */
.top-back{
    position:fixed;
    top:20px;
    left:20px;
    z-index:9999;
}

.back-btn{
    display:flex;
    align-items:center;
    gap:10px;
    padding:12px 20px;
    background:linear-gradient(135deg,#2563eb,#1e40af);
    color:#fff;
    text-decoration:none;
    font-size:14px;
    font-weight:600;
    border-radius:50px;
    box-shadow:0 12px 35px rgba(37,99,235,.35);
    transition:all .3s ease;
}

.back-btn i{
    font-size:14px;
}

.back-btn:hover{
    transform:translateX(-5px);
    box-shadow:0 20px 55px rgba(37,99,235,.45);
}

</style>
</head>

<body>
<!-- ===== TOP BACK BUTTON ===== -->
<div class="top-back">
    <a href="{{ route('User.home') }}" class="back-btn">
        <i class="fa-solid fa-arrow-left"></i> Back
    </a>
</div>

<!-- HERO -->
<section class="hero">
<div class="hero-wrap">
    <div>
        <h1>Project Management Consultancy</h1>
        <p>
            Strategic planning, professional monitoring and complete control
            to deliver construction projects on time, within budget and
            with uncompromised quality.
        </p>
    </div>
    <img src="{{url('User/image/pmc.jpg')}}" alt="PMC Management">
</div>
</section>

<a href="tel:+919376363264" class="call-btn">
<i class="fa-solid fa-phone"></i><span>Call PMC Expert</span>
</a>

<!-- TIMELINE -->
<section class="timeline">
<div class="timeline-inner">

<div class="time-item">
<div class="time-no">01</div>
<div class="time-box">
<h3>Project Planning</h3>
<p>Scope definition, scheduling, manpower and execution strategy.</p>
</div>
</div>

<div class="time-item">
<div class="time-no">02</div>
<div class="time-box">
<h3>Monitoring & Reporting</h3>
<p>Progress tracking, quality checks and transparent reporting.</p>
</div>
</div>

<div class="time-item">
<div class="time-no">03</div>
<div class="time-box">
<h3>Cost & Contract Control</h3>
<p>Budget control, billing verification and vendor coordination.</p>
</div>
</div>

</div>
</section>

<!-- WHY PMC -->
<section class="split">
<div class="split-inner">

    <!-- IMAGE LEFT -->
    <img src="{{url('User/image/pmc2.jpg')}}" alt="Why PMC is Important">

    <!-- CONTENT RIGHT -->
    <div>
        <h2>Why PMC is Important?</h2>
        <ul>
            <li>Single-point responsibility for the client</li>
            <li>Control over time, cost and quality</li>
            <li>Reduced construction risk & delays</li>
            <li>Professional coordination with all agencies</li>
            <li>Better decision-making through reports & data</li>
        </ul>
    </div>

</div>
</section>

<!-- CARDS -->
<section class="cards">
<h2>PMC Key Responsibilities</h2>

<div class="card-grid">

<div class="card">
<img src="{{url('User/image/pmc2.jpg')}}">
<div class="card-body">
<h4>Planning & Scheduling</h4>
<p>Structured timelines and milestone-based execution.</p>
</div>
</div>

<div class="card">
<img src="{{url('User/image/pmc3.jpeg')}}">
<div class="card-body">
<h4>Quality Assurance</h4>
<p>Material and workmanship quality control.</p>
</div>
</div>

<div class="card">
<img src="{{url('User/image/pmc4.png')}}">
<div class="card-body">
<h4>Cost Management</h4>
<p>Budget monitoring and cost optimization.</p>
</div>
</div>

</div>
</section>


</body>
</html>
