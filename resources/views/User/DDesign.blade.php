<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Interior 3D Design | Brahmbhatt Consultancy</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{background:#fff;color:#222;}

/* HERO */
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
    color:#0077ff;
    margin-right:10px;
}
.hero-img img{
    width:100%;
    border-radius:20px;
}

/* SECTION */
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

/* CARDS */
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
    transition:.3s;
}
.card:hover{
    transform:translateY(-8px);
}
.card img{
    width:100%;
    height:240px;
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
}

/* FEATURES */
.features{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
    gap:25px;
}
.feature-box{
    background:#f5f7fa;
    padding:30px;
    border-radius:18px;
    text-align:center;
}
.feature-box i{
    font-size:30px;
    color:#0077ff;
    margin-bottom:15px;
}

/* CTA */
.cta{
    background:#0077ff;
    color:#fff;
    text-align:center;
    padding:60px 20px;
}
.cta a{
    display:inline-block;
    margin-top:20px;
    background:#fff;
    color:#0077ff;
    padding:14px 36px;
    border-radius:30px;
    text-decoration:none;
    font-weight:500;
}

@media(max-width:900px){
    .hero-box{grid-template-columns:1fr;}
    .hero-text h1{font-size:32px;}
}
</style>
</head>
<body>

<!-- HERO -->
<section class="hero">
<div class="hero-box">

<div class="hero-text">
<h1>Interior 3D Design</h1>
<p>
We create stunning 3D interior designs that help you visualize your dream space before execution.
</p>
<ul>
<li><i class="fas fa-check-circle"></i> Living Room 3D Design</li>
<li><i class="fas fa-check-circle"></i> Bedroom & Kitchen Interior</li>
<li><i class="fas fa-check-circle"></i> Office & Commercial Spaces</li>
<li><i class="fas fa-check-circle"></i> Realistic 3D Walkthrough</li>
</ul>
</div>

<div class="hero-img">
<img src="{{ url('User/image/interior-hero.jpg') }}">
</div>

</div>
</section>

<!-- DESIGN GALLERY -->
<section class="section">
<div class="container">

<div class="section-title">
<h2>Our 3D Interior Designs</h2>
<p>Modern • Luxury • Functional</p>
</div>

<div class="cards">

<div class="card">
<img src="{{ url('User/image/interior-living.jpg') }}">
<div class="card-content">
<h4>Living Room Design</h4>
<p>Modern and elegant living room interiors.</p>
</div>
</div>

<div class="card">
<img src="{{ url('User/image/interior-bedroom.jpg') }}">
<div class="card-content">
<h4>Bedroom Design</h4>
<p>Comfortable & stylish bedroom interiors.</p>
</div>
</div>

<div class="card">
<img src="{{ url('User/image/interior-kitchen.jpg') }}">
<div class="card-content">
<h4>Modular Kitchen</h4>
<p>Functional modular kitchen with smart storage.</p>
</div>
</div>

<div class="card">
<img src="{{ url('User/image/interior-office.jpg') }}">
<div class="card-content">
<h4>Office Interior</h4>
<p>Professional office interior 3D design.</p>
</div>
</div>

<div class="card">
<img src="{{ url('User/image/interior-bathroom.jpg') }}">
<div class="card-content">
<h4>Bathroom Interior</h4>
<p>Luxury bathroom with premium fittings.</p>
</div>
</div>

<div class="card">
<img src="{{ url('User/image/interior-commercial.jpg') }}">
<div class="card-content">
<h4>Commercial Interior</h4>
<p>Showroom & retail interior concepts.</p>
</div>
</div>

</div>
</div>
</section>

<!-- FEATURES -->
<section class="section">
<div class="container">

<div class="section-title">
<h2>Why Choose Our Interior 3D Design?</h2>
</div>

<div class="features">

<div class="feature-box">
<i class="fas fa-cube"></i>
<h4>Realistic 3D Views</h4>
<p>Exact visualization before construction.</p>
</div>

<div class="feature-box">
<i class="fas fa-paint-roller"></i>
<h4>Material & Color Selection</h4>
<p>Perfect combination of colors & textures.</p>
</div>

<div class="feature-box">
<i class="fas fa-lightbulb"></i>
<h4>Lighting Design</h4>
<p>Natural & artificial lighting planning.</p>
</div>

<div class="feature-box">
<i class="fas fa-ruler-combined"></i>
<h4>Space Optimization</h4>
<p>Smart use of every inch of space.</p>
</div>

</div>
</div>
</section>

<!-- CTA -->
<section class="cta">
<h2>Need Interior 3D Design?</h2>
<p>Let us design your dream interior</p>
<a href="{{ url('contact') }}">Book Design Consultation</a>
</section>

</body>
</html>
