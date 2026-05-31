<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Front Elevation Design | Brahmbhatt Consultancy</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{background:#fff;color:#222;}
.hero{background:#f5f7fa;padding:70px 20px;}
.hero-box{max-width:1200px;margin:auto;display:grid;grid-template-columns:1fr 1fr;gap:40px;align-items:center;}
.hero-text h1{font-size:40px;margin-bottom:15px;}
.hero-text p{color:#555;line-height:1.7;margin-bottom:25px;}
.hero-text ul{list-style:none;}
.hero-text ul li{margin-bottom:10px;font-size:15px;}
.hero-text ul li i{color:#0077ff;margin-right:10px;}
.hero-img img{width:100%;border-radius:20px;}
.section{padding:70px 20px;}
.container{max-width:1200px;margin:auto;}
.section-title{text-align:center;margin-bottom:50px;}
.section-title h2{font-size:34px;}
.section-title p{color:#666;}
.cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:25px;}
.card{background:#fff;border-radius:18px;box-shadow:0 15px 40px rgba(0,0,0,0.08);overflow:hidden;transition:.3s;}
.card:hover{transform:translateY(-8px);}
.card img{width:100%;height:230px;object-fit:cover;}
.card-content{padding:20px;}
.card-content h4{margin-bottom:8px;}
.card-content p{font-size:14px;color:#555;}
.style-box{background:#f5f7fa;border-radius:18px;padding:30px;text-align:center;}
.style-box i{font-size:28px;color:#0077ff;margin-bottom:15px;}
.cta{text-align:center;padding:60px 20px;}
.cta a{background:#0077ff;color:#fff;padding:14px 34px;border-radius:30px;text-decoration:none;}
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
<h1>Front Elevation Design</h1>
<p>Front elevation is the identity of your building. We design modern & attractive elevations.</p>
<ul>
<li><i class="fas fa-check-circle"></i> Modern & Luxury Elevation</li>
<li><i class="fas fa-check-circle"></i> Duplex & Bungalow</li>
<li><i class="fas fa-check-circle"></i> Commercial Elevation</li>
<li><i class="fas fa-check-circle"></i> 2D & 3D Views</li>
</ul>
</div>

<div class="hero-img">
<img src="{{ url('User/image/elevation-hero.jpg') }}">
</div>

</div>
</section>

<!-- CARDS -->
<section class="section">
<div class="container">

<div class="section-title">
<h2>Our Elevation Designs</h2>
<p>Creative Front Views</p>
</div>

<div class="cards">

<div class="card">
<img src="{{ url('User/image/sir1.png') }}">
<div class="card-content">
<h4>Modern Elevation</h4>
<p>Clean & stylish modern elevation design.</p>
</div>
</div>

<div class="card">
<img src="{{ url('User/image/elevation-duplex.jpg') }}">
<div class="card-content">
<h4>Duplex Elevation</h4>
<p>Balanced and elegant duplex front view.</p>
</div>
</div>

<div class="card">
<img src="{{ url('User/image/elevation-bungalow.jpg') }}">
<div class="card-content">
<h4>Bungalow Elevation</h4>
<p>Premium bungalow elevation design.</p>
</div>
</div>

<div class="card">
<img src="{{ url('User/image/elevation-commercial.jpg') }}">
<div class="card-content">
<h4>Commercial Elevation</h4>
<p>Professional look for offices & shops.</p>
</div>
</div>

</div>
</div>
</section>

<!-- CTA -->
<section class="cta">
<h2>Need Front Elevation Design?</h2>
<p>Let us create a strong first impression</p><br>
<a href="{{ url('contact') }}">Get Elevation Design</a>
</section>

</body>
</html>
