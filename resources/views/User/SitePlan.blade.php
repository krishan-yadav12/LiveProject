<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Site Plan | Brahmbhatt Consultancy</title>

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
            <h1>Professional Site Planning Services</h1>
            <p>
                A well-designed site plan is the foundation of successful
                construction. We provide accurate and efficient site planning
                for residential and commercial projects.
            </p>

            <ul>
                <li><i class="fas fa-check-circle"></i> Residential & Commercial Site Plan</li>
                <li><i class="fas fa-check-circle"></i> Vastu & Functional Planning</li>
                <li><i class="fas fa-check-circle"></i> Proper Space Utilization</li>
                <li><i class="fas fa-check-circle"></i> Government Approval Drawings</li>
            </ul>
        </div>

        <div class="hero-img">
            <img src="image/siteplan-hero.jpg" alt="Site Plan Design">
        </div>

    </div>
</section>

<!-- ================= SITE PLAN TYPES ================= -->
<section class="section">
    <div class="container">

        <div class="section-title">
            <h2>Our Site Planning Expertise</h2>
            <p>Smart & Practical Planning Solutions</p>
        </div>

        <div class="cards">

            <div class="card">
                <img src="image/site-residential.jpg">
                <div class="card-content">
                    <h4>Residential Site Plan</h4>
                    <p>
                        Proper placement of rooms, open spaces and setbacks
                        for houses, villas and duplex homes.
                    </p>
                </div>
            </div>

            <div class="card">
                <img src="image/site-commercial.jpg">
                <div class="card-content">
                    <h4>Commercial Site Plan</h4>
                    <p>
                        Efficient planning for shops, offices and commercial
                        complexes to maximize usability.
                    </p>
                </div>
            </div>

            <div class="card">
                <img src="image/site-approval.jpg">
                <div class="card-content">
                    <h4>Approval Drawings</h4>
                    <p>
                        Site plans prepared as per local development authority
                        rules and regulations.
                    </p>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- ================= WHY CHOOSE ================= -->
<section class="section why">
    <div class="container">

        <div class="section-title">
            <h2>Why Choose Our Site Planning</h2>
            <p>Experience & Accuracy You Can Trust</p>
        </div>

        <div class="why-grid">

            <div class="why-box">
                <h4><i class="fas fa-map-marked-alt"></i> Accurate Measurements</h4>
                <p>Exact site dimensions and boundary planning.</p>
            </div>

            <div class="why-box">
                <h4><i class="fas fa-compass"></i> Vastu Friendly Design</h4>
                <p>Optional vastu-based planning for homes.</p>
            </div>

            <div class="why-box">
                <h4><i class="fas fa-ruler-combined"></i> Efficient Space Use</h4>
                <p>Maximum utilization with open & green spaces.</p>
            </div>

            <div class="why-box">
                <h4><i class="fas fa-file-signature"></i> Authority Approval</h4>
                <p>Prepared as per municipal approval norms.</p>
            </div>

        </div>

    </div>
</section>

<!-- ================= CTA ================= -->
<section class="cta">
    <h2>Need a Perfect Site Plan?</h2>
    <p>Let us plan your site professionally</p>
    <br>
    <a href="{{route('User.Contact')}}">Request Site Plan</a>
</section>

</body>
</html>
