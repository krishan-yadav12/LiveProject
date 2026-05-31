<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Structure Design | Brahmbhatt Consultancy</title>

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

/* ===== Hero Section ===== */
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
    font-size:16px;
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
    color:#0077ff;
    margin-right:10px;
}

.hero-img img{
    width:100%;
    border-radius:18px;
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
    margin-bottom:10px;
}

.section-title p{
    color:#666;
}

/* ===== Cards ===== */
.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
    gap:25px;
}

.card{
    background:#fff;
    border-radius:16px;
    box-shadow:0 15px 40px rgba(0,0,0,0.08);
    overflow:hidden;
    transition:0.3s;
}

.card:hover{
    transform:translateY(-6px);
}

.card img{
    width:100%;
    height:200px;
    object-fit:cover;
}

.card-content{
    padding:20px;
}

.card-content h4{
    font-size:18px;
    margin-bottom:8px;
}

.card-content p{
    font-size:14px;
    color:#555;
    line-height:1.6;
}

/* ===== Why Choose ===== */
.why{
    background:#f5f7fa;
}

.why-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
    gap:25px;
}

.why-box{
    background:#fff;
    padding:25px;
    border-radius:16px;
    box-shadow:0 15px 35px rgba(0,0,0,0.08);
}

.why-box h4{
    margin-bottom:10px;
}

.why-box i{
    color:#0077ff;
    margin-right:8px;
}

/* ===== CTA ===== */
.cta{
    text-align:center;
    padding:60px 20px;
}

.cta a{
    display:inline-block;
    background:#0077ff;
    color:#fff;
    padding:14px 32px;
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
            <h1>Structure Design Services</h1>
            <p>
                We provide professional and safe structural design solutions
                for residential homes and commercial buildings.
                Our designs ensure strength, durability and long-term safety.
            </p>

            <ul>
                <li><i class="fas fa-check-circle"></i> RCC Structure Design</li>
                <li><i class="fas fa-check-circle"></i> Home & Building Structure</li>
                <li><i class="fas fa-check-circle"></i> Earthquake Resistant Design</li>
                <li><i class="fas fa-check-circle"></i> Cost-Effective Solutions</li>
            </ul>
        </div>

        <div class="hero-img">
            <img src="image/structure1.jpg" alt="Structure Design">
        </div>

    </div>
</section>

<!-- ================= STRUCTURE TYPES ================= -->
<section class="section">
    <div class="container">

        <div class="section-title">
            <h2>Our Structural Design Expertise</h2>
            <p>Residential & Commercial Structure Solutions</p>
        </div>

        <div class="cards">

            <div class="card">
                <img src="image/home-structure.jpg">
                <div class="card-content">
                    <h4>Residential Home Structure</h4>
                    <p>
                        Strong and economical structure design for individual
                        houses, villas and duplex homes.
                    </p>
                </div>
            </div>

            <div class="card">
                <img src="image/building-structure.jpg">
                <div class="card-content">
                    <h4>Commercial Building Structure</h4>
                    <p>
                        Multi-storey buildings, offices and commercial
                        complexes with safety standards.
                    </p>
                </div>
            </div>

            <div class="card">
                <img src="image/rcc-structure.jpg">
                <div class="card-content">
                    <h4>RCC Structure Design</h4>
                    <p>
                        Column, beam, slab and foundation design
                        using latest engineering practices.
                    </p>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- ================= WHY CHOOSE US ================= -->
<section class="section why">
    <div class="container">

        <div class="section-title">
            <h2>Why Choose Our Structure Design</h2>
            <p>Trusted & Experienced Structural Consultants</p>
        </div>

        <div class="why-grid">

            <div class="why-box">
                <h4><i class="fas fa-building"></i> Safe & Strong Design</h4>
                <p>Designs that ensure long-term safety and durability.</p>
            </div>

            <div class="why-box">
                <h4><i class="fas fa-drafting-compass"></i> Accurate Planning</h4>
                <p>Proper calculations for load, foundation and materials.</p>
            </div>

            <div class="why-box">
                <h4><i class="fas fa-rupee-sign"></i> Cost Optimization</h4>
                <p>Saving construction cost without compromising safety.</p>
            </div>

            <div class="why-box">
                <h4><i class="fas fa-shield-alt"></i> Earthquake Resistant</h4>
                <p>Design as per IS codes for seismic safety.</p>
            </div>

        </div>

    </div>
</section>

<!-- ================= CTA ================= -->
<section class="cta">
    <h2>Need Professional Structure Design?</h2>
    <p>Contact us today for expert consultation</p>
    <br>
    <a href="contact.html">Get Consultation</a>
</section>

</body>
</html>
