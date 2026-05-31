<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Structure Consultancy | Brahmbhatt Consultancy</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

body{
    background:#ffffff;
    color:#111;
    line-height:1.7;
}

/* ===== HERO ===== */
.hero{
    padding:110px 6%;
    display:grid;
    grid-template-columns:1.1fr 0.9fr;
    gap:70px;
    align-items:center;
    max-width:1440px;
    margin:auto;
    background:linear-gradient(135deg,#f8fbff,#eef3ff);
    border-radius:0 0 60px 60px;
}

.hero h1{
    font-size:clamp(2.8rem,6vw,56px);
    font-weight:800;
    line-height:1.15;
    margin-bottom:25px;
}

.hero p{
    font-size:18px;
    color:#444;
    max-width:560px;
    margin-bottom:35px;
}

.hero .btn{
    display:inline-block;
    padding:16px 34px;
    background:linear-gradient(135deg,#2563eb,#1e40af);
    color:#fff;
    font-weight:600;
    border-radius:50px;
    text-decoration:none;
    box-shadow:0 18px 45px rgba(37,99,235,.35);
    transition:.4s;
}

.hero .btn:hover{
    transform:translateY(-4px);
    box-shadow:0 30px 70px rgba(37,99,235,.45);
}

.hero img{
    width:100%;
    border-radius:28px;
    height: 400px;
    box-shadow:0 40px 100px rgba(0,0,0,0.18);
}

/* ===== SERVICES ===== */
.services{
    padding:110px 6%;
    background:#fafafa;
}

.services h2{
    text-align:center;
    font-size:42px;
    font-weight:800;
    margin-bottom:20px;
}

.services h2::after{
    content:"";
    width:90px;
    height:5px;
    background:linear-gradient(90deg,#2563eb,#60a5fa);
    display:block;
    margin:18px auto 60px;
    border-radius:10px;
}

.services-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
    gap:40px;
    max-width:1440px;
    margin:auto;
}

.service-box{
    background:rgba(255,255,255,0.9);
    padding:48px 42px;
    border-radius:26px;
    box-shadow:0 25px 70px rgba(0,0,0,0.08);
    transition:.45s;
    position:relative;
    backdrop-filter:blur(10px);
}

.service-box::before{
    content:"";
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:6px;
    background:linear-gradient(90deg,#1e3a8a,#3b82f6);
    border-radius:26px 26px 0 0;
}

.service-box:hover{
    transform:translateY(-14px);
    box-shadow:0 45px 120px rgba(37,99,235,.25);
}

.service-icon{
    font-size:46px;
    color:#2563eb;
    margin-bottom:22px;
}

.service-box h3{
    font-size:24px;
    font-weight:700;
    margin-bottom:16px;
}

.service-box p{
    color:#555;
    font-size:16px;
}

/* ===== FEATURE IMAGE ===== */
.feature{
    padding:120px 6%;
    text-align:center;
}

.feature img{
    max-width:1200px;
    width:100%;
    border-radius:34px;
    box-shadow:0 55px 130px rgba(0,0,0,0.2);
}

/* ===== ABOUT ===== */
.about{
    padding:120px 6%;
    background:linear-gradient(135deg,#f8f9ff,#eef2ff);
}

.about-inner{
    max-width:1100px;
    margin:auto;
    text-align:center;
}

.about h2{
    font-size:42px;
    font-weight:800;
    margin-bottom:35px;
}

.about p{
    font-size:18px;
    color:#444;
    margin-bottom:26px;
}

/* ===== FIXED CALL ===== */
.call-btn{
    position:fixed;
    right:22px;
    bottom:110px;
    background:linear-gradient(135deg,#2563eb,#1e40af);
    color:#fff;
    padding:17px 24px;
    border-radius:60px;
    display:flex;
    gap:12px;
    align-items:center;
    font-weight:600;
    text-decoration:none;
    box-shadow:0 18px 45px rgba(0,0,0,0.35);
    z-index:9999;
}

.call-btn i{
    animation:ring 1.5s infinite;
}

@keyframes ring{
    0%,100%{transform:rotate(0)}
    25%{transform:rotate(14deg)}
    50%{transform:rotate(-14deg)}
}

/* ===== RESPONSIVE ===== */
@media(max-width:992px){
    .hero{
        grid-template-columns:1fr;
        text-align:center;
        padding:90px 6%;
    }
    .hero p{margin:auto;}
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

<!-- ===== HERO ===== -->
<section class="hero">
    <div>
        <h1>Building Construction & Structure Consultancy</h1>
        <p>
            Top structural engineers delivering safe, economical and innovative structural solutions for residential, commercial and institutional projects.
        </p>
        <a href="tel:+919376363264" class="btn">Get Free Consultation</a>
    </div>

    <img src="{{url('User/image/contrction.jpg')}}" alt="Structural Engineering & Building Construction">
</section>

<a href="tel:+919376363264" class="call-btn">
    <i class="fa-solid fa-phone"></i>
    <span>Call Expert</span>
</a>

<!-- ===== SERVICES ===== -->
<section class="services">
<h2>Our Consultancy Services</h2>

<div class="services-grid">

    <div class="service-box">
        <div class="service-icon"><i class="fas fa-building"></i></div>
        <h3>Structural Design & Analysis</h3>
        <p>
            Optimized RCC & steel structure design ensuring safety, durability and cost efficiency as per latest IS codes.
        </p>
    </div>

    <div class="service-box">
        <div class="service-icon"><i class="fas fa-hard-hat"></i></div>
        <h3>Complete Construction Consultancy</h3>
        <p>
            End-to-end consultancy from planning, coordination, execution guidance to project completion.
        </p>
    </div>

    <div class="service-box">
        <div class="service-icon"><i class="fas fa-drafting-compass"></i></div>
        <h3>Architects & Engineers</h3>
        <p>
            Experienced architects and engineers delivering innovative and practical building solutions.
        </p>
    </div>

</div>
</section>

<!-- ===== FEATURE IMAGE ===== -->
<section class="feature">
    <img src="{{url('User/image/contion2.jpg')}}" alt="Modern Building Structure Design">
</section>

<!-- ===== ABOUT ===== -->
<section class="about">
<div class="about-inner">
    <h2>Why Choose Brahmbhatt Consultancy?</h2>

    <p>
        Our engineers deliver reliable and efficient structural solutions while maintaining architectural intent.
    </p>

    <p>
        We focus on safety, economy and long-term durability — ensuring every project is future-ready.
    </p>

    <p>
        From small residences to large institutional projects, we handle everything with transparency and professionalism.
    </p>
</div>
</section>

</body>
</html>
