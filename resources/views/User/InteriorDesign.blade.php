<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Interior Design | Brahmbhatt Consultancy</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

body{
    background:#ffffff;
    color:#222;
}

/* ===== Hero ===== */
.hero{
    background:#f5f7fa;
    padding:70px 20px;
}

.hero-box{
    max-width:1200px;
    margin:auto;
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:40px;
    align-items:center;
}

.hero-text h1{
    font-size:40px;
    margin-bottom:15px;
}

.hero-text p{
    color:#555;
    line-height:1.7;
    margin-bottom:25px;
}

.hero-text ul{
    list-style:none;
}

.hero-text ul li{
    margin-bottom:10px;
    font-size:15px;
}

.hero-text ul li i{
    color:#c59d5f;
    margin-right:10px;
}

.hero-img img{
    width:100%;
    border-radius:20px;
}

/* ===== Section ===== */
.section{
    padding:70px 20px;
}

.container{
    max-width:1200px;
    margin:auto;
}

.section-title{
    text-align:center;
    margin-bottom:50px;
}

.section-title h2{
    font-size:34px;
}

.section-title p{
    color:#666;
}

/* ===== Interior Cards ===== */
.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
    gap:25px;
}

.card{
    background:#fff;
    border-radius:18px;
    box-shadow:0 15px 40px rgba(0,0,0,0.08);
    overflow:hidden;
    transition:0.3s;
}

.card:hover{
    transform:translateY(-8px);
}

.card img{
    width:100%;
    height:220px;
    object-fit:cover;
}

.card-content{
    padding:20px;
}

.card-content h4{
    margin-bottom:8px;
}

.card-content p{
    font-size:14px;
    color:#555;
    line-height:1.6;
}

/* ===== Styles ===== */
.style-box{
    background:#f5f7fa;
    border-radius:18px;
    padding:30px;
    text-align:center;
}

.style-box i{
    font-size:28px;
    color:#c59d5f;
    margin-bottom:15px;
}

/* ===== CTA ===== */
.cta{
    text-align:center;
    padding:60px 20px;
}

.cta a{
    background:#c59d5f;
    color:#fff;
    padding:14px 34px;
    border-radius:30px;
    text-decoration:none;
    font-size:16px;
}

/* ===== Responsive ===== */
@media(max-width:900px){
    .hero-box{
        grid-template-columns:1fr;
    }
    .hero-text h1{
        font-size:32px;
    }
}
</style>
</head>
<body>

<!-- ================= HERO ================= -->
<section class="hero">
    <div class="hero-box">

        <div class="hero-text">
            <h1>Interior Design Services</h1>
            <p>
                We design beautiful, functional and luxurious interiors
                that perfectly reflect your lifestyle and business needs.
            </p>

            <ul>
                <li><i class="fas fa-check-circle"></i> Residential & Commercial Interior</li>
                <li><i class="fas fa-check-circle"></i> Modular Kitchen & Wardrobe</li>
                <li><i class="fas fa-check-circle"></i> False Ceiling & Lighting</li>
                <li><i class="fas fa-check-circle"></i> Turnkey Interior Solutions</li>
            </ul>
        </div>

        <div class="hero-img">
            <img src="image/interior-hero.jpg" alt="Interior Design">
        </div>

    </div>
</section>

<!-- ================= INTERIOR TYPES ================= -->
<section class="section">
<div class="container">

<div class="section-title">
    <h2>Our Interior Expertise</h2>
    <p>Smart, Elegant & Comfortable Spaces</p>
</div>

<div class="cards">

    <div class="card">
        <img src="image/interior-living.jpg">
        <div class="card-content">
            <h4>Living Room Design</h4>
            <p>Modern living room designs with stylish furniture and lighting.</p>
        </div>
    </div>

    <div class="card">
        <img src="image/interior-bedroom.jpg">
        <div class="card-content">
            <h4>Bedroom Interior</h4>
            <p>Comfortable and elegant bedroom interiors for peaceful living.</p>
        </div>
    </div>

    <div class="card">
        <img src="image/interior-kitchen.jpg">
        <div class="card-content">
            <h4>Modular Kitchen</h4>
            <p>Smart modular kitchen with space saving solutions.</p>
        </div>
    </div>

    <div class="card">
        <img src="image/interior-office.jpg">
        <div class="card-content">
            <h4>Office Interior</h4>
            <p>Professional office interiors to improve productivity.</p>
        </div>
    </div>

</div>

</div>
</section>

<!-- ================= DESIGN STYLES ================= -->
<section class="section">
<div class="container">

<div class="section-title">
    <h2>Interior Design Styles</h2>
    <p>Choose the style that suits you</p>
</div>

<div class="cards">

    <div class="style-box">
        <i class="fas fa-couch"></i>
        <h4>Modern</h4>
        <p>Clean lines and minimalistic designs.</p>
    </div>

    <div class="style-box">
        <i class="fas fa-gem"></i>
        <h4>Luxury</h4>
        <p>Premium materials with elegant finishes.</p>
    </div>

    <div class="style-box">
        <i class="fas fa-leaf"></i>
        <h4>Minimal</h4>
        <p>Simple, clutter-free and functional design.</p>
    </div>

    <div class="style-box">
        <i class="fas fa-building"></i>
        <h4>Commercial</h4>
        <p>Office & showroom oriented interior planning.</p>
    </div>

</div>

</div>
</section>

<!-- ================= CTA ================= -->
<section class="cta">
    <h2>Planning Your Dream Interior?</h2>
    <p>Let’s design something amazing together</p>
    <br>
    <a href="contact.html">Get Interior Consultation</a>
</section>

</body>
</html>
