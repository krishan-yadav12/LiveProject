
@extends('User.UserLayout.main')
@section('title')
    About
    @endsection
@section('main-container')


<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}
body{
    background:#ffffff;
    color:#111;
    line-height:1.8;
}

/* ===== HERO ===== */
.hero{
    padding:120px 6%;
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:70px;
    align-items:center;
}
.hero h1{
    font-size:clamp(2.8rem,6vw,60px);
    font-weight:800;
    margin-bottom:25px;
}
.hero p{
    font-size:18px;
    color:#444;
    max-width:540px;
}
.hero img{
    width:100%;
    height: 500px;
    border-radius:32px;
    box-shadow:0 50px 120px rgba(0,0,0,0.18);
}

/* ===== FEATURES ===== */
.features{
    padding:80px 6%;
    background:#f8f8f8;
}
.feature-grid{
    max-width:1200px;
    margin:auto;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:40px;
    text-align:center;
}
.feature i{
    font-size:38px;
    color:#9333ea;
    margin-bottom:18px;
}
.feature h4{
    font-size:18px;
    font-weight:600;
}

/* ===== SECTION ===== */
.section{
    padding:120px 6%;
}
.section h2{
    font-size:42px;
    font-weight:800;
    text-align:center;
    margin-bottom:70px;
}

/* ===== CARD GRID ===== */
.grid{
    max-width:1300px;
    margin:auto;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
    gap:45px;
}
.card{
    background:#fff;
    border-radius:28px;
    overflow:hidden;
    box-shadow:0 30px 80px rgba(0,0,0,0.1);
    transition:.4s;
}
.card:hover{
    transform:translateY(-10px);
}
.card img{
    width:100%;
    height:240px;
    object-fit:cover;
}
.card div{
    padding:30px;
}
.card h3{
    font-size:22px;
    margin-bottom:12px;
}
.card p{
    font-size:15.5px;
    color:#555;
}

/* ===== SPLIT ===== */
.split{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:70px;
    align-items:center;
}
.split img{
    width:100%;
    border-radius:30px;
    box-shadow:0 45px 110px rgba(0,0,0,.18);
}
.split h3{
    font-size:38px;
    margin-bottom:22px;
}
.split ul{
    list-style:none;
}
.split li{
    font-size:17px;
    color:#444;
    margin-bottom:16px;
    padding-left:28px;
    position:relative;
}
.split li::before{
    content:"✔";
    position:absolute;
    left:0;
    color:#9333ea;
    font-weight:700;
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

/* ===== RESPONSIVE ===== */
@media(max-width:992px){
    .hero,.split{
        grid-template-columns:1fr;
        text-align:center;
    }
    .hero p{margin:auto;}
}
</style>
</head>

<body>

<!-- HERO -->
<section class="hero">
    <div>
        <h1>False Ceiling & Wallpaper</h1>
        <p>
            Enhance your interiors with modern false ceiling designs and
            premium wallpapers that add elegance, comfort and personality
            to your living and working spaces.
        </p>
    </div>
    <img src="{{url('User/image/fails2.jpg')}}" alt="False Ceiling Design">
</section>

<!-- FEATURES -->
<section class="features">
<div class="feature-grid">
    <div class="feature">
        <i class="fa-solid fa-lightbulb"></i>
        <h4>Integrated Lighting</h4>
    </div>
    <div class="feature">
        <i class="fa-solid fa-layer-group"></i>
        <h4>Premium Finishes</h4>
    </div>
    <div class="feature">
        <i class="fa-solid fa-paint-roller"></i>
        <h4>Designer Wallpapers</h4>
    </div>
    <div class="feature">
        <i class="fa-solid fa-house-chimney"></i>
        <h4>Residential & Commercial</h4>
    </div>
</div>
</section>

<!-- FALSE CEILING -->
<section class="section">
<h2>False Ceiling Designs</h2>

<div class="grid">
    <div class="card">
        <img src="{{url('User/image/f1.jpg')}}">
        <div>
            <h3>Gypsum False Ceiling</h3>
            <p>Sleek, modern designs with concealed lighting and smooth finish.</p>
        </div>
    </div>

    <div class="card">
        <img src="{{url('User/image/f2.jpg')}}">
        <div>
            <h3>POP Ceiling</h3>
            <p>Classic and decorative ceiling patterns for elegant interiors.</p>
        </div>
    </div>

    <div class="card">
        <img src="{{url('User/image/f3.jpeg')}}">
        <div>
            <h3>Wooden Ceiling</h3>
            <p>Warm, premium wooden textures for luxury spaces.</p>
        </div>
    </div>
</div>
</section>

<!-- WALLPAPER -->
<section class="section">
<div class="split">
    <img src="{{url('User/image/fals.jpg')}}" alt="Designer Wallpaper">
    <div>
        <h3>Designer Wallpapers</h3>
        <ul>
            <li>Textured & 3D wallpapers</li>
            <li>Modern, classic & custom designs</li>
            <li>Easy maintenance & long life</li>
            <li>Residential & commercial application</li>
            <li>Expert installation & finishing</li>
        </ul>
    </div>
</div>
</section>


</body>
</html>
@endsection